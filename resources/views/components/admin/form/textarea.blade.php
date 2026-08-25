@props([
    'label',
    'name',
    'value' => null,
    'placeholder' => null,
    'rows' => 4,
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-bold text-[#173c2a]">
        {{ $label }}

        @if ($required)
            <span class="text-[#b9483f]">*</span>
        @endif
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full resize-none rounded-[1.5rem] border border-[#cddcb4] bg-[#f7f9f2] px-4 py-3 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20']) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
            {{ $message }}
        </p>
    @enderror
</div>
