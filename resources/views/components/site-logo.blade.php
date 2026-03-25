@props([
    'alt' => null,
])

<img
    src="{{ \App\Support\SiteBranding::logoUrl() }}"
    alt="{{ $alt ?? \App\Support\SiteBranding::siteName() }}"
    {{ $attributes->class(['block', 'rounded-full', 'object-contain']) }}
>
