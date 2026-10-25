<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ngo\LoanSchedule;
use App\Models\Ngo\SavingsTransaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $member = Auth::guard('customer')->user();

        $activeDpsCount = $member->dpsAccounts()->where('status', 'active')->count();

        $activeFdr = $member->fdrAccounts()->where('status', 'active');
        $activeFdrCount = (clone $activeFdr)->count();
        $activeFdrAmount = (clone $activeFdr)->sum('principal_amount');

        $stats = [
            'total_savings' => $member->total_savings,
            'active_dps_count' => $activeDpsCount,
            'active_fdr_count' => $activeFdrCount,
            'active_fdr_amount' => $activeFdrAmount,
            'loan_outstanding' => $member->total_loan_outstanding,
            'total_shares' => (int) ($member->total_shares ?? 0),
            'share_amount' => (float) ($member->share_amount ?? 0),
        ];

        $recentTransactions = SavingsTransaction::where('member_id', $member->id)
            ->with('savingsAccount')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $loanIds = $member->loans()->pluck('id');
        $upcomingInstallment = LoanSchedule::whereIn('loan_id', $loanIds)
            ->whereIn('status', ['pending', 'partial', 'overdue', 'due'])
            ->orderBy('due_date')
            ->with('loan')
            ->first();

        return view('customer.dashboard', compact('member', 'stats', 'recentTransactions', 'upcomingInstallment'));
    }
}
