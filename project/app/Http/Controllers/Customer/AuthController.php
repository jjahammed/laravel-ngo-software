<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ngo\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('customer.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [], [
            'login' => 'অ্যাকাউন্ট নম্বর / ফোন',
            'password' => 'পাসওয়ার্ড',
        ]);

        $member = Member::where(function ($q) use ($data) {
                $q->where('account_number', $data['login'])
                  ->orWhere('phone', $data['login']);
            })
            ->where('status', 'active')
            ->where('login_enabled', true)
            ->first();

        if (! $member || ! $member->password || ! Hash::check($data['password'], $member->password)) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', 'অ্যাকাউন্ট নম্বর/ফোন অথবা পাসওয়ার্ড সঠিক নয়।');
        }

        Auth::guard('customer')->login($member, true);

        $member->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('customer.dashboard'))
            ->with('success', 'স্বাগতম, ' . $member->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login')
            ->with('success', 'সফলভাবে লগআউট হয়েছে।');
    }
}
