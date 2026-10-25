<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuperLoginController extends Controller
{
    public function showLoginForm()
    {
        return redirect()->route('admin.loginForm');
    }

    public function login(Request $request)
    {
        return redirect()->route('admin.loginForm');
    }

    public function clearCaches()
    {
        return redirect()->route('admin.loginForm');
    }
}
