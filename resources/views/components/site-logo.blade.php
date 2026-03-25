@props([
    'alt' => null,
])

<img
    src="{{ \App\Support\SiteBranding::logoUrl() }}"
    alt="{{ $alt ?? \App\Support\SiteBranding::siteName() }}"
    {{ $attributes->class(['object-contain']) }}
>
