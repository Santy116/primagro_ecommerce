@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'light',
])

@php
    $classes = match ($variant) {
        'dark' => 'inline-flex items-center justify-center gap-2 rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/40 focus:ring-offset-2 focus:ring-offset-[#173c2a]',
        default => 'inline-flex items-center justify-center gap-2 rounded-full border border-[#8fb339] px-6 py-3 text-sm font-semibold text-[#254832] transition hover:bg-[#eaf1dc] focus:outline-none focus:ring-2 focus:ring-[#8fb339] focus:ring-offset-2',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif