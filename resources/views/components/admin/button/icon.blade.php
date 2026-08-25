@props([
    'href' => null,
    'type' => 'button',
    'title' => null,
    'variant' => 'default',
    'disabled' => false,
    'target' => null,
])

@php
    $baseClass = 'inline-flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50';

    $variantClass = match ($variant) {
        'success' => 'bg-[#eaf1dc] text-[#6f8f2a] hover:bg-[#8fb339] hover:text-white focus:ring-[#8fb339]',
        'danger' => 'bg-[#fff4f2] text-[#b9483f] hover:bg-[#d96b5f] hover:text-white focus:ring-[#d96b5f]',
        'warning' => 'bg-[#fff8e6] text-[#9a6b13] hover:bg-[#d9a441] hover:text-white focus:ring-[#d9a441]',
        default => 'bg-[#f7f9f2] text-[#173c2a] hover:bg-[#eaf1dc] focus:ring-[#8fb339]',
    };

    $classes = $baseClass . ' ' . $variantClass;
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        title="{{ $title }}"
        @if ($target) target="{{ $target }}" rel="noopener noreferrer" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        title="{{ $title }}"
        @disabled($disabled)
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif