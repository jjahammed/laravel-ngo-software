<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ngo\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    protected function member()
    {
        return Auth::guard('customer')->user();
    }

    public function index()
    {
        $member = $this->member();
        $tickets = SupportTicket::where('member_id', $member->id)
            ->orderByDesc('id')
            ->paginate(15);

        return view('customer.complaints', compact('member', 'tickets'));
    }

    public function store(Request $request)
    {
        $member = $this->member();

        $data = $request->validate([
            'complaint_category' => 'nullable|string|max:100',
            'complaint_type' => 'nullable|string|max:100',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:' . implode(',', array_keys(SupportTicket::PRIORITY_LABELS)),
        ]);

        SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'individual_number' => SupportTicket::generateIndividualNumber(),
            'member_id' => $member->id,
            'customer_name' => $member->name,
            'mobile_number' => $member->phone,
            'branch_id' => $member->branch_id,
            'complaint_category' => $data['complaint_category'] ?? null,
            'complaint_type' => $data['complaint_type'] ?? null,
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'complaint_date' => now(),
            'ticket_status' => 'open',
        ]);

        return redirect()->route('customer.complaints')
            ->with('success', 'আপনার অভিযোগ সফলভাবে জমা হয়েছে।');
    }

    public function show(SupportTicket $ticket)
    {
        if ((int) $ticket->member_id !== (int) $this->member()->id) {
            abort(403, 'আপনি এই তথ্য দেখার অনুমতিপ্রাপ্ত নন।');
        }

        $ticket->load('assignedOfficer', 'branch');

        return view('customer.complaint_show', compact('ticket'));
    }
}
