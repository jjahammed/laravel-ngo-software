<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    protected function member()
    {
        return Auth::guard('customer')->user();
    }

    public function edit()
    {
        $member = $this->member();

        return view('customer.profile', compact('member'));
    }

    public function update(Request $request)
    {
        $member = $this->member();

        $data = $request->validate([
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $update = [
            'phone' => $data['phone'] ?? $member->phone,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            if ($member->photo && Storage::disk('public')->exists($member->photo)) {
                Storage::disk('public')->delete($member->photo);
            }
            $update['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($update);

        return redirect()->route('customer.profile')
            ->with('success', 'প্রোফাইল সফলভাবে হালনাগাদ হয়েছে।');
    }

    public function password()
    {
        $member = $this->member();

        return view('customer.password', compact('member'));
    }

    public function updatePassword(Request $request)
    {
        $member = $this->member();

        $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        if (! $member->password || ! Hash::check($request->current_password, $member->password)) {
            return back()->with('error', 'বর্তমান পাসওয়ার্ড সঠিক নয়।');
        }

        $member->forceFill(['password' => Hash::make($request->password)])->save();

        return redirect()->route('customer.password')
            ->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।');
    }
}
