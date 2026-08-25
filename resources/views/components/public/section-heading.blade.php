@props([
    'badge' => null,
    'title',
    'subtitle' => null,
    'align' => 'center',
    'variant' => 'light',
])

@php
    $wrapperAlign = match ($align) {
        'left' => 'text-left items-start',
        default => 'text-center items-center',
    };

    $titleColor = match ($variant) {
        'dark' => 'text-white',
        default => 'text-[#173c2a]',
    };

    $subtitleColor = match ($variant) {
        'dark' => 'text-[#dfe9c7]',
        default => 'text-[#5d6f50]',
    };
@endphp

<div {{ $attributes->merge([
    'class' => 'flex flex-col ' . $wrapperAlign
]) }}>
    @if ($badge)
        <x-public.section-badge :variant="$variant" class="mb-4">
            {{ $badge }}
        </x-public.section-badge>
    @endif

    <h2 class="max-w-3xl text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl {{ $titleColor }}">
        {{ $title }}
    </h2>

    @if ($subtitle)
        <p class="mt-4 max-w-2xl text-base leading-7 sm:text-lg {{ $subtitleColor }}">
            {{ $subtitle }}
        </p>
    @endif
</div>