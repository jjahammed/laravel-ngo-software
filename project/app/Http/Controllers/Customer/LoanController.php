<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ngo\Loan;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    protected function member()
    {
        return Auth::guard('customer')->user();
    }

    public function index()
    {
        $member = $this->member();
        $loans = $member->loans()->with('scheme')->orderByDesc('id')->get();

        return view('customer.loans', compact('member', 'loans'));
    }

    public function show(Loan $loan)
    {
        if ((int) $loan->member_id !== (int) $this->member()->id) {
            abort(403, 'আপনি এই তথ্য দেখার অনুমতিপ্রাপ্ত নন।');
        }

        $loan->load('scheme', 'branch', 'schedules', 'repayments');

        return view('customer.loan_show', compact('loan'));
    }
}
