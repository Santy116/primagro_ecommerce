@php
    $profile = \App\Models\CompanyProfile::first();

    $email = $profile?->email ?? 'marketingprimagro@gmail.com';
    $phone = $profile?->phone ?? '021-30029706';
    $instagram = $profile?->instagram ?? 'https://www.instagram.com/primagro.id/';
@endphp

<section class="relative overflow-hidden bg-white py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-[#173c2a] px-6 py-12 text-white shadow-xl sm:px-10 lg:px-14 lg:py-16">
            <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-[#8fb339]/30 blur-3xl"></div>
            <div class="absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-[#dfe9c7]/20 blur-3xl"></div>

            <div class="relative grid grid-cols-1 gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <x-public.section-badge variant="dark">
                        {{ ui_text('home.cta_label', 'Business Inquiry') }}
                    </x-public.section-badge>

                    <h2 class="mt-6 max-w-3xl text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-5xl">
                        {{ ui_text('home.cta_title', 'Tertarik dengan Produk PT Primer Agro Lestari?') }}
                    </h2>

                    <p class="mt-5 max-w-2xl text-base leading-8 text-[#dfe9c7] sm:text-lg">
                        {{ ui_text('home.cta_subtitle', 'Hubungi kami untuk informasi pemesanan, kerja sama, dan kebutuhan bisnis terkait produk agribisnis PT Primer Agro Lestari.') }}
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <x-public.buttons.primary :href="route('contact')">
                            {{ ui_text('navigation.contact', 'Kontak') }}

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </x-public.buttons.primary>

                        <x-public.buttons.outline :href="route('products')" variant="dark">
                            {{ ui_text('button.view_all_products', 'Lihat Semua Produk') }}
                        </x-public.buttons.outline>
                    </div>
                </div>

                <div class="grid gap-4">
                    <a href="mailto:{{ $email }}" class="group flex items-center gap-4 rounded-[1.5rem] border border-white/10 bg-white/10 p-5 transition hover:bg-white/15">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white">
                                {{ ui_text('home.cta_email_label', 'Email') }}
                            </p>

                            <p class="mt-1 truncate text-sm text-[#dfe9c7]">
                                {{ $email }}
                            </p>
                        </div>
                    </a>

                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="group flex items-center gap-4 rounded-[1.5rem] border border-white/10 bg-white/10 p-5 transition hover:bg-white/15">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.6 4.8 8.8 4a1.4 1.4 0 0 1 1.7.7l1 2.1a1.4 1.4 0 0 1-.3 1.6l-1.1 1.1a10.4 10.4 0 0 0 4.4 4.4l1.1-1.1a1.4 1.4 0 0 1 1.6-.3l2.1 1a1.4 1.4 0 0 1 .7 1.7l-.8 2.2a2.2 2.2 0 0 1-2.4 1.4A15.8 15.8 0 0 1 5.2 7.2a2.2 2.2 0 0 1 1.4-2.4Z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white">
                                {{ ui_text('home.cta_phone_label', 'Telepon') }}
                            </p>

                            <p class="mt-1 truncate text-sm text-[#dfe9c7]">
                                {{ $phone }}
                            </p>
                        </div>
                    </a>

                    @if (! empty($instagram) && $instagram !== '#')
                        <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-4 rounded-[1.5rem] border border-white/10 bg-white/10 p-5 transition hover:bg-white/15">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect width="16" height="16" x="4" y="4" rx="4" />
                                    <circle cx="12" cy="12" r="3.2" />
                                    <path stroke-linecap="round" d="M16.8 7.2h.01" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white">
                                    Instagram
                                </p>

                                <p class="mt-1 truncate text-sm text-[#dfe9c7]">
                                    primagro.id
                                </p>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>