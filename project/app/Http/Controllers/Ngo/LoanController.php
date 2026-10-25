<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Loan;
use App\Models\Ngo\LoanApplication;
use App\Models\Ngo\LoanGuarantor;
use App\Models\Ngo\LoanRepayment;
use App\Models\Ngo\LoanSchedule;
use App\Models\Ngo\LoanPenalty;
use App\Models\Ngo\Member;
use App\Models\Ngo\Scheme;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends NgoBaseController
{
    // ======================== APPLICATIONS ========================

    public function applications(Request $request)
    {
        $apps = LoanApplication::with(['member', 'branch', 'scheme'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->search, fn($q, $s) => $q->whereHas('member', fn($mq) =>
                $mq->where('name', 'like', "%$s%")->orWhere('account_number', 'like', "%$s%")
            ))
            ->latest()->paginate(20)->withQueryString();

        $branches = $this->branches();
        $schemes = Scheme::active()->ofType('loan')->get();
        return view('ngo.loans.applications', compact('apps', 'branches', 'schemes'));
    }

    public function applyCreate()
    {
        $members = Member::active()->with('branch')->get();
        $schemes = Scheme::active()->ofType('loan')->get();
        return view('ngo.loans.apply', compact('members', 'schemes'));
    }

    public function applyStore(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'scheme_id' => 'required|exists:schemes,id',
            'requested_amount' => 'required|numeric|min:1000',
            'duration_months' => 'required|integer|min:1',
            'purpose' => 'required|in:agriculture,business,education,housing,emergency,other',
            'purpose_details' => 'nullable|string',
            'collateral' => 'nullable|string|max:100',
            'collateral_details' => 'nullable|string',
            'application_date' => 'required|date',
            'guarantors' => 'nullable|array',
            'guarantors.*.name' => 'required_with:guarantors|string',
            'guarantors.*.relation' => 'required_with:guarantors|string',
            'guarantors.*.phone' => 'nullable|string',
            'guarantors.*.nid_number' => 'nullable|string',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $validated['branch_id'] = $member->branch_id;
        $validated['application_number'] = LoanApplication::generateNumber();
        $validated['submitted_by'] = auth('admin')->id();

        $app = LoanApplication::create($validated);

        // Save guarantors
        if (!empty($validated['guarantors'])) {
            foreach ($validated['guarantors'] as $gData) {
                LoanGuarantor::create(['loan_application_id' => $app->id, ...$gData]);
            }
        }

        $this->audit('create', 'Loan', "Loan application {$app->application_number} submitted");
        return $this->success('Loan application submitted.', redirect()->route('ngo.loans.applications'));
    }

    public function applicationShow(LoanApplication $application)
    {
        $application->load(['member', 'branch', 'scheme', 'guarantors', 'loan']);
        return view('ngo.loans.application_show', compact('application'));
    }

    public function verify(LoanApplication $application)
    {
        $application->update(['status' => 'verified', 'verified_by' => auth('admin')->id(), 'verified_at' => now()]);
        $this->audit('verify', 'Loan', "Verified application {$application->application_number}");
        return $this->success('Application verified.');
    }

    public function approve(LoanApplication $application)
    {
        $application->update(['status' => 'approved', 'approved_by' => auth('admin')->id(), 'approved_at' => now()]);
        $this->audit('approve', 'Loan', "Approved application {$application->application_number}");
        return $this->success('Application approved. Now proceed to disbursement.');
    }

    public function reject(Request $request, LoanApplication $application)
    {
        $request->validate(['rejection_reason' => 'required|string']);
        $application->update(['status' => 'rejected', 'rejection_reason' => $request->rejection_reason]);
        return $this->success('Application rejected.');
    }

    // ======================== DISBURSEMENT ========================

    public function disburseForm(LoanApplication $application)
    {
        $application->load(['member', 'scheme']);
        $schemes = Scheme::active()->ofType('loan')->get();
        return view('ngo.loans.disburse', compact('application'));
    }

    public function disburse(Request $request, LoanApplication $application)
    {
        $validated = $request->validate([
            'disbursement_date' => 'required|date',
            'first_installment_date' => 'required|date|after:disbursement_date',
            'disbursement_method' => 'required|in:cash,bank,mobile_banking',
            'bank_account_no' => 'nullable|string',
            'processing_fee' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        $scheme = $application->scheme;
        $emi = Loan::calculateEmi(
            $application->requested_amount,
            $scheme->interest_rate,
            $application->duration_months,
            $scheme->interest_method
        );

        $totalPayable = $emi * $application->duration_months;

        DB::transaction(function () use ($application, $validated, $emi, $totalPayable, $scheme) {
            $loan = Loan::create([
                'loan_application_id' => $application->id,
                'member_id' => $application->member_id,
                'branch_id' => $application->branch_id,
                'scheme_id' => $application->scheme_id,
                'loan_number' => Loan::generateNumber(),
                'principal_amount' => $application->requested_amount,
                'interest_rate' => $scheme->interest_rate,
                'interest_method' => $scheme->interest_method,
                'duration_months' => $application->duration_months,
                'processing_fee' => $validated['processing_fee'] ?? 0,
                'total_payable' => $totalPayable,
                'total_paid' => 0,
                'outstanding' => $application->requested_amount,
                'disbursement_date' => $validated['disbursement_date'],
                'first_installment_date' => $validated['first_installment_date'],
                'disbursement_method' => $validated['disbursement_method'],
                'bank_account_no' => $validated['bank_account_no'],
                'disbursed_by' => auth('admin')->id(),
                'remarks' => $validated['remarks'],
            ]);

            // Generate EMI schedule
            $schedules = [];
            $firstDate = Carbon::parse($validated['first_installment_date']);
            $balance = $application->requested_amount;

            for ($i = 1; $i <= $application->duration_months; $i++) {
                if ($scheme->interest_method === 'flat') {
                    $interest = $application->requested_amount * ($scheme->interest_rate / 100) / 12;
                    $principal = $application->requested_amount / $application->duration_months;
                } else {
                    $monthlyRate = $scheme->interest_rate / 100 / 12;
                    $interest = $balance * $monthlyRate;
                    $principal = $emi - $interest;
                }
                $balance = max(0, $balance - $principal);

                $schedules[] = [
                    'loan_id' => $loan->id,
                    'installment_no' => $i,
                    'due_date' => $firstDate->copy()->addMonths($i - 1)->toDateString(),
                    'principal' => round($principal, 2),
                    'interest' => round($interest, 2),
                    'total_due' => round($emi, 2),
                    'paid_amount' => 0,
                    'balance' => round($balance, 2),
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            LoanSchedule::insert($schedules);
            $application->update(['status' => 'disbursed']);
        });

        $this->audit('disburse', 'Loan', "Disbursed loan for application {$application->application_number}");
        return $this->success('Loan disbursed successfully.', redirect()->route('ngo.loans.index'));
    }

    // ======================== ACTIVE LOANS ========================

    public function index(Request $request)
    {
        $loans = Loan::with(['member', 'branch', 'scheme'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->search, fn($q, $s) => $q->where('loan_number', 'like', "%$s%")
                ->orWhereHas('member', fn($mq) => $mq->where('name', 'like', "%$s%")))
            ->latest('disbursement_date')->paginate(20)->withQueryString();

        $branches = $this->branches();
        return view('ngo.loans.index', compact('loans', 'branches'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['member', 'branch', 'scheme', 'schedules', 'repayments', 'penalties']);
        return view('ngo.loans.show', compact('loan'));
    }

    public function repay(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'schedule_id' => 'nullable|exists:loan_schedules,id',
            'principal_paid' => 'required|numeric|min:0',
            'interest_paid' => 'required|numeric|min:0',
            'penalty_paid' => 'nullable|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank,mobile_banking',
            'remarks' => 'nullable|string',
        ]);

        $totalPaid = $validated['principal_paid'] + $validated['interest_paid'] + ($validated['penalty_paid'] ?? 0);

        DB::transaction(function () use ($loan, $validated, $totalPaid) {
            $outstanding = max(0, $loan->outstanding - $validated['principal_paid']);
            $loan->increment('total_paid', $totalPaid);
            $loan->increment('total_interest_paid', $validated['interest_paid']);
            $loan->increment('total_penalty_paid', $validated['penalty_paid'] ?? 0);
            $loan->update(['outstanding' => $outstanding, 'status' => $outstanding <= 0 ? 'closed' : 'active']);

            LoanRepayment::create([
                'loan_id' => $loan->id,
                'loan_schedule_id' => $validated['schedule_id'] ?? null,
                'member_id' => $loan->member_id,
                'branch_id' => $loan->branch_id,
                'principal_paid' => $validated['principal_paid'],
                'interest_paid' => $validated['interest_paid'],
                'penalty_paid' => $validated['penalty_paid'] ?? 0,
                'total_paid' => $totalPaid,
                'outstanding_after' => $outstanding,
                'payment_date' => $validated['payment_date'],
                'voucher_number' => 'REP' . date('YmdHis'),
                'payment_method' => $validated['payment_method'],
                'collected_by' => auth('admin')->id(),
                'created_by' => auth('admin')->id(),
                'remarks' => $validated['remarks'],
            ]);

            if ($validated['schedule_id'] ?? null) {
                LoanSchedule::find($validated['schedule_id'])->update([
                    'paid_amount' => DB::raw("paid_amount + {$totalPaid}"),
                    'status' => 'paid',
                ]);
            }
        });

        $this->audit('repayment', 'Loan', "Repayment ৳{$totalPaid} for loan {$loan->loan_number}");
        return $this->success('Repayment recorded.');
    }

    public function defaulters(Request $request)
    {
        $loans = Loan::with(['member', 'branch'])
            ->whereHas('schedules', fn($q) => $q->where('status', 'overdue'))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->latest()->paginate(20)->withQueryString();

        $branches = $this->branches();
        return view('ngo.loans.defaulters', compact('loans', 'branches'));
    }
}
