<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ngo\LoanRepayment;
use App\Models\Ngo\SavingsTransaction;
use App\Models\Ngo\StatementRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatementController extends Controller
{
    protected function member()
    {
        return Auth::guard('customer')->user();
    }

    public function passbook()
    {
        $member = $this->member();

        $savings = SavingsTransaction::where('member_id', $member->id)
            ->with('savingsAccount')
            ->get()
            ->map(function ($t) {
                return (object) [
                    'date' => $t->transaction_date,
                    'category' => 'সঞ্চয়',
                    'reference' => optional($t->savingsAccount)->account_number,
                    'particulars' => $t->type === 'deposit' ? 'জমা' : ($t->type === 'withdraw' ? 'উত্তোলন' : $t->type),
                    'debit' => $t->type === 'withdraw' ? (float) $t->amount : 0,
                    'credit' => $t->type !== 'withdraw' ? (float) $t->amount : 0,
                    'balance' => $t->balance_after,
                    'voucher' => $t->voucher_number,
                ];
            });

        $loanIds = $member->loans()->pluck('id');
        $repayments = LoanRepayment::whereIn('loan_id', $loanIds)
            ->with('loan')
            ->get()
            ->map(function ($r) {
                return (object) [
                    'date' => $r->payment_date,
                    'category' => 'ঋণ',
                    'reference' => optional($r->loan)->loan_number,
                    'particulars' => 'ঋণ কিস্তি পরিশোধ',
                    'debit' => 0,
                    'credit' => (float) $r->total_paid,
                    'balance' => $r->outstanding_after,
                    'voucher' => $r->voucher_number,
                ];
            });

        $entries = $savings->concat($repayments)
            ->sortBy(fn ($e) => optional($e->date)->timestamp ?? 0)
            ->values();

        return view('customer.passbook', compact('member', 'entries'));
    }

    public function requests()
    {
        $member = $this->member();
        $requests = StatementRequest::where('member_id', $member->id)
            ->orderByDesc('id')
            ->paginate(15);

        return view('customer.statements', compact('member', 'requests'));
    }

    public function requestStore(Request $request)
    {
        $member = $this->member();

        $data = $request->validate([
            'statement_type' => 'required|in:' . implode(',', array_keys(StatementRequest::TYPE_LABELS)),
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'remarks' => 'nullable|string|max:1000',
        ]);

        StatementRequest::create([
            'statement_number' => StatementRequest::generateNumber(),
            'member_id' => $member->id,
            'branch_id' => $member->branch_id,
            'statement_type' => $data['statement_type'],
            'from_date' => $data['from_date'] ?? null,
            'to_date' => $data['to_date'] ?? null,
            'cost' => 0,
            'status' => 'request',
            'remarks' => $data['remarks'] ?? null,
        ]);

        return redirect()->route('customer.statements')
            ->with('success', 'স্টেটমেন্ট অনুরোধ সফলভাবে জমা হয়েছে।');
    }
}
