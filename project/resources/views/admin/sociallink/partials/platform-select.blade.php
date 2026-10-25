@php
    use App\Models\SocialLink;
    $selected = $selected ?? '';
    $platforms = SocialLink::platformLabels();
    $platformIcons = SocialLink::platformIcons();
@endphp

<select name="name" id="socialPlatform" class="input-field adm-select" required>
    <option value="" disabled {{ $selected === '' ? 'selected' : '' }}>— সোশ্যাল মিডিয়া বেছে নিন —</option>
    @foreach ($platforms as $value => $label)
        <option value="{{ $value }}" data-icon="{{ $platformIcons[$value] }}" {{ $selected === $value ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>
