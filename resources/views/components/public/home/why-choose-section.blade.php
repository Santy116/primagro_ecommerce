<section class="relative overflow-hidden bg-[#173c2a] py-16 text-white sm:py-20 lg:py-24">
    <div class="absolute -left-28 top-0 h-80 w-80 rounded-full bg-[#8fb339]/25 blur-3xl"></div>
    <div class="absolute -right-28 bottom-0 h-96 w-96 rounded-full bg-[#dfe9c7]/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div>
                <x-public.section-heading
                    align="left"
                    variant="dark"
                    :badge="ui_text('home.why_label', 'Mengapa Memilih Kami')"
                    :title="ui_text('home.why_title', 'Mengelola Produk Pertanian dengan Kualitas dan Kepedulian')"
                    :subtitle="ui_text('home.why_subtitle', 'PT Primer Agro Lestari mengedepankan pengelolaan produk agribisnis yang terstruktur, informatif, dan berorientasi pada kepercayaan pelanggan.')"
                />

                <div class="mt-8">
                    <x-public.buttons.outline :href="route('about')" variant="dark">
                        {{ ui_text('button.read_more', 'Selengkapnya') }}

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </x-public.buttons.outline>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-sm backdrop-blur">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c2.6 2.2 4 4.6 4 7.1A4 4 0 0 1 8 10.6c0-2.5 1.4-4.9 4-7.1Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.5V21" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        {{ ui_text('home.why_quality_title', 'Bahan Baku Terpilih') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#dfe9c7]">
                        {{ ui_text('home.why_quality_text', 'Produk dikembangkan dari bahan pertanian yang dikelola untuk menjaga kualitas hasil produksi.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-sm backdrop-blur">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V6.5A2.5 2.5 0 0 1 8.5 4h7A2.5 2.5 0 0 1 18 6.5V21M9 8h1M14 8h1M9 12h1M14 12h1M9 16h1M14 16h1" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        {{ ui_text('home.why_company_title', 'Pengelolaan Profesional') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#dfe9c7]">
                        {{ ui_text('home.why_company_text', 'Informasi produk, pemesanan, dan data perusahaan dikelola secara lebih terstruktur melalui sistem web.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-sm backdrop-blur">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 12h17M12 3.5a8.5 8.5 0 0 1 0 17M12 3.5a8.5 8.5 0 0 0 0 17M5 8h14M5 16h14" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        {{ ui_text('home.why_market_title', 'Akses Informasi Luas') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#dfe9c7]">
                        {{ ui_text('home.why_market_text', 'Website membantu penyajian informasi perusahaan dan produk agar lebih mudah diakses oleh calon pelanggan.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-sm backdrop-blur">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#8fb339] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75A2.75 2.75 0 0 1 6.75 4Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9h8M8 13h5M8 17h4" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-white">
                        {{ ui_text('home.why_transaction_title', 'Pemesanan Lebih Mudah') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#dfe9c7]">
                        {{ ui_text('home.why_transaction_text', 'Pelanggan dapat melihat katalog produk dan melakukan proses pemesanan melalui sistem.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>