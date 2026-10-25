<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin')->only(['loginAsAdmin', 'loginAsUser']);
    }

    public function loginAsAdmin($id)
    {
        $this->ensureSuperAdminCanImpersonate();

        if ((int) $id === 1) {
            return redirect()->back()->with('unsuccess', __('Super Admin account cannot be accessed this way.'));
        }

        $target = Admin::findOrFail($id);

        if ((int) $target->verify !== 1) {
            return redirect()->back()->with('unsuccess', __('This admin email is not verified.'));
        }

        $this->rememberImpersonator();
        Auth::guard('admin')->login($target);
        session(['impersonating_as' => 'admin']);

        return redirect()->route('ngo.dashboard');
    }

    public function loginAsUser($id)
    {
        $this->ensureSuperAdminCanImpersonate();
        $this->rememberImpersonator();

        $target = User::findOrFail($id);

        Auth::guard('admin')->logout();
        Auth::guard('web')->login($target);
        session(['impersonating_as' => 'user']);

        return redirect()->route('user.dashboard');
    }

    public function leave(Request $request)
    {
        $impersonatorId = session('impersonator_admin_id');

        if (!$impersonatorId) {
            return redirect()->route('admin.loginForm');
        }

        $superAdmin = Admin::find($impersonatorId);

        if (!$superAdmin || !$superAdmin->IsSuper()) {
            session()->forget(['impersonator_admin_id', 'impersonator_admin_name', 'impersonating_as']);
            Auth::guard('web')->logout();
            Auth::guard('admin')->logout();

            return redirect()->route('admin.loginForm')->with('unsuccess', __('Impersonation session expired.'));
        }

        if (session('impersonating_as') === 'user') {
            Auth::guard('web')->logout();
        }

        Auth::guard('admin')->login($superAdmin);
        session()->forget(['impersonator_admin_id', 'impersonator_admin_name', 'impersonating_as']);

        return redirect()->route('ngo.dashboard')->with('success', __('Returned to Super Admin account.'));
    }

    protected function ensureSuperAdminCanImpersonate(): void
    {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->IsSuper()) {
            return;
        }

        abort(403, 'Only Super Admin can use this feature.');
    }

    protected function rememberImpersonator(): void
    {
        if (session()->has('impersonator_admin_id')) {
            return;
        }

        $admin = Auth::guard('admin')->user();

        if (!$admin || !$admin->IsSuper()) {
            abort(403, 'Only Super Admin can use this feature.');
        }

        session([
            'impersonator_admin_id' => $admin->id,
            'impersonator_admin_name' => $admin->name,
        ]);
    }
}
