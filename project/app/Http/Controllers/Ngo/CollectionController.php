<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Center;
use App\Models\Ngo\CollectionEntry;
use App\Models\Ngo\CollectionSheet;
use App\Models\Ngo\Member;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CollectionController extends NgoBaseController
{
    // ======================== CENTERS ========================

    public function centers(Request $request)
    {
        $centers = Center::with('branch')
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->latest()->paginate(20)->withQueryString();
        $branches = $this->branches();
        return view('ngo.collection.centers', compact('centers', 'branches'));
    }

    public function createCenter()
    {
        $branches = $this->branches();
        $fieldOfficers = Admin::where('status', 1)->get();
        return view('ngo.collection.center_form', ['center' => new Center(), 'branches' => $branches, 'fieldOfficers' => $fieldOfficers]);
    }

    public function storeCenter(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:191',
            'code' => 'required|string|max:20|unique:centers,code',
            'address' => 'nullable|string',
            'field_officer_id' => 'nullable|exists:admins,id',
            'collection_day' => 'nullable|in:saturday,sunday,monday,tuesday,wednesday,thursday,friday',
            'collection_time' => 'nullable|date_format:H:i',
        ]);

        Center::create($validated);
        return $this->success('Center created.', redirect()->route('ngo.collection.centers'));
    }

    public function editCenter(Center $center)
    {
        $branches = $this->branches();
        $fieldOfficers = Admin::where('status', 1)->get();
        return view('ngo.collection.center_form', compact('center', 'branches', 'fieldOfficers'));
    }

    public function updateCenter(Request $request, Center $center)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:191',
            'code' => "required|string|max:20|unique:centers,code,{$center->id}",
            'address' => 'nullable|string',
            'field_officer_id' => 'nullable|exists:admins,id',
            'collection_day' => 'nullable|in:saturday,sunday,monday,tuesday,wednesday,thursday,friday',
            'collection_time' => 'nullable|date_format:H:i',
            'status' => 'required|in:active,inactive',
        ]);

        $center->update($validated);
        return $this->success('Center updated.', redirect()->route('ngo.collection.centers'));
    }

    // ======================== COLLECTION SHEETS ========================

    public function sheets(Request $request)
    {
        $sheets = CollectionSheet::with(['center', 'branch'])
            ->when($request->center_id, fn($q) => $q->where('center_id', $request->center_id))
            ->when($request->date, fn($q) => $q->whereDate('collection_date', $request->date))
            ->latest('collection_date')->paginate(20)->withQueryString();

        $centers = Center::where('status', 'active')->get();
        return view('ngo.collection.sheets', compact('sheets', 'centers'));
    }

    public function createSheet(Request $request)
    {
        $centers = Center::where('status', 'active')->with('branch')->get();
        return view('ngo.collection.sheet_form', compact('centers'));
    }

    public function storeSheet(Request $request)
    {
        $validated = $request->validate([
            'center_id' => 'required|exists:centers,id',
            'collection_date' => 'required|date',
        ]);

        $center = Center::findOrFail($validated['center_id']);
        $sheet = CollectionSheet::create([
            'center_id' => $center->id,
            'branch_id' => $center->branch_id,
            'collection_date' => $validated['collection_date'],
            'field_officer_id' => auth('admin')->id(),
        ]);

        return $this->success('Collection sheet created.', redirect()->route('ngo.collection.sheet.entry', $sheet));
    }

    public function sheetEntry(CollectionSheet $sheet)
    {
        $sheet->load(['center.branch', 'entries.member']);
        $members = Member::where('branch_id', $sheet->branch_id)->where('status', 'active')->get();
        return view('ngo.collection.sheet_entry', compact('sheet', 'members'));
    }

    public function saveEntries(Request $request, CollectionSheet $sheet)
    {
        $validated = $request->validate([
            'entries' => 'required|array',
            'entries.*.member_id' => 'required|exists:members,id',
            'entries.*.savings_amount' => 'nullable|numeric|min:0',
            'entries.*.loan_repayment' => 'nullable|numeric|min:0',
            'entries.*.dps_amount' => 'nullable|numeric|min:0',
            'entries.*.penalty' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($sheet, $validated) {
            $sheet->entries()->delete();

            $totalSavings = 0; $totalLoan = 0; $totalDps = 0;
            $inserts = [];

            foreach ($validated['entries'] as $entry) {
                $savings = (float)($entry['savings_amount'] ?? 0);
                $loan = (float)($entry['loan_repayment'] ?? 0);
                $dps = (float)($entry['dps_amount'] ?? 0);
                $penalty = (float)($entry['penalty'] ?? 0);
                $total = $savings + $loan + $dps + $penalty;

                if ($total <= 0) continue;

                $totalSavings += $savings;
                $totalLoan += $loan;
                $totalDps += $dps;

                $inserts[] = [
                    'collection_sheet_id' => $sheet->id,
                    'member_id' => $entry['member_id'],
                    'savings_amount' => $savings,
                    'loan_repayment' => $loan,
                    'dps_amount' => $dps,
                    'penalty' => $penalty,
                    'total' => $total,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if ($inserts) CollectionEntry::insert($inserts);

            $sheet->update([
                'total_savings' => $totalSavings,
                'total_loan_repayment' => $totalLoan,
                'total_dps' => $totalDps,
                'grand_total' => $totalSavings + $totalLoan + $totalDps,
                'status' => 'submitted',
            ]);
        });

        return $this->success('Collection entries saved.', redirect()->route('ngo.collection.sheets'));
    }

    public function verifySheet(CollectionSheet $sheet)
    {
        $sheet->update(['status' => 'verified', 'verified_by' => auth('admin')->id(), 'verified_at' => now()]);
        return $this->success('Sheet verified.');
    }

    public function printSheet(CollectionSheet $sheet)
    {
        $sheet->load(['center.branch', 'entries.member']);
        return view('ngo.collection.sheet_print', compact('sheet'));
    }
}
