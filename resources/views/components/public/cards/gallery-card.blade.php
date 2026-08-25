@props([
    'gallery',
])

@php
    $imagePath = $gallery->image;
    $imageUrl = $imagePath && file_exists(public_path($imagePath))
        ? asset($imagePath)
        : null;

    $title = translate_field($gallery, 'title', null, 'Galeri');
    $description = translate_field($gallery, 'description', null, 'Dokumentasi kegiatan PT Primer Agro Lestari.');
@endphp

<article {{ $attributes->merge([
    'class' => 'group h-full overflow-hidden rounded-[2rem] border border-[#dfe9c7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl'
]) }}>
    <div class="relative h-64 overflow-hidden bg-[#eaf1dc]">
        @if ($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $title }}"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            >
        @else
            <div class="flex h-full w-full flex-col items-center justify-center px-6 text-center">
                <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white text-[#8fb339] shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
                        <circle cx="16.5" cy="8.5" r="1" />
                    </svg>
                </div>

                <p class="text-sm font-semibold text-[#254832]">
                    {{ ui_text('fallback.gallery_title', 'Gambar Galeri') }}
                </p>

                <p class="mt-2 max-w-[12rem] text-xs leading-5 text-[#7b8c61]">
                    {{ ui_text('fallback.gallery_text', 'Dokumentasi galeri belum tersedia.') }}
                </p>
            </div>
        @endif

        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#173c2a]/80 to-transparent p-5">
            <p class="inline-flex rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-[#5d6f50]">
                {{ ui_text('navigation.gallery', 'Galeri') }}
            </p>
        </div>
    </div>

    <div class="p-6">
        <h3 class="line-clamp-2 min-h-[3.25rem] text-xl font-bold leading-snug text-[#173c2a]">
            {{ $title }}
        </h3>

        <p class="mt-3 line-clamp-3 min-h-[4.5rem] text-sm leading-6 text-[#5d6f50]">
            {{ $description }}
        </p>
    </div>
</article>