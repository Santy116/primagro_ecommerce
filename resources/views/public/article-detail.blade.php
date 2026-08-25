@extends('layouts.public.app')

@section('title', translate_field($article, 'title', null, 'Detail Artikel') . ' - PT Primer Agro Lestari')

@section('content')
    @php
        $imagePath = $article->image;
        $imageUrl = $imagePath && file_exists(public_path($imagePath))
            ? asset($imagePath)
            : null;

        $title = translate_field($article, 'title', null, 'Judul Artikel');
        $content = translate_field($article, 'content', null, 'Konten artikel belum tersedia.');

        $publishedDate = $article->published_at
            ? $article->published_at->format('d M Y')
            : $article->created_at?->format('d M Y');

        $authorName = $article->user?->name ?? 'Admin PT Primer Agro Lestari';
    @endphp

    <section class="bg-white pt-8 pb-14 sm:pt-10 sm:pb-16 lg:pt-12 lg:pb-20">
        <div class="mx-auto max-w-5xl px-5 sm:px-6 lg:px-8">
            <div class="mb-8">
                <a
                    href="{{ route('articles') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-[#8fb339] transition hover:text-[#6f8f2a]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>

                    {{ ui_text('articles.back_to_articles', 'Kembali ke Artikel') }}
                </a>
            </div>

            <div class="text-center">
                <x-public.section-badge>
                    {{ ui_text('articles.badge', 'Artikel') }}
                </x-public.section-badge>

                <h1 class="mx-auto mt-6 max-w-4xl text-3xl font-bold leading-tight tracking-tight text-[#173c2a] sm:text-4xl lg:text-5xl">
                    {{ $title }}
                </h1>

                <div class="mt-5 flex flex-wrap items-center justify-center gap-3 text-sm text-[#7b8c61]">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#f7f9f2] px-4 py-2 ring-1 ring-[#dfe9c7]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8fb339]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4.5 9.5h15M6.75 5h10.5A2.75 2.75 0 0 1 20 7.75v10.5A2.75 2.75 0 0 1 17.25 21H6.75A2.75 2.75 0 0 1 4 18.25V7.75A2.75 2.75 0 0 1 6.75 5Z" />
                        </svg>

                        {{ $publishedDate }}
                    </span>

                    <span class="inline-flex items-center gap-2 rounded-full bg-[#f7f9f2] px-4 py-2 ring-1 ring-[#dfe9c7]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#8fb339]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                        </svg>

                        {{ $authorName }}
                    </span>
                </div>
            </div>

            <div class="mt-10 overflow-hidden rounded-[2rem] border border-[#dfe9c7] bg-[#f7f9f2] p-4 shadow-sm sm:p-5">
                <div class="flex min-h-[280px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#eaf1dc] sm:min-h-[420px]">
                    @if ($imageUrl)
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $title }}"
                            class="h-full max-h-[460px] w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center px-6 py-16 text-center">
                            <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white text-[#8fb339] shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.75A2.75 2.75 0 0 1 7.75 3h8.5A2.75 2.75 0 0 1 19 5.75v12.5A2.75 2.75 0 0 1 16.25 21h-8.5A2.75 2.75 0 0 1 5 18.25V5.75Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                                </svg>
                            </div>

                            <p class="text-sm font-bold text-[#254832]">
                                {{ ui_text('fallback.article_title', 'Gambar Artikel') }}
                            </p>

                            <p class="mt-2 max-w-xs text-xs leading-5 text-[#7b8c61]">
                                {{ ui_text('fallback.article_text', 'Gambar artikel belum tersedia.') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <article class="mx-auto mt-10 max-w-4xl rounded-[2rem] border border-[#e4ead7] bg-white p-6 shadow-sm sm:p-8 lg:p-10">
                <div class="prose max-w-none">
                    <div class="text-base leading-8 text-[#5d6f50] sm:text-lg sm:leading-9">
                        {!! nl2br(e($content)) !!}
                    </div>
                </div>
            </article>
        </div>
    </section>

    @if ($relatedArticles->isNotEmpty())
        <section class="bg-[#f7f9f2] py-14 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
                <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-[#173c2a] sm:text-3xl">
                            {{ ui_text('articles.related_title', 'Artikel Lainnya') }}
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-[#5d6f50]">
                            {{ ui_text('articles.related_subtitle', 'Baca informasi lain seputar PT Primer Agro Lestari dan produk agribisnis.') }}
                        </p>
                    </div>

                    <a
                        href="{{ route('articles') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-[#8fb339] transition hover:text-[#6f8f2a]"
                    >
                        {{ ui_text('button.view_all_articles', 'Lihat Semua Artikel') }}

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($relatedArticles as $relatedArticle)
                        <x-public.cards.article-card :article="$relatedArticle" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection