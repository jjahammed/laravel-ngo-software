<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\AccountHead;
use App\Models\Ngo\BankAccount;
use App\Models\Ngo\FundTransfer;
use App\Models\Ngo\Voucher;
use App\Models\Ngo\VoucherItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingController extends NgoBaseController
{
    // ======================== CHART OF ACCOUNTS ========================

    public function chartOfAccounts()
    {
        $heads = AccountHead::with('children')->whereNull('parent_id')->orderBy('type')->orderBy('code')->get();
        return view('ngo.accounting.chart', compact('heads'));
    }

    public function createHead(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:account_heads,id',
            'type' => 'required|in:asset,liability,income,expense,equity',
            'code' => 'required|string|max:20|unique:account_heads,code',
            'name' => 'required|string|max:191',
        ]);

        $level = $validated['parent_id'] ? (AccountHead::find($validated['parent_id'])->level + 1) : 1;
        $head = AccountHead::create([...$validated, 'level' => $level]);
        return $this->success("Account head '{$head->name}' created.", redirect()->route('ngo.accounting.chart'));
    }

    // ======================== VOUCHERS ========================

    public function vouchers(Request $request)
    {
        $vouchers = Voucher::with('branch')
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from, fn($q) => $q->whereDate('voucher_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('voucher_date', '<=', $request->to))
            ->latest('voucher_date')->paginate(20)->withQueryString();

        return view('ngo.accounting.vouchers', compact('vouchers'));
    }

    public function createVoucher(Request $request)
    {
        $heads = AccountHead::active()->orderBy('name')->get();
        $branches = $this->branches();
        return view('ngo.accounting.voucher_form', compact('heads', 'branches'));
    }

    public function storeVoucher(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'type' => 'required|in:debit,credit,journal,contra',
            'voucher_date' => 'required|date',
            'narration' => 'nullable|string',
            'items' => 'required|array|min:2',
            'items.*.account_head_id' => 'required|exists:account_heads,id',
            'items.*.debit' => 'nullable|numeric|min:0',
            'items.*.credit' => 'nullable|numeric|min:0',
        ]);

        $totalDebit = collect($validated['items'])->sum('debit');
        $totalCredit = collect($validated['items'])->sum('credit');

        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            return back()->withErrors(['items' => 'Total debits must equal total credits.'])->withInput();
        }

        DB::transaction(function () use ($validated, $totalDebit) {
            $voucher = Voucher::create([
                'branch_id' => $validated['branch_id'] ?? null,
                'type' => $validated['type'],
                'voucher_number' => Voucher::generateNumber($validated['type']),
                'voucher_date' => $validated['voucher_date'],
                'total_amount' => $totalDebit,
                'narration' => $validated['narration'],
                'status' => 'posted',
                'created_by' => auth('admin')->id(),
                'approved_by' => auth('admin')->id(),
                'approved_at' => now(),
            ]);

            foreach ($validated['items'] as $item) {
                VoucherItem::create([
                    'voucher_id' => $voucher->id,
                    'account_head_id' => $item['account_head_id'],
                    'debit' => $item['debit'] ?? 0,
                    'credit' => $item['credit'] ?? 0,
                    'narration' => $item['narration'] ?? null,
                ]);
            }
        });

        $this->audit('create', 'Voucher', "Created {$validated['type']} voucher");
        return $this->success('Voucher created and posted.', redirect()->route('ngo.accounting.vouchers'));
    }

    public function showVoucher(Voucher $voucher)
    {
        $voucher->load(['items.accountHead', 'branch']);
        return view('ngo.accounting.voucher_show', compact('voucher'));
    }

    // ======================== BANK ACCOUNTS ========================

    public function bankAccounts()
    {
        $accounts = BankAccount::with('branch')->get();
        $branches = $this->branches();
        return view('ngo.accounting.bank_accounts', compact('accounts', 'branches'));
    }

    public function storeBankAccount(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'bank_name' => 'required|string|max:191',
            'branch_name' => 'nullable|string|max:191',
            'account_number' => 'required|string|max:50|unique:bank_accounts,account_number',
            'account_name' => 'required|string|max:191',
            'account_type' => 'required|in:current,savings,stdr',
            'opening_balance' => 'nullable|numeric|min:0',
        ]);

        $validated['current_balance'] = $validated['opening_balance'] ?? 0;
        BankAccount::create($validated);
        return $this->success('Bank account added.', redirect()->route('ngo.accounting.bank_accounts'));
    }

    // ======================== FUND TRANSFER ========================

    public function fundTransfers()
    {
        $transfers = FundTransfer::with(['fromBranch', 'toBranch'])->latest()->paginate(20);
        $branches = $this->branches();
        return view('ngo.accounting.fund_transfers', compact('transfers', 'branches'));
    }

    public function storeFundTransfer(Request $request)
    {
        $validated = $request->validate([
            'from_branch_id' => 'required|exists:branches,id',
            'to_branch_id' => 'required|exists:branches,id|different:from_branch_id',
            'amount' => 'required|numeric|min:1',
            'transfer_date' => 'required|date',
            'purpose' => 'nullable|string',
        ]);

        $validated['created_by'] = auth('admin')->id();
        $validated['reference_number'] = 'FT' . date('YmdHis');
        $validated['status'] = 'completed';
        FundTransfer::create($validated);
        $this->audit('create', 'FundTransfer', "Fund transfer ৳{$validated['amount']}");
        return $this->success('Fund transfer recorded.', redirect()->route('ngo.accounting.fund_transfers'));
    }
}
