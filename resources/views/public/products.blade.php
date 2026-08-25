@extends('layouts.public.app')

@section('title', 'Produk - PT Primer Agro Lestari')

@section('content')
    <section class="bg-white pt-10 pb-14 sm:pt-12 sm:pb-16 lg:pt-14 lg:pb-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <x-public.section-badge>
                    {{ ui_text('products.badge', 'Produk') }}
                </x-public.section-badge>

                <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-[#173c2a] sm:text-5xl">
                    {{ ui_text('products.title', 'Katalog Produk') }}
                </h1>

                <p class="mt-5 text-base leading-8 text-[#5d6f50] sm:text-lg">
                    {{ ui_text('products.subtitle', 'Temukan produk berbasis sereh wangi dan agribisnis dari PT Primer Agro Lestari.') }}
                </p>
            </div>

            <form method="GET" action="{{ route('products') }}" class="mx-auto mt-10 max-w-6xl">
            <div class="rounded-[2rem] border border-[#cddcb4] bg-[#eaf1dc] p-3 shadow-sm sm:p-4 lg:p-5">
                <div class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_280px_auto] lg:items-center">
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
                            placeholder="{{ ui_text('products.search_placeholder', 'Cari produk...') }}"
                            class="h-11 w-full rounded-full border border-[#cddcb4] bg-white/95 pl-12 pr-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20 sm:h-12"
                        >
                    </div>

                    <select
                        name="category"
                        class="h-11 w-full rounded-full border border-[#cddcb4] bg-white/95 px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20 sm:h-12"
                    >
                        <option value="">
                            {{ ui_text('products.all_category', 'Semua Kategori') }}
                        </option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                {{ translate_field($category, 'name', null, $category->name) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="{{ request('search') || request('category') ? 'grid grid-cols-2 gap-3' : 'grid grid-cols-1' }} lg:flex lg:items-center lg:justify-end">
                        <button
                            type="submit"
                            class="inline-flex h-11 items-center justify-center rounded-full bg-[#8fb339] px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-[#789b2f] sm:h-12 lg:min-w-[110px]"
                        >
                            {{ ui_text('button.search', 'Cari') }}
                        </button>

                        @if (request('search') || request('category'))
                            <a
                                href="{{ route('products') }}"
                                class="inline-flex h-11 items-center justify-center rounded-full border border-[#d96b5f] bg-[#fff4f2] px-5 text-sm font-semibold text-[#b9483f] shadow-sm transition hover:bg-[#d96b5f] hover:text-white sm:h-12 lg:min-w-[125px]"
                            >
                                {{ ui_text('products.reset_filter', 'Reset') }}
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
                        {{ ui_text('products.collection_title', 'Produk Tersedia') }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('products.collection_subtitle', 'Menampilkan produk aktif yang tersedia pada katalog.') }}
                    </p>
                </div>

                <p class="text-sm font-medium text-[#7b8c61]">
                    {{ ui_text('products.total_product', 'Total Produk') }}: {{ $products->total() }}
                </p>
            </div>

            @if ($products->count() > 0)
                <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-public.cards.product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @else
                <div class="rounded-[2rem] border border-dashed border-[#dfe9c7] bg-white p-10 text-center">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-[#173c2a]">
                        {{ ui_text('products.empty_title', 'Produk tidak ditemukan') }}
                    </h3>

                    <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-[#5d6f50]">
                        {{ ui_text('products.empty_text', 'Coba gunakan kata kunci atau kategori lain untuk menemukan produk yang sesuai.') }}
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection