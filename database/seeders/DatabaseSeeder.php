<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\GlobalSetting;
use App\Models\NavMenu;
use App\Models\Page;
use App\Models\HomeSection;
use App\Models\HeroStat;
use App\Models\Milestone;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Faq;
use App\Models\AboutSection;
use App\Models\AnalyticsStat;
use App\Models\TranslationCache;
use App\Services\AutoTranslatorService;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@terrawood.co.id'],
            [
                'name' => 'Admin Terrawood',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Global Settings (Default: Bahasa Indonesia)
        $settings = [
            // Header & Navbar
            ['navbar_logo_type', 'header', 'Tipe Logo Navbar (svg / image)', 'image', 'text'],
            ['navbar_logo_image', 'header', 'Upload Logo Navbar (SVG/PNG/WebP)', 'uploads/branding/terrawood-logo.webp', 'image'],
            ['site_favicon', 'header', 'Favicon / Site Icon (Tab Browser)', 'uploads/branding/terrawood-icon.png', 'image'],
            ['navbar_dropdown_enabled', 'header', 'Tampilkan Menu Dropdown Pages', '1', 'boolean'],
            ['navbar_dropdown_label', 'header', 'Label Menu Dropdown', 'Halaman', 'text'],
            ['navbar_cta_text', 'header', 'Teks Tombol CTA Kanan', 'Konsultasi Gratis', 'text'],
            ['navbar_cta_url', 'header', 'URL Tombol CTA Kanan', 'https://wa.me/6281385655949', 'text'],

            // Footer
            ['footer_tagline', 'footer', 'Tagline Utama Footer', 'Mentransformasi interior meninggikan kualitas hidup', 'textarea'],
            ['footer_brand_text', 'footer', 'Teks Besar Bawah Footer', 'Terra', 'text'],
            ['footer_logo_image', 'footer', 'Logo Besar Footer (SVG/WebP)', 'uploads/seed/luzen.svg', 'image'],
            ['footer_show_contact_bar', 'footer', 'Tampilkan Bar Info Kontak & Sosmed di Footer', '0', 'boolean'],
            ['footer_copyright', 'footer', 'Teks Copyright', '© 2026 Terrawood. Hak cipta dilindungi.', 'text'],

            // Company Contact & Socials
            ['company_address', 'contact', 'Alamat Lengkap Perusahaan', 'Jakarta, Indonesia', 'textarea'],
            ['company_email', 'contact', 'Email Resmi', 'hello@terrawood.co.id', 'text'],
            ['company_phone', 'contact', 'Nomor Telepon / WhatsApp', '+62 813-8565-5949', 'text'],
            ['company_hours', 'contact', 'Jam Operasional', 'Senin hingga Jumat, pukul 09.00 hingga 19.00', 'text'],
            ['social_instagram', 'contact', 'URL Instagram', 'https://instagram.com', 'text'],
            ['social_linkedin', 'contact', 'URL LinkedIn', 'https://linkedin.com', 'text'],
            ['social_facebook', 'contact', 'URL Facebook', 'https://facebook.com', 'text'],
            ['social_whatsapp', 'contact', 'URL WhatsApp', 'https://wa.me/6281385655949', 'text'],

            // Email Notification for Contact Us
            ['contact_email_notify', 'contact', 'Aktifkan Notifikasi Email saat Form Masuk', '0', 'boolean'],
            ['contact_admin_email', 'contact', 'Email Admin Penerima Alert Leads', 'admin@terrawood.co.id', 'text'],

            // Floating WhatsApp Badge (Bottom Right)
            ['wa_badge_enabled', 'header', 'Aktifkan Badge WhatsApp Pojok Kanan Bawah', '1', 'boolean'],
            ['wa_badge_text', 'header', 'Teks Badge WhatsApp', 'Hubungi Kami', 'text'],
            ['wa_badge_phone', 'header', 'Nomor WhatsApp Tujuan', '+62 813-8565-5949', 'text'],
            ['wa_badge_message', 'header', 'Pesan Chat Otomatis WA', '', 'text'],
            ['wa_badge_arrow_enabled', 'header', 'Tampilkan Animasi Panah Penunjuk WA', '1', 'boolean'],
        ];

        foreach ($settings as [$key, $group, $label, $val, $type]) {
            GlobalSetting::setVal($key, $val, $group, $label, $type);
        }

        // 3. Navigation Menus (Default: Bahasa Indonesia)
        NavMenu::truncate();
        $menus = [
            // Main Navbar (Identical on Desktop & Mobile)
            ['label' => 'Beranda', 'url' => '/', 'location' => 'navbar', 'css_class' => 'nav_links w-nav-link', 'sort_order' => 1],
            ['label' => 'Tentang Kami', 'url' => '/about', 'location' => 'navbar', 'css_class' => 'nav_links w-nav-link', 'sort_order' => 2],
            ['label' => 'Produk', 'url' => '/projects', 'location' => 'navbar', 'css_class' => 'nav_links w-nav-link', 'sort_order' => 3],
            ['label' => 'Layanan', 'url' => '/services', 'location' => 'navbar', 'css_class' => 'nav_links w-nav-link', 'sort_order' => 4],

            // Dropdown Pages (FAQ, Lokasi, Hubungi Kami, Tentang Kami)
            ['label' => 'FAQ', 'url' => '/faq', 'location' => 'dropdown_col_1', 'css_class' => 'nav_dropdown-link w-dropdown-link', 'sort_order' => 1],
            ['label' => 'Lokasi', 'url' => '/location', 'location' => 'dropdown_col_1', 'css_class' => 'nav_dropdown-link w-dropdown-link', 'sort_order' => 2],
            ['label' => 'Hubungi Kami', 'url' => '/contact', 'location' => 'dropdown_col_1', 'css_class' => 'nav_dropdown-link w-dropdown-link', 'sort_order' => 3],
            ['label' => 'Tentang Kami', 'url' => '/about', 'location' => 'dropdown_col_1', 'css_class' => 'nav_dropdown-link w-dropdown-link', 'sort_order' => 4],

            // Footer Column 1 (Matches Main Navbar)
            ['label' => 'Beranda', 'url' => '/', 'location' => 'footer_col_1', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 1],
            ['label' => 'Tentang Kami', 'url' => '/about', 'location' => 'footer_col_1', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 2],
            ['label' => 'Produk', 'url' => '/projects', 'location' => 'footer_col_1', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 3],
            ['label' => 'Layanan', 'url' => '/services', 'location' => 'footer_col_1', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 4],

            // Footer Column 2 (Matches Pages Dropdown)
            ['label' => 'FAQ', 'url' => '/faq', 'location' => 'footer_col_2', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 1],
            ['label' => 'Lokasi', 'url' => '/location', 'location' => 'footer_col_2', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 2],
            ['label' => 'Hubungi Kami', 'url' => '/contact', 'location' => 'footer_col_2', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 3],
            ['label' => 'Tentang Kami', 'url' => '/about', 'location' => 'footer_col_2', 'css_class' => 'footer_link w-inline-block', 'sort_order' => 4],
        ];

        foreach ($menus as $m) {
            NavMenu::create($m + ['is_active' => true]);
        }

        // 4. Pages (5 Main Pages + SEO + Custom Slugs in Bahasa Indonesia)
        $pages = [
            [
                'page_key' => 'home',
                'slug' => '/',
                'title' => 'Beranda',
                'meta_title' => 'Terrawood — Spesialis Engineering Wood & Desain Interior',
                'meta_description' => 'Terrawood menghadirkan solusi material kayu rekayasa (engineering wood) dan desain interior berkelas dengan presisi tinggi.',
                'og_image' => 'uploads/seed/project-blog-01.webp',
                'wf_page_id' => '68de9f894df3c35c556330e9',
                'navbar_variant' => 'base',
                'footer_variant' => 'base',
                'content_json' => [],
            ],
            [
                'page_key' => 'products',
                'slug' => 'projects',
                'title' => 'Produk Kami',
                'meta_title' => 'Produk & Proyek — Terrawood Engineering Wood',
                'meta_description' => 'Koleksi ini menampilkan beberapa karya terbaik kami. Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama.',
                'og_image' => 'uploads/seed/project-blog-01.webp',
                'wf_page_id' => '68edc24c903f4ba374c99f9e',
                'navbar_variant' => 'base',
                'footer_variant' => 'base',
                'content_json' => [
                    'hero_heading' => 'Koleksi ini menampilkan beberapa karya terbaik kami',
                    'hero_description' => 'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.',
                    'detail_jobs_heading' => 'Panduan ahli dan solusi terbaik untuk setiap tahapan proyek Anda',
                    'detail_jobs_description' => 'Temukan karya unggulan kami yang menampilkan keahlian dan dedikasi di setiap proyek. Biarkan kisah ini menginspirasi langkah Anda berikutnya!',
                    'detail_jobs_button_text' => 'Pelajari Lebih Lanjut',
                    'detail_jobs_button_url' => '/projects',
                ],
            ],
            [
                'page_key' => 'faq',
                'slug' => 'faq',
                'title' => 'FAQ',
                'meta_title' => 'FAQ — Pertanyaan yang Sering Diajukan | Terrawood',
                'meta_description' => 'Jawaban atas Pertanyaan yang Sering Diajukan mengenai produk dan layanan Terrawood.',
                'og_image' => 'uploads/seed/faq-img.avif',
                'wf_page_id' => '68de9f894df3c35c556330e9',
                'navbar_variant' => 'bg-light',
                'footer_variant' => 'base',
                'content_json' => [
                    'section_number' => '01',
                    'section_label' => 'FAQ',
                    'hero_heading' => 'Jawaban atas Pertanyaan yang Sering Diajukan',
                    'hero_description' => 'Semua yang perlu Anda ketahui tentang proses desain, material kayu, estimasi waktu, dan pengerjaan proyek kustom kami.',
                    'side_image' => 'uploads/seed/faq-img.avif',
                ],
            ],
            [
                'page_key' => 'about',
                'slug' => 'about',
                'title' => 'Tentang Kami',
                'meta_title' => 'Tentang Kami — Terrawood Engineering Wood',
                'meta_description' => 'Merancang Ruang, Menghidupkan Suasana. Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama.',
                'og_image' => 'uploads/seed/about-hero.avif',
                'wf_page_id' => '68e7f33028dff88ed3e48f6d',
                'navbar_variant' => 'base',
                'footer_variant' => 'base',
                'content_json' => [],
            ],
            [
                'page_key' => 'contact',
                'slug' => 'contact-v1',
                'title' => 'Hubungi Kami',
                'meta_title' => 'Hubungi Kami — Terrawood Engineering Wood',
                'meta_description' => 'Hubungi kami untuk proyek Anda berikutnya.',
                'og_image' => 'uploads/seed/contact-bg.avif',
                'wf_page_id' => '68edece38fe1bc5e96080a90',
                'navbar_variant' => 'base',
                'footer_variant' => 'no-sticky',
                'content_json' => [
                    'layout_variant' => 'v1',
                    'heading' => 'Hubungi kami untuk proyek Anda berikutnya',
                    'description' => 'Anda dapat menghubungi kami melalui formulir di bawah ini, atau menghubungi kami pada jam kerja, Senin hingga Jumat, pukul 09.00 hingga 19.00. Mari bekerja sama mewujudkan ide Anda!',
                    'show_contact_details' => false,
                    'placeholder_name' => 'Nama lengkap Anda',
                    'placeholder_email' => 'Alamat email',
                    'placeholder_phone' => 'Nomor telepon',
                    'placeholder_message' => 'Informasi proyek',
                    'submit_button_text' => 'Kirim Pesan',
                    'wait_text' => 'Mohon tunggu...',
                    'success_message' => 'Terima kasih! Pesan Anda telah kami terima!',
                    'error_message' => 'Maaf! Terjadi kesalahan saat mengirim formulir.',
                    'location_headline' => 'Jadwalkan pertemuan untuk mewujudkan proyek Anda',
                    'location_description' => 'Kami siap melayani Anda setiap Senin hingga Jumat, pukul 09.00 hingga 19.00, untuk membantu mewujudkan visi ruang Anda. Jangan ragu menghubungi kami dan atur jadwal yang paling sesuai untuk Anda!',
                    'location_btn_text' => 'Jadwalkan Konsultasi',
                    'location_btn_url' => '/contact',
                    'map_image' => 'uploads/seed/map.avif',
                    'districts' => [
                        ['title' => 'Distrik 1', 'address' => '3855 Steve Hill, South Herta, Ohio, 469-602-2510', 'url' => '#'],
                        ['title' => 'Distrik 2', 'address' => '1404 Arielle Lodge, Lake Abbigailfort, Montana, 480-594-2099', 'url' => '#'],
                        ['title' => 'Distrik 3', 'address' => '2534 Bednar Heights, Caseyborough, Maine, 420-324-2199', 'url' => '#'],
                    ],
                ],
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(['page_key' => $p['page_key']], $p);
        }

        // 5. Home Sections (Default: Bahasa Indonesia)
        $homeSections = [
            [
                'section_key' => 'hero',
                'section_number' => '00',
                'section_label' => 'Bagian Hero',
                'title' => 'Kami adalah ahli dalam meningkatkan kualitas ruang hidup',
                'subtitle' => '',
                'description' => 'Tingkatkan proyek desain interior dan arsitektur kayu Anda dengan sentuhan presisi, elegan, dan berkarakter yang dirancang untuk memukau setiap ruang.',
                'button_text' => 'Jadwalkan Konsultasi',
                'button_url' => '/contact/contact-v1',
                'image_1' => 'uploads/seed/terrawood-hero-bg.webp',
                'image_1_caption' => '',
                'image_2' => '',
                'image_2_caption' => '',
                'extra_json' => [],
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'section_key' => 'about_snippet',
                'section_number' => '01',
                'section_label' => 'Tentang Kami',
                'title' => 'Desain penuh makna. Gaya sepenuh hati.',
                'subtitle' => 'Mari ciptakan ruang yang tidak hanya indah—tetapi juga benar-benar mencerminkan diri Anda.',
                'description' => 'Di Terrawood, kami percaya bahwa desain terbaik melampaui sekadar estetika—desain harus menceritakan kisah Anda, mendukung gaya hidup Anda, dan menginspirasi keseharian.',
                'button_text' => '',
                'button_url' => '',
                'image_1' => 'uploads/seed/about-img-01.avif',
                'image_1_caption' => 'Koleksi Terra 001',
                'image_2' => 'uploads/seed/about-img-02.avif',
                'image_2_caption' => 'Koleksi Terra 002',
                'extra_json' => [
                    'right_description' => 'Dengan pengalaman bertahun-tahun dalam interior residensial dan komersial, tim kami memadukan kreativitas dan fungsi untuk menciptakan ruang yang nyaman sekaligus menawan. Dari konsep awal hingga sentuhan akhir, kami mendampingi Anda di setiap langkah.',
                    'image_1_alt' => 'Meja dan kursi kayu dengan pencahayaan alami yang hangat.',
                    'image_2_alt' => 'Ruang modern dengan nuansa kayu hangat dan pencahayaan alami.',
                ],
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'section_key' => 'milestones',
                'section_number' => '02',
                'section_label' => 'Keberhasilan kami',
                'title' => 'Keberhasilan kami didorong oleh inovasi, keunggulan operasional, dan komitmen kuat kepada setiap klien.',
                'subtitle' => '',
                'description' => '',
                'button_text' => '',
                'button_url' => '',
                'image_1' => 'uploads/seed/success-img.avif',
                'image_1_caption' => 'Ruang tamu modern dengan lantai dan furnitur kayu hangat yang elegan.',
                'image_2' => '',
                'image_2_caption' => '',
                'extra_json' => [],
                'is_visible' => true,
                'sort_order' => 3,
            ],
            [
                'section_key' => 'featured_products',
                'section_number' => '03',
                'section_label' => 'Produk',
                'title' => 'Panduan ahli dan solusi terbaik untuk setiap tahapan proyek Anda',
                'subtitle' => '',
                'description' => 'Temukan karya unggulan kami yang menampilkan keahlian dan dedikasi di setiap proyek. Biarkan kisah ini menginspirasi langkah Anda berikutnya!',
                'button_text' => 'Pelajari Lebih Lanjut',
                'button_url' => '/projects',
                'image_1' => '',
                'image_1_caption' => '',
                'image_2' => '',
                'image_2_caption' => '',
                'extra_json' => [],
                'is_visible' => true,
                'sort_order' => 4,
            ],
            [
                'section_key' => 'events',
                'section_number' => '04',
                'section_label' => 'Acara',
                'title' => 'Temukan kegiatan dan pencapaian terbaru kami',
                'subtitle' => '',
                'description' => 'Ikuti terus perkembangan pencapaian dan aktivitas terbaru kami yang menunjukkan dedikasi terhadap pertumbuhan dan kreativitas.',
                'button_text' => '',
                'button_url' => '',
                'image_1' => 'uploads/seed/event-main-img.avif',
                'image_1_caption' => '',
                'image_2' => 'uploads/seed/event-corner-img.avif',
                'image_2_caption' => '',
                'extra_json' => [
                    'items' => [
                        [
                            'number' => '01',
                            'title' => 'Memperkenalkan tujuan baru serta inovasi produk kayu terbaru.',
                            'date' => '15 Sep 2024',
                            'image' => 'uploads/seed/event-01.avif',
                        ],
                        [
                            'number' => '02',
                            'title' => 'Memperkenalkan tujuan baru serta inovasi produk kayu terbaru.',
                            'date' => '15 Sep 2024',
                            'image' => 'uploads/seed/event-02.avif',
                        ],
                    ],
                ],
                'is_visible' => true,
                'sort_order' => 5,
            ],
            [
                'section_key' => 'faqs',
                'section_number' => '05',
                'section_label' => 'FAQ',
                'title' => 'Jawaban atas Pertanyaan yang Sering Diajukan',
                'subtitle' => '',
                'description' => '',
                'button_text' => '',
                'button_url' => '',
                'image_1' => 'uploads/seed/faq-img.avif',
                'image_1_caption' => '',
                'image_2' => '',
                'image_2_caption' => '',
                'extra_json' => [],
                'is_visible' => true,
                'sort_order' => 6,
            ],
            [
                'section_key' => 'bottom_cta',
                'section_number' => '06',
                'section_label' => 'Proyek Kami',
                'title' => 'Ide Anda<br/>keahlian kami',
                'subtitle' => 'Hubungi Kami',
                'description' => 'Mari mulai <br/>pengalaman baru',
                'button_text' => 'Lihat & Jelajahi Layanan Kami',
                'button_url' => '/services',
                'image_1' => 'uploads/seed/contact-bg.avif',
                'image_1_caption' => '',
                'image_2' => '',
                'image_2_caption' => '',
                'extra_json' => [
                    'card2_label' => 'Hubungi Kami',
                    'card2_title' => 'Mari mulai <br/>pengalaman baru',
                    'card2_button_text' => 'Hubungi Kami',
                    'card2_button_url' => '/contact/contact-v1',
                ],
                'is_visible' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($homeSections as $hs) {
            HomeSection::updateOrCreate(['section_key' => $hs['section_key']], $hs);
        }

        // 6. Hero Stats (3 Angka Statistik di Hero Section)
        HeroStat::truncate();
        $heroStats = [
            ['stat_number' => '250', 'stat_label' => 'Proyek Selesai', 'css_class' => '', 'sort_order' => 1, 'is_active' => true],
            ['stat_number' => '90', 'stat_label' => 'Klien Puas', 'css_class' => '', 'sort_order' => 2, 'is_active' => true],
            ['stat_number' => '150', 'stat_label' => 'Tim Ahli', 'css_class' => 'hide-mobile-portrait', 'sort_order' => 3, 'is_active' => true],
        ];
        foreach ($heroStats as $st) {
            HeroStat::create($st);
        }

        // 7. Milestones (Keberhasilan Kami)
        Milestone::truncate();
        $milestones = [
            ['number_value' => '250', 'symbol' => '+', 'description' => 'Kami bangga mendapat kepercayaan dari lebih dari 250 klien.', 'sort_order' => 1, 'is_active' => true],
            ['number_value' => '90', 'symbol' => '+', 'description' => 'Kami telah menyelesaikan lebih dari 50 proyek di berbagai sektor.', 'sort_order' => 2, 'is_active' => true],
            ['number_value' => '500', 'symbol' => '+', 'description' => 'Kami didukung oleh 100 arsitek dan tenaga ahli yang berfokus pada kualitas.', 'sort_order' => 3, 'is_active' => true],
            ['number_value' => '$5.5', 'symbol' => '+', 'description' => 'Kami mengelola berbagai proyek berskala besar dengan keahlian desain terbaik.', 'sort_order' => 4, 'is_active' => true],
        ];
        foreach ($milestones as $ms) {
            Milestone::create($ms);
        }

        // 8. Product Categories & Products (Default: Bahasa Indonesia)
        $catResidential = ProductCategory::updateOrCreate(
            ['slug' => 'residencial'],
            ['name' => 'Residensial', 'sort_order' => 1, 'is_active' => true]
        );
        $catCommercial = ProductCategory::updateOrCreate(
            ['slug' => 'commercial'],
            ['name' => 'Komersial', 'sort_order' => 2, 'is_active' => true]
        );

        $defaultRichText = '<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role="list"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role="list"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>';

        $products = [
            [
                'category_id' => $catResidential->id,
                'title' => 'Desain Kantor Modern',
                'slug' => 'modern-office-design',
                'detail_heading' => 'Kemewahan minimalis dalam ruang kantor modern.',
                'short_description' => 'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.',
                'location_label' => 'Lokasi',
                'location_text' => 'Jakarta, Indonesia',
                'work_type_label' => 'Jenis Pekerjaan:',
                'work_type_text' => 'Residensial',
                'view_link_text' => 'Lihat proyek',
                'full_description' => $defaultRichText,
                'specifications_json' => [
                    ['label' => 'Lokasi', 'value' => 'Jakarta, Indonesia'],
                    ['label' => 'Jenis Pekerjaan:', 'value' => 'Residensial'],
                    ['label' => 'Material', 'value' => 'Kayu Jati Solid & Ek Arsitektural'],
                    ['label' => 'Dimensi', 'value' => 'Modular Kustom Presisi'],
                ],
                'home_card_image' => 'uploads/seed/project-01.webp',
                'featured_image' => 'uploads/seed/project-blog-01.webp',
                'hero_image' => 'uploads/seed/internal-project-hero.webp',
                'overview_image' => 'uploads/seed/overview-img.webp',
                'gallery_images_json' => [
                    'uploads/seed/project-gallery-01.webp',
                    'uploads/seed/project-gallery-02.webp',
                    'uploads/seed/project-gallery-03.webp',
                ],
                'status' => 'published',
                'is_featured_home' => true,
                'sort_order' => 1,
                'meta_title' => 'Desain Kantor Modern — Terrawood Engineering Wood',
                'meta_description' => 'Desain Kantor Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.',
                'og_image' => 'uploads/seed/project-blog-01.webp',
            ],
            [
                'category_id' => $catResidential->id,
                'title' => 'Desain Loteng Modern',
                'slug' => 'modern-loft-design',
                'detail_heading' => 'Kemewahan minimalis dalam hunian loteng modern.',
                'short_description' => 'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.',
                'location_label' => 'Lokasi',
                'location_text' => 'Jakarta, Indonesia',
                'work_type_label' => 'Jenis Pekerjaan:',
                'work_type_text' => 'Residensial',
                'view_link_text' => 'Lihat proyek',
                'full_description' => $defaultRichText,
                'specifications_json' => [
                    ['label' => 'Lokasi', 'value' => 'Jakarta, Indonesia'],
                    ['label' => 'Jenis Pekerjaan:', 'value' => 'Residensial'],
                    ['label' => 'Material', 'value' => 'Walnut Alami & Kuningan Brushed'],
                    ['label' => 'Dimensi', 'value' => '2400 x 1100 x 760 mm'],
                ],
                'home_card_image' => 'uploads/seed/project-02.webp',
                'featured_image' => 'uploads/seed/project-blog-02.webp',
                'hero_image' => 'uploads/seed/internal-project-hero.webp',
                'overview_image' => 'uploads/seed/overview-img.webp',
                'gallery_images_json' => [
                    'uploads/seed/project-gallery-01.webp',
                    'uploads/seed/project-gallery-02.webp',
                    'uploads/seed/project-gallery-03.webp',
                ],
                'status' => 'published',
                'is_featured_home' => true,
                'sort_order' => 2,
                'meta_title' => 'Desain Loteng Modern — Terrawood Engineering Wood',
                'meta_description' => 'Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.',
                'og_image' => 'uploads/seed/project-blog-02.webp',
            ],
            [
                'category_id' => $catResidential->id,
                'title' => 'Desain Loteng Modern',
                'slug' => 'modern-loft-design-2',
                'detail_heading' => 'Kemewahan minimalis dalam hunian loteng modern.',
                'short_description' => 'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.',
                'location_label' => 'Lokasi',
                'location_text' => 'Surabaya, Indonesia',
                'work_type_label' => 'Jenis Pekerjaan:',
                'work_type_text' => 'Residensial',
                'view_link_text' => 'Lihat proyek',
                'full_description' => $defaultRichText,
                'specifications_json' => [
                    ['label' => 'Lokasi', 'value' => 'Surabaya, Indonesia'],
                    ['label' => 'Jenis Pekerjaan:', 'value' => 'Residensial'],
                    ['label' => 'Material', 'value' => 'Kayu Jati Indonesia Kiln-Dried'],
                    ['label' => 'Dimensi', 'value' => '3000 x 1200 x 750 mm'],
                ],
                'home_card_image' => 'uploads/seed/project-03.webp',
                'featured_image' => 'uploads/seed/project-blog-03.webp',
                'hero_image' => 'uploads/seed/internal-project-hero.webp',
                'overview_image' => 'uploads/seed/overview-img.webp',
                'gallery_images_json' => [
                    'uploads/seed/project-gallery-01.webp',
                    'uploads/seed/project-gallery-02.webp',
                    'uploads/seed/project-gallery-03.webp',
                ],
                'status' => 'published',
                'is_featured_home' => true,
                'sort_order' => 3,
                'meta_title' => 'Desain Loteng Modern — Terrawood Engineering Wood',
                'meta_description' => 'Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.',
                'og_image' => 'uploads/seed/project-blog-03.webp',
            ],
            [
                'category_id' => $catResidential->id,
                'title' => 'Desain Loteng Modern',
                'slug' => 'modern-loft-design-3',
                'detail_heading' => 'Kemewahan minimalis dalam hunian loteng modern.',
                'short_description' => 'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.',
                'location_label' => 'Lokasi',
                'location_text' => 'Bali, Indonesia',
                'work_type_label' => 'Jenis Pekerjaan:',
                'work_type_text' => 'Residensial',
                'view_link_text' => 'Lihat proyek',
                'full_description' => $defaultRichText,
                'specifications_json' => [
                    ['label' => 'Lokasi', 'value' => 'Bali, Indonesia'],
                    ['label' => 'Jenis Pekerjaan:', 'value' => 'Residensial'],
                    ['label' => 'Material', 'value' => 'Kayu Ek Putih Buatan Tangan'],
                    ['label' => 'Dimensi', 'value' => 'Ukuran Arsitektural Kustom'],
                ],
                'home_card_image' => 'uploads/seed/project-04.webp',
                'featured_image' => 'uploads/seed/project-blog-04.webp',
                'hero_image' => 'uploads/seed/internal-project-hero.webp',
                'overview_image' => 'uploads/seed/overview-img.webp',
                'gallery_images_json' => [
                    'uploads/seed/project-gallery-01.webp',
                    'uploads/seed/project-gallery-02.webp',
                    'uploads/seed/project-gallery-03.webp',
                ],
                'status' => 'published',
                'is_featured_home' => true,
                'sort_order' => 4,
                'meta_title' => 'Desain Loteng Modern — Terrawood Engineering Wood',
                'meta_description' => 'Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.',
                'og_image' => 'uploads/seed/project-blog-04.webp',
            ],
        ];

        foreach ($products as $prod) {
            Product::updateOrCreate(['slug' => $prod['slug']], $prod);
        }

        // 9. FAQs (Default: Bahasa Indonesia)
        Faq::truncate();
        $defaultAnswer = 'Kami menyediakan layanan menyeluruh yang dirancang untuk memenuhi kebutuhan spesifik Anda. Keahlian kami mencakup desain arsitektural, penyediaan engineering wood, desain interior, manajemen proyek, dan konsultasi. Baik saat Anda memulai proyek baru maupun memperbarui ruang yang ada, tim kami siap memandu setiap tahapannya untuk memastikan hasil terbaik.';
        $faqs = [
            [
                'category' => 'Umum',
                'question' => 'Apakah Anda bekerja sama dengan kontraktor atau pemasok tertentu?',
                'answer' => $defaultAnswer,
                'is_featured_home' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'Umum',
                'question' => 'Apakah Anda melayani pengerjaan proyek di luar kota atau jarak jauh?',
                'answer' => $defaultAnswer,
                'is_featured_home' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'Pembayaran & Proses',
                'question' => 'Bagaimana tahapan dan proses pembayarannya?',
                'answer' => $defaultAnswer,
                'is_featured_home' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'category' => 'Arsitektur & Desain',
                'question' => 'Apakah saya perlu menyewa arsitek tersendiri untuk proyek saya?',
                'answer' => $defaultAnswer,
                'is_featured_home' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];
        foreach ($faqs as $f) {
            Faq::create($f);
        }

        // 10. About Us Dynamic Sections (Default: Bahasa Indonesia)
        $aboutSections = [
            [
                'section_key' => 'about_hero',
                'section_number' => '01',
                'section_label' => 'Hero',
                'title' => 'Merancang Ruang, Menghidupkan Suasana',
                'subtitle' => 'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.',
                'content' => 'Mitra kami',
                'image_primary' => 'uploads/seed/about-hero.avif',
                'image_secondary' => '',
                'extra_json' => [
                    'btn1_text' => 'Jadwalkan Konsultasi',
                    'btn1_url' => '/contact/contact-v1',
                    'btn2_text' => 'Pelajari lebih lanjut',
                    'btn2_url' => '/projects',
                    'partner_logos' => [
                        'uploads/seed/Logo.svg',
                        'uploads/seed/Logo-1.svg',
                        'uploads/seed/Logo-2.svg',
                        'uploads/seed/Logo-3.svg',
                    ],
                ],
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'section_key' => 'about_success',
                'section_number' => '02',
                'section_label' => 'Keberhasilan kami',
                'title' => 'Keberhasilan kami didorong oleh inovasi, keunggulan operasional, dan komitmen kuat kepada setiap klien.',
                'subtitle' => '',
                'content' => '',
                'image_primary' => 'uploads/seed/success-img.avif',
                'image_secondary' => '',
                'extra_json' => [],
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'section_key' => 'about_mission',
                'section_number' => '03',
                'section_label' => 'Misi',
                'title' => 'Tujuan dan komitmen kami',
                'subtitle' => 'Dengan penekanan kuat pada kreativitas dan ketelitian, kami mengubah ide menjadi desain yang tidak hanya inovatif tetapi juga bertahan melampaui waktu.',
                'content' => '',
                'image_primary' => '',
                'image_secondary' => '',
                'extra_json' => [
                    'cards' => [
                        [
                            'icon' => 'uploads/seed/search.svg',
                            'title' => 'Perspektif Inovatif',
                            'description' => 'Menghadirkan desain orisinal ke dalam ruang nyata dengan sentuhan inovatif.',
                        ],
                        [
                            'icon' => 'uploads/seed/customize.svg',
                            'title' => 'Solusi Kustom',
                            'description' => 'Menyesuaikan setiap detail desain dan material agar selaras dengan kebutuhan klien.',
                        ],
                        [
                            'icon' => 'uploads/seed/hammer.svg',
                            'title' => 'Praktik Berkelanjutan',
                            'description' => 'Menerapkan solusi hemat energi dan penggunaan material kayu ramah lingkungan.',
                        ],
                    ],
                ],
                'is_visible' => true,
                'sort_order' => 3,
            ],
            [
                'section_key' => 'about_journey',
                'section_number' => '04',
                'section_label' => 'Perjalanan Kami',
                'title' => 'Kami memulai dengan satu keyakinan sederhana: bahwa desain terbaik bukan hanya soal keindahan — melainkan tentang menciptakan ruang di mana setiap orang merasa nyaman seperti di rumah. Didirikan pada tahun 2019, studio kami terus berkembang menghadirkan kehangatan dan kualitas di setiap ruang.',
                'subtitle' => '',
                'content' => '',
                'image_primary' => '',
                'image_secondary' => '',
                'extra_json' => [
                    'steps' => [
                        [
                            'year' => '2019',
                            'title' => 'Awal Berdiri',
                            'description' => 'Dorongan kreatif kami dimulai untuk merevolusi ruang melalui desain inovatif dan berkelanjutan.',
                        ],
                        [
                            'year' => '2020',
                            'title' => 'Tonggak Pertumbuhan',
                            'description' => 'Kami berkembang dari studio kecil menjadi nama terpercaya dengan berbagai pencapaian penting.',
                        ],
                        [
                            'year' => '2021',
                            'title' => 'Warisan Inovasi',
                            'description' => 'Perjalanan kami ditandai dengan terobosan batas desain dan penciptaan proyek yang menginspirasi.',
                        ],
                        [
                            'year' => '2021',
                            'title' => 'Pendekatan Klien',
                            'description' => 'Berkomitmen penuh mewujudkan visi klien melalui solusi kayu dan interior yang inovatif.',
                        ],
                    ],
                ],
                'is_visible' => true,
                'sort_order' => 4,
            ],
            [
                'section_key' => 'about_team',
                'section_number' => '05',
                'section_label' => 'Tim',
                'title' => 'Kenali Tim Profesional Kami',
                'subtitle' => 'Tim kami terdiri dari para profesional berpengalaman yang menghadirkan keahlian unik, kreativitas, dan dedikasi tinggi pada setiap proyek.',
                'content' => '',
                'image_primary' => '',
                'image_secondary' => '',
                'extra_json' => [
                    'members' => [
                        [
                            'name' => 'Liam Bennet',
                            'role' => 'Arsitektur',
                            'image' => 'uploads/seed/team-member01.webp',
                            'url' => '#',
                        ],
                        [
                            'name' => 'Noah Carter',
                            'role' => 'Arsitektur',
                            'image' => 'uploads/seed/team-member02.webp',
                            'url' => '#',
                        ],
                        [
                            'name' => 'Evan Blake',
                            'role' => 'Arsitektur',
                            'image' => 'uploads/seed/team-member03.webp',
                            'url' => '#',
                        ],
                    ],
                ],
                'is_visible' => true,
                'sort_order' => 5,
            ],
            [
                'section_key' => 'about_faq',
                'section_number' => '06',
                'section_label' => 'FAQ',
                'title' => 'Jawaban atas Pertanyaan yang Sering Diajukan',
                'subtitle' => '',
                'content' => '',
                'image_primary' => 'uploads/seed/faq-img.avif',
                'image_secondary' => '',
                'extra_json' => [],
                'is_visible' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($aboutSections as $as) {
            AboutSection::updateOrCreate(['section_key' => $as['section_key']], $as);
        }

        // 11. Initial 14-Day Traffic & CTA Click Analytics Seed
        $sampleDays = [
            13 => [42, 28, 5, 8],
            12 => [56, 35, 7, 11],
            11 => [49, 31, 6, 9],
            10 => [68, 44, 9, 14],
            9  => [74, 48, 11, 16],
            8  => [61, 39, 8, 12],
            7  => [83, 52, 13, 19],
            6  => [95, 61, 15, 22],
            5  => [88, 57, 12, 18],
            4  => [104, 69, 17, 25],
            3  => [112, 74, 19, 27],
            2  => [98, 64, 14, 21],
            1  => [126, 82, 21, 31],
            0  => [64, 41, 11, 16],
        ];

        foreach ($sampleDays as $daysAgo => [$views, $visitors, $freeCons, $getInTouch]) {
            $dateStr = Carbon::today()->subDays($daysAgo)->toDateString();
            AnalyticsStat::updateOrCreate(
                ['stat_date' => $dateStr],
                [
                    'page_views' => $views,
                    'unique_visitors' => $visitors,
                    'click_free_consultation' => $freeCons,
                    'click_get_in_touch' => $getInTouch,
                    'click_other_cta' => 0,
                ]
            );
        }

        // 12. Seed Built-In ID -> EN Translation Cache for Instant 0ms Switching
        foreach (AutoTranslatorService::builtInDictionary() as $idText => $enText) {
            $trimmed = trim($idText);
            TranslationCache::updateOrCreate(
                ['source_hash' => hash('sha256', $trimmed)],
                [
                    'target_lang' => 'en',
                    'source_text' => $trimmed,
                    'translated_text' => $enText,
                ]
            );
        }
    }
}
