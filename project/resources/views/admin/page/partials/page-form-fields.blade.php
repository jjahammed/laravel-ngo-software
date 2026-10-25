@php
    $item = $item ?? null;
    $languages = $languages ?? collect();
@endphp

<div class="pg-section">
    <h4 class="pg-section__title">মূল তথ্য</h4>

    <div class="pg-field">
        <label class="pg-label" for="language_id">ভাষা *</label>
        <select name="language_id" id="language_id" class="pg-select" required>
            <option value="">ভাষা নির্বাচন করুন</option>
            @foreach ($languages as $language)
                <option value="{{ $language->id }}" {{ $item && (int) $item->language_id === (int) $language->id ? 'selected' : '' }}>
                    {{ $language->language }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="pg-field">
        <label class="pg-label" for="title">শিরোনাম *</label>
        <input type="text" name="title" id="title" class="pg-input" placeholder="পেজের শিরোনাম" autocomplete="off" value="{{ old('title', $item->title ?? '') }}" required>
    </div>

    <div class="pg-field">
        <label class="pg-label" for="slug">স্লাগ *</label>
        <input type="text" name="slug" id="slug" class="pg-input" placeholder="page-slug" value="{{ old('slug', $item->slug ?? '') }}" required>
        <p class="pg-hint">শিরোনাম লিখলে স্লাগ স্বয়ংক্রিয়ভাবে তৈরি হবে</p>
    </div>

    <div class="pg-field">
        <label class="pg-label" for="placement">প্লেসমেন্ট *</label>
        <select name="placement" id="placement" class="pg-select" required>
            <option value="">প্লেসমেন্ট নির্বাচন করুন</option>
            <option value="footer" {{ $item && $item->placement === 'footer' ? 'selected' : '' }}>ফুটার</option>
        </select>
    </div>
</div>

<div class="pg-section">
    <h4 class="pg-section__title">কনটেন্ট</h4>

    <div class="pg-field">
        <label class="pg-label" for="description">বিবরণ *</label>
        <textarea name="description" id="description" cols="30" rows="10" class="nic-edit pg-input">{{ old('description', $item->description ?? '') }}</textarea>
    </div>
</div>

<div class="pg-section">
    <h4 class="pg-section__title">সেটিং</h4>

    <div class="pg-option">
        <span class="pg-option__label">স্ট্যাটাস *</span>
        <div class="pg-option__choices">
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" name="status" id="page_status_enable" value="1" {{ $item && $item->status == 1 ? 'checked' : '' }}>
                <label class="custom-control-label" for="page_status_enable">চালু</label>
            </div>
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" name="status" id="page_status_disable" value="0" {{ !$item || $item->status == 0 ? 'checked' : '' }}>
                <label class="custom-control-label" for="page_status_disable">বন্ধ</label>
            </div>
        </div>
    </div>

    <div class="pg-option">
        <span class="pg-option__label">ডান কলামে দেখান *</span>
        <div class="pg-option__choices">
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" name="wbsite_right_column" id="page_right_yes" value="1" {{ $item && $item->wbsite_right_column == 1 ? 'checked' : '' }}>
                <label class="custom-control-label" for="page_right_yes">হ্যাঁ</label>
            </div>
            <div class="custom-control custom-radio">
                <input class="custom-control-input" type="radio" name="wbsite_right_column" id="page_right_no" value="0" {{ !$item || $item->wbsite_right_column == 0 ? 'checked' : '' }}>
                <label class="custom-control-label" for="page_right_no">না</label>
            </div>
        </div>
    </div>
</div>
