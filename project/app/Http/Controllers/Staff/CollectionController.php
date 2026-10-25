<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\CollectionSheet;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $employee = auth('staff')->user();

        $ownSheets = CollectionSheet::where('field_officer_id', $employee->id)->exists();

        $query = CollectionSheet::with(['center', 'branch'])
            ->when($ownSheets, function ($q) use ($employee) {
                $q->where('field_officer_id', $employee->id);
            }, function ($q) use ($employee) {
                $q->where('branch_id', $employee->branch_id);
            })
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from, fn($q) => $q->whereDate('collection_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('collection_date', '<=', $request->to));

        $sheets = $query->latest('collection_date')->paginate(20)->withQueryString();

        $scope = $ownSheets ? 'own' : 'branch';

        return view('staff.collections', compact('sheets', 'scope', 'employee'));
    }

    public function show(CollectionSheet $sheet)
    {
        $employee = auth('staff')->user();

        $allowed = $sheet->field_officer_id === $employee->id
            || $sheet->branch_id === $employee->branch_id;
        abort_if(! $allowed, 403);

        $sheet->load(['center', 'branch', 'entries.member']);

        return view('staff.collection_show', compact('sheet'));
    }
}
