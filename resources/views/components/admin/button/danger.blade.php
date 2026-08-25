@props([
    'href' => null,
    'type' => 'button',
])

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => 'inline-flex h-11 items-center justify-center gap-2 rounded-full bg-[#fff4f2] px-5 text-sm font-bold text-[#b9483f] shadow-sm transition hover:bg-[#d96b5f] hover:text-white']) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => 'inline-flex h-11 items-center justify-center gap-2 rounded-full bg-[#fff4f2] px-5 text-sm font-bold text-[#b9483f] shadow-sm transition hover:bg-[#d96b5f] hover:text-white']) }}
    >
        {{ $slot }}
    </button>
@endif