@props([
    'variant' => 'light',
])

@php
    $classes = match ($variant) {
        'dark' => 'border-white/20 bg-white/10 text-[#dfe9c7]',
        default => 'border-[#8fb339] bg-white text-[#5d6f50]',
    };
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full border px-4 py-1 text-sm font-semibold ' . $classes
]) }}>
    {{ $slot }}
</span>