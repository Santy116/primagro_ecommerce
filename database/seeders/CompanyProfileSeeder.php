<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['company_name' => 'PT Primer Agro Lestari'],
            [
                'tagline' => 'Menghasilkan produk pertanian berkualitas',

                'hero_title' => 'Farming With Care',
                'hero_subtitle' => 'PT Primer Agro Lestari menghadirkan produk pertanian berkualitas melalui pengelolaan sereh wangi, proses penyulingan, dan pemasaran produk berbasis agribisnis.',
                'hero_image' => 'images/hero/hero-farming.jpg',

                'about' => 'PT Primer Agro Lestari merupakan perusahaan yang bergerak di bidang agribisnis dengan fokus pada pengelolaan dan pengembangan minyak sereh wangi atau citronella oil beserta produk turunannya. Perusahaan berlokasi di Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Jawa Barat. Kegiatan usaha perusahaan mencakup pengelolaan bahan baku, proses penyulingan, pemasaran produk, serta kerja sama dengan petani lokal dalam pengelolaan bahan baku agar kualitas hasil produksi dapat lebih terjaga dan terkontrol.',

                'vision' => 'Menjadi perusahaan agribisnis yang berkelanjutan, profesional, dan berdaya saing melalui pengelolaan usaha yang berkualitas, inovatif, serta berorientasi pada pengembangan jangka panjang.',

                'mission' => "Menjalankan kegiatan usaha dengan mengedepankan kualitas, konsistensi, dan keberlanjutan operasional perusahaan.\nMenjalin hubungan kerja sama yang baik dengan petani, mitra usaha, dan masyarakat sekitar dalam mendukung keberlangsungan usaha.\nMeningkatkan kualitas pelayanan dan kepercayaan pelanggan melalui pengelolaan usaha yang profesional.\nMelakukan pengelolaan dan pemeliharaan sumber daya secara optimal guna mendukung keberlanjutan perusahaan.\nMengembangkan potensi usaha secara bertahap sesuai dengan kebutuhan pasar dan perkembangan industri agribisnis.\nMenciptakan lingkungan kerja yang mendukung produktivitas, tanggung jawab, dan kerja sama antarbagian dalam perusahaan.",

                'address' => 'Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Jawa Barat',
                'email' => 'marketingprimagro@gmail.com',
                'phone' => '021-30029706',
                'whatsapp' => '02130029706',

                'instagram' => 'https://www.instagram.com/primagro.id/',
                'facebook' => '#',
                'youtube' => '#',
                'map_link' => 'https://www.google.com/maps/search/?api=1&query=Jl.+Sindangsari,+Kecamatan+Cimerak,+Kabupaten+Pangandaran,+Jawa+Barat',

                'logo' => 'images/logo/primagro-logo.png',

                'translations' => [
                    'en' => [
                        'tagline' => 'Producing quality agricultural products',
                        'hero_title' => 'Farming With Care',
                        'hero_subtitle' => 'PT Primer Agro Lestari provides quality agricultural products through citronella grass management, distillation processes, and agribusiness-based product marketing.',
                        'about' => 'PT Primer Agro Lestari is an agribusiness company focusing on the management and development of citronella oil and its derivative products. The company is located on Jl. Sindangsari, Cimerak District, Pangandaran Regency, West Java. Its business activities include raw material management, distillation processes, product marketing, and collaboration with local farmers to maintain and control production quality.',
                        'vision' => 'To become a sustainable, professional, and competitive agribusiness company through quality, innovative, and long-term-oriented business management.',
                        'mission' => "Conduct business activities by prioritizing quality, consistency, and operational sustainability.\nBuild good cooperation with farmers, business partners, and the surrounding community to support business continuity.\nImprove service quality and customer trust through professional business management.\nManage and maintain resources optimally to support company sustainability.\nDevelop business potential gradually according to market needs and agribusiness industry development.\nCreate a work environment that supports productivity, responsibility, and teamwork.",
                    ],
                    'es' => [
                        'tagline' => 'Produciendo productos agrícolas de calidad',
                        'hero_title' => 'Farming With Care',
                        'hero_subtitle' => 'PT Primer Agro Lestari ofrece productos agrícolas de calidad mediante la gestión de citronela, procesos de destilación y comercialización de productos basados en agronegocios.',
                        'about' => 'PT Primer Agro Lestari es una empresa de agronegocios centrada en la gestión y el desarrollo del aceite de citronela y sus productos derivados. La empresa está ubicada en Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Java Occidental. Sus actividades incluyen la gestión de materias primas, procesos de destilación, comercialización de productos y colaboración con agricultores locales para mantener y controlar la calidad de la producción.',
                        'vision' => 'Convertirse en una empresa de agronegocios sostenible, profesional y competitiva mediante una gestión empresarial de calidad, innovadora y orientada al desarrollo a largo plazo.',
                        'mission' => "Realizar actividades empresariales priorizando la calidad, la consistencia y la sostenibilidad operativa.\nEstablecer una buena cooperación con agricultores, socios comerciales y la comunidad local para apoyar la continuidad del negocio.\nMejorar la calidad del servicio y la confianza de los clientes mediante una gestión profesional.\nGestionar y mantener los recursos de manera óptima para apoyar la sostenibilidad de la empresa.\nDesarrollar gradualmente el potencial empresarial según las necesidades del mercado y el desarrollo de la industria agroindustrial.\nCrear un entorno de trabajo que apoye la productividad, la responsabilidad y el trabajo en equipo.",
                    ],
                    'de' => [
                        'tagline' => 'Herstellung hochwertiger landwirtschaftlicher Produkte',
                        'hero_title' => 'Farming With Care',
                        'hero_subtitle' => 'PT Primer Agro Lestari bietet hochwertige landwirtschaftliche Produkte durch die Bewirtschaftung von Zitronellgras, Destillationsprozesse und agrarbasierte Produktvermarktung.',
                        'about' => 'PT Primer Agro Lestari ist ein Agrarunternehmen mit Schwerpunkt auf der Bewirtschaftung und Entwicklung von Citronellaöl und seinen Folgeprodukten. Das Unternehmen befindet sich in Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Westjava. Die Geschäftstätigkeiten umfassen Rohstoffmanagement, Destillation, Produktvermarktung und Zusammenarbeit mit lokalen Landwirten, um die Produktionsqualität zu erhalten und zu kontrollieren.',
                        'vision' => 'Ein nachhaltiges, professionelles und wettbewerbsfähiges Agrarunternehmen durch hochwertige, innovative und langfristig orientierte Unternehmensführung zu werden.',
                        'mission' => "Geschäftsaktivitäten mit Schwerpunkt auf Qualität, Konsistenz und operativer Nachhaltigkeit durchführen.\nEine gute Zusammenarbeit mit Landwirten, Geschäftspartnern und der lokalen Gemeinschaft aufbauen.\nDie Servicequalität und das Vertrauen der Kunden durch professionelle Unternehmensführung verbessern.\nRessourcen optimal verwalten und pflegen, um die Nachhaltigkeit des Unternehmens zu unterstützen.\nDas Geschäftspotenzial schrittweise entsprechend den Marktbedürfnissen und der Entwicklung der Agrarindustrie ausbauen.\nEin Arbeitsumfeld schaffen, das Produktivität, Verantwortung und Zusammenarbeit unterstützt.",
                    ],
                    'ja' => [
                        'tagline' => '高品質な農産品を生産する',
                        'hero_title' => 'Farming With Care',
                        'hero_subtitle' => 'PT Primer Agro Lestariは、シトロネラ草の管理、蒸留工程、アグリビジネスに基づく製品販売を通じて、高品質な農産品を提供しています。',
                        'about' => 'PT Primer Agro Lestariは、シトロネラオイルおよびその派生製品の管理と開発に注力するアグリビジネス企業です。同社は西ジャワ州パンガンダラン県チメラク地区シンダンサリ通りに所在しています。事業活動には、原材料管理、蒸留工程、製品販売、そして生産品質を維持・管理するための地元農家との協力が含まれます。',
                        'vision' => '品質、革新性、長期的発展を重視した事業運営を通じて、持続可能で専門的かつ競争力のあるアグリビジネス企業になること。',
                        'mission' => "品質、一貫性、事業の持続可能性を重視して事業活動を行う。\n農家、事業パートナー、地域社会との良好な協力関係を築く。\n専門的な事業運営を通じてサービス品質と顧客の信頼を高める。\n会社の持続可能性を支えるために資源を最適に管理・維持する。\n市場のニーズとアグリビジネス産業の発展に応じて事業の可能性を段階的に発展させる。\n生産性、責任感、部門間の協力を支える職場環境を作る。",
                    ],
                    'ar' => [
                        'tagline' => 'إنتاج منتجات زراعية عالية الجودة',
                        'hero_title' => 'Farming With Care',
                        'hero_subtitle' => 'تقدم PT Primer Agro Lestari منتجات زراعية عالية الجودة من خلال إدارة نبات السترونيلا وعمليات التقطير وتسويق المنتجات القائمة على الأعمال الزراعية.',
                        'about' => 'PT Primer Agro Lestari هي شركة تعمل في مجال الأعمال الزراعية وتركز على إدارة وتطوير زيت السترونيلا ومنتجاته المشتقة. تقع الشركة في Jl. Sindangsari، Kecamatan Cimerak، Kabupaten Pangandaran، جاوة الغربية. تشمل أنشطتها إدارة المواد الخام وعمليات التقطير وتسويق المنتجات والتعاون مع المزارعين المحليين للحفاظ على جودة الإنتاج ومراقبتها.',
                        'vision' => 'أن تصبح شركة أعمال زراعية مستدامة ومهنية وتنافسية من خلال إدارة أعمال عالية الجودة ومبتكرة وموجهة نحو التطوير طويل المدى.',
                        'mission' => "تنفيذ الأنشطة التجارية مع التركيز على الجودة والاتساق والاستدامة التشغيلية.\nإقامة تعاون جيد مع المزارعين والشركاء التجاريين والمجتمع المحلي لدعم استمرارية الأعمال.\nتحسين جودة الخدمة وثقة العملاء من خلال إدارة أعمال مهنية.\nإدارة الموارد وصيانتها بشكل مثالي لدعم استدامة الشركة.\nتطوير إمكانات الأعمال تدريجياً وفقاً لاحتياجات السوق وتطور صناعة الأعمال الزراعية.\nخلق بيئة عمل تدعم الإنتاجية والمسؤولية والتعاون بين الأقسام.",
                    ],
                ],
            ]
        );
    }
}