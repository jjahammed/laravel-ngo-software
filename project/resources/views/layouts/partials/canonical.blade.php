@php
    $currentPath = trim(request()->path(), '/');
    $canonicalPath = ($currentPath === 'm' || str_starts_with($currentPath, 'm/'))
        ? preg_replace('#^m/?#', '', $currentPath)
        : $currentPath;
    $canonicalUrl = url($canonicalPath === '' ? '/' : '/'.$canonicalPath);
@endphp
<link rel="canonical" href="{{ $canonicalUrl }}">
