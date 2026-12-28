-- Database awal website Alas Pitu (tabel + data contoh).
-- Cara pakai: buat database kosong bernama "alaspitu", lalu import file ini
-- lewat phpMyAdmin atau HeidiSQL. Langkah lengkapnya ada di README.md.
-- Isinya sama dengan hasil "php artisan migrate --seed".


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
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `login_terakhir` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'Admin Alas Pitu',NULL,'admin@alaspitu.com',NULL,NULL,'$2y$12$q/Uq8ibHn50uwKOPdp0ilucpkPhE0gC7FY6rWR0y4vWX0JloLHbXK','admin',NULL,NULL,'2026-12-28 06:37:06','2026-12-28 06:37:06');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `beranda_kontens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section` varchar(255) NOT NULL,
  `section_label` varchar(255) DEFAULT NULL,
  `section_type` varchar(255) DEFAULT NULL,
  `is_custom` tinyint(1) NOT NULL DEFAULT 0,
  `page_slug` varchar(255) NOT NULL DEFAULT 'beranda',
  `draft_content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`draft_content`)),
  `published_content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`published_content`)),
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `beranda_kontens_page_section_unique` (`page_slug`,`section`),
  KEY `beranda_kontens_page_slug_index` (`page_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `beranda_kontens` WRITE;
/*!40000 ALTER TABLE `beranda_kontens` DISABLE KEYS */;
/*!40000 ALTER TABLE `beranda_kontens` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detail_pesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint(20) unsigned NOT NULL,
  `tiket_id` bigint(20) unsigned NOT NULL,
  `jadwal_sesi_id` bigint(20) unsigned DEFAULT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `harga_satuan` int(10) unsigned NOT NULL,
  `subtotal` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_pesanan_pesanan_id_foreign` (`pesanan_id`),
  KEY `detail_pesanan_tiket_id_foreign` (`tiket_id`),
  KEY `detail_pesanan_jadwal_sesi_id_foreign` (`jadwal_sesi_id`),
  CONSTRAINT `detail_pesanan_jadwal_sesi_id_foreign` FOREIGN KEY (`jadwal_sesi_id`) REFERENCES `jadwal_sesi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `detail_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detail_pesanan_tiket_id_foreign` FOREIGN KEY (`tiket_id`) REFERENCES `tiket` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `detail_pesanan` WRITE;
/*!40000 ALTER TABLE `detail_pesanan` DISABLE KEYS */;
INSERT INTO `detail_pesanan` VALUES (1,1,1,NULL,2,25000,50000,'2026-12-28 06:37:06','2026-12-28 06:37:06'),(2,2,3,6,2,45000,90000,'2026-12-28 06:37:06','2026-12-28 06:37:06'),(3,3,2,NULL,1,80000,80000,'2026-12-28 06:37:06','2026-12-28 06:37:06');
/*!40000 ALTER TABLE `detail_pesanan` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `durasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `label` varchar(50) DEFAULT NULL,
  `deskripsi_singkat` varchar(255) DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'terbit',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `event_admin_id_foreign` (`admin_id`),
  CONSTRAINT `event_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `event` WRITE;
/*!40000 ALTER TABLE `event` DISABLE KEYS */;
INSERT INTO `event` VALUES (1,1,'Animal Show','Aksi dan tingkah lucu satwa dalam pertunjukan edukatif yang seru untuk keluarga.','images/event/animal-show.jpg','Area Animal Show','20-30 menit','2026-12-28 06:37:06','2026-12-28 06:37:06',NULL,NULL,NULL,'terbit',1,0),(2,1,'Magic Show','Pertunjukan sulap penuh kejutan! Trik ajaib, dan momen seru yang menghibur segala usia.','images/event/magic-show.jpg','Panggung Magic Show','20-30 menit','2026-12-28 06:37:06','2026-12-28 06:37:06',NULL,NULL,NULL,'terbit',1,0),(3,1,'Kowboy Show','Kowboy show adalah pertunjukan hiburan bertema koboi yang menampilkan aksi menarik, seperti pertunjukan berkuda, akrobatik, dan kisah petualangan ala koboi di tengah suasana wisata yang seru. Cocok untuk dinikmati bersama keluarga maupun teman-teman!','images/event/kowboy-show.jpg','Kowboy Teater','20-30 menit','2026-12-28 06:37:06','2026-12-28 06:37:06',NULL,NULL,NULL,'terbit',1,0),(4,1,'Mahabharata','Mahabharata adalah pertunjukan seni peran bertema kolosal yang menampilkan kisah legenda pahlawan epik, aksi pertarungan yang dramatis, serta kostum megah di tengah suasana wisata yang seru. Cocok untuk dinikmati bersama keluarga maupun teman-teman!','images/event/mahabharata.jpg','Panggung Utama','20-30 menit','2026-12-28 06:37:06','2026-12-28 06:37:06',NULL,NULL,NULL,'terbit',1,0);
/*!40000 ALTER TABLE `event` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `galeri_event` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `foto` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `galeri_event_event_id_foreign` (`event_id`),
  CONSTRAINT `galeri_event_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `event` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `galeri_event` WRITE;
/*!40000 ALTER TABLE `galeri_event` DISABLE KEYS */;
INSERT INTO `galeri_event` VALUES (1,1,'images/galeri/animal-show-1.jpg','2026-12-28 06:37:06','2026-12-28 06:37:06'),(2,1,'images/galeri/animal-show-2.jpg','2026-12-28 06:37:06','2026-12-28 06:37:06'),(3,2,'images/galeri/magic-show-1.jpg','2026-12-28 06:37:06','2026-12-28 06:37:06'),(4,3,'images/galeri/kowboy-show-1.jpg','2026-12-28 06:37:06','2026-12-28 06:37:06'),(5,3,'images/galeri/kowboy-show-2.jpg','2026-12-28 06:37:06','2026-12-28 06:37:06'),(6,4,'images/galeri/mahabharata-1.jpg','2026-12-28 06:37:06','2026-12-28 06:37:06');
/*!40000 ALTER TABLE `galeri_event` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jadwal_sesi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `hari` varchar(255) NOT NULL,
  `jam` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_sesi_event_id_foreign` (`event_id`),
  CONSTRAINT `jadwal_sesi_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `event` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jadwal_sesi` WRITE;
/*!40000 ALTER TABLE `jadwal_sesi` DISABLE KEYS */;
INSERT INTO `jadwal_sesi` VALUES (1,1,'Selasa - Sabtu','09:00:00','2026-12-28 06:37:06','2026-12-28 06:37:06'),(2,2,'Senin - Jumat','10:00:00','2026-12-28 06:37:06','2026-12-28 06:37:06'),(3,2,'Senin - Jumat','13:00:00','2026-12-28 06:37:06','2026-12-28 06:37:06'),(4,2,'Senin - Jumat','15:00:00','2026-12-28 06:37:06','2026-12-28 06:37:06'),(5,3,'Sabtu','10:30:00','2026-12-28 06:37:06','2026-12-28 06:37:06'),(6,3,'Sabtu','14:00:00','2026-12-28 06:37:06','2026-12-28 06:37:06'),(7,4,'Minggu','10:30:00','2026-12-28 06:37:06','2026-12-28 06:37:06');
/*!40000 ALTER TABLE `jadwal_sesi` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_06_141157_create_admins_table',1),(5,'2026_12_06_141213_create_events_table',1),(6,'2026_12_06_141223_create_jadwal_sesis_table',1),(7,'2026_12_06_141231_create_galeri_events_table',1),(8,'2026_12_06_141241_create_tikets_table',1),(9,'2026_12_06_141247_create_pesanans_table',1),(10,'2026_12_06_141255_create_detail_pesanans_table',1),(11,'2026_12_06_141303_create_pembayarans_table',1),(12,'2026_12_08_065911_make_no_hp_nullable_in_user_table',1),(13,'2026_12_23_090000_add_profil_columns_to_admin_table',1),(14,'2026_12_24_061552_create_beranda_kontens_table',1),(15,'2026_12_24_062430_add_page_settings_to_beranda_kontens_table',1),(16,'2026_12_24_100000_add_show_columns_to_event_table',1),(17,'2026_12_25_063651_update_unique_constraint_on_beranda_kontens_table',1),(18,'2026_12_25_065523_add_custom_section_fields_to_beranda_kontens_table',1),(19,'2026_12_25_070511_add_section_type_to_beranda_kontens_table',1),(20,'2026_12_25_073144_add_is_deleted_to_beranda_kontens_table',1),(21,'2026_12_25_085844_ensure_catatan_admin_on_pembayaran_table',1),(22,'2026_12_25_160352_add_alamat_to_user_table',1),(23,'2026_12_25_161331_add_foto_profil_to_user_table',1),(24,'2026_12_25_170000_add_alasan_penolakan_to_pembayaran_table',1),(25,'2026_12_25_173852_make_user_id_nullable_in_pesanan_table',1),(26,'2026_12_25_180000_make_kuota_nullable_in_tiket_table',1),(27,'2026_12_27_140000_create_wahana_table',1),(28,'2026_12_27_150000_add_diskon_persen_to_pesanan_table',1),(29,'2026_12_27_160000_create_ulasan_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint(20) unsigned NOT NULL,
  `admin_id` bigint(20) unsigned DEFAULT NULL,
  `metode` varchar(255) NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
  `alasan_penolakan` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `tanggal_verifikasi` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayaran_pesanan_id_foreign` (`pesanan_id`),
  KEY `pembayaran_admin_id_foreign` (`admin_id`),
  CONSTRAINT `pembayaran_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pembayaran_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,NULL,'qris',55000,'bukti/contoh-bukti.jpg','menunggu',NULL,'2026-12-28 13:37:06',NULL,'2026-12-28 06:37:06','2026-12-28 06:37:06',NULL),(2,2,1,'transfer_bank',95000,'bukti/contoh-bukti.jpg','diterima',NULL,'2026-12-28 13:37:06','2026-12-28 13:37:06','2026-12-28 06:37:06','2026-12-28 06:37:06',NULL);
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kode_booking` varchar(255) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `biaya_layanan` int(10) unsigned NOT NULL DEFAULT 0,
  `diskon_persen` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `total_harga` int(10) unsigned NOT NULL,
  `status` enum('menunggu_pembayaran','menunggu_konfirmasi','terkonfirmasi','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_kode_booking_unique` (`kode_booking`),
  KEY `pesanan_user_id_foreign` (`user_id`),
  CONSTRAINT `pesanan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES (1,2,'AP20261206001','2026-12-13',NULL,5000,0,55000,'menunggu_konfirmasi','2026-12-28 06:37:06','2026-12-28 06:37:06'),(2,3,'AP20261206002','2026-12-12','Datang berdua',5000,0,95000,'terkonfirmasi','2026-12-28 06:37:06','2026-12-28 06:37:06'),(3,1,'AP20261206003','2026-12-20',NULL,5000,0,85000,'menunggu_pembayaran','2026-12-28 06:37:06','2026-12-28 06:37:06');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tiket` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL,
  `event_id` bigint(20) unsigned DEFAULT NULL,
  `nama_tiket` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `harga` int(10) unsigned NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kuota` int(10) unsigned DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tiket_admin_id_foreign` (`admin_id`),
  KEY `tiket_event_id_foreign` (`event_id`),
  CONSTRAINT `tiket_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`),
  CONSTRAINT `tiket_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `event` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tiket` WRITE;
/*!40000 ALTER TABLE `tiket` DISABLE KEYS */;
INSERT INTO `tiket` VALUES (1,1,NULL,'Tiket Masuk','Masuk',25000,'Tiket masuk kawasan wisata Alas Pitu.',1500,'nonaktif','2026-12-28 06:37:06','2026-12-28 06:37:07'),(2,1,NULL,'Tiket All Access','Paket',80000,'Masuk kawasan + akses semua wahana dan pertunjukan.',1500,'nonaktif','2026-12-28 06:37:06','2026-12-28 06:37:07'),(3,1,3,'Tiket Kowboy Show','Show',45000,'Tiket nonton Kowboy Show, pilih sesinya saat pemesanan.',1500,'nonaktif','2026-12-28 06:37:06','2026-12-28 06:37:07'),(4,1,NULL,'Tiket ATV','Wahana',25000,'Tiket naik ATV keliling kawasan.',1500,'nonaktif','2026-12-28 06:37:06','2026-12-28 06:37:07'),(5,1,NULL,'Tiket Reguler','Masuk',35000,'Kolam Renang, Mini Zoo, Aviary, Playground, Curug, Show',NULL,'aktif','2026-12-28 06:37:07','2026-12-28 06:37:07'),(6,1,NULL,'Tiket Premium','Masuk',190000,'Kolam Renang, Mini Zoo, Aviary, Playground, Curug, Show, ATV, Berkuda, Sepeda Air, Naik Kano, Flying Fox, Rainbow Slide',NULL,'aktif','2026-12-28 06:37:07','2026-12-28 06:37:07');
/*!40000 ALTER TABLE `tiket` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ulasan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `komentar` text DEFAULT NULL,
  `tampil` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ulasan_user_id_unique` (`user_id`),
  CONSTRAINT `ulasan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ulasan` WRITE;
/*!40000 ALTER TABLE `ulasan` DISABLE KEYS */;
/*!40000 ALTER TABLE `ulasan` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Desi','desi123@gmail.com',NULL,'$2y$12$XM07HeZuHhs8gpmepr9oqu1NTNe3VyFRymFKBOOune03qei9rHFWy','081234567890',NULL,NULL,NULL,'2026-12-28 06:37:06','2026-12-28 06:37:06'),(2,'Siti Nurhaliza','nurhaliza@gmail.com',NULL,'$2y$12$i2Wy5tt5Jv9CjDKSodGW5eazPUnodlVsAH.2ZRILKiDJN9HeOij4S','0812344566826',NULL,NULL,NULL,'2026-12-28 06:37:06','2026-12-28 06:37:06'),(3,'Andika Putra','andika@gmail.com',NULL,'$2y$12$W..FAnTNvQLgL/XYhqgpnOggacI1QMU9jIZSfk4gd9G0h22Nocimy','081298765432',NULL,NULL,NULL,'2026-12-28 06:37:06','2026-12-28 06:37:06');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wahana` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `deskripsi_singkat` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `jam_operasional` varchar(50) DEFAULT NULL,
  `buka` tinyint(1) NOT NULL DEFAULT 1,
  `gambar` varchar(255) DEFAULT NULL,
  `galeri` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`galeri`)),
  `unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'terbit',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wahana_admin_id_foreign` (`admin_id`),
  CONSTRAINT `wahana_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `wahana` WRITE;
/*!40000 ALTER TABLE `wahana` DISABLE KEYS */;
INSERT INTO `wahana` VALUES (1,1,'Mini Zoo','Edukasi dan Satwa','Wisata yang memadukan hiburan dan pembelajaran bersama satwa.','Minizoo menghadirkan beragam satwa yang bisa dilihat dan disapa dari dekat. Pengunjung dapat belajar tentang satwa lewat papan informasi dan sesi bersama petugas.','08.00 - 17.00',1,'images/event-minizoo.jpg',NULL,1,'terbit',1,1,'2026-12-28 06:37:07','2026-12-28 06:37:07'),(2,1,'Cowboy Teater','Pertunjukan','Pertunjukan yang menarik dan menghibur',NULL,'08.00 - 17.00',1,'images/event-cowboy.jpg',NULL,1,'terbit',1,2,'2026-12-28 06:37:07','2026-12-28 06:37:07'),(3,1,'Edutaiment','Edukasi dan Satwa','Wisata yang memadukan hiburan dan pembelajaran.',NULL,'08.00 - 17.00',1,'images/event-edutaiment.jpg',NULL,1,'terbit',1,3,'2026-12-28 06:37:07','2026-12-28 06:37:07'),(4,1,'WaterPark','Wisata Air','Wisata yang memadukan hiburan dan pembelajaran.',NULL,'08.00 - 17.00',1,'images/event-waterpark.jpg',NULL,1,'terbit',1,4,'2026-12-28 06:37:07','2026-12-28 06:37:07');
/*!40000 ALTER TABLE `wahana` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

