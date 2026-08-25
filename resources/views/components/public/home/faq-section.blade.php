@php
    $faqs = [
        [
            'question' => ui_text('home.faq_1_question', 'Apa produk utama PT Primer Agro Lestari?'),
            'answer' => ui_text('home.faq_1_answer', 'Produk utama PT Primer Agro Lestari adalah minyak sereh wangi atau citronella oil, serta produk turunan berbahan dasar sereh wangi.'),
        ],
        [
            'question' => ui_text('home.faq_2_question', 'Apakah produk dapat dipesan melalui website?'),
            'answer' => ui_text('home.faq_2_answer', 'Ya, pelanggan dapat melihat katalog produk dan melakukan proses pemesanan melalui website sesuai alur yang tersedia pada sistem.'),
        ],
        [
            'question' => ui_text('home.faq_3_question', 'Apakah website mendukung beberapa bahasa?'),
            'answer' => ui_text('home.faq_3_answer', 'Ya, website menyediakan pilihan bahasa Indonesia, Inggris, Spanyol, Jerman, Jepang, dan Arab sebagai pendukung penyajian informasi.'),
        ],
        [
            'question' => ui_text('home.faq_4_question', 'Bagaimana cara menghubungi perusahaan?'),
            'answer' => ui_text('home.faq_4_answer', 'Pengunjung dapat menghubungi perusahaan melalui email, nomor telepon, Instagram, atau halaman kontak yang tersedia pada website.'),
        ],
    ];
@endphp

<section class="relative overflow-hidden bg-[#f7f9f2] py-16 sm:py-20 lg:py-24">
    <div class="absolute -left-28 bottom-10 h-72 w-72 rounded-full bg-[#8fb339]/10 blur-3xl"></div>
    <div class="absolute -right-28 top-10 h-80 w-80 rounded-full bg-white/80 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
            <div>
                <x-public.section-heading
                    align="left"
                    :badge="ui_text('home.faq_label', 'FAQ')"
                    :title="ui_text('home.faq_title', 'Pertanyaan yang Sering Diajukan')"
                    :subtitle="ui_text('home.faq_subtitle', 'Temukan informasi singkat mengenai produk, pemesanan, bahasa, dan kontak PT Primer Agro Lestari.')"
                />

                <div class="mt-8">
                    <x-public.buttons.primary :href="route('contact')">
                        {{ ui_text('navigation.contact', 'Kontak') }}

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </x-public.buttons.primary>
                </div>
            </div>

            <div class="grid gap-4">
                @foreach ($faqs as $index => $faq)
                    <x-public.cards.faq-item
                        :question="$faq['question']"
                        :answer="$faq['answer']"
                        :open="$index === 0"
                    />
                @endforeach
            </div>
        </div>
    </div>
</section>