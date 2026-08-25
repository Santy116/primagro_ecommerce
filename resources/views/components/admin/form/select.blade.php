@props([
    'label',
    'name',
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-bold text-[#173c2a]">
        {{ $label }}

        @if ($required)
            <span class="text-[#b9483f]">*</span>
        @endif
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'h-11 w-full rounded-full border border-[#cddcb4] bg-[#f7f9f2] px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20']) }}
    >
        {{ $slot }}
    </select>

    @error($name)
        <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
            {{ $message }}
        </p>
    @enderror
</div>
