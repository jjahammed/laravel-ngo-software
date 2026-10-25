<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use App\Models\Ngo\AuditLog;
use App\Models\Ngo\Branch;
use App\Models\Ngo\NgoSetting;
use Illuminate\Http\Request;

abstract class NgoBaseController extends Controller
{
    protected function ngoSettings(): NgoSetting
    {
        return NgoSetting::current();
    }

    protected function branches()
    {
        return Branch::where('status', 'active')->orderBy('name')->get();
    }

    protected function currentBranchId(): ?int
    {
        $admin = auth('admin')->user();
        return $admin->branch_id ?? null;
    }

    protected function audit(string $action, string $module, ?string $desc = null): void
    {
        AuditLog::log($action, $module, $desc);
    }

    protected function success(string $message, $redirect = null)
    {
        session()->flash('success', $message);
        return $redirect ?? back();
    }

    protected function error(string $message, $redirect = null)
    {
        session()->flash('error', $message);
        return $redirect ?? back();
    }
}
