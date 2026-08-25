@props([
    'href' => null,
    'type' => 'button',
])

@php
    $classes = 'inline-flex items-center justify-center gap-2 rounded-full bg-[#8fb339] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#789b2f] focus:outline-none focus:ring-2 focus:ring-[#8fb339] focus:ring-offset-2';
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