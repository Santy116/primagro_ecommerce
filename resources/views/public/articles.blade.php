@extends('layouts.public.app')

@section('title', 'Artikel - PT Primer Agro Lestari')

@section('content')
    <section class="bg-white pt-10 pb-14 sm:pt-12 sm:pb-16 lg:pt-14 lg:pb-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <x-public.section-badge>
                    {{ ui_text('articles.badge', 'Artikel') }}
                </x-public.section-badge>

                <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-[#173c2a] sm:text-5xl">
                    {{ ui_text('articles.title', 'Artikel dan Informasi') }}
                </h1>

                <p class="mt-5 text-base leading-8 text-[#5d6f50] sm:text-lg">
                    {{ ui_text('articles.subtitle', 'Temukan informasi seputar PT Primer Agro Lestari, produk sereh wangi, agribisnis, dan pemasaran digital.') }}
                </p>
            </div>

            <form method="GET" action="{{ route('articles') }}" class="mx-auto mt-10 max-w-4xl">
                <div class="rounded-[2rem] border border-[#cddcb4] bg-[#eaf1dc] p-3 shadow-sm sm:p-4 lg:p-5">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_auto] sm:items-center">
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#8fb339]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3M10.8 18a7.2 7.2 0 1 1 0-14.4 7.2 7.2 0 0 1 0 14.4Z" />
                                </svg>
                            </div>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="{{ ui_text('articles.search_placeholder', 'Cari artikel...') }}"
                                class="h-11 w-full rounded-full border border-[#cddcb4] bg-white/95 pl-12 pr-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20 sm:h-12"
                            >
                        </div>

                        <div class="{{ request('search') ? 'grid grid-cols-2 gap-3' : 'grid grid-cols-1' }} sm:flex sm:items-center sm:justify-end">
                            <button
                                type="submit"
                                class="inline-flex h-11 items-center justify-center rounded-full bg-[#8fb339] px-7 text-sm font-semibold text-white shadow-sm transition hover:bg-[#789b2f] sm:h-12 sm:min-w-[110px]"
                            >
                                {{ ui_text('button.search', 'Cari') }}
                            </button>

                            @if (request('search'))
                                <a
                                    href="{{ route('articles') }}"
                                    class="inline-flex h-11 items-center justify-center rounded-full border border-[#d96b5f] bg-[#fff4f2] px-5 text-sm font-semibold text-[#b9483f] shadow-sm transition hover:bg-[#d96b5f] hover:text-white sm:h-12 sm:min-w-[110px]"
                                >
                                    {{ ui_text('articles.reset_filter', 'Reset') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="bg-[#f7f9f2] py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-[#173c2a] sm:text-3xl">
                        {{ ui_text('articles.collection_title', 'Artikel Terbaru') }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('articles.collection_subtitle', 'Menampilkan artikel yang telah dipublikasikan pada website.') }}
                    </p>
                </div>

                <p class="text-sm font-medium text-[#7b8c61]">
                    {{ ui_text('articles.total_article', 'Total Artikel') }}: {{ $articles->total() }}
                </p>
            </div>

            @if ($articles->count() > 0)
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($articles as $article)
                        <x-public.cards.article-card :article="$article" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="rounded-[2rem] border border-dashed border-[#dfe9c7] bg-white p-10 text-center">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.75A2.75 2.75 0 0 1 7.75 3h8.5A2.75 2.75 0 0 1 19 5.75v12.5A2.75 2.75 0 0 1 16.25 21h-8.5A2.75 2.75 0 0 1 5 18.25V5.75Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-[#173c2a]">
                        {{ ui_text('articles.empty_title', 'Artikel tidak ditemukan') }}
                    </h3>

                    <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-[#5d6f50]">
                        {{ ui_text('articles.empty_text', 'Coba gunakan kata kunci lain untuk menemukan artikel yang sesuai.') }}
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection