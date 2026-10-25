<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class LicenseController extends Controller
{
    public function licenseInfo()
    {
        return redirect()->route('admin.dashboard');
    }
}
