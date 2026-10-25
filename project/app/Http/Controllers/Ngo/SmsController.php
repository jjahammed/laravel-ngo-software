<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\Member;
use App\Models\Ngo\NgoSetting;
use App\Models\Ngo\SmsLog;
use Illuminate\Http\Request;

class SmsController extends NgoBaseController
{
    public function index(Request $request)
    {
        $logs = SmsLog::with('member')
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
            ->latest()->paginate(30)->withQueryString();
        return view('ngo.sms.index', compact('logs'));
    }

    public function compose()
    {
        $branches = $this->branches();
        return view('ngo.sms.compose', compact('branches'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'phones' => 'required|string',
            'message' => 'required|string|max:500',
            'member_id' => 'nullable|exists:members,id',
        ]);

        $phones = array_filter(array_map('trim', explode(',', $validated['phones'])));
        $settings = NgoSetting::current();
        $sent = 0;

        foreach ($phones as $phone) {
            $result = $this->sendSms($phone, $validated['message'], $settings);
            $member = $validated['member_id'] ? Member::find($validated['member_id']) : Member::where('phone', $phone)->first();
            SmsLog::create([
                'message_number' => SmsLog::generateMessageNumber(),
                'member_id' => $member?->id ?? $validated['member_id'] ?? null,
                'customer_name' => $member?->name,
                'phone' => $phone,
                'message' => $validated['message'],
                'type' => 'general',
                'status' => $result['success'] ? 'sent' : 'failed',
                'provider_response' => $result['response'] ?? null,
                'gateway_response' => $result['response'] ?? null,
                'sent_by' => auth('admin')->id(),
            ]);
            if ($result['success']) $sent++;
        }

        return $this->success("SMS sent to {$sent} out of " . count($phones) . " numbers.");
    }

    public static function sendSms(string $phone, string $message, ?NgoSetting $settings = null): array
    {
        $settings = $settings ?? NgoSetting::current();

        if (!$settings->sms_enabled || empty($settings->sms_api_url)) {
            return ['success' => false, 'response' => 'SMS not configured'];
        }

        try {
            $url = $settings->sms_api_url;
            $params = [
                'api_key' => $settings->sms_api_key,
                'type' => 'text',
                'number' => $phone,
                'senderid' => $settings->sms_sender_id,
                'message' => $message,
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url . '?' . http_build_query($params));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return ['success' => $httpCode === 200, 'response' => $response];
        } catch (\Throwable $e) {
            return ['success' => false, 'response' => $e->getMessage()];
        }
    }
}
