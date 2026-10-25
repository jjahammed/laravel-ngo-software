@extends('ngo.layouts.app')
@section('page-title', 'SMS পাঠান')
@section('content')
<div class="page-header">
    <div><div class="page-title">SMS রচনা ও পাঠান</div></div>
    <a href="{{ route('ngo.sms.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">SMS পাঠান</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.sms.send') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">মোবাইল নম্বর (একাধিক হলে কমা দিয়ে আলাদা করুন)</label>
                    <textarea name="phones" class="form-control" rows="3" placeholder="01XXXXXXXXX, 01XXXXXXXXX" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">বার্তা (<span id="charCount">0</span>/500)</label>
                    <textarea name="message" class="form-control" rows="5" required oninput="document.getElementById('charCount').textContent=this.value.length"></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> SMS পাঠান</button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">টেমপ্লেট</span></div>
        <div class="card-body">
            @php $templates = [
                'জমা নিশ্চিতকরণ' => 'প্রিয় সদস্য, আপনার একাউন্টে [AMOUNT] টাকা জমা হয়েছে। বর্তমান ব্যালেন্স: [BALANCE]। ধন্যবাদ।',
                'কিস্তির রিমাইন্ডার' => 'প্রিয় [NAME], আপনার ঋণের কিস্তি [DATE] তারিখে দেওয়ার কথা। কিস্তির পরিমাণ: [AMOUNT] টাকা। সময়মতো পরিশোধ করুন।',
                'পাওনা রিমাইন্ডার' => 'প্রিয় [NAME], আপনার ঋণের [COUNT] টি কিস্তি বকেয়া আছে। মোট বকেয়া: [AMOUNT] টাকা। যোগাযোগ করুন।',
                'ঋণ অনুমোদন' => 'প্রিয় [NAME], আপনার [AMOUNT] টাকার ঋণ অনুমোদিত হয়েছে। শীঘ্রই অফিসে যোগাযোগ করুন।',
            ]; @endphp
            @foreach($templates as $title => $text)
            <div style="border:1px solid var(--border);border-radius:8px;padding:12px;margin-bottom:12px;cursor:pointer;" onclick="document.querySelector('[name=message]').value='{{ $text }}'">
                <div style="font-weight:600;margin-bottom:6px;">{{ $title }}</div>
                <div style="font-size:12px;color:var(--text-light);">{{ Str::limit($text, 80) }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
