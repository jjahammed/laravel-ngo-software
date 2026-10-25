<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\EmailLog;
use App\Models\Ngo\Member;
use App\Models\Ngo\SmsLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CommunicationController extends NgoBaseController
{
    public function smsHistory(Request $request)
    {
        $logs = SmsLog::with('member')
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->phone, fn($q) => $q->where('phone', 'like', '%' . $request->phone . '%'))
            ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('created_at', '<=', $request->to))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('ngo.communication.sms_history', compact('logs'));
    }

    public function emailHistory(Request $request)
    {
        $logs = EmailLog::with('member')
            ->when($request->delivery_status, fn($q) => $q->where('delivery_status', $request->delivery_status))
            ->when($request->email, fn($q) => $q->where('email_address', 'like', '%' . $request->email . '%'))
            ->when($request->from, fn($q) => $q->whereDate('sent_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('sent_date', '<=', $request->to))
            ->latest('sent_date')
            ->paginate(20)
            ->withQueryString();

        return view('ngo.communication.email_history', compact('logs'));
    }

    public function emailCompose()
    {
        return view('ngo.communication.email_compose');
    }

    public function sendEmail(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'customer_name' => 'nullable|string|max:191',
            'email_address' => 'required|email|max:100',
            'subject' => 'required|string|max:191',
            'email_content' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        if ($validated['member_id'] && empty($validated['customer_name'])) {
            $member = Member::find($validated['member_id']);
            $validated['customer_name'] = $member?->name;
        }

        $validated['message_number'] = EmailLog::generateMessageNumber();
        $validated['sent_by'] = auth('admin')->id();
        $validated['sent_date'] = now();

        $deliveryStatus = 'sent';
        try {
            Mail::raw($validated['email_content'], function ($message) use ($validated) {
                $message->to($validated['email_address'])
                    ->subject($validated['subject']);
            });
        } catch (\Throwable $e) {
            $deliveryStatus = 'failed';
            $validated['remarks'] = trim(($validated['remarks'] ?? '') . ' ' . $e->getMessage());
        }

        $validated['delivery_status'] = $deliveryStatus;
        $log = EmailLog::create($validated);

        $this->audit('send', 'Communication', "Email {$log->message_number} to {$log->email_address}");

        if ($deliveryStatus === 'failed') {
            return $this->error('Email could not be sent. Logged as failed.', redirect()->route('ngo.communication.email_history'));
        }

        return $this->success('Email sent and logged.', redirect()->route('ngo.communication.email_history'));
    }
}
