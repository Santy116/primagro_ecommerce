<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_slug' => 'minyak-atsiri',
                'name' => 'Citronella Oil 25 ml',
                'slug' => 'citronella-oil-25-ml',
                'code' => 'PAL-CO-025',
                'description' => 'Minyak sereh wangi atau citronella oil dalam kemasan 25 ml.',
                'specification' => 'Produk berbahan dasar sereh wangi. Cocok digunakan sebagai bahan dasar produk turunan atau kebutuhan aromaterapi.',
                'price' => 25000,
                'size' => '25 ml',
                'unit' => 'botol',
                'main_image' => 'images/products/citronella-oil-25ml.jpg',
                'status' => 'aktif',
                'stock_quantity' => 100,
                'minimum_stock' => 10,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Oil 25 ml',
                        'description' => 'Citronella oil in 25 ml packaging.',
                        'specification' => 'A citronella-based product suitable for derivative products or aromatherapy needs.',
                    ],
                    'es' => [
                        'name' => 'Aceite de Citronela 25 ml',
                        'description' => 'Aceite de citronela en envase de 25 ml.',
                        'specification' => 'Producto a base de citronela adecuado para productos derivados o necesidades de aromaterapia.',
                    ],
                    'de' => [
                        'name' => 'Citronellaöl 25 ml',
                        'description' => 'Citronellaöl in einer 25-ml-Verpackung.',
                        'specification' => 'Ein Produkt auf Citronella-Basis, geeignet für Folgeprodukte oder Aromatherapie.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラオイル 25 ml',
                        'description' => '25 ml容器入りのシトロネラオイルです。',
                        'specification' => 'シトロネラを原料とした製品で、派生製品やアロマセラピー用途に適しています。',
                    ],
                    'ar' => [
                        'name' => 'زيت السترونيلا 25 مل',
                        'description' => 'زيت السترونيلا في عبوة 25 مل.',
                        'specification' => 'منتج قائم على السترونيلا مناسب للمنتجات المشتقة أو احتياجات العلاج العطري.',
                    ],
                ],
            ],
            [
                'category_slug' => 'minyak-atsiri',
                'name' => 'Citronella Oil 250 ml',
                'slug' => 'citronella-oil-250-ml',
                'code' => 'PAL-CO-250',
                'description' => 'Minyak sereh wangi atau citronella oil dalam kemasan 250 ml.',
                'specification' => 'Produk minyak sereh wangi untuk kebutuhan bahan baku, aromaterapi, dan produk turunan.',
                'price' => 150000,
                'size' => '250 ml',
                'unit' => 'botol',
                'main_image' => 'images/products/citronella-oil-250ml.jpg',
                'status' => 'aktif',
                'stock_quantity' => 50,
                'minimum_stock' => 5,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Oil 250 ml',
                        'description' => 'Citronella oil in 250 ml packaging.',
                        'specification' => 'Citronella oil product for raw materials, aromatherapy, and derivative products.',
                    ],
                    'es' => [
                        'name' => 'Aceite de Citronela 250 ml',
                        'description' => 'Aceite de citronela en envase de 250 ml.',
                        'specification' => 'Producto de aceite de citronela para materias primas, aromaterapia y productos derivados.',
                    ],
                    'de' => [
                        'name' => 'Citronellaöl 250 ml',
                        'description' => 'Citronellaöl in einer 250-ml-Verpackung.',
                        'specification' => 'Citronellaöl für Rohstoffe, Aromatherapie und Folgeprodukte.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラオイル 250 ml',
                        'description' => '250 ml容器入りのシトロネラオイルです。',
                        'specification' => '原材料、アロマセラピー、派生製品に使用できるシトロネラオイル製品です。',
                    ],
                    'ar' => [
                        'name' => 'زيت السترونيلا 250 مل',
                        'description' => 'زيت السترونيلا في عبوة 250 مل.',
                        'specification' => 'منتج زيت السترونيلا للاستخدام كمواد خام وللعلاج العطري والمنتجات المشتقة.',
                    ],
                ],
            ],
            [
                'category_slug' => 'minyak-atsiri',
                'name' => 'Citronella Oil 25 kg',
                'slug' => 'citronella-oil-25-kg',
                'code' => 'PAL-CO-25KG',
                'description' => 'Minyak sereh wangi atau citronella oil dalam kemasan besar untuk kebutuhan produksi atau pembelian grosir.',
                'specification' => 'Kemasan besar untuk kebutuhan bisnis, industri, atau pemesanan dalam jumlah besar.',
                'price' => 2500000,
                'size' => '25 kg',
                'unit' => 'drum',
                'main_image' => 'images/products/citronella-oil-25kg.jpg',
                'status' => 'aktif',
                'stock_quantity' => 10,
                'minimum_stock' => 2,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Oil 25 kg',
                        'description' => 'Citronella oil in bulk packaging for production needs or wholesale purchases.',
                        'specification' => 'Bulk packaging for business, industrial, or large-volume order needs.',
                    ],
                    'es' => [
                        'name' => 'Aceite de Citronela 25 kg',
                        'description' => 'Aceite de citronela en envase grande para producción o compras al por mayor.',
                        'specification' => 'Envase grande para necesidades comerciales, industriales o pedidos en gran volumen.',
                    ],
                    'de' => [
                        'name' => 'Citronellaöl 25 kg',
                        'description' => 'Citronellaöl in Großverpackung für Produktionsbedarf oder Großhandelseinkäufe.',
                        'specification' => 'Großverpackung für Geschäfts-, Industrie- oder Großbestellungen.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラオイル 25 kg',
                        'description' => '生産用途または卸売購入向けの大容量シトロネラオイルです。',
                        'specification' => '事業、産業、大量注文向けの大容量包装です。',
                    ],
                    'ar' => [
                        'name' => 'زيت السترونيلا 25 كجم',
                        'description' => 'زيت السترونيلا في عبوة كبيرة لاحتياجات الإنتاج أو الشراء بالجملة.',
                        'specification' => 'عبوة كبيرة للاحتياجات التجارية أو الصناعية أو الطلبات بكميات كبيرة.',
                    ],
                ],
            ],
            [
                'category_slug' => 'aromaterapi-dan-perawatan-personal',
                'name' => 'Minyak Aromaterapi Sereh Wangi',
                'slug' => 'minyak-aromaterapi-sereh-wangi',
                'code' => 'PAL-AROMA-010',
                'description' => 'Minyak aromaterapi berbahan dasar sereh wangi.',
                'specification' => 'Produk turunan sereh wangi untuk kebutuhan aromaterapi dan relaksasi.',
                'price' => 20000,
                'size' => '10 ml',
                'unit' => 'botol',
                'main_image' => 'images/products/minyak-aromaterapi.jpg',
                'status' => 'aktif',
                'stock_quantity' => 120,
                'minimum_stock' => 15,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Aromatherapy Oil',
                        'description' => 'Aromatherapy oil made from citronella.',
                        'specification' => 'A citronella derivative product for aromatherapy and relaxation needs.',
                    ],
                    'es' => [
                        'name' => 'Aceite de Aromaterapia de Citronela',
                        'description' => 'Aceite de aromaterapia elaborado a base de citronela.',
                        'specification' => 'Producto derivado de la citronela para aromaterapia y relajación.',
                    ],
                    'de' => [
                        'name' => 'Citronella-Aromatherapieöl',
                        'description' => 'Aromatherapieöl auf Basis von Citronella.',
                        'specification' => 'Ein Citronella-Folgeprodukt für Aromatherapie und Entspannung.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラ アロマセラピーオイル',
                        'description' => 'シトロネラを原料としたアロマセラピーオイルです。',
                        'specification' => 'アロマセラピーとリラクゼーション向けのシトロネラ派生製品です。',
                    ],
                    'ar' => [
                        'name' => 'زيت السترونيلا للعلاج العطري',
                        'description' => 'زيت عطري مصنوع من السترونيلا.',
                        'specification' => 'منتج مشتق من السترونيلا لاحتياجات العلاج العطري والاسترخاء.',
                    ],
                ],
            ],
            [
                'category_slug' => 'aromaterapi-dan-perawatan-personal',
                'name' => 'Roll On Aromaterapi Sereh Wangi',
                'slug' => 'roll-on-aromaterapi-sereh-wangi',
                'code' => 'PAL-ROLL-010',
                'description' => 'Roll on aromaterapi berbahan dasar sereh wangi.',
                'specification' => 'Produk praktis berbentuk roll on untuk kebutuhan perawatan personal.',
                'price' => 15000,
                'size' => '10 ml',
                'unit' => 'pcs',
                'main_image' => 'images/products/roll-on-aromaterapi.jpg',
                'status' => 'aktif',
                'stock_quantity' => 150,
                'minimum_stock' => 20,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Aromatherapy Roll On',
                        'description' => 'Aromatherapy roll on made from citronella.',
                        'specification' => 'A practical roll-on product for personal care needs.',
                    ],
                    'es' => [
                        'name' => 'Roll On de Aromaterapia de Citronela',
                        'description' => 'Roll on de aromaterapia elaborado a base de citronela.',
                        'specification' => 'Producto práctico en formato roll on para el cuidado personal.',
                    ],
                    'de' => [
                        'name' => 'Citronella-Aromatherapie Roll On',
                        'description' => 'Aromatherapie-Roll-On auf Basis von Citronella.',
                        'specification' => 'Ein praktisches Roll-On-Produkt für die Körperpflege.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラ アロマセラピー ロールオン',
                        'description' => 'シトロネラを原料としたアロマセラピーロールオンです。',
                        'specification' => 'パーソナルケア向けの使いやすいロールオン製品です。',
                    ],
                    'ar' => [
                        'name' => 'رول أون السترونيلا للعلاج العطري',
                        'description' => 'رول أون عطري مصنوع من السترونيلا.',
                        'specification' => 'منتج عملي بشكل رول أون لاحتياجات العناية الشخصية.',
                    ],
                ],
            ],
            [
                'category_slug' => 'perawatan-rumah',
                'name' => 'Pewangi Lantai Sereh Wangi',
                'slug' => 'pewangi-lantai-sereh-wangi',
                'code' => 'PAL-FLOOR-1L',
                'description' => 'Pewangi lantai berbahan dasar sereh wangi.',
                'specification' => 'Produk perawatan rumah dengan aroma sereh wangi.',
                'price' => 30000,
                'size' => '1 liter',
                'unit' => 'botol',
                'main_image' => 'images/products/pewangi-lantai.jpg',
                'status' => 'aktif',
                'stock_quantity' => 80,
                'minimum_stock' => 10,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Floor Fragrance',
                        'description' => 'Floor fragrance made from citronella.',
                        'specification' => 'Home care product with citronella aroma.',
                    ],
                    'es' => [
                        'name' => 'Fragancia para Piso de Citronela',
                        'description' => 'Fragancia para pisos elaborada a base de citronela.',
                        'specification' => 'Producto para el cuidado del hogar con aroma de citronela.',
                    ],
                    'de' => [
                        'name' => 'Citronella-Bodenduft',
                        'description' => 'Bodenduft auf Basis von Citronella.',
                        'specification' => 'Haushaltspflegeprodukt mit Citronella-Aroma.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラ床用芳香剤',
                        'description' => 'シトロネラを原料とした床用芳香剤です。',
                        'specification' => 'シトロネラの香りを持つホームケア製品です。',
                    ],
                    'ar' => [
                        'name' => 'معطر أرضيات بالسترونيلا',
                        'description' => 'معطر أرضيات مصنوع من السترونيلا.',
                        'specification' => 'منتج للعناية بالمنزل برائحة السترونيلا.',
                    ],
                ],
            ],
            [
                'category_slug' => 'perawatan-rumah',
                'name' => 'Pewangi Ruangan Sereh Wangi',
                'slug' => 'pewangi-ruangan-sereh-wangi',
                'code' => 'PAL-ROOM-250',
                'description' => 'Pewangi ruangan berbahan dasar sereh wangi.',
                'specification' => 'Produk pewangi ruangan dengan aroma sereh wangi untuk kebutuhan rumah atau ruangan kerja.',
                'price' => 35000,
                'size' => '250 ml',
                'unit' => 'botol',
                'main_image' => 'images/products/pewangi-ruangan.jpg',
                'status' => 'aktif',
                'stock_quantity' => 75,
                'minimum_stock' => 10,
                'translations' => [
                    'en' => [
                        'name' => 'Citronella Room Fragrance',
                        'description' => 'Room fragrance made from citronella.',
                        'specification' => 'Room fragrance product with citronella aroma for homes or workspaces.',
                    ],
                    'es' => [
                        'name' => 'Fragancia Ambiental de Citronela',
                        'description' => 'Fragancia ambiental elaborada a base de citronela.',
                        'specification' => 'Producto de fragancia para hogares o espacios de trabajo con aroma de citronela.',
                    ],
                    'de' => [
                        'name' => 'Citronella-Raumduft',
                        'description' => 'Raumduft auf Basis von Citronella.',
                        'specification' => 'Raumduftprodukt mit Citronella-Aroma für Wohn- oder Arbeitsräume.',
                    ],
                    'ja' => [
                        'name' => 'シトロネラ室内芳香剤',
                        'description' => 'シトロネラを原料とした室内芳香剤です。',
                        'specification' => '家庭や職場向けのシトロネラの香りを持つ室内芳香製品です。',
                    ],
                    'ar' => [
                        'name' => 'معطر غرف بالسترونيلا',
                        'description' => 'معطر غرف مصنوع من السترونيلا.',
                        'specification' => 'منتج معطر للغرف برائحة السترونيلا للمنازل أو أماكن العمل.',
                    ],
                ],
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('slug', $item['category_slug'])->first();

            if (! $category) {
                continue;
            }

            $product = Product::updateOrCreate(
                ['code' => $item['code']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => $item['description'],
                    'specification' => $item['specification'],
                    'price' => $item['price'],
                    'size' => $item['size'],
                    'unit' => $item['unit'],
                    'main_image' => $item['main_image'],
                    'status' => $item['status'],
                    'translations' => $item['translations'],
                ]
            );

            Stock::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'quantity' => $item['stock_quantity'],
                    'minimum_stock' => $item['minimum_stock'],
                    'updated_by' => null,
                ]
            );
        }
    }
}