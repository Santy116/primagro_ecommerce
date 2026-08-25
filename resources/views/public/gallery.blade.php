@extends('layouts.public.app')

@section('title', 'Galeri - PT Primer Agro Lestari')

@section('content')
    <section class="bg-white pt-10 pb-14 sm:pt-12 sm:pb-16 lg:pt-14 lg:pb-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <x-public.section-badge>
                    {{ ui_text('gallery.badge', 'Galeri') }}
                </x-public.section-badge>

                <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-[#173c2a] sm:text-5xl">
                    {{ ui_text('gallery.title', 'Dokumentasi Kegiatan') }}
                </h1>

                <p class="mt-5 text-base leading-8 text-[#5d6f50] sm:text-lg">
                    {{ ui_text('gallery.subtitle', 'Dokumentasi kegiatan agribisnis, pengelolaan bahan baku, proses produksi, dan produk PT Primer Agro Lestari.') }}
                </p>
            </div>
        </div>
    </section>

    <section class="bg-[#f7f9f2] py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-[#173c2a] sm:text-3xl">
                        {{ ui_text('gallery.collection_title', 'Galeri Perusahaan') }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('gallery.collection_subtitle', 'Menampilkan dokumentasi yang tersedia pada halaman publik.') }}
                    </p>
                </div>

                <p class="text-sm font-medium text-[#7b8c61]">
                    {{ ui_text('gallery.total_gallery', 'Total Galeri') }}: {{ $galleries->total() }}
                </p>
            </div>

            @if ($galleries->count() > 0)
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($galleries as $gallery)
                        <x-public.cards.gallery-card :gallery="$gallery" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $galleries->links() }}
                </div>
            @else
                <div class="rounded-[2rem] border border-dashed border-[#dfe9c7] bg-white p-10 text-center">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
                            <circle cx="16.5" cy="8.5" r="1" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-[#173c2a]">
                        {{ ui_text('gallery.empty_title', 'Galeri belum tersedia') }}
                    </h3>

                    <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-[#5d6f50]">
                        {{ ui_text('gallery.empty_text', 'Dokumentasi kegiatan perusahaan akan tampil setelah data galeri ditambahkan.') }}
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection