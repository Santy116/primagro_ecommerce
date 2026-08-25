@props([
    'article',
])

@php
    $imagePath = $article->image;
    $imageUrl = $imagePath && file_exists(public_path($imagePath))
        ? asset($imagePath)
        : null;

    $title = translate_field($article, 'title', null, 'Artikel');
    $content = translate_field($article, 'content', null, 'Konten artikel belum tersedia.');
    $publishedDate = $article->published_at
        ? $article->published_at->format('d M Y')
        : $article->created_at?->format('d M Y');
@endphp

<article {{ $attributes->merge([
    'class' => 'group flex h-full min-h-[520px] flex-col overflow-hidden rounded-[2rem] border border-[#dfe9c7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl'
]) }}>
    <div class="relative m-4 mb-0 h-56 overflow-hidden rounded-[1.6rem] bg-[#eaf1dc]">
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.75A2.75 2.75 0 0 1 7.75 3h8.5A2.75 2.75 0 0 1 19 5.75v12.5A2.75 2.75 0 0 1 16.25 21h-8.5A2.75 2.75 0 0 1 5 18.25V5.75Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                    </svg>
                </div>

                <p class="text-sm font-semibold text-[#254832]">
                    {{ ui_text('fallback.article_title', 'Gambar Artikel') }}
                </p>

                <p class="mt-2 max-w-[12rem] text-xs leading-5 text-[#7b8c61]">
                    {{ ui_text('fallback.article_text', 'Gambar artikel belum tersedia.') }}
                </p>
            </div>
        @endif

        <div class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-[#5d6f50] shadow-sm">
            {{ $publishedDate }}
        </div>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="line-clamp-2 min-h-[3.25rem] text-xl font-bold leading-snug text-[#173c2a]">
            {{ $title }}
        </h3>

        <p class="mt-3 line-clamp-4 min-h-[6rem] text-sm leading-6 text-[#5d6f50]">
            {{ strip_tags($content) }}
        </p>

        <div class="mt-auto pt-6">
            <a
                href="{{ route('articles.detail', $article->slug) }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-[#8fb339] transition hover:text-[#789b2f]"
            >
                {{ ui_text('button.read_more', 'Selengkapnya') }}

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
</article>