@props([
    'href' => null,
    'type' => 'button',
    'size' => 'md',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'h-10 px-4 text-xs',
        'lg' => 'h-12 px-6 text-sm',
        default => 'h-11 px-5 text-sm',
    };
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 rounded-full bg-[#8fb339] {$sizeClass} font-bold text-white shadow-sm transition hover:bg-[#789b2f]"]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 rounded-full bg-[#8fb339] {$sizeClass} font-bold text-white shadow-sm transition hover:bg-[#789b2f]"]) }}
    >
        {{ $slot }}
    </button>
@endif