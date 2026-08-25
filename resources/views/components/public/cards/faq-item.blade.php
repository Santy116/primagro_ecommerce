@props([
    'question',
    'answer',
    'open' => false,
])

<details {{ $attributes->merge([
    'class' => 'group rounded-[1.5rem] border border-[#e4ead7] bg-white p-5 shadow-sm transition hover:shadow-md'
]) }} {{ $open ? 'open' : '' }}>
    <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
        <h3 class="text-base font-bold leading-6 text-[#173c2a]">
            {{ $question }}
        </h3>

        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339] transition group-open:rotate-180">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
            </svg>
        </span>
    </summary>

    <p class="mt-4 text-sm leading-7 text-[#5d6f50]">
        {{ $answer }}
    </p>
</details>