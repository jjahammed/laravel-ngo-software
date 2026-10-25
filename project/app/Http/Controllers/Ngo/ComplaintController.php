<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Employee;
use App\Models\Ngo\Member;
use App\Models\Ngo\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends NgoBaseController
{
    public function index(Request $request)
    {
        $tickets = SupportTicket::with(['member', 'branch', 'assignedOfficer'])
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->ticket_status, fn($q) => $q->where('ticket_status', $request->ticket_status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->search, fn($q, $s) => $q->where(fn($q2) =>
                $q2->where('ticket_number', 'like', "%$s%")
                    ->orWhere('customer_name', 'like', "%$s%")
                    ->orWhere('mobile_number', 'like', "%$s%")
                    ->orWhere('subject', 'like', "%$s%")
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $branches = $this->branches();

        return view('ngo.complaints.index', compact('tickets', 'branches'));
    }

    public function create()
    {
        $branches = $this->branches();
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $officers = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.complaints.form', [
            'ticket' => new SupportTicket(),
            'branches' => $branches,
            'members' => $members,
            'officers' => $officers,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->ticketRules());

        $validated['ticket_number'] = SupportTicket::generateTicketNumber();
        $validated['individual_number'] = SupportTicket::generateIndividualNumber();
        $validated['complaint_date'] = $validated['complaint_date'] ?? today()->toDateString();

        if ($request->hasFile('supporting_document')) {
            $validated['supporting_document'] = $request->file('supporting_document')->store('complaints', 'public');
        }

        $ticket = SupportTicket::create($validated);
        $this->audit('create', 'Complaint', "Ticket {$ticket->ticket_number} — {$ticket->subject}");

        return $this->success('Complaint registered.', redirect()->route('ngo.complaints.show', $ticket));
    }

    public function show(SupportTicket $complaint)
    {
        $complaint->load(['member', 'branch', 'assignedOfficer']);

        return view('ngo.complaints.show', ['ticket' => $complaint]);
    }

    public function edit(SupportTicket $complaint)
    {
        $branches = $this->branches();
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $officers = Employee::where('status', 'active')->orderBy('name')->get();

        return view('ngo.complaints.form', [
            'ticket' => $complaint,
            'branches' => $branches,
            'members' => $members,
            'officers' => $officers,
        ]);
    }

    public function update(Request $request, SupportTicket $complaint)
    {
        $validated = $request->validate($this->ticketRules($complaint->id));

        if ($request->hasFile('supporting_document')) {
            if ($complaint->supporting_document) {
                Storage::disk('public')->delete($complaint->supporting_document);
            }
            $validated['supporting_document'] = $request->file('supporting_document')->store('complaints', 'public');
        }

        $complaint->update($validated);
        $this->audit('update', 'Complaint', "Updated ticket {$complaint->ticket_number}");

        return $this->success('Complaint updated.', redirect()->route('ngo.complaints.show', $complaint));
    }

    public function updateStatus(Request $request, SupportTicket $complaint)
    {
        $validated = $request->validate([
            'ticket_status' => 'required|in:open,pending,under_investigation,in_progress,resolved,closed,rejected',
            'resolution_details' => 'nullable|string',
            'actual_resolution_date' => 'nullable|date',
            'customer_feedback' => 'nullable|string',
            'customer_rating' => 'nullable|integer|min:1|max:5',
            'remarks' => 'nullable|string',
        ]);

        if ($validated['ticket_status'] === 'resolved' && empty($validated['actual_resolution_date'])) {
            $validated['actual_resolution_date'] = today()->toDateString();
        }

        $complaint->update($validated);
        $this->audit('status', 'Complaint', "Ticket {$complaint->ticket_number} → {$validated['ticket_status']}");

        return $this->success('Ticket status updated.');
    }

    private function ticketRules(?int $ignoreId = null): array
    {
        return [
            'member_id' => 'nullable|exists:members,id',
            'customer_name' => 'required|string|max:191',
            'mobile_number' => 'required|string|max:20',
            'branch_id' => 'nullable|exists:branches,id',
            'complaint_category' => 'nullable|string|max:100',
            'complaint_type' => 'nullable|string|max:100',
            'subject' => 'required|string|max:191',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,emergency',
            'complaint_date' => 'nullable|date',
            'assigned_officer_id' => 'nullable|exists:employees,id',
            'expected_resolution_date' => 'nullable|date',
            'actual_resolution_date' => 'nullable|date',
            'resolution_details' => 'nullable|string',
            'supporting_document' => 'nullable|file|max:5120',
            'customer_feedback' => 'nullable|string',
            'customer_rating' => 'nullable|integer|min:1|max:5',
            'ticket_status' => 'nullable|in:open,pending,under_investigation,in_progress,resolved,closed,rejected',
            'remarks' => 'nullable|string',
        ];
    }
}
