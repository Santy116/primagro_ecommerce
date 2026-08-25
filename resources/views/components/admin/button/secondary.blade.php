@props([
    'href' => null,
    'type' => 'button',
])

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => 'inline-flex h-11 items-center justify-center gap-2 rounded-full border border-[#cddcb4] bg-white px-5 text-sm font-bold text-[#5d6f50] shadow-sm transition hover:bg-[#eaf1dc] hover:text-[#173c2a]']) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => 'inline-flex h-11 items-center justify-center gap-2 rounded-full border border-[#cddcb4] bg-white px-5 text-sm font-bold text-[#5d6f50] shadow-sm transition hover:bg-[#eaf1dc] hover:text-[#173c2a]']) }}
    >
        {{ $slot }}
    </button>
@endif