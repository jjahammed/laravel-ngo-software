<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Employee;
use App\Models\Ngo\InternalNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoticeController extends NgoBaseController
{
    public function index(Request $request)
    {
        $notices = InternalNotice::with('branch')
            ->when($request->notice_type, fn($q) => $q->where('notice_type', $request->notice_type))
            ->when($request->notice_status, fn($q) => $q->where('notice_status', $request->notice_status))
            ->when($request->branch_id, fn($q) => $q->where('applicable_branch_id', $request->branch_id))
            ->when($request->search, fn($q, $s) => $q->where(fn($q2) =>
                $q2->where('notice_number', 'like', "%$s%")
                    ->orWhere('title', 'like', "%$s%")
            ))
            ->latest('notice_date')
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();

        return view('ngo.notices.index', compact('notices', 'branches'));
    }

    public function create()
    {
        $branches = $this->branches();
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.notices.form', [
            'notice' => new InternalNotice(),
            'branches' => $branches,
            'employees' => $employees,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->noticeRules());

        $validated['notice_number'] = InternalNotice::generateNoticeNumber();
        $validated['individual_number'] = InternalNotice::generateIndividualNumber();
        $validated['notice_date'] = $validated['notice_date'] ?? today()->toDateString();

        if ($request->has('applicable_employee_ids')) {
            $validated['applicable_employees'] = json_encode($request->applicable_employee_ids);
        }

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('notices', 'public');
        }

        $notice = InternalNotice::create($validated);
        $this->audit('create', 'Notice', "Notice {$notice->notice_number} — {$notice->title}");

        return $this->success('Notice created.', redirect()->route('ngo.notices.show', $notice));
    }

    public function show(InternalNotice $notice)
    {
        $notice->load('branch');

        return view('ngo.notices.show', compact('notice'));
    }

    public function edit(InternalNotice $notice)
    {
        $branches = $this->branches();
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.notices.form', compact('notice', 'branches', 'employees'));
    }

    public function update(Request $request, InternalNotice $notice)
    {
        $validated = $request->validate($this->noticeRules());

        if ($request->has('applicable_employee_ids')) {
            $validated['applicable_employees'] = json_encode($request->applicable_employee_ids);
        }

        if ($request->hasFile('attachment')) {
            if ($notice->attachment) {
                Storage::disk('public')->delete($notice->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('notices', 'public');
        }

        $notice->update($validated);
        $this->audit('update', 'Notice', "Updated notice {$notice->notice_number}");

        return $this->success('Notice updated.', redirect()->route('ngo.notices.show', $notice));
    }

    public function publish(InternalNotice $notice)
    {
        $notice->update([
            'notice_status' => 'published',
            'published_by' => auth('admin')->id(),
        ]);

        $this->audit('publish', 'Notice', "Published notice {$notice->notice_number}");

        return $this->success('Notice published.');
    }

    private function noticeRules(): array
    {
        return [
            'title' => 'required|string|max:191',
            'notice_type' => 'required|in:general,holiday,meeting,training,emergency,policy,circular,department_notice',
            'branch_notice' => 'nullable|boolean',
            'description' => 'nullable|string',
            'notice_date' => 'nullable|date',
            'effective_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:effective_date',
            'applicable_branch_id' => 'nullable|exists:branches,id',
            'applicable_department' => 'nullable|string|max:100',
            'applicable_employee_ids' => 'nullable|array',
            'applicable_employee_ids.*' => 'exists:employees,id',
            'attachment' => 'nullable|file|max:5120',
            'approval_by' => 'nullable|integer',
            'notice_status' => 'nullable|in:draft,published,expired,cancelled',
            'remarks' => 'nullable|string',
        ];
    }
}
