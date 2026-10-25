<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Branch;
use App\Models\Ngo\Loan;
use App\Models\Ngo\LoanRepayment;
use App\Models\Ngo\Member;
use App\Models\Ngo\SavingsAccount;
use App\Models\Ngo\SavingsTransaction;
use App\Models\Ngo\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends NgoBaseController
{
    public function index()
    {
        $isSuperAdmin = auth('admin')->user()->role_id == 1;
        $branchId = $this->currentBranchId();

        // Branch-scoped or global queries
        $branchQuery = fn($model) => $isSuperAdmin ? $model::query() : $model::where('branch_id', $branchId);

        $data['total_members'] = $branchQuery(Member::class)->where('status', 'active')->count();
        $data['total_savings'] = $branchQuery(SavingsAccount::class)->sum('balance');
        $data['total_loan_outstanding'] = $branchQuery(Loan::class)->where('status', 'active')->sum('outstanding');
        $data['total_disbursed'] = $branchQuery(Loan::class)->sum('principal_amount');

        $today = today();
        $data['today_collection'] = ($isSuperAdmin
            ? LoanRepayment::whereDate('payment_date', $today)
            : LoanRepayment::where('branch_id', $branchId)->whereDate('payment_date', $today)
        )->sum('total_paid');

        $data['today_savings'] = ($isSuperAdmin
            ? SavingsTransaction::whereDate('transaction_date', $today)->where('type', 'deposit')
            : SavingsTransaction::where('branch_id', $branchId)->whereDate('transaction_date', $today)->where('type', 'deposit')
        )->sum('amount');

        // Monthly collection for chart (last 6 months)
        $data['monthly_collection'] = LoanRepayment::select(
            DB::raw("DATE_FORMAT(payment_date,'%Y-%m') as month"),
            DB::raw('SUM(total_paid) as total')
        )
        ->when(!$isSuperAdmin, fn($q) => $q->where('branch_id', $branchId))
        ->where('payment_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month');

        // Monthly savings chart
        $data['monthly_savings'] = SavingsTransaction::select(
            DB::raw("DATE_FORMAT(transaction_date,'%Y-%m') as month"),
            DB::raw('SUM(amount) as total')
        )
        ->where('type', 'deposit')
        ->when(!$isSuperAdmin, fn($q) => $q->where('branch_id', $branchId))
        ->where('transaction_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month');

        // Branch performance (super admin only)
        $data['branch_performance'] = $isSuperAdmin
            ? Branch::withCount(['members as active_members' => fn($q) => $q->where('status', 'active')])
                ->withSum(['savingsAccounts as total_savings_sum'], 'balance')
                ->withSum(['loans as outstanding_sum' => fn($q) => $q->where('status', 'active')], 'outstanding')
                ->where('status', 'active')
                ->get()
            : collect();

        $data['notifications'] = SystemNotification::forAdmin(auth('admin')->id())
            ->unread()
            ->latest()
            ->take(10)
            ->get();

        $data['defaulters_count'] = Loan::whereHas('schedules', fn($q) =>
            $q->where('status', 'overdue')
        )->when(!$isSuperAdmin, fn($q) => $q->where('branch_id', $branchId))->count();

        $data['active_loans'] = $branchQuery(Loan::class)->where('status', 'active')->count();

        return view('ngo.dashboard', $data);
    }

    public function markNotificationRead(Request $request)
    {
        SystemNotification::where('admin_id', auth('admin')->id())
            ->orWhereNull('admin_id')
            ->update(['is_read' => 1, 'read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
