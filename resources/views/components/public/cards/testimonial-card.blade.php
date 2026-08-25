@props([
    'name',
    'role',
    'message',
])

<article {{ $attributes->merge([
    'class' => 'flex h-full min-h-[300px] flex-col rounded-[2rem] border border-[#e4ead7] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl'
]) }}>
    <div class="mb-5 flex items-center gap-1 text-[#8fb339]">
        @for ($i = 0; $i < 5; $i++)
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 fill-current" viewBox="0 0 24 24">
                <path d="M12 2.8 14.9 8.7l6.5.9-4.7 4.6 1.1 6.5L12 17.6l-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9L12 2.8Z" />
            </svg>
        @endfor
    </div>

    <p class="line-clamp-5 flex-1 text-sm leading-7 text-[#5d6f50]">
        “{{ $message }}”
    </p>

    <div class="mt-6 flex items-center gap-4 border-t border-[#e4ead7] pt-5">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-sm font-bold text-[#8fb339]">
            {{ strtoupper(substr($name, 0, 1)) }}
        </div>

        <div>
            <h3 class="font-bold text-[#173c2a]">
                {{ $name }}
            </h3>

            <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                {{ $role }}
            </p>
        </div>
    </div>
</article>