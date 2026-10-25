@extends('ngo.layouts.app')
@section('page-title', $member->exists ? 'সদস্য সম্পাদনা' : 'নতুন সদস্য ভর্তি')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $member->exists ? 'সদস্য সম্পাদনা' : 'নতুন সদস্য ভর্তি' }}</div>
        @if($member->exists)<div class="page-subtitle">একাউন্ট: {{ $member->account_number }}</div>@endif
    </div>
    <a href="{{ route('ngo.members.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ $member->exists ? route('ngo.members.update', $member) : route('ngo.members.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($member->exists) @method('PUT') @endif

    {{-- PERSONAL INFO --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">ব্যক্তিগত তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">শাখা <span style="color:red">*</span></label>
                    <select name="branch_id" class="form-control @error('branch_id') is-invalid @enderror" required>
                        <option value="">শাখা নির্বাচন করুন</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $member->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">পূর্ণ নাম <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">পিতার নাম</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $member->father_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মাতার নাম</label>
                    <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name', $member->mother_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">স্বামী/স্ত্রীর নাম</label>
                    <input type="text" name="spouse_name" class="form-control" value="{{ old('spouse_name', $member->spouse_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">জন্ম তারিখ</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $member->date_of_birth?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">লিঙ্গ <span style="color:red">*</span></label>
                    <select name="gender" class="form-control" required>
                        <option value="male" {{ old('gender', $member->gender) === 'male' ? 'selected' : '' }}>পুরুষ</option>
                        <option value="female" {{ old('gender', $member->gender) === 'female' ? 'selected' : '' }}>মহিলা</option>
                        <option value="other" {{ old('gender', $member->gender) === 'other' ? 'selected' : '' }}>অন্যান্য</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">জাতীয় পরিচয়পত্র নং (NID)</label>
                    <input type="text" name="nid_number" class="form-control" value="{{ old('nid_number', $member->nid_number) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোবাইল নম্বর <span style="color:red">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">বিকল্প মোবাইল</label>
                    <input type="text" name="phone2" class="form-control" value="{{ old('phone2', $member->phone2) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $member->email) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">পেশা <span style="color:red">*</span></label>
                    <select name="occupation" class="form-control" required>
                        <option value="farmer" {{ old('occupation', $member->occupation) === 'farmer' ? 'selected' : '' }}>কৃষক</option>
                        <option value="business" {{ old('occupation', $member->occupation) === 'business' ? 'selected' : '' }}>ব্যবসায়ী</option>
                        <option value="service" {{ old('occupation', $member->occupation) === 'service' ? 'selected' : '' }}>চাকরিজীবী</option>
                        <option value="housewife" {{ old('occupation', $member->occupation) === 'housewife' ? 'selected' : '' }}>গৃহিণী</option>
                        <option value="other" {{ old('occupation', $member->occupation) === 'other' ? 'selected' : '' }}>অন্যান্য</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">মাসিক আয় (৳)</label>
                    <input type="number" name="monthly_income" class="form-control" value="{{ old('monthly_income', $member->monthly_income) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">ভর্তির তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="join_date" class="form-control @error('join_date') is-invalid @enderror" value="{{ old('join_date', $member->join_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
                    @error('join_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @if($member->exists)
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ old('status', $member->status) === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                        <option value="inactive" {{ old('status', $member->status) === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                        <option value="suspended" {{ old('status', $member->status) === 'suspended' ? 'selected' : '' }}>স্থগিত</option>
                    </select>
                </div>
                @endif
            </div>

            {{-- ADDRESS --}}
            <div class="form-group">
                <label class="form-label">সম্পূর্ণ ঠিকানা</label>
                <textarea name="address" class="form-control">{{ old('address', $member->address) }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">গ্রাম</label>
                    <input type="text" name="village" class="form-control" value="{{ old('village', $member->village) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইউনিয়ন</label>
                    <input type="text" name="union_name" class="form-control" value="{{ old('union_name', $member->union_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">উপজেলা</label>
                    <input type="text" name="upazila" class="form-control" value="{{ old('upazila', $member->upazila) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">জেলা</label>
                    <input type="text" name="district" class="form-control" value="{{ old('district', $member->district) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- PHOTO & NID UPLOAD --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">ছবি ও NID কার্ড</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্যের ছবি</label>
                    @if($member->photo)<img src="{{ asset('storage/'.$member->photo) }}" style="height:80px;border-radius:6px;margin-bottom:8px;display:block">@endif
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label">NID কার্ড (সামনে)</label>
                    @if($member->nid_photo_front)<img src="{{ asset('storage/'.$member->nid_photo_front) }}" style="height:80px;border-radius:6px;margin-bottom:8px;display:block">@endif
                    <input type="file" name="nid_photo_front" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label">NID কার্ড (পেছনে)</label>
                    @if($member->nid_photo_back)<img src="{{ asset('storage/'.$member->nid_photo_back) }}" style="height:80px;border-radius:6px;margin-bottom:8px;display:block">@endif
                    <input type="file" name="nid_photo_back" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    {{-- NOMINEES (new member only) --}}
    @if(!$member->exists)
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <span class="card-title">নমিনি তথ্য</span>
            <button type="button" class="btn btn-outline btn-sm" onclick="addNominee()"><i class="fa fa-plus"></i> নমিনি যোগ করুন</button>
        </div>
        <div class="card-body" id="nomineeContainer">
            <div class="nominee-row" style="border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:12px;">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">নমিনির নাম <span style="color:red">*</span></label>
                        <input type="text" name="nominees[0][name]" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">সম্পর্ক <span style="color:red">*</span></label>
                        <input type="text" name="nominees[0][relation]" class="form-control" placeholder="যেমন: স্বামী, পুত্র, ভাই">
                    </div>
                    <div class="form-group">
                        <label class="form-label">ফোন নম্বর</label>
                        <input type="text" name="nominees[0][phone]" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NID নম্বর</label>
                        <input type="text" name="nominees[0][nid_number]" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">শেয়ার % (মুনাফার)</label>
                        <input type="number" name="nominees[0][share_percent]" class="form-control" value="100" min="0" max="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সদস্য ভর্তি করুন</button>
    <a href="{{ route('ngo.members.index') }}" class="btn btn-outline" style="margin-left:8px">বাতিল</a>
</form>
@endsection
@push('scripts')
<script>
let nomineeCount = 1;
function addNominee() {
    const container = document.getElementById('nomineeContainer');
    const html = `<div class="nominee-row" style="border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:12px;">
        <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
            <button type="button" onclick="this.closest('.nominee-row').remove()" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
        </div>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">নমিনির নাম</label><input type="text" name="nominees[${nomineeCount}][name]" class="form-control"></div>
            <div class="form-group"><label class="form-label">সম্পর্ক</label><input type="text" name="nominees[${nomineeCount}][relation]" class="form-control"></div>
            <div class="form-group"><label class="form-label">ফোন</label><input type="text" name="nominees[${nomineeCount}][phone]" class="form-control"></div>
            <div class="form-group"><label class="form-label">NID নম্বর</label><input type="text" name="nominees[${nomineeCount}][nid_number]" class="form-control"></div>
            <div class="form-group"><label class="form-label">শেয়ার %</label><input type="number" name="nominees[${nomineeCount}][share_percent]" class="form-control" value="0" min="0" max="100"></div>
        </div>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    nomineeCount++;
}
</script>
@endpush
