@props([
    'variant' => 'full',   // full | icon | text
    'dark'    => false,    // true = dark background (white text), false = light background
])

@php
    $textColor  = $dark ? 'text-white'      : 'text-[#1e3a5f]';
    $subColor   = $dark ? 'text-blue-300'   : 'text-blue-500';
    $subLabel   = app()->getLocale() == 'ar' ? 'للمحاسبة والتدقيق' : 'Accounting & Audit';
@endphp

<div {{ $attributes->class(['flex items-center gap-2.5 flex-shrink-0']) }}>

    {{-- Icon --}}
    @if($variant !== 'text')
    <div class="flex-shrink-0 w-10 h-10 {{ $dark ? 'bg-white' : 'bg-[#1e3a5f]' }} rounded-lg flex items-center justify-center shadow-sm">
        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7">
            {{-- Document --}}
            <rect x="5" y="4" width="20" height="26" rx="2" fill="{{ $dark ? '#1e3a5f' : 'white' }}"/>
            <rect x="8" y="8"  width="14" height="2.5" rx="1" fill="{{ $dark ? 'white' : '#1e3a5f' }}" opacity="0.9"/>
            <rect x="8" y="13" width="10" height="2"   rx="1" fill="{{ $dark ? 'white' : '#1e3a5f' }}" opacity="0.55"/>
            <rect x="8" y="17" width="12" height="2"   rx="1" fill="{{ $dark ? 'white' : '#1e3a5f' }}" opacity="0.55"/>
            <rect x="8" y="21" width="8"  height="2"   rx="1" fill="{{ $dark ? 'white' : '#1e3a5f' }}" opacity="0.55"/>
            {{-- Badge --}}
            <circle cx="30" cy="29" r="8" fill="#2563eb"/>
            <path d="M26.5 29l2.5 2.5 4.5-4.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    @endif

    {{-- Text --}}
    @if($variant !== 'icon')
    <div class="flex flex-col leading-tight">
        <span class="{{ $textColor }} font-extrabold text-base tracking-wide whitespace-nowrap">
            {{ \App\Support\SiteBranding::shortName() }}
        </span>
        <span class="{{ $subColor }} text-[10px] font-medium tracking-widest uppercase whitespace-nowrap">
            {{ $subLabel }}
        </span>
    </div>
    @endif

</div>
