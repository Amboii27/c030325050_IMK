-- =====================================================================
-- SQL Import Ready (phpMyAdmin / MySQL XAMPP)
-- Database: portal_akademi_keperawatan
-- Portal Akademi Keperawatan — Modul Jadwal Pelatihan dan Sertifikasi
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `portal_akademi_keperawatan`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `portal_akademi_keperawatan`;

-- 1. users (Autentikasi Admin)
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. trainings (Data Utama Pelatihan & Sertifikasi)
CREATE TABLE IF NOT EXISTS `trainings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Pelatihan Klinis',
  `description` text NOT NULL,
  `instructor` varchar(150) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `location` varchar(200) NOT NULL,
  `quota` int unsigned DEFAULT NULL,
  `certification_name` varchar(150) DEFAULT NULL,
  `registration_deadline` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trainings_slug_unique` (`slug`),
  KEY `trainings_category_index` (`category`),
  KEY `trainings_start_date_index` (`start_date`),
  KEY `trainings_status_index` (`status`),
  KEY `trainings_is_featured_index` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. instructors (Data Instruktur / Pemateri)
CREATE TABLE IF NOT EXISTS `instructors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `specialization` varchar(120) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `instructors_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. participants (Data Peserta Pelatihan)
CREATE TABLE IF NOT EXISTS `participants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `identifier_number` varchar(50) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `institution` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `participants_identifier_number_unique` (`identifier_number`),
  UNIQUE KEY `participants_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. training_schedules (Jadwal Pelatihan per Gelombang)
CREATE TABLE IF NOT EXISTS `training_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `training_id` bigint unsigned NOT NULL,
  `instructor_id` bigint unsigned DEFAULT NULL,
  `batch_name` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `schedule_time` varchar(80) DEFAULT NULL,
  `location` varchar(200) NOT NULL,
  `quota` int unsigned NOT NULL DEFAULT 30,
  `status` varchar(20) NOT NULL DEFAULT 'buka',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `training_schedules_training_id_foreign` (`training_id`),
  KEY `training_schedules_instructor_id_foreign` (`instructor_id`),
  KEY `training_schedules_start_date_index` (`start_date`),
  KEY `training_schedules_status_index` (`status`),
  CONSTRAINT `training_schedules_training_id_foreign`
    FOREIGN KEY (`training_id`) REFERENCES `trainings` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `training_schedules_instructor_id_foreign`
    FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. registrations (Pendaftaran Peserta & Status Sertifikasi)
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `training_schedule_id` bigint unsigned NOT NULL,
  `participant_id` bigint unsigned NOT NULL,
  `registration_code` varchar(40) NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) NOT NULL DEFAULT 'terdaftar',
  `certification_status` varchar(20) NOT NULL DEFAULT 'belum',
  `certificate_number` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrations_registration_code_unique` (`registration_code`),
  UNIQUE KEY `registrations_certificate_number_unique` (`certificate_number`),
  UNIQUE KEY `registrations_schedule_participant_unique` (`training_schedule_id`, `participant_id`),
  KEY `registrations_participant_id_foreign` (`participant_id`),
  KEY `registrations_status_index` (`status`),
  KEY `registrations_certification_status_index` (`certification_status`),
  CONSTRAINT `registrations_training_schedule_id_foreign`
    FOREIGN KEY (`training_schedule_id`) REFERENCES `training_schedules` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `registrations_participant_id_foreign`
    FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. news (Berita Akademik)
CREATE TABLE IF NOT EXISTS `news` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Akademik',
  `summary` varchar(300) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_slug_unique` (`slug`),
  KEY `news_category_index` (`category`),
  KEY `news_status_index` (`status`),
  KEY `news_published_at_index` (`published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. announcements (Pengumuman Resmi)
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `summary` varchar(300) DEFAULT NULL,
  `content` text NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `announcements_slug_unique` (`slug`),
  KEY `announcements_status_index` (`status`),
  KEY `announcements_published_at_index` (`published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Contoh (Seed) Terhubung
INSERT IGNORE INTO `instructors` (`id`, `name`, `email`, `phone`, `specialization`, `bio`, `created_at`, `updated_at`) VALUES
(1, '[Nama Instruktur Kegawatdaruratan Placeholder]', 'instruktur.btcls@example.test', '[Nomor Kontak Placeholder 1]', 'Keperawatan Gawat Darurat & BTCLS', 'Pengajar simulasi klinis kegawatdaruratan trauma dan kardiovaskular.', NOW(), NOW()),
(2, '[Nama Instruktur Medikal Bedah Placeholder]', 'instruktur.luka@example.test', '[Nomor Kontak Placeholder 2]', 'Perawatan Luka Modern', 'Instruktur praktik perawatan luka berbasis moist wound healing.', NOW(), NOW()),
(3, '[Nama Instruktur Keperawatan Kritis Placeholder]', 'instruktur.icu@example.test', '[Nomor Kontak Placeholder 3]', 'Keperawatan Kritis & ICU', 'Pemateri workshop pemantauan hemodinamik dan penanganan pasien kritis.', NOW(), NOW());

INSERT IGNORE INTO `trainings` (`id`, `title`, `slug`, `category`, `description`, `instructor`, `start_date`, `end_date`, `location`, `quota`, `certification_name`, `registration_deadline`, `status`, `is_featured`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Basic Trauma Cardiac Life Support (BTCLS)', 'btcls-gelombang-2-2026', 'Sertifikasi', 'Program BTCLS dirancang untuk meningkatkan kompetensi klinis dalam menangani kegawatdaruratan trauma dan kardiovaskular.', '[Nama Instruktur Kegawatdaruratan Placeholder]', '2026-02-24', '2026-02-28', '[Gedung Laboratorium Keperawatan - Placeholder]', 30, '[Nama Sertifikat BTCLS / Lembaga Penguji Placeholder]', '2026-02-20', 'buka', 1, 'images/training-btcls.jpg', NOW(), NOW()),
(2, 'Certified Basic Wound Care Nurse', 'certified-basic-wound-care-nurse', 'Pelatihan Klinis', 'Pelatihan pengkajian luka, pemilihan balutan modern, dan pencegahan infeksi berbasis moist wound healing.', '[Nama Instruktur Medikal Bedah Placeholder]', '2026-03-10', '2026-03-12', '[Ruang Simulasi Klinik / Daring Placeholder]', 25, '[Nama Sertifikat Perawatan Luka Placeholder]', '2026-03-05', 'buka', 1, 'images/training-wound-care.jpg', NOW(), NOW()),
(3, 'Keperawatan Kritis & Pemantauan ICU', 'keperawatan-kritis-pemantauan-icu', 'Workshop', 'Workshop pemantauan hemodinamik dasar dan penanganan pasien kritis di ruang rawat intensif.', '[Nama Instruktur Keperawatan Kritis Placeholder]', '2026-03-22', '2026-03-23', '[Laboratorium Simulasi Kritis - Placeholder]', 20, '[Sertifikat Workshop Keperawatan Kritis Placeholder]', '2026-03-18', 'segera', 1, 'images/training-icu.jpg', NOW(), NOW());

INSERT IGNORE INTO `training_schedules` (`id`, `training_id`, `instructor_id`, `batch_name`, `start_date`, `end_date`, `schedule_time`, `location`, `quota`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Gelombang II - 2026', '2026-02-24', '2026-02-28', '08.00 - 16.00 WITA', '[Gedung Laboratorium Keperawatan - Placeholder]', 30, 'buka', NOW(), NOW()),
(2, 2, 2, 'Gelombang I - 2026', '2026-03-10', '2026-03-12', '08.30 - 15.30 WITA', '[Ruang Simulasi Klinik / Daring Placeholder]', 25, 'buka', NOW(), NOW()),
(3, 3, 3, 'Batch I - 2026', '2026-03-22', '2026-03-23', '08.00 - 15.00 WITA', '[Laboratorium Simulasi Kritis - Placeholder]', 20, 'segera', NOW(), NOW());

INSERT IGNORE INTO `participants` (`id`, `full_name`, `identifier_number`, `email`, `phone`, `institution`, `created_at`, `updated_at`) VALUES
(1, 'Peserta Contoh 1', 'PSR-2026-001', 'peserta1@example.test', '0800-0000-0001', '[Nama Resmi Akademi Keperawatan]', NOW(), NOW()),
(2, 'Peserta Contoh 2', 'PSR-2026-002', 'peserta2@example.test', '0800-0000-0002', '[Nama Resmi Akademi Keperawatan]', NOW(), NOW()),
(3, 'Peserta Contoh 3', 'PSR-2026-003', 'peserta3@example.test', '0800-0000-0003', '[Mitra Layanan Kesehatan Placeholder]', NOW(), NOW()),
(4, 'Peserta Contoh 4', 'PSR-2026-004', 'peserta4@example.test', '0800-0000-0004', '[Nama Resmi Akademi Keperawatan]', NOW(), NOW());

INSERT IGNORE INTO `registrations` (`id`, `training_schedule_id`, `participant_id`, `registration_code`, `registered_at`, `status`, `certification_status`, `certificate_number`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'REG-2026-0001', NOW(), 'diterima', 'proses', NULL, NOW(), NOW()),
(2, 1, 2, 'REG-2026-0002', NOW(), 'selesai', 'lulus', 'CERT-BTCLS-2026-0001', NOW(), NOW()),
(3, 2, 3, 'REG-2026-0003', NOW(), 'terdaftar', 'belum', NULL, NOW(), NOW()),
(4, 2, 4, 'REG-2026-0004', NOW(), 'diterima', 'proses', NULL, NOW(), NOW());
