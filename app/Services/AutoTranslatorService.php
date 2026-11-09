<?php

namespace App\Services;

use App\Models\TranslationCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class AutoTranslatorService
{
    protected static ?array $memoryCache = null;

    public static function currentLocale(): string
    {
        $loc = session('app_locale', 'id');
        return in_array($loc, ['id', 'en'], true) ? $loc : 'id';
    }

    public static function isEnglish(): bool
    {
        return static::currentLocale() === 'en';
    }

    /**
     * Built-in exact ID -> EN dictionary (maps Indonesian seeded texts 1:1 back to Luzen English)
     * Any text edited or added by Admin in Bahasa Indonesia that is not in this list
     * is automatically translated via Google GTX API and cached in `translation_caches`.
     */
    public static function builtInDictionary(): array
    {
        return [
            // Navigation & Global Settings
            'Beranda' => 'Home',
            'Tentang Kami' => 'About',
            'Tentang' => 'About',
            'Produk' => 'Projects',
            'Produk Kami' => 'Our Product',
            'Layanan' => 'Services',
            'Halaman' => 'Pages',
            'FAQ' => 'FAQs',
            'Lokasi' => 'Location',
            'Hubungi Kami' => 'Contact us',
            'Konsultasi Gratis' => 'Free Consultation',
            'Katalog Kami' => 'Our Catalog',
            'Unduh Katalog' => 'Download Catalog',
            'Unduh' => 'Download',
            'Hubungi via WhatsApp' => 'Get in touch',
            'Mentransformasi interior meninggikan kualitas hidup' => 'Transforming interiors elevating lives',
            'Senin hingga Jumat, pukul 09.00 hingga 19.00' => 'Monday to Friday, from 9:00 AM to 7:00 PM',

            // Common UI & Buttons
            'Semua' => 'All',
            'Jadwalkan Konsultasi' => 'Book a Consultation',
            'Pelajari Lebih Lanjut' => 'Learn More',
            'Pelajari lebih lanjut' => 'Learn more',
            'Lihat proyek' => 'View project',
            'Lihat produk' => 'View project',
            'Petunjuk Arah' => 'Direction',
            'Kirim Pesan' => 'Send a messages',
            'Mohon tunggu...' => 'Please wait...',
            'Terima kasih! Pesan Anda telah kami terima!' => 'Thank you! Your submission has been received!',
            'Maaf! Terjadi kesalahan saat mengirim formulir.' => 'Oops! Something went wrong while submitting the form.',
            'Nama lengkap Anda' => 'Your full name',
            'Alamat email' => 'Email address',
            'Nomor telepon' => 'Phone number',
            'Informasi proyek' => 'Project information',

            // Home Hero & Stats
            'Bagian Hero' => 'Hero Section',
            'Kami adalah ahli dalam meningkatkan kualitas ruang hidup' => 'We are experts elevating lives',
            'Tingkatkan proyek desain interior dan arsitektur kayu Anda dengan sentuhan presisi, elegan, dan berkarakter yang dirancang untuk memukau setiap ruang.' => 'Elevate your interior design projects with a sleek, customizable template built to showcase your creative vision. Perfect for designers who want to captivate clients.',
            'Proyek Selesai' => 'Projects Complete',
            'Klien Puas' => 'Satisfied Clients',
            'Tim Ahli' => 'Expert Team',

            // Home 01 About Snippet
            'Desain penuh makna. Gaya sepenuh hati.' => 'Design with purpose. style with heart.',
            'Mari ciptakan ruang yang tidak hanya indah—tetapi juga benar-benar mencerminkan diri Anda.' => 'Let’s create a space that’s not just beautiful—but beautifully yours.',
            'Di Terrawood, kami percaya bahwa desain terbaik melampaui sekadar estetika—desain harus menceritakan kisah Anda, mendukung gaya hidup Anda, dan menginspirasi keseharian.' => 'At Luzen, we believe that great design goes beyond aesthetics—it should tell your story, support your lifestyle, and inspire daily living',
            'Dengan pengalaman bertahun-tahun dalam interior residensial dan komersial, tim kami memadukan kreativitas dan fungsi untuk menciptakan ruang yang nyaman sekaligus menawan. Dari konsep awal hingga sentuhan akhir, kami mendampingi Anda di setiap langkah.' => 'With years of experience in residential and commercial interiors, our team blends creativity with function to craft spaces that feel as good as they look. From initial concepts to the final styling touches, we’re with you every step of the way.',
            'Koleksi Terra 001' => 'Terra’s 001',
            'Koleksi Terra 002' => 'Terra’s 002',

            // Home 02 Milestones
            'Keberhasilan kami' => 'Our success',
            'Keberhasilan kami didorong oleh inovasi, keunggulan operasional, dan komitmen kuat kepada setiap klien.' => 'Our success is driven by innovation, operational excellence, and a strong commitment to our client.',
            'Kami bangga mendapat kepercayaan dari lebih dari 250 klien.' => 'We’re proud to have the trust of 250 clients.',
            'Kami telah menyelesaikan lebih dari 50 proyek di berbagai sektor.' => 'We have completed over 50 projects in various sectors,',
            'Kami didukung oleh 100 arsitek dan tenaga ahli yang berfokus pada kualitas.' => 'We have 100 architects and engineers focused on quality.',
            'Kami mengelola berbagai proyek berskala besar dengan keahlian desain terbaik.' => 'We manage projects over 3M, showcasing our skill in design.',

            // Home 03 Featured Products
            'Panduan ahli dan solusi terbaik untuk setiap tahapan proyek Anda' => 'Expert guidance and solutions for your project stages',
            'Temukan karya unggulan kami yang menampilkan keahlian dan dedikasi di setiap proyek. Biarkan kisah ini menginspirasi langkah Anda berikutnya!' => 'Discover our featured works showcasing our expertise and passion in every project. Let these stories inspire your next venture!',

            // Home 04 Events
            'Acara' => 'Events',
            'Temukan kegiatan dan pencapaian terbaru kami' => 'Discover our recent events and achievements',
            'Ikuti terus perkembangan pencapaian dan aktivitas terbaru kami yang menunjukkan dedikasi terhadap pertumbuhan dan kreativitas.' => 'Stay updated on milestones and activities. Recent events show our dedication to growth and creativity.',
            'Memperkenalkan tujuan baru serta inovasi produk kayu terbaru.' => 'Present new objectives and new talents.',
            '15 Sep 2024' => 'Sep 15, 2024',

            // Home 05 FAQs
            'Jawaban atas Pertanyaan yang Sering Diajukan' => 'Answers to Your Frequently Asked Questions',
            'Semua yang perlu Anda ketahui tentang proses desain, material kayu, estimasi waktu, dan pengerjaan proyek kustom kami.' => 'Everything you need to know about our design process, materials, timelines, and custom project execution.',

            // Home 06 Bottom CTA
            'Proyek Kami' => 'Our Project',
            'Ide Anda<br/>keahlian kami' => 'Your idea<br/>our expertise',
            'Lihat & Jelajahi Layanan Kami' => 'See Explore Our Services',
            'Mari mulai <br/>pengalaman baru' => 'Let’s begin <br/>in the experience',

            // Products Page & Detail
            'Koleksi ini menampilkan beberapa karya terbaik kami' => 'This collection features some of our best work',
            'Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.' => 'We are passionate about creating inspiring, captivating and long-lasting spaces that adapt.',
            'Residensial' => 'Residencial',
            'Komersial' => 'Commercial',
            'Desain Kantor Modern' => 'Modern Office Design',
            'Kemewahan minimalis dalam ruang kantor modern.' => 'Minimalist luxury in a modern office.',
            'Desain Loteng Modern' => 'Modern Loft Design',
            'Kemewahan minimalis dalam hunian loteng modern.' => 'Minimalist luxury in a modern loft.',
            'Jenis Pekerjaan:' => 'Type of Work:',
            'Dimensi' => 'Dimensions',
            'Kayu Jati Solid & Ek Arsitektural' => 'Solid Teak & Architectural Oak',
            'Modular Kustom Presisi' => 'Custom Modular Fit',
            'Walnut Alami & Kuningan Brushed' => 'Natural Walnut & Brushed Brass',
            'Kayu Jati Indonesia Kiln-Dried' => 'Kiln-Dried Indonesian Teak',
            'Kayu Ek Putih Buatan Tangan' => 'Handcrafted White Oak',
            'Ukuran Arsitektural Kustom' => 'Custom Architectural Fit',
            '<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role="list"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role="list"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>' => '<h6>Overview</h6><p>‍</p><p>The Urban Heights Loft offers a sleek and minimalist living experience, combining industrial aesthetics with modern comforts. Located in the heart of New York City, this loft is designed for urban professionals seeking a functional yet stylish space.</p><p>‍</p><h6>Our Beginning</h6><p>‍</p><ul role="list"><li>Hospitality</li><li>Contemporary</li><li>Industrial</li></ul><p>‍</p><h6>Property</h6><p>‍</p><ul role="list"><li>Open concept layout with modern finishes</li><li>Energy-efficient appliances and smart home integration</li><li>Located near cultural hotspots and transportation</li></ul>',

            // FAQs Items
            'Umum' => 'General',
            'Pembayaran & Proses' => 'Payment & Process',
            'Arsitektur & Desain' => 'Architecture & Design',
            'Apakah Anda bekerja sama dengan kontraktor atau pemasok tertentu?' => 'Do you work with specific contractors or suppliers?',
            'Apakah Anda melayani pengerjaan proyek di luar kota atau jarak jauh?' => 'Do you carry out remote projects?',
            'Bagaimana tahapan dan proses pembayarannya?' => 'What is the payment process?',
            'Apakah saya perlu menyewa arsitek tersendiri untuk proyek saya?' => 'Do I need to hire an architect for my project?',
            'Kami menyediakan layanan menyeluruh yang dirancang untuk memenuhi kebutuhan spesifik Anda. Keahlian kami mencakup desain arsitektural, penyediaan engineering wood, desain interior, manajemen proyek, dan konsultasi. Baik saat Anda memulai proyek baru maupun memperbarui ruang yang ada, tim kami siap memandu setiap tahapannya untuk memastikan hasil terbaik.' => "We offer a comprehensive range of services designed to meet your specific needs. Our expertise includes architectural design, interior design, project management, and consultation. Whether you're starting a new project or enhancing an existing one, our team is here to guide you through every step, ensuring innovative solutions and exceptional results.",

            // About Page Sections
            'Merancang Ruang, Menghidupkan Suasana' => 'Designing Spaces, Bringing to Life',
            'Mitra kami' => 'Our partners',
            'Misi' => 'Mission',
            'Tujuan dan komitmen kami' => 'Our purpose and goal',
            'Dengan penekanan kuat pada kreativitas dan ketelitian, kami mengubah ide menjadi desain yang tidak hanya inovatif tetapi juga bertahan melampaui waktu.' => 'With a strong emphasis on creativity and precision, we transform ideas into designs that are not only innovative but also enduring, ensuring they leave a lasting impact.',
            'Perspektif Inovatif' => 'Innovative Perspective',
            'Menghadirkan desain orisinal ke dalam ruang nyata dengan sentuhan inovatif.' => 'Bringing original designs to life with an innovative touch.',
            'Solusi Kustom' => 'Customize Solution',
            'Menyesuaikan setiap detail desain dan material agar selaras dengan kebutuhan klien.' => "Tailoring designs to perfectly align with the client's needs.",
            'Praktik Berkelanjutan' => 'Sustainable Practices',
            'Menerapkan solusi hemat energi dan penggunaan material kayu ramah lingkungan.' => 'Implementing energy-efficient and environmentally friendly solutions.',
            'Perjalanan Kami' => 'Journey',
            'Kami memulai dengan satu keyakinan sederhana: bahwa desain terbaik bukan hanya soal keindahan — melainkan tentang menciptakan ruang di mana setiap orang merasa nyaman seperti di rumah. Didirikan pada tahun 2019, studio kami terus berkembang menghadirkan kehangatan dan kualitas di setiap ruang.' => "We began with a simple belief: that great design isn't just about beauty — it's about creating spaces where people feel truly at home. Founded in 2019 our studio started as a passion project, transforming small rooms into soulful interiors with warmth, intention, and style.",
            'Awal Berdiri' => 'Our Beginning',
            'Dorongan kreatif kami dimulai untuk merevolusi ruang melalui desain inovatif dan berkelanjutan.' => 'Creative impulse was founded to revolutionize spaces with innovative, sustainable design.',
            'Tonggak Pertumbuhan' => 'Milestone of Growth',
            'Kami berkembang dari studio kecil menjadi nama terpercaya dengan berbagai pencapaian penting.' => 'We have evolved from a small company to a leading name, achieving significant milestones.',
            'Warisan Inovasi' => 'A Legacy of Innovation',
            'Perjalanan kami ditandai dengan terobosan batas desain dan penciptaan proyek yang menginspirasi.' => 'Our story is defined by pushing design boundaries and creating inspiring projects.',
            'Pendekatan Klien' => 'Client Approach',
            'Berkomitmen penuh mewujudkan visi klien melalui solusi kayu dan interior yang inovatif.' => "Committed to realizing our clients' visions with innovative solutions.",
            'Tim' => 'Team',
            'Kenali Tim Profesional Kami' => 'Meet Our Profesional Team',
            'Tim kami terdiri dari para profesional berpengalaman yang menghadirkan keahlian unik, kreativitas, dan dedikasi tinggi pada setiap proyek.' => 'Our team is a diverse group of skilled professionals, each bringing unique expertise, creativity, and dedication to every project we undertake.',
            'Arsitektur' => 'Architecture',

            // Contact & Location Pages
            'Hubungi kami untuk proyek Anda berikutnya' => 'Connect with us for your next project',
            'Anda dapat menghubungi kami melalui formulir di bawah ini, atau menghubungi kami pada jam kerja, Senin hingga Jumat, pukul 09.00 hingga 19.00. Mari bekerja sama mewujudkan ide Anda!' => 'You can contact us through the form below, or give us a call during our office hours, Monday to Friday, from 9:00 AM to 7:00 PM. Let’s work together to bring your ideas to life!',
            'Jadwalkan pertemuan untuk mewujudkan proyek Anda' => 'Schedule an appointment to bring your project',
            'Kami siap melayani Anda setiap Senin hingga Jumat, pukul 09.00 hingga 19.00, untuk membantu mewujudkan visi ruang Anda. Jangan ragu menghubungi kami dan atur jadwal yang paling sesuai untuk Anda!' => 'We’re available Monday to Friday, from 9:00 AM to 7:00 PM, and we’re here to help you bring your vision to life. Don’t hesitate to reach out and set up a time that works best for you!',
            'Distrik 1' => 'District 1',
            'Distrik 2' => 'District 2',
            'Distrik 3' => 'District 3',

            // Wood Materials
            'Pilihan Material' => 'Material Options',
            'Solid Wood' => 'Solid Wood',
            'Veneer' => 'Veneer',
            'Engineering Wood' => 'Engineering Wood',
            'Kayu Jati (Solid Teak)' => 'Solid Teak Wood',
            'Kayu Keras Alami' => 'Natural Hardwood',
            'American Walnut' => 'American Walnut',
            'Kayu Gelap Premium' => 'Premium Dark Wood',
            'White Oak' => 'White Oak',
            'Serat Alami Elegan' => 'Elegant Natural Grain',
            'Kayu Kamper' => 'Camphor Wood',
            'Kerapatan Tinggi Tahan Rayap' => 'High Density Termite Resistant',
            'Kayu Merbau' => 'Merbau Hardwood',
            'Kuat & Kokoh Eksterior' => 'Durable & Solid Exterior Wood',
            'Natural Teak Veneer' => 'Natural Teak Veneer',
            'Serat Jati Alami Pilihan' => 'Selected Natural Teak Grain',
            'Crown Walnut Veneer' => 'Crown Walnut Veneer',
            'Pola Kembang Mewah' => 'Luxury Crown Walnut Figure',
            'White Ash Veneer' => 'White Ash Veneer',
            'Tekstur Terang Modern' => 'Modern Light Grain Texture',
            'Ebony Macassar Veneer' => 'Macassar Ebony Veneer',
            'Garis Eksotis Kontras' => 'Exotic High-Contrast Grain',
            'Smoked Oak Veneer' => 'Smoked Oak Veneer',
            'Nuansa Gelap Kontemporer' => 'Contemporary Dark Smoked Tone',
            'Engineering Core' => 'Engineering Core',
            'Struktur Inti Presisi' => 'Precision Engineered Core',
            'Tubular Particle Board' => 'Tubular Particle Board',
            'Peredam Suara Akustik' => 'Acoustic Sound Dampening Core',
            'LVL Frame Core' => 'LVL Frame Core',
            'Anti-Mulet & Sangat Stabil' => 'Warp-Resistant & Ultra Stable',
            'Moisture Resistant HDF' => 'Moisture Resistant HDF',
            'Tahan Lembab & Rayap' => 'Moisture & Termite Resistant',
            'Honeycomb Core' => 'Honeycomb Core',
            'Ultra Ringan & Kokoh' => 'Ultra-Lightweight & Rigid',

            // Material Modal Preview
            'Standar Mutu' => 'Quality Standard',
            'Ekspor & Arsitektural' => 'Export & Architectural Grade',
            'Aplikasi' => 'Application',
            'Pintu, Kusen & Interior' => 'Doors, Jambs & Interior',
            'Presisi' => 'Precision',
            'High Accuracy Engineering' => 'High Accuracy Engineering',
            'Konsultasi Material Ini' => 'Inquire About This Material',
            'Tutup Preview' => 'Close Preview',
        ];
    }

    /**
     * Translate a single string from Indonesian to English (when locale is 'en').
     */
    public static function text(?string $text): string
    {
        if ($text === null || trim($text) === '') {
            return (string) $text;
        }

        if (!static::isEnglish()) {
            return $text;
        }

        $trimmed = trim($text);

        // Do not translate pure numbers, URLs, emails, paths, or brand names
        if (
            is_numeric($trimmed) ||
            preg_match('/^(https?:\/\/|\/|uploads\/|assets\/|\+?[0-9\-\s()]+$)/i', $trimmed) ||
            filter_var($trimmed, FILTER_VALIDATE_EMAIL) ||
            in_array(strtolower($trimmed), ['terra', 'terrawood', 'terra engineering wood', 'terrawood.co.id'], true)
        ) {
            return $text;
        }

        // 1. Check built-in dictionary first
        $dict = static::builtInDictionary();
        if (isset($dict[$trimmed])) {
            return $dict[$trimmed];
        }

        // 2. Load DB translation cache into memory once per request
        if (static::$memoryCache === null) {
            try {
                static::$memoryCache = TranslationCache::where('target_lang', 'en')
                    ->pluck('translated_text', 'source_hash')
                    ->toArray();
            } catch (\Throwable $e) {
                static::$memoryCache = [];
            }
        }

        $hash = hash('sha256', $trimmed);
        if (isset(static::$memoryCache[$hash])) {
            return static::$memoryCache[$hash];
        }

        // 3. Auto-translate via Google Translate GTX API and cache in DB
        $translated = static::fetchGoogleTranslation($trimmed, 'id', 'en');
        static::$memoryCache[$hash] = $translated;

        try {
            TranslationCache::updateOrCreate(
                ['source_hash' => $hash],
                [
                    'target_lang' => 'en',
                    'source_text' => $trimmed,
                    'translated_text' => $translated,
                ]
            );
        } catch (\Throwable $e) {
            // Ignore DB write errors silently
        }

        return $translated;
    }

    /**
     * Calls Google Translate GTX endpoint via cURL while protecting HTML tags & brand names.
     */
    protected static function fetchGoogleTranslation(string $text, string $from = 'id', string $to = 'en'): string
    {
        try {
            $placeholders = [
                'Terrawood.co.id' => 'Terrawood_co_id',
                'Terrawood' => 'Terrawood',
                'Terra Engineering Wood' => 'Terra Engineering Wood',
            ];
            $prepared = strtr($text, $placeholders);

            $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl='
                . urlencode($from) . '&tl=' . urlencode($to) . '&dt=t&q=' . rawurlencode($prepared);

            $raw = false;
            if (function_exists('curl_init')) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 3,
                    CURLOPT_CONNECTTIMEOUT => 2,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => 0,
                    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ]);
                $raw = curl_exec($ch);
                curl_close($ch);
            }

            if (!$raw) {
                return $text;
            }

            $json = json_decode($raw, true);
            if (!is_array($json) || empty($json[0])) {
                return $text;
            }

            $out = '';
            foreach ($json[0] as $segment) {
                if (!empty($segment[0])) {
                    $out .= $segment[0];
                }
            }

            if ($out === '') {
                return $text;
            }

            $restore = array_flip($placeholders);
            $out = strtr($out, $restore);
            $out = preg_replace('/<\s*br\s*\/?\s*>/i', '<br/>', $out);

            return $out;
        } catch (\Throwable $e) {
            return $text;
        }
    }

    /**
     * Translate an array recursively (skipping non-translatable keys like urls, images, slugs).
     */
    public static function translateArray(array $data): array
    {
        if (!static::isEnglish()) {
            return $data;
        }

        $skipKeys = [
            'id', 'slug', 'url', 'btn_url', 'btn1_url', 'btn2_url', 'card2_button_url',
            'detail_jobs_button_url', 'location_btn_url',
            'image', 'image_1', 'image_2', 'image_primary', 'image_secondary',
            'og_image', 'featured_image', 'home_card_image', 'hero_image', 'overview_image',
            'side_image', 'map_image', 'icon', 'partner_logos', 'gallery_images_json',
            'navbar_logo_type', 'navbar_logo_image', 'footer_logo_image', 'site_favicon',
            'navbar_cta_url', 'wa_badge_phone', 'company_email', 'company_phone',
            'social_instagram', 'social_linkedin', 'social_facebook', 'social_whatsapp',
            'contact_admin_email', 'layout_variant', 'wf_page_id', 'navbar_variant', 'footer_variant',
            'css_class', 'location_key', 'section_key', 'section_number', 'number', 'year',
            'footer_brand_text',
        ];

        foreach ($data as $k => $v) {
            if (is_string($k) && in_array($k, $skipKeys, true)) {
                continue;
            }
            if (is_array($v)) {
                $data[$k] = static::translateArray($v);
            } elseif (is_string($v)) {
                $data[$k] = static::text($v);
            }
        }

        return $data;
    }

    /**
     * Translate an Eloquent model's translatable attributes in place for rendering.
     */
    public static function translateModel(?Model $model): ?Model
    {
        if (!$model || !static::isEnglish()) {
            return $model;
        }

        $translatableColumns = [
            'headline', 'title', 'subtitle', 'content', 'label', 'section_label',
            'button_text', 'meta_title', 'meta_description',
            'stat_label', 'description', 'name',
            'detail_heading', 'short_description',
            'location_label', 'location_text', 'work_type_label', 'work_type_text',
            'view_link_text', 'full_description',
            'image_1_caption', 'image_2_caption',
            'location', 'duration', 'dimension', 'material',
            'description_overview', 'description_execution',
            'category', 'question', 'answer',
        ];

        foreach ($translatableColumns as $col) {
            // WoodMaterial category is an internal identifier (solid_wood, veneer, engineering_wood) - do not translate
            if ($model instanceof \App\Models\WoodMaterial && $col === 'category') {
                continue;
            }

            $attrs = $model->getAttributes();
            if (array_key_exists($col, $attrs) && is_string($model->{$col}) && $model->{$col} !== '') {
                $model->{$col} = static::text($model->{$col});
            }
        }

        // Handle JSON cast columns
        foreach (['extra_json', 'content_json', 'specifications_json'] as $jsonCol) {
            if (!empty($model->{$jsonCol}) && is_array($model->{$jsonCol})) {
                $model->{$jsonCol} = static::translateArray($model->{$jsonCol});
            }
        }

        // Handle loaded relations (like product->category)
        foreach ($model->getRelations() as $relName => $relVal) {
            if ($relVal instanceof Model) {
                static::translateModel($relVal);
            } elseif ($relVal instanceof Collection) {
                $relVal->each(fn($item) => $item instanceof Model ? static::translateModel($item) : null);
            }
        }

        return $model;
    }

    /**
     * Translate all view data passed from FrontendController when locale is 'en'.
     */
    public static function translateViewData(array $viewData): array
    {
        if (!static::isEnglish()) {
            return $viewData;
        }

        foreach ($viewData as $key => $val) {
            if (in_array($key, ['pageSlugs', 'activeCategory', 'activeVariant'], true)) {
                continue;
            }
            if ($val instanceof Model) {
                static::translateModel($val);
            } elseif ($val instanceof Collection) {
                $val->each(function ($item) {
                    if ($item instanceof Model) {
                        static::translateModel($item);
                    } elseif ($item instanceof Collection) {
                        $item->each(fn($sub) => $sub instanceof Model ? static::translateModel($sub) : null);
                    }
                });
            } elseif (is_array($val)) {
                $viewData[$key] = static::translateArray($val);
            }
        }

        return $viewData;
    }
}
