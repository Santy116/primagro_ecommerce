@props([
    'type' => 'success',
])

@php
    $styles = match ($type) {
        'error' => 'border-[#f0c5bf] bg-[#fff4f2] text-[#b9483f]',
        'warning' => 'border-[#f1d28a] bg-[#fff8e6] text-[#9a6b13]',
        default => 'border-[#b8d57b] bg-[#eaf1dc] text-[#173c2a]',
    };
@endphp

<div {{ $attributes->merge(['class' => "mb-5 rounded-2xl border px-5 py-4 text-sm font-bold {$styles}"]) }}>
    {{ $slot }}
</div>