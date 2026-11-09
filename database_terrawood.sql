-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_terrawood
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `about_sections`
--

DROP TABLE IF EXISTS `about_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `about_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section_key` varchar(255) NOT NULL,
  `section_number` varchar(255) DEFAULT NULL,
  `section_label` varchar(255) DEFAULT NULL,
  `title` text DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image_primary` varchar(255) DEFAULT NULL,
  `image_secondary` varchar(255) DEFAULT NULL,
  `extra_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_json`)),
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `about_sections_section_key_unique` (`section_key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_sections`
--

LOCK TABLES `about_sections` WRITE;
/*!40000 ALTER TABLE `about_sections` DISABLE KEYS */;
INSERT INTO `about_sections` VALUES (1,'about_hero','01','Hero','Merancang Ruang, Menghidupkan Suasana','Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.','Mitra kami','uploads/seed/about-hero.avif','','{\"btn1_text\":\"Jadwalkan Konsultasi\",\"btn1_url\":\"\\/contact\\/contact-v1\",\"btn2_text\":\"Pelajari lebih lanjut\",\"btn2_url\":\"\\/projects\",\"partner_logos\":[\"uploads\\/seed\\/Logo.svg\",\"uploads\\/seed\\/Logo-1.svg\",\"uploads\\/seed\\/Logo-2.svg\",\"uploads\\/seed\\/Logo-3.svg\"]}',1,1,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(2,'about_success','02','Keberhasilan kami','Keberhasilan kami didorong oleh inovasi, keunggulan operasional, dan komitmen kuat kepada setiap klien.','','','uploads/seed/success-img.avif','','[]',1,2,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(3,'about_mission','03','Misi','Tujuan dan komitmen kami','Dengan penekanan kuat pada kreativitas dan ketelitian, kami mengubah ide menjadi desain yang tidak hanya inovatif tetapi juga bertahan melampaui waktu.','','','','{\"cards\":[{\"icon\":\"uploads\\/seed\\/search.svg\",\"title\":\"Perspektif Inovatif\",\"description\":\"Menghadirkan desain orisinal ke dalam ruang nyata dengan sentuhan inovatif.\"},{\"icon\":\"uploads\\/seed\\/customize.svg\",\"title\":\"Solusi Kustom\",\"description\":\"Menyesuaikan setiap detail desain dan material agar selaras dengan kebutuhan klien.\"},{\"icon\":\"uploads\\/seed\\/hammer.svg\",\"title\":\"Praktik Berkelanjutan\",\"description\":\"Menerapkan solusi hemat energi dan penggunaan material kayu ramah lingkungan.\"}]}',1,3,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(4,'about_journey','04','Perjalanan Kami','Kami memulai dengan satu keyakinan sederhana: bahwa desain terbaik bukan hanya soal keindahan — melainkan tentang menciptakan ruang di mana setiap orang merasa nyaman seperti di rumah. Didirikan pada tahun 2019, studio kami terus berkembang menghadirkan kehangatan dan kualitas di setiap ruang.','','','','','{\"steps\":[{\"year\":\"2019\",\"title\":\"Awal Berdiri\",\"description\":\"Dorongan kreatif kami dimulai untuk merevolusi ruang melalui desain inovatif dan berkelanjutan.\"},{\"year\":\"2020\",\"title\":\"Tonggak Pertumbuhan\",\"description\":\"Kami berkembang dari studio kecil menjadi nama terpercaya dengan berbagai pencapaian penting.\"},{\"year\":\"2021\",\"title\":\"Warisan Inovasi\",\"description\":\"Perjalanan kami ditandai dengan terobosan batas desain dan penciptaan proyek yang menginspirasi.\"},{\"year\":\"2021\",\"title\":\"Pendekatan Klien\",\"description\":\"Berkomitmen penuh mewujudkan visi klien melalui solusi kayu dan interior yang inovatif.\"}]}',1,4,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(5,'about_team','05','Tim','Kenali Tim Profesional Kami','Tim kami terdiri dari para profesional berpengalaman yang menghadirkan keahlian unik, kreativitas, dan dedikasi tinggi pada setiap proyek.','','','','{\"members\":[{\"name\":\"Liam Bennet\",\"role\":\"Arsitektur\",\"image\":\"uploads\\/seed\\/team-member01.webp\",\"url\":\"#\"},{\"name\":\"Noah Carter\",\"role\":\"Arsitektur\",\"image\":\"uploads\\/seed\\/team-member02.webp\",\"url\":\"#\"},{\"name\":\"Evan Blake\",\"role\":\"Arsitektur\",\"image\":\"uploads\\/seed\\/team-member03.webp\",\"url\":\"#\"}]}',1,5,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(6,'about_faq','06','FAQ','Jawaban atas Pertanyaan yang Sering Diajukan','','','uploads/seed/faq-img.avif','','[]',1,6,'2026-11-08 03:15:42','2026-11-08 03:15:42');
/*!40000 ALTER TABLE `about_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `analytics_stats`
--

DROP TABLE IF EXISTS `analytics_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `analytics_stats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stat_date` date NOT NULL,
  `page_views` int(10) unsigned NOT NULL DEFAULT 0,
  `unique_visitors` int(10) unsigned NOT NULL DEFAULT 0,
  `click_free_consultation` int(10) unsigned NOT NULL DEFAULT 0,
  `click_get_in_touch` int(10) unsigned NOT NULL DEFAULT 0,
  `click_other_cta` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `analytics_stats_stat_date_unique` (`stat_date`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `analytics_stats`
--

LOCK TABLES `analytics_stats` WRITE;
/*!40000 ALTER TABLE `analytics_stats` DISABLE KEYS */;
INSERT INTO `analytics_stats` VALUES (1,'2026-10-26',42,28,5,8,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(2,'2026-10-27',56,35,7,11,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(3,'2026-10-28',49,31,6,9,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(4,'2026-10-29',68,44,9,14,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(5,'2026-10-30',74,48,11,16,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(6,'2026-10-31',61,39,8,12,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(7,'2026-11-01',83,52,13,19,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(8,'2026-11-02',95,61,15,22,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(9,'2026-11-03',88,57,12,18,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(10,'2026-11-04',104,69,17,25,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(11,'2026-11-05',112,74,19,27,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(12,'2026-11-06',98,64,14,21,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(13,'2026-11-07',126,82,21,31,0,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(14,'2026-11-08',133,52,11,16,0,'2026-11-08 03:15:42','2026-11-08 10:49:37'),(15,'2026-11-09',24,21,0,0,0,'2026-11-09 01:20:20','2026-11-09 10:50:26');
/*!40000 ALTER TABLE `analytics_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` longtext NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL DEFAULT 'General',
  `question` text NOT NULL,
  `answer` longtext NOT NULL,
  `is_featured_home` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'Umum','Apakah Anda bekerja sama dengan kontraktor atau pemasok tertentu?','Kami menyediakan layanan menyeluruh yang dirancang untuk memenuhi kebutuhan spesifik Anda. Keahlian kami mencakup desain arsitektural, penyediaan engineering wood, desain interior, manajemen proyek, dan konsultasi. Baik saat Anda memulai proyek baru maupun memperbarui ruang yang ada, tim kami siap memandu setiap tahapannya untuk memastikan hasil terbaik.',1,1,1,'2026-11-08 03:35:24','2026-11-08 07:36:40'),(2,'Umum','Apakah Anda melayani pengerjaan proyek di luar kota atau jarak jauh?','Kami menyediakan layanan menyeluruh yang dirancang untuk memenuhi kebutuhan spesifik Anda. Keahlian kami mencakup desain arsitektural, penyediaan engineering wood, desain interior, manajemen proyek, dan konsultasi. Baik saat Anda memulai proyek baru maupun memperbarui ruang yang ada, tim kami siap memandu setiap tahapannya untuk memastikan hasil terbaik.',1,1,2,'2026-11-08 03:35:24','2026-11-08 07:36:40'),(3,'Pembayaran & Proses','Bagaimana tahapan dan proses pembayarannya?','Kami menyediakan layanan menyeluruh yang dirancang untuk memenuhi kebutuhan spesifik Anda. Keahlian kami mencakup desain arsitektural, penyediaan engineering wood, desain interior, manajemen proyek, dan konsultasi. Baik saat Anda memulai proyek baru maupun memperbarui ruang yang ada, tim kami siap memandu setiap tahapannya untuk memastikan hasil terbaik.',1,1,3,'2026-11-08 03:35:24','2026-11-08 07:36:40'),(4,'Penggunaan & Aplikasi Proyek','Apakah pintu Terrawood cocok digunakan untuk proyek berskala besar seperti rumah sakit atau hotel?','Ya, Terrawood menyediakan solusi segmen luas yang fleksibel dan andal. Pintu kami dirancang untuk memenuhi standar berbagai kebutuhan properti, mulai dari sektor komersial seperti hotel, rumah sakit, dan fasilitas pendidikan, hingga hunian pribadi',1,1,4,'2026-11-08 03:35:24','2026-11-08 07:40:03');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `global_settings`
--

DROP TABLE IF EXISTS `global_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `global_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) NOT NULL,
  `group_name` varchar(255) NOT NULL DEFAULT 'general',
  `label` varchar(255) DEFAULT NULL,
  `setting_value` longtext DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `global_settings_setting_key_unique` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `global_settings`
--

LOCK TABLES `global_settings` WRITE;
/*!40000 ALTER TABLE `global_settings` DISABLE KEYS */;
INSERT INTO `global_settings` VALUES (1,'navbar_logo_type','header','Tipe Logo Navbar (svg / image)','image','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(2,'navbar_logo_image','header','Upload Logo Navbar (SVG/PNG/WebP)','uploads/branding/terrawood-logo.webp','image','2026-11-08 03:15:41','2026-11-08 03:15:41'),(3,'site_favicon','header','Favicon / Site Icon (Tab Browser)','uploads/branding/terrawood-icon.png','image','2026-11-08 03:15:41','2026-11-08 03:15:41'),(4,'navbar_dropdown_enabled','header','Tampilkan Menu Dropdown Pages','1','boolean','2026-11-08 03:15:41','2026-11-08 03:15:41'),(5,'navbar_dropdown_label','header','Label Menu Dropdown','Halaman','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(6,'navbar_cta_text','header','Teks Tombol CTA Kanan','Konsultasi Gratis','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(7,'navbar_cta_url','header','URL Tombol CTA Kanan','https://wa.me/6281385655949','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(8,'footer_tagline','footer','Tagline Utama Footer','Solusi pintu engineering berstandar tinggi untuk setiap skala proyek Anda.','textarea','2026-11-08 03:15:41','2026-11-08 08:57:18'),(9,'footer_brand_text','footer','Teks Besar Bawah Footer','Terra','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(10,'footer_logo_image','footer','Logo Besar Footer (SVG/WebP)','uploads/seed/luzen.svg','image','2026-11-08 03:15:41','2026-11-08 03:15:41'),(11,'footer_show_contact_bar','footer','Tampilkan Bar Info Kontak & Sosmed di Footer','0','boolean','2026-11-08 03:15:41','2026-11-08 03:15:41'),(12,'footer_copyright','footer','Teks Copyright','© 2026 Terrawood. Hak cipta dilindungi.','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(13,'company_address','contact','Alamat Lengkap Perusahaan','Jakarta, Indonesia','textarea','2026-11-08 03:15:41','2026-11-08 03:15:41'),(14,'company_email','contact','Email Resmi','hello@terrawood.co.id','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(15,'company_phone','contact','Nomor Telepon / WhatsApp','+62 813-8565-5949','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(16,'company_hours','contact','Jam Operasional','Senin hingga Jumat, pukul 09.00 hingga 19.00','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(17,'social_instagram','contact','URL Instagram','https://instagram.com','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(18,'social_linkedin','contact','URL LinkedIn','https://linkedin.com','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(19,'social_facebook','contact','URL Facebook','https://facebook.com','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(20,'social_whatsapp','contact','URL WhatsApp','https://wa.me/6281385655949','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(21,'contact_email_notify','contact','Aktifkan Notifikasi Email saat Form Masuk','0','boolean','2026-11-08 03:15:41','2026-11-08 03:15:41'),(22,'contact_admin_email','contact','Email Admin Penerima Alert Leads','admin@terrawood.co.id','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(23,'wa_badge_enabled','header','Aktifkan Badge WhatsApp Pojok Kanan Bawah','1','boolean','2026-11-08 03:15:41','2026-11-08 03:15:41'),(24,'wa_badge_text','header','Teks Badge WhatsApp','Hubungi Kami','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(25,'wa_badge_phone','header','Nomor WhatsApp Tujuan','+62 813-8565-5949','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(26,'wa_badge_message','header','Pesan Chat Otomatis WA','','text','2026-11-08 03:15:41','2026-11-08 03:15:41'),(27,'wa_badge_arrow_enabled','header','Tampilkan Animasi Panah Penunjuk WA','1','boolean','2026-11-08 03:15:41','2026-11-08 03:15:41');
/*!40000 ALTER TABLE `global_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hero_stats`
--

DROP TABLE IF EXISTS `hero_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hero_stats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stat_number` varchar(255) NOT NULL,
  `stat_label` varchar(255) NOT NULL,
  `css_class` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hero_stats`
--

LOCK TABLES `hero_stats` WRITE;
/*!40000 ALTER TABLE `hero_stats` DISABLE KEYS */;
INSERT INTO `hero_stats` VALUES (1,'100%','Bahan Berkelanjutan & Ramah Lingkungan','',1,1,'2026-11-08 03:35:24','2026-11-08 04:24:20'),(2,'10+','Pilihan Material Inti','',2,1,'2026-11-08 03:35:24','2026-11-08 04:09:04'),(3,'Custom','Ukuran & Spesifikasi','hide-mobile-portrait',3,1,'2026-11-08 03:35:24','2026-11-08 04:08:33');
/*!40000 ALTER TABLE `hero_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_sections`
--

DROP TABLE IF EXISTS `home_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `home_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section_key` varchar(255) NOT NULL,
  `section_number` varchar(255) DEFAULT NULL,
  `section_label` varchar(255) DEFAULT NULL,
  `title` text DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `image_1` varchar(255) DEFAULT NULL,
  `image_1_caption` varchar(255) DEFAULT NULL,
  `image_2` varchar(255) DEFAULT NULL,
  `image_2_caption` varchar(255) DEFAULT NULL,
  `extra_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_json`)),
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `home_sections_section_key_unique` (`section_key`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_sections`
--

LOCK TABLES `home_sections` WRITE;
/*!40000 ALTER TABLE `home_sections` DISABLE KEYS */;
INSERT INTO `home_sections` VALUES (1,'hero','00','Bagian Hero','Engineered for Stability, Designed for Beauty.','','Menghadirkan solusi pintu kayu (engineered door) berstandar tinggi yang memadukan keteknikan presisi, keindahan desain modern, dan komitmen penuh terhadap kelestarian lingkungan.','Jadwalkan Konsultasi','/contact/contact-v1','uploads/home/1794135237_ixEdp_222.webp','','','','[]',1,1,'2026-11-08 03:15:41','2026-11-08 03:57:28'),(2,'about_snippet','01','Tentang Kami','Design with purpose. Crafted for durability.','Mari wujudkan ruang yang tidak hanya indah secara visual—tetapi juga kokoh dan fungsional untuk jangka panjang.','Di Terra Wood, kami percaya bahwa sebuah pintu melampaui sekadar pembatas ruang—ia harus memberikan rasa aman, menyempurnakan desain arsitektur, dan menghormati kelestarian alam melalui proses produksi yang bertanggung jawab.','','','uploads/home/1794148208_NoDYA_gemini-generated-image-optdx9optdx9optd.webp','Terra\'s 001','uploads/home/1794134985_EiP7I_chatgpt-image-sep-16-2026-09-28-31-pm.webp','Terra\'s 002','{\"right_description\":\"Memadukan keunggulan keteknikan presisi dan desain modern, kami menghadirkan pintu kayu (engineered door) berstandar tinggi untuk kebutuhan hunian pribadi hingga proyek komersial seperti hotel dan rumah sakit. Kami hadir sebagai mitra terpercaya Anda di setiap tahapan proyek.\",\"image_1_alt\":\"Meja dan kursi kayu dengan pencahayaan alami yang hangat.\",\"image_2_alt\":\"Ruang modern dengan nuansa kayu hangat dan pencahayaan alami.\"}',1,2,'2026-11-08 03:15:42','2026-11-08 07:30:08'),(3,'milestones','02','Why Choose Us','Inovasi pintu engineered yang mengedepankan presisi, stabilitas, dan keberlanjutan.','','','','','uploads/home/1794147071_GxTwA_chatgpt-image-sep-16-2026-09-33-40-pm.webp','Ruang tamu modern dengan lantai dan furnitur kayu hangat yang elegan.','','','[]',1,3,'2026-11-08 03:15:42','2026-11-08 07:13:49'),(4,'featured_products','03','Our Collections.','Kualitas material berstandar dan presisi tinggi.','','Pilihan material kayu padat (Solid Wood), lapisan Veneer natural, hingga struktur inti Engineering Core yang ringan namun kokoh.','Pelajari Lebih Lanjut','/projects','','','','','[]',1,4,'2026-11-08 03:15:42','2026-11-08 07:17:41'),(5,'events','04','Structural Details','Built for Long-Term Performance.','','Dirancang dengan struktur internal yang terukur untuk menghasilkan pintu yang kokoh, stabil, dan tetap presisi. Detail konstruksi memperlihatkan bagaimana material dan sistem penguatan bekerja sebagai satu kesatuan.','','','uploads/home/1794148405_PgDcK_gemini-generated-image-lncn3ulncn3ulncn.webp','','uploads/home/1794147585_yxnZp_chatgpt-image-sep-16-2026-09-28-31-pm.webp','','{\"items\":[{\"image\":\"uploads\\/home\\/1794147981_qfi9h_asset-5.webp\",\"number\":\"01\",\"date\":\"-\",\"title\":\"Menggunakan kayu olahan dari sumber yang dikelola secara bertanggung jawab demi keberlanjutan.\"},{\"image\":\"uploads\\/home\\/1794147981_tGJZC_asset-7.webp\",\"number\":\"02\",\"date\":\"-\",\"title\":\"Solusi Segmen Luas. Dipercaya untuk melengkapi standar ketat proyek komersial dan kenyamanan hunian pribadi.\"}]}',1,5,'2026-11-08 03:15:42','2026-11-08 07:33:26'),(6,'faqs','05','FAQ','Pertanyaan Seputar Terrawood.','','','','','uploads/home/1794148447_HljmP_asset-8.webp','','','','[]',1,6,'2026-11-08 03:15:42','2026-11-08 07:36:40'),(7,'bottom_cta','06','Koleksi Produk','Temukan pintu engineering yang tepat untuk kebutuhan Anda.','Hubungi Kami','Mari mulai <br/>pengalaman baru','Lihat & Jelajahi Layanan Kami','/services','uploads/home/1794153320_DBiHz_asset-5.webp','','','','{\"card2_label\":\"Hubungi Kami\",\"card2_title\":\"Punya pertanyaan seputar produk atau butuh penawaran?\",\"card2_button_text\":\"Mari Terhubung\",\"card2_button_url\":\"\\/contact\\/contact-v1\"}',1,7,'2026-11-08 03:15:42','2026-11-08 08:55:20');
/*!40000 ALTER TABLE `home_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2019_12_14_000001_create_personal_access_tokens_table',1),(2,'2026_11_07_000001_create_terrawood_cms_tables',1),(3,'2026_11_08_000002_create_wood_materials_table',2),(4,'2026_11_08_000003_add_category_to_wood_materials_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `milestones`
--

DROP TABLE IF EXISTS `milestones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `milestones` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `headline` varchar(255) DEFAULT NULL,
  `number_value` varchar(255) NOT NULL,
  `symbol` varchar(255) NOT NULL DEFAULT '+',
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `milestones`
--

LOCK TABLES `milestones` WRITE;
/*!40000 ALTER TABLE `milestones` DISABLE KEYS */;
INSERT INTO `milestones` VALUES (1,'Precision & Engineered Quality','Precision & Engineered Quality','','Pemrosesan kayu modern yang meminimalkan risiko mulet, susut, dan retak.',1,1,'2026-11-08 03:35:24','2026-11-08 07:07:49'),(2,'Multi-Sector Solutions','Multi-Sector Solutions','','Spesifikasi standar untuk rumah sakit, fasilitas pendidikan, hotel, hingga hunian.',2,1,'2026-11-08 03:35:24','2026-11-08 07:08:55'),(3,'Eco-Friendly','Eco-Friendly','','Menggunakan sumber kayu olahan dari hutan yang dikelola secara bertanggung jawab.',3,1,'2026-11-08 03:35:24','2026-11-08 07:08:55'),(4,'Customization Ready','Customization Ready','','Bebas tentukan ukuran, jenis finishing, dan detail teknis arsitektur.',4,1,'2026-11-08 03:35:24','2026-11-08 07:08:55');
/*!40000 ALTER TABLE `milestones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nav_menus`
--

DROP TABLE IF EXISTS `nav_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `nav_menus` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL DEFAULT 'navbar',
  `css_class` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nav_menus`
--

LOCK TABLES `nav_menus` WRITE;
/*!40000 ALTER TABLE `nav_menus` DISABLE KEYS */;
INSERT INTO `nav_menus` VALUES (1,'Beranda','/','navbar','nav_links w-nav-link',1,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(2,'Tentang Kami','/about','navbar','nav_links w-nav-link',2,0,'2026-11-08 03:35:24','2026-11-08 10:49:22'),(3,'Produk','/projects','navbar','nav_links w-nav-link',3,0,'2026-11-08 03:35:24','2026-11-08 10:49:26'),(4,'Layanan','/services','navbar','nav_links w-nav-link',4,0,'2026-11-08 03:35:24','2026-11-08 10:49:28'),(5,'FAQ','/faq','dropdown_col_1','nav_dropdown-link w-dropdown-link',1,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(6,'Lokasi','/location','dropdown_col_1','nav_dropdown-link w-dropdown-link',2,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(7,'Hubungi Kami','/contact','dropdown_col_1','nav_dropdown-link w-dropdown-link',3,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(8,'Tentang Kami','/about','dropdown_col_1','nav_dropdown-link w-dropdown-link',4,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(9,'Beranda','/','footer_col_1','footer_link w-inline-block',1,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(10,'Tentang Kami','/about','footer_col_1','footer_link w-inline-block',2,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(11,'Produk','/projects','footer_col_1','footer_link w-inline-block',3,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(12,'Layanan','/services','footer_col_1','footer_link w-inline-block',4,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(13,'FAQ','/faq','footer_col_2','footer_link w-inline-block',1,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(14,'Lokasi','/location','footer_col_2','footer_link w-inline-block',2,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(15,'Hubungi Kami','/contact','footer_col_2','footer_link w-inline-block',3,1,'2026-11-08 03:35:24','2026-11-08 03:35:24'),(16,'Tentang Kami','/about','footer_col_2','footer_link w-inline-block',4,1,'2026-11-08 03:35:24','2026-11-08 03:35:24');
/*!40000 ALTER TABLE `nav_menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page_key` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `wf_page_id` varchar(255) DEFAULT NULL,
  `navbar_variant` varchar(255) NOT NULL DEFAULT 'base',
  `footer_variant` varchar(255) NOT NULL DEFAULT 'base',
  `content_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content_json`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_page_key_unique` (`page_key`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'home','/','Beranda','Terrawood — Spesialis Engineering Wood & Desain Interior','Terrawood menghadirkan solusi material kayu rekayasa (engineering wood) dan desain interior berkelas dengan presisi tinggi.','uploads/seed/project-blog-01.webp','68de9f894df3c35c556330e9','base','base','[]','2026-11-08 03:15:41','2026-11-08 03:15:41'),(2,'products','projects','Produk Kami','Produk & Proyek — Terrawood Engineering Wood','Koleksi ini menampilkan beberapa karya terbaik kami. Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama.','uploads/seed/project-blog-01.webp','68edc24c903f4ba374c99f9e','base','base','{\"hero_heading\":\"Koleksi ini menampilkan beberapa karya terbaik kami\",\"hero_description\":\"Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.\",\"detail_jobs_heading\":\"Panduan ahli dan solusi terbaik untuk setiap tahapan proyek Anda\",\"detail_jobs_description\":\"Temukan karya unggulan kami yang menampilkan keahlian dan dedikasi di setiap proyek. Biarkan kisah ini menginspirasi langkah Anda berikutnya!\",\"detail_jobs_button_text\":\"Pelajari Lebih Lanjut\",\"detail_jobs_button_url\":\"\\/projects\"}','2026-11-08 03:15:41','2026-11-08 03:15:41'),(3,'faq','faq','FAQ','FAQ — Pertanyaan yang Sering Diajukan | Terrawood','Jawaban atas Pertanyaan yang Sering Diajukan mengenai produk dan layanan Terrawood.','uploads/seed/faq-img.avif','68de9f894df3c35c556330e9','bg-light','base','{\"section_number\":\"01\",\"section_label\":\"FAQ\",\"hero_heading\":\"Jawaban atas Pertanyaan yang Sering Diajukan\",\"hero_description\":\"Semua yang perlu Anda ketahui tentang proses desain, material kayu, estimasi waktu, dan pengerjaan proyek kustom kami.\",\"side_image\":\"uploads\\/seed\\/faq-img.avif\"}','2026-11-08 03:15:41','2026-11-08 03:15:41'),(4,'about','about','Tentang Kami','Tentang Kami — Terrawood Engineering Wood','Merancang Ruang, Menghidupkan Suasana. Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama.','uploads/seed/about-hero.avif','68e7f33028dff88ed3e48f6d','base','base','[]','2026-11-08 03:15:41','2026-11-08 03:15:41'),(5,'contact','contact-v1','Hubungi Kami','Hubungi Kami — Terrawood Engineering Wood','Hubungi kami untuk proyek Anda berikutnya.','uploads/seed/contact-bg.avif','68edece38fe1bc5e96080a90','base','no-sticky','{\"layout_variant\":\"v1\",\"heading\":\"Hubungi kami untuk proyek Anda berikutnya\",\"description\":\"Anda dapat menghubungi kami melalui formulir di bawah ini, atau menghubungi kami pada jam kerja, Senin hingga Jumat, pukul 09.00 hingga 19.00. Mari bekerja sama mewujudkan ide Anda!\",\"show_contact_details\":false,\"placeholder_name\":\"Nama lengkap Anda\",\"placeholder_email\":\"Alamat email\",\"placeholder_phone\":\"Nomor telepon\",\"placeholder_message\":\"Informasi proyek\",\"submit_button_text\":\"Kirim Pesan\",\"wait_text\":\"Mohon tunggu...\",\"success_message\":\"Terima kasih! Pesan Anda telah kami terima!\",\"error_message\":\"Maaf! Terjadi kesalahan saat mengirim formulir.\",\"location_headline\":\"Jadwalkan pertemuan untuk mewujudkan proyek Anda\",\"location_description\":\"Kami siap melayani Anda setiap Senin hingga Jumat, pukul 09.00 hingga 19.00, untuk membantu mewujudkan visi ruang Anda. Jangan ragu menghubungi kami dan atur jadwal yang paling sesuai untuk Anda!\",\"location_btn_text\":\"Jadwalkan Konsultasi\",\"location_btn_url\":\"\\/contact\",\"map_image\":\"uploads\\/seed\\/map.avif\",\"districts\":[{\"title\":\"Distrik 1\",\"address\":\"3855 Steve Hill, South Herta, Ohio, 469-602-2510\",\"url\":\"#\"},{\"title\":\"Distrik 2\",\"address\":\"1404 Arielle Lodge, Lake Abbigailfort, Montana, 480-594-2099\",\"url\":\"#\"},{\"title\":\"Distrik 3\",\"address\":\"2534 Bednar Heights, Caseyborough, Maine, 420-324-2199\",\"url\":\"#\"}]}','2026-11-08 03:15:41','2026-11-08 03:15:41');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_categories`
--

LOCK TABLES `product_categories` WRITE;
/*!40000 ALTER TABLE `product_categories` DISABLE KEYS */;
INSERT INTO `product_categories` VALUES (1,'Residensial','residencial',1,1,'2026-11-08 03:15:42','2026-11-08 03:15:42'),(2,'Komersial','commercial',2,1,'2026-11-08 03:15:42','2026-11-08 03:15:42');
/*!40000 ALTER TABLE `product_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `detail_heading` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `location_label` varchar(255) NOT NULL DEFAULT 'Location',
  `location_text` varchar(255) DEFAULT NULL,
  `work_type_label` varchar(255) NOT NULL DEFAULT 'Type of Work:',
  `work_type_text` varchar(255) DEFAULT NULL,
  `view_link_text` varchar(255) NOT NULL DEFAULT 'View project',
  `full_description` longtext DEFAULT NULL,
  `specifications_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications_json`)),
  `home_card_image` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `overview_image` varchar(255) DEFAULT NULL,
  `gallery_images_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images_json`)),
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `is_featured_home` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'Interior Modern','modern-office-design','Kemewahan minimalis dalam ruang kantor modern.','Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.','Lokasi','Jakarta, Indonesia','Jenis Pekerjaan:','Residensial','Lihat proyek','<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role=\"list\"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role=\"list\"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>','[{\"label\":\"Lokasi\",\"value\":\"Jakarta, Indonesia\"},{\"label\":\"Jenis Pekerjaan:\",\"value\":\"Residensial\"},{\"label\":\"Material\",\"value\":\"Kayu Jati Solid & Ek Arsitektural\"},{\"label\":\"Dimensi\",\"value\":\"Modular Kustom Presisi\"}]','uploads/products/1794159695_LUI2C_asset-6.webp','uploads/products/1794159695_tFoZa_asset-5.webp','uploads/seed/internal-project-hero.webp','uploads/seed/overview-img.webp','[\"uploads\\/seed\\/project-gallery-01.webp\",\"uploads\\/seed\\/project-gallery-02.webp\",\"uploads\\/seed\\/project-gallery-03.webp\",\"uploads\\/products\\/gallery\\/1794159695_T55dL_asset-5.webp\",\"uploads\\/products\\/gallery\\/1794159695_PHZM5_asset-6.webp\",\"uploads\\/products\\/gallery\\/1794159695_UGIvw_asset-7.webp\"]','published',1,1,'Desain Kantor Modern — Terrawood Engineering Wood','Desain Kantor Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','uploads/seed/project-blog-01.webp','2026-11-08 03:15:42','2026-11-08 10:42:08'),(2,1,'Kantor Modern','modern-loft-design','Kemewahan minimalis dalam hunian loteng modern.','Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.','Lokasi','Jakarta, Indonesia','Jenis Pekerjaan:','Residensial','Lihat proyek','<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role=\"list\"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role=\"list\"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>','[{\"label\":\"Lokasi\",\"value\":\"Jakarta, Indonesia\"},{\"label\":\"Jenis Pekerjaan:\",\"value\":\"Residensial\"},{\"label\":\"Material\",\"value\":\"Walnut Alami & Kuningan Brushed\"},{\"label\":\"Dimensi\",\"value\":\"2400 x 1100 x 760 mm\"}]','uploads/products/1794159960_4gEau_asset-8.webp','uploads/products/1794159825_HamNQ_asset-8.webp','uploads/products/1794159960_BNkRt_asset-8.webp','uploads/seed/overview-img.webp','[]','published',1,2,'Desain Loteng Modern — Terrawood Engineering Wood','Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','uploads/seed/project-blog-02.webp','2026-11-08 03:15:42','2026-11-08 10:46:00'),(3,1,'Pintu Rumah Sakit','modern-loft-design-2','Kemewahan minimalis dalam hunian loteng modern.','Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.','Lokasi','Surabaya, Indonesia','Jenis Pekerjaan:','Residensial','Lihat proyek','<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role=\"list\"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role=\"list\"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>','[{\"label\":\"Lokasi\",\"value\":\"Surabaya, Indonesia\"},{\"label\":\"Jenis Pekerjaan:\",\"value\":\"Residensial\"},{\"label\":\"Material\",\"value\":\"Kayu Jati Indonesia Kiln-Dried\"},{\"label\":\"Dimensi\",\"value\":\"3000 x 1200 x 750 mm\"}]','uploads/products/1794159992_Cnne7_asset-9.webp','uploads/products/1794159846_b0Yu3_asset-9.webp','uploads/products/1794159992_dtq2H_asset-9.webp','uploads/seed/overview-img.webp','[\"uploads\\/seed\\/project-gallery-01.webp\",\"uploads\\/seed\\/project-gallery-02.webp\",\"uploads\\/seed\\/project-gallery-03.webp\",\"uploads\\/products\\/gallery\\/1794159992_Kh4W8_asset-9.webp\"]','published',1,3,'Desain Loteng Modern — Terrawood Engineering Wood','Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','uploads/seed/project-blog-03.webp','2026-11-08 03:15:42','2026-11-08 10:46:32'),(4,1,'Pintu hotel','modern-loft-design-3','Kemewahan minimalis dalam hunian loteng modern.','Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.','Lokasi','Bali, Indonesia','Jenis Pekerjaan:','Residensial','Lihat proyek','<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role=\"list\"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role=\"list\"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>','[{\"label\":\"Lokasi\",\"value\":\"Bali, Indonesia\"},{\"label\":\"Jenis Pekerjaan:\",\"value\":\"Residensial\"},{\"label\":\"Material\",\"value\":\"Kayu Ek Putih Buatan Tangan\"},{\"label\":\"Dimensi\",\"value\":\"Ukuran Arsitektural Kustom\"}]','uploads/products/1794160035_T5K15_asset-10.webp','uploads/products/1794159870_fErUL_asset-6.webp','uploads/seed/internal-project-hero.webp','uploads/seed/overview-img.webp','[\"uploads\\/seed\\/project-gallery-01.webp\",\"uploads\\/seed\\/project-gallery-02.webp\",\"uploads\\/seed\\/project-gallery-03.webp\",\"uploads\\/products\\/gallery\\/1794160014_TtRyz_asset-10.webp\"]','published',1,4,'Desain Loteng Modern — Terrawood Engineering Wood','Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','uploads/seed/project-blog-04.webp','2026-11-08 03:15:42','2026-11-08 10:47:15');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `translation_caches`
--

DROP TABLE IF EXISTS `translation_caches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `translation_caches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `source_hash` varchar(64) NOT NULL,
  `target_lang` varchar(10) NOT NULL DEFAULT 'en',
  `source_text` longtext NOT NULL,
  `translated_text` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `translation_caches_source_hash_unique` (`source_hash`)
) ENGINE=InnoDB AUTO_INCREMENT=222 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `translation_caches`
--

LOCK TABLES `translation_caches` WRITE;
/*!40000 ALTER TABLE `translation_caches` DISABLE KEYS */;
INSERT INTO `translation_caches` VALUES (1,'3ae9eabbf4996c1406ea2df4d3751bcffe4c209257ad1f85c2bee1119c170c45','en','Beranda','Home','2026-11-08 03:15:42','2026-11-08 03:15:42'),(2,'83a49068a911c58b56397fb4f3756841d1969c9a7f37688c8db647dc1f2391d5','en','Tentang Kami','About','2026-11-08 03:15:42','2026-11-08 03:15:42'),(3,'6fc30298c3a1e3452643ad32c54ec18c8f12954835286272dbdbeb62e5cf887c','en','Tentang','About','2026-11-08 03:15:42','2026-11-08 03:15:42'),(4,'93822a46a1cc25a2055582e0887d27c7aaee44211005d297c9a628bad1e2818b','en','Produk','Projects','2026-11-08 03:15:42','2026-11-08 03:15:42'),(5,'e889a67412a047e118da3972f0a8b40a4cee2b1781c8beb081bd24551f6c44c1','en','Produk Kami','Our Product','2026-11-08 03:15:42','2026-11-08 03:15:42'),(6,'3a25a35c57db871f607202065afad0cdd6e952d296971203174fea6e595a376c','en','Layanan','Services','2026-11-08 03:15:42','2026-11-08 03:15:42'),(7,'054a692833725d01b4e1a6473e83083327f6bb84bd7eadeead2505c32b88448a','en','Halaman','Pages','2026-11-08 03:15:42','2026-11-08 03:15:42'),(8,'dbc468a14b601d5d9240aeb72b9fcd2f8aed2f4e30932876edf8d16ec313846b','en','FAQ','FAQs','2026-11-08 03:15:42','2026-11-08 03:15:42'),(9,'31cd96413c32049db0dd1a1a659ae13fc3e5fd2ea1b08dbd2b9eaf6f299a404c','en','Lokasi','Location','2026-11-08 03:15:42','2026-11-08 03:15:42'),(10,'69c5cf6673c16a4594168ab751a9681e8cf60af17f6f23121a98066bec0c05e2','en','Hubungi Kami','Contact us','2026-11-08 03:15:42','2026-11-08 03:15:42'),(11,'37e7e76d882daa43524a5f94a512171c54f413608e793f21ce5c009bba30429e','en','Konsultasi Gratis','Free Consultation','2026-11-08 03:15:42','2026-11-08 03:15:42'),(12,'3d7cd236b2487c13783c64b8daf49bf5815820202ea2e73195d2afed0d6b10eb','en','Hubungi via WhatsApp','Get in touch','2026-11-08 03:15:42','2026-11-08 03:15:42'),(13,'2d4d58b6691f22758a7afa4173b6c5715bd78168674981121370a7840cbd34c4','en','Mentransformasi interior meninggikan kualitas hidup','Transforming interiors elevating lives','2026-11-08 03:15:42','2026-11-08 03:15:42'),(14,'731b281db3808df0f3070926f9874c9982cb84d9780ac62af32ce5131eb86ae0','en','Senin hingga Jumat, pukul 09.00 hingga 19.00','Monday to Friday, from 9:00 AM to 7:00 PM','2026-11-08 03:15:42','2026-11-08 03:15:42'),(15,'72c349094479caae1c6587669df23f6bf63527a7957773a16c548af8e3f21391','en','Semua','All','2026-11-08 03:15:42','2026-11-08 03:15:42'),(16,'81a72f1ee7fb12ac98e8a810b1fc5ecf5f1c20c9c61c348b24699685329abc36','en','Jadwalkan Konsultasi','Book a Consultation','2026-11-08 03:15:42','2026-11-08 03:15:42'),(17,'6db0d9bc9a75c4bb64591cb550560996cf37ad3ea04a3f8c8ee1823188870d96','en','Pelajari Lebih Lanjut','Learn More','2026-11-08 03:15:42','2026-11-08 03:15:42'),(18,'f68e15257f59c63e3ec74405eead722abff6dc2cc071003e64270b424500373c','en','Pelajari lebih lanjut','Learn more','2026-11-08 03:15:42','2026-11-08 03:15:42'),(19,'602b251a724efe99b28b7b1f0038029456c38ded998f0c6a740e01a0fe8277f2','en','Lihat proyek','View project','2026-11-08 03:15:42','2026-11-08 03:15:42'),(20,'4c69b2162c02060d368d12bfb31c2710230d37049d4d146d2b438a7dc1d7ea51','en','Lihat produk','View project','2026-11-08 03:15:42','2026-11-08 03:15:42'),(21,'0db082af4a2c574571116678955af572242edef492094c0f269e98f4cdf8ebdc','en','Petunjuk Arah','Direction','2026-11-08 03:15:42','2026-11-08 03:15:42'),(22,'fda5a4a1f3cd08d7b80d7c6f8b8e694c285cc1c58f823d445157860bbf554240','en','Kirim Pesan','Send a messages','2026-11-08 03:15:42','2026-11-08 03:15:42'),(23,'01eed883650df4281c331839ce7810830d03cb67ba2273cb9cf004f5af08206f','en','Mohon tunggu...','Please wait...','2026-11-08 03:15:42','2026-11-08 03:15:42'),(24,'95a39994c37fce93d5dbae99a9fd307c75beb991745dcf6a7e2c3b442d073725','en','Terima kasih! Pesan Anda telah kami terima!','Thank you! Your submission has been received!','2026-11-08 03:15:42','2026-11-08 03:15:42'),(25,'1f0336a4383376bd4f2846ee242ea439ce457d88e0b2bbed5f3363903ca96bfb','en','Maaf! Terjadi kesalahan saat mengirim formulir.','Oops! Something went wrong while submitting the form.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(26,'42c61cb820309a1de4526cd436ef6b7ce76f1188a15531ec206bb94a9bfef1a4','en','Nama lengkap Anda','Your full name','2026-11-08 03:15:42','2026-11-08 03:15:42'),(27,'e0d95ae6919e5b48b223bd522ba5b15d2a0e25bd3d3e4d924279d6a5708ab41d','en','Alamat email','Email address','2026-11-08 03:15:42','2026-11-08 03:15:42'),(28,'9c1ea6b7f94b42fac00627ad1c9e2ad5eeba53104680a1dd1c84ff396a9a7baf','en','Nomor telepon','Phone number','2026-11-08 03:15:42','2026-11-08 03:15:42'),(29,'9a75b654dd1c5e9113ad079291d99630ddf29af76395c1febaa629a718b5b254','en','Informasi proyek','Project information','2026-11-08 03:15:42','2026-11-08 03:15:42'),(30,'f17ae24f882688892e999305eea4c6668b4756a14c8a7fbe1dacc747c38f8006','en','Bagian Hero','Hero Section','2026-11-08 03:15:42','2026-11-08 03:15:42'),(31,'7b128380afb78ca522dcba78ce1d663d3106f4a38929ae607e8dc54b83c935cf','en','Kami adalah ahli dalam meningkatkan kualitas ruang hidup','We are experts elevating lives','2026-11-08 03:15:42','2026-11-08 03:15:42'),(32,'40a010478d9b609293b7277752d3c1f559f002e7a72b22372b961bf3effc2de6','en','Tingkatkan proyek desain interior dan arsitektur kayu Anda dengan sentuhan presisi, elegan, dan berkarakter yang dirancang untuk memukau setiap ruang.','Elevate your interior design projects with a sleek, customizable template built to showcase your creative vision. Perfect for designers who want to captivate clients.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(33,'a9a281ff33ffcd7a1bc1844e0351543039dbc1453df833d881c4928fc419daa5','en','Proyek Selesai','Projects Complete','2026-11-08 03:15:42','2026-11-08 03:15:42'),(34,'050b589424066fcd19d4533e72008017ecb655b81dd7ecedde0bce0cfdaf008c','en','Klien Puas','Satisfied Clients','2026-11-08 03:15:42','2026-11-08 03:15:42'),(35,'ee048dfd6ca23bf607cd74bd69be8a4f87a250739615a810d10106616d23dc3c','en','Tim Ahli','Expert Team','2026-11-08 03:15:42','2026-11-08 03:15:42'),(36,'b736ecdff0923e5989c3ba3f11d47ce2e9c44a20572bbf68f477ec3c9a6314ab','en','Desain penuh makna. Gaya sepenuh hati.','Design with purpose. style with heart.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(37,'3f8f78fba8d139f319f50eea63a4abb32b53559cb8d1afbd4d9188727037b61e','en','Mari ciptakan ruang yang tidak hanya indah—tetapi juga benar-benar mencerminkan diri Anda.','Let’s create a space that’s not just beautiful—but beautifully yours.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(38,'6d2e59aefde08c23177c8fb237e5a11f6f62b1b607f4e4bdee434d18ef45ca0a','en','Di Terrawood, kami percaya bahwa desain terbaik melampaui sekadar estetika—desain harus menceritakan kisah Anda, mendukung gaya hidup Anda, dan menginspirasi keseharian.','At Luzen, we believe that great design goes beyond aesthetics—it should tell your story, support your lifestyle, and inspire daily living','2026-11-08 03:15:42','2026-11-08 03:15:42'),(39,'3c3b3cd6f321a8ac4b7ac8b9f8ab370408d25567532281da6fc085dc142b3f30','en','Dengan pengalaman bertahun-tahun dalam interior residensial dan komersial, tim kami memadukan kreativitas dan fungsi untuk menciptakan ruang yang nyaman sekaligus menawan. Dari konsep awal hingga sentuhan akhir, kami mendampingi Anda di setiap langkah.','With years of experience in residential and commercial interiors, our team blends creativity with function to craft spaces that feel as good as they look. From initial concepts to the final styling touches, we’re with you every step of the way.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(40,'aa9ab3e1cca589eaa7e446c34d2c4c777b68741b8fc898856ef1ed2d7c8657bb','en','Koleksi Terra 001','Terra’s 001','2026-11-08 03:15:42','2026-11-08 03:15:42'),(41,'bbf7a2b66c9887891bdf1fe3799619b0f536fff72a6e09ea0e1a280265286897','en','Koleksi Terra 002','Terra’s 002','2026-11-08 03:15:42','2026-11-08 03:15:42'),(42,'016dc13890e4f2b26cfc5585bf06dc4a3e05f0b667e5f9e5a5c3c859658d59b3','en','Keberhasilan kami','Our success','2026-11-08 03:15:42','2026-11-08 03:15:42'),(43,'47a62170fb6e543af82e8218261933707cdc02da9276d87dea861dde57e23cf9','en','Keberhasilan kami didorong oleh inovasi, keunggulan operasional, dan komitmen kuat kepada setiap klien.','Our success is driven by innovation, operational excellence, and a strong commitment to our client.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(44,'d686e51decfe55ae692622bb3fb8f647d2bbe492f979ab46df3e5d621a3cca3a','en','Kami bangga mendapat kepercayaan dari lebih dari 250 klien.','We’re proud to have the trust of 250 clients.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(45,'cdc36b8794b205078964def536a4f57f5218267ea2fc7dec4445da6b9856b342','en','Kami telah menyelesaikan lebih dari 50 proyek di berbagai sektor.','We have completed over 50 projects in various sectors,','2026-11-08 03:15:42','2026-11-08 03:15:42'),(46,'3e3d7dd58570dc7f152daad3b6e8930309bf106791f441e96e91807c32090a46','en','Kami didukung oleh 100 arsitek dan tenaga ahli yang berfokus pada kualitas.','We have 100 architects and engineers focused on quality.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(47,'c80f63bfe4ae95eedc80f622bede9b180a52cf4553423b02a438b6624807d55c','en','Kami mengelola berbagai proyek berskala besar dengan keahlian desain terbaik.','We manage projects over 3M, showcasing our skill in design.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(48,'e57e2a8c000064af585b78e84507b9b610b008ebda523481ea03e266f03548fa','en','Panduan ahli dan solusi terbaik untuk setiap tahapan proyek Anda','Expert guidance and solutions for your project stages','2026-11-08 03:15:42','2026-11-08 03:15:42'),(49,'34e40426157a55ca61a2cfd0c28ddf22a53af455a11d89503d84aec5fb6c451e','en','Temukan karya unggulan kami yang menampilkan keahlian dan dedikasi di setiap proyek. Biarkan kisah ini menginspirasi langkah Anda berikutnya!','Discover our featured works showcasing our expertise and passion in every project. Let these stories inspire your next venture!','2026-11-08 03:15:42','2026-11-08 03:15:42'),(50,'8fa94e42f5a8b93b820600e8c8ad24020e1bba76b5fba54d3228912710db6eca','en','Acara','Events','2026-11-08 03:15:42','2026-11-08 03:15:42'),(51,'238ec8563e4fc8342fb2e7ecbd3cf7bc274a830238fba6fb37724489b28feb2a','en','Temukan kegiatan dan pencapaian terbaru kami','Discover our recent events and achievements','2026-11-08 03:15:42','2026-11-08 03:15:42'),(52,'ed6914cd4cd2efab6c4b7ae18729b0e7c0a112678785c53a75101deb74f04571','en','Ikuti terus perkembangan pencapaian dan aktivitas terbaru kami yang menunjukkan dedikasi terhadap pertumbuhan dan kreativitas.','Stay updated on milestones and activities. Recent events show our dedication to growth and creativity.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(53,'934af2382596f97bb6127ea9a1f8846fb8edfba80b69d0f883be2c19c0cddbbd','en','Memperkenalkan tujuan baru serta inovasi produk kayu terbaru.','Present new objectives and new talents.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(54,'5addcb2a2f5cd0fa20de27cfc34cdca9c6a82711e529c6cd84af5fcfe5cf084b','en','15 Sep 2024','Sep 15, 2024','2026-11-08 03:15:42','2026-11-08 03:15:42'),(55,'7717e4a6f067771539b8877d6110bef5a63b93a09255991c1697b446c2690976','en','Jawaban atas Pertanyaan yang Sering Diajukan','Answers to Your Frequently Asked Questions','2026-11-08 03:15:42','2026-11-08 03:15:42'),(56,'20f0bb7b28f2c8ef85a2efed622bda0009d50ed2a42d23313dd7c13bee37f55d','en','Semua yang perlu Anda ketahui tentang proses desain, material kayu, estimasi waktu, dan pengerjaan proyek kustom kami.','Everything you need to know about our design process, materials, timelines, and custom project execution.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(57,'98944494cbebd0a7dda2dc24a79362e5567840fa3d3a32f0746f6e174c4a9b37','en','Proyek Kami','Our Project','2026-11-08 03:15:42','2026-11-08 03:15:42'),(58,'b2a1ff0f9cd26436c3c233db14b46bd22596c5fda937a0e30c92dea9145cfdf5','en','Ide Anda<br/>keahlian kami','Your idea<br/>our expertise','2026-11-08 03:15:42','2026-11-08 03:15:42'),(59,'2360cf60729747275d1fa6e00691e36b3cc95fded054e257512f5149c2432f2c','en','Lihat & Jelajahi Layanan Kami','See Explore Our Services','2026-11-08 03:15:42','2026-11-08 03:15:42'),(60,'9ee39b3ec9585c4d4111d5db427671fa3a74feec44de180ba785fdb2ade436fb','en','Mari mulai <br/>pengalaman baru','Let’s begin <br/>in the experience','2026-11-08 03:15:42','2026-11-08 03:15:42'),(61,'5ecab35d87ff8cf708180d59e0e1761eb51cb6668c677e8dd96edbb08ff79faf','en','Koleksi ini menampilkan beberapa karya terbaik kami','This collection features some of our best work','2026-11-08 03:15:42','2026-11-08 03:15:42'),(62,'bf197bc4309db96ad8d6ce9b000304743cb65628bc9a221a9820706f4663ad1b','en','Kami berdedikasi menciptakan ruang yang menginspirasi, memikat, dan tahan lama yang mampu beradaptasi dengan kebutuhan Anda.','We are passionate about creating inspiring, captivating and long-lasting spaces that adapt.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(63,'37fea275fb41e2e4762ad83f2effb63bff35409076dd82a9a0b44457e09fc8c0','en','Residensial','Residencial','2026-11-08 03:15:42','2026-11-08 03:15:42'),(64,'528f929d797ff97e4926fdd7638e26280294b96f9402f89ac6a885aef4499b4a','en','Komersial','Commercial','2026-11-08 03:15:42','2026-11-08 03:15:42'),(65,'1b450f656130b11aa97b36ae86d7b36d7e0e51941b8703718c04c4614a4f9343','en','Desain Kantor Modern','Modern Office Design','2026-11-08 03:15:42','2026-11-08 03:15:42'),(66,'a82936e2c197972270bfd30074d828db9dd082c6c5ef3ec1582d75be82755686','en','Kemewahan minimalis dalam ruang kantor modern.','Minimalist luxury in a modern office.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(67,'63d363bb2c4a2947686ac789b0c7f81f256b025c0fd60691dbc5f400a087de25','en','Desain Loteng Modern','Modern Loft Design','2026-11-08 03:15:42','2026-11-08 03:15:42'),(68,'3dd18d985032d90c6cda86ee83cd2066f6449684664e1c9aece81ef356d6fd34','en','Kemewahan minimalis dalam hunian loteng modern.','Minimalist luxury in a modern loft.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(69,'b49ac5c95899b8ae5449ea3cc69fcb1f7206b59d33365352985acaf654c04c25','en','Jenis Pekerjaan:','Type of Work:','2026-11-08 03:15:42','2026-11-08 03:15:42'),(70,'f386720294e7d69753896388f2889fd2fecd2a402b44dd1a39b14503d25fc98b','en','Dimensi','Dimensions','2026-11-08 03:15:42','2026-11-08 03:15:42'),(71,'552025af7b8f90f3f5c63b750e25ef2bf4d8def2b837cbccde3c830ef955ee59','en','Kayu Jati Solid & Ek Arsitektural','Solid Teak & Architectural Oak','2026-11-08 03:15:42','2026-11-08 03:15:42'),(72,'dea84047b42256bed24b5764d4093b117e6e5657cb406439c457e33b3bbee0bd','en','Modular Kustom Presisi','Custom Modular Fit','2026-11-08 03:15:42','2026-11-08 03:15:42'),(73,'f61f8d76d2c7a755ba97aa96a3352a5803f08af122aaa4785e0f77f44dcb9fd0','en','Walnut Alami & Kuningan Brushed','Natural Walnut & Brushed Brass','2026-11-08 03:15:42','2026-11-08 03:15:42'),(74,'fe1126dc931cff7bcaa157e4f53e3a2fb318194de994e522dc6345e92390c469','en','Kayu Jati Indonesia Kiln-Dried','Kiln-Dried Indonesian Teak','2026-11-08 03:15:42','2026-11-08 03:15:42'),(75,'fe772b5d79bd3f4800f013f2594ecbf8416144a690db09d5feaa6228ef01aa4f','en','Kayu Ek Putih Buatan Tangan','Handcrafted White Oak','2026-11-08 03:15:42','2026-11-08 03:15:42'),(76,'8e053d2605efb9be807a1145abc5fdb57f42debd1a0142344fa5086eecde5f2f','en','Ukuran Arsitektural Kustom','Custom Architectural Fit','2026-11-08 03:15:42','2026-11-08 03:15:42'),(77,'c53da8a79f0361b7c2b05beeec91352274fd640ff4a0d153b2ab607061becf28','en','<h6>Ringkasan</h6><p>‍</p><p>Ruang hunian dan komersial ini menghadirkan pengalaman ruang yang ramping dan minimalis, memadukan estetika arsitektur modern dengan kehangatan material kayu rekayasa (engineering wood). Dirancang bagi para profesional yang menginginkan ruang fungsional sekaligus berkelas.</p><p>‍</p><h6>Awal Mula Konsep</h6><p>‍</p><ul role=\"list\"><li>Hospitaliti</li><li>Kontemporer</li><li>Industrial Modern</li></ul><p>‍</p><h6>Keunggulan Properti</h6><p>‍</p><ul role=\"list\"><li>Tata ruang konsep terbuka dengan sentuhan akhir kayu modern</li><li>Material ramah lingkungan dan integrasi pencahayaan hangat</li><li>Dikerjakan dengan standar presisi tinggi dan ketahanan jangka panjang</li></ul>','<h6>Overview</h6><p>‍</p><p>The Urban Heights Loft offers a sleek and minimalist living experience, combining industrial aesthetics with modern comforts. Located in the heart of New York City, this loft is designed for urban professionals seeking a functional yet stylish space.</p><p>‍</p><h6>Our Beginning</h6><p>‍</p><ul role=\"list\"><li>Hospitality</li><li>Contemporary</li><li>Industrial</li></ul><p>‍</p><h6>Property</h6><p>‍</p><ul role=\"list\"><li>Open concept layout with modern finishes</li><li>Energy-efficient appliances and smart home integration</li><li>Located near cultural hotspots and transportation</li></ul>','2026-11-08 03:15:42','2026-11-08 03:15:42'),(78,'f34ff171706b1c2680273f98321a5f5e35418d07ebcd5d27afa94da0284b7739','en','Umum','General','2026-11-08 03:15:42','2026-11-08 03:15:42'),(79,'dc71cbff8709f3c170dbd62f33ca218d98f326cfeabf6bd79ad5a6c82da700aa','en','Pembayaran & Proses','Payment & Process','2026-11-08 03:15:42','2026-11-08 03:15:42'),(80,'9cb7dd507126981b1c3bb7e3d2add84ecd3be8cb9c01b072ba23828b12ba0ac7','en','Arsitektur & Desain','Architecture & Design','2026-11-08 03:15:42','2026-11-08 03:15:42'),(81,'aeaf9377fb927cc0d3d3a5a507935f84bcb0d0a61ac78fe52e67db7ab47613f1','en','Apakah Anda bekerja sama dengan kontraktor atau pemasok tertentu?','Do you work with specific contractors or suppliers?','2026-11-08 03:15:42','2026-11-08 03:15:42'),(82,'27da95ccd310eddb188539cfcf3798323c6dc1e8cfaa9f875de6a2ad4b715d8b','en','Apakah Anda melayani pengerjaan proyek di luar kota atau jarak jauh?','Do you carry out remote projects?','2026-11-08 03:15:42','2026-11-08 03:15:42'),(83,'d320642ca70680e4a9b2373aa0ae079cd52c4a4df6fc232870967c9a2bdcd2f6','en','Bagaimana tahapan dan proses pembayarannya?','What is the payment process?','2026-11-08 03:15:42','2026-11-08 03:15:42'),(84,'cc0518c098e543a470e965db62c43aad7abafe569790c074a7d3068b332f2bdc','en','Apakah saya perlu menyewa arsitek tersendiri untuk proyek saya?','Do I need to hire an architect for my project?','2026-11-08 03:15:42','2026-11-08 03:15:42'),(85,'75ed7b3102c03e051f830d01a1e7cdbdd37a3d8ba7ff666c4c8e0b0c43a50eb0','en','Kami menyediakan layanan menyeluruh yang dirancang untuk memenuhi kebutuhan spesifik Anda. Keahlian kami mencakup desain arsitektural, penyediaan engineering wood, desain interior, manajemen proyek, dan konsultasi. Baik saat Anda memulai proyek baru maupun memperbarui ruang yang ada, tim kami siap memandu setiap tahapannya untuk memastikan hasil terbaik.','We offer a comprehensive range of services designed to meet your specific needs. Our expertise includes architectural design, interior design, project management, and consultation. Whether you\'re starting a new project or enhancing an existing one, our team is here to guide you through every step, ensuring innovative solutions and exceptional results.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(86,'0312520bb8a7a9cdffa41a1a1b9cf6c24567bebcebcf1830f9ef7646df6e2da4','en','Merancang Ruang, Menghidupkan Suasana','Designing Spaces, Bringing to Life','2026-11-08 03:15:42','2026-11-08 03:15:42'),(87,'8347f40c2c1217fea20287285ef45a9749b1fdb7ab8beb757c8e908cbcaac2ef','en','Mitra kami','Our partners','2026-11-08 03:15:42','2026-11-08 03:15:42'),(88,'2175b73980176f405b7ec6cce292533c1ea06ab07c4549ebd62753e70af3f080','en','Misi','Mission','2026-11-08 03:15:42','2026-11-08 03:15:42'),(89,'424fc1ab7dcc747d239a98f3248965260b2d3843b93afa0eb8cb6750a229827c','en','Tujuan dan komitmen kami','Our purpose and goal','2026-11-08 03:15:42','2026-11-08 03:15:42'),(90,'823003c8b605594a0333e65d418fdf0148b4461bff153a53074fa33be5753c3c','en','Dengan penekanan kuat pada kreativitas dan ketelitian, kami mengubah ide menjadi desain yang tidak hanya inovatif tetapi juga bertahan melampaui waktu.','With a strong emphasis on creativity and precision, we transform ideas into designs that are not only innovative but also enduring, ensuring they leave a lasting impact.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(91,'978b9e4347a8262f894507230b61c3abc8ead44d00317416d7ad3e7de16906e9','en','Perspektif Inovatif','Innovative Perspective','2026-11-08 03:15:42','2026-11-08 03:15:42'),(92,'4f1d1ff198032b7e8ca73b60f6ecf41e5ba4d42148060019c5efd49dba5e1462','en','Menghadirkan desain orisinal ke dalam ruang nyata dengan sentuhan inovatif.','Bringing original designs to life with an innovative touch.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(93,'98a50b4e9aec759a7fb88a1542c9557636ad206a557ed1619e42c280b04b89fa','en','Solusi Kustom','Customize Solution','2026-11-08 03:15:42','2026-11-08 03:15:42'),(94,'38b3116d92b80015d74cccfb7f93dea8efc6515739a6a2dda69c5af2f76d64fb','en','Menyesuaikan setiap detail desain dan material agar selaras dengan kebutuhan klien.','Tailoring designs to perfectly align with the client\'s needs.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(95,'de39d8f1d2c5119bff24439381ffe827628c979d759a17ac0e7fc688a35f3321','en','Praktik Berkelanjutan','Sustainable Practices','2026-11-08 03:15:42','2026-11-08 03:15:42'),(96,'a84c1f4b73500a37210d5104d393c01ce669ed79aa2ea7ada375cc0d2722eec0','en','Menerapkan solusi hemat energi dan penggunaan material kayu ramah lingkungan.','Implementing energy-efficient and environmentally friendly solutions.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(97,'db8ee7a575f0ccf675ca1ebd22215c1ebda8bdcf11ad42615ca9cd296d2646eb','en','Perjalanan Kami','Journey','2026-11-08 03:15:42','2026-11-08 03:15:42'),(98,'2cab20c52867e3b52560b851fdbe0fdb420bbca66b622dc7273293675ea1f42c','en','Kami memulai dengan satu keyakinan sederhana: bahwa desain terbaik bukan hanya soal keindahan — melainkan tentang menciptakan ruang di mana setiap orang merasa nyaman seperti di rumah. Didirikan pada tahun 2019, studio kami terus berkembang menghadirkan kehangatan dan kualitas di setiap ruang.','We began with a simple belief: that great design isn\'t just about beauty — it\'s about creating spaces where people feel truly at home. Founded in 2019 our studio started as a passion project, transforming small rooms into soulful interiors with warmth, intention, and style.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(99,'e8f3aef4cc86c4012c368439d163433d5f32e544fe954b21c734d63ff59cfb54','en','Awal Berdiri','Our Beginning','2026-11-08 03:15:42','2026-11-08 03:15:42'),(100,'4b0d0406a366a9825711957c9bdbbef65cc6dd7db4a256c1890f83cadb7b167c','en','Dorongan kreatif kami dimulai untuk merevolusi ruang melalui desain inovatif dan berkelanjutan.','Creative impulse was founded to revolutionize spaces with innovative, sustainable design.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(101,'c708a9dafd3a5758ce5e3605badbc87ef259eaa811c40236c0d676bec6216726','en','Tonggak Pertumbuhan','Milestone of Growth','2026-11-08 03:15:42','2026-11-08 03:15:42'),(102,'c46af5c70209b531a25d6172a54b2d02305dc95ad5409f2ae896ba6c86fe8588','en','Kami berkembang dari studio kecil menjadi nama terpercaya dengan berbagai pencapaian penting.','We have evolved from a small company to a leading name, achieving significant milestones.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(103,'23d3dcf7a2dc6d5e423af00f9318dfe4e416a62bf8eee4ff8248c553bf528e1e','en','Warisan Inovasi','A Legacy of Innovation','2026-11-08 03:15:42','2026-11-08 03:15:42'),(104,'eefd28c9c5e1763de8954a48e269b2eae361b9f7eab306546eee67cc8c6d505e','en','Perjalanan kami ditandai dengan terobosan batas desain dan penciptaan proyek yang menginspirasi.','Our story is defined by pushing design boundaries and creating inspiring projects.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(105,'0ee7f47e3028b653a83db0f9bb65a574b20806f73d57856227a860b2ff4e845f','en','Pendekatan Klien','Client Approach','2026-11-08 03:15:42','2026-11-08 03:15:42'),(106,'0e9312637016b3dc25a4b735194c69ce9d4b3a929d4d2b53c05c4d508889dca3','en','Berkomitmen penuh mewujudkan visi klien melalui solusi kayu dan interior yang inovatif.','Committed to realizing our clients\' visions with innovative solutions.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(107,'aac09a648fc382b6f78897595486e691d00de9dfc742f3ba1930464b56eecda6','en','Tim','Team','2026-11-08 03:15:42','2026-11-08 03:15:42'),(108,'482aab4197f04d2e38e490a85dcb4bb172d3ebcabe3eda8fd9a78fde45a57727','en','Kenali Tim Profesional Kami','Meet Our Profesional Team','2026-11-08 03:15:42','2026-11-08 03:15:42'),(109,'5c8eaf00e10f8a13e234b634370810798fcea6e9a26843e1828abccc19308cd7','en','Tim kami terdiri dari para profesional berpengalaman yang menghadirkan keahlian unik, kreativitas, dan dedikasi tinggi pada setiap proyek.','Our team is a diverse group of skilled professionals, each bringing unique expertise, creativity, and dedication to every project we undertake.','2026-11-08 03:15:42','2026-11-08 03:15:42'),(110,'5fca2d55bae806b18ed9b63fb71bed03b4df8f6622ebeae23a8ff43ef5ef87fa','en','Arsitektur','Architecture','2026-11-08 03:15:42','2026-11-08 03:15:42'),(111,'9f3428a2ceea766f874dc51512647cc630f6c0eeddf3ccffd74b4b010f6f1d5c','en','Hubungi kami untuk proyek Anda berikutnya','Connect with us for your next project','2026-11-08 03:15:42','2026-11-08 03:15:42'),(112,'675b0b0513b7ff76c5f7e4fa365b80c34883d873f7a54581d9586628fa275286','en','Anda dapat menghubungi kami melalui formulir di bawah ini, atau menghubungi kami pada jam kerja, Senin hingga Jumat, pukul 09.00 hingga 19.00. Mari bekerja sama mewujudkan ide Anda!','You can contact us through the form below, or give us a call during our office hours, Monday to Friday, from 9:00 AM to 7:00 PM. Let’s work together to bring your ideas to life!','2026-11-08 03:15:42','2026-11-08 03:15:42'),(113,'7f9fbbdbc7c8a904deaf35671de2e5f1f0e8cf09e76214682d010964372cbc8d','en','Jadwalkan pertemuan untuk mewujudkan proyek Anda','Schedule an appointment to bring your project','2026-11-08 03:15:42','2026-11-08 03:15:42'),(114,'719c280a3fc12030d549d8ae72ca438b043b114256bb6fd8b9db16791d2ad5f2','en','Kami siap melayani Anda setiap Senin hingga Jumat, pukul 09.00 hingga 19.00, untuk membantu mewujudkan visi ruang Anda. Jangan ragu menghubungi kami dan atur jadwal yang paling sesuai untuk Anda!','We’re available Monday to Friday, from 9:00 AM to 7:00 PM, and we’re here to help you bring your vision to life. Don’t hesitate to reach out and set up a time that works best for you!','2026-11-08 03:15:42','2026-11-08 03:15:42'),(115,'2a95132bbf8ada9e26ed7e8d8686543b859f4cf026cf10d6e00560ac7f6cf33c','en','Distrik 1','District 1','2026-11-08 03:15:42','2026-11-08 03:15:42'),(116,'ea52125fc7440bf24b58801ed12b6c23677e4b9eb6f32327721000739be95f95','en','Distrik 2','District 2','2026-11-08 03:15:42','2026-11-08 03:15:42'),(117,'963f2b737a49bf0f4d17d254259a3d775ebcb8449c00f7fd826cee010227f723','en','Distrik 3','District 3','2026-11-08 03:15:42','2026-11-08 03:15:42'),(118,'f0871179b6de2513cc0be74220e5f5b0bf36455299cb87d0cef0de0a1712d42e','en','© 2026 Terrawood. Hak cipta dilindungi.','© 2026 Terrawood. Hak cipta dilindungi.','2026-11-08 03:16:20','2026-11-08 03:16:20'),(119,'256d7865e14be949a98cdeec363edf02ec0994cb2dc32fc33a135db5c72ec968','en','Jakarta, Indonesia','Jakarta, Indonesia','2026-11-08 03:16:21','2026-11-08 03:16:21'),(120,'2e01a0a7955a95ab2b168e24fcd787353879e8ba3edff8c47b188f7edd2bdb75','en','navbar','navbar','2026-11-08 03:16:21','2026-11-08 03:16:21'),(121,'cde7eb1380576d6c9af94fae939d4eaa60b2f305327d99c18901b5b029f532bc','en','dropdown_col_1','dropdown_col_1','2026-11-08 03:16:22','2026-11-08 03:16:22'),(122,'093134b16197f1130dd55759c7dec5c8072e8d0afde7c90e81887f3cb9929c5e','en','footer_col_1','footer_col_1','2026-11-08 03:16:22','2026-11-08 03:16:22'),(123,'ea5b02149a8dfe83a5fe9ce2d188dfa05d06caa12bce377762df76ea43e2efd9','en','footer_col_2','footer_col_2','2026-11-08 03:16:23','2026-11-08 03:16:23'),(124,'e92abc65a80012fe104994ce37a0e95896e5a79c3e8f847ecd293559b2db67e2','en','Terrawood — Spesialis Engineering Wood & Desain Interior','Terrawood — Spesialis Engineering Wood & Desain Interior','2026-11-08 03:16:23','2026-11-08 03:16:23'),(125,'36cef78545a95a9b8c04088e1613fe6d28f51c27edb80cf51ad2c0b857dad5ab','en','Terrawood menghadirkan solusi material kayu rekayasa (engineering wood) dan desain interior berkelas dengan presisi tinggi.','Terrawood menghadirkan solusi material kayu rekayasa (engineering wood) dan desain interior berkelas dengan presisi tinggi.','2026-11-08 03:16:24','2026-11-08 03:16:24'),(126,'f2033388af40ef2305d8944bff5dd93c01c5c020c62d1e63b37efe5dd8d21efe','en','Meja dan kursi kayu dengan pencahayaan alami yang hangat.','Meja dan kursi kayu dengan pencahayaan alami yang hangat.','2026-11-08 03:16:24','2026-11-08 03:16:24'),(127,'1f39a83d7d5dda4fe3f3f2a6e8394a03a686e82907a40f3e176469072d763eee','en','Ruang modern dengan nuansa kayu hangat dan pencahayaan alami.','Ruang modern dengan nuansa kayu hangat dan pencahayaan alami.','2026-11-08 03:16:25','2026-11-08 03:16:25'),(128,'78d626266029f527dfece245ec5aeaf681f8d6edda258f0231da8bc9c7d2f360','en','Ruang tamu modern dengan lantai dan furnitur kayu hangat yang elegan.','Ruang tamu modern dengan lantai dan furnitur kayu hangat yang elegan.','2026-11-08 03:16:26','2026-11-08 03:16:26'),(129,'cf4fb933a50b1a37e16786161985e7904902e7af1c0d1b45b8416f2c863cda41','en','Desain Kantor Modern — Terrawood Engineering Wood','Desain Kantor Modern — Terrawood Engineering Wood','2026-11-08 03:16:26','2026-11-08 03:16:26'),(130,'db7024906861106513f7ad6ab82a5ef105736d179f7aa0fceef38d123a1ac95a','en','Desain Kantor Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','Desain Kantor Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','2026-11-08 03:16:27','2026-11-08 03:16:27'),(131,'616cb218a65b982f61fd738e24ebe00d5a2ae039c0d386fed975a51d51b772f8','en','Material','Material','2026-11-08 03:16:27','2026-11-08 03:16:27'),(132,'67d778356e18da626e5a6551874b90e6919ff5f302a25d80b9be1fc1a87faa52','en','Desain Loteng Modern — Terrawood Engineering Wood','Desain Loteng Modern — Terrawood Engineering Wood','2026-11-08 03:16:28','2026-11-08 03:16:28'),(133,'69e6ba1ab406b1b8eb9c7d1ea2f0986413b53ef97097f4c15f5af31e5d45a5b0','en','Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','Desain Loteng Modern dengan sentuhan kayu rekayasa presisi dari Terrawood.','2026-11-08 03:16:29','2026-11-08 03:16:29'),(134,'e18f6168234ba1e4db00f37729bcd7873995eda727fb8d79abd5eae203aea265','en','2400 x 1100 x 760 mm','2400 x 1100 x 760 mm','2026-11-08 03:16:29','2026-11-08 03:16:29'),(135,'0255a694c06cd1c4cfdcdb82668332bf4b9db187b46bac51ee15de582271d693','en','Surabaya, Indonesia','Surabaya, Indonesia','2026-11-08 03:16:30','2026-11-08 03:16:30'),(136,'bbec98125d8a54c14c6b741165f9a1bd49c1db630783ccc6fefba65ab54de050','en','3000 x 1200 x 750 mm','3000 x 1200 x 750 mm','2026-11-08 03:16:31','2026-11-08 03:16:31'),(137,'41a6e2805fda0df23e82bbdcb729c5eb5998e0050958f36b8c67d294e92138f2','en','Bali, Indonesia','Bali, Indonesia','2026-11-08 03:16:32','2026-11-08 03:16:32'),(139,'785ba754f0cafc4261caf8a9d0a624727709c4a476bcda1291cfd28b63152b8b','en','Meja kayu jati berkualitas tinggi dari Terrawood untuk ruang makan keluarga Anda.','High quality teak wood table from Terrawood for your family dining room.','2026-11-08 03:18:09','2026-11-08 03:18:09'),(140,'6b7c8430129a4673f5dcb897af25025b61091fb7b2633c8e019c8ce3b118edfc','en','Solusi pintu engineering berstandar tinggi untuk setiap skala proyek Anda.','High standard engineered door solutions for every scale of your project.','2026-11-08 10:47:40','2026-11-08 10:47:40'),(141,'10085403759757cbd630ddd4759c9f26163a9ea466aa6d5a19c59cd712568475','en','Temukan pintu engineering yang tepat untuk kebutuhan Anda.','Temukan pintu engineering yang tepat untuk kebutuhan Anda.','2026-11-08 10:47:42','2026-11-08 10:47:42'),(142,'6cc39b63fa84a70588e27c935b8991cdd509167abd538ee0d0dbc7b7cf14bd02','en','Koleksi Produk','Product Collection','2026-11-08 10:47:44','2026-11-08 10:47:44'),(143,'91d870f200c48be32f4ccc0afc527f422ec7c3331b3656afe8659438316a47c9','en','Punya pertanyaan seputar produk atau butuh penawaran?','Have questions about a product or need a quote?','2026-11-08 10:47:45','2026-11-08 10:47:45'),(144,'e39afa2fb5a06c4212c94916d0b9e41bb358b6795d92db2e43feab126153c698','en','Mari Terhubung','Let\'s Connect','2026-11-08 10:47:45','2026-11-08 10:47:45'),(145,'3e73e3cd70f5fd77fef736b089138c078e87e3dc413e12f27ae8a44e05e0c0cd','en','Engineered for Stability, Designed for Beauty.','Engineered for Stability, Designed for Beauty.','2026-11-08 10:47:46','2026-11-08 10:47:46'),(146,'2c9e449b98da734fc8f5076669b04cc6d25188c0e26d65b27beb7fe1dd2e7efb','en','Menghadirkan solusi pintu kayu (engineered door) berstandar tinggi yang memadukan keteknikan presisi, keindahan desain modern, dan komitmen penuh terhadap kelestarian lingkungan.','Presenting high standard engineered door solutions that combine precision engineering, modern design beauty and full commitment to environmental sustainability.','2026-11-08 10:47:47','2026-11-08 10:47:47'),(147,'bb991f0a04722bc3914d27eef28ee043f5149e450cc37c41ae300a4b00a5b5fb','en','Design with purpose. Crafted for durability.','Design with purpose. Crafted for durability.','2026-11-08 10:47:48','2026-11-08 10:47:48'),(148,'bcc21bd88a4dec42784471f2bfcf4326d29fc7143afd86c2a2be87a0284736ad','en','Mari wujudkan ruang yang tidak hanya indah secara visual—tetapi juga kokoh dan fungsional untuk jangka panjang.','Let\'s create a space that\'s not only visually beautiful—but also sturdy and functional for the long term.','2026-11-08 10:47:49','2026-11-08 10:47:49'),(149,'0b8b67a78d9c647bcc48f86b41de0fa4f4e63299cdb5949c7d980b939b878ef9','en','Di Terra Wood, kami percaya bahwa sebuah pintu melampaui sekadar pembatas ruang—ia harus memberikan rasa aman, menyempurnakan desain arsitektur, dan menghormati kelestarian alam melalui proses produksi yang bertanggung jawab.','At Terra Wood, we believe that a door is more than just a space divider—it should provide a sense of security, enhance architectural design, and respect nature through a responsible manufacturing process.','2026-11-08 10:47:50','2026-11-08 10:47:50'),(150,'5560392a6d1704d195d0372b749a58663caed445dd919b45370b0db8c11c2915','en','Terra\'s 001','Terra\'s 001','2026-11-08 10:47:51','2026-11-08 10:47:51'),(151,'dffd9cafb2af3e7cf93d7ab19c22ad9cddf04fd73cbfc66b511aad7634bfed75','en','Terra\'s 002','Terra\'s 002','2026-11-08 10:47:51','2026-11-08 10:47:51'),(152,'274bbea3a5eb6dda9432469fe95d0831e6b7ee55e831aa02f243c012669d9faf','en','Memadukan keunggulan keteknikan presisi dan desain modern, kami menghadirkan pintu kayu (engineered door) berstandar tinggi untuk kebutuhan hunian pribadi hingga proyek komersial seperti hotel dan rumah sakit. Kami hadir sebagai mitra terpercaya Anda di setiap tahapan proyek.','Combining the advantages of precision engineering and modern design, we present high standard engineered doors for the needs of private residences to commercial projects such as hotels and hospitals. We are here as your trusted partner at every stage of the project.','2026-11-08 10:47:53','2026-11-08 10:47:53'),(153,'532c64c913d4f3725d918ee3315773893637cb955d624526c3cbe0fdff78f819','en','Inovasi pintu engineered yang mengedepankan presisi, stabilitas, dan keberlanjutan.','Engineered door innovation that prioritizes precision, stability and sustainability.','2026-11-08 10:47:54','2026-11-08 10:47:54'),(154,'8f655d57fde352c8abfaa9ed5d6ff9caefba3b46f040e12de75feb4925c10bdb','en','Why Choose Us','Why Choose Us','2026-11-08 10:47:56','2026-11-08 10:47:56'),(155,'5a6f6cdb3e8c7c1c4634f5fc659f3d9455d810b267c441fb3fb9606f1548e72d','en','Kualitas material berstandar dan presisi tinggi.','Standard material quality and high precision.','2026-11-08 10:47:57','2026-11-08 10:47:57'),(156,'1fcbb92d133c357bfbc1f65cd30446ebe2db30668daa25185178685ce387a307','en','Our Collections.','Our Collections.','2026-11-08 10:47:57','2026-11-08 10:47:57'),(157,'9ea56249eb80173275b17d8798e7951c73264d53f28a571b69d08a062afca62d','en','Pilihan material kayu padat (Solid Wood), lapisan Veneer natural, hingga struktur inti Engineering Core yang ringan namun kokoh.','Choice of solid wood materials, natural veneer layers, and the light but sturdy Engineering Core structure.','2026-11-08 10:47:58','2026-11-08 10:47:58'),(158,'06a6da7caf8c1cf6d6639e7487ae2c455ad8e0f2bf60306f3ab7374514e02f32','en','Built for Long-Term Performance.','Built for Long-Term Performance.','2026-11-08 10:47:59','2026-11-08 10:47:59'),(159,'6acf9e62443a4bdef3003d1d64c161d04cdb598d299b8e9f5ff3a3719260838a','en','Structural Details','Structural Details','2026-11-08 10:47:59','2026-11-08 10:47:59'),(160,'ad72e1938b4a9d3cf49f005e56af41dc4254d6230d85282ae5655824cbd42a10','en','Dirancang dengan struktur internal yang terukur untuk menghasilkan pintu yang kokoh, stabil, dan tetap presisi. Detail konstruksi memperlihatkan bagaimana material dan sistem penguatan bekerja sebagai satu kesatuan.','Designed with a measurable internal structure to produce a door that is sturdy, stable and precise. Construction details show how the materials and reinforcement system work as one unit.','2026-11-08 10:48:00','2026-11-08 10:48:00'),(161,'a76f56fdaa5a05deb6d1dfad91631837ef97984f47dee9497389487c400a77a6','en','Menggunakan kayu olahan dari sumber yang dikelola secara bertanggung jawab demi keberlanjutan.','Using processed wood from sources that are managed responsibly for sustainability.','2026-11-08 10:48:01','2026-11-08 10:48:01'),(162,'b7864f4c12af9f101d866a006175986a0751fa4cd1e6711789b95750aefec7fe','en','Solusi Segmen Luas. Dipercaya untuk melengkapi standar ketat proyek komersial dan kenyamanan hunian pribadi.','Broad Segment Solutions. Trusted to complement the stringent standards of commercial projects and the comfort of private residences.','2026-11-08 10:48:02','2026-11-08 10:48:02'),(163,'0b0f94a95878ab2575ec52220f1f7c7a3e767f6f113251b73b24f95171833800','en','Pertanyaan Seputar Terrawood.','Questions About Terrawood.','2026-11-08 10:48:03','2026-11-08 10:48:03'),(164,'e4d64325df55d84c5f52b63aae484798092d67734007a23bfc37407d5b63ae60','en','Bahan Berkelanjutan & Ramah Lingkungan','Sustainable & Eco-Friendly Materials','2026-11-08 10:48:03','2026-11-08 10:48:03'),(165,'84188c9d02b8133b642d99b8fb53380ac76f805573ad608d0a20e24f06f92510','en','Pilihan Material Inti','Core Material Choices','2026-11-08 10:48:04','2026-11-08 10:48:04'),(166,'4bf64d1c329f0238a6c14f8a89c2bd8ac54ed609e6c5b7fd63125c0480e59eb8','en','Ukuran & Spesifikasi','Size & Specifications','2026-11-08 10:48:04','2026-11-08 10:48:04'),(167,'ce67aadd0a48812ca2129b60774cbd06334cb5d8677600ab490f040d84ff20d2','en','Precision & Engineered Quality','Precision & Engineered Quality','2026-11-08 10:48:05','2026-11-08 10:48:05'),(168,'7acc6a36b7002d3e587009c9006544b214a9e453216f3589e96a4f359b2f236b','en','Pemrosesan kayu modern yang meminimalkan risiko mulet, susut, dan retak.','Modern wood processing that minimizes the risk of mulling, shrinkage and cracking.','2026-11-08 10:48:06','2026-11-08 10:48:06'),(169,'b8097ff0371e94d502dbc381f952391f14b4163152405593cae464500ffd2366','en','Multi-Sector Solutions','Multi-Sector Solutions','2026-11-08 10:48:07','2026-11-08 10:48:07'),(170,'eb9bf3859036a9e8d8071bf4f5da1ede65ecf6c0c16f89fb0fa0f7a47f581874','en','Spesifikasi standar untuk rumah sakit, fasilitas pendidikan, hotel, hingga hunian.','Standard specifications for hospitals, educational facilities, hotels, and residences.','2026-11-08 10:48:09','2026-11-08 10:48:09'),(171,'6707ded22ce57795df11b9af74c749c3457de0643ed4945a1d012229b6c7894a','en','Eco-Friendly','Eco-Friendly','2026-11-08 10:48:10','2026-11-08 10:48:10'),(172,'8cfc7625ec9af399f0cd93bf22942cf56186b0c39b3623ec198c281bf1748f6a','en','Menggunakan sumber kayu olahan dari hutan yang dikelola secara bertanggung jawab.','Using processed wood sources from responsibly managed forests.','2026-11-08 10:48:10','2026-11-08 10:48:10'),(173,'c52e394809ee177ddfcb9333620f73cabd8e94cde3be0ba5b008c52e0d7dab12','en','Customization Ready','Customization Ready','2026-11-08 10:48:12','2026-11-08 10:48:12'),(174,'05b3a7e2dbc1765d16a17baa1b2ec514c2293f0ce7547009a277406c45f8800a','en','Bebas tentukan ukuran, jenis finishing, dan detail teknis arsitektur.','Freely determine the size, type of finishing, and architectural technical details.','2026-11-08 10:48:12','2026-11-08 10:48:12'),(175,'93b4e292a59decf09465d5f410112efaab4fa7e9f85bb2c5543b7b5c56e87dd5','en','Interior Modern','Modern Interiors','2026-11-08 10:48:14','2026-11-08 10:48:14'),(176,'68b6a451fc5ba3f8764b6d48c9a47f92bf203ab9685f9b0518570b69caebc12b','en','Kantor Modern','Modern Office','2026-11-08 10:48:15','2026-11-08 10:48:15'),(177,'89d81cdddb30b5af5ffa6a9b05da9ea3d5f3ffac74d726f16a4ebd5858e0b68f','en','Pintu Rumah Sakit','Hospital Door','2026-11-08 10:48:16','2026-11-08 10:48:16'),(178,'122473381d64ed2d05d0b991abfaade833172f7751220b7d544687e870e8b24c','en','Pintu hotel','Hotel door','2026-11-08 10:48:17','2026-11-08 10:48:17'),(179,'6e09d3e76a1dcec3ff3cdb2337d45125b1bc22c445481ebe77c01195c587a471','en','Penggunaan & Aplikasi Proyek','Project Usage & Applications','2026-11-08 10:48:18','2026-11-08 10:48:18'),(180,'246e8b9e1a44a27282a415dc17d05807a0bd57991320c543a9eeaa0a21ae3706','en','Apakah pintu Terrawood cocok digunakan untuk proyek berskala besar seperti rumah sakit atau hotel?','Are Terrawood doors suitable for large-scale projects such as hospitals or hotels?','2026-11-08 10:48:20','2026-11-08 10:48:20'),(181,'961a96397727ecdde5a23062cad435e06a58493b6ffbf9e445fea4ed0197a30b','en','Ya, Terrawood menyediakan solusi segmen luas yang fleksibel dan andal. Pintu kami dirancang untuk memenuhi standar berbagai kebutuhan properti, mulai dari sektor komersial seperti hotel, rumah sakit, dan fasilitas pendidikan, hingga hunian pribadi','Yes, Terrawood provides flexible and reliable broad segment solutions. Our doors are designed to meet the standards of a wide range of property needs, from the commercial sector such as hotels, hospitals and educational facilities, to private residences','2026-11-08 10:48:20','2026-11-08 10:48:20'),(182,'91931484a75524fe8aaf4c8d61f4cc3b3d74bb1c26b0b2c73245c8174dab1682','en','Kuat, ringan, serat halus alami','Strong, light, natural fine fiber','2026-11-08 10:48:21','2026-11-08 10:48:21'),(183,'a473413af0d8f72107378f472f1c4e88c2844e144049ab74c84c9992e318f693','en','Singkil Oven','Singkil Oven','2026-11-08 10:48:22','2026-11-08 10:48:22'),(184,'0c6170374b69c9c588dd25bec1cd2d514de77848977cb6c703ef041f97a7570e','en','solid_wood','solid_wood','2026-11-08 10:48:23','2026-11-08 10:48:23'),(185,'e3eda4735fe9ab7e9f7ff92075126ccc5a30dda3539cac593c9110768cd8115c','en','Sangat keras, awet, tahan rayap','Very hard, durable, termite resistant','2026-11-08 10:48:24','2026-11-08 10:48:24'),(186,'d898f0794de6a525b300a3d54725d033e4f38c6e2105935d1dd11ccd59b59cf5','en','Kamper Keras Oven','Oven Hard Camphor','2026-11-08 10:48:25','2026-11-08 10:48:25'),(187,'509a589b3068807de6c7238a7e8dcdc0a2026b83f4d36a8826407afc25a4fc98','en','Keras, gelap elegan, sangat awet','Hard, dark elegant, very durable','2026-11-08 10:48:26','2026-11-08 10:48:26'),(188,'6325d758f08464e95db7344b07a9fc776c928ab8381f6617787927de7eea624f','en','Merbau Oven','Merbau Oven','2026-11-08 10:48:26','2026-11-08 10:48:26'),(189,'6375c64c72f6cb984a0fe49d72b7aa01a9d6994876a9037d58cdfd2e84eba9c6','en','Ringan, mudah dibentuk, serat cantik','Light, easy to shape, beautiful fiber','2026-11-08 10:48:27','2026-11-08 10:48:27'),(190,'77f02d6ecac0f1799c069c12b8bddc514dcf121826743df5b3f1b09302193836','en','Meranti Oven','Meranti Oven','2026-11-08 10:48:27','2026-11-08 10:48:27'),(191,'100e03dbaad31ff8be4baceec152aa2545de5a79ce24d2afdefba81de84ad605','en','Stabil, kuat, anti melengkung','Stable, strong, anti-curving','2026-11-08 10:48:28','2026-11-08 10:48:28'),(192,'45a7d68e87d8fb1c00aac19858d1089cf368f45d1663a0e4fe2801b4ab842505','en','Kuat, warna hangat natural','Strong, natural warm color','2026-11-08 10:48:29','2026-11-08 10:48:29'),(193,'5857c292d2fb689b87a71663520e95c15006d9efb9f3dd3d6b367b6b35647693','en','Samarinda Oven','Samarinda Ovens','2026-11-08 10:48:30','2026-11-08 10:48:30'),(194,'c86db613a092029736f13f35035df024b313d9123906aeac2c632edac630df40','en','Halus, warna merah muda cantik','Delicate, pretty pink color','2026-11-08 10:48:31','2026-11-08 10:48:31'),(195,'7fc402becee8bd4c00316e40cf107ae9f14a324c0f518a13f4f0b6d2ef5d4129','en','Nyatoh Oven','Nyatoh Oven','2026-11-08 10:48:32','2026-11-08 10:48:32'),(196,'fcee7381d8b31557e1bf5856c6903058a52620a806b8a8bcaea11157abaafd95','en','Paling awet, mewah, tahan cuaca','The most durable, luxurious, weather resistant','2026-11-08 10:48:33','2026-11-08 10:48:33'),(197,'c3218d662e1c5d96ad62adc7ec56996517232a2a0c36f296352ce88a95aab627','en','Jati','Teak','2026-11-08 10:48:33','2026-11-08 10:48:33'),(198,'dd8f9eeef6755cc5a834126dc577f4cdc2fe3c68d68b20d99d5bd9b4c5cd2b35','en','Hangat, serat halus, elegan natural','Warm, fine fiber, natural elegance','2026-11-08 10:48:34','2026-11-08 10:48:34'),(199,'ee711056e081f3075a2758fc36aef96b206eb47fdccd3624b574c4d3ffd6eeaa','en','Veneer Samarinda','Samarinda Veneers','2026-11-08 10:48:34','2026-11-08 10:48:34'),(200,'ba2510764fa632113434ac91cfd9ac5ada4254980c6be526f0692d5a02ff57c2','en','veneer','veneers','2026-11-08 10:48:35','2026-11-08 10:48:35'),(201,'57fb2f41aa82160e9dc458c7a8ffc65798c7a75fb74437e80ef8442038c2a6dc','en','Coklat mewah, serat tegas','Luxurious brown, firm grain','2026-11-08 10:48:36','2026-11-08 10:48:36'),(202,'8b162593daf7bbfdf7e2720e5d60704004ebd6da53258dd3b424e147f9d884c7','en','Veneer Megateak','Megagate Veneer','2026-11-08 10:48:37','2026-11-08 10:48:37'),(203,'742db5d7c6e8275e0a1890466bc4150abbaf4c4287f55d577972af8b7097deb8','en','Gelap pekat, kuat, sangat mewah','Deep dark, powerful, very luxurious','2026-11-08 10:48:37','2026-11-08 10:48:37'),(204,'a9a8947992ce2f6ade0f262f141bb5b2cd9818e98c1d9cad70ebbe3cf7eed8a8','en','Veneer Merbau','Merbau Veneer','2026-11-08 10:48:38','2026-11-08 10:48:38'),(205,'7aefbd15b8c233b946cb98420b1127ad6e1e849878dfdf2a649ee7fbd0ae82dd','en','Klasik, awet, serat indah alami','Classic, durable, beautiful natural fiber','2026-11-08 10:48:38','2026-11-08 10:48:38'),(206,'2a0a86c927789f71c412f4f35c12311385b93866c73e4bf8152d39a4cdb5ac7f','en','Veneer Jati','Teak Veneer','2026-11-08 10:48:39','2026-11-08 10:48:39'),(207,'9647d8b81f1f8f073d3767f6bd5a5342926fc2e75f92732e6eb132e3ba816b96','en','Coklat emas, elegan, tahan lama','Golden brown, elegant, durable','2026-11-08 10:48:41','2026-11-08 10:48:41'),(208,'2ff9554726dd403e6b13dedb9c27d49e929a1e51f341c02556b517e213e84a56','en','Veneer Teak','Teak Veneers','2026-11-08 10:48:42','2026-11-08 10:48:42'),(209,'bf9bcd0573e9a58b177877c48935cec7dbbabfa5ac38538bfb9190fc3e36b398','en','Terang, bersih, gaya modern minimalis','Bright, clean, modern minimalist style','2026-11-08 10:48:43','2026-11-08 10:48:43'),(210,'f741df4133ba09456989321e18e9a42fe9a7d6d50b9b06f8e78a72373ecfd2ac','en','Veneer Bambu','Bamboo Veneer','2026-11-08 10:48:43','2026-11-08 10:48:43'),(211,'ff2f01e85b0b6713ebc25bb03641de544f91f453346f590bf70b0ba5da26b6f1','en','Merah muda halus, lembut cantik','Delicate pink, soft beautiful','2026-11-08 10:48:44','2026-11-08 10:48:44'),(212,'31dcdfc7eca44e96885ed9435f2499a1d12396e9c60afa2dda5442500e304410','en','Veneer Nyatoh','Nyatoh Veneers','2026-11-08 10:48:44','2026-11-08 10:48:44'),(213,'e58948e1e267daa5c4452a999e777dbf218804f86c7fbede892c9af8fa430b69','en','Coklat muda, serat lembut merata','Light brown, soft fibers evenly distributed','2026-11-08 10:48:45','2026-11-08 10:48:45'),(214,'7cae65465dd50fd686f9e4ebebf155dee3282b8dc3717ad275274c06e50846a8','en','Veneer Meranti','Meranti Veneers','2026-11-08 10:48:46','2026-11-08 10:48:46'),(215,'6253464294dd892758ce9da7e0e24aa163227a0f1fcc87a3aee575ae10d36c0c','en','Merah kaya, mewah, serat halus','Rich red, luxurious, fine grain','2026-11-08 10:48:47','2026-11-08 10:48:47'),(216,'ec599a9ab64fadedcc9990af2440c23830cecdbe3c4000212efad14ae463018c','en','Veneer Meganyatoh','Meganyatoh Veneers','2026-11-08 10:48:47','2026-11-08 10:48:47'),(217,'b879fb3119f06d5d0b2eaa2af0fd72527a23ec30bf272c8f74e30dd687cc23c7','en','Sambungan kuat, stabil presisi','Strong connection, stable precision','2026-11-08 10:48:48','2026-11-08 10:48:48'),(218,'8f9552935f1aa6a35942d17c3b46535c4878ffba55dc2559a5862084e6328121','en','Finger Joint Laminating','Finger Joint Laminating','2026-11-08 10:48:49','2026-11-08 10:48:49'),(219,'a35a20cc00aec322213e1a8fde4bda723c3a01047fced0e5de341ec703669712','en','engineering_wood','engineering_wood','2026-11-08 10:48:50','2026-11-08 10:48:50'),(220,'5cf54e2cf505859be10f74b215bfc64ddecd6961f38e8f54f5c06975d0e0e6d5','en','pintu padat, kokoh, anti melengkung','solid, sturdy, anti-curving door','2026-11-08 10:48:51','2026-11-08 10:48:51'),(221,'393c3b6ba772587c3c783b17a29c3760bc0681bd9744181e15564365f504e1e9','en','Door Core','Door Cores','2026-11-08 10:48:52','2026-11-08 10:48:52');
/*!40000 ALTER TABLE `translation_caches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Terrawood','admin@terrawood.co.id','$2y$12$BsdkxV6ZCo5DlL9PlqmycOJAHgLTUUV00wCFJ8xz4wMcgEUxtyFJW',NULL,'2026-11-08 03:15:41','2026-11-08 03:35:24');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wood_materials`
--

DROP TABLE IF EXISTS `wood_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wood_materials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `subtitle` varchar(150) DEFAULT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'solid_wood',
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wood_materials`
--

LOCK TABLES `wood_materials` WRITE;
/*!40000 ALTER TABLE `wood_materials` DISABLE KEYS */;
INSERT INTO `wood_materials` VALUES (1,'Singkil Oven','Kuat, ringan, serat halus alami','solid_wood','uploads/materials/1794158611_8YDuO_layer-2-1.webp',1,1,'2026-11-08 09:48:03','2026-11-08 10:23:31'),(2,'Merbau Oven','Keras, gelap elegan, sangat awet','solid_wood','uploads/materials/1794158612_sW9g3_layer-8-1.webp',2,1,'2026-11-08 09:48:04','2026-11-08 10:23:32'),(3,'Engineering Core','Stabil, kuat, anti melengkung','solid_wood','uploads/materials/1794158613_o0UJY_layer-3-1.webp',3,1,'2026-11-08 09:48:04','2026-11-08 10:23:34'),(6,'Kamper Keras Oven','Sangat keras, awet, tahan rayap','solid_wood','uploads/materials/1794158611_hWXqg_layer-7-1.webp',1,1,'2026-11-08 09:48:05','2026-11-08 10:23:32'),(7,'Meranti Oven','Ringan, mudah dibentuk, serat cantik','solid_wood','uploads/materials/1794158612_bhTYW_layer-4-1.webp',2,1,'2026-11-08 09:48:06','2026-11-08 10:23:33'),(16,'Samarinda Oven','Kuat, warna hangat natural','solid_wood','uploads/materials/1794158614_J7JqT_layer-5-1.webp',3,1,'2026-11-08 10:17:20','2026-11-08 10:23:34'),(17,'Nyatoh Oven','Halus, warna merah muda cantik','solid_wood','uploads/materials/1794158614_3Pq0a_layer-6-1.webp',7,1,'2026-11-08 10:17:33','2026-11-08 10:23:35'),(18,'Jati','Paling awet, mewah, tahan cuaca','solid_wood','uploads/materials/1794158615_A0D4s_layer-1-1.webp',8,1,'2026-11-08 10:17:47','2026-11-08 10:23:35'),(19,'Veneer Samarinda','Hangat, serat halus, elegan natural','veneer','uploads/materials/1794158692_Pcefj_layer-3-2.webp',9,1,'2026-11-08 10:24:52','2026-11-08 10:24:59'),(20,'Veneer Megateak','Coklat mewah, serat tegas','veneer','uploads/materials/1794158732_nnYfo_layer-5-2.webp',10,1,'2026-11-08 10:25:32','2026-11-08 10:25:32'),(21,'Veneer Merbau','Gelap pekat, kuat, sangat mewah','veneer','uploads/materials/1794158764_RDCHX_layer-2-2.webp',11,1,'2026-11-08 10:26:04','2026-11-08 10:26:04'),(22,'Veneer Jati','Klasik, awet, serat indah alami','veneer','uploads/materials/1794158795_K7Kzr_layer-6-2.webp',12,1,'2026-11-08 10:26:35','2026-11-08 10:26:35'),(23,'Veneer Teak','Coklat emas, elegan, tahan lama','veneer','uploads/materials/1794158823_DMB5w_layer-4-2.webp',13,1,'2026-11-08 10:27:03','2026-11-08 10:27:03'),(24,'Veneer Bambu','Terang, bersih, gaya modern minimalis','veneer','uploads/materials/1794158855_5axi7_layer-2-0.webp',14,1,'2026-11-08 10:27:35','2026-11-08 10:27:35'),(25,'Veneer Nyatoh','Merah muda halus, lembut cantik','veneer','uploads/materials/1794158878_vnRda_layer-7-2.webp',15,1,'2026-11-08 10:27:58','2026-11-08 10:27:58'),(26,'Veneer Meranti','Coklat muda, serat lembut merata','veneer','uploads/materials/1794158904_HVEOz_layer-1-2.webp',16,1,'2026-11-08 10:28:24','2026-11-08 10:28:24'),(27,'Veneer Meganyatoh','Merah kaya, mewah, serat halus','veneer','uploads/materials/1794158939_Vb7rR_layer-1-0.webp',17,1,'2026-11-08 10:28:59','2026-11-08 10:28:59'),(28,'Finger Joint Laminating','Sambungan kuat, stabil presisi','engineering_wood','uploads/materials/1794159053_18SJz_layer-3-0.webp',18,1,'2026-11-08 10:30:53','2026-11-08 10:30:53'),(29,'Door Core','pintu padat, kokoh, anti melengkung','engineering_wood','uploads/materials/1794159076_uxkEn_layer-4-0.webp',19,1,'2026-11-08 10:31:17','2026-11-08 10:31:17');
/*!40000 ALTER TABLE `wood_materials` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-10  0:50:56
