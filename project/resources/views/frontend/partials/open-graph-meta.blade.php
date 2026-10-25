@php
    $fbAppId = optional(\App\Models\SocialSettings::find(1))->fclient_id ?: '1716117305495236';
    $ogPageUrl = $ogUrl ?? url()->current();
    $ogPageType = $ogType ?? 'website';
@endphp
<meta property="og:url" content="{{ $ogPageUrl }}" />
<meta property="og:type" content="{{ $ogPageType }}" />
<meta property="fb:app_id" content="{{ $fbAppId }}" />
