<?php

namespace Database\Seeders;

use App\Models\UiText;
use Illuminate\Database\Seeder;

class UiTextSeeder extends Seeder
{
    public function run(): void
    {
        $texts = [
            [
                'key' => 'navigation.home',
                'group' => 'navigation',
                'text' => 'Beranda',
            ],
            [
                'key' => 'navigation.about',
                'group' => 'navigation',
                'text' => 'Tentang Kami',
            ],
            [
                'key' => 'navigation.products',
                'group' => 'navigation',
                'text' => 'Produk',
            ],
            [
                'key' => 'navigation.gallery',
                'group' => 'navigation',
                'text' => 'Galeri',
            ],
            [
                'key' => 'navigation.articles',
                'group' => 'navigation',
                'text' => 'Artikel',
            ],
            [
                'key' => 'navigation.contact',
                'group' => 'navigation',
                'text' => 'Kontak',
            ],
            [
                'key' => 'navigation.login',
                'group' => 'navigation',
                'text' => 'Masuk',
            ],
            [
                'key' => 'navigation.register',
                'group' => 'navigation',
                'text' => 'Daftar',
            ],
            [
                'key' => 'navigation.logout',
                'group' => 'navigation',
                'text' => 'Keluar',
            ],
            [
                'key' => 'navigation.dashboard',
                'group' => 'navigation',
                'text' => 'Dashboard',
            ],

            [
                'key' => 'button.shop_now',
                'group' => 'button',
                'text' => 'Belanja Sekarang',
            ],
            [
                'key' => 'button.about_us',
                'group' => 'button',
                'text' => 'Tentang Kami',
            ],
            [
                'key' => 'button.view_detail',
                'group' => 'button',
                'text' => 'Lihat Detail',
            ],
            [
                'key' => 'button.view_all_products',
                'group' => 'button',
                'text' => 'Lihat Semua Produk',
            ],
            [
                'key' => 'button.view_all_gallery',
                'group' => 'button',
                'text' => 'Lihat Semua Galeri',
            ],
            [
                'key' => 'button.view_all_articles',
                'group' => 'button',
                'text' => 'Lihat Semua Artikel',
            ],
            [
                'key' => 'button.read_more',
                'group' => 'button',
                'text' => 'Selengkapnya',
            ],
            [
                'key' => 'button.search',
                'group' => 'button',
                'text' => 'Cari',
            ],

            [
                'key' => 'form.search_placeholder',
                'group' => 'form',
                'text' => 'Cari produk',
            ],

            [
                'key' => 'home.product_label',
                'group' => 'home',
                'text' => 'Produk',
            ],
            [
                'key' => 'home.product_title',
                'group' => 'home',
                'text' => 'Koleksi Produk Kami',
            ],
            [
                'key' => 'home.product_subtitle',
                'group' => 'home',
                'text' => 'Produk berbasis sereh wangi dan agribisnis PT Primer Agro Lestari.',
            ],
            [
                'key' => 'home.no_products',
                'group' => 'home',
                'text' => 'Produk belum tersedia.',
            ],

            [
                'key' => 'home.about_label',
                'group' => 'home',
                'text' => 'Tentang Perusahaan',
            ],
            [
                'key' => 'home.about_title',
                'group' => 'home',
                'text' => 'Menghasilkan Produk Pertanian Berkualitas',
            ],
            [
                'key' => 'home.year_caption',
                'group' => 'home',
                'text' => 'Mulai berkembang dalam pengelolaan komoditas sereh wangi.',
            ],
            [
                'key' => 'home.language_caption',
                'group' => 'home',
                'text' => 'Pilihan bahasa untuk mendukung akses informasi.',
            ],
            [
                'key' => 'home.market_caption',
                'group' => 'home',
                'text' => 'Target pasar lokal, nasional, dan internasional.',
            ],
            [
                'key' => 'home.brand_caption',
                'group' => 'home',
                'text' => 'Produk agribisnis PT Primer Agro Lestari.',
            ],

            [
                'key' => 'home.feature_quality_title',
                'group' => 'home',
                'text' => 'Produk Berkualitas',
            ],
            [
                'key' => 'home.feature_quality_text',
                'group' => 'home',
                'text' => 'Berbasis pengelolaan bahan pertanian pilihan.',
            ],
            [
                'key' => 'home.feature_citronella_title',
                'group' => 'home',
                'text' => 'Citronella Oil',
            ],
            [
                'key' => 'home.feature_citronella_text',
                'group' => 'home',
                'text' => 'Produk utama berbasis sereh wangi.',
            ],
            [
                'key' => 'home.feature_inquiry_title',
                'group' => 'home',
                'text' => 'Business Inquiry',
            ],
            [
                'key' => 'home.feature_inquiry_text',
                'group' => 'home',
                'text' => 'Informasi pemesanan dan kerja sama bisnis.',
            ],
            [
                'key' => 'home.hero_card_title',
                'group' => 'home',
                'text' => 'Farming With Care',
            ],
            [
                'key' => 'home.hero_card_text',
                'group' => 'home',
                'text' => 'Menghasilkan produk pertanian berkualitas.',
            ],

            [
                'key' => 'home.about_card_quality_title',
                'group' => 'home',
                'text' => 'Kualitas Produk',
            ],
            [
                'key' => 'home.about_card_quality_text',
                'group' => 'home',
                'text' => 'Berfokus pada pengelolaan produk pertanian berkualitas dan bernilai guna.',
            ],
            [
                'key' => 'home.about_card_citronella_title',
                'group' => 'home',
                'text' => 'Sereh Wangi',
            ],
            [
                'key' => 'home.about_card_citronella_text',
                'group' => 'home',
                'text' => 'Mengembangkan produk utama berbasis minyak sereh wangi atau citronella oil.',
            ],
            [
                'key' => 'home.about_card_company_title',
                'group' => 'home',
                'text' => 'Agribisnis',
            ],
            [
                'key' => 'home.about_card_company_text',
                'group' => 'home',
                'text' => 'Mendukung pengembangan usaha pertanian melalui pengelolaan yang terstruktur.',
            ],
            [
                'key' => 'home.about_card_inquiry_title',
                'group' => 'home',
                'text' => 'Business Inquiry',
            ],
            [
                'key' => 'home.about_card_inquiry_text',
                'group' => 'home',
                'text' => 'Menyediakan akses informasi untuk kebutuhan kerja sama dan pemesanan.',
            ],

            [
                'key' => 'home.why_label',
                'group' => 'home',
                'text' => 'Mengapa Memilih Kami',
            ],
            [
                'key' => 'home.why_title',
                'group' => 'home',
                'text' => 'Mengelola Produk Pertanian dengan Kualitas dan Kepedulian',
            ],
            [
                'key' => 'home.why_subtitle',
                'group' => 'home',
                'text' => 'PT Primer Agro Lestari mengedepankan pengelolaan produk agribisnis yang terstruktur, informatif, dan berorientasi pada kepercayaan pelanggan.',
            ],
            [
                'key' => 'home.why_quality_title',
                'group' => 'home',
                'text' => 'Bahan Baku Terpilih',
            ],
            [
                'key' => 'home.why_quality_text',
                'group' => 'home',
                'text' => 'Produk dikembangkan dari bahan pertanian yang dikelola untuk menjaga kualitas hasil produksi.',
            ],
            [
                'key' => 'home.why_company_title',
                'group' => 'home',
                'text' => 'Pengelolaan Profesional',
            ],
            [
                'key' => 'home.why_company_text',
                'group' => 'home',
                'text' => 'Informasi produk, pemesanan, dan data perusahaan dikelola secara lebih terstruktur melalui sistem web.',
            ],
            [
                'key' => 'home.why_market_title',
                'group' => 'home',
                'text' => 'Akses Informasi Luas',
            ],
            [
                'key' => 'home.why_market_text',
                'group' => 'home',
                'text' => 'Website membantu penyajian informasi perusahaan dan produk agar lebih mudah diakses oleh calon pelanggan.',
            ],
            [
                'key' => 'home.why_transaction_title',
                'group' => 'home',
                'text' => 'Pemesanan Lebih Mudah',
            ],
            [
                'key' => 'home.why_transaction_text',
                'group' => 'home',
                'text' => 'Pelanggan dapat melihat katalog produk dan melakukan proses pemesanan melalui sistem.',
            ],

            [
                'key' => 'home.gallery_label',
                'group' => 'home',
                'text' => 'Galeri',
            ],
            [
                'key' => 'home.gallery_title',
                'group' => 'home',
                'text' => 'Dokumentasi Kegiatan Perusahaan',
            ],
            [
                'key' => 'home.gallery_subtitle',
                'group' => 'home',
                'text' => 'Dokumentasi kegiatan agribisnis, pengelolaan sereh wangi, proses produksi, dan produk PT Primer Agro Lestari.',
            ],
            [
                'key' => 'home.no_gallery',
                'group' => 'home',
                'text' => 'Galeri belum tersedia.',
            ],

            [
                'key' => 'home.article_label',
                'group' => 'home',
                'text' => 'Artikel',
            ],
            [
                'key' => 'home.article_title',
                'group' => 'home',
                'text' => 'Informasi dan Artikel Terbaru',
            ],
            [
                'key' => 'home.article_subtitle',
                'group' => 'home',
                'text' => 'Temukan informasi seputar perusahaan, produk sereh wangi, agribisnis, dan pemasaran digital.',
            ],
            [
                'key' => 'home.no_articles',
                'group' => 'home',
                'text' => 'Artikel belum tersedia.',
            ],

            [
                'key' => 'home.testimonial_label',
                'group' => 'home',
                'text' => 'Testimoni',
            ],
            [
                'key' => 'home.testimonial_title',
                'group' => 'home',
                'text' => 'Apa Kata Mereka',
            ],
            [
                'key' => 'home.testimonial_subtitle',
                'group' => 'home',
                'text' => 'Pengalaman pengguna dan mitra dalam mengakses informasi produk serta layanan PT Primer Agro Lestari.',
            ],
            [
                'key' => 'home.testimonial_1_name',
                'group' => 'home',
                'text' => 'Customer Agribisnis',
            ],
            [
                'key' => 'home.testimonial_1_role',
                'group' => 'home',
                'text' => 'Pelanggan Produk',
            ],
            [
                'key' => 'home.testimonial_1_message',
                'group' => 'home',
                'text' => 'Informasi produk tersaji dengan jelas sehingga memudahkan pelanggan untuk memahami produk yang ditawarkan.',
            ],
            [
                'key' => 'home.testimonial_2_name',
                'group' => 'home',
                'text' => 'Mitra Usaha',
            ],
            [
                'key' => 'home.testimonial_2_role',
                'group' => 'home',
                'text' => 'Calon Mitra Bisnis',
            ],
            [
                'key' => 'home.testimonial_2_message',
                'group' => 'home',
                'text' => 'Website membantu perusahaan menampilkan profil, katalog produk, dan informasi pemesanan secara lebih profesional.',
            ],
            [
                'key' => 'home.testimonial_3_name',
                'group' => 'home',
                'text' => 'Pengunjung Website',
            ],
            [
                'key' => 'home.testimonial_3_role',
                'group' => 'home',
                'text' => 'User',
            ],
            [
                'key' => 'home.testimonial_3_message',
                'group' => 'home',
                'text' => 'Tampilan informasi yang rapi membuat pengunjung lebih mudah mengenal PT Primer Agro Lestari dan produk sereh wanginya.',
            ],

            [
                'key' => 'home.faq_label',
                'group' => 'home',
                'text' => 'FAQ',
            ],
            [
                'key' => 'home.faq_title',
                'group' => 'home',
                'text' => 'Pertanyaan yang Sering Diajukan',
            ],
            [
                'key' => 'home.faq_subtitle',
                'group' => 'home',
                'text' => 'Temukan informasi singkat mengenai produk, pemesanan, bahasa, dan kontak PT Primer Agro Lestari.',
            ],
            [
                'key' => 'home.faq_1_question',
                'group' => 'home',
                'text' => 'Apa produk utama PT Primer Agro Lestari?',
            ],
            [
                'key' => 'home.faq_1_answer',
                'group' => 'home',
                'text' => 'Produk utama PT Primer Agro Lestari adalah minyak sereh wangi atau citronella oil, serta produk turunan berbahan dasar sereh wangi.',
            ],
            [
                'key' => 'home.faq_2_question',
                'group' => 'home',
                'text' => 'Apakah produk dapat dipesan melalui website?',
            ],
            [
                'key' => 'home.faq_2_answer',
                'group' => 'home',
                'text' => 'Ya, pelanggan dapat melihat katalog produk dan melakukan proses pemesanan melalui website sesuai alur yang tersedia pada sistem.',
            ],
            [
                'key' => 'home.faq_3_question',
                'group' => 'home',
                'text' => 'Apakah website mendukung beberapa bahasa?',
            ],
            [
                'key' => 'home.faq_3_answer',
                'group' => 'home',
                'text' => 'Ya, website menyediakan pilihan bahasa Indonesia, Inggris, Spanyol, Jerman, Jepang, dan Arab sebagai pendukung penyajian informasi.',
            ],
            [
                'key' => 'home.faq_4_question',
                'group' => 'home',
                'text' => 'Bagaimana cara menghubungi perusahaan?',
            ],
            [
                'key' => 'home.faq_4_answer',
                'group' => 'home',
                'text' => 'Pengunjung dapat menghubungi perusahaan melalui email, nomor telepon, Instagram, atau halaman kontak yang tersedia pada website.',
            ],

            [
                'key' => 'home.cta_label',
                'group' => 'home',
                'text' => 'Business Inquiry',
            ],
            [
                'key' => 'home.cta_title',
                'group' => 'home',
                'text' => 'Tertarik dengan Produk PT Primer Agro Lestari?',
            ],
            [
                'key' => 'home.cta_subtitle',
                'group' => 'home',
                'text' => 'Hubungi kami untuk informasi pemesanan, kerja sama, dan kebutuhan bisnis terkait produk agribisnis PT Primer Agro Lestari.',
            ],
            [
                'key' => 'home.cta_email_label',
                'group' => 'home',
                'text' => 'Email',
            ],
            [
                'key' => 'home.cta_phone_label',
                'group' => 'home',
                'text' => 'Telepon',
            ],

            [
                'key' => 'fallback.product_title',
                'group' => 'fallback',
                'text' => 'Gambar Produk',
            ],
            [
                'key' => 'fallback.product_text',
                'group' => 'fallback',
                'text' => 'Gambar produk akan tersedia setelah diunggah oleh Admin.',
            ],
            [
                'key' => 'fallback.gallery_title',
                'group' => 'fallback',
                'text' => 'Gambar Galeri',
            ],
            [
                'key' => 'fallback.gallery_text',
                'group' => 'fallback',
                'text' => 'Dokumentasi galeri belum tersedia.',
            ],
            [
                'key' => 'fallback.article_title',
                'group' => 'fallback',
                'text' => 'Gambar Artikel',
            ],
            [
                'key' => 'fallback.article_text',
                'group' => 'fallback',
                'text' => 'Gambar artikel belum tersedia.',
            ],

            [
                'key' => 'footer.get_in_touch',
                'group' => 'footer',
                'text' => 'Hubungi Kami',
            ],
            [
                'key' => 'footer.quick_links',
                'group' => 'footer',
                'text' => 'Tautan Cepat',
            ],
            [
                'key' => 'footer.company_info',
                'group' => 'footer',
                'text' => 'Informasi Perusahaan',
            ],
            [
                'key' => 'footer.rights',
                'group' => 'footer',
                'text' => 'Seluruh hak cipta dilindungi.',
            ],
        ];

        foreach ($texts as $item) {
            UiText::updateOrCreate(
                ['text_key' => $item['key']],
                [
                    'group' => $item['group'],
                    'text' => $item['text'],
                    'translations' => null,
                ]
            );
        }
    }
}