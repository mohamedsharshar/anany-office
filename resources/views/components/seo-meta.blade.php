@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'image' => null,
    'type' => 'website',
    'url' => null,
    'canonical' => null,
    'noindex' => false,
])

@php
    $siteName = \App\Support\SiteBranding::siteName();
    $defaultDescription = app()->getLocale() == 'ar' 
        ? $siteName . ' - خدمات التدقيق والمراجعة والضرائب والاستشارات المالية وفقاً للمعايير المهنية.'
        : $siteName . ' - Professional audit, tax, financial advisory, and consulting services built on strong professional standards.';
    
    $pageTitle = \App\Support\SiteBranding::pageTitle($title);
    $pageDescription = $description ?? $defaultDescription;
    $pageUrl = $url ?? request()->url();
    $pageCanonical = $canonical ?? $pageUrl;
    $pageImage = $image ?? \App\Support\SiteBranding::logoUrl();
    $pageKeywords = $keywords ?? (app()->getLocale() == 'ar' 
        ? 'مراجعة, تدقيق, ضرائب, استشارات مالية, محاسبة, شركات, مصر, القاهرة'
        : 'audit, assurance, tax, financial advisory, accounting, corporate, Egypt, Cairo');
@endphp

<link rel="icon" href="{{ \App\Support\SiteBranding::faviconUrl() }}" type="image/png">
<link rel="apple-touch-icon" href="{{ \App\Support\SiteBranding::logoUrl() }}">

{{-- Basic Meta Tags --}}
<meta name="description" content="{{ $pageDescription }}">
<meta name="keywords" content="{{ $pageKeywords }}">
<meta name="author" content="{{ $siteName }}">
<meta name="robots" content="{{ $noindex ? 'noindex, nofollow' : 'index, follow' }}">

{{-- Google Search Console Verification --}}
@if(config('services.google.site_verification'))
<meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
@endif

{{-- Canonical URL --}}
<link rel="canonical" href="{{ $pageCanonical }}">

{{-- Open Graph Meta Tags --}}
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $pageUrl }}">
<meta property="og:image" content="{{ $pageImage }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ app()->getLocale() == 'ar' ? 'ar_EG' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ app()->getLocale() == 'ar' ? 'en_US' : 'ar_EG' }}">

{{-- Twitter Card Meta Tags --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $pageImage }}">

{{-- Additional SEO Tags --}}
<meta name="geo.region" content="EG-C">
<meta name="geo.placename" content="Cairo">
<meta name="geo.position" content="30.0444;31.2357">
<meta name="ICBM" content="30.0444, 31.2357">

{{-- Language Alternates --}}
<link rel="alternate" hreflang="ar" href="{{ url('/ar' . request()->getPathInfo()) }}">
<link rel="alternate" hreflang="en" href="{{ url('/en' . request()->getPathInfo()) }}">
<link rel="alternate" hreflang="x-default" href="{{ url(request()->getPathInfo()) }}">
