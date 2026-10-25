<?php

namespace App\Services\Ngo;

use App\Models\Ngo\AccountHead;
use App\Models\Ngo\Attendance;
use App\Models\Ngo\Branch;
use App\Models\Ngo\CashClose;
use App\Models\Ngo\CollectionEntry;
use App\Models\Ngo\CollectionSheet;
use App\Models\Ngo\DpsAccount;
use App\Models\Ngo\DpsInstallment;
use App\Models\Ngo\Employee;
use App\Models\Ngo\EmployeeLocationTracking;
use App\Models\Ngo\EmployeeTask;
use App\Models\Ngo\FdrAccount;
use App\Models\Ngo\LeaveRequest;
use App\Models\Ngo\Loan;
use App\Models\Ngo\LoanApplication;
use App\Models\Ngo\LoanRepayment;
use App\Models\Ngo\LoanSchedule;
use App\Models\Ngo\LoginHistory;
use App\Models\Ngo\Member;
use App\Models\Ngo\MemberDocument;
use App\Models\Ngo\SalarySheet;
use App\Models\Ngo\SalarySheetItem;
use App\Models\Ngo\SavingsAccount;
use App\Models\Ngo\SavingsTransaction;
use App\Models\Ngo\ShareTransaction;
use App\Models\Ngo\SupportTicket;
use App\Models\Ngo\Voucher;
use App\Models\Ngo\VoucherItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NgoReportService
{
    protected array $filters = [];

    protected Carbon $from;

    protected Carbon $to;

    protected Carbon $asOf;

    protected ?int $branchId = null;

    public function run(string $category, string $type, Request $request): array
    {
        $this->resolveFilters($request);
        $title = $this->resolveTitle($category, $type);

        $result = match ($category) {
            'customer' => $this->customerReport($type, $request),
            'savings' => $this->savingsReport($type, $request),
            'dps' => $this->dpsReport($type, $request),
            'fdr' => $this->fdrReport($type, $request),
            'loan' => $this->loanReport($type, $request),
            'share' => $this->shareReport($type, $request),
            'employee' => $this->employeeReport($type, $request),
            'financial' => $this->financialReport($type, $request),
            'document' => $this->documentReport($type, $request),
            'branch' => $this->branchReport($type, $request),
            'complaint' => $this->complaintReport($type, $request),
            default => $this->emptyReport($title),
        };

        return array_merge(['title' => $title, 'filters' => $this->filters], $result);
    }

    // -------------------------------------------------------------------------
    // Filter & result helpers
    // -------------------------------------------------------------------------

    protected function resolveFilters(Request $request): void
    {
        $this->from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : today()->startOfMonth();
        $this->to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : today()->endOfDay();
        $this->asOf = $request->filled('as_of')
            ? Carbon::parse($request->as_of)->endOfDay()
            : today()->endOfDay();
        $this->branchId = $request->filled('branch_id') ? (int) $request->branch_id : null;

        $this->filters = [
            'from' => $this->from->toDateString(),
            'to' => $this->to->toDateString(),
            'branch_id' => $this->branchId,
            'as_of' => $this->asOf->toDateString(),
        ];
    }

    protected function resolveTitle(string $category, string $type): string
    {
        $config = config('ngo_reports', []);

        return $config[$category]['reports'][$type]
            ?? $config[$category]['title']
            ?? 'রিপোর্ট';
    }

    protected function makeResult(array $columns, array $rows, ?array $summary = null): array
    {
        $result = ['columns' => $columns, 'rows' => $rows];
        if ($summary !== null) {
            $result['summary'] = $summary;
        }

        return $result;
    }

    protected function emptyReport(string $title, ?array $columns = null): array
    {
        return $this->makeResult($columns ?? [['key' => 'message', 'label' => 'বিবরণ']], [
            ['message' => $title . ' — কোনো তথ্য পাওয়া যায়নি'],
        ]);
    }

    protected function fmtDate($date): string
    {
        return $date ? Carbon::parse($date)->format('d-m-Y') : '';
    }

    protected function fmtMoney($amount): string
    {
        return number_format((float) $amount, 2);
    }

    protected function genderLabel(?string $gender): string
    {
        return match ($gender) {
            'male' => 'পুরুষ',
            'female' => 'মহিলা',
            'other' => 'অন্যান্য',
            default => (string) $gender,
        };
    }

    protected function branchName(?int $branchId): string
    {
        if (!$branchId) {
            return '';
        }

        static $cache = [];
        if (!isset($cache[$branchId])) {
            $cache[$branchId] = Branch::find($branchId)?->name ?? '';
        }

        return $cache[$branchId];
    }

    protected function applyBranch(Builder $query, string $column = 'branch_id'): Builder
    {
        if ($this->branchId) {
            $query->where($column, $this->branchId);
        }

        return $query;
    }

    protected function applyDateRange(Builder $query, string $column): Builder
    {
        return $query->whereBetween($column, [$this->from->toDateString(), $this->to->toDateString()]);
    }

    // -------------------------------------------------------------------------
    // Base query helpers
    // -------------------------------------------------------------------------

    protected function memberQuery(Request $request): Builder
    {
        $q = Member::query()->with('branch');
        $this->applyBranch($q);
        if ($request->filled('member_id')) {
            $q->where('id', $request->member_id);
        }

        return $q;
    }

    protected function savingsAccountQuery(Request $request): Builder
    {
        $q = SavingsAccount::query()->with(['member', 'branch']);
        $this->applyBranch($q);
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function savingsTransactionQuery(Request $request): Builder
    {
        $q = SavingsTransaction::query()->with(['member', 'savingsAccount']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'transaction_date');
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function dpsAccountQuery(Request $request): Builder
    {
        $q = DpsAccount::query()->with(['member', 'branch']);
        $this->applyBranch($q);
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function dpsInstallmentQuery(Request $request): Builder
    {
        $q = DpsInstallment::query()->with(['member', 'dpsAccount']);
        $this->applyDateRange($q, 'due_date');
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }
        if ($this->branchId) {
            $q->whereHas('dpsAccount', fn ($b) => $b->where('branch_id', $this->branchId));
        }

        return $q;
    }

    protected function fdrAccountQuery(Request $request): Builder
    {
        $q = FdrAccount::query()->with(['member', 'branch']);
        $this->applyBranch($q);
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function loanQuery(Request $request): Builder
    {
        $q = Loan::query()->with(['member', 'branch', 'scheme']);
        $this->applyBranch($q);
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function loanApplicationQuery(Request $request): Builder
    {
        $q = LoanApplication::query()->with(['member', 'branch', 'scheme']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'application_date');
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function loanRepaymentQuery(Request $request): Builder
    {
        $q = LoanRepayment::query()->with(['loan.member', 'loan']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'payment_date');
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function loanScheduleQuery(Request $request): Builder
    {
        $q = LoanSchedule::query()->with('loan.member');
        if ($request->filled('member_id')) {
            $q->whereHas('loan', fn ($b) => $b->where('member_id', $request->member_id));
        }
        if ($this->branchId) {
            $q->whereHas('loan', fn ($b) => $b->where('branch_id', $this->branchId));
        }

        return $q;
    }

    protected function shareTransactionQuery(Request $request): Builder
    {
        $q = ShareTransaction::query()->with(['member', 'branch']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'transaction_date');
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function employeeQuery(Request $request): Builder
    {
        $q = Employee::query()->with('branch');
        $this->applyBranch($q);
        if ($request->filled('employee_id')) {
            $q->where('id', $request->employee_id);
        }

        return $q;
    }

    protected function attendanceQuery(Request $request): Builder
    {
        $q = Attendance::query()->with('employee.branch');
        $this->applyDateRange($q, 'attendance_date');
        if ($request->filled('employee_id')) {
            $q->where('employee_id', $request->employee_id);
        }
        if ($this->branchId) {
            $q->whereHas('employee', fn ($b) => $b->where('branch_id', $this->branchId));
        }

        return $q;
    }

    protected function leaveQuery(Request $request): Builder
    {
        $q = LeaveRequest::query()->with('employee.branch');
        $this->applyDateRange($q, 'from_date');
        if ($request->filled('employee_id')) {
            $q->where('employee_id', $request->employee_id);
        }
        if ($this->branchId) {
            $q->whereHas('employee', fn ($b) => $b->where('branch_id', $this->branchId));
        }

        return $q;
    }

    protected function voucherQuery(): Builder
    {
        $q = Voucher::query()->with(['branch', 'items.accountHead']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'voucher_date');

        return $q->where('status', 'posted');
    }

    protected function voucherItemQuery(?string $accountType = null): Builder
    {
        $q = VoucherItem::query()
            ->with(['voucher.branch', 'accountHead'])
            ->whereHas('voucher', function ($vq) {
                $vq->where('status', 'posted')
                    ->whereBetween('voucher_date', [$this->from->toDateString(), $this->to->toDateString()]);
                if ($this->branchId) {
                    $vq->where('branch_id', $this->branchId);
                }
            });

        if ($accountType) {
            $q->whereHas('accountHead', fn ($aq) => $aq->where('type', $accountType));
        }

        return $q;
    }

    protected function collectionSheetQuery(Request $request): Builder
    {
        $q = CollectionSheet::query()->with(['branch', 'entries.member']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'collection_date');

        return $q;
    }

    protected function cashCloseQuery(): Builder
    {
        $q = CashClose::query()->with('branch');
        $this->applyBranch($q);
        $this->applyDateRange($q, 'closing_date');

        return $q;
    }

    protected function documentQuery(Request $request): Builder
    {
        $q = MemberDocument::query()->with(['member', 'branch']);
        $this->applyBranch($q);
        if ($request->filled('member_id')) {
            $q->where('member_id', $request->member_id);
        }

        return $q;
    }

    protected function supportTicketQuery(Request $request): Builder
    {
        $q = SupportTicket::query()->with(['member', 'branch', 'assignedOfficer']);
        $this->applyBranch($q);
        $this->applyDateRange($q, 'complaint_date');

        return $q;
    }

    protected function loginHistoryQuery(): Builder
    {
        return LoginHistory::query()
            ->whereBetween('login_at', [$this->from, $this->to]);
    }

    protected function memberListColumns(): array
    {
        return [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'name', 'label' => 'নাম'],
            ['key' => 'phone', 'label' => 'ফোন'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'gender', 'label' => 'লিঙ্গ'],
            ['key' => 'join_date', 'label' => 'যোগদান'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
    }

    protected function mapMemberRow(Member $m): array
    {
        return [
            'account_number' => $m->account_number,
            'name' => $m->name,
            'phone' => $m->phone,
            'branch' => $m->branch?->name ?? '',
            'gender' => $this->genderLabel($m->gender),
            'join_date' => $this->fmtDate($m->join_date),
            'status' => $m->status,
        ];
    }

    protected function branchWiseAggregate(string $model, string $sumColumn, ?callable $constraint = null): array
    {
        $q = $model::query()
            ->select('branch_id', DB::raw("SUM({$sumColumn}) as total"), DB::raw('COUNT(*) as count'))
            ->groupBy('branch_id');
        if ($this->branchId) {
            $q->where('branch_id', $this->branchId);
        }
        if ($constraint) {
            $constraint($q);
        }
        $branches = Branch::pluck('name', 'id');

        return $q->get()->map(fn ($r) => [
            'branch' => $branches[$r->branch_id] ?? $r->branch_id,
            'count' => $r->count,
            'total' => $this->fmtMoney($r->total),
        ])->all();
    }

    // -------------------------------------------------------------------------
    // Customer reports
    // -------------------------------------------------------------------------

    protected function customerReport(string $type, Request $request): array
    {
        return match ($type) {
            'customer_list' => $this->customerList($request),
            'active_customer' => $this->customerByStatus($request, 'active'),
            'inactive_customer' => $this->customerByStatus($request, 'inactive'),
            'registration' => $this->customerRegistration($request),
            'growth' => $this->customerGrowth($request),
            'closure' => $this->customerClosure($request),
            'branch_wise' => $this->customerBranchWise($request),
            'gender_wise' => $this->customerGenderWise($request),
            'referral' => $this->customerReferral($request),
            'statement' => $this->customerStatement($request),
            'ledger' => $this->customerLedger($request),
            'transaction' => $this->customerTransaction($request),
            'savings_statement' => $this->customerSavingsStatement($request),
            'loan_statement' => $this->customerLoanStatement($request),
            'dps_statement' => $this->customerDpsStatement($request),
            'fdr_statement' => $this->customerFdrStatement($request),
            'share_statement' => $this->customerShareStatement($request),
            'collection_statement' => $this->customerCollectionStatement($request),
            'balance' => $this->customerBalance($request),
            'passbook' => $this->customerPassbook($request),
            'outstanding' => $this->customerOutstanding($request),
            default => $this->emptyReport($this->resolveTitle('customer', $type)),
        };
    }

    protected function customerList(Request $request): array
    {
        $cols = $this->memberListColumns();
        $rows = $this->memberQuery($request)->orderBy('account_number')->get()
            ->map(fn ($m) => $this->mapMemberRow($m))->all();

        return $this->makeResult($cols, $rows, ['total' => count($rows)]);
    }

    protected function customerByStatus(Request $request, string $status): array
    {
        $cols = $this->memberListColumns();
        $rows = $this->memberQuery($request)->where('status', $status)->orderBy('name')->get()
            ->map(fn ($m) => $this->mapMemberRow($m))->all();

        return $this->makeResult($cols, $rows, ['total' => count($rows)]);
    }

    protected function customerRegistration(Request $request): array
    {
        $cols = $this->memberListColumns();
        $rows = $this->memberQuery($request)
            ->whereBetween('join_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->orderBy('join_date')->get()
            ->map(fn ($m) => $this->mapMemberRow($m))->all();

        return $this->makeResult($cols, $rows, ['total' => count($rows)]);
    }

    protected function customerGrowth(Request $request): array
    {
        $cols = [
            ['key' => 'month', 'label' => 'মাস'],
            ['key' => 'new_members', 'label' => 'নতুন সদস্য'],
        ];
        $q = $this->memberQuery($request)
            ->select(DB::raw("DATE_FORMAT(join_date, '%Y-%m') as month"), DB::raw('COUNT(*) as new_members'))
            ->whereBetween('join_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->groupBy('month')->orderBy('month');
        $rows = $q->get()->map(fn ($r) => ['month' => $r->month, 'new_members' => $r->new_members])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerClosure(Request $request): array
    {
        $cols = $this->memberListColumns();
        $rows = $this->memberQuery($request)->whereIn('status', ['inactive', 'suspended'])->get()
            ->map(fn ($m) => $this->mapMemberRow($m))->all();

        return $this->makeResult($cols, $rows, ['total' => count($rows)]);
    }

    protected function customerBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'total', 'label' => 'সদস্য সংখ্যা'],
        ];
        $rows = $this->branchWiseAggregate(Member::class, 'id');

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'total' => $r['count'],
        ], $rows));
    }

    protected function customerGenderWise(Request $request): array
    {
        $cols = [
            ['key' => 'gender', 'label' => 'লিঙ্গ'],
            ['key' => 'total', 'label' => 'সংখ্যা'],
        ];
        $rows = $this->memberQuery($request)
            ->select('gender', DB::raw('COUNT(*) as total'))
            ->groupBy('gender')->get()
            ->map(fn ($r) => ['gender' => $this->genderLabel($r->gender), 'total' => $r->total])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerReferral(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'name', 'label' => 'নাম'],
            ['key' => 'remarks', 'label' => 'রেফারেল/মন্তব্য'],
        ];
        $rows = $this->memberQuery($request)->whereNotNull('remarks')->where('remarks', '!=', '')->get()
            ->map(fn ($m) => [
                'account_number' => $m->account_number,
                'name' => $m->name,
                'remarks' => $m->remarks,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerStatement(Request $request): array
    {
        return $this->customerBalance($request);
    }

    protected function customerLedger(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'description', 'label' => 'বিবরণ'],
            ['key' => 'debit', 'label' => 'ডেবিট'],
            ['key' => 'credit', 'label' => 'ক্রেডিট'],
        ];
        $rows = [];
        foreach ($this->savingsTransactionQuery($request)->orderBy('transaction_date')->get() as $t) {
            $rows[] = [
                'date' => $this->fmtDate($t->transaction_date),
                'type' => 'সঞ্চয়',
                'description' => $t->type . ' - ' . ($t->remarks ?? ''),
                'debit' => in_array($t->type, ['withdraw', 'withdrawal']) ? $this->fmtMoney($t->amount) : '',
                'credit' => in_array($t->type, ['deposit', 'interest']) ? $this->fmtMoney($t->amount) : '',
            ];
        }
        foreach ($this->loanRepaymentQuery($request)->orderBy('payment_date')->get() as $r) {
            $rows[] = [
                'date' => $this->fmtDate($r->payment_date),
                'type' => 'ঋণ',
                'description' => 'ঋণ পরিশোধ - ' . ($r->loan?->loan_number ?? ''),
                'debit' => '',
                'credit' => $this->fmtMoney($r->total_paid),
            ];
        }

        return $this->makeResult($cols, $rows);
    }

    protected function customerTransaction(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'module', 'label' => 'মডিউল'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'remarks', 'label' => 'মন্তব্য'],
        ];
        $rows = [];
        foreach ($this->savingsTransactionQuery($request)->get() as $t) {
            $rows[] = ['date' => $this->fmtDate($t->transaction_date), 'module' => 'সঞ্চয়', 'amount' => $this->fmtMoney($t->amount), 'remarks' => $t->remarks ?? ''];
        }
        foreach ($this->shareTransactionQuery($request)->get() as $t) {
            $rows[] = ['date' => $this->fmtDate($t->transaction_date), 'module' => 'শেয়ার', 'amount' => $this->fmtMoney($t->total_amount), 'remarks' => $t->remarks ?? ''];
        }

        return $this->makeResult($cols, $rows);
    }

    protected function customerSavingsStatement(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'balance', 'label' => 'ব্যালেন্স'],
        ];
        $rows = $this->savingsTransactionQuery($request)->orderBy('transaction_date')->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->transaction_date),
                'account' => $t->savingsAccount?->account_number ?? '',
                'type' => $t->type,
                'amount' => $this->fmtMoney($t->amount),
                'balance' => $this->fmtMoney($t->balance_after),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerLoanStatement(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'principal', 'label' => 'মূল'],
            ['key' => 'interest', 'label' => 'সুদ'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = $this->loanRepaymentQuery($request)->orderBy('payment_date')->get()
            ->map(fn ($r) => [
                'loan_number' => $r->loan?->loan_number ?? '',
                'date' => $this->fmtDate($r->payment_date),
                'principal' => $this->fmtMoney($r->principal_paid),
                'interest' => $this->fmtMoney($r->interest_paid),
                'total' => $this->fmtMoney($r->total_paid),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerDpsStatement(Request $request): array
    {
        $cols = [
            ['key' => 'account', 'label' => 'ডিপিএস হিসাব'],
            ['key' => 'installment', 'label' => 'কিস্তি'],
            ['key' => 'due_date', 'label' => 'নির্ধারিত'],
            ['key' => 'paid_date', 'label' => 'পরিশোধ'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->dpsInstallmentQuery($request)->orderBy('due_date')->get()
            ->map(fn ($i) => [
                'account' => $i->dpsAccount?->account_number ?? '',
                'installment' => $i->installment_no,
                'due_date' => $this->fmtDate($i->due_date),
                'paid_date' => $this->fmtDate($i->paid_date),
                'amount' => $this->fmtMoney($i->amount),
                'status' => $i->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerFdrStatement(Request $request): array
    {
        $cols = [
            ['key' => 'account', 'label' => 'এফডিআর হিসাব'],
            ['key' => 'principal', 'label' => 'মূল'],
            ['key' => 'start_date', 'label' => 'শুরু'],
            ['key' => 'maturity_date', 'label' => 'পরিপক্ক'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->fdrAccountQuery($request)->orderBy('start_date')->get()
            ->map(fn ($a) => [
                'account' => $a->account_number,
                'principal' => $this->fmtMoney($a->principal_amount),
                'start_date' => $this->fmtDate($a->start_date),
                'maturity_date' => $this->fmtDate($a->maturity_date),
                'status' => $a->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerShareStatement(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'shares', 'label' => 'শেয়ার'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = $this->shareTransactionQuery($request)->orderBy('transaction_date')->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->transaction_date),
                'type' => $t->type,
                'shares' => $t->shares,
                'amount' => $this->fmtMoney($t->total_amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerCollectionStatement(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'savings', 'label' => 'সঞ্চয়'],
            ['key' => 'loan', 'label' => 'ঋণ'],
            ['key' => 'dps', 'label' => 'ডিপিএস'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = CollectionEntry::query()
            ->with('sheet')
            ->whereHas('sheet', function ($q) use ($request) {
                $this->applyDateRange($q, 'collection_date');
                $this->applyBranch($q);
            })
            ->when($request->filled('member_id'), fn ($q) => $q->where('member_id', $request->member_id))
            ->get()
            ->map(fn ($e) => [
                'date' => $this->fmtDate($e->sheet?->collection_date),
                'savings' => $this->fmtMoney($e->savings_amount),
                'loan' => $this->fmtMoney($e->loan_repayment),
                'dps' => $this->fmtMoney($e->dps_amount),
                'total' => $this->fmtMoney($e->total),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerBalance(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'name', 'label' => 'নাম'],
            ['key' => 'savings', 'label' => 'সঞ্চয়'],
            ['key' => 'loan_outstanding', 'label' => 'ঋণ বকেয়া'],
            ['key' => 'shares', 'label' => 'শেয়ার'],
        ];
        $rows = $this->memberQuery($request)->get()->map(function ($m) {
            return [
                'account_number' => $m->account_number,
                'name' => $m->name,
                'savings' => $this->fmtMoney($m->total_savings),
                'loan_outstanding' => $this->fmtMoney($m->total_loan_outstanding),
                'shares' => $m->total_shares,
            ];
        })->all();

        return $this->makeResult($cols, $rows);
    }

    protected function customerPassbook(Request $request): array
    {
        return $this->customerSavingsStatement($request);
    }

    protected function customerOutstanding(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'name', 'label' => 'নাম'],
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'outstanding', 'label' => 'বকেয়া'],
        ];
        $rows = $this->loanQuery($request)->where('status', 'active')->where('outstanding', '>', 0)->get()
            ->map(fn ($l) => [
                'account_number' => $l->member?->account_number ?? '',
                'name' => $l->member?->name ?? '',
                'loan_number' => $l->loan_number,
                'outstanding' => $this->fmtMoney($l->outstanding),
            ])->all();

        return $this->makeResult($cols, $rows, ['total_outstanding' => $this->fmtMoney(collect($rows)->sum(fn ($r) => (float) str_replace(',', '', $r['outstanding'])))]);
    }

    // -------------------------------------------------------------------------
    // Savings reports
    // -------------------------------------------------------------------------

    protected function savingsReport(string $type, Request $request): array
    {
        return match ($type) {
            'account' => $this->savingsAccountReport($request),
            'collection' => $this->savingsCollectionReport($request),
            'balance' => $this->savingsBalanceReport($request),
            'closing' => $this->savingsClosingReport($request),
            'due' => $this->savingsDueReport($request),
            'transaction' => $this->savingsTransactionReport($request),
            'branch_wise' => $this->savingsBranchWise($request),
            'daily' => $this->savingsPeriodReport($request, 'day'),
            'monthly' => $this->savingsPeriodReport($request, 'month'),
            'yearly' => $this->savingsPeriodReport($request, 'year'),
            default => $this->emptyReport($this->resolveTitle('savings', $type)),
        };
    }

    protected function savingsAccountReport(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'balance', 'label' => 'ব্যালেন্স'],
            ['key' => 'open_date', 'label' => 'খোলার তারিখ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->savingsAccountQuery($request)->orderBy('account_number')->get()
            ->map(fn ($a) => [
                'account_number' => $a->account_number,
                'member' => $a->member?->name ?? '',
                'branch' => $a->branch?->name ?? '',
                'balance' => $this->fmtMoney($a->balance),
                'open_date' => $this->fmtDate($a->open_date),
                'status' => $a->status,
            ])->all();

        return $this->makeResult($cols, $rows, ['total_balance' => $this->fmtMoney(collect($rows)->sum(fn ($r) => (float) str_replace(',', '', $r['balance'])))]);
    }

    protected function savingsCollectionReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = $this->savingsTransactionQuery($request)->where('type', 'deposit')->orderBy('transaction_date')->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->transaction_date),
                'account' => $t->savingsAccount?->account_number ?? '',
                'member' => $t->member?->name ?? '',
                'amount' => $this->fmtMoney($t->amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function savingsBalanceReport(Request $request): array
    {
        return $this->savingsAccountReport($request);
    }

    protected function savingsClosingReport(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'close_date', 'label' => 'বন্ধের তারিখ'],
            ['key' => 'balance', 'label' => 'ব্যালেন্স'],
        ];
        $rows = $this->savingsAccountQuery($request)->where('status', 'closed')
            ->whereBetween('close_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => [
                'account_number' => $a->account_number,
                'member' => $a->member?->name ?? '',
                'close_date' => $this->fmtDate($a->close_date),
                'balance' => $this->fmtMoney($a->balance),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function savingsDueReport(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'balance', 'label' => 'ব্যালেন্স'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->savingsAccountQuery($request)->where('status', 'active')->where('balance', '<', 1)->get()
            ->map(fn ($a) => [
                'account_number' => $a->account_number,
                'member' => $a->member?->name ?? '',
                'balance' => $this->fmtMoney($a->balance),
                'status' => $a->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function savingsTransactionReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'balance_after', 'label' => 'পরবর্তী ব্যালেন্স'],
        ];
        $rows = $this->savingsTransactionQuery($request)->orderBy('transaction_date')->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->transaction_date),
                'account' => $t->savingsAccount?->account_number ?? '',
                'type' => $t->type,
                'amount' => $this->fmtMoney($t->amount),
                'balance_after' => $this->fmtMoney($t->balance_after),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function savingsBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'accounts', 'label' => 'হিসাব'],
            ['key' => 'total_balance', 'label' => 'মোট ব্যালেন্স'],
        ];
        $rows = $this->branchWiseAggregate(SavingsAccount::class, 'balance', fn ($q) => $q->where('status', 'active'));

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'accounts' => $r['count'], 'total_balance' => $r['total'],
        ], $rows));
    }

    protected function savingsPeriodReport(Request $request, string $period): array
    {
        $format = match ($period) {
            'day' => '%Y-%m-%d',
            'month' => '%Y-%m',
            'year' => '%Y',
        };
        $cols = [
            ['key' => 'period', 'label' => 'সময়কাল'],
            ['key' => 'deposits', 'label' => 'জমা'],
            ['key' => 'withdrawals', 'label' => 'উত্তোলন'],
        ];
        $deposits = $this->savingsTransactionQuery($request)->where('type', 'deposit')
            ->select(DB::raw("DATE_FORMAT(transaction_date, '{$format}') as period"), DB::raw('SUM(amount) as total'))
            ->groupBy('period')->pluck('total', 'period');
        $withdrawals = $this->savingsTransactionQuery($request)->whereIn('type', ['withdraw', 'withdrawal'])
            ->select(DB::raw("DATE_FORMAT(transaction_date, '{$format}') as period"), DB::raw('SUM(amount) as total'))
            ->groupBy('period')->pluck('total', 'period');
        $periods = $deposits->keys()->merge($withdrawals->keys())->unique()->sort()->values();
        $rows = $periods->map(fn ($p) => [
            'period' => $p,
            'deposits' => $this->fmtMoney($deposits[$p] ?? 0),
            'withdrawals' => $this->fmtMoney($withdrawals[$p] ?? 0),
        ])->all();

        return $this->makeResult($cols, $rows);
    }

    // -------------------------------------------------------------------------
    // DPS reports
    // -------------------------------------------------------------------------

    protected function dpsReport(string $type, Request $request): array
    {
        return match ($type) {
            'opening' => $this->dpsOpeningReport($request),
            'collection' => $this->dpsCollectionReport($request),
            'due' => $this->dpsDueReport($request),
            'maturity' => $this->dpsMaturityReport($request),
            'premature_closing' => $this->dpsPrematureClosingReport($request),
            'branch_wise' => $this->dpsBranchWise($request),
            'monthly_collection' => $this->dpsPeriodCollection($request, 'month'),
            'yearly_collection' => $this->dpsPeriodCollection($request, 'year'),
            default => $this->emptyReport($this->resolveTitle('dps', $type)),
        };
    }

    protected function dpsOpeningReport(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'start_date', 'label' => 'শুরু'],
            ['key' => 'maturity_date', 'label' => 'পরিপক্ক'],
            ['key' => 'installment', 'label' => 'কিস্তি'],
        ];
        $rows = $this->dpsAccountQuery($request)
            ->whereBetween('start_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => [
                'account_number' => $a->account_number,
                'member' => $a->member?->name ?? '',
                'start_date' => $this->fmtDate($a->start_date),
                'maturity_date' => $this->fmtDate($a->maturity_date),
                'installment' => $this->fmtMoney($a->installment_amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function dpsCollectionReport(Request $request): array
    {
        $cols = [
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'paid_date', 'label' => 'পরিশোধ'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = $this->dpsInstallmentQuery($request)->where('status', 'paid')
            ->whereBetween('paid_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($i) => [
                'account' => $i->dpsAccount?->account_number ?? '',
                'member' => $i->member?->name ?? '',
                'paid_date' => $this->fmtDate($i->paid_date),
                'amount' => $this->fmtMoney($i->amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function dpsDueReport(Request $request): array
    {
        $cols = [
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'due_date', 'label' => 'নির্ধারিত'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = $this->dpsInstallmentQuery($request)->where('status', 'due')
            ->where('due_date', '<=', $this->asOf->toDateString())
            ->get()->map(fn ($i) => [
                'account' => $i->dpsAccount?->account_number ?? '',
                'member' => $i->member?->name ?? '',
                'due_date' => $this->fmtDate($i->due_date),
                'amount' => $this->fmtMoney($i->amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function dpsMaturityReport(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'maturity_date', 'label' => 'পরিপক্ক'],
            ['key' => 'maturity_amount', 'label' => 'পরিপক্ক পরিমাণ'],
        ];
        $rows = $this->dpsAccountQuery($request)
            ->whereBetween('maturity_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => [
                'account_number' => $a->account_number,
                'member' => $a->member?->name ?? '',
                'maturity_date' => $this->fmtDate($a->maturity_date),
                'maturity_amount' => $this->fmtMoney($a->maturity_amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function dpsPrematureClosingReport(Request $request): array
    {
        $cols = [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'close_date', 'label' => 'বন্ধ'],
            ['key' => 'deposited', 'label' => 'জমা'],
        ];
        $rows = $this->dpsAccountQuery($request)->where('status', 'closed')
            ->whereNotNull('close_date')
            ->whereColumn('close_date', '<', 'maturity_date')
            ->whereBetween('close_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => [
                'account_number' => $a->account_number,
                'member' => $a->member?->name ?? '',
                'close_date' => $this->fmtDate($a->close_date),
                'deposited' => $this->fmtMoney($a->total_deposited),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function dpsBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'accounts', 'label' => 'হিসাব'],
            ['key' => 'total_deposited', 'label' => 'মোট জমা'],
        ];
        $rows = $this->branchWiseAggregate(DpsAccount::class, 'total_deposited');

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'accounts' => $r['count'], 'total_deposited' => $r['total'],
        ], $rows));
    }

    protected function dpsPeriodCollection(Request $request, string $period): array
    {
        $format = $period === 'month' ? '%Y-%m' : '%Y';
        $cols = [
            ['key' => 'period', 'label' => 'সময়কাল'],
            ['key' => 'amount', 'label' => 'কালেকশন'],
        ];
        $rows = DpsInstallment::query()->where('status', 'paid')
            ->whereBetween('paid_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->when($this->branchId, fn ($q) => $q->whereHas('dpsAccount', fn ($b) => $b->where('branch_id', $this->branchId)))
            ->select(DB::raw("DATE_FORMAT(paid_date, '{$format}') as period"), DB::raw('SUM(amount) as amount'))
            ->groupBy('period')->orderBy('period')->get()
            ->map(fn ($r) => ['period' => $r->period, 'amount' => $this->fmtMoney($r->amount)])->all();

        return $this->makeResult($cols, $rows);
    }

    // -------------------------------------------------------------------------
    // FDR reports
    // -------------------------------------------------------------------------

    protected function fdrReport(string $type, Request $request): array
    {
        return match ($type) {
            'opening' => $this->fdrOpeningReport($request),
            'active' => $this->fdrActiveReport($request),
            'maturity' => $this->fdrMaturityReport($request),
            'closing' => $this->fdrClosingReport($request),
            'renewal' => $this->fdrRenewalReport($request),
            'branch_wise' => $this->fdrBranchWise($request),
            default => $this->emptyReport($this->resolveTitle('fdr', $type)),
        };
    }

    protected function fdrRowColumns(): array
    {
        return [
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'principal', 'label' => 'মূল'],
            ['key' => 'start_date', 'label' => 'শুরু'],
            ['key' => 'maturity_date', 'label' => 'পরিপক্ক'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
    }

    protected function mapFdrRow(FdrAccount $a): array
    {
        return [
            'account_number' => $a->account_number,
            'member' => $a->member?->name ?? '',
            'branch' => $a->branch?->name ?? '',
            'principal' => $this->fmtMoney($a->principal_amount),
            'start_date' => $this->fmtDate($a->start_date),
            'maturity_date' => $this->fmtDate($a->maturity_date),
            'status' => $a->status,
        ];
    }

    protected function fdrOpeningReport(Request $request): array
    {
        $rows = $this->fdrAccountQuery($request)
            ->whereBetween('start_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => $this->mapFdrRow($a))->all();

        return $this->makeResult($this->fdrRowColumns(), $rows);
    }

    protected function fdrActiveReport(Request $request): array
    {
        $rows = $this->fdrAccountQuery($request)->where('status', 'active')
            ->get()->map(fn ($a) => $this->mapFdrRow($a))->all();

        return $this->makeResult($this->fdrRowColumns(), $rows);
    }

    protected function fdrMaturityReport(Request $request): array
    {
        $rows = $this->fdrAccountQuery($request)
            ->whereBetween('maturity_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => $this->mapFdrRow($a))->all();

        return $this->makeResult($this->fdrRowColumns(), $rows);
    }

    protected function fdrClosingReport(Request $request): array
    {
        $rows = $this->fdrAccountQuery($request)->where('status', 'closed')
            ->whereBetween('close_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($a) => $this->mapFdrRow($a))->all();

        return $this->makeResult($this->fdrRowColumns(), $rows);
    }

    protected function fdrRenewalReport(Request $request): array
    {
        $rows = $this->fdrAccountQuery($request)->where('status', 'renewed')
            ->get()->map(fn ($a) => $this->mapFdrRow($a))->all();

        return $this->makeResult($this->fdrRowColumns(), $rows);
    }

    protected function fdrBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'accounts', 'label' => 'হিসাব'],
            ['key' => 'total_principal', 'label' => 'মোট মূল'],
        ];
        $rows = $this->branchWiseAggregate(FdrAccount::class, 'principal_amount', fn ($q) => $q->where('status', 'active'));

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'accounts' => $r['count'], 'total_principal' => $r['total'],
        ], $rows));
    }

    // -------------------------------------------------------------------------
    // Loan reports
    // -------------------------------------------------------------------------

    protected function loanReport(string $type, Request $request): array
    {
        return match ($type) {
            'application' => $this->loanApplicationReport($request),
            'approval' => $this->loanApprovalReport($request),
            'disbursement' => $this->loanDisbursementReport($request),
            'recovery' => $this->loanRecoveryReport($request),
            'due' => $this->loanDueReport($request),
            'outstanding' => $this->loanOutstandingReport($request),
            'closed' => $this->loanClosedReport($request),
            'default' => $this->loanDefaultReport($request),
            'collection_officer' => $this->loanCollectionOfficerReport($request),
            'branch_wise' => $this->loanBranchWise($request),
            'product_wise' => $this->loanProductWise($request),
            'recovery_percentage' => $this->loanRecoveryPercentage($request),
            default => $this->emptyReport($this->resolveTitle('loan', $type)),
        };
    }

    protected function loanApplicationReport(Request $request): array
    {
        $cols = [
            ['key' => 'application_number', 'label' => 'আবেদন নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->loanApplicationQuery($request)->orderBy('application_date')->get()
            ->map(fn ($a) => [
                'application_number' => $a->application_number,
                'member' => $a->member?->name ?? '',
                'amount' => $this->fmtMoney($a->requested_amount),
                'date' => $this->fmtDate($a->application_date),
                'status' => $a->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanApprovalReport(Request $request): array
    {
        $cols = [
            ['key' => 'application_number', 'label' => 'আবেদন নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'approved_at', 'label' => 'অনুমোদন'],
        ];
        $rows = $this->loanApplicationQuery($request)->where('status', 'approved')
            ->whereNotNull('approved_at')->get()
            ->map(fn ($a) => [
                'application_number' => $a->application_number,
                'member' => $a->member?->name ?? '',
                'amount' => $this->fmtMoney($a->requested_amount),
                'approved_at' => $this->fmtDate($a->approved_at),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanDisbursementReport(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'principal', 'label' => 'মূল'],
            ['key' => 'disbursement_date', 'label' => 'বিতরণ'],
        ];
        $rows = $this->loanQuery($request)
            ->whereBetween('disbursement_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->get()->map(fn ($l) => [
                'loan_number' => $l->loan_number,
                'member' => $l->member?->name ?? '',
                'principal' => $this->fmtMoney($l->principal_amount),
                'disbursement_date' => $this->fmtDate($l->disbursement_date),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanRecoveryReport(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'payment_date', 'label' => 'পরিশোধ'],
            ['key' => 'total_paid', 'label' => 'মোট'],
        ];
        $rows = $this->loanRepaymentQuery($request)->orderBy('payment_date')->get()
            ->map(fn ($r) => [
                'loan_number' => $r->loan?->loan_number ?? '',
                'member' => $r->loan?->member?->name ?? '',
                'payment_date' => $this->fmtDate($r->payment_date),
                'total_paid' => $this->fmtMoney($r->total_paid),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanDueReport(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'installment', 'label' => 'কিস্তি'],
            ['key' => 'due_date', 'label' => 'নির্ধারিত'],
            ['key' => 'balance', 'label' => 'বকেয়া'],
        ];
        $rows = $this->loanScheduleQuery($request)->whereIn('status', ['due', 'overdue'])
            ->where('due_date', '<=', $this->asOf->toDateString())
            ->orderBy('due_date')->get()
            ->map(fn ($s) => [
                'loan_number' => $s->loan?->loan_number ?? '',
                'installment' => $s->installment_no,
                'due_date' => $this->fmtDate($s->due_date),
                'balance' => $this->fmtMoney($s->balance),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanOutstandingReport(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'principal', 'label' => 'মূল'],
            ['key' => 'outstanding', 'label' => 'বকেয়া'],
        ];
        $rows = $this->loanQuery($request)->where('status', 'active')->where('outstanding', '>', 0)
            ->get()->map(fn ($l) => [
                'loan_number' => $l->loan_number,
                'member' => $l->member?->name ?? '',
                'principal' => $this->fmtMoney($l->principal_amount),
                'outstanding' => $this->fmtMoney($l->outstanding),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanClosedReport(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'total_paid', 'label' => 'মোট পরিশোধ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->loanQuery($request)->where('status', 'closed')
            ->get()->map(fn ($l) => [
                'loan_number' => $l->loan_number,
                'member' => $l->member?->name ?? '',
                'total_paid' => $this->fmtMoney($l->total_paid),
                'status' => $l->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanDefaultReport(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'outstanding', 'label' => 'বকেয়া'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->loanQuery($request)->whereIn('status', ['default', 'defaulted', 'overdue'])
            ->get()->map(fn ($l) => [
                'loan_number' => $l->loan_number,
                'member' => $l->member?->name ?? '',
                'outstanding' => $this->fmtMoney($l->outstanding),
                'status' => $l->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanCollectionOfficerReport(Request $request): array
    {
        $cols = [
            ['key' => 'officer', 'label' => 'অফিসার'],
            ['key' => 'collections', 'label' => 'আদায় সংখ্যা'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = $this->loanRepaymentQuery($request)
            ->select('collected_by', DB::raw('COUNT(*) as collections'), DB::raw('SUM(total_paid) as total'))
            ->groupBy('collected_by')->get()
            ->map(fn ($r) => [
                'officer' => $r->collected_by ?? 'অজানা',
                'collections' => $r->collections,
                'total' => $this->fmtMoney($r->total),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'loans', 'label' => 'ঋণ'],
            ['key' => 'outstanding', 'label' => 'বকেয়া'],
        ];
        $rows = $this->branchWiseAggregate(Loan::class, 'outstanding', fn ($q) => $q->where('status', 'active'));

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'loans' => $r['count'], 'outstanding' => $r['total'],
        ], $rows));
    }

    protected function loanProductWise(Request $request): array
    {
        $cols = [
            ['key' => 'product', 'label' => 'পণ্য'],
            ['key' => 'count', 'label' => 'সংখ্যা'],
            ['key' => 'outstanding', 'label' => 'বকেয়া'],
        ];
        $rows = $this->loanQuery($request)->where('status', 'active')
            ->select('scheme_id', DB::raw('COUNT(*) as count'), DB::raw('SUM(outstanding) as outstanding'))
            ->groupBy('scheme_id')->with('scheme')->get()
            ->map(fn ($r) => [
                'product' => $r->scheme?->name ?? $r->scheme_id,
                'count' => $r->count,
                'outstanding' => $this->fmtMoney($r->outstanding),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function loanRecoveryPercentage(Request $request): array
    {
        $cols = [
            ['key' => 'loan_number', 'label' => 'ঋণ নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'total_payable', 'label' => 'মোট পরিশোধযোগ্য'],
            ['key' => 'total_paid', 'label' => 'পরিশোধ'],
            ['key' => 'percentage', 'label' => 'আদায় %'],
        ];
        $rows = $this->loanQuery($request)->get()->map(function ($l) {
            $pct = $l->total_payable > 0 ? round(($l->total_paid / $l->total_payable) * 100, 2) : 0;

            return [
                'loan_number' => $l->loan_number,
                'member' => $l->member?->name ?? '',
                'total_payable' => $this->fmtMoney($l->total_payable),
                'total_paid' => $this->fmtMoney($l->total_paid),
                'percentage' => $pct . '%',
            ];
        })->all();

        return $this->makeResult($cols, $rows);
    }

    // -------------------------------------------------------------------------
    // Share reports
    // -------------------------------------------------------------------------

    protected function shareReport(string $type, Request $request): array
    {
        return match ($type) {
            'purchase' => $this->sharePurchaseReport($request),
            'transfer' => $this->shareTransferReport($request),
            'certificate' => $this->shareCertificateReport($request),
            'holder' => $this->shareHolderReport($request),
            'branch_wise' => $this->shareBranchWise($request),
            default => $this->emptyReport($this->resolveTitle('share', $type)),
        };
    }

    protected function sharePurchaseReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'shares', 'label' => 'শেয়ার'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = $this->shareTransactionQuery($request)->where('type', 'buy')->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->transaction_date),
                'member' => $t->member?->name ?? '',
                'shares' => $t->shares,
                'amount' => $this->fmtMoney($t->total_amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function shareTransferReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'shares', 'label' => 'শেয়ার'],
        ];
        $rows = $this->shareTransactionQuery($request)->whereIn('type', ['sell', 'transfer'])->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->transaction_date),
                'member' => $t->member?->name ?? '',
                'type' => $t->type,
                'shares' => $t->shares,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function shareCertificateReport(Request $request): array
    {
        $cols = [
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'account_number', 'label' => 'হিসাব নং'],
            ['key' => 'total_shares', 'label' => 'মোট শেয়ার'],
            ['key' => 'share_amount', 'label' => 'মূল্য'],
        ];
        $rows = $this->memberQuery($request)->where('total_shares', '>', 0)->get()
            ->map(fn ($m) => [
                'member' => $m->name,
                'account_number' => $m->account_number,
                'total_shares' => $m->total_shares,
                'share_amount' => $this->fmtMoney($m->share_amount),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function shareHolderReport(Request $request): array
    {
        return $this->shareCertificateReport($request);
    }

    protected function shareBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'holders', 'label' => 'হোল্ডার'],
            ['key' => 'total_shares', 'label' => 'মোট শেয়ার'],
        ];
        $rows = Member::query()
            ->select('branch_id', DB::raw('COUNT(*) as holders'), DB::raw('SUM(total_shares) as total_shares'))
            ->where('total_shares', '>', 0)
            ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
            ->groupBy('branch_id')->get()
            ->map(fn ($r) => [
                'branch' => $this->branchName($r->branch_id),
                'holders' => $r->holders,
                'total_shares' => $r->total_shares,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    // -------------------------------------------------------------------------
    // Employee reports
    // -------------------------------------------------------------------------

    protected function employeeReport(string $type, Request $request): array
    {
        return match ($type) {
            'list' => $this->employeeListReport($request),
            'attendance' => $this->employeeAttendanceReport($request),
            'late' => $this->employeeLateReport($request),
            'leave' => $this->employeeLeaveReport($request),
            'payroll' => $this->employeePayrollReport($request),
            'salary_sheet' => $this->employeeSalarySheetReport($request),
            'performance' => $this->employeePerformanceReport($request),
            'gps_tracking' => $this->employeeGpsTrackingReport($request),
            'field_visit' => $this->employeeFieldVisitReport($request),
            'collection' => $this->employeeCollectionReport($request),
            'loan_recovery' => $this->employeeLoanRecoveryReport($request),
            'task' => $this->employeeTaskReport($request),
            'department_wise' => $this->employeeDepartmentWise($request),
            'branch_wise' => $this->employeeBranchWise($request),
            default => $this->emptyReport($this->resolveTitle('employee', $type)),
        };
    }

    protected function employeeListReport(Request $request): array
    {
        $cols = [
            ['key' => 'employee_id', 'label' => 'আইডি'],
            ['key' => 'name', 'label' => 'নাম'],
            ['key' => 'designation', 'label' => 'পদবি'],
            ['key' => 'department', 'label' => 'বিভাগ'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->employeeQuery($request)->orderBy('name')->get()
            ->map(fn ($e) => [
                'employee_id' => $e->employee_id,
                'name' => $e->name,
                'designation' => $e->designation,
                'department' => $e->department,
                'branch' => $e->branch?->name ?? '',
                'status' => $e->status,
            ])->all();

        return $this->makeResult($cols, $rows, ['total' => count($rows)]);
    }

    protected function employeeAttendanceReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'check_in', 'label' => 'ইন'],
            ['key' => 'check_out', 'label' => 'আউট'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->attendanceQuery($request)->orderBy('attendance_date')->get()
            ->map(fn ($a) => [
                'date' => $this->fmtDate($a->attendance_date),
                'employee' => $a->employee?->name ?? '',
                'check_in' => $a->check_in,
                'check_out' => $a->check_out,
                'status' => Attendance::STATUS_LABELS[$a->status] ?? $a->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeLateReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'late_minutes', 'label' => 'দেরি (মিনিট)'],
            ['key' => 'check_in', 'label' => 'ইন'],
        ];
        $rows = $this->attendanceQuery($request)->where('status', 'late')->get()
            ->map(fn ($a) => [
                'date' => $this->fmtDate($a->attendance_date),
                'employee' => $a->employee?->name ?? '',
                'late_minutes' => $a->late_minutes,
                'check_in' => $a->check_in,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeLeaveReport(Request $request): array
    {
        $cols = [
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'leave_type', 'label' => 'ছুটির ধরন'],
            ['key' => 'from_date', 'label' => 'শুরু'],
            ['key' => 'to_date', 'label' => 'শেষ'],
            ['key' => 'days', 'label' => 'দিন'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->leaveQuery($request)->orderBy('from_date')->get()
            ->map(fn ($l) => [
                'employee' => $l->employee?->name ?? '',
                'leave_type' => $l->leave_type,
                'from_date' => $this->fmtDate($l->from_date),
                'to_date' => $this->fmtDate($l->to_date),
                'days' => $l->total_days,
                'status' => $l->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeePayrollReport(Request $request): array
    {
        $cols = [
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'gross', 'label' => 'মোট বেতন'],
            ['key' => 'deduction', 'label' => 'কাটা'],
            ['key' => 'net', 'label' => 'নেট'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = SalarySheetItem::query()
            ->with('employee')
            ->whereHas('sheet', function ($q) {
                $this->applyBranch($q);
            })
            ->get()->map(fn ($i) => [
                'employee' => $i->employee?->name ?? '',
                'gross' => $this->fmtMoney($i->gross_salary),
                'deduction' => $this->fmtMoney($i->loan_deduction + $i->other_deduction),
                'net' => $this->fmtMoney($i->net_salary),
                'status' => $i->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeSalarySheetReport(Request $request): array
    {
        $cols = [
            ['key' => 'month', 'label' => 'মাস'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'total_payable', 'label' => 'মোট'],
            ['key' => 'total_paid', 'label' => 'পরিশোধ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = SalarySheet::query()->with('branch')
            ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
            ->orderByDesc('month_year')->get()
            ->map(fn ($s) => [
                'month' => $s->month_year,
                'branch' => $s->branch?->name ?? '',
                'total_payable' => $this->fmtMoney($s->total_payable),
                'total_paid' => $this->fmtMoney($s->total_paid),
                'status' => $s->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeePerformanceReport(Request $request): array
    {
        $cols = [
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'present', 'label' => 'উপস্থিত'],
            ['key' => 'absent', 'label' => 'অনুপস্থিত'],
            ['key' => 'late', 'label' => 'দেরি'],
        ];
        $rows = $this->attendanceQuery($request)
            ->select('employee_id',
                DB::raw("SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as present"),
                DB::raw("SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) as absent"),
                DB::raw("SUM(CASE WHEN status='late' THEN 1 ELSE 0 END) as late"))
            ->groupBy('employee_id')->with('employee')->get()
            ->map(fn ($a) => [
                'employee' => $a->employee?->name ?? '',
                'present' => $a->present,
                'absent' => $a->absent,
                'late' => $a->late,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeGpsTrackingReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'location', 'label' => 'অবস্থান'],
            ['key' => 'distance', 'label' => 'দূরত্ব'],
            ['key' => 'status', 'label' => 'যাচাই'],
        ];
        $rows = EmployeeLocationTracking::query()->with('employee')
            ->whereBetween('tracking_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
            ->orderBy('tracking_date')->get()
            ->map(fn ($t) => [
                'date' => $this->fmtDate($t->tracking_date),
                'employee' => $t->employee?->name ?? '',
                'location' => $t->location_address,
                'distance' => $t->travel_distance,
                'status' => EmployeeLocationTracking::VERIFY_LABELS[$t->location_verification_status] ?? $t->location_verification_status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeFieldVisitReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'location', 'label' => 'অবস্থান'],
        ];
        $rows = $this->attendanceQuery($request)->where('attendance_type', 'field_duty')->get()
            ->map(fn ($a) => [
                'date' => $this->fmtDate($a->attendance_date),
                'employee' => $a->employee?->name ?? '',
                'type' => Attendance::TYPE_LABELS[$a->attendance_type] ?? $a->attendance_type,
                'location' => $a->remarks ?? '',
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeCollectionReport(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'officer', 'label' => 'অফিসার'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = $this->collectionSheetQuery($request)->get()
            ->map(fn ($s) => [
                'date' => $this->fmtDate($s->collection_date),
                'officer' => $s->field_officer_id,
                'branch' => $s->branch?->name ?? '',
                'total' => $this->fmtMoney($s->grand_total),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeLoanRecoveryReport(Request $request): array
    {
        return $this->loanCollectionOfficerReport($request);
    }

    protected function employeeTaskReport(Request $request): array
    {
        $cols = [
            ['key' => 'task_number', 'label' => 'টাস্ক নং'],
            ['key' => 'employee', 'label' => 'কর্মচারী'],
            ['key' => 'title', 'label' => 'শিরোনাম'],
            ['key' => 'priority', 'label' => 'অগ্রাধিকার'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = EmployeeTask::query()->with('employee')
            ->whereBetween('task_start_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->employee_id))
            ->get()->map(fn ($t) => [
                'task_number' => $t->task_number,
                'employee' => $t->employee?->name ?? '',
                'title' => $t->title,
                'priority' => EmployeeTask::PRIORITY_LABELS[$t->task_priority] ?? $t->task_priority,
                'status' => EmployeeTask::STATUS_LABELS[$t->task_status] ?? $t->task_status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeDepartmentWise(Request $request): array
    {
        $cols = [
            ['key' => 'department', 'label' => 'বিভাগ'],
            ['key' => 'count', 'label' => 'সংখ্যা'],
        ];
        $rows = $this->employeeQuery($request)->where('status', 'active')
            ->select('department', DB::raw('COUNT(*) as count'))
            ->groupBy('department')->get()
            ->map(fn ($r) => ['department' => $r->department ?: 'অন্যান্য', 'count' => $r->count])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function employeeBranchWise(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'count', 'label' => 'কর্মচারী'],
        ];
        $rows = $this->branchWiseAggregate(Employee::class, 'id', fn ($q) => $q->where('status', 'active'));

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'count' => $r['count'],
        ], $rows));
    }

    // -------------------------------------------------------------------------
    // Financial reports
    // -------------------------------------------------------------------------

    protected function financialReport(string $type, Request $request): array
    {
        return match ($type) {
            'cash_book' => $this->financialCashBook($request),
            'day_book' => $this->financialDayBook($request),
            'general_ledger' => $this->financialGeneralLedger($request),
            'trial_balance' => $this->financialTrialBalance($request),
            'balance_sheet' => $this->financialBalanceSheet($request),
            'profit_loss' => $this->financialProfitLoss($request),
            'income_statement' => $this->financialIncomeStatement($request),
            'expense' => $this->financialExpense($request),
            'daily_income' => $this->financialPeriodIncome($request, 'day'),
            'monthly_income' => $this->financialPeriodIncome($request, 'month'),
            'yearly_income' => $this->financialPeriodIncome($request, 'year'),
            'branch_income' => $this->financialBranchIncome($request),
            'branch_expense' => $this->financialBranchExpense($request),
            'cash_flow' => $this->financialCashFlow($request),
            'bank_reconciliation' => $this->financialBankReconciliation($request),
            'daily_collection' => $this->financialPeriodCollection($request, 'day'),
            'monthly_collection' => $this->financialPeriodCollection($request, 'month'),
            'yearly_collection' => $this->financialPeriodCollection($request, 'year'),
            'collection_officer' => $this->financialCollectionOfficer($request),
            'branch_collection' => $this->financialBranchCollection($request),
            'cash_collection' => $this->financialCashCollection($request),
            'online_collection' => $this->financialOnlineCollection($request),
            'mobile_banking' => $this->financialMobileBanking($request),
            'cash_close' => $this->financialCashClose($request),
            'daily_cash_closing' => $this->financialDailyCashClosing($request),
            'branch_cash_closing' => $this->financialBranchCashClosing($request),
            'cash_closing_summary' => $this->financialCashClosingSummary($request),
            'cash_verification' => $this->financialCashVerification($request),
            'opening_vs_closing' => $this->financialOpeningVsClosing($request),
            'cash_difference' => $this->financialCashDifference($request),
            'teller_cash_closing' => $this->financialTellerCashClosing($request),
            'vault_cash' => $this->financialVaultCash($request),
            'eod_cash_closing' => $this->financialEodCashClosing($request),
            default => $this->emptyReport($this->resolveTitle('financial', $type)),
        };
    }

    protected function financialVoucherRows(): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'voucher_number', 'label' => 'ভাউচার নং'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'narration', 'label' => 'বিবরণ'],
        ];
        $rows = $this->voucherQuery()->orderBy('voucher_date')->get()
            ->map(fn ($v) => [
                'date' => $this->fmtDate($v->voucher_date),
                'voucher_number' => $v->voucher_number,
                'branch' => $v->branch?->name ?? '',
                'type' => $v->type,
                'amount' => $this->fmtMoney($v->total_amount),
                'narration' => $v->narration,
            ])->all();

        return [$cols, $rows];
    }

    protected function financialCashBook(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'debit', 'label' => 'ডেবিট'],
            ['key' => 'credit', 'label' => 'ক্রেডিট'],
            ['key' => 'narration', 'label' => 'বিবরণ'],
        ];
        $rows = $this->voucherItemQuery('asset')->orderBy('id')->get()
            ->map(fn ($i) => [
                'date' => $this->fmtDate($i->voucher?->voucher_date),
                'account' => $i->accountHead?->name ?? '',
                'debit' => $this->fmtMoney($i->debit),
                'credit' => $this->fmtMoney($i->credit),
                'narration' => $i->narration ?? $i->voucher?->narration,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialDayBook(Request $request): array
    {
        [$cols, $rows] = $this->financialVoucherRows();

        return $this->makeResult($cols, $rows);
    }

    protected function financialGeneralLedger(Request $request): array
    {
        $cols = [
            ['key' => 'account_code', 'label' => 'কোড'],
            ['key' => 'account_name', 'label' => 'হিসাব'],
            ['key' => 'debit', 'label' => 'ডেবিট'],
            ['key' => 'credit', 'label' => 'ক্রেডিট'],
            ['key' => 'balance', 'label' => 'ব্যালেন্স'],
        ];
        $rows = AccountHead::query()->active()->orderBy('code')->get()->map(function ($h) {
            $debit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('debit');
            $credit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('credit');
            $balance = in_array($h->type, ['asset', 'expense']) ? ($debit - $credit) : ($credit - $debit);

            return [
                'account_code' => $h->code,
                'account_name' => $h->name,
                'debit' => $this->fmtMoney($debit),
                'credit' => $this->fmtMoney($credit),
                'balance' => $this->fmtMoney($balance),
            ];
        })->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialTrialBalance(Request $request): array
    {
        $cols = [
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'debit', 'label' => 'ডেবিট'],
            ['key' => 'credit', 'label' => 'ক্রেডিট'],
        ];
        $rows = AccountHead::query()->active()->orderBy('code')->get()->map(function ($h) {
            $debit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('debit');
            $credit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('credit');

            return [
                'account' => $h->code . ' - ' . $h->name,
                'debit' => $this->fmtMoney($debit),
                'credit' => $this->fmtMoney($credit),
            ];
        })->filter(fn ($r) => $r['debit'] !== '0.00' || $r['credit'] !== '0.00')->values()->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialBalanceSheet(Request $request): array
    {
        $cols = [
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'balance', 'label' => 'ব্যালেন্স'],
        ];
        $types = ['asset' => 'সম্পদ', 'liability' => 'দায়', 'equity' => 'মূলধন'];
        $rows = [];
        foreach ($types as $type => $label) {
            AccountHead::query()->active()->ofType($type)->orderBy('code')->get()->each(function ($h) use (&$rows, $label) {
                $debit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('debit');
                $credit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('credit');
                $balance = in_array($h->type, ['asset']) ? ($debit - $credit) : ($credit - $debit);
                $rows[] = ['type' => $label, 'account' => $h->name, 'balance' => $this->fmtMoney($balance)];
            });
        }

        return $this->makeResult($cols, $rows);
    }

    protected function financialProfitLoss(Request $request): array
    {
        $cols = [
            ['key' => 'category', 'label' => 'বিভাগ'],
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = [];
        foreach (['income' => 'আয়', 'expense' => 'ব্যয়'] as $type => $label) {
            AccountHead::query()->active()->ofType($type)->get()->each(function ($h) use (&$rows, $label, $type) {
                $debit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('debit');
                $credit = $this->voucherItemQuery()->where('account_head_id', $h->id)->sum('credit');
                $amount = $type === 'income' ? ($credit - $debit) : ($debit - $credit);
                $rows[] = ['category' => $label, 'account' => $h->name, 'amount' => $this->fmtMoney($amount)];
            });
        }

        return $this->makeResult($cols, $rows);
    }

    protected function financialIncomeStatement(Request $request): array
    {
        return $this->financialProfitLoss($request);
    }

    protected function financialExpense(Request $request): array
    {
        $cols = [
            ['key' => 'account', 'label' => 'হিসাব'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
        ];
        $rows = AccountHead::query()->active()->ofType('expense')->orderBy('code')->get()->map(function ($h) {
            $amount = $this->voucherItemQuery('expense')->where('account_head_id', $h->id)->sum('debit')
                - $this->voucherItemQuery('expense')->where('account_head_id', $h->id)->sum('credit');

            return ['account' => $h->name, 'amount' => $this->fmtMoney($amount)];
        })->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialPeriodIncome(Request $request, string $period): array
    {
        $format = match ($period) {
            'day' => '%Y-%m-%d', 'month' => '%Y-%m', 'year' => '%Y',
        };
        $cols = [
            ['key' => 'period', 'label' => 'সময়কাল'],
            ['key' => 'income', 'label' => 'আয়'],
        ];
        $incomeHeadIds = AccountHead::query()->active()->ofType('income')->pluck('id');
        $rows = VoucherItem::query()
            ->whereIn('account_head_id', $incomeHeadIds)
            ->whereHas('voucher', function ($vq) {
                $vq->where('status', 'posted')
                    ->whereBetween('voucher_date', [$this->from->toDateString(), $this->to->toDateString()]);
                if ($this->branchId) {
                    $vq->where('branch_id', $this->branchId);
                }
            })
            ->join('vouchers', 'voucher_items.voucher_id', '=', 'vouchers.id')
            ->select(DB::raw("DATE_FORMAT(vouchers.voucher_date, '{$format}') as period"), DB::raw('SUM(credit - debit) as income'))
            ->groupBy('period')->orderBy('period')->get()
            ->map(fn ($r) => ['period' => $r->period, 'income' => $this->fmtMoney($r->income)])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialBranchIncome(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'income', 'label' => 'আয়'],
        ];
        $incomeHeadIds = AccountHead::query()->active()->ofType('income')->pluck('id');
        $rows = Voucher::query()->where('status', 'posted')
            ->whereBetween('voucher_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
            ->with('branch')
            ->get()->groupBy('branch_id')->map(function ($vouchers, $branchId) use ($incomeHeadIds) {
                $ids = $vouchers->pluck('id');
                $income = VoucherItem::query()->whereIn('voucher_id', $ids)->whereIn('account_head_id', $incomeHeadIds)
                    ->selectRaw('SUM(credit - debit) as total')->value('total') ?? 0;

                return [
                    'branch' => $vouchers->first()->branch?->name ?? $branchId,
                    'income' => $this->fmtMoney($income),
                ];
            })->values()->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialBranchExpense(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'expense', 'label' => 'ব্যয়'],
        ];
        $expenseHeadIds = AccountHead::query()->active()->ofType('expense')->pluck('id');
        $rows = Voucher::query()->where('status', 'posted')
            ->whereBetween('voucher_date', [$this->from->toDateString(), $this->to->toDateString()])
            ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
            ->with('branch')->get()->groupBy('branch_id')->map(function ($vouchers, $branchId) use ($expenseHeadIds) {
                $ids = $vouchers->pluck('id');
                $expense = VoucherItem::query()->whereIn('voucher_id', $ids)->whereIn('account_head_id', $expenseHeadIds)
                    ->selectRaw('SUM(debit - credit) as total')->value('total') ?? 0;

                return [
                    'branch' => $vouchers->first()->branch?->name ?? $branchId,
                    'expense' => $this->fmtMoney($expense),
                ];
            })->values()->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialCashFlow(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'inflow', 'label' => 'আগম'],
            ['key' => 'outflow', 'label' => 'বহির্গম'],
            ['key' => 'net', 'label' => 'নেট'],
        ];
        $rows = $this->voucherQuery()
            ->select('voucher_date', DB::raw('SUM(CASE WHEN type IN ("receipt","receive") THEN total_amount ELSE 0 END) as inflow'),
                DB::raw('SUM(CASE WHEN type IN ("payment","pay") THEN total_amount ELSE 0 END) as outflow'))
            ->groupBy('voucher_date')->orderBy('voucher_date')->get()
            ->map(fn ($r) => [
                'date' => $this->fmtDate($r->voucher_date),
                'inflow' => $this->fmtMoney($r->inflow),
                'outflow' => $this->fmtMoney($r->outflow),
                'net' => $this->fmtMoney($r->inflow - $r->outflow),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialBankReconciliation(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'voucher_number', 'label' => 'ভাউচার'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->voucherQuery()->where('type', 'bank')->orderBy('voucher_date')->get()
            ->map(fn ($v) => [
                'date' => $this->fmtDate($v->voucher_date),
                'voucher_number' => $v->voucher_number,
                'amount' => $this->fmtMoney($v->total_amount),
                'status' => $v->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialPeriodCollection(Request $request, string $period): array
    {
        $format = match ($period) {
            'day' => '%Y-%m-%d', 'month' => '%Y-%m', 'year' => '%Y',
        };
        $cols = [
            ['key' => 'period', 'label' => 'সময়কাল'],
            ['key' => 'total', 'label' => 'মোট কালেকশন'],
        ];
        $rows = $this->collectionSheetQuery($request)
            ->select(DB::raw("DATE_FORMAT(collection_date, '{$format}') as period"), DB::raw('SUM(grand_total) as total'))
            ->groupBy('period')->orderBy('period')->get()
            ->map(fn ($r) => ['period' => $r->period, 'total' => $this->fmtMoney($r->total)])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialCollectionOfficer(Request $request): array
    {
        $cols = [
            ['key' => 'officer', 'label' => 'অফিসার'],
            ['key' => 'sheets', 'label' => 'শিট'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = $this->collectionSheetQuery($request)
            ->select('field_officer_id', DB::raw('COUNT(*) as sheets'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('field_officer_id')->get()
            ->map(fn ($r) => [
                'officer' => $r->field_officer_id ?? 'অজানা',
                'sheets' => $r->sheets,
                'total' => $this->fmtMoney($r->total),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialBranchCollection(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = $this->branchWiseAggregate(CollectionSheet::class, 'grand_total', fn ($q) =>
            $q->whereBetween('collection_date', [$this->from->toDateString(), $this->to->toDateString()]));

        return $this->makeResult($cols, array_map(fn ($r) => [
            'branch' => $r['branch'], 'total' => $r['total'],
        ], $rows));
    }

    protected function financialCashCollection(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'savings', 'label' => 'সঞ্চয়'],
            ['key' => 'loan', 'label' => 'ঋণ'],
            ['key' => 'dps', 'label' => 'ডিপিএস'],
            ['key' => 'total', 'label' => 'মোট'],
        ];
        $rows = $this->collectionSheetQuery($request)->orderBy('collection_date')->get()
            ->map(fn ($s) => [
                'date' => $this->fmtDate($s->collection_date),
                'savings' => $this->fmtMoney($s->total_savings),
                'loan' => $this->fmtMoney($s->total_loan_repayment),
                'dps' => $this->fmtMoney($s->total_dps),
                'total' => $this->fmtMoney($s->grand_total),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialOnlineCollection(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'method', 'label' => 'পদ্ধতি'],
        ];
        $rows = $this->loanRepaymentQuery($request)->where('payment_method', 'bank')->get()
            ->map(fn ($r) => [
                'date' => $this->fmtDate($r->payment_date),
                'member' => $r->loan?->member?->name ?? '',
                'amount' => $this->fmtMoney($r->total_paid),
                'method' => 'ব্যাংক',
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialMobileBanking(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'amount', 'label' => 'পরিমাণ'],
            ['key' => 'method', 'label' => 'পদ্ধতি'],
        ];
        $rows = $this->loanRepaymentQuery($request)->where('payment_method', 'mobile_banking')->get()
            ->map(fn ($r) => [
                'date' => $this->fmtDate($r->payment_date),
                'member' => $r->loan?->member?->name ?? '',
                'amount' => $this->fmtMoney($r->total_paid),
                'method' => 'মোবাইল ব্যাংকিং',
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialCashCloseRowColumns(): array
    {
        return [
            ['key' => 'closing_date', 'label' => 'তারিখ'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'opening', 'label' => 'ওপেনিং'],
            ['key' => 'expected', 'label' => 'প্রত্যাশিত'],
            ['key' => 'physical', 'label' => 'প্রকৃত'],
            ['key' => 'difference', 'label' => 'পার্থক্য'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
    }

    protected function mapCashCloseRow(CashClose $c): array
    {
        return [
            'closing_date' => $this->fmtDate($c->closing_date),
            'branch' => $c->branch?->name ?? '',
            'opening' => $this->fmtMoney($c->opening_cash_balance),
            'expected' => $this->fmtMoney($c->expected_closing_balance),
            'physical' => $this->fmtMoney($c->physical_cash_count),
            'difference' => $this->fmtMoney($c->cash_difference),
            'status' => CashClose::APPROVAL_LABELS[$c->approval_status] ?? $c->approval_status,
        ];
    }

    protected function financialCashClose(Request $request): array
    {
        $rows = $this->cashCloseQuery()->orderBy('closing_date')->get()
            ->map(fn ($c) => $this->mapCashCloseRow($c))->all();

        return $this->makeResult($this->financialCashCloseRowColumns(), $rows);
    }

    protected function financialDailyCashClosing(Request $request): array
    {
        return $this->financialCashClose($request);
    }

    protected function financialBranchCashClosing(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'closings', 'label' => 'ক্লোজিং'],
            ['key' => 'total_physical', 'label' => 'মোট প্রকৃত'],
        ];
        $rows = $this->cashCloseQuery()
            ->select('branch_id', DB::raw('COUNT(*) as closings'), DB::raw('SUM(physical_cash_count) as total_physical'))
            ->groupBy('branch_id')->get()
            ->map(fn ($r) => [
                'branch' => $this->branchName($r->branch_id),
                'closings' => $r->closings,
                'total_physical' => $this->fmtMoney($r->total_physical),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialCashClosingSummary(Request $request): array
    {
        $cols = [
            ['key' => 'metric', 'label' => 'মেট্রিক'],
            ['key' => 'value', 'label' => 'মান'],
        ];
        $q = $this->cashCloseQuery();
        $rows = [
            ['metric' => 'মোট ক্লোজিং', 'value' => (string) (clone $q)->count()],
            ['metric' => 'মোট প্রকৃত ক্যাশ', 'value' => $this->fmtMoney((clone $q)->sum('physical_cash_count'))],
            ['metric' => 'মোট পার্থক্য', 'value' => $this->fmtMoney((clone $q)->sum('cash_difference'))],
        ];

        return $this->makeResult($cols, $rows);
    }

    protected function financialCashVerification(Request $request): array
    {
        $rows = $this->cashCloseQuery()->whereNotNull('verified_by')->get()
            ->map(fn ($c) => array_merge($this->mapCashCloseRow($c), [
                'verified_by' => $c->verified_by,
            ]))->all();
        $cols = array_merge($this->financialCashCloseRowColumns(), [
            ['key' => 'verified_by', 'label' => 'যাচাইকারী'],
        ]);

        return $this->makeResult($cols, $rows);
    }

    protected function financialOpeningVsClosing(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'opening', 'label' => 'ওপেনিং'],
            ['key' => 'closing', 'label' => 'ক্লোজিং'],
        ];
        $rows = $this->cashCloseQuery()->orderBy('closing_date')->get()
            ->map(fn ($c) => [
                'date' => $this->fmtDate($c->closing_date),
                'opening' => $this->fmtMoney($c->opening_cash_balance),
                'closing' => $this->fmtMoney($c->physical_cash_count),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialCashDifference(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'difference', 'label' => 'পার্থক্য'],
            ['key' => 'reason', 'label' => 'কারণ'],
        ];
        $rows = $this->cashCloseQuery()->where('cash_difference', '!=', 0)->get()
            ->map(fn ($c) => [
                'date' => $this->fmtDate($c->closing_date),
                'branch' => $c->branch?->name ?? '',
                'difference' => $this->fmtMoney($c->cash_difference),
                'reason' => $c->difference_reason,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialTellerCashClosing(Request $request): array
    {
        $rows = $this->cashCloseQuery()->orderBy('closing_time')->get()
            ->map(fn ($c) => array_merge($this->mapCashCloseRow($c), [
                'closed_by' => $c->closed_by,
            ]))->all();
        $cols = array_merge($this->financialCashCloseRowColumns(), [
            ['key' => 'closed_by', 'label' => 'টেলার'],
        ]);

        return $this->makeResult($cols, $rows);
    }

    protected function financialVaultCash(Request $request): array
    {
        $cols = [
            ['key' => 'date', 'label' => 'তারিখ'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'expected', 'label' => 'ভল্ট ব্যালেন্স'],
        ];
        $rows = $this->cashCloseQuery()->orderByDesc('closing_date')->get()
            ->map(fn ($c) => [
                'date' => $this->fmtDate($c->closing_date),
                'branch' => $c->branch?->name ?? '',
                'expected' => $this->fmtMoney($c->expected_closing_balance),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function financialEodCashClosing(Request $request): array
    {
        $rows = $this->cashCloseQuery()->whereDate('closing_date', $this->to->toDateString())->get()
            ->map(fn ($c) => $this->mapCashCloseRow($c))->all();

        return $this->makeResult($this->financialCashCloseRowColumns(), $rows);
    }

    // -------------------------------------------------------------------------
    // Document reports
    // -------------------------------------------------------------------------

    protected function documentReport(string $type, Request $request): array
    {
        return match ($type) {
            'pending' => $this->documentByStatus($request, 'pending'),
            'verified' => $this->documentByStatus($request, 'verified'),
            'rejected' => $this->documentByStatus($request, 'rejected'),
            'ho_transfer' => $this->documentByStatus($request, 'transferred'),
            'courier' => $this->documentCourier($request),
            'returned' => $this->documentByStatus($request, 'returned'),
            'archived' => $this->documentByStatus($request, 'archived'),
            default => $this->emptyReport($this->resolveTitle('document', $type)),
        };
    }

    protected function documentColumns(): array
    {
        return [
            ['key' => 'document_number', 'label' => 'ডকুমেন্ট নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'status', 'label' => 'অবস্থা'],
            ['key' => 'verified_date', 'label' => 'যাচাই তারিখ'],
        ];
    }

    protected function mapDocumentRow(MemberDocument $d): array
    {
        return [
            'document_number' => $d->document_number,
            'member' => $d->member?->name ?? '',
            'branch' => $d->branch?->name ?? '',
            'type' => $d->document_type,
            'status' => MemberDocument::STATUS_LABELS[$d->status] ?? $d->status,
            'verified_date' => $this->fmtDate($d->verified_date),
        ];
    }

    protected function documentByStatus(Request $request, string $status): array
    {
        $rows = $this->documentQuery($request)->where('status', $status)->orderByDesc('created_at')->get()
            ->map(fn ($d) => $this->mapDocumentRow($d))->all();

        return $this->makeResult($this->documentColumns(), $rows, ['total' => count($rows)]);
    }

    protected function documentCourier(Request $request): array
    {
        $cols = [
            ['key' => 'document_number', 'label' => 'ডকুমেন্ট নং'],
            ['key' => 'member', 'label' => 'সদস্য'],
            ['key' => 'courier_ref', 'label' => 'কুরিয়ার রেফ'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->documentQuery($request)->whereNotNull('courier_ref')->where('courier_ref', '!=', '')->get()
            ->map(fn ($d) => [
                'document_number' => $d->document_number,
                'member' => $d->member?->name ?? '',
                'courier_ref' => $d->courier_ref,
                'status' => MemberDocument::STATUS_LABELS[$d->status] ?? $d->status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    // -------------------------------------------------------------------------
    // Branch reports
    // -------------------------------------------------------------------------

    protected function branchReport(string $type, Request $request): array
    {
        return match ($type) {
            'performance' => $this->branchPerformance($request),
            'income' => $this->financialBranchIncome($request),
            'expense' => $this->financialBranchExpense($request),
            'collection' => $this->financialBranchCollection($request),
            'loan' => $this->loanBranchWise($request),
            'customer' => $this->customerBranchWise($request),
            'employee' => $this->employeeBranchWise($request),
            'cash' => $this->financialBranchCashClosing($request),
            default => $this->emptyReport($this->resolveTitle('branch', $type)),
        };
    }

    protected function branchPerformance(Request $request): array
    {
        $cols = [
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'members', 'label' => 'সদস্য'],
            ['key' => 'savings', 'label' => 'সঞ্চয়'],
            ['key' => 'loans', 'label' => 'ঋণ বকেয়া'],
            ['key' => 'collection', 'label' => 'কালেকশন'],
        ];
        $branches = Branch::query()->when($this->branchId, fn ($q) => $q->where('id', $this->branchId))->get();
        $rows = $branches->map(function ($b) {
            $collection = CollectionSheet::query()
                ->where('branch_id', $b->id)
                ->whereBetween('collection_date', [$this->from->toDateString(), $this->to->toDateString()])
                ->sum('grand_total');

            return [
                'branch' => $b->name,
                'members' => Member::where('branch_id', $b->id)->where('status', 'active')->count(),
                'savings' => $this->fmtMoney(SavingsAccount::where('branch_id', $b->id)->where('status', 'active')->sum('balance')),
                'loans' => $this->fmtMoney(Loan::where('branch_id', $b->id)->where('status', 'active')->sum('outstanding')),
                'collection' => $this->fmtMoney($collection),
            ];
        })->all();

        return $this->makeResult($cols, $rows);
    }

    // -------------------------------------------------------------------------
    // Complaint reports
    // -------------------------------------------------------------------------

    protected function complaintReport(string $type, Request $request): array
    {
        return match ($type) {
            'summary' => $this->complaintSummary($request),
            'pending' => $this->complaintByStatus($request, ['open', 'pending', 'under_investigation', 'in_progress']),
            'resolved' => $this->complaintByStatus($request, ['resolved', 'closed']),
            'feedback' => $this->complaintFeedback($request),
            'support_performance' => $this->complaintSupportPerformance($request),
            'officer_wise' => $this->complaintOfficerWise($request),
            'compliance' => $this->complaintCompliance($request),
            'correction' => $this->complaintCorrection($request),
            'user_login' => $this->complaintUserLogin($request),
            'login_history' => $this->complaintLoginHistory($request),
            default => $this->emptyReport($this->resolveTitle('complaint', $type)),
        };
    }

    protected function complaintTicketColumns(): array
    {
        return [
            ['key' => 'ticket_number', 'label' => 'টিকেট নং'],
            ['key' => 'customer', 'label' => 'গ্রাহক'],
            ['key' => 'branch', 'label' => 'শাখা'],
            ['key' => 'category', 'label' => 'বিভাগ'],
            ['key' => 'priority', 'label' => 'অগ্রাধিকার'],
            ['key' => 'status', 'label' => 'অবস্থা'],
            ['key' => 'date', 'label' => 'তারিখ'],
        ];
    }

    protected function mapTicketRow(SupportTicket $t): array
    {
        return [
            'ticket_number' => $t->ticket_number,
            'customer' => $t->customer_name ?? $t->member?->name ?? '',
            'branch' => $t->branch?->name ?? '',
            'category' => $t->complaint_category,
            'priority' => SupportTicket::PRIORITY_LABELS[$t->priority] ?? $t->priority,
            'status' => SupportTicket::STATUS_LABELS[$t->ticket_status] ?? $t->ticket_status,
            'date' => $this->fmtDate($t->complaint_date),
        ];
    }

    protected function complaintSummary(Request $request): array
    {
        $cols = [
            ['key' => 'status', 'label' => 'অবস্থা'],
            ['key' => 'count', 'label' => 'সংখ্যা'],
        ];
        $rows = $this->supportTicketQuery($request)
            ->select('ticket_status', DB::raw('COUNT(*) as count'))
            ->groupBy('ticket_status')->get()
            ->map(fn ($r) => [
                'status' => SupportTicket::STATUS_LABELS[$r->ticket_status] ?? $r->ticket_status,
                'count' => $r->count,
            ])->all();

        return $this->makeResult($cols, $rows, ['total' => collect($rows)->sum('count')]);
    }

    protected function complaintByStatus(Request $request, array $statuses): array
    {
        $rows = $this->supportTicketQuery($request)->whereIn('ticket_status', $statuses)
            ->orderByDesc('complaint_date')->get()
            ->map(fn ($t) => $this->mapTicketRow($t))->all();

        return $this->makeResult($this->complaintTicketColumns(), $rows);
    }

    protected function complaintFeedback(Request $request): array
    {
        $cols = [
            ['key' => 'ticket_number', 'label' => 'টিকেট নং'],
            ['key' => 'customer', 'label' => 'গ্রাহক'],
            ['key' => 'rating', 'label' => 'রেটিং'],
            ['key' => 'feedback', 'label' => 'মতামত'],
        ];
        $rows = $this->supportTicketQuery($request)->whereNotNull('customer_feedback')->get()
            ->map(fn ($t) => [
                'ticket_number' => $t->ticket_number,
                'customer' => $t->customer_name ?? '',
                'rating' => $t->customer_rating,
                'feedback' => $t->customer_feedback,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function complaintSupportPerformance(Request $request): array
    {
        $cols = [
            ['key' => 'officer', 'label' => 'অফিসার'],
            ['key' => 'assigned', 'label' => 'অ্যাসাইন'],
            ['key' => 'resolved', 'label' => 'সমাধান'],
        ];
        $rows = $this->supportTicketQuery($request)
            ->select('assigned_officer_id',
                DB::raw('COUNT(*) as assigned'),
                DB::raw("SUM(CASE WHEN ticket_status IN ('resolved','closed') THEN 1 ELSE 0 END) as resolved"))
            ->groupBy('assigned_officer_id')->with('assignedOfficer')->get()
            ->map(fn ($r) => [
                'officer' => $r->assignedOfficer?->name ?? $r->assigned_officer_id,
                'assigned' => $r->assigned,
                'resolved' => $r->resolved,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function complaintOfficerWise(Request $request): array
    {
        return $this->complaintSupportPerformance($request);
    }

    protected function complaintCompliance(Request $request): array
    {
        $cols = [
            ['key' => 'ticket_number', 'label' => 'টিকেট নং'],
            ['key' => 'expected', 'label' => 'প্রত্যাশিত সমাধান'],
            ['key' => 'actual', 'label' => 'প্রকৃত সমাধান'],
            ['key' => 'status', 'label' => 'অবস্থা'],
        ];
        $rows = $this->supportTicketQuery($request)->whereNotNull('expected_resolution_date')->get()
            ->map(fn ($t) => [
                'ticket_number' => $t->ticket_number,
                'expected' => $this->fmtDate($t->expected_resolution_date),
                'actual' => $this->fmtDate($t->actual_resolution_date),
                'status' => SupportTicket::STATUS_LABELS[$t->ticket_status] ?? $t->ticket_status,
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function complaintCorrection(Request $request): array
    {
        $cols = [
            ['key' => 'ticket_number', 'label' => 'টিকেট নং'],
            ['key' => 'type', 'label' => 'ধরন'],
            ['key' => 'resolution', 'label' => 'সমাধান'],
            ['key' => 'date', 'label' => 'তারিখ'],
        ];
        $rows = $this->supportTicketQuery($request)->where('complaint_type', 'correction')->get()
            ->map(fn ($t) => [
                'ticket_number' => $t->ticket_number,
                'type' => $t->complaint_type,
                'resolution' => $t->resolution_details,
                'date' => $this->fmtDate($t->complaint_date),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function complaintUserLogin(Request $request): array
    {
        $cols = [
            ['key' => 'user', 'label' => 'ইউজার'],
            ['key' => 'ip', 'label' => 'আইপি'],
            ['key' => 'status', 'label' => 'অবস্থা'],
            ['key' => 'login_at', 'label' => 'লগইন'],
        ];
        $rows = $this->loginHistoryQuery()->orderByDesc('login_at')->get()
            ->map(fn ($l) => [
                'user' => $l->user_name,
                'ip' => $l->ip_address,
                'status' => $l->status,
                'login_at' => $l->login_at?->format('d-m-Y H:i'),
            ])->all();

        return $this->makeResult($cols, $rows);
    }

    protected function complaintLoginHistory(Request $request): array
    {
        return $this->complaintUserLogin($request);
    }
}

