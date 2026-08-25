@props([
    'label',
    'name',
    'accept' => 'image/png,image/jpeg,image/jpg,image/webp',
    'note' => 'JPG, PNG, atau WEBP. Maksimal 2 MB.',
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-bold text-[#173c2a]">
        {{ $label }}

        @if ($required)
            <span class="text-[#b9483f]">*</span>
        @endif
    </label>

    <div class="rounded-[1.5rem] border border-dashed border-[#cddcb4] bg-[#f7f9f2] p-5 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
            </svg>
        </div>

        <input
            type="file"
            id="{{ $name }}"
            name="{{ $name }}"
            accept="{{ $accept }}"
            {{ $attributes->merge(['class' => 'block w-full cursor-pointer rounded-full border border-[#cddcb4] bg-white text-sm text-[#5d6f50] file:mr-4 file:border-0 file:bg-[#8fb339] file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-white']) }}
        >

        @if ($note)
            <p class="mt-3 text-xs font-medium text-[#7b8c61]">
                {{ $note }}
            </p>
        @endif
    </div>

    @error($name)
        <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
            {{ $message }}
        </p>
    @enderror
</div>