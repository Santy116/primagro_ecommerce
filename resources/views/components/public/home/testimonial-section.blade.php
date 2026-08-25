@php
    $testimonials = [
        [
            'name' => ui_text('home.testimonial_1_name', 'Customer Agribisnis'),
            'role' => ui_text('home.testimonial_1_role', 'Pelanggan Produk'),
            'message' => ui_text('home.testimonial_1_message', 'Informasi produk tersaji dengan jelas sehingga memudahkan pelanggan untuk memahami produk yang ditawarkan.'),
        ],
        [
            'name' => ui_text('home.testimonial_2_name', 'Mitra Usaha'),
            'role' => ui_text('home.testimonial_2_role', 'Calon Mitra Bisnis'),
            'message' => ui_text('home.testimonial_2_message', 'Website membantu perusahaan menampilkan profil, katalog produk, dan informasi pemesanan secara lebih profesional.'),
        ],
        [
            'name' => ui_text('home.testimonial_3_name', 'Pengunjung Website'),
            'role' => ui_text('home.testimonial_3_role', 'User'),
            'message' => ui_text('home.testimonial_3_message', 'Tampilan informasi yang rapi membuat pengunjung lebih mudah mengenal PT Primer Agro Lestari dan produk sereh wanginya.'),
        ],
    ];
@endphp

<section class="relative overflow-hidden bg-white py-16 sm:py-20 lg:py-24">
    <div class="absolute -left-28 top-10 h-72 w-72 rounded-full bg-[#8fb339]/10 blur-3xl"></div>
    <div class="absolute -right-28 bottom-10 h-80 w-80 rounded-full bg-[#dfe9c7]/50 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="mb-12 lg:mb-14">
            <x-public.section-heading
                :badge="ui_text('home.testimonial_label', 'Testimoni')"
                :title="ui_text('home.testimonial_title', 'Apa Kata Mereka')"
                :subtitle="ui_text('home.testimonial_subtitle', 'Pengalaman pengguna dan mitra dalam mengakses informasi produk serta layanan PT Primer Agro Lestari.')"
            />
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <x-public.cards.testimonial-card
                    :name="$testimonial['name']"
                    :role="$testimonial['role']"
                    :message="$testimonial['message']"
                />
            @endforeach
        </div>
    </div>
</section>