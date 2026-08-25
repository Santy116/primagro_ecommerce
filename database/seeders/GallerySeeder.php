<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Pengelolaan Sereh Wangi',
                'image' => 'images/gallery/pengelolaan-sereh-wangi.jpg',
                'description' => 'Dokumentasi pengelolaan bahan baku sereh wangi sebagai bagian dari kegiatan agribisnis PT Primer Agro Lestari.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'title' => 'Citronella Grass Management',
                        'description' => 'Documentation of citronella grass raw material management as part of PT Primer Agro Lestari agribusiness activities.',
                    ],
                    'es' => [
                        'title' => 'Gestión de Citronela',
                        'description' => 'Documentación de la gestión de materias primas de citronela como parte de las actividades de agronegocios de PT Primer Agro Lestari.',
                    ],
                    'de' => [
                        'title' => 'Bewirtschaftung von Zitronellgras',
                        'description' => 'Dokumentation der Rohstoffbewirtschaftung von Zitronellgras als Teil der Agrargeschäftsaktivitäten von PT Primer Agro Lestari.',
                    ],
                    'ja' => [
                        'title' => 'シトロネラ草の管理',
                        'description' => 'PT Primer Agro Lestariのアグリビジネス活動の一環として行われるシトロネラ草原料管理の記録です。',
                    ],
                    'ar' => [
                        'title' => 'إدارة نبات السترونيلا',
                        'description' => 'توثيق إدارة المواد الخام لنبات السترونيلا كجزء من أنشطة الأعمال الزراعية في PT Primer Agro Lestari.',
                    ],
                ],
            ],
            [
                'title' => 'Proses Penyulingan Minyak Sereh Wangi',
                'image' => 'images/gallery/proses-penyulingan.jpg',
                'description' => 'Dokumentasi proses penyulingan sereh wangi untuk menghasilkan minyak sereh wangi atau citronella oil.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'title' => 'Citronella Oil Distillation Process',
                        'description' => 'Documentation of the citronella grass distillation process to produce citronella oil.',
                    ],
                    'es' => [
                        'title' => 'Proceso de Destilación del Aceite de Citronela',
                        'description' => 'Documentación del proceso de destilación de citronela para producir aceite de citronela.',
                    ],
                    'de' => [
                        'title' => 'Destillationsprozess von Citronellaöl',
                        'description' => 'Dokumentation des Destillationsprozesses von Zitronellgras zur Herstellung von Citronellaöl.',
                    ],
                    'ja' => [
                        'title' => 'シトロネラオイルの蒸留工程',
                        'description' => 'シトロネラオイルを生産するためのシトロネラ草蒸留工程の記録です。',
                    ],
                    'ar' => [
                        'title' => 'عملية تقطير زيت السترونيلا',
                        'description' => 'توثيق عملية تقطير نبات السترونيلا لإنتاج زيت السترونيلا.',
                    ],
                ],
            ],
            [
                'title' => 'Produk Berbasis Sereh Wangi',
                'image' => 'images/gallery/produk-sereh-wangi.jpg',
                'description' => 'Dokumentasi produk berbasis sereh wangi dan produk turunannya yang dikembangkan oleh perusahaan.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'title' => 'Citronella-Based Products',
                        'description' => 'Documentation of citronella-based products and derivative products developed by the company.',
                    ],
                    'es' => [
                        'title' => 'Productos a Base de Citronela',
                        'description' => 'Documentación de productos a base de citronela y productos derivados desarrollados por la empresa.',
                    ],
                    'de' => [
                        'title' => 'Produkte auf Citronella-Basis',
                        'description' => 'Dokumentation von Produkten auf Citronella-Basis und Folgeprodukten, die vom Unternehmen entwickelt wurden.',
                    ],
                    'ja' => [
                        'title' => 'シトロネラ由来製品',
                        'description' => '会社が開発したシトロネラ由来製品および派生製品の記録です。',
                    ],
                    'ar' => [
                        'title' => 'منتجات قائمة على السترونيلا',
                        'description' => 'توثيق المنتجات القائمة على السترونيلا والمنتجات المشتقة التي طورتها الشركة.',
                    ],
                ],
            ],
            [
                'title' => 'Kegiatan Agribisnis Perusahaan',
                'image' => 'images/gallery/kegiatan-agribisnis.jpg',
                'description' => 'Dokumentasi kegiatan agribisnis perusahaan dalam pengelolaan bahan baku, produksi, dan pemasaran produk.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'title' => 'Company Agribusiness Activities',
                        'description' => 'Documentation of company agribusiness activities in raw material management, production, and product marketing.',
                    ],
                    'es' => [
                        'title' => 'Actividades de Agronegocios de la Empresa',
                        'description' => 'Documentación de las actividades de agronegocios de la empresa en la gestión de materias primas, producción y comercialización de productos.',
                    ],
                    'de' => [
                        'title' => 'Agrargeschäftsaktivitäten des Unternehmens',
                        'description' => 'Dokumentation der Agrargeschäftsaktivitäten des Unternehmens in Rohstoffmanagement, Produktion und Produktvermarktung.',
                    ],
                    'ja' => [
                        'title' => '会社のアグリビジネス活動',
                        'description' => '原材料管理、生産、製品販売における会社のアグリビジネス活動の記録です。',
                    ],
                    'ar' => [
                        'title' => 'أنشطة الأعمال الزراعية للشركة',
                        'description' => 'توثيق أنشطة الأعمال الزراعية للشركة في إدارة المواد الخام والإنتاج وتسويق المنتجات.',
                    ],
                ],
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(
                ['title' => $gallery['title']],
                $gallery
            );
        }
    }
}