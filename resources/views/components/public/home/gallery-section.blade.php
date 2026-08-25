@props([
    'galleries',
])

<section class="relative overflow-hidden bg-white py-16 sm:py-20 lg:py-24">
    <div class="absolute -left-28 bottom-16 h-72 w-72 rounded-full bg-[#8fb339]/10 blur-3xl"></div>
    <div class="absolute -right-28 top-16 h-80 w-80 rounded-full bg-[#dfe9c7]/50 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col gap-6 lg:mb-14 lg:flex-row lg:items-end lg:justify-between">
            <x-public.section-heading
                align="left"
                :badge="ui_text('home.gallery_label', 'Galeri')"
                :title="ui_text('home.gallery_title', 'Dokumentasi Kegiatan Perusahaan')"
                :subtitle="ui_text('home.gallery_subtitle', 'Dokumentasi kegiatan agribisnis, pengelolaan sereh wangi, proses produksi, dan produk PT Primer Agro Lestari.')"
            />

            <div class="hidden lg:block">
                <x-public.buttons.outline :href="route('gallery')">
                    {{ ui_text('button.view_all_gallery', 'Lihat Semua Galeri') }}

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </x-public.buttons.outline>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($galleries as $gallery)
                <x-public.cards.gallery-card :gallery="$gallery" />
            @empty
                <div class="col-span-full rounded-[2rem] border border-dashed border-[#dfe9c7] bg-[#f7f9f2] p-10 text-center">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
                            <circle cx="16.5" cy="8.5" r="1" />
                        </svg>
                    </div>

                    <p class="text-base font-semibold text-[#173c2a]">
                        {{ ui_text('home.no_gallery', 'Galeri belum tersedia.') }}
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-10 text-center lg:hidden">
            <x-public.buttons.outline :href="route('gallery')">
                {{ ui_text('button.view_all_gallery', 'Lihat Semua Galeri') }}

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </x-public.buttons.outline>
        </div>
    </div>
</section>