<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Branch;
use Illuminate\Http\Request;

class BranchController extends NgoBaseController
{
    public function index()
    {
        $branches = Branch::withCount(['members', 'centers'])
            ->latest()->paginate(20);
        return view('ngo.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('ngo.branches.form', ['branch' => new Branch()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'code' => 'required|string|max:20|unique:branches,code',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'manager_name' => 'nullable|string|max:191',
            'max_loan_limit' => 'nullable|numeric|min:0',
            'max_savings_limit' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $branch = Branch::create($validated);
        $this->audit('create', 'Branch', "Created branch: {$branch->name}");
        return $this->success('Branch created successfully.', redirect()->route('ngo.branches.index'));
    }

    public function edit(Branch $branch)
    {
        return view('ngo.branches.form', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'code' => "required|string|max:20|unique:branches,code,{$branch->id}",
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'manager_name' => 'nullable|string|max:191',
            'max_loan_limit' => 'nullable|numeric|min:0',
            'max_savings_limit' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $branch->update($validated);
        $this->audit('update', 'Branch', "Updated branch: {$branch->name}");
        return $this->success('Branch updated successfully.', redirect()->route('ngo.branches.index'));
    }

    public function destroy(Branch $branch)
    {
        if ($branch->members()->count() > 0) {
            return $this->error('Cannot delete branch with existing members.');
        }
        $branch->delete();
        $this->audit('delete', 'Branch', "Deleted branch: {$branch->name}");
        return $this->success('Branch deleted.', redirect()->route('ngo.branches.index'));
    }
}
