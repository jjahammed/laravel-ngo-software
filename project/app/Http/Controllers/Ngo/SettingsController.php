<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\NgoSetting;
use App\Models\Ngo\Scheme;
use App\Models\Ngo\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends NgoBaseController
{
    public function index()
    {
        $settings = NgoSetting::current();
        return view('ngo.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'org_name' => 'required|string|max:191',
            'org_short_name' => 'nullable|string|max:50',
            'currency_symbol' => 'required|string|max:10',
            'currency_code' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
            'financial_year_start' => 'required|string',
            'financial_year_end' => 'required|string',
            'reg_number' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'sms_api_key' => 'nullable|string',
            'sms_api_url' => 'nullable|url',
            'sms_sender_id' => 'nullable|string|max:50',
            'sms_enabled' => 'nullable|boolean',
            'google_map_api_key' => 'nullable|string|max:191',
            'live_tracking_enabled' => 'nullable|boolean',
            'auto_logout_minutes' => 'nullable|integer|min:5',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,svg,webp,gif|max:2048',
            'favicon' => 'nullable|file|max:2048',
        ]);

        $settings = NgoSetting::current();
        $ngoAssetDir = public_path('assets/images/ngo');
        if (!is_dir($ngoAssetDir)) {
            mkdir($ngoAssetDir, 0775, true);
        }

        if ($request->hasFile('logo')) {
            $this->deleteNgoUpload($settings->logo);
            $file = $request->file('logo');
            $name = 'logo_'.time().'_'.uniqid().'.'.strtolower($file->getClientOriginalExtension() ?: 'png');
            $file->move($ngoAssetDir, $name);
            $validated['logo'] = 'assets/images/ngo/'.$name;
        }

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            $ext = strtolower($file->getClientOriginalExtension() ?: '');
            $allowed = ['jpeg', 'jpg', 'png', 'svg', 'ico', 'webp', 'gif'];
            if (!in_array($ext, $allowed, true)) {
                return back()->withErrors(['favicon' => 'ফেভআইকন অবশ্যই jpeg, jpg, png, svg, ico, webp বা gif হতে হবে।'])->withInput();
            }
            $this->deleteNgoUpload($settings->favicon);
            $name = 'favicon_'.time().'_'.uniqid().'.'.$ext;
            $file->move($ngoAssetDir, $name);
            $validated['favicon'] = 'assets/images/ngo/'.$name;
        }

        $validated['sms_enabled'] = $request->boolean('sms_enabled');
        $validated['live_tracking_enabled'] = $request->boolean('live_tracking_enabled');
        $settings->update($validated);
        $this->audit('update', 'Settings', 'Updated NGO settings');
        return $this->success('Settings updated.');
    }

    private function deleteNgoUpload(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        if (str_starts_with($path, 'assets/')) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
            return;
        }

        Storage::disk('public')->delete($path);
    }

    // ======================== SCHEMES ========================

    public function schemes(Request $request)
    {
        $schemes = Scheme::when($request->type, fn($q) => $q->where('type', $request->type))
            ->latest()->paginate(20)->withQueryString();
        return view('ngo.settings.schemes', compact('schemes'));
    }

    public function createScheme()
    {
        return view('ngo.settings.scheme_form', ['scheme' => new Scheme()]);
    }

    public function storeScheme(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:loan,dps,fdr,savings',
            'name' => 'required|string|max:191',
            'code' => 'required|string|max:30|unique:schemes,code',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'interest_method' => 'required|in:flat,declining',
            'duration_months' => 'nullable|integer|min:1',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'processing_fee_percent' => 'nullable|numeric|min:0',
            'late_fee_percent' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Scheme::create($validated);
        return $this->success('Scheme created.', redirect()->route('ngo.settings.schemes'));
    }

    public function editScheme(Scheme $scheme)
    {
        return view('ngo.settings.scheme_form', compact('scheme'));
    }

    public function updateScheme(Request $request, Scheme $scheme)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'interest_method' => 'required|in:flat,declining',
            'duration_months' => 'nullable|integer|min:1',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'processing_fee_percent' => 'nullable|numeric|min:0',
            'late_fee_percent' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $scheme->update($validated);
        return $this->success('Scheme updated.', redirect()->route('ngo.settings.schemes'));
    }

    public function auditLogs(Request $request)
    {
        $logs = AuditLog::with('admin')
            ->when($request->admin_id, fn($q) => $q->where('admin_id', $request->admin_id))
            ->when($request->module, fn($q) => $q->where('module', $request->module))
            ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
            ->latest()->paginate(30)->withQueryString();
        return view('ngo.settings.audit_logs', compact('logs'));
    }
}
