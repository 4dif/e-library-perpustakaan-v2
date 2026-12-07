-- =====================================================================
--  Database  : perpustakaan
--  Aplikasi  : E-Library Kompleks TNI (Modul Web Programming - Laravel 11)
--  Isi       : struktur seluruh tabel sesuai file migration modul
--              + 1 user admin (sama dengan UserSeeder)
--  Login     : admin@example.com / password
--
--  Cara pakai (pilih SALAH SATU, jangan dua-duanya):
--   A. Import file ini lewat phpMyAdmin / HeidiSQL, ATAU
--   B. Jalankan: php artisan migrate --seed
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `perpustakaan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `perpustakaan`;

DROP TABLE IF EXISTS `pinjam_detail`, `pinjam`, `booking_detail`, `booking`, `temp`, `buku`, `kategori`,
  `failed_jobs`, `job_batches`, `jobs`, `cache_locks`, `cache`, `sessions`, `password_reset_tokens`,
  `users`, `migrations`;

-- ---------------------------------------------------------------------
-- migrations
-- ---------------------------------------------------------------------
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_12_01_000001_create_kategori_table', 1),
(5, '2024_12_01_000002_create_buku_table', 1),
(6, '2024_12_01_000003_create_temp_table', 1),
(7, '2024_12_01_000004_create_booking_table', 1),
(8, '2024_12_01_000005_create_booking_detail_table', 1),
(9, '2024_12_01_000006_create_pinjam_table', 1),
(10, '2024_12_01_000007_create_pinjam_detail_table', 1);

-- ---------------------------------------------------------------------
-- users (Pertemuan 1 - migration users dimodifikasi)
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(128) NOT NULL,
  `alamat` text NOT NULL,
  `email` varchar(128) NOT NULL,
  `image` varchar(128) DEFAULT NULL,
  `password` varchar(256) NOT NULL,
  `role_id` int NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `nama`, `alamat`, `email`, `image`, `password`, `role_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Jakarta', 'admin@example.com', 'profil-pic/default.jpg', '$2y$12$s3TuW05yYTTZ7rQpno2aUuN6TNc/X17Avt5d5WuT.5CNQVpg7TemS', 1, 1, NOW(), NOW());

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- cache & jobs (bawaan Laravel 11, dipakai SESSION/CACHE/QUEUE = database)
-- ---------------------------------------------------------------------
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- kategori (Pertemuan 3)
-- ---------------------------------------------------------------------
CREATE TABLE `kategori` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- buku (Pertemuan 3)
-- ---------------------------------------------------------------------
CREATE TABLE `buku` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul_buku` varchar(128) NOT NULL,
  `id_kategori` int unsigned NOT NULL,
  `pengarang` varchar(64) NOT NULL,
  `penerbit` varchar(64) NOT NULL,
  `tahun_terbit` year NOT NULL,
  `isbn` varchar(64) NOT NULL,
  `stok` int unsigned NOT NULL,
  `dipinjam` int unsigned NOT NULL,
  `dibooking` int unsigned NOT NULL,
  `image` varchar(256) NOT NULL DEFAULT 'cover-buku/book-default-cover.jpg',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- temp / keranjang (Pertemuan 6)
-- ---------------------------------------------------------------------
CREATE TABLE `temp` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_buku` int unsigned NOT NULL,
  `id_user` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- booking (Pertemuan 6)
-- ---------------------------------------------------------------------
CREATE TABLE `booking` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_booking` varchar(255) NOT NULL,
  `tgl_booking` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `batas_ambil` datetime NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_id_booking_unique` (`id_booking`),
  KEY `booking_id_user_foreign` (`id_user`),
  CONSTRAINT `booking_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- booking_detail (Pertemuan 6)
-- ---------------------------------------------------------------------
CREATE TABLE `booking_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_booking` varchar(255) NOT NULL,
  `id_buku` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_detail_id_buku_foreign` (`id_buku`),
  CONSTRAINT `booking_detail_id_buku_foreign` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- pinjam (Pertemuan 6)
-- ---------------------------------------------------------------------
CREATE TABLE `pinjam` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_pinjam` varchar(255) NOT NULL,
  `tgl_pinjam` timestamp NOT NULL,
  `id_booking` varchar(255) NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  `total_denda` decimal(10,2) NOT NULL DEFAULT '0.00',
  `id_petugas_pinjam` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pinjam_no_pinjam_unique` (`no_pinjam`),
  KEY `pinjam_id_user_foreign` (`id_user`),
  CONSTRAINT `pinjam_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- pinjam_detail (Pertemuan 6)
-- ---------------------------------------------------------------------
CREATE TABLE `pinjam_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_pinjam` varchar(255) NOT NULL,
  `id_buku` bigint unsigned NOT NULL,
  `tgl_kembali` timestamp NULL DEFAULT NULL,
  `tgl_pengembalian` timestamp NULL DEFAULT NULL,
  `status` enum('Pinjam','Kembali') NOT NULL,
  `denda` decimal(10,2) NOT NULL,
  `lama_pinjam` int NOT NULL,
  `id_petugas_kembali` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pinjam_detail_no_pinjam_foreign` (`no_pinjam`),
  KEY `pinjam_detail_id_buku_foreign` (`id_buku`),
  CONSTRAINT `pinjam_detail_no_pinjam_foreign` FOREIGN KEY (`no_pinjam`) REFERENCES `pinjam` (`no_pinjam`),
  CONSTRAINT `pinjam_detail_id_buku_foreign` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
