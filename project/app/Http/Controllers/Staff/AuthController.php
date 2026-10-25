<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Ngo\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('staff.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $credentials['login'];

        $employee = Employee::where('status', 'active')
            ->where('login_enabled', true)
            ->where(function ($q) use ($login) {
                $q->where('employee_id', $login)
                    ->orWhere('email', $login)
                    ->orWhere('phone', $login);
            })
            ->first();

        if (! $employee || ! $employee->password || ! Hash::check($credentials['password'], $employee->password)) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', 'ভুল লগইন তথ্য অথবা অ্যাকাউন্ট নিষ্ক্রিয়।');
        }

        Auth::guard('staff')->login($employee, $request->boolean('remember'));

        $employee->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();

        return redirect()->intended(route('staff.dashboard'))
            ->with('success', 'স্বাগতম, ' . $employee->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::guard('staff')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }
}
