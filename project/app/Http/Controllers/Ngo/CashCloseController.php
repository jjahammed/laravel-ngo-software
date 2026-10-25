<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\CashClose;
use Illuminate\Http\Request;

class CashCloseController extends NgoBaseController
{
    public function index(Request $request)
    {
        $closes = CashClose::with('branch')
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->approval_status, fn($q) => $q->where('approval_status', $request->approval_status))
            ->when($request->from, fn($q) => $q->whereDate('closing_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('closing_date', '<=', $request->to))
            ->latest('closing_date')
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();

        return view('ngo.cash_close.index', compact('closes', 'branches'));
    }

    public function create()
    {
        $branches = $this->branches();

        return view('ngo.cash_close.form', [
            'cashClose' => new CashClose(),
            'branches' => $branches,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->cashCloseRules());

        $validated['cash_close_number'] = CashClose::generateNumber();
        $validated['closed_by'] = auth('admin')->id();
        $validated['closing_time'] = $validated['closing_time'] ?? now()->format('H:i:s');

        $cashClose = new CashClose($validated);
        $validated['expected_closing_balance'] = $cashClose->calculateExpectedClosing();
        $validated['cash_difference'] = ($validated['physical_cash_count'] ?? 0) - $validated['expected_closing_balance'];

        $cashClose = CashClose::create($validated);
        $this->audit('create', 'CashClose', "Cash close {$cashClose->cash_close_number} — branch {$cashClose->branch_id}");

        return $this->success('Cash close recorded.', redirect()->route('ngo.cash_close.show', $cashClose));
    }

    public function show(CashClose $cashClose)
    {
        $cashClose->load('branch');

        return view('ngo.cash_close.show', compact('cashClose'));
    }

    public function approve(CashClose $cashClose)
    {
        if ($cashClose->approval_status === 'approved') {
            return $this->error('Cash close already approved.');
        }

        $cashClose->update([
            'approval_status' => 'approved',
            'verified_by' => auth('admin')->id(),
        ]);

        $this->audit('approve', 'CashClose', "Approved cash close {$cashClose->cash_close_number}");

        return $this->success('Cash close approved.');
    }

    private function cashCloseRules(): array
    {
        return [
            'branch_id' => 'required|exists:branches,id',
            'closing_date' => 'required|date',
            'opening_cash_balance' => 'required|numeric|min:0',
            'total_cash_received' => 'nullable|numeric|min:0',
            'total_cash_payment' => 'nullable|numeric|min:0',
            'total_cash_collection' => 'nullable|numeric|min:0',
            'total_cash_deposit' => 'nullable|numeric|min:0',
            'total_cash_withdrawal' => 'nullable|numeric|min:0',
            'total_expenses' => 'nullable|numeric|min:0',
            'total_income' => 'nullable|numeric|min:0',
            'physical_cash_count' => 'required|numeric|min:0',
            'difference_reason' => 'nullable|string',
            'closing_time' => 'nullable|date_format:H:i',
            'remarks' => 'nullable|string',
        ];
    }
}
