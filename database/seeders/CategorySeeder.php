<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Minyak Atsiri',
                'slug' => 'minyak-atsiri',
                'description' => 'Kategori produk minyak atsiri, termasuk minyak sereh wangi atau citronella oil sebagai produk utama perusahaan.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'name' => 'Essential Oils',
                        'description' => 'A product category for essential oils, including citronella oil as the company’s main product.',
                    ],
                    'es' => [
                        'name' => 'Aceites Esenciales',
                        'description' => 'Categoría de productos de aceites esenciales, incluido el aceite de citronela como producto principal de la empresa.',
                    ],
                    'de' => [
                        'name' => 'Ätherische Öle',
                        'description' => 'Produktkategorie für ätherische Öle, einschließlich Citronellaöl als Hauptprodukt des Unternehmens.',
                    ],
                    'ja' => [
                        'name' => 'エッセンシャルオイル',
                        'description' => 'シトロネラオイルを主要製品として含むエッセンシャルオイルの製品カテゴリです。',
                    ],
                    'ar' => [
                        'name' => 'الزيوت العطرية',
                        'description' => 'فئة منتجات الزيوت العطرية، بما في ذلك زيت السترونيلا كمنتج رئيسي للشركة.',
                    ],
                ],
            ],
            [
                'name' => 'Aromaterapi dan Perawatan Personal',
                'slug' => 'aromaterapi-dan-perawatan-personal',
                'description' => 'Kategori produk berbahan dasar sereh wangi untuk kebutuhan aromaterapi dan perawatan personal.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'name' => 'Aromatherapy and Personal Care',
                        'description' => 'A category of citronella-based products for aromatherapy and personal care needs.',
                    ],
                    'es' => [
                        'name' => 'Aromaterapia y Cuidado Personal',
                        'description' => 'Categoría de productos a base de citronela para aromaterapia y cuidado personal.',
                    ],
                    'de' => [
                        'name' => 'Aromatherapie und Körperpflege',
                        'description' => 'Kategorie von Produkten auf Citronella-Basis für Aromatherapie und Körperpflege.',
                    ],
                    'ja' => [
                        'name' => 'アロマセラピーとパーソナルケア',
                        'description' => 'アロマセラピーとパーソナルケア向けのシトロネラ由来製品カテゴリです。',
                    ],
                    'ar' => [
                        'name' => 'العلاج العطري والعناية الشخصية',
                        'description' => 'فئة من المنتجات القائمة على السترونيلا لاحتياجات العلاج العطري والعناية الشخصية.',
                    ],
                ],
            ],
            [
                'name' => 'Perawatan Rumah',
                'slug' => 'perawatan-rumah',
                'description' => 'Kategori produk berbahan dasar sereh wangi untuk kebutuhan rumah tangga, seperti pewangi lantai dan pewangi ruangan.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'name' => 'Home Care',
                        'description' => 'A category of citronella-based products for household needs, such as floor fragrance and room fragrance.',
                    ],
                    'es' => [
                        'name' => 'Cuidado del Hogar',
                        'description' => 'Categoría de productos a base de citronela para el hogar, como fragancias para pisos y ambientes.',
                    ],
                    'de' => [
                        'name' => 'Haushaltspflege',
                        'description' => 'Kategorie von Produkten auf Citronella-Basis für den Haushalt, wie Boden- und Raumduft.',
                    ],
                    'ja' => [
                        'name' => 'ホームケア',
                        'description' => '床用芳香剤や室内芳香剤など、家庭向けのシトロネラ由来製品カテゴリです。',
                    ],
                    'ar' => [
                        'name' => 'العناية بالمنزل',
                        'description' => 'فئة من المنتجات القائمة على السترونيلا للاستخدام المنزلي، مثل معطر الأرضيات ومعطر الغرف.',
                    ],
                ],
            ],
            [
                'name' => 'Produk Turunan Sereh Wangi',
                'slug' => 'produk-turunan-sereh-wangi',
                'description' => 'Kategori produk olahan lainnya yang dikembangkan dari bahan dasar sereh wangi.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Derivative Products',
                        'description' => 'A category of processed products developed from citronella-based materials.',
                    ],
                    'es' => [
                        'name' => 'Productos Derivados de Citronela',
                        'description' => 'Categoría de productos procesados desarrollados a partir de materiales de citronela.',
                    ],
                    'de' => [
                        'name' => 'Citronella-Folgeprodukte',
                        'description' => 'Kategorie verarbeiteter Produkte, die aus Citronella-Grundstoffen entwickelt wurden.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラ派生製品',
                        'description' => 'シトロネラを原料として開発された加工製品カテゴリです。',
                    ],
                    'ar' => [
                        'name' => 'منتجات مشتقة من السترونيلا',
                        'description' => 'فئة من المنتجات المعالجة المطورة من مواد قائمة على السترونيلا.',
                    ],
                ],
            ],
            [
                'name' => 'Produk Agribisnis',
                'slug' => 'produk-agribisnis',
                'description' => 'Kategori produk hasil pengembangan usaha agribisnis lainnya, seperti hasil kebun dan pertanian.',
                'status' => 'aktif',
                'translations' => [
                    'en' => [
                        'name' => 'Agribusiness Products',
                        'description' => 'A category for other agribusiness development products, such as garden and agricultural products.',
                    ],
                    'es' => [
                        'name' => 'Productos de Agronegocios',
                        'description' => 'Categoría para otros productos de desarrollo agroindustrial, como productos de huerta y agricultura.',
                    ],
                    'de' => [
                        'name' => 'Agrarprodukte',
                        'description' => 'Kategorie für weitere Produkte aus der Agrarentwicklung, wie Garten- und Landwirtschaftsprodukte.',
                    ],
                    'ja' => [
                        'name' => 'アグリビジネス製品',
                        'description' => '農園・農産品など、その他のアグリビジネス開発製品カテゴリです。',
                    ],
                    'ar' => [
                        'name' => 'منتجات الأعمال الزراعية',
                        'description' => 'فئة لمنتجات تطوير الأعمال الزراعية الأخرى، مثل منتجات الحدائق والزراعة.',
                    ],
                ],
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}