@php
    $__faviconUrl = asset('favicon.ico');
    try {
        $__portalFav = $portal ?? \App\Models\PortalSetting::current();
        $__logoUrl = $__portalFav?->getLogoUrl();
        if (!empty($__logoUrl)) {
            $__faviconUrl = $__logoUrl;
        }
    } catch (\Throwable) {
        // Fallback ke favicon default
    }
@endphp
<link rel="icon" href="{{ $__faviconUrl }}">
<link rel="apple-touch-icon" href="{{ $__faviconUrl }}">
