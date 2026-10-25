<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\SalarySheetItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $employee = auth('staff')->user();

        return view('staff.profile', compact('employee'));
    }

    public function update(Request $request)
    {
        $employee = auth('staff')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('employees', 'phone')->ignore($employee->id)],
            'email' => ['nullable', 'email', 'max:191', Rule::unique('employees', 'email')->ignore($employee->id)],
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $validated['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($validated);

        return redirect()->route('staff.profile')->with('success', 'প্রোফাইল আপডেট হয়েছে।');
    }

    public function password()
    {
        return view('staff.password');
    }

    public function updatePassword(Request $request)
    {
        $employee = auth('staff')->user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (! $employee->password || ! Hash::check($request->current_password, $employee->password)) {
            return back()->with('error', 'বর্তমান পাসওয়ার্ড সঠিক নয়।');
        }

        $employee->forceFill(['password' => Hash::make($request->password)])->save();

        return redirect()->route('staff.password')->with('success', 'পাসওয়ার্ড পরিবর্তন হয়েছে।');
    }

    public function salary()
    {
        $employee = auth('staff')->user();

        $items = SalarySheetItem::with('sheet')
            ->where('employee_id', $employee->id)
            ->orderByDesc('id')
            ->paginate(20);

        return view('staff.salary', compact('employee', 'items'));
    }
}
