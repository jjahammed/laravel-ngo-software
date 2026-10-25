<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Member;
use App\Models\Ngo\Scheme;
use App\Models\Ngo\SavingsAccount;
use App\Models\Ngo\SavingsTransaction;
use App\Models\Ngo\DpsAccount;
use App\Models\Ngo\DpsInstallment;
use App\Models\Ngo\FdrAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SavingsController extends NgoBaseController
{
    // ======================== GENERAL SAVINGS ========================

    public function index(Request $request)
    {
        $accounts = SavingsAccount::with(['member', 'branch'])
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q, $s) => $q->whereHas('member', fn($mq) =>
                $mq->where('name', 'like', "%$s%")->orWhere('account_number', 'like', "%$s%")
            ))
            ->latest()->paginate(20)->withQueryString();

        $branches = $this->branches();
        return view('ngo.savings.index', compact('accounts', 'branches'));
    }

    public function openAccount(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'scheme_id' => 'nullable|exists:schemes,id',
            'interest_rate' => 'nullable|numeric|min:0',
            'open_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $validated['branch_id'] = $member->branch_id;
        $validated['account_number'] = SavingsAccount::generateAccountNumber($member->branch_id);

        $account = SavingsAccount::create($validated);
        $this->audit('create', 'Savings', "Opened savings account for: {$member->name}");
        return $this->success('Savings account opened. Account: ' . $account->account_number,
            redirect()->route('ngo.savings.show', $account));
    }

    public function show(SavingsAccount $account)
    {
        $account->load(['member', 'branch', 'scheme']);
        $transactions = $account->transactions()->latest()->paginate(20);
        return view('ngo.savings.show', compact('account', 'transactions'));
    }

    public function deposit(Request $request, SavingsAccount $account)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($account, $validated) {
            $account->increment('balance', $validated['amount']);
            SavingsTransaction::create([
                'savings_account_id' => $account->id,
                'member_id' => $account->member_id,
                'branch_id' => $account->branch_id,
                'type' => 'deposit',
                'amount' => $validated['amount'],
                'balance_after' => $account->fresh()->balance,
                'transaction_date' => $validated['transaction_date'],
                'collected_by' => auth('admin')->id(),
                'created_by' => auth('admin')->id(),
                'remarks' => $validated['remarks'] ?? null,
                'voucher_number' => 'DEP' . date('YmdHis'),
            ]);
        });

        $this->audit('deposit', 'Savings', "Deposit ৳{$validated['amount']} for account {$account->account_number}");
        return $this->success('Deposit successful.');
    }

    public function withdraw(Request $request, SavingsAccount $account)
    {
        $validated = $request->validate([
            'amount' => "required|numeric|min:1|max:{$account->balance}",
            'transaction_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($account, $validated) {
            $account->decrement('balance', $validated['amount']);
            SavingsTransaction::create([
                'savings_account_id' => $account->id,
                'member_id' => $account->member_id,
                'branch_id' => $account->branch_id,
                'type' => 'withdrawal',
                'amount' => $validated['amount'],
                'balance_after' => $account->fresh()->balance,
                'transaction_date' => $validated['transaction_date'],
                'created_by' => auth('admin')->id(),
                'remarks' => $validated['remarks'] ?? null,
                'voucher_number' => 'WD' . date('YmdHis'),
            ]);
        });

        $this->audit('withdrawal', 'Savings', "Withdrawal ৳{$validated['amount']} from account {$account->account_number}");
        return $this->success('Withdrawal successful.');
    }

    // ======================== DPS ========================

    public function dpsIndex(Request $request)
    {
        $accounts = DpsAccount::with(['member', 'scheme', 'branch'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->search, fn($q, $s) => $q->where(function ($q2) use ($s) {
                $q2->where('account_number', 'like', "%$s%")
                    ->orWhereHas('member', fn($mq) =>
                        $mq->where('name', 'like', "%$s%")->orWhere('account_number', 'like', "%$s%")
                    );
            }))
            ->latest()->paginate(20)->withQueryString();

        $schemes = Scheme::active()->ofType('dps')->get();
        $branches = $this->branches();
        return view('ngo.savings.dps_index', compact('accounts', 'schemes', 'branches'));
    }

    public function dpsCreate()
    {
        $members = Member::active()->with('branch')->orderBy('name')->get();
        $schemes = Scheme::active()->ofType('dps')->get();
        return view('ngo.savings.dps_form', compact('members', 'schemes'));
    }

    public function openDps(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'scheme_id' => 'required|exists:schemes,id',
            'installment_amount' => 'required|numeric|min:1',
            'installment_frequency' => 'required|in:daily,weekly,monthly',
            'duration_months' => 'required|integer|min:1',
            'start_date' => 'required|date',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $scheme = Scheme::findOrFail($validated['scheme_id']);

        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $maturityDate = $startDate->copy()->addMonths($validated['duration_months']);
        $totalInstallments = $validated['duration_months'];
        $totalDeposit = $validated['installment_amount'] * $totalInstallments;
        $totalInterest = $totalDeposit * ($scheme->interest_rate / 100) * ($validated['duration_months'] / 12);

        $account = DpsAccount::create([
            ...$validated,
            'branch_id' => $member->branch_id,
            'account_number' => DpsAccount::generateAccountNumber($member->branch_id),
            'interest_rate' => $scheme->interest_rate,
            'maturity_date' => $maturityDate,
            'maturity_amount' => $totalDeposit + $totalInterest,
        ]);

        // Generate installment schedule
        $installments = [];
        for ($i = 1; $i <= $totalInstallments; $i++) {
            $installments[] = [
                'dps_account_id' => $account->id,
                'member_id' => $member->id,
                'installment_no' => $i,
                'due_date' => $startDate->copy()->addMonths($i - 1)->toDateString(),
                'amount' => $validated['installment_amount'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DpsInstallment::insert($installments);

        $this->audit('create', 'DPS', "Opened DPS for: {$member->name}");
        return $this->success('DPS account opened.', redirect()->route('ngo.savings.dps.show', $account));
    }

    public function dpsShow(DpsAccount $account)
    {
        $account->load(['member', 'scheme']);
        $installments = $account->installments()->orderBy('installment_no')->get();
        return view('ngo.savings.dps_show', compact('account', 'installments'));
    }

    public function payDpsInstallment(Request $request, DpsInstallment $installment)
    {
        $validated = $request->validate([
            'paid_date' => 'required|date',
            'fine' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($installment, $validated) {
            $installment->update([
                'status' => 'paid',
                'paid_date' => $validated['paid_date'],
                'fine' => $validated['fine'] ?? 0,
                'collected_by' => auth('admin')->id(),
                'created_by' => auth('admin')->id(),
                'voucher_number' => 'DPS' . date('YmdHis'),
            ]);
            $installment->dpsAccount->increment('total_deposited', $installment->amount);
        });

        return $this->success('Installment marked as paid.');
    }

    // ======================== FDR ========================

    public function fdrIndex(Request $request)
    {
        $accounts = FdrAccount::with(['member', 'scheme', 'branch'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->search, fn($q, $s) => $q->where(function ($q2) use ($s) {
                $q2->where('account_number', 'like', "%$s%")
                    ->orWhere('plan_code', 'like', "%$s%")
                    ->orWhereHas('member', fn($mq) =>
                        $mq->where('name', 'like', "%$s%")->orWhere('account_number', 'like', "%$s%")
                    );
            }))
            ->latest()->paginate(20)->withQueryString();

        $branches = $this->branches();
        return view('ngo.savings.fdr_index', compact('accounts', 'branches'));
    }

    public function fdrCreate()
    {
        $members = Member::active()->with('branch')->orderBy('name')->get();
        $schemes = Scheme::active()->ofType('fdr')->get();
        return view('ngo.savings.fdr_form', [
            'account' => new FdrAccount(['status' => 'pending', 'account_type' => 'individual', 'auto_renewal' => false, 'renewal_option' => 'principal', 'payment_method' => 'cash', 'deposit_tenure' => '1_year']),
            'members' => $members,
            'schemes' => $schemes,
        ]);
    }

    public function openFdr(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'scheme_id' => 'nullable|exists:schemes,id',
            'account_type' => 'required|in:individual,joint',
            'principal_amount' => 'required|numeric|min:1',
            'opening_balance' => 'nullable|numeric|min:0',
            'deposit_tenure' => 'required|in:3_months,6_months,1_year,2_years,3_years,5_years,custom',
            'custom_duration_months' => 'required_if:deposit_tenure,custom|nullable|integer|min:1',
            'interest_rate' => 'nullable|numeric|min:0|max:100',
            'start_date' => 'required|date',
            'maturity_date' => 'nullable|date|after_or_equal:start_date',
            'total_maturity' => 'nullable|numeric|min:0',
            'auto_renewal' => 'nullable|boolean',
            'renewal_option' => 'required|in:principal,principal_interest',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_banking,cheque',
            'nominee_name' => 'nullable|string|max:191',
            'nominee_relation' => 'nullable|string|max:100',
            'nominee_dob' => 'nullable|date',
            'nominee_id_type' => 'nullable|in:nid,birth_certificate,passport',
            'nominee_id_number' => 'nullable|string|max:50',
            'nominee_phone' => 'nullable|string|max:20',
            'nominee_address' => 'nullable|string',
            'nominee_photo' => 'nullable|image|max:2048',
            'nominee_nid_photo' => 'nullable|image|max:2048',
            'status' => 'required|in:pending,received,active,matured,closed,encashed',
            'remarks' => 'nullable|string',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $scheme = !empty($validated['scheme_id']) ? Scheme::find($validated['scheme_id']) : null;

        $durationMonths = FdrAccount::resolveDurationMonths(
            $validated['deposit_tenure'],
            $validated['custom_duration_months'] ?? null
        );

        $depositDate = \Carbon\Carbon::parse($validated['start_date']);
        $maturityDate = !empty($validated['maturity_date'])
            ? \Carbon\Carbon::parse($validated['maturity_date'])
            : FdrAccount::calculateMaturityDate($depositDate, $durationMonths);

        $interestRate = $validated['interest_rate'] ?? ($scheme->interest_rate ?? 0);
        $interestEarned = $validated['principal_amount'] * ($interestRate / 100) * ($durationMonths / 12);
        $totalMaturity = $validated['total_maturity'] ?? ($validated['principal_amount'] + $interestEarned);

        $data = [
            'member_id' => $member->id,
            'branch_id' => $member->branch_id,
            'scheme_id' => $scheme?->id,
            'account_number' => FdrAccount::generateAccountNumber($member->branch_id),
            'plan_code' => FdrAccount::generatePlanCode(),
            'account_type' => $validated['account_type'],
            'principal_amount' => $validated['principal_amount'],
            'opening_balance' => $validated['opening_balance'] ?? $validated['principal_amount'],
            'interest_rate' => $interestRate,
            'duration_months' => $durationMonths,
            'deposit_tenure' => $validated['deposit_tenure'],
            'custom_duration_months' => $validated['custom_duration_months'] ?? null,
            'start_date' => $depositDate,
            'maturity_date' => $maturityDate,
            'interest_earned' => $interestEarned,
            'total_maturity' => $totalMaturity,
            'auto_renewal' => $request->boolean('auto_renewal'),
            'renewal_option' => $validated['renewal_option'],
            'payment_method' => $validated['payment_method'],
            'nominee_name' => $validated['nominee_name'] ?? null,
            'nominee_relation' => $validated['nominee_relation'] ?? null,
            'nominee_dob' => $validated['nominee_dob'] ?? null,
            'nominee_id_type' => $validated['nominee_id_type'] ?? null,
            'nominee_id_number' => $validated['nominee_id_number'] ?? null,
            'nominee_phone' => $validated['nominee_phone'] ?? null,
            'nominee_address' => $validated['nominee_address'] ?? null,
            'status' => $validated['status'],
            'certificate_number' => 'FDR-CERT-' . date('YmdHis'),
            'remarks' => $validated['remarks'] ?? null,
            'created_by' => auth('admin')->id(),
        ];

        foreach (['nominee_photo', 'nominee_nid_photo'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('fdr/nominees', 'public');
            }
        }

        $account = FdrAccount::create($data);

        $this->audit('create', 'FDR', "Opened FDR {$account->account_number} for: {$member->name}");
        return $this->success('FDR account created successfully. Account: ' . $account->account_number,
            redirect()->route('ngo.savings.fdr.show', $account));
    }

    public function fdrShow(FdrAccount $account)
    {
        $account->load(['member.branch', 'scheme', 'branch']);
        return view('ngo.savings.fdr_show', compact('account'));
    }

    public function fdrEdit(FdrAccount $account)
    {
        $account->load(['member', 'scheme']);
        $members = Member::active()->with('branch')->orderBy('name')->get();
        $schemes = Scheme::active()->ofType('fdr')->get();
        return view('ngo.savings.fdr_form', compact('account', 'members', 'schemes'));
    }

    public function fdrUpdate(Request $request, FdrAccount $account)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'scheme_id' => 'nullable|exists:schemes,id',
            'account_type' => 'required|in:individual,joint',
            'principal_amount' => 'required|numeric|min:1',
            'opening_balance' => 'nullable|numeric|min:0',
            'deposit_tenure' => 'required|in:3_months,6_months,1_year,2_years,3_years,5_years,custom',
            'custom_duration_months' => 'required_if:deposit_tenure,custom|nullable|integer|min:1',
            'interest_rate' => 'nullable|numeric|min:0|max:100',
            'start_date' => 'required|date',
            'maturity_date' => 'nullable|date',
            'total_maturity' => 'nullable|numeric|min:0',
            'auto_renewal' => 'nullable|boolean',
            'renewal_option' => 'required|in:principal,principal_interest',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_banking,cheque',
            'nominee_name' => 'nullable|string|max:191',
            'nominee_relation' => 'nullable|string|max:100',
            'nominee_dob' => 'nullable|date',
            'nominee_id_type' => 'nullable|in:nid,birth_certificate,passport',
            'nominee_id_number' => 'nullable|string|max:50',
            'nominee_phone' => 'nullable|string|max:20',
            'nominee_address' => 'nullable|string',
            'nominee_photo' => 'nullable|image|max:2048',
            'nominee_nid_photo' => 'nullable|image|max:2048',
            'status' => 'required|in:pending,received,active,matured,closed,encashed,renewed',
            'close_date' => 'nullable|date',
            'closing_reason' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $durationMonths = FdrAccount::resolveDurationMonths(
            $validated['deposit_tenure'],
            $validated['custom_duration_months'] ?? null
        );

        $depositDate = \Carbon\Carbon::parse($validated['start_date']);
        $maturityDate = !empty($validated['maturity_date'])
            ? \Carbon\Carbon::parse($validated['maturity_date'])
            : FdrAccount::calculateMaturityDate($depositDate, $durationMonths);

        $interestRate = $validated['interest_rate'] ?? $account->interest_rate;
        $interestEarned = $validated['principal_amount'] * ($interestRate / 100) * ($durationMonths / 12);

        $updateData = [
            'member_id' => $member->id,
            'branch_id' => $member->branch_id,
            'scheme_id' => $validated['scheme_id'] ?? null,
            'account_type' => $validated['account_type'],
            'principal_amount' => $validated['principal_amount'],
            'opening_balance' => $validated['opening_balance'] ?? $validated['principal_amount'],
            'interest_rate' => $interestRate,
            'duration_months' => $durationMonths,
            'deposit_tenure' => $validated['deposit_tenure'],
            'custom_duration_months' => $validated['custom_duration_months'] ?? null,
            'start_date' => $depositDate,
            'maturity_date' => $maturityDate,
            'interest_earned' => $interestEarned,
            'total_maturity' => $validated['total_maturity'] ?? ($validated['principal_amount'] + $interestEarned),
            'auto_renewal' => $request->boolean('auto_renewal'),
            'renewal_option' => $validated['renewal_option'],
            'payment_method' => $validated['payment_method'],
            'nominee_name' => $validated['nominee_name'] ?? null,
            'nominee_relation' => $validated['nominee_relation'] ?? null,
            'nominee_dob' => $validated['nominee_dob'] ?? null,
            'nominee_id_type' => $validated['nominee_id_type'] ?? null,
            'nominee_id_number' => $validated['nominee_id_number'] ?? null,
            'nominee_phone' => $validated['nominee_phone'] ?? null,
            'nominee_address' => $validated['nominee_address'] ?? null,
            'status' => $validated['status'],
            'close_date' => $validated['close_date'] ?? null,
            'closing_reason' => $validated['closing_reason'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
        ];

        foreach (['nominee_photo', 'nominee_nid_photo'] as $field) {
            if ($request->hasFile($field)) {
                if ($account->$field) Storage::disk('public')->delete($account->$field);
                $updateData[$field] = $request->file($field)->store('fdr/nominees', 'public');
            }
        }

        $account->update($updateData);
        $this->audit('update', 'FDR', "Updated FDR {$account->account_number}");
        return $this->success('FDR updated successfully.', redirect()->route('ngo.savings.fdr.show', $account));
    }

    public function fdrUpdateStatus(Request $request, FdrAccount $account)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,received,active,matured,closed,encashed',
            'close_date' => 'nullable|date',
            'closing_reason' => 'nullable|string',
        ]);

        $account->update([
            'status' => $validated['status'],
            'close_date' => in_array($validated['status'], ['closed', 'encashed']) ? ($validated['close_date'] ?? now()) : null,
            'closing_reason' => $validated['closing_reason'] ?? null,
        ]);

        return $this->success('FDR status updated.');
    }
}
