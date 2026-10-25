<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Employee;
use App\Models\Ngo\EmployeeLocationTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LocationTrackingController extends NgoBaseController
{
    public function index(Request $request)
    {
        $trackings = EmployeeLocationTracking::with(['employee', 'branch'])
            ->when($request->employee_id, fn($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->from, fn($q) => $q->whereDate('tracking_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('tracking_date', '<=', $request->to))
            ->latest('tracking_date')
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.location_tracking.index', compact('trackings', 'branches', 'employees'));
    }

    public function create()
    {
        $branches = $this->branches();
        $employees = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.location_tracking.form', [
            'tracking' => new EmployeeLocationTracking(),
            'branches' => $branches,
            'employees' => $employees,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->trackingRules());

        $employee = Employee::findOrFail($validated['employee_id']);
        $validated['location_code'] = EmployeeLocationTracking::generateCode();
        $validated['branch_id'] = $validated['branch_id'] ?? $employee->branch_id;

        if ($request->hasFile('check_in_selfie')) {
            $validated['check_in_selfie'] = $request->file('check_in_selfie')->store('location_selfies', 'public');
        }
        if ($request->hasFile('check_out_selfie')) {
            $validated['check_out_selfie'] = $request->file('check_out_selfie')->store('location_selfies', 'public');
        }

        $tracking = EmployeeLocationTracking::create($validated);
        $this->audit('create', 'LocationTracking', "Location record {$tracking->location_code} for {$employee->employee_id}");

        return $this->success('Location tracking saved.', redirect()->route('ngo.hr.location.show', $tracking));
    }

    public function checkInForm()
    {
        $employees = Employee::where('status', 'active')->orderBy('name')->get();
        $branches = $this->branches();
        return view('ngo.location_tracking.checkin', compact('employees', 'branches'));
    }

    public function liveMap()
    {
        $branches = $this->branches();
        $employees = Employee::where('status', 'active')->orderBy('name')->get();
        $settings = $this->ngoSettings();
        return view('ngo.location_tracking.map', compact('branches', 'employees', 'settings'));
    }

    public function mapData(Request $request)
    {
        $today = today()->toDateString();

        $trackings = EmployeeLocationTracking::with(['employee', 'branch'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when($request->employee_id, fn($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->date, fn($q) => $q->whereDate('tracking_date', $request->date), fn($q) => $q->whereDate('tracking_date', $today))
            ->when($request->boolean('active_only'), fn($q) => $q->where('live_tracking_status', 'active'))
            ->latest('updated_at')
            ->get();

        $points = $trackings->map(fn($t) => [
            'id' => $t->id,
            'code' => $t->location_code,
            'employee' => $t->employee->name ?? '—',
            'employee_code' => $t->employee->employee_id ?? '',
            'branch' => $t->branch->name ?? '—',
            'lat' => (float) $t->latitude,
            'lng' => (float) $t->longitude,
            'accuracy' => $t->gps_accuracy,
            'address' => $t->location_address,
            'check_in' => $t->check_in_time ? substr($t->check_in_time, 0, 5) : null,
            'check_out' => $t->check_out_time ? substr($t->check_out_time, 0, 5) : null,
            'battery' => $t->battery_percentage,
            'status' => $t->live_tracking_status,
            'verified' => $t->location_verification_status,
            'selfie' => $t->check_in_selfie ? asset('storage/' . $t->check_in_selfie) : null,
            'url' => route('ngo.hr.location.show', $t),
            'updated' => $t->updated_at?->diffForHumans(),
        ]);

        return response()->json(['points' => $points]);
    }

    public function show(EmployeeLocationTracking $tracking)
    {
        $tracking->load(['employee', 'branch']);
        return view('ngo.location_tracking.show', compact('tracking'));
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'branch_id' => 'nullable|exists:branches,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'gps_accuracy' => 'nullable|numeric|min:0',
            'location_address' => 'nullable|string',
            'device_name' => 'nullable|string|max:191',
            'imei_number' => 'nullable|string|max:30',
            'internet_status' => 'nullable|in:online,offline',
            'battery_percentage' => 'nullable|integer|min:0|max:100',
            'check_in_selfie' => 'required|image|max:2048',
            'remarks' => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);
        $validated['location_code'] = EmployeeLocationTracking::generateCode();
        $validated['branch_id'] = $validated['branch_id'] ?? $employee->branch_id;
        $validated['tracking_date'] = today()->toDateString();
        $validated['check_in_time'] = now()->format('H:i:s');
        $validated['live_tracking_status'] = 'active';
        $validated['check_in_selfie'] = $request->file('check_in_selfie')->store('location_selfies', 'public');

        $tracking = EmployeeLocationTracking::create($validated);
        $this->audit('check_in', 'LocationTracking', "Check-in {$tracking->location_code} — {$employee->employee_id}");

        return $this->success('Check-in recorded.', redirect()->route('ngo.hr.location.show', $tracking));
    }

    public function checkOut(EmployeeLocationTracking $tracking, Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'gps_accuracy' => 'nullable|numeric|min:0',
            'location_address' => 'nullable|string',
            'travel_distance' => 'nullable|numeric|min:0',
            'travel_duration' => 'nullable|integer|min:0',
            'check_out_selfie' => 'nullable|image|max:2048',
            'live_tracking_status' => 'nullable|in:active,inactive',
            'remarks' => 'nullable|string',
        ]);

        $validated['check_out_time'] = now()->format('H:i:s');
        $validated['live_tracking_status'] = $validated['live_tracking_status'] ?? 'inactive';

        if ($request->hasFile('check_out_selfie')) {
            if ($tracking->check_out_selfie) {
                Storage::disk('public')->delete($tracking->check_out_selfie);
            }
            $validated['check_out_selfie'] = $request->file('check_out_selfie')->store('location_selfies', 'public');
        }

        if (!$validated['travel_duration'] && $tracking->check_in_time) {
            $in = \Carbon\Carbon::parse($tracking->tracking_date->format('Y-m-d') . ' ' . $tracking->check_in_time);
            $validated['travel_duration'] = max(0, $in->diffInMinutes(now()));
        }

        $tracking->update($validated);
        $this->audit('check_out', 'LocationTracking', "Check-out {$tracking->location_code}");

        return $this->success('Check-out recorded.', redirect()->route('ngo.hr.location.show', $tracking));
    }

    private function trackingRules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'branch_id' => 'nullable|exists:branches,id',
            'tracking_date' => 'required|date',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'gps_accuracy' => 'nullable|numeric|min:0',
            'location_address' => 'nullable|string',
            'travel_distance' => 'nullable|numeric|min:0',
            'travel_duration' => 'nullable|integer|min:0',
            'device_name' => 'nullable|string|max:191',
            'imei_number' => 'nullable|string|max:30',
            'internet_status' => 'nullable|in:online,offline',
            'check_in_selfie' => 'nullable|image|max:2048',
            'check_out_selfie' => 'nullable|image|max:2048',
            'location_verification_status' => 'nullable|in:verified,unverified',
            'live_tracking_status' => 'nullable|in:active,inactive',
            'battery_percentage' => 'nullable|integer|min:0|max:100',
            'remarks' => 'nullable|string',
        ];
    }
}
