<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Member;
use App\Models\Ngo\StatementRequest;
use Illuminate\Http\Request;

class StatementRequestController extends NgoBaseController
{
    public function index(Request $request)
    {
        $requests = StatementRequest::with(['member', 'branch'])
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->statement_type, fn($q) => $q->where('statement_type', $request->statement_type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q, $s) => $q->where(fn($q2) =>
                $q2->where('statement_number', 'like', "%$s%")
                    ->orWhereHas('member', fn($q3) => $q3->where('name', 'like', "%$s%")
                        ->orWhere('account_number', 'like', "%$s%"))
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();

        return view('ngo.statement_requests.index', compact('requests', 'branches'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->with('branch')->orderBy('name')->get();

        return view('ngo.statement_requests.form', [
            'statementRequest' => new StatementRequest(),
            'members' => $members,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->statementRules());

        $member = Member::findOrFail($validated['member_id']);
        $validated['statement_number'] = StatementRequest::generateNumber();
        $validated['branch_id'] = $member->branch_id;

        $statementRequest = StatementRequest::create($validated);
        $this->audit('create', 'StatementRequest', "Statement {$statementRequest->statement_number} for member {$member->account_number}");

        return $this->success('Statement request submitted.', redirect()->route('ngo.statement_requests.show', $statementRequest));
    }

    public function show(StatementRequest $statementRequest)
    {
        $statementRequest->load(['member', 'branch']);

        return view('ngo.statement_requests.show', compact('statementRequest'));
    }

    public function updateStatus(Request $request, StatementRequest $statementRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:request,received,approved,rejected,cancelled,complete',
            'remarks' => 'nullable|string',
        ]);

        $validated['processed_by'] = auth('admin')->id();
        $statementRequest->update($validated);

        $this->audit('status', 'StatementRequest', "Statement {$statementRequest->statement_number} → {$validated['status']}");

        return $this->success('Statement status updated.');
    }

    private function statementRules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'statement_type' => 'required|in:savings,loan,dps,fdr,share',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'cost' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
        ];
    }
}
