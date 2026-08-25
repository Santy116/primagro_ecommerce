@extends('layouts.public.app')

@section('title', 'Tentang Kami - PT Primer Agro Lestari')

@section('content')
    @php
        $profile = $companyProfile ?? \App\Models\CompanyProfile::first();

        $address = $profile?->address ?? 'Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Jawa Barat';
        $email = $profile?->email ?? 'marketingprimagro@gmail.com';
        $phone = $profile?->phone ?? '021-30029706';

        $mapsQuery = urlencode($address);
        $mapsEmbedUrl = "https://www.google.com/maps?q={$mapsQuery}&output=embed";
    @endphp

    <section class="relative overflow-hidden bg-white pt-8 pb-14 sm:pt-10 sm:pb-16 lg:pt-12 lg:pb-20">
        <div class="absolute -left-32 top-20 h-80 w-80 rounded-full bg-[#8fb339]/10 blur-3xl"></div>
        <div class="absolute -right-32 bottom-10 h-96 w-96 rounded-full bg-[#dfe9c7]/60 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-start">
                <div>
                    <x-public.section-badge>
                        {{ ui_text('about.badge', 'Tentang Kami') }}
                    </x-public.section-badge>

                    <h1 class="mt-6 max-w-3xl text-4xl font-bold leading-tight tracking-tight text-[#173c2a] sm:text-5xl lg:text-6xl">
                        {{ translate_field($profile, 'hero_title', null, 'Farming With Care') }}
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-8 text-[#5d6f50] sm:text-lg">
                        {{ translate_field($profile, 'about', null, 'PT Primer Agro Lestari merupakan perusahaan agribisnis yang berfokus pada pengelolaan produk pertanian berkualitas.') }}
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <x-public.buttons.primary :href="route('products')">
                            {{ ui_text('button.view_all_products', 'Lihat Semua Produk') }}
                        </x-public.buttons.primary>

                        <x-public.buttons.outline :href="route('contact')">
                            {{ ui_text('navigation.contact', 'Kontak') }}
                        </x-public.buttons.outline>
                    </div>
                </div>

                <div class="rounded-[2.5rem] border border-[#dfe9c7] bg-[#f7f9f2] p-5 shadow-sm sm:p-6">
                    <div class="rounded-[2rem] bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-6 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-[#8fb339]">
                                    PT Primer Agro Lestari
                                </p>

                                <h2 class="mt-2 text-2xl font-bold text-[#173c2a]">
                                    {{ ui_text('about.contact_info', 'Informasi Kontak') }}
                                </h2>
                            </div>

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V6.5A2.5 2.5 0 0 1 8.5 4h7A2.5 2.5 0 0 1 18 6.5V21M9 8h1M14 8h1M9 12h1M14 12h1M9 16h1M14 16h1" />
                                </svg>
                            </div>
                        </div>

                        <div class="grid gap-3">
                            <div class="flex items-start gap-4 rounded-2xl bg-[#f7f9f2] p-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-bold text-[#173c2a]">
                                        {{ ui_text('about.company_address', 'Alamat') }}
                                    </p>

                                    <p class="mt-1 text-sm leading-6 text-[#5d6f50]">
                                        {{ $address }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="flex items-start gap-4 rounded-2xl bg-[#f7f9f2] p-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#173c2a]">
                                            {{ ui_text('about.company_email', 'Email') }}
                                        </p>

                                        <a href="mailto:{{ $email }}" class="mt-1 block truncate text-sm leading-6 text-[#5d6f50] transition hover:text-[#8fb339]">
                                            {{ $email }}
                                        </a>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4 rounded-2xl bg-[#f7f9f2] p-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.6 4.8 8.8 4a1.4 1.4 0 0 1 1.7.7l1 2.1a1.4 1.4 0 0 1-.3 1.6l-1.1 1.1a10.4 10.4 0 0 0 4.4 4.4l1.1-1.1a1.4 1.4 0 0 1 1.6-.3l2.1 1a1.4 1.4 0 0 1 .7 1.7l-.8 2.2a2.2 2.2 0 0 1-2.4 1.4A15.8 15.8 0 0 1 5.2 7.2a2.2 2.2 0 0 1 1.4-2.4Z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#173c2a]">
                                            {{ ui_text('about.company_phone', 'Telepon') }}
                                        </p>

                                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="mt-1 block truncate text-sm leading-6 text-[#5d6f50] transition hover:text-[#8fb339]">
                                            {{ $phone }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 overflow-hidden rounded-[1.5rem] border border-[#dfe9c7]">
                            <iframe
                                src="{{ $mapsEmbedUrl }}"
                                width="100%"
                                height="230"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="block w-full"
                            ></iframe>
                        </div>

                        <div class="mt-4 text-right">
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-[#8fb339] transition hover:text-[#6f8f2a]"
                            >
                                {{ ui_text('about.open_maps', 'Buka Google Maps') }}

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f7f9f2] py-14 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mb-12">
                <x-public.section-heading
                    :badge="ui_text('about.profile_label', 'Profil Perusahaan')"
                    :title="ui_text('about.profile_title', 'Fokus pada Produk Pertanian Berkualitas')"
                    :subtitle="ui_text('about.profile_subtitle', 'PT Primer Agro Lestari menghadirkan informasi perusahaan, produk, dan layanan agribisnis melalui sistem e-commerce berbasis web.')"
                />
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-[2rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c2.6 2.2 4 4.6 4 7.1A4 4 0 0 1 8 10.6c0-2.5 1.4-4.9 4-7.1Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.5V21" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('about.card_1_title', 'Sereh Wangi') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('about.card_1_text', 'Mengembangkan produk berbasis sereh wangi dan produk turunannya.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3s5 5.2 5 10a5 5 0 0 1-10 0c0-4.8 5-10 5-10Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17a4 4 0 0 0 4-4" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('about.card_2_title', 'Citronella Oil') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('about.card_2_text', 'Produk utama berupa minyak sereh wangi atau citronella oil.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('about.card_3_title', 'Business Inquiry') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('about.card_3_text', 'Mendukung kebutuhan informasi pemesanan dan kerja sama bisnis.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 12h17M12 3.5a8.5 8.5 0 0 1 0 17M12 3.5a8.5 8.5 0 0 0 0 17M5 8h14M5 16h14" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('about.card_4_title', 'Akses Digital') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('about.card_4_text', 'Menyajikan informasi perusahaan dan produk melalui website yang mudah diakses.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection