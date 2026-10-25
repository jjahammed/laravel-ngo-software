<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Member;
use App\Models\Ngo\Nominee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MemberController extends NgoBaseController
{
    public function index(Request $request)
    {
        $query = Member::with('branch')
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->kyc_status, fn($q) => $q->where('kyc_status', $request->kyc_status))
            ->when($request->search, fn($q, $s) => $q->where(fn($q2) =>
                $q2->where('name', 'like', "%$s%")
                    ->orWhere('account_number', 'like', "%$s%")
                    ->orWhere('phone', 'like', "%$s%")
                    ->orWhere('nid_number', 'like', "%$s%")
            ));

        // Restrict branch manager/staff to their own branch
        if (!$this->isSuperAdmin()) {
            $query->where('branch_id', $this->currentBranchId());
        }

        $members = $query->latest()->paginate(20)->withQueryString();
        $branches = $this->branches();
        return view('ngo.members.index', compact('members', 'branches'));
    }

    public function create()
    {
        $branches = $this->branches();
        return view('ngo.members.form', ['member' => new Member(), 'branches' => $branches]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:191',
            'father_name' => 'nullable|string|max:191',
            'mother_name' => 'nullable|string|max:191',
            'spouse_name' => 'nullable|string|max:191',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
            'nid_number' => 'nullable|string|max:30',
            'phone' => 'required|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'village' => 'nullable|string|max:100',
            'union_name' => 'nullable|string|max:100',
            'upazila' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'occupation' => 'required|in:farmer,business,service,housewife,other',
            'monthly_income' => 'nullable|numeric|min:0',
            'join_date' => 'required|date',
            'photo' => 'nullable|image|max:2048',
            'nid_photo_front' => 'nullable|image|max:2048',
            'nid_photo_back' => 'nullable|image|max:2048',
        ]);

        $validated['account_number'] = Member::generateAccountNumber($validated['branch_id']);

        // Handle file uploads
        foreach (['photo', 'nid_photo_front', 'nid_photo_back'] as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('members', 'public');
            }
        }

        $member = Member::create($validated);

        // Handle nominees
        if ($request->has('nominees')) {
            foreach ($request->nominees as $nomineeData) {
                if (!empty($nomineeData['name'])) {
                    $nominee = new Nominee($nomineeData);
                    $member->nominees()->save($nominee);
                }
            }
        }

        $this->audit('create', 'Member', "Enrolled member: {$member->name} ({$member->account_number})");
        return $this->success('Member enrolled successfully. Account: ' . $member->account_number,
            redirect()->route('ngo.members.show', $member));
    }

    public function show(Member $member)
    {
        $member->load(['branch', 'nominees', 'savingsAccounts', 'dpsAccounts', 'fdrAccounts', 'loans']);
        return view('ngo.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $branches = $this->branches();
        return view('ngo.members.form', compact('member', 'branches'));
    }

    public function setCredentials(Request $request, Member $member)
    {
        $validated = $request->validate([
            'password' => 'nullable|string|min:6',
            'login_enabled' => 'nullable|boolean',
        ]);

        $update = ['login_enabled' => $request->boolean('login_enabled')];
        if (!empty($validated['password'])) {
            $update['password'] = Hash::make($validated['password']);
        }
        $member->update($update);
        $this->audit('update', 'Member', "Updated login credentials for {$member->account_number}");
        return $this->success('গ্রাহকের লগইন তথ্য হালনাগাদ হয়েছে।');
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:191',
            'father_name' => 'nullable|string|max:191',
            'mother_name' => 'nullable|string|max:191',
            'spouse_name' => 'nullable|string|max:191',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
            'nid_number' => 'nullable|string|max:30',
            'phone' => 'required|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'village' => 'nullable|string|max:100',
            'union_name' => 'nullable|string|max:100',
            'upazila' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'occupation' => 'required|in:farmer,business,service,housewife,other',
            'monthly_income' => 'nullable|numeric|min:0',
            'join_date' => 'required|date',
            'status' => 'required|in:active,inactive,suspended',
            'photo' => 'nullable|image|max:2048',
            'nid_photo_front' => 'nullable|image|max:2048',
            'nid_photo_back' => 'nullable|image|max:2048',
        ]);

        foreach (['photo', 'nid_photo_front', 'nid_photo_back'] as $field) {
            if ($request->hasFile($field)) {
                if ($member->$field) Storage::disk('public')->delete($member->$field);
                $validated[$field] = $request->file($field)->store('members', 'public');
            }
        }

        $member->update($validated);
        $this->audit('update', 'Member', "Updated member: {$member->name}");
        return $this->success('Member updated.', redirect()->route('ngo.members.show', $member));
    }

    public function verifyKyc(Member $member)
    {
        $member->update([
            'kyc_status' => 'verified',
            'kyc_verified_by' => auth('admin')->id(),
            'kyc_verified_at' => now(),
        ]);
        $this->audit('kyc_verify', 'Member', "KYC verified for: {$member->name}");
        return $this->success('KYC verified successfully.');
    }

    public function passbook(Member $member)
    {
        $member->load(['branch', 'savingsAccounts.transactions', 'loans.repayments', 'dpsAccounts']);
        return view('ngo.members.passbook', compact('member'));
    }

    private function isSuperAdmin(): bool
    {
        return auth('admin')->user()->role_id == 1;
    }
}
