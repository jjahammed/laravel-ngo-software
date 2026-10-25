<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ngo\DpsAccount;
use App\Models\Ngo\FdrAccount;
use App\Models\Ngo\SavingsAccount;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    protected function member()
    {
        return Auth::guard('customer')->user();
    }

    protected function authorizeOwnership($model): void
    {
        if (! $model || (int) $model->member_id !== (int) $this->member()->id) {
            abort(403, 'আপনি এই তথ্য দেখার অনুমতিপ্রাপ্ত নন।');
        }
    }

    // ---------------- SAVINGS ----------------
    public function savings()
    {
        $member = $this->member();
        $accounts = $member->savingsAccounts()->with('scheme')->orderByDesc('id')->get();
        $totalBalance = $accounts->sum('balance');

        return view('customer.savings', compact('member', 'accounts', 'totalBalance'));
    }

    public function savingsShow(SavingsAccount $account)
    {
        $this->authorizeOwnership($account);

        $account->load('scheme', 'branch');
        $transactions = $account->transactions()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(25);

        return view('customer.savings_show', compact('account', 'transactions'));
    }

    // ---------------- DPS ----------------
    public function dps()
    {
        $member = $this->member();
        $accounts = $member->dpsAccounts()->with('scheme')->orderByDesc('id')->get();

        return view('customer.dps', compact('member', 'accounts'));
    }

    public function dpsShow(DpsAccount $account)
    {
        $this->authorizeOwnership($account);

        $account->load('scheme', 'branch');
        $installments = $account->installments()->orderBy('installment_no')->get();

        return view('customer.dps_show', compact('account', 'installments'));
    }

    // ---------------- FDR ----------------
    public function fdr()
    {
        $member = $this->member();
        $accounts = $member->fdrAccounts()->with('scheme')->orderByDesc('id')->get();

        return view('customer.fdr', compact('member', 'accounts'));
    }

    public function fdrShow(FdrAccount $account)
    {
        $this->authorizeOwnership($account);

        $account->load('scheme', 'branch');

        return view('customer.fdr_show', compact('account'));
    }

    // ---------------- SHARES ----------------
    public function shares()
    {
        $member = $this->member();
        $transactions = $member->shareTransactions()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalShares = (int) ($member->total_shares ?? 0);
        $totalAmount = (float) ($member->share_amount ?? 0);

        return view('customer.shares', compact('member', 'transactions', 'totalShares', 'totalAmount'));
    }
}
