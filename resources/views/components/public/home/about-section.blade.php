@props([
    'companyProfile',
])

<section class="bg-white py-16 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div>
                <x-public.section-heading
                    align="left"
                    :badge="ui_text('home.about_label', 'Tentang Perusahaan')"
                    :title="ui_text('home.about_title', 'Menghasilkan Produk Pertanian Berkualitas')"
                    :subtitle="translate_field($companyProfile, 'about', null, 'PT Primer Agro Lestari merupakan perusahaan agribisnis yang berfokus pada pengelolaan produk pertanian berkualitas.')"
                />

                <div class="mt-8 flex flex-wrap gap-4">
                    <x-public.buttons.primary :href="route('about')">
                        {{ ui_text('button.read_more', 'Selengkapnya') }}

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </x-public.buttons.primary>

                    <x-public.buttons.outline :href="route('contact')">
                        {{ ui_text('navigation.contact', 'Kontak') }}
                    </x-public.buttons.outline>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-[2rem] border border-[#e4ead7] bg-[#f7f9f2] p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c2.6 2.2 4 4.6 4 7.1A4 4 0 0 1 8 10.6c0-2.5 1.4-4.9 4-7.1Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.5V21" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('home.about_card_quality_title', 'Kualitas Produk') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('home.about_card_quality_text', 'Berfokus pada pengelolaan produk pertanian berkualitas dan bernilai guna.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-[#e4ead7] bg-[#f7f9f2] p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3s5 5.2 5 10a5 5 0 0 1-10 0c0-4.8 5-10 5-10Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 17a4 4 0 0 0 4-4" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('home.about_card_citronella_title', 'Sereh Wangi') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('home.about_card_citronella_text', 'Mengembangkan produk utama berbasis minyak sereh wangi atau citronella oil.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-[#e4ead7] bg-[#f7f9f2] p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V6.5A2.5 2.5 0 0 1 8.5 4h7A2.5 2.5 0 0 1 18 6.5V21M9 8h1M14 8h1M9 12h1M14 12h1M9 16h1M14 16h1" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('home.about_card_company_title', 'Agribisnis') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('home.about_card_company_text', 'Mendukung pengembangan usaha pertanian melalui pengelolaan yang terstruktur.') }}
                    </p>
                </div>

                <div class="rounded-[2rem] border border-[#e4ead7] bg-[#f7f9f2] p-6 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#8fb339] shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#173c2a]">
                        {{ ui_text('home.about_card_inquiry_title', 'Business Inquiry') }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('home.about_card_inquiry_text', 'Menyediakan akses informasi untuk kebutuhan kerja sama dan pemesanan.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>