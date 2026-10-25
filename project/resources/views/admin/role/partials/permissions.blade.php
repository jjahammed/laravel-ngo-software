@php
    $permissionItems = [
        ['pages', 'পেইজ'],
        ['newsLetter', 'নিউজলেটার'],
        ['contact_messages', 'যোগাযোগ বার্তা'],
        ['languages', 'ভাষা'],
        ['general_settings', 'সাধারণ সেটিংস'],
        ['social_settings', 'সোশ্যাল সেটিংস'],
        ['seo_tools', 'SEO টুলস'],
        ['emails_settings', 'ইমেইল সেটিংস'],
        ['role_management', 'রোল ম্যানেজমেন্ট'],
        ['font_option', 'ফন্ট অপশন'],
        ['user_management', 'ইউজার ম্যানেজমেন্ট'],
        ['cache_management', 'ক্যাশ ম্যানেজমেন্ট'],
        ['administration_management', 'এডমিন ম্যানেজমেন্ট'],
    ];
    $selected = is_array($values ?? null) ? $values : [];
@endphp

<div class="role-perms">
    @foreach ($permissionItems as [$value, $label])
        <div class="role-perms__item">
            <span>{{ $label }}</span>
            <label class="switch">
                <input type="checkbox" name="section[]" value="{{ $value }}" {{ in_array($value, $selected, true) ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>
        </div>
    @endforeach
</div>
