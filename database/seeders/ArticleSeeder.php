<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            return;
        }

        $articles = [
            [
                'user_id' => $admin->id,
                'title' => 'Mengenal PT Primer Agro Lestari',
                'slug' => 'mengenal-pt-primer-agro-lestari',
                'content' => 'PT Primer Agro Lestari merupakan perusahaan yang bergerak di bidang agribisnis dengan fokus pada pengelolaan dan pengembangan minyak sereh wangi atau citronella oil beserta produk turunannya. Perusahaan menjalankan kegiatan mulai dari pengelolaan bahan baku, proses penyulingan, hingga pemasaran produk hasil olahan sereh wangi.',
                'image' => 'images/articles/mengenal-pt-primer-agro-lestari.jpg',
                'status' => 'published',
                'published_at' => now(),
                'translations' => [
                    'en' => [
                        'title' => 'Getting to Know PT Primer Agro Lestari',
                        'content' => 'PT Primer Agro Lestari is an agribusiness company focusing on the management and development of citronella oil and its derivative products. The company carries out activities ranging from raw material management and distillation processes to marketing citronella-based processed products.',
                    ],
                    'es' => [
                        'title' => 'Conociendo PT Primer Agro Lestari',
                        'content' => 'PT Primer Agro Lestari es una empresa de agronegocios centrada en la gestión y el desarrollo del aceite de citronela y sus productos derivados. La empresa realiza actividades que van desde la gestión de materias primas y los procesos de destilación hasta la comercialización de productos procesados a base de citronela.',
                    ],
                    'de' => [
                        'title' => 'PT Primer Agro Lestari kennenlernen',
                        'content' => 'PT Primer Agro Lestari ist ein Agrarunternehmen mit Schwerpunkt auf der Bewirtschaftung und Entwicklung von Citronellaöl und seinen Folgeprodukten. Das Unternehmen führt Aktivitäten von der Rohstoffverwaltung und Destillation bis zur Vermarktung von verarbeiteten Produkten auf Citronella-Basis durch.',
                    ],
                    'ja' => [
                        'title' => 'PT Primer Agro Lestariについて',
                        'content' => 'PT Primer Agro Lestariは、シトロネラオイルおよびその派生製品の管理と開発に注力するアグリビジネス企業です。同社は原材料管理、蒸留工程、シトロネラ由来加工製品の販売まで幅広い活動を行っています。',
                    ],
                    'ar' => [
                        'title' => 'التعرف على PT Primer Agro Lestari',
                        'content' => 'PT Primer Agro Lestari هي شركة تعمل في مجال الأعمال الزراعية وتركز على إدارة وتطوير زيت السترونيلا ومنتجاته المشتقة. تنفذ الشركة أنشطة تبدأ من إدارة المواد الخام وعمليات التقطير وصولاً إلى تسويق المنتجات المعالجة القائمة على السترونيلا.',
                    ],
                ],
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Minyak Sereh Wangi dan Produk Turunannya',
                'slug' => 'minyak-sereh-wangi-dan-produk-turunannya',
                'content' => 'Minyak sereh wangi atau citronella oil merupakan produk utama PT Primer Agro Lestari. Selain itu, perusahaan juga mengembangkan produk turunan berbahan dasar sereh wangi, seperti minyak aromaterapi, roll on, pewangi lantai, pewangi ruangan, dan produk olahan lainnya.',
                'image' => 'images/articles/minyak-sereh-wangi.jpg',
                'status' => 'published',
                'published_at' => now(),
                'translations' => [
                    'en' => [
                        'title' => 'Citronella Oil and Its Derivative Products',
                        'content' => 'Citronella oil is the main product of PT Primer Agro Lestari. In addition, the company also develops derivative products made from citronella, such as aromatherapy oil, roll on products, floor fragrance, room fragrance, and other processed products.',
                    ],
                    'es' => [
                        'title' => 'Aceite de Citronela y sus Productos Derivados',
                        'content' => 'El aceite de citronela es el producto principal de PT Primer Agro Lestari. Además, la empresa desarrolla productos derivados a base de citronela, como aceite de aromaterapia, productos roll on, fragancias para pisos, fragancias ambientales y otros productos procesados.',
                    ],
                    'de' => [
                        'title' => 'Citronellaöl und seine Folgeprodukte',
                        'content' => 'Citronellaöl ist das Hauptprodukt von PT Primer Agro Lestari. Darüber hinaus entwickelt das Unternehmen Folgeprodukte auf Citronella-Basis, wie Aromatherapieöl, Roll-On-Produkte, Bodenduft, Raumduft und andere verarbeitete Produkte.',
                    ],
                    'ja' => [
                        'title' => 'シトロネラオイルとその派生製品',
                        'content' => 'シトロネラオイルはPT Primer Agro Lestariの主要製品です。さらに同社は、アロマセラピーオイル、ロールオン製品、床用芳香剤、室内芳香剤、その他の加工製品など、シトロネラを原料とした派生製品も開発しています。',
                    ],
                    'ar' => [
                        'title' => 'زيت السترونيلا ومنتجاته المشتقة',
                        'content' => 'يعد زيت السترونيلا المنتج الرئيسي لشركة PT Primer Agro Lestari. بالإضافة إلى ذلك، تطور الشركة منتجات مشتقة قائمة على السترونيلا، مثل زيت العلاج العطري، ومنتجات الرول أون، ومعطر الأرضيات، ومعطر الغرف، ومنتجات معالجة أخرى.',
                    ],
                ],
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Pemasaran Digital untuk Produk Agribisnis',
                'slug' => 'pemasaran-digital-untuk-produk-agribisnis',
                'content' => 'Pemasaran digital dapat membantu perusahaan menyajikan informasi produk secara lebih terstruktur dan mudah diakses. Melalui aplikasi e-commerce berbasis web, informasi perusahaan, katalog produk, pemesanan, transaksi, dan laporan penjualan dapat dikelola secara lebih terpusat.',
                'image' => 'images/articles/pemasaran-digital-agribisnis.jpg',
                'status' => 'published',
                'published_at' => now(),
                'translations' => [
                    'en' => [
                        'title' => 'Digital Marketing for Agribusiness Products',
                        'content' => 'Digital marketing can help companies present product information in a more structured and accessible way. Through a web-based e-commerce application, company information, product catalogs, orders, transactions, and sales reports can be managed more centrally.',
                    ],
                    'es' => [
                        'title' => 'Marketing Digital para Productos de Agronegocios',
                        'content' => 'El marketing digital puede ayudar a las empresas a presentar información de productos de manera más estructurada y accesible. A través de una aplicación de comercio electrónico basada en web, la información de la empresa, los catálogos de productos, los pedidos, las transacciones y los informes de ventas pueden gestionarse de forma más centralizada.',
                    ],
                    'de' => [
                        'title' => 'Digitales Marketing für Agrarprodukte',
                        'content' => 'Digitales Marketing kann Unternehmen helfen, Produktinformationen strukturierter und leichter zugänglich darzustellen. Durch eine webbasierte E-Commerce-Anwendung können Unternehmensinformationen, Produktkataloge, Bestellungen, Transaktionen und Verkaufsberichte zentraler verwaltet werden.',
                    ],
                    'ja' => [
                        'title' => 'アグリビジネス製品のためのデジタルマーケティング',
                        'content' => 'デジタルマーケティングは、企業が製品情報をより体系的でアクセスしやすい形で提供するのに役立ちます。WebベースのEコマースアプリケーションを通じて、企業情報、製品カタログ、注文、取引、販売レポートをより一元的に管理できます。',
                    ],
                    'ar' => [
                        'title' => 'التسويق الرقمي لمنتجات الأعمال الزراعية',
                        'content' => 'يمكن أن يساعد التسويق الرقمي الشركات على عرض معلومات المنتجات بطريقة أكثر تنظيماً وسهولة في الوصول. من خلال تطبيق تجارة إلكترونية قائم على الويب، يمكن إدارة معلومات الشركة وكتالوج المنتجات والطلبات والمعاملات وتقارير المبيعات بشكل أكثر مركزية.',
                    ],
                ],
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}