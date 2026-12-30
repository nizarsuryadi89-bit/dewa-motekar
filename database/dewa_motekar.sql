-- Dewa Motekar MySQL Database Dump
-- Generated from local SQLite database on 2026-12-31 06:49:23
-- Compatible with MySQL 8.0+ / MariaDB 10.3+ / phpMyAdmin
-- Ephemeral runtime table rows (cache, cache_locks, sessions, jobs, job_batches, failed_jobs, password_reset_tokens) are omitted.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;
SET time_zone = "+00:00";

START TRANSACTION;

-- --------------------------------------------------------
-- Table structure for `migrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations` (30 rows)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
  (1, '0001_01_01_000000_create_users_table', 1),
  (2, '0001_01_01_000001_create_cache_table', 1),
  (3, '0001_01_01_000002_create_jobs_table', 1),
  (4, '2026_08_24_235947_create_settings_table', 2),
  (5, '2026_08_24_235948_create_hero_sliders_table', 2),
  (6, '2026_08_24_235949_create_divisions_table', 2),
  (7, '2026_08_24_235950_create_articles_table', 2),
  (8, '2026_08_24_235951_create_events_table', 2),
  (9, '2026_08_24_235952_create_galleries_table', 2),
  (10, '2026_08_24_235953_create_services_table', 2),
  (11, '2026_08_24_235954_create_inboxes_table', 2),
  (12, '2026_08_25_001844_create_member_registrations_table', 3),
  (13, '2026_08_25_002545_create_achievements_table', 4),
  (14, '2026_08_25_004139_add_profile_fields_to_settings_table', 5),
  (15, '2026_08_25_005058_create_schedules_table', 6),
  (16, '2026_08_25_010139_add_role_to_users_table', 7),
  (17, '2026_08_25_010252_create_attendances_table', 8),
  (18, '2026_08_25_010253_create_attendance_details_table', 8),
  (19, '2026_08_25_011813_add_user_id_to_schedules_table', 9),
  (20, '2026_08_25_012238_add_portfolio_to_users_table', 10),
  (21, '2026_08_25_012239_add_user_id_to_achievements_table', 10),
  (22, '2026_08_25_012710_add_photo_to_member_registrations_table', 11),
  (23, '2026_08_25_015802_add_type_and_student_to_achievements_table', 12),
  (24, '2026_08_25_075409_add_english_translation_columns', 13),
  (25, '2026_08_25_084632_create_costumes_table', 14),
  (26, '2026_08_28_121819_add_new_fields_to_settings_table', 15),
  (27, '2026_08_28_121907_create_programs_table', 16),
  (28, '2026_08_28_122000_create_staff_table', 16),
  (29, '2026_08_28_230828_add_fields_to_member_registrations_table', 17),
  (30, '2026_10_09_141121_add_missing_english_translations_to_frontend_tables', 18);

ALTER TABLE `migrations` AUTO_INCREMENT = 31;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `photo` varchar(255) NULL DEFAULT NULL,
  `portfolio` text NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users` (2 rows)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `photo`, `portfolio`) VALUES
  (1, 'nizarsuryadi', 'nizarsuryadi89@gmail.com', NULL, '$2y$12$xg.Oy6./rpeA3NXFlp.3FOl/VcoDAm76EwDByO9aWir1Kxjau8ilS', NULL, '2026-08-24 23:53:07', '2026-08-24 23:53:07', 'admin', NULL, NULL),
  (2, 'Chris Novika Supardi, M.Pd', 'chrisno@gmail.com', NULL, '$2y$12$g26BIjOjezM0xcOEbaVi4uOwdoe.qw6/DBgN7bVeNyKU2hlAAXlJq', NULL, '2026-08-25 01:06:10', '2026-08-25 01:21:49', 'pelatih', NULL, NULL);

ALTER TABLE `users` AUTO_INCREMENT = 3;

-- --------------------------------------------------------
-- Table structure for `password_reset_tokens`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `sessions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `ip_address` varchar(45) NULL DEFAULT NULL,
  `user_agent` text NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `cache`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `cache_locks`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned NULL DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `job_batches`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext NULL,
  `cancelled_at` int NULL DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `failed_jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `settings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) NULL DEFAULT NULL,
  `logo` varchar(255) NULL DEFAULT NULL,
  `whatsapp_number` varchar(255) NULL DEFAULT NULL,
  `footer_description` text NULL,
  `facebook_url` varchar(255) NULL DEFAULT NULL,
  `instagram_url` varchar(255) NULL DEFAULT NULL,
  `youtube_url` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `about_us` text NULL,
  `vision` text NULL,
  `mission` text NULL,
  `address` varchar(255) NULL DEFAULT NULL,
  `email` varchar(255) NULL DEFAULT NULL,
  `footer_description_en` text NULL,
  `motto` varchar(255) NULL DEFAULT NULL,
  `announcement` text NULL,
  `history` longtext NULL,
  `branch_locations` text NULL,
  `organizational_structure` varchar(255) NULL DEFAULT NULL,
  `about_us_en` text NULL,
  `vision_en` text NULL,
  `mission_en` text NULL,
  `history_en` text NULL,
  `motto_en` varchar(255) NULL DEFAULT NULL,
  `announcement_en` text NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `settings` (1 rows)
INSERT INTO `settings` (`id`, `site_name`, `logo`, `whatsapp_number`, `footer_description`, `facebook_url`, `instagram_url`, `youtube_url`, `created_at`, `updated_at`, `about_us`, `vision`, `mission`, `address`, `email`, `footer_description_en`, `motto`, `announcement`, `history`, `branch_locations`, `organizational_structure`, `about_us_en`, `vision_en`, `mission_en`, `history_en`, `motto_en`, `announcement_en`) VALUES
  (1, 'Dewa Motekar', 'settings/01M0V5WYQZQXA27VC99P5Q1ZWX.jpg', '+62 812-2463-2720', 'Sanggar Tari Dewa Motekar Tasikmalaya', NULL, 'https://www.instagram.com/dewamotekar_pro/?hl=id', 'https://www.youtube.com/@DewaMotekar_pro', '2026-08-25 00:41:43', '2026-08-28 22:57:06', '<p>Dewa Motekar adalah simbol semangat, kreativitas, dan kearifan lokal yang lahir dari budaya Sunda yang kaya dan penuh makna. Melalui channel ini, kami menghadirkan berbagai konten inspiratif seputar seni, budaya, tradisi, hiburan, hingga kegiatan masyarakat yang membanggakan dari Indonesia.<br><br>Di sini kamu bisa menemukan:<br>✨ Pertunjukan seni dan budaya khas Sunda<br>✨ Dokumentasi acara dan kegiatan lokal<br>✨ Konten kreatif dan hiburan inspiratif<br>✨ Semangat kebersamaan dan gotong royong<br><br>Kami percaya bahwa budaya adalah identitas dan kebanggaan bangsa. Lewat Dewa Motekar, kami ingin memperkenalkan potensi daerah ke tingkat yang lebih luas, sekaligus melestarikan nilai-nilai tradisi untuk generasi mendatang.<br><br></p>', 'visi kami ABC', 'MISI kami ABC', 'Tasikmalaya', 'dewamotekar@gmail.com', 'Dewa Motekar Traditional Dance Studio based in Tasikmalaya, West Java, Indonesia. We are dedicated to preserving and promoting traditional Sundanese culture through various art performances and educational programs.', 'Ngamumule Budaya Sunda, Ngariksa Harta Karuhun', NULL, '<h3>Awal Mula</h3><p>Sanggar Seni Budaya Dewa Motekar didirikan dengan tujuan untuk melestarikan dan mengembangkan seni budaya Sunda. Berawal dari sekelompok pemuda yang peduli terhadap kelestarian budaya lokal di tengah arus modernisasi.</p><br><h3>Perkembangan</h3><p>Seiring berjalannya waktu, sanggar ini terus berkembang dan berpartisipasi dalam berbagai festival seni tingkat nasional maupun internasional. Kami terus berinovasi tanpa meninggalkan akar tradisi.</p>', NULL, 'settings/ZAvnzwapqN_org_chart.jpg', '<p>Dewa Motekar represents the spirit, creativity, and local wisdom of the rich and meaningful Sundanese culture. Through this channel, we share inspiring content about arts, culture, traditions, entertainment, and community activities from Indonesia.<br><br>Here you will find:<br>✨ Sundanese arts and cultural performances<br>✨ Documentation of local events and activities<br>✨ Creative content and inspiring entertainment<br>✨ A spirit of togetherness and mutual cooperation<br><br>We believe that culture is a source of national identity and pride. Through Dewa Motekar, we aim to introduce our region’s potential to a wider audience while preserving traditional values for future generations.<br><br></p>', 'Our vision ABC', 'Our mission ABC', '<h3>Our Beginnings</h3><p>Dewa Motekar Arts and Culture Studio was established to preserve and develop Sundanese arts and culture. It began with a group of young people committed to preserving local culture amid modernization.</p><br><h3>Our Development</h3><p>Over time, the studio has continued to grow and participate in national and international arts festivals. We continue to innovate while staying true to our traditional roots.</p>', 'Preserving Sundanese Culture, Protecting Our Ancestral Heritage', NULL);

ALTER TABLE `settings` AUTO_INCREMENT = 2;

-- --------------------------------------------------------
-- Table structure for `hero_sliders`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `hero_sliders`;
CREATE TABLE `hero_sliders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NULL DEFAULT NULL,
  `subtitle` varchar(255) NULL DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title_en` varchar(255) NULL DEFAULT NULL,
  `subtitle_en` text NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `hero_sliders` (3 rows)
INSERT INTO `hero_sliders` (`id`, `title`, `subtitle`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`, `title_en`, `subtitle_en`) VALUES
  (1, 'Melestarikan Seni dan Budaya Sunda', 'Dewa Motekar hadir sebagai wadah kreativitas generasi muda dalam menjaga warisan budaya leluhur.', 'sliders/joF1KMhmIe.jpg', 1, 1, '2026-08-28 13:40:32', '2026-08-28 13:40:32', 'Preserving Sundanese Arts and Culture', 'Dewa Motekar serves as a creative platform for the younger generation in preserving our ancestral cultural heritage.'),
  (2, 'Pertunjukan Berkualitas Tinggi', 'Kami menyediakan berbagai layanan kesenian mulai dari Upacara Adat hingga Tari Tradisional untuk acara Anda.', 'sliders/wLWKzaV0Yl.jpg', 2, 1, '2026-08-28 13:40:33', '2026-08-28 13:40:33', 'High Quality Performances', 'We provide various arts services ranging from Traditional Ceremonies to Traditional Dances for your events.'),
  (3, 'Bergabunglah Bersama Kami', 'Mari menjadi bagian dari keluarga besar Sanggar Seni Budaya Dewa Motekar.', 'sliders/tH5W0Gk0m7.jpg', 3, 1, '2026-08-28 13:40:34', '2026-08-28 13:40:34', 'Join Us Today', 'Let\'s become part of the Dewa Motekar Cultural Arts Studio family.');

ALTER TABLE `hero_sliders` AUTO_INCREMENT = 4;

-- --------------------------------------------------------
-- Table structure for `divisions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `divisions`;
CREATE TABLE `divisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NULL,
  `image` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name_en` varchar(255) NULL DEFAULT NULL,
  `description_en` text NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `divisions_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `divisions` (1 rows)
INSERT INTO `divisions` (`id`, `name`, `slug`, `description`, `image`, `created_at`, `updated_at`, `name_en`, `description_en`) VALUES
  (1, 'Tari Daerah', 'daerah', 'Divisi Tari Daerah', NULL, '2026-08-25 00:23:01', '2026-08-25 00:23:01', NULL, NULL);

ALTER TABLE `divisions` AUTO_INCREMENT = 2;

-- --------------------------------------------------------
-- Table structure for `articles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `articles`;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `thumbnail` varchar(255) NULL DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title_en` varchar(255) NULL DEFAULT NULL,
  `content_en` longtext NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `articles` (6 rows)
INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `thumbnail`, `is_published`, `published_at`, `created_at`, `updated_at`, `title_en`, `content_en`) VALUES
  (1, 'Resmi Diluncurkan! Sanggar Dewa Motekar Hadirkan Portal Digital Kebudayaan dan Seni', 'Launching', '<p>Sanggar Dewa Motekar secara resmi meluncurkan portal web interaktif terbarunya hari ini. Langkah ini menjadi wujud komitmen sanggar dalam memanfaatkan teknologi digital untuk melestarikan, mengembangkan, dan mempublikasikan ragam karya seni tradisi serta kreasi modern kepada masyarakat luas.</p><p>Melalui website resmi ini, masyarakat dan para pecinta seni dapat dengan mudah mengakses berbagai informasi terkait kegiatan sanggar, jadwal pementasan, dokumentasi karya, hingga pendaftaran program pelatihan seni tari, musik, teater, dan kriya.</p><p><strong>Wadah Kreativitas Tanpa Batas</strong> Ketua Sanggar Dewa Motekar menyampaikan bahwa kehadiran website ini dirancang untuk menjawab kebutuhan era digital tanpa menghilangkan akar tradisi lokal.</p><p>"Portal digital ini kami persembahkan sebagai jembatan informasi antara pelaku seni dan masyarakat. Kami ingin memastikan seni dan budaya yang lahir dari Dewa Motekar dapat dinikmati dan diakses oleh siapa saja, kapan saja," ungkapnya.</p><p><strong>Fitur-Fitur Utama Portal Dewa Motekar</strong> Website ini dirancang dengan antarmuka yang modern, responsif, dan mudah digunakan. Beberapa fitur unggulan yang dapat diakses pengunjung antara lain:</p><ol><li>Warta &amp; Kegiatan: Liputan berita terbaru seputar latihan rutin, artikel budaya, dan liputan pertunjukan.</li><li>Agenda &amp; Jadwal Pentas: Informasi jadwal pementasan mendatang lengkap dengan lokasi dan akses pendaftaran tiket.</li><li>Galeri Multimedia: Dokumentasi visual berupa foto dan video penampilan terbaik Sanggar Dewa Motekar.</li><li>Layanan &amp; Persewaan: Informasi lengkap mengenai jasa pertunjukan, workshop kebudayaan, serta persewaan alat musik dan busana adat.</li></ol><p>Dengan hadirnya platform ini, Sanggar Dewa Motekar mengundang seluruh elemen masyarakat, instansi, serta penggiat seni untuk saling berkolaborasi dan terus menghidupkan semangat berkarya.</p>', '01M0V4AF4Q1W6477J84TA11A1F.png', 1, '2026-08-25 07:05:52', '2026-08-25 00:05:58', '2026-08-25 00:15:02', NULL, NULL),
  (2, 'Melestarikan Tradisi lewat Generasi Muda: Sanggar Dewa Motekar Buka Kelas Latihan Seni Tari dan Karawitan', 'lestari', '<p>Dalam upaya meregenerasi pelaku seni dan menjaga kelestarian warisan budaya, Sanggar Dewa Motekar kembali membuka pendaftaran kelas latihan rutin untuk cabang Seni Tari Tradisional dan Karawitan (Musik Daerah). Program ini terbuka untuk anak-anak, pelajar, hingga masyarakat umum yang ingin mempelajari seni pertunjukan secara mendalam.</p><p>Kelas pelatihan ini dirancang secara terstruktur, mulai dari tingkat dasar hingga mahir, dengan dibimbing langsung oleh para instruktur dan seniman berpengalaman dari Sanggar Dewa Motekar.</p><p><strong>Kurikulum Latihan dan Pembelajaran</strong> Materi yang diajarkan tidak hanya berfokus pada teknik olah tubuh atau penguasaan alat musik semata, melainkan juga menanamkan nilai-nilai filosofi, sejarah, dan etika yang terkandung dalam setiap karya seni.</p><p>Beberapa program latihan yang dibuka meliputi:</p><ol><li>Kelas Tari Tradisional &amp; Kreasi: Pengenalan gerak dasar, wiraga, wirama, dan wirasa untuk berbagai tarian daerah.</li><li>Kelas Karawitan &amp; Musik Etnik: Pelatihan penabuhan instrumen gamelan, teknik vokal/pesindenan, dan eksplorasi musik perkusi modern-tradisional.</li><li>Kelas Olah Vokal &amp; Seni Peran: Pembekalan teknik panggung untuk mendukung pementasan kolaboratif.</li></ol><p><strong>Jadwal dan Lokasi Latihan</strong> Kegiatan latihan rutin dilaksanakan setiap akhir pekan (Sabtu dan Minggu) bertempat di Sanggar Utama Dewa Motekar. Selain latihan berkala, para peserta didik yang berprestasi juga akan diikutsertakan dalam berbagai pementasan resmi, festival seni, dan ajang kebudayaan daerah.</p><p>Bagi masyarakat yang berminat bergabung atau ingin mengikutsertakan putra-putrinya, pendaftaran dapat dilakukan secara online melalui form kontak di portal resmi ini atau langsung menghubungi sekretariat Sanggar Dewa Motekar.</p>', '01M0V4DCZJ0FRBA15MTXHCY19F.png', 1, NULL, '2026-08-25 00:16:38', '2026-08-25 00:16:38', NULL, NULL),
  (3, 'Pentingnya Menjaga Warisan Budaya Nusantara di Era Digital', 'pentingnya-menjaga-warisan-budaya-nusantara-di-era-digital-17879248200', '<p>Di era digital yang serba cepat ini, kebudayaan lokal seringkali terpinggirkan oleh budaya populer global. Oleh karena itu, generasi muda memiliki peran krusial dalam menjaga eksistensi kesenian tradisional.</p><p>Sanggar Dewa Motekar secara aktif mengajak pemuda-pemudi untuk tidak hanya mengenal, tetapi juga mempraktikkan kesenian daerah. Dengan pendekatan yang relevan dan memanfaatkan teknologi, pelestarian budaya menjadi lebih menarik dan mudah diakses oleh semua kalangan.</p>', 'articles/GJpzBGk14c.jpg', 1, '2026-08-04 13:47:00', '2026-08-28 13:47:00', '2026-08-28 13:47:00', 'The Importance of Preserving Archipelago Cultural Heritage in the Digital Era', '<p>In this fast-paced digital era, local culture is often marginalized by global popular culture. Therefore, the younger generation plays a crucial role in maintaining the existence of traditional arts.</p><p>Dewa Motekar Studio actively invites young people to not only know, but also practice regional arts. With a relevant approach and utilizing technology, cultural preservation becomes more interesting and easily accessible to all groups.</p>'),
  (4, 'Mengenal Lebih Dekat Filosofi Tari Merak Jawa Barat', 'mengenal-lebih-dekat-filosofi-tari-merak-jawa-barat-17879248211', '<p>Tari Merak merupakan salah satu tarian kreasi baru yang mengekspresikan kehidupan burung merak. Diciptakan oleh seniman Sunda, tarian ini menonjolkan gerakan yang anggun dan kostum yang megah berwarna-warni.</p><p>Setiap gerakan dalam Tari Merak memiliki makna keindahan dan kebanggaan. Tarian ini sering dipentaskan dalam acara penyambutan tamu agung maupun upacara adat, memberikan kesan sakral sekaligus menghibur.</p>', 'articles/yxRVkHooBR.jpg', 1, '2026-08-11 13:47:01', '2026-08-28 13:47:01', '2026-08-28 13:47:01', 'Getting to Know the Philosophy of West Java Peacock Dance', '<p>Peacock Dance is one of the new creation dances that expresses the life of a peacock. Created by Sundanese artists, this dance highlights graceful movements and magnificent, colorful costumes.</p><p>Every movement in the Peacock Dance has a meaning of beauty and pride. This dance is often performed at welcoming ceremonies for distinguished guests as well as traditional ceremonies, giving a sacred yet entertaining impression.</p>'),
  (5, 'Sukses Digelar: Pagelaran Seni Akhir Tahun 2025', 'sukses-digelar-pagelaran-seni-akhir-tahun-2025-17879248222', '<p>Pagelaran seni akhir tahun yang diselenggarakan oleh Sanggar Dewa Motekar berlangsung meriah. Ratusan penonton memadati gedung pertunjukan untuk menyaksikan berbagai atraksi budaya, mulai dari tari-tarian, musik tradisional, hingga teater daerah.</p><p>Acara ini juga menjadi ajang evaluasi bagi para anggota sanggar untuk menunjukkan hasil latihan mereka selama setahun penuh. Dukungan dari pemerintah setempat turut menyukseskan acara tahunan ini.</p>', 'articles/k2wgInagta.jpg', 1, '2026-08-01 13:47:02', '2026-08-28 13:47:02', '2026-08-28 13:47:02', 'Successfully Held: 2025 Year-End Art Performance', '<p>The year-end art performance organized by Dewa Motekar Studio was a great success. Hundreds of spectators packed the theater to watch various cultural attractions, ranging from dances, traditional music, to regional theater.</p><p>This event also serves as an evaluation arena for studio members to show the results of their training for a full year. Support from the local government also contributed to the success of this annual event.</p>'),
  (6, 'Alat Musik Tradisional yang Wajib Kamu Ketahui', 'alat-musik-tradisional-yang-wajib-kamu-ketahui-17879248223', '<p>Indonesia kaya akan alat musik tradisional, dan Jawa Barat memiliki beberapa instrumen yang sangat ikonik, seperti Angklung, Karinding, dan Suling bambu. Alat musik ini tidak hanya menghasilkan nada yang indah, tetapi juga memiliki nilai historis yang dalam.</p><p>Dalam kelas musik di Dewa Motekar, siswa diajarkan cara membuat dan memainkan instrumen-instrumen ini, memastikan bahwa keterampilan tradisional ini diturunkan ke generasi berikutnya.</p>', 'articles/4D8OQjBPZV.jpg', 1, '2026-08-07 13:47:02', '2026-08-28 13:47:02', '2026-08-28 13:47:02', 'Traditional Musical Instruments You Must Know', '<p>Indonesia is rich in traditional musical instruments, and West Java has some very iconic instruments, such as Angklung, Karinding, and bamboo Flute. These musical instruments not only produce beautiful tones, but also have deep historical value.</p><p>In music classes at Dewa Motekar, students are taught how to make and play these instruments, ensuring that these traditional skills are passed down to the next generation.</p>');

ALTER TABLE `articles` AUTO_INCREMENT = 7;

-- --------------------------------------------------------
-- Table structure for `events`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NULL DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `description` text NULL,
  `poster` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name_en` varchar(255) NULL DEFAULT NULL,
  `description_en` text NULL,
  `location_en` varchar(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `events` (3 rows)
INSERT INTO `events` (`id`, `name`, `slug`, `event_date`, `event_time`, `location`, `description`, `poster`, `created_at`, `updated_at`, `name_en`, `description_en`, `location_en`) VALUES
  (1, 'Festival Tari Tradisional Jawa Barat 2026', 'festival-tari-tradisional-jawa-barat-2026-17879249510', '2026-09-12', '19:00:00', 'Gedung Sate, Bandung', '<p>Saksikan penampilan memukau dari puluhan sanggar tari se-Jawa Barat. Acara ini diselenggarakan untuk melestarikan kebudayaan lokal.</p>', 'events/4IHVVz21Bo.jpg', '2026-08-28 13:49:11', '2026-08-28 13:49:11', 'West Java Traditional Dance Festival 2026', '<p>Witness stunning performances from dozens of dance studios across West Java. This event is held to preserve local culture.</p>', 'Gedung Sate, Bandung'),
  (2, 'Workshop Pembuatan Wayang Golek', 'workshop-pembuatan-wayang-golek-17879249521', '2026-09-02', '09:00:00', 'Padepokan Seni Dewa Motekar', '<p>Pelajari teknik dasar membuat Wayang Golek dari ahlinya langsung. Workshop ini terbuka untuk umum dan tidak dipungut biaya (gratis).</p>', 'events/p9oduNM08B.jpg', '2026-08-28 13:49:12', '2026-08-28 13:49:12', 'Wayang Golek Making Workshop', '<p>Learn the basic techniques of making Wayang Golek directly from the experts. This workshop is open to the public and free of charge.</p>', 'Dewa Motekar Art Center'),
  (3, 'Malam Puncak Kesenian Sunda', 'malam-puncak-kesenian-sunda-17879249532', '2026-08-18', '20:00:00', 'Alun-Alun Kota Cimahi', '<p>Malam puncak apresiasi seni budaya Sunda yang dimeriahkan oleh berbagai seniman lokal dan penampilan khusus dari Sanggar Dewa Motekar.</p>', 'events/lY28JTRwHK.jpg', '2026-08-28 13:49:13', '2026-08-28 13:49:13', 'Sundanese Arts Peak Night', '<p>The peak night of appreciation for Sundanese arts and culture enlivened by various local artists and special performances by Dewa Motekar Studio.</p>', 'Cimahi City Square');

ALTER TABLE `events` AUTO_INCREMENT = 4;

-- --------------------------------------------------------
-- Table structure for `galleries`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `galleries`;
CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'photo',
  `image` varchar(255) NULL DEFAULT NULL,
  `youtube_url` varchar(255) NULL DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title_en` varchar(255) NULL DEFAULT NULL,
  `description_en` text NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `galleries` (8 rows)
INSERT INTO `galleries` (`id`, `title`, `type`, `image`, `youtube_url`, `sort_order`, `created_at`, `updated_at`, `title_en`, `description_en`) VALUES
  (1, ' JUARA 2 TARI KREASI FLS3N TINGKAT PROVINSI JAWA BARAT JENJANG SD TAHUN 2025', 'video', '01M0V559QV6SQAQ5V8J5C43XQR.png', 'https://www.youtube.com/watch?v=UW_fg-NkaE4&t=2s', 1, '2026-08-25 00:29:41', '2026-08-25 03:21:30', NULL, NULL),
  (2, ' JUARA 2 TINGKAT NASIONAL KATEGORI SD 123 - SHAIMA ', 'video', NULL, 'https://www.youtube.com/watch?v=4v1wxiWVou4', 2, '2026-08-25 00:38:50', '2026-08-25 00:38:50', NULL, NULL),
  (3, 'Pementasan Tari Merak', 'image', 'galleries/ayMPOEEAKV.jpg', NULL, 3, '2026-08-28 13:42:49', '2026-08-28 13:42:49', 'Peacock Dance Performance', NULL),
  (4, 'Latihan Rutin Mingguan', 'image', 'galleries/xv1vWbXDqd.jpg', NULL, 4, '2026-08-28 13:42:50', '2026-08-28 13:42:50', 'Weekly Routine Practice', NULL),
  (5, 'Penampilan Spesial HUT RI', 'image', 'galleries/8z9NbgARJT.jpg', NULL, 5, '2026-08-28 13:42:51', '2026-08-28 13:42:51', 'Independence Day Special Performance', NULL),
  (6, 'Kunjungan Budaya ke Desa Adat', 'image', 'galleries/0I3QKlYKWn.jpg', NULL, 6, '2026-08-28 13:42:51', '2026-08-28 13:42:51', 'Cultural Visit to Traditional Village', NULL),
  (7, 'Dokumentasi Lengkap Pagelaran Seni', 'video', 'galleries/US0RtMImsH.jpg', 'https://www.youtube.com/watch?v=UW_fg-NkaE4', 7, '2026-08-28 13:42:52', '2026-08-28 13:42:52', 'Full Documentation of Art Performance', NULL),
  (8, 'Workshop Seni Tari Tradisional', 'image', 'galleries/v6SRbkARB2.jpg', NULL, 8, '2026-08-28 13:42:53', '2026-08-28 13:42:53', 'Traditional Dance Workshop', NULL);

ALTER TABLE `galleries` AUTO_INCREMENT = 9;

-- --------------------------------------------------------
-- Table structure for `services`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(15,2) NULL DEFAULT NULL,
  `image` varchar(255) NULL DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name_en` varchar(255) NULL DEFAULT NULL,
  `description_en` text NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `inboxes`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `inboxes`;
CREATE TABLE `inboxes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NULL DEFAULT NULL,
  `phone` varchar(255) NULL DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `costumes`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `costumes`;
CREATE TABLE `costumes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_en` varchar(255) NULL DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NULL,
  `description_en` text NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `size` varchar(255) NULL DEFAULT NULL,
  `stock` int NOT NULL DEFAULT 1,
  `image` varchar(255) NULL DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `costumes_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `costumes` (4 rows)
INSERT INTO `costumes` (`id`, `name`, `name_en`, `slug`, `description`, `description_en`, `price`, `size`, `stock`, `image`, `is_available`, `created_at`, `updated_at`) VALUES
  (1, 'Kostum Tari Merak', 'Peacock Dance Costume', 'kostum-tari-merak', 'Kostum tari merak lengkap dengan mahkota, sayap, dan kemben. Cocok untuk acara penyambutan atau festival.', 'Complete peacock dance costume including crown, wings, and torso wrap. Suitable for welcoming events or festivals.', 250000, 'M, L, XL', 5, 'costumes/k3oGHKuIQ1.jpg', 1, '2026-08-28 14:09:37', '2026-08-28 14:09:37'),
  (2, 'Kostum Lengser', 'Lengser Costume', 'kostum-lengser', 'Kostum tradisional Aki Lengser untuk upacara adat pernikahan (Mapag Panganten).', 'Traditional Aki Lengser costume for wedding ceremonies (Mapag Panganten).', 150000, 'L, XL', 2, 'costumes/YxOF4UGDFf.jpg', 1, '2026-08-28 14:09:38', '2026-08-28 14:09:38'),
  (3, 'Baju Kampret & Celana Pangsi', 'Kampret Shirt & Pangsi Pants', 'baju-kampret-celana-pangsi', 'Setelan khas Sunda untuk penampilan bela diri pencak silat atau acara budaya.', 'Typical Sundanese set for pencak silat martial arts performances or cultural events.', 100000, 'S, M, L, XL', 10, 'costumes/mKqoKMeNNY.jpg', 1, '2026-08-28 14:09:39', '2026-08-28 14:09:39'),
  (4, 'Kebaya Sunda Modern', 'Modern Sundanese Kebaya', 'kebaya-sunda-modern', 'Kebaya cantik dengan detail bordir, sudah termasuk selendang dan bawahan batik.', 'Beautiful kebaya with embroidery details, includes shawl and batik skirt.', 200000, 'M, L', 8, 'costumes/swgBiZjuQ3.jpg', 1, '2026-08-28 14:09:39', '2026-08-28 14:09:39');

ALTER TABLE `costumes` AUTO_INCREMENT = 5;

-- --------------------------------------------------------
-- Table structure for `programs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `programs`;
CREATE TABLE `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NULL,
  `image` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title_en` varchar(255) NULL DEFAULT NULL,
  `description_en` text NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `programs_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `programs` (3 rows)
INSERT INTO `programs` (`id`, `title`, `slug`, `description`, `image`, `created_at`, `updated_at`, `title_en`, `description_en`) VALUES
  (1, 'Program Pelatihan Tari Usia Dini', 'program-pelatihan-tari-usia-dini-17879253040', '<p>Program ini dirancang khusus untuk anak-anak usia 5-10 tahun untuk melatih motorik dan mengenalkan kecintaan pada budaya lokal sejak dini.</p>', 'programs/xfgTkBSXmq.jpg', '2026-08-28 13:55:04', '2026-08-28 13:55:04', 'Dance Training for Young Children', '<p>This program is designed for children aged 5–10 to develop motor skills and introduce a love of local culture from an early age.</p>'),
  (2, 'Kelas Karawitan Dewasa', 'kelas-karawitan-dewasa-17879253041', '<p>Bagi Anda yang ingin mendalami alat musik tradisional Sunda, kelas ini menawarkan pembelajaran komprehensif mulai dari dasar hingga mahir.</p>', 'programs/xhB3lgJjJ6.jpg', '2026-08-28 13:55:04', '2026-08-28 13:55:04', 'Traditional Music Classes for Adults', '<p>For those who want to explore Sundanese traditional instruments, this class offers comprehensive instruction from beginner to advanced level.</p>'),
  (3, 'Persiapan Festival Budaya Nasional', 'persiapan-festival-budaya-nasional-17879253052', '<p>Program intensif bagi anggota sanggar terpilih yang akan mewakili daerah dalam ajang kompetisi kesenian tingkat nasional.</p>', 'programs/zFDwH646rq.jpg', '2026-08-28 13:55:05', '2026-08-28 13:55:05', 'National Cultural Festival Preparation', '<p>An intensive program for selected studio members who will represent the region in national arts competitions.</p>');

ALTER TABLE `programs` AUTO_INCREMENT = 4;

-- --------------------------------------------------------
-- Table structure for `staff`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NULL DEFAULT NULL,
  `photo` varchar(255) NULL DEFAULT NULL,
  `category` enum('sanggar','manajemen','karyawan') NOT NULL DEFAULT 'sanggar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `position_en` varchar(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `staff` (10 rows)
INSERT INTO `staff` (`id`, `name`, `position`, `photo`, `category`, `created_at`, `updated_at`, `position_en`) VALUES
  (1, 'Budi Santoso', 'Ketua Sanggar', 'staff/5B7NajycpU.jpg', 'manajemen', '2026-08-28 14:12:26', '2026-08-28 14:12:26', 'Studio Director'),
  (2, 'Siti Aminah', 'Sekretaris', 'staff/jTWEtae4oS.jpg', 'manajemen', '2026-08-28 14:12:27', '2026-08-28 14:12:27', 'Secretary'),
  (3, 'Agus Rahman', 'Bendahara', 'staff/N2cARx2geI.jpg', 'manajemen', '2026-08-28 14:12:28', '2026-08-28 14:12:28', 'Treasurer'),
  (4, 'Dewi Lestari', 'Pelatih Tari', 'staff/R3F4Ks97lv.jpg', 'sanggar', '2026-08-28 14:12:28', '2026-08-28 14:12:28', 'Dance Instructor'),
  (5, 'Asep Sunandar', 'Pelatih Musik Tradisional', 'staff/YHnmzV7rbf.jpg', 'sanggar', '2026-08-28 14:12:29', '2026-08-28 14:12:29', 'Traditional Music Instructor'),
  (6, 'Rina Melati', 'Koordinator Event', 'staff/iBOgQ2vrZP.jpg', 'karyawan', '2026-08-28 14:12:30', '2026-08-28 14:12:30', 'Event Coordinator'),
  (7, 'Hendra Wijaya', 'Dokumentasi', 'staff/ReV0xYQUA9.jpg', 'karyawan', '2026-08-28 14:12:31', '2026-08-28 14:12:31', 'Documentation'),
  (8, 'Nengsih Rahayu', 'Anggota Senior', 'staff/VDt99VXuBX.jpg', 'sanggar', '2026-08-28 14:12:32', '2026-08-28 14:12:32', 'Senior Member'),
  (9, 'Jajang Kusnadi', 'Anggota Senior', 'staff/ktdRT2xHRL.jpg', 'sanggar', '2026-08-28 14:12:32', '2026-08-28 14:12:32', 'Senior Member'),
  (10, 'Fitriani', 'Anggota Muda', 'staff/laMLT8QlaR.jpg', 'sanggar', '2026-08-28 14:12:33', '2026-08-28 14:12:33', 'Junior Member');

ALTER TABLE `staff` AUTO_INCREMENT = 11;

-- --------------------------------------------------------
-- Table structure for `member_registrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `member_registrations`;
CREATE TABLE `member_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NULL DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `division_id` bigint unsigned NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `photo` varchar(255) NULL DEFAULT NULL,
  `class_name` varchar(255) NULL DEFAULT NULL,
  `birth_place` varchar(255) NULL DEFAULT NULL,
  `birth_date` date NULL DEFAULT NULL,
  `payment_proof` varchar(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_registrations_division_id_foreign` (`division_id`),
  CONSTRAINT `member_registrations_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `member_registrations` (1 rows)
INSERT INTO `member_registrations` (`id`, `name`, `email`, `phone`, `address`, `division_id`, `reason`, `status`, `created_at`, `updated_at`, `photo`, `class_name`, `birth_place`, `birth_date`, `payment_proof`) VALUES
  (1, 'Khanza Hafidza', 'Khanza@gmail.com', '08999770477', 'Kp. Riung Asih No. 27 RT/RW : 003/012', 1, 'ingin mengembangkan bakat', 'Diterima', '2026-08-25 00:55:50', '2026-08-25 01:29:04', 'members/01M0V8J1E0Q4Z111JKGXR8C13R.jpg', NULL, NULL, NULL, NULL);

ALTER TABLE `member_registrations` AUTO_INCREMENT = 2;

-- --------------------------------------------------------
-- Table structure for `achievements`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `achievements`;
CREATE TABLE `achievements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `organizer` varchar(255) NULL DEFAULT NULL,
  `description` text NULL,
  `image` varchar(255) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'Sanggar',
  `member_registration_id` bigint unsigned NULL DEFAULT NULL,
  `title_en` varchar(255) NULL DEFAULT NULL,
  `organizer_en` varchar(255) NULL DEFAULT NULL,
  `description_en` text NULL,
  PRIMARY KEY (`id`),
  KEY `achievements_user_id_foreign` (`user_id`),
  KEY `achievements_member_registration_id_foreign` (`member_registration_id`),
  CONSTRAINT `achievements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `achievements_member_registration_id_foreign` FOREIGN KEY (`member_registration_id`) REFERENCES `member_registrations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `achievements` (6 rows)
INSERT INTO `achievements` (`id`, `title`, `year`, `organizer`, `description`, `image`, `created_at`, `updated_at`, `user_id`, `type`, `member_registration_id`, `title_en`, `organizer_en`, `description_en`) VALUES
  (1, ' JUARA 2 TARI KREASI FLS3N TINGKAT PROVINSI JAWA BARAT JENJANG SD TAHUN 2025', '2025', 'PROVINSI', NULL, 'achievements/01M0V53CTSWDHQQNZ94CZDZJ17.png', '2026-08-25 00:28:39', '2026-08-25 00:28:39', NULL, 'Sanggar', NULL, NULL, NULL, NULL),
  (2, 'JUARA 2 TINGKAT NASIONAL KATEGORI SD 123 ', '2026', 'NASIONAL', '<p>SHAIMA (TARI GALUH RAHAYU) SANGGAR TARI DEWA MOTEKARUARA 2 TINGKAT NASIONAL KATEGORI SD 123 - SHAIMA (TARI GALUH RAHAYU) SANGGAR TARI DEWA MOTEKAR</p>', 'achievements/01M0V5KMW4WSMN6DBTYE71KD5A.png', '2026-08-25 00:37:31', '2026-08-25 00:38:00', NULL, 'Sanggar', NULL, NULL, NULL, NULL),
  (3, 'JUARA 1 TARI JAIPONG TINGKAT NASIONAL', '2024', 'KEMENTERIAN PENDIDIKAN DAN KEBUDAYAAN', 'Meraih juara pertama dalam festival tari tradisional tingkat nasional.', 'achievements/BkdMTZn6Sa.jpg', '2026-08-28 13:44:46', '2026-08-28 13:44:46', NULL, 'Sanggar', NULL, '1st PLACE NATIONAL JAIPONG DANCE', 'MINISTRY OF EDUCATION AND CULTURE', 'Won first place in the national traditional dance festival.'),
  (4, 'MEDALI EMAS FESTIVAL SENI NUSANTARA', '2023', 'PEMERINTAH PROVINSI JAWA BARAT', 'Penghargaan tertinggi untuk kategori tari kreasi baru.', 'achievements/DQ8MliDmBq.jpg', '2026-08-28 13:44:47', '2026-08-28 13:44:47', NULL, 'Sanggar', NULL, 'GOLD MEDAL ARCHIPELAGO ART FESTIVAL', 'WEST JAVA PROVINCIAL GOVERNMENT', 'Highest award for new creation dance category.'),
  (5, 'JUARA UMUM PASANGGIRI TARI SUNDA', '2022', 'DINAS PARIWISATA DAN KEBUDAYAAN', 'Berhasil memboyong piala bergilir dari Gubernur.', 'achievements/DGTTp9rp82.jpg', '2026-08-28 13:44:48', '2026-08-28 13:44:48', NULL, 'Sanggar', NULL, 'OVERALL CHAMPION OF SUNDANESE DANCE COMPETITION', 'TOURISM AND CULTURE OFFICE', 'Successfully brought home the rotating trophy from the Governor.'),
  (6, 'PENAMPILAN TERBAIK FESTIVAL BUDAYA ASIA', '2023', 'ASIAN CULTURAL ASSOCIATION', 'Mewakili Indonesia dan mendapatkan predikat penampilan paling memukau.', 'achievements/2YmBpa8llh.jpg', '2026-08-28 13:44:49', '2026-08-28 13:44:49', NULL, 'Sanggar', NULL, 'BEST PERFORMANCE ASIAN CULTURAL FESTIVAL', 'ASIAN CULTURAL ASSOCIATION', 'Represented Indonesia and received the most stunning performance title.');

ALTER TABLE `achievements` AUTO_INCREMENT = 7;

-- --------------------------------------------------------
-- Table structure for `schedules`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `schedules`;
CREATE TABLE `schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `day` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `activity` varchar(255) NOT NULL,
  `location` varchar(255) NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint unsigned NULL DEFAULT NULL,
  `activity_en` varchar(255) NULL DEFAULT NULL,
  `location_en` varchar(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schedules_user_id_foreign` (`user_id`),
  CONSTRAINT `schedules_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `schedules` (1 rows)
INSERT INTO `schedules` (`id`, `day`, `start_time`, `end_time`, `activity`, `location`, `is_active`, `created_at`, `updated_at`, `user_id`, `activity_en`, `location_en`) VALUES
  (1, 'Senin', '13:00:19', '14:00:25', 'ABC', 'Sanggar 1', 1, '2026-08-25 00:54:41', '2026-08-25 01:19:16', 2, 'ABC', 'Studio 1');

ALTER TABLE `schedules` AUTO_INCREMENT = 2;

-- --------------------------------------------------------
-- Table structure for `attendances`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `attendances`;
CREATE TABLE `attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `division_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendances_division_id_foreign` (`division_id`),
  KEY `attendances_user_id_foreign` (`user_id`),
  CONSTRAINT `attendances_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `attendances` (2 rows)
INSERT INTO `attendances` (`id`, `date`, `division_id`, `user_id`, `created_at`, `updated_at`) VALUES
  (1, '2026-08-25', 1, 1, '2026-08-25 01:05:27', '2026-08-25 01:05:27'),
  (2, '2026-08-25', 1, 2, '2026-08-25 01:20:17', '2026-08-25 01:20:17');

ALTER TABLE `attendances` AUTO_INCREMENT = 3;

-- --------------------------------------------------------
-- Table structure for `attendance_details`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `attendance_details`;
CREATE TABLE `attendance_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attendance_id` bigint unsigned NOT NULL,
  `member_registration_id` bigint unsigned NOT NULL,
  `status` enum('Hadir','Sakit','Izin','Alpa') NOT NULL DEFAULT 'Hadir',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendance_details_attendance_id_foreign` (`attendance_id`),
  KEY `attendance_details_member_registration_id_foreign` (`member_registration_id`),
  CONSTRAINT `attendance_details_attendance_id_foreign` FOREIGN KEY (`attendance_id`) REFERENCES `attendances` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_details_member_registration_id_foreign` FOREIGN KEY (`member_registration_id`) REFERENCES `member_registrations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `attendance_details` (2 rows)
INSERT INTO `attendance_details` (`id`, `attendance_id`, `member_registration_id`, `status`, `created_at`, `updated_at`) VALUES
  (1, 1, 1, 'Hadir', '2026-08-25 01:05:27', '2026-08-25 01:05:27'),
  (2, 2, 1, 'Hadir', '2026-08-25 01:20:17', '2026-08-25 01:20:17');

ALTER TABLE `attendance_details` AUTO_INCREMENT = 3;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
