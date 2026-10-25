<?php

namespace App\Http\Controllers\Ngo;

use App\Services\Ngo\NgoReportService;
use App\Models\Ngo\AccountHead;
use App\Models\Ngo\Branch;
use App\Models\Ngo\Loan;
use App\Models\Ngo\LoanRepayment;
use App\Models\Ngo\Member;
use App\Models\Ngo\SavingsTransaction;
use App\Models\Ngo\VoucherItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends NgoBaseController
{
    public function hub()
    {
        $categories = config('ngo_reports');
        return view('ngo.reports.hub', compact('categories'));
    }

    public function report(Request $request, string $category, string $type)
    {
        $categories = config('ngo_reports');
        if (!isset($categories[$category]['reports'][$type])) {
            return $this->error('রিপোর্ট পাওয়া যায়নি।', redirect()->route('ngo.reports.hub'));
        }

        $service = app(NgoReportService::class);
        $data = $service->run($category, $type, $request);
        $branches = $this->branches();
        $title = $categories[$category]['reports'][$type];
        $categoryTitle = $categories[$category]['title'];

        return view('ngo.reports.generic', compact('data', 'branches', 'title', 'category', 'type', 'categoryTitle'));
    }

    public function collectionReport(Request $request)
    {
        $from = $request->from ?? today()->startOfMonth()->toDateString();
        $to = $request->to ?? today()->toDateString();
        $branchId = $request->branch_id;

        $loanCollection = LoanRepayment::query()
            ->whereBetween('payment_date', [$from, $to])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->select(DB::raw("DATE(payment_date) as date"), DB::raw("SUM(total_paid) as total"), DB::raw("COUNT(*) as count"))
            ->groupBy('date')->orderBy('date')->get();

        $savingsCollection = SavingsTransaction::query()
            ->where('type', 'deposit')
            ->whereBetween('transaction_date', [$from, $to])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->select(DB::raw("DATE(transaction_date) as date"), DB::raw("SUM(amount) as total"), DB::raw("COUNT(*) as count"))
            ->groupBy('date')->orderBy('date')->get();

        $branches = $this->branches();
        return view('ngo.reports.collection', compact('loanCollection', 'savingsCollection', 'from', 'to', 'branches'));
    }

    public function defaulterList(Request $request)
    {
        $loans = Loan::with(['member.branch'])
            ->whereHas('schedules', fn($q) => $q->where('status', 'overdue'))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->withSum(['schedules as overdue_amount' => fn($q) => $q->where('status', 'overdue')], 'total_due')
            ->get();

        $branches = $this->branches();
        return view('ngo.reports.defaulters', compact('loans', 'branches'));
    }

    public function memberStatement(Request $request)
    {
        $member = null;
        $savingsTransactions = collect();
        $loanRepayments = collect();

        if ($request->account_number) {
            $member = Member::where('account_number', $request->account_number)->first();
            if ($member) {
                $savingsTransactions = $member->savingsTransactions()
                    ->when($request->from, fn($q) => $q->whereDate('transaction_date', '>=', $request->from))
                    ->when($request->to, fn($q) => $q->whereDate('transaction_date', '<=', $request->to))
                    ->orderBy('transaction_date')->get();

                $loanRepayments = $member->loans()
                    ->with(['repayments' => fn($q) => $q->when($request->from, fn($q2) => $q2->whereDate('payment_date', '>=', $request->from))
                        ->when($request->to, fn($q2) => $q2->whereDate('payment_date', '<=', $request->to))])
                    ->get()->pluck('repayments')->flatten();
            }
        }

        return view('ngo.reports.member_statement', compact('member', 'savingsTransactions', 'loanRepayments'));
    }

    public function cashBook(Request $request)
    {
        $from = $request->from ?? today()->startOfMonth()->toDateString();
        $to = $request->to ?? today()->toDateString();
        $branchId = $request->branch_id;

        // Cash head (debit = inflow, credit = outflow)
        $entries = VoucherItem::with(['voucher', 'accountHead'])
            ->whereHas('voucher', fn($q) =>
                $q->where('status', 'posted')
                    ->whereBetween('voucher_date', [$from, $to])
                    ->when($branchId, fn($q2) => $q2->where('branch_id', $branchId))
            )
            ->whereHas('accountHead', fn($q) => $q->where('name', 'like', '%cash%'))
            ->orderByRaw("(SELECT voucher_date FROM vouchers WHERE vouchers.id = voucher_items.voucher_id)")
            ->get();

        $branches = $this->branches();
        return view('ngo.reports.cash_book', compact('entries', 'from', 'to', 'branches'));
    }

    public function trialBalance(Request $request)
    {
        $asOf = $request->as_of ?? today()->toDateString();

        $heads = AccountHead::with(['voucherItems' => fn($q) =>
            $q->whereHas('voucher', fn($vq) =>
                $vq->where('status', 'posted')->whereDate('voucher_date', '<=', $asOf)
            )
        ])->get();

        $rows = $heads->map(fn($head) => [
            'head' => $head,
            'debit' => $head->voucherItems->sum('debit'),
            'credit' => $head->voucherItems->sum('credit'),
        ])->filter(fn($r) => $r['debit'] > 0 || $r['credit'] > 0);

        return view('ngo.reports.trial_balance', compact('rows', 'asOf'));
    }

    public function balanceSheet(Request $request)
    {
        $asOf = $request->as_of ?? today()->toDateString();
        $groups = ['asset' => [], 'liability' => [], 'equity' => []];

        AccountHead::where('level', 1)->whereIn('type', ['asset', 'liability', 'equity'])
            ->with(['children', 'voucherItems' => fn($q) =>
                $q->whereHas('voucher', fn($vq) => $vq->where('status', 'posted')->whereDate('voucher_date', '<=', $asOf))
            ])->get()->each(fn($head) => $groups[$head->type][] = $head);

        return view('ngo.reports.balance_sheet', compact('groups', 'asOf'));
    }

    public function incomeExpense(Request $request)
    {
        $from = $request->from ?? today()->startOfYear()->toDateString();
        $to = $request->to ?? today()->toDateString();

        $income = AccountHead::ofType('income')->with(['voucherItems' => fn($q) =>
            $q->whereHas('voucher', fn($vq) =>
                $vq->where('status', 'posted')->whereBetween('voucher_date', [$from, $to])
            )
        ])->get();

        $expense = AccountHead::ofType('expense')->with(['voucherItems' => fn($q) =>
            $q->whereHas('voucher', fn($vq) =>
                $vq->where('status', 'posted')->whereBetween('voucher_date', [$from, $to])
            )
        ])->get();

        return view('ngo.reports.income_expense', compact('income', 'expense', 'from', 'to'));
    }

    public function branchPerformance(Request $request)
    {
        $from = $request->from ?? today()->startOfMonth()->toDateString();
        $to = $request->to ?? today()->toDateString();

        $branches = Branch::withCount(['members as active_members' => fn($q) => $q->where('status', 'active')])
            ->withSum(['savingsAccounts as total_savings'], 'balance')
            ->withSum(['loans as total_outstanding' => fn($q) => $q->where('status', 'active')], 'outstanding')
            ->withSum(['loans as total_disbursed'], 'principal_amount')
            ->where('status', 'active')
            ->get();

        return view('ngo.reports.branch_performance', compact('branches', 'from', 'to'));
    }
}
