@php
    $profile = \App\Models\CompanyProfile::first();

    $logoUrl = asset('images/logo/primagro-logo.png');

    $address = $profile?->address ?? 'Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Jawa Barat';
    $email = $profile?->email ?? 'marketingprimagro@gmail.com';
    $phone = $profile?->phone ?? '021-30029706';
    $instagram = $profile?->instagram ?? 'https://www.instagram.com/primagro.id/';
@endphp

<footer class="bg-white border-t border-[#e4ead7]">
    <div class="mx-auto max-w-7xl px-5 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1.1fr_1fr_0.8fr]">
            <div>
        <div class="mb-5">
            <a href="{{ route('home') }}" class="inline-flex items-center">
                <img
                    src="{{ $logoUrl }}"
                    alt="PT Primer Agro Lestari"
                    class="h-16 w-auto max-w-[220px] object-contain"
                >
            </a>

            <p class="mt-4 text-sm font-bold text-[#253112]">
                Farming With Care
            </p>
        </div>

                <p class="max-w-md text-sm leading-7 text-[#5d6f50]">
                    {{ translate_field($profile, 'tagline', null, 'Menghasilkan produk pertanian berkualitas') }}
                </p>

                <div class="mt-6 flex items-center gap-3">
                    @if (! empty($instagram) && $instagram !== '#')
                        <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#eaf1dc] text-[#254832] transition hover:bg-[#8fb339] hover:text-white" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect width="16" height="16" x="4" y="4" rx="4" />
                                <circle cx="12" cy="12" r="3.2" />
                                <path stroke-linecap="round" d="M16.8 7.2h.01" />
                            </svg>
                        </a>
                    @endif

                    @if (! empty($email))
                        <a href="mailto:{{ $email }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#eaf1dc] text-[#254832] transition hover:bg-[#8fb339] hover:text-white" aria-label="Email">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                            </svg>
                        </a>
                    @endif

                    @if (! empty($phone))
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#eaf1dc] text-[#254832] transition hover:bg-[#8fb339] hover:text-white" aria-label="Telepon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.6 4.8 8.8 4a1.4 1.4 0 0 1 1.7.7l1 2.1a1.4 1.4 0 0 1-.3 1.6l-1.1 1.1a10.4 10.4 0 0 0 4.4 4.4l1.1-1.1a1.4 1.4 0 0 1 1.6-.3l2.1 1a1.4 1.4 0 0 1 .7 1.7l-.8 2.2a2.2 2.2 0 0 1-2.4 1.4A15.8 15.8 0 0 1 5.2 7.2a2.2 2.2 0 0 1 1.4-2.4Z" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="mb-5 text-base font-bold text-[#173c2a]">
                    {{ ui_text('footer.get_in_touch', 'Hubungi Kami') }}
                </h3>

                <div class="space-y-4 text-sm text-[#5d6f50]">
                    <div class="flex gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                        </div>

                        <p class="leading-6">
                            {{ $address }}
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                            </svg>
                        </div>

                        <a href="mailto:{{ $email }}" class="leading-6 transition hover:text-[#8fb339]">
                            {{ $email }}
                        </a>
                    </div>

                    <div class="flex gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.6 4.8 8.8 4a1.4 1.4 0 0 1 1.7.7l1 2.1a1.4 1.4 0 0 1-.3 1.6l-1.1 1.1a10.4 10.4 0 0 0 4.4 4.4l1.1-1.1a1.4 1.4 0 0 1 1.6-.3l2.1 1a1.4 1.4 0 0 1 .7 1.7l-.8 2.2a2.2 2.2 0 0 1-2.4 1.4A15.8 15.8 0 0 1 5.2 7.2a2.2 2.2 0 0 1 1.4-2.4Z" />
                            </svg>
                        </div>

                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="leading-6 transition hover:text-[#8fb339]">
                            {{ $phone }}
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="mb-5 text-base font-bold text-[#173c2a]">
                    {{ ui_text('footer.quick_links', 'Tautan Cepat') }}
                </h3>

                <div class="grid grid-cols-2 gap-3 text-sm text-[#5d6f50] lg:grid-cols-1">
                    <a href="{{ route('home') }}" class="transition hover:text-[#8fb339]">
                        {{ ui_text('navigation.home', 'Beranda') }}
                    </a>

                    <a href="{{ route('about') }}" class="transition hover:text-[#8fb339]">
                        {{ ui_text('navigation.about', 'Tentang Kami') }}
                    </a>

                    <a href="{{ route('products') }}" class="transition hover:text-[#8fb339]">
                        {{ ui_text('navigation.products', 'Produk') }}
                    </a>

                    <a href="{{ route('gallery') }}" class="transition hover:text-[#8fb339]">
                        {{ ui_text('navigation.gallery', 'Galeri') }}
                    </a>

                    <a href="{{ route('articles') }}" class="transition hover:text-[#8fb339]">
                        {{ ui_text('navigation.articles', 'Artikel') }}
                    </a>

                    <a href="{{ route('contact') }}" class="transition hover:text-[#8fb339]">
                        {{ ui_text('navigation.contact', 'Kontak') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-[#e4ead7] pt-6 text-sm text-[#7b8c61] md:flex-row md:items-center md:justify-between">
            <p>
                &copy; {{ date('Y') }} PT Primer Agro Lestari. {{ ui_text('footer.rights', 'Seluruh hak cipta dilindungi.') }}
            </p>
        </div>
    </div>
</footer>