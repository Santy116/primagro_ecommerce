@props([
    'companyProfile',
])

@php
    $defaultHeroPath = 'images/hero/hero-farming.jpg';
    $databaseHeroPath = $companyProfile?->hero_image;

    $heroImagePath = $databaseHeroPath && file_exists(public_path($databaseHeroPath))
        ? $databaseHeroPath
        : $defaultHeroPath;

    $heroImageUrl = file_exists(public_path($heroImagePath))
        ? asset($heroImagePath)
        : null;
@endphp

<section class="relative overflow-hidden bg-white">
    <div class="absolute -left-32 top-24 h-80 w-80 rounded-full bg-[#8fb339]/10 blur-3xl"></div>
    <div class="absolute -right-32 bottom-10 h-96 w-96 rounded-full bg-[#dfe9c7]/60 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-5 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
        <div>
            <x-public.section-badge>
                PT Primer Agro Lestari
            </x-public.section-badge>

            <h1 class="mt-6 max-w-2xl text-4xl font-bold leading-tight tracking-tight text-[#173c2a] sm:text-5xl lg:text-6xl">
                {{ translate_field($companyProfile, 'hero_title', null, 'Farming With Care') }}
            </h1>

            <p class="mt-6 max-w-xl text-base leading-8 text-[#5d6f50] sm:text-lg">
                {{ translate_field($companyProfile, 'hero_subtitle', null, 'Menghasilkan produk pertanian berkualitas melalui pengelolaan agribisnis sereh wangi.') }}
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <x-public.buttons.primary :href="route('products')">
                    {{ ui_text('button.shop_now', 'Belanja Sekarang') }}

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </x-public.buttons.primary>

                <x-public.buttons.outline :href="route('about')">
                    {{ ui_text('button.about_us', 'Tentang Kami') }}
                </x-public.buttons.outline>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-3xl border border-[#e4ead7] bg-[#f7f9f2] p-5">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c2.6 2.2 4 4.6 4 7.1A4 4 0 0 1 8 10.6c0-2.5 1.4-4.9 4-7.1Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.5V21" />
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-[#173c2a]">
                        {{ ui_text('home.feature_quality_title', 'Produk Berkualitas') }}
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#5d6f50]">
                        {{ ui_text('home.feature_quality_text', 'Berbasis pengelolaan bahan pertanian pilihan.') }}
                    </p>
                </div>

                <div class="rounded-3xl border border-[#e4ead7] bg-[#f7f9f2] p-5">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3s5 5.2 5 10a5 5 0 0 1-10 0c0-4.8 5-10 5-10Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17a4 4 0 0 0 4-4" />
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-[#173c2a]">
                        {{ ui_text('home.feature_citronella_title', 'Citronella Oil') }}
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#5d6f50]">
                        {{ ui_text('home.feature_citronella_text', 'Produk utama berbasis sereh wangi.') }}
                    </p>
                </div>

                <div class="rounded-3xl border border-[#e4ead7] bg-[#f7f9f2] p-5">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-[#173c2a]">
                        {{ ui_text('home.feature_inquiry_title', 'Business Inquiry') }}
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#5d6f50]">
                        {{ ui_text('home.feature_inquiry_text', 'Informasi pemesanan dan kerja sama bisnis.') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="relative overflow-hidden rounded-[2.5rem] bg-[#eaf1dc] p-4 shadow-xl ring-1 ring-[#dfe9c7] sm:p-5">
                <div class="relative flex min-h-[360px] items-center justify-center overflow-hidden rounded-[2rem] bg-[#dfe9c7] sm:min-h-[460px]">
                    @if ($heroImageUrl)
                        <img
                            src="{{ $heroImageUrl }}"
                            alt="PT Primer Agro Lestari"
                            class="h-full min-h-[360px] w-full object-cover sm:min-h-[460px]"
                        >
                    @else
                        <div class="px-8 text-center">
                            <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-white text-[#8fb339] shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
                                    <circle cx="16.5" cy="8.5" r="1" />
                                </svg>
                            </div>

                            <p class="font-semibold text-[#254832]">
                                Hero Image
                            </p>

                            <p class="mt-2 text-sm leading-6 text-[#5d6f50]">
                                Simpan gambar di public/images/hero/hero-farming.jpg
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="absolute -bottom-6 left-6 hidden max-w-xs rounded-3xl border border-[#e4ead7] bg-white p-5 shadow-xl sm:block">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c2.6 2.2 4 4.6 4 7.1A4 4 0 0 1 8 10.6c0-2.5 1.4-4.9 4-7.1Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.5V21" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-[#173c2a]">
                            {{ ui_text('home.hero_card_title', 'Farming With Care') }}
                        </p>

                        <p class="mt-1 text-xs leading-5 text-[#5d6f50]">
                            {{ ui_text('home.hero_card_text', 'Menghasilkan produk pertanian berkualitas.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>