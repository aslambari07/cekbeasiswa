-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Des 2026 pada 19.46
-- Versi server: 8.0.40-0ubuntu0.22.04.1
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cekbeasiswa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `subject_type`, `subject_id`, `description`, `ip_address`, `metadata`, `created_at`) VALUES
(1, 1, 'system.seeded', NULL, NULL, 'Inisialisasi data awal platform CEK BEASISWA', NULL, NULL, '2026-12-05 10:46:52'),
(2, 2, 'auth.login', NULL, NULL, 'Ahmad Fauzi berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-05 11:04:17'),
(3, 2, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-05 11:05:01'),
(4, 6, 'auth.login', NULL, NULL, 'Siti Maesaroh (Djarum Foundation) berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-05 11:07:42'),
(5, 6, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-05 11:08:17'),
(6, 2, 'auth.login', NULL, NULL, 'Ahmad Fauzi berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-05 11:20:04'),
(7, 2, 'student.matching_recalculated', NULL, NULL, 'Menjalankan ulang Smart Scholarship Matching Engine.', '127.0.0.1', NULL, '2026-12-05 11:22:23'),
(8, 2, 'student.matching_recalculated', NULL, NULL, 'Menjalankan ulang Smart Scholarship Matching Engine.', '127.0.0.1', NULL, '2026-12-05 11:23:08'),
(9, 6, 'auth.login', NULL, NULL, 'Siti Maesaroh (Djarum Foundation) berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-08 01:38:37'),
(10, 6, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 02:20:15'),
(11, 13, 'auth.google_register', NULL, NULL, 'Pengguna baru mendaftar melalui Google OAuth sebagai student: whaleaslam@gmail.com', '127.0.0.1', NULL, '2026-12-08 02:50:52'),
(12, NULL, 'auth.register', NULL, NULL, 'Pengguna baru mendaftar sebagai student: e2e.browser@test.id', '127.0.0.1', NULL, '2026-12-08 03:03:50'),
(13, NULL, 'auth.register', NULL, NULL, 'Pengguna baru mendaftar sebagai student: e2e.browser@test.id', '127.0.0.1', NULL, '2026-12-08 03:04:42'),
(14, NULL, 'document.uploaded', 'App\\Models\\StudentDocument', 1, 'Mengunggah dokumen E2E Browser PDF.', '127.0.0.1', NULL, '2026-12-08 03:04:45'),
(15, NULL, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:04:48'),
(16, 6, 'auth.login', NULL, NULL, 'Siti Maesaroh (Djarum Foundation) berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-08 03:04:50'),
(17, 6, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:04:56'),
(18, 1, 'auth.login', NULL, NULL, 'Budi Santoso (Admin) berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-08 03:04:58'),
(19, 1, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:05:04'),
(20, NULL, 'auth.register', NULL, NULL, 'Pengguna baru mendaftar sebagai student: e2e.browser@test.id', '127.0.0.1', NULL, '2026-12-08 03:05:52'),
(21, NULL, 'document.uploaded', 'App\\Models\\StudentDocument', 2, 'Mengunggah dokumen E2E Browser PDF.', '127.0.0.1', NULL, '2026-12-08 03:05:54'),
(22, NULL, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:05:57'),
(23, 6, 'auth.login', NULL, NULL, 'Siti Maesaroh (Djarum Foundation) berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-08 03:05:59'),
(24, 6, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:06:04'),
(25, 1, 'auth.login', NULL, NULL, 'Budi Santoso (Admin) berhasil masuk ke sistem.', '127.0.0.1', NULL, '2026-12-08 03:06:07'),
(26, 1, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:06:12'),
(27, 13, 'auth.logout', NULL, NULL, 'Pengguna keluar dari sistem.', '127.0.0.1', NULL, '2026-12-08 03:08:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `application_documents`
--

CREATE TABLE `application_documents` (
  `id` bigint UNSIGNED NOT NULL,
  `bookmark_id` bigint UNSIGNED NOT NULL,
  `scholarship_document_id` bigint UNSIGNED NOT NULL,
  `student_document_id` bigint UNSIGNED DEFAULT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `status` enum('saved','preparing_documents','ready_to_apply','applied','under_review','interview','accepted','rejected','withdrawn') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'saved',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `reminder_email` tinyint(1) NOT NULL DEFAULT '1',
  `reminder_days_before` tinyint UNSIGNED NOT NULL DEFAULT '7',
  `last_reminded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookmarks`
--

INSERT INTO `bookmarks` (`id`, `user_id`, `scholarship_id`, `status`, `notes`, `submitted_at`, `reminder_email`, `reminder_days_before`, `last_reminded_at`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 'preparing_documents', 'Sedang melengkapi surat aktif organisasi kampus.', NULL, 1, 7, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(2, 2, 2, 'applied', 'Sudah unggah esai dan sertifikat Gemastik.', '2026-12-02 10:46:52', 1, 7, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(3, 2, 4, 'saved', NULL, NULL, 1, 7, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('cek-beasiswa-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:3;', 1796724411),
('cek-beasiswa-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796724411;', 1796724411);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `education_levels`
--

CREATE TABLE `education_levels` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rank_order` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `education_levels`
--

INSERT INTO `education_levels` (`id`, `name`, `slug`, `rank_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SMA / SMK', 'sma-smk', 1, 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(2, 'D3 / D4', 'd3-d4', 2, 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(3, 'S1 (Sarjana)', 's1', 3, 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(4, 'S2 (Magister)', 's2', 4, 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(5, 'S3 (Doktor)', 's3', 5, 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `eligibility_checks`
--

CREATE TABLE `eligibility_checks` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `match_percentage` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `is_eligible` tinyint(1) NOT NULL DEFAULT '0',
  `criteria_passed` json DEFAULT NULL,
  `criteria_failed` json DEFAULT NULL,
  `missing_info` json DEFAULT NULL,
  `improvement_suggestions` json DEFAULT NULL,
  `checked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `eligibility_checks`
--

INSERT INTO `eligibility_checks` (`id`, `user_id`, `scholarship_id`, `match_percentage`, `is_eligible`, `criteria_passed`, `criteria_failed`, `missing_info`, `improvement_suggestions`, `checked_at`, `created_at`, `updated_at`) VALUES
(1, 2, 8, 65, 0, '[\"IPK memenuhi syarat (Anda: 3.65, Min: 80)\", \"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[\"Jenjang pendidikan tidak sesuai (dibutuhkan: SMA / SMK)\", \"Diutamakan bagi pelamar dari keluarga prasejahtera / SKTM\"]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(2, 2, 5, 100, 1, '[\"Jenjang pendidikan sesuai (S1 (Sarjana))\", \"IPK memenuhi syarat (Anda: 3.65, Min: 3)\", \"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(3, 2, 3, 100, 1, '[\"Jenjang pendidikan sesuai (S1 (Sarjana))\", \"IPK memenuhi syarat (Anda: 3.65, Min: 3)\", \"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\", \"Memiliki rekam jejak prestasi akademik/non-akademik\"]', '[]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(4, 2, 6, 100, 1, '[\"Jenjang pendidikan sesuai (S1 (Sarjana))\", \"IPK memenuhi syarat (Anda: 3.65, Min: 3.25)\", \"Jurusan sesuai (Teknik Informatika)\", \"Terbuka untuk seluruh provinsi di Indonesia\", \"Memiliki rekam jejak prestasi akademik/non-akademik\"]', '[]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(5, 2, 4, 100, 1, '[\"Jenjang pendidikan sesuai (S1 (Sarjana))\", \"IPK memenuhi syarat (Anda: 3.65, Min: 3)\", \"Jurusan sesuai (Teknik Informatika)\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(6, 2, 2, 100, 1, '[\"Jenjang pendidikan sesuai (S1 (Sarjana))\", \"IPK memenuhi syarat (Anda: 3.65, Min: 3.25)\", \"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\", \"Memiliki rekam jejak prestasi akademik/non-akademik\"]', '[]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(7, 2, 1, 75, 0, '[\"IPK memenuhi syarat (Anda: 3.65, Min: 3)\", \"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[\"Jenjang pendidikan tidak sesuai (dibutuhkan: S2 (Magister), S3 (Doktor))\"]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(8, 2, 7, 85, 0, '[\"Jenjang pendidikan sesuai (S1 (Sarjana))\", \"IPK memenuhi syarat (Anda: 3.65, Min: 3)\", \"Terbuka untuk semua jurusan\"]', '[\"Khusus pelamar dari provinsi: Aceh\"]', '[]', '[]', '2026-12-05 11:23:08', '2026-12-05 11:04:17', '2026-12-05 11:23:08'),
(9, 13, 8, 35, 0, '[\"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[\"Diutamakan bagi pelamar dari keluarga prasejahtera / SKTM\"]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 80 untuk beasiswa ini).\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(10, 13, 5, 45, 0, '[\"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3 untuk beasiswa ini).\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(11, 13, 3, 39, 0, '[\"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3 untuk beasiswa ini).\", \"Tambahkan daftar prestasi atau sertifikat lomba Anda untuk meningkatkan peluang lolos.\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(12, 13, 6, 19, 0, '[\"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\", \"Jurusan / Program Studi belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3.25 untuk beasiswa ini).\", \"Isi jurusan atau program studi Anda di Profil Akademik.\", \"Tambahkan daftar prestasi atau sertifikat lomba Anda untuk meningkatkan peluang lolos.\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(13, 13, 4, 25, 0, '[\"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\", \"Jurusan / Program Studi belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3 untuk beasiswa ini).\", \"Isi jurusan atau program studi Anda di Profil Akademik.\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(14, 13, 2, 39, 0, '[\"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3.25 untuk beasiswa ini).\", \"Tambahkan daftar prestasi atau sertifikat lomba Anda untuk meningkatkan peluang lolos.\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(15, 13, 1, 45, 0, '[\"Terbuka untuk semua jurusan\", \"Terbuka untuk seluruh provinsi di Indonesia\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3 untuk beasiswa ini).\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53'),
(16, 13, 7, 30, 0, '[\"Terbuka untuk semua jurusan\"]', '[]', '[\"Jenjang pendidikan belum diisi.\", \"IPK / Nilai rata-rata belum diisi.\", \"Provinsi domisili belum diisi.\"]', '[\"Pilih jenjang pendidikan Anda di halaman Profil Akademik.\", \"Masukkan nilai IPK / rapor Anda (minimal 3 untuk beasiswa ini).\", \"Pilih provinsi domisili Anda di Profil Akademik.\"]', '2026-12-08 02:50:53', '2026-12-08 02:50:53', '2026-12-08 02:50:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_add_role_and_status_to_users_table', 2),
(5, '2026_01_01_000002_create_lookup_tables', 2),
(6, '2026_01_01_000003_create_student_profiles_tables', 2),
(7, '2026_01_01_000004_create_providers_tables', 2),
(8, '2026_01_01_000005_create_scholarships_tables', 2),
(9, '2026_01_01_000006_create_matching_and_tracking_tables', 2),
(10, '2026_01_01_000007_create_notifications_and_system_tables', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `notification_preferences`
--

CREATE TABLE `notification_preferences` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `email_new_match` tinyint(1) NOT NULL DEFAULT '1',
  `email_deadline_reminder` tinyint(1) NOT NULL DEFAULT '1',
  `email_status_update` tinyint(1) NOT NULL DEFAULT '1',
  `reminder_days_before` tinyint UNSIGNED NOT NULL DEFAULT '7',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notification_preferences`
--

INSERT INTO `notification_preferences` (`id`, `user_id`, `email_new_match`, `email_deadline_reminder`, `email_status_update`, `reminder_days_before`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 1, 7, '2026-12-05 10:46:47', '2026-12-05 10:46:47'),
(2, 13, 1, 1, 1, 7, '2026-12-08 02:50:52', '2026-12-08 02:50:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `providers`
--

CREATE TABLE `providers` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `institution_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institution_type` enum('pemerintah','swasta','yayasan','universitas','bumn','internasional') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yayasan',
  `description` text COLLATE utf8mb4_unicode_ci,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `verified_by` bigint UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `providers`
--

INSERT INTO `providers` (`id`, `user_id`, `institution_name`, `institution_type`, `description`, `website`, `contact_email`, `contact_phone`, `address`, `province`, `logo_path`, `verification_status`, `rejection_reason`, `verified_by`, `verified_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 6, 'Djarum Foundation', 'yayasan', 'Program pengembangan soft skills dan beasiswa prestasi untuk mahasiswa S1/D4 berprestasi di Indonesia.', 'https://djarumbeasiswaplus.org', 'mitra@cekbeasiswa.id', NULL, NULL, 'DKI Jakarta', NULL, 'verified', NULL, 1, '2026-11-20 10:46:49', '2026-12-05 10:46:49', '2026-12-05 10:46:49', NULL),
(2, 7, 'Kemenkeu RI (LPDP)', 'pemerintah', 'Lembaga Pengelola Dana Pendidikan Kementerian Keuangan Republik Indonesia.', 'https://lpdp.kemenkeu.go.id', 'lpdp@kemenkeu.go.id', NULL, NULL, 'DKI Jakarta', NULL, 'verified', NULL, 1, '2026-11-20 10:46:49', '2026-12-05 10:46:49', '2026-12-05 10:46:49', NULL),
(3, 8, 'Kemendikbudristek', 'pemerintah', 'Direktorat Jenderal Pendidikan Tinggi dan Pusat Layanan Pembiayaan Pendidikan.', 'https://beasiswaunggulan.kemdikbud.go.id', 'beasiswa@kemdikbud.go.id', NULL, NULL, 'DKI Jakarta', NULL, 'verified', NULL, 1, '2026-11-20 10:46:49', '2026-12-05 10:46:49', '2026-12-05 10:46:49', NULL),
(4, 9, 'Bank Indonesia', 'pemerintah', 'Beasiswa Bank Indonesia dan komunitas Generasi Baru Indonesia (GenBI).', 'https://www.bi.go.id', 'csr@bi.go.id', NULL, NULL, 'DKI Jakarta', NULL, 'verified', NULL, 1, '2026-11-20 10:46:50', '2026-12-05 10:46:50', '2026-12-05 10:46:50', NULL),
(5, 10, 'Bank BRI', 'bumn', 'BRILiaN Scholarship Program untuk mahasiswa S1 berprestasi dengan ikatan dinas.', 'https://e-recruitment.bri.co.id/brilianscholarship', 'brilian@bri.co.id', NULL, NULL, 'DKI Jakarta', NULL, 'verified', NULL, 1, '2026-11-20 10:46:50', '2026-12-05 10:46:50', '2026-12-05 10:46:50', NULL),
(6, 11, 'BPSDM Aceh', 'pemerintah', 'Badan Pengembangan Sumber Daya Manusia Pemerintah Aceh.', 'https://bpsdm.acehprov.go.id', 'bpsdm@acehprov.go.id', NULL, NULL, 'Aceh', NULL, 'verified', NULL, 1, '2026-11-20 10:46:51', '2026-12-05 10:46:51', '2026-12-05 10:46:51', NULL),
(7, 12, 'Tanoto Foundation', 'yayasan', 'Program kepemimpinan TELADAN untuk mahasiswa S1 di perguruan tinggi mitra.', 'https://www.tanotofoundation.org', 'tanoto@tanotofoundation.org', NULL, NULL, 'DKI Jakarta', NULL, 'pending', NULL, NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `provider_verifications`
--

CREATE TABLE `provider_verifications` (
  `id` bigint UNSIGNED NOT NULL,
  `provider_id` bigint UNSIGNED NOT NULL,
  `document_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarships`
--

CREATE TABLE `scholarships` (
  `id` bigint UNSIGNED NOT NULL,
  `provider_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `funding_type` enum('full_funded','partial') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'full_funded',
  `icon` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lucide:graduation-cap',
  `opening_date` date DEFAULT NULL,
  `deadline` date NOT NULL,
  `registration_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','submitted','under_review','approved','rejected','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `views_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarships`
--

INSERT INTO `scholarships` (`id`, `provider_id`, `category_id`, `title`, `slug`, `description`, `funding_type`, `icon`, `opening_date`, `deadline`, `registration_url`, `status`, `rejection_reason`, `approved_by`, `approved_at`, `published_at`, `is_featured`, `views_count`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 'Beasiswa LPDP Reguler', 'beasiswa-lpdp-reguler', 'Beasiswa penuh jenjang Magister (S2) dan Doktor (S3) di perguruan tinggi terbaik dalam dan luar negeri bagi Warga Negara Indonesia.', 'full_funded', 'lucide:landmark', '2026-11-20', '2027-01-19', 'https://beasiswalpdp.kemenkeu.go.id', 'published', NULL, 1, '2026-11-25 10:46:51', '2026-11-25 10:46:51', 1, 1799, '2026-12-05 10:46:51', '2026-12-05 11:35:33', NULL),
(2, 3, 1, 'Beasiswa Unggulan Kemendikbudristek', 'beasiswa-unggulan-kemendikbudristek', 'Beasiswa bagi masyarakat berprestasi tingkat nasional/internasional yang sedang menempuh pendidikan S1, S2, maupun S3 di PTN/PTS terakreditasi.', 'full_funded', 'lucide:book-open', '2026-11-20', '2027-01-04', 'https://beasiswaunggulan.kemdikbud.go.id', 'published', NULL, 1, '2026-11-25 10:46:51', '2026-11-25 10:46:51', 1, 1146, '2026-12-05 10:46:51', '2026-12-05 10:46:51', NULL),
(3, 1, 2, 'Djarum Beasiswa Plus', 'djarum-beasiswa-plus', 'Selain dana bantuan pendidikan Rp1.000.000/bulan selama 1 tahun, Beswan Djarum mendapatkan pelatihan soft skills kepemimpinan dan karakter.', 'partial', 'lucide:award', '2026-11-20', '2026-12-19', 'https://register.djarumbeasiswaplus.org', 'published', NULL, 1, '2026-11-25 10:46:51', '2026-11-25 10:46:51', 1, 739, '2026-12-05 10:46:51', '2026-12-05 11:02:18', NULL),
(4, 4, 1, 'Beasiswa Bank Indonesia (GenBI)', 'beasiswa-bank-indonesia-genbi', 'Program beasiswa Bank Indonesia bagi mahasiswa S1/D4 perguruan tinggi negeri mitra dengan pembinaan komunitas Generasi Baru Indonesia.', 'partial', 'lucide:building-2', '2026-11-20', '2026-12-26', 'https://www.bi.go.id', 'published', NULL, 1, '2026-11-25 10:46:51', '2026-11-25 10:46:51', 1, 1844, '2026-12-05 10:46:51', '2026-12-06 09:24:28', NULL),
(5, 3, 5, 'Indonesian International Student Mobility Awards (IISMA)', 'indonesian-international-student-mobility-awards-iisma', 'Program pertukaran mahasiswa sarjana dan vokasi Indonesia untuk belajar selama 1 semester di universitas top dunia.', 'full_funded', 'lucide:globe', '2026-11-20', '2026-12-15', 'https://iisma.kemdikbud.go.id', 'published', NULL, 1, '2026-11-25 10:46:51', '2026-11-25 10:46:51', 1, 415, '2026-12-05 10:46:51', '2026-12-08 01:55:11', NULL),
(6, 5, 2, 'BRILiaN Scholarship Program', 'brilian-scholarship-program', 'Beasiswa penuh bagi mahasiswa semester 5-7 bidang STEM dan Ekonomi dengan peluang berkarier di BRI melalui BRILiaN Future Leader Program.', 'full_funded', 'lucide:briefcase', '2026-11-20', '2026-12-23', 'https://e-recruitment.bri.co.id', 'published', NULL, 1, '2026-11-25 10:46:51', '2026-11-25 10:46:51', 1, 708, '2026-12-05 10:46:51', '2026-12-08 01:38:16', NULL),
(7, 6, 4, 'Beasiswa Pemerintah Aceh (BPSDM)', 'beasiswa-pemerintah-aceh-bpsdm', 'Beasiswa penuh Pemerintah Aceh untuk putra-putri Aceh yang menempuh pendidikan tinggi di dalam maupun luar negeri.', 'full_funded', 'lucide:map-pin', '2026-11-20', '2027-02-03', 'https://bpsdm.acehprov.go.id', 'published', NULL, 1, '2026-11-25 10:46:52', '2026-11-25 10:46:52', 0, 662, '2026-12-05 10:46:52', '2026-12-05 10:46:52', NULL),
(8, 1, 3, 'Beasiswa Karya Nusantara SMA/SMK', 'beasiswa-karya-nusantara-smasmk', 'Program bantuan biaya sekolah penuh bagi siswa SMA/SMK berprestasi dari keluarga prasejahtera.', 'full_funded', 'lucide:pencil', '2026-11-20', '2026-12-10', 'https://cekbeasiswa.id', 'published', NULL, 1, '2026-11-25 10:46:52', '2026-11-25 10:46:52', 0, 1263, '2026-12-05 10:46:52', '2026-12-05 10:46:52', NULL),
(9, 1, 2, 'Beasiswa Prestasi Bakti Nusantara', 'beasiswa-prestasi-bakti-nusantara', 'Program baru untuk mendukung inovasi teknologi pendidikan di pulau Jawa.', 'full_funded', 'lucide:sparkles', '2026-11-20', '2027-01-09', 'https://djarumbeasiswaplus.org', 'submitted', NULL, NULL, NULL, NULL, 0, 246, '2026-12-05 10:46:52', '2026-12-05 10:46:52', NULL),
(10, 7, 3, 'TELADAN Leadership Program', 'teladan-leadership-program', 'Pengembangan kepemimpinan terstruktur dan tunjangan kuliah penuh bagi mahasiswa semester 1 perguruan tinggi mitra.', 'full_funded', 'lucide:users', '2026-11-20', '2027-01-14', 'https://www.tanotofoundation.org', 'submitted', NULL, NULL, NULL, NULL, 0, 396, '2026-12-05 10:46:52', '2026-12-05 10:46:52', NULL),
(11, 1, 2, 'Djarum Ristek Fellowship (Draft/Ditolak Demo)', 'djarum-ristek-fellowship-draftditolak-demo', 'Contoh program yang ditolak admin karena dokumen panduan dan tautan pendaftaran belum lengkap.', 'partial', 'lucide:flask-conical', '2026-11-20', '2026-12-30', NULL, 'rejected', 'Tautan pendaftaran resmi dan detail syarat berkas belum lengkap.', NULL, NULL, NULL, 0, 1232, '2026-12-05 10:46:52', '2026-12-05 10:46:52', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_benefits`
--

CREATE TABLE `scholarship_benefits` (
  `id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarship_benefits`
--

INSERT INTO `scholarship_benefits` (`id`, `scholarship_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Biaya Pendaftaran & SPP Penuh (Tuition Fee)', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(2, 1, 'Tunjangan Hidup Bulanan', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(3, 1, 'Biaya Transportasi & Visa', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(4, 1, 'Asuransi Kesehatan & Tunjangan Buku', NULL, 4, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(5, 2, 'Biaya Pendidikan Penuh (UKT/SPP)', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(6, 2, 'Biaya Hidup Bulanan', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(7, 2, 'Tunjangan Buku Tahunan', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(8, 3, 'Dana Beasiswa Rp1.000.000 / bulan selama 1 tahun', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(9, 3, 'Nation Building & Character Building', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(10, 3, 'Leadership Development & Community Empowerment', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(11, 4, 'Bantuan Biaya Pendidikan per Semester', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(12, 4, 'Keanggotaan Komunitas GenBI Nasional', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(13, 4, 'Pelatihan Kepemimpinan & Literasi Keuangan', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(14, 5, 'Tuition Fee Universitas Luar Negeri', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(15, 5, 'Tiket Pesawat PP & Visa', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(16, 5, 'Living Allowance & Asuransi Kesehatan', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(17, 6, 'Bantuan UKT Penuh', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(18, 6, 'Uang Saku Bulanan & Tunjangan Skripsi', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(19, 6, 'Laptop/Fasilitas Penunjang & Kesempatan Karier', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(20, 7, 'Biaya Pendidikan Penuh', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(21, 7, 'Biaya Hidup & Pemondokan', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(22, 7, 'Bantuan Penelitian Tugas Akhir', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(23, 8, 'Pembebasan SPP Sekolah', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(24, 8, 'Bantuan Seragam & Buku Pelajaran', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(25, 8, 'Mentoring Persiapan UTBK/SNBT', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(26, 9, 'Biaya Kuliah Penuh', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(27, 9, 'Dana Riset Inovasi', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(28, 10, 'Biaya Kuliah Penuh', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(29, 10, 'Tunjangan Hidup Bulanan', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(30, 10, 'Program Pelatihan Kepemimpinan 3.5 Tahun', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(31, 11, 'Dana Riset', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_categories`
--

CREATE TABLE `scholarship_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lucide:award',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarship_categories`
--

INSERT INTO `scholarship_categories` (`id`, `name`, `slug`, `description`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Pemerintah', 'pemerintah', 'Program beasiswa resmi dari kementerian, lembaga negara, dan instansi pemerintah.', 'lucide:landmark', 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(2, 'Swasta & Yayasan', 'swasta', 'Beasiswa dari perusahaan swasta, BUMN, dan yayasan filantropi pendidikan.', 'lucide:building-2', 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(3, 'Prestasi & Kepemimpinan', 'prestasi', 'Program khusus mahasiswa dan pelajar berprestasi akademik maupun non-akademik.', 'lucide:award', 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(4, 'Daerah & Afirmasi', 'daerah-afirmasi', 'Beasiswa pemerintah daerah dan jalur afirmasi wilayah 3T.', 'lucide:map-pin', 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(5, 'Pertukaran & Internasional', 'internasional', 'Program mobilitas internasional, pertukaran pelajar, dan studi luar negeri.', 'lucide:globe', 1, '2026-12-05 10:46:46', '2026-12-05 10:46:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_documents`
--

CREATE TABLE `scholarship_documents` (
  `id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `document_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarship_documents`
--

INSERT INTO `scholarship_documents` (`id`, `scholarship_id`, `document_name`, `is_required`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'KTP & Kartu Keluarga', 1, NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(2, 1, 'Ijazah & Transkrip Nilai Terakhir', 1, NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(3, 1, 'Sertifikat TOEFL/IELTS Resmi', 1, NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(4, 1, 'Esai Kontribusi untuk Indonesia', 1, NULL, 4, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(5, 1, 'Surat Rekomendasi Akademik/Tokoh', 1, NULL, 5, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(6, 2, 'KTP & KTM / LoA Unconditional', 1, NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(7, 2, 'Transkrip Nilai / KHS Terakhir', 1, NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(8, 2, 'Sertifikat Prestasi Nasional/Internasional', 1, NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(9, 2, 'Esai Bahasa Indonesia (1000-1500 kata)', 1, NULL, 4, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(10, 2, 'Surat Rekomendasi Dosen', 1, NULL, 5, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(11, 3, 'KTP & KTM Aktif Semester IV', 1, NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(12, 3, 'Transkrip Nilai sampai Semester III (Min. IPK 3.00)', 1, NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(13, 3, 'Surat Keterangan Aktif Organisasi', 1, NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(14, 3, 'Pas Foto 4x6 Berwarna', 1, NULL, 4, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(15, 4, 'KTP & KTM', 1, NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(16, 4, 'Transkrip Nilai (Min. 40 SKS)', 1, NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(17, 4, 'Motivation Letter & Resume', 1, NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(18, 4, 'Surat Rekomendasi Fakultas', 1, NULL, 4, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(19, 5, 'Transkrip Akademik Resmi (IPK >= 3.00)', 1, NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(20, 5, 'Sertifikat IELTS / TOEFL iBT / Duolingo', 1, NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(21, 5, 'Esai Jawaban Aplikasi IISMA', 1, NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(22, 5, 'Surat Rekomendasi Kepala Prodi', 1, NULL, 4, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(23, 6, 'KTP & KTM', 1, NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(24, 6, 'Transkrip Nilai Terakhir', 1, NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(25, 6, 'CV & Portofolio Organisasi', 1, NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(26, 6, 'Surat Pernyataan Bersedia Mengikuti Seleksi', 1, NULL, 4, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(27, 7, 'KTP & Kartu Keluarga Provinsi Aceh', 1, NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(28, 7, 'Surat Keterangan Aktif Kuliah / LoA', 1, NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(29, 7, 'Transkrip Nilai Terakhir', 1, NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(30, 7, 'Surat Pernyataan Tidak Menerima Beasiswa Lain', 1, NULL, 4, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(31, 8, 'Kartu Pelajar & KK', 1, NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(32, 8, 'Rapor 2 Semester Terakhir', 1, NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(33, 8, 'Surat Keterangan Tidak Mampu (SKTM)', 1, NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(34, 9, 'KTM', 1, NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(35, 9, 'Transkrip Nilai', 1, NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(36, 9, 'Proposal Inovasi', 1, NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(37, 10, 'Kartu Tanda Mahasiswa', 1, NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(38, 10, 'Rapor SMA / Nilai UTBK', 1, NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(39, 10, 'Esai Kepemimpinan', 1, NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(40, 11, 'Proposal Riset', 1, NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_education_level`
--

CREATE TABLE `scholarship_education_level` (
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `education_level_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarship_education_level`
--

INSERT INTO `scholarship_education_level` (`scholarship_id`, `education_level_id`) VALUES
(8, 1),
(3, 2),
(4, 2),
(5, 2),
(2, 3),
(3, 3),
(4, 3),
(5, 3),
(6, 3),
(7, 3),
(9, 3),
(10, 3),
(1, 4),
(2, 4),
(7, 4),
(11, 4),
(1, 5),
(2, 5),
(7, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_requirements`
--

CREATE TABLE `scholarship_requirements` (
  `id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `min_gpa` decimal(5,2) DEFAULT NULL,
  `eligible_majors` text COLLATE utf8mb4_unicode_ci,
  `eligible_provinces` text COLLATE utf8mb4_unicode_ci,
  `financial_requirement` enum('any','kurang_mampu','berprestasi','daerah_terpencil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'any',
  `max_age` tinyint UNSIGNED DEFAULT NULL,
  `other_requirements` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarship_requirements`
--

INSERT INTO `scholarship_requirements` (`id`, `scholarship_id`, `min_gpa`, `eligible_majors`, `eligible_provinces`, `financial_requirement`, `max_age`, `other_requirements`, `created_at`, `updated_at`) VALUES
(1, 1, 3.00, NULL, NULL, 'any', NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(2, 2, 3.25, NULL, NULL, 'berprestasi', NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(3, 3, 3.00, NULL, NULL, 'berprestasi', NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(4, 4, 3.00, 'Teknik Informatika, Ilmu Ekonomi, Manajemen, Akuntansi, Statistika, Hukum', NULL, 'any', NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(5, 5, 3.00, NULL, NULL, 'any', NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(6, 6, 3.25, 'Teknik Informatika, Sistem Informasi, Matematika, Statistika, Ekonomi, Manajemen', NULL, 'berprestasi', NULL, NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(7, 7, 3.00, NULL, 'Aceh', 'any', NULL, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(8, 8, 80.00, NULL, NULL, 'kurang_mampu', NULL, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(9, 9, 3.30, 'Teknik Informatika, Teknik Elektro, Pendidikan', 'Jawa Barat, Jawa Tengah, Jawa Timur', 'berprestasi', NULL, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(10, 10, 3.25, NULL, NULL, 'berprestasi', NULL, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(11, 11, 3.50, NULL, NULL, 'any', NULL, NULL, '2026-12-05 10:46:52', '2026-12-05 10:46:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_status_histories`
--

CREATE TABLE `scholarship_status_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `from_status` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `scholarship_timelines`
--

CREATE TABLE `scholarship_timelines` (
  `id` bigint UNSIGNED NOT NULL,
  `scholarship_id` bigint UNSIGNED NOT NULL,
  `phase_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phase_date` date DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `scholarship_timelines`
--

INSERT INTO `scholarship_timelines` (`id`, `scholarship_id`, `phase_name`, `phase_date`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(2, 1, 'Batas Akhir (Deadline)', '2027-01-19', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(3, 1, 'Pengumuman Seleksi', '2027-02-18', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(4, 2, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(5, 2, 'Batas Akhir (Deadline)', '2027-01-04', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(6, 2, 'Pengumuman Seleksi', '2027-02-03', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(7, 3, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(8, 3, 'Batas Akhir (Deadline)', '2026-12-19', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(9, 3, 'Pengumuman Seleksi', '2027-01-18', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(10, 4, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(11, 4, 'Batas Akhir (Deadline)', '2026-12-26', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(12, 4, 'Pengumuman Seleksi', '2027-01-25', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(13, 5, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(14, 5, 'Batas Akhir (Deadline)', '2026-12-15', NULL, 2, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(15, 5, 'Pengumuman Seleksi', '2027-01-14', NULL, 3, '2026-12-05 10:46:51', '2026-12-05 10:46:51'),
(16, 6, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(17, 6, 'Batas Akhir (Deadline)', '2026-12-23', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(18, 6, 'Pengumuman Seleksi', '2027-01-22', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(19, 7, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(20, 7, 'Batas Akhir (Deadline)', '2027-02-03', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(21, 7, 'Pengumuman Seleksi', '2027-03-05', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(22, 8, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(23, 8, 'Batas Akhir (Deadline)', '2026-12-10', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(24, 8, 'Pengumuman Seleksi', '2027-01-09', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(25, 9, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(26, 9, 'Batas Akhir (Deadline)', '2027-01-09', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(27, 9, 'Pengumuman Seleksi', '2027-02-08', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(28, 10, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(29, 10, 'Batas Akhir (Deadline)', '2027-01-14', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(30, 10, 'Pengumuman Seleksi', '2027-02-13', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(31, 11, 'Pendaftaran Dibuka', '2026-11-20', NULL, 1, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(32, 11, 'Batas Akhir (Deadline)', '2026-12-30', NULL, 2, '2026-12-05 10:46:52', '2026-12-05 10:46:52'),
(33, 11, 'Pengumuman Seleksi', '2027-01-29', NULL, 3, '2026-12-05 10:46:52', '2026-12-05 10:46:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0Nd5vcnIb9V4Ck8n6nLQMf1vkTZuzLG6Krkr6nMr', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJrVTNKWXNtOHRXell2SmRnd0lUZmI5cnVhbmxhOUZaYk1CMUpwM3dtIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2F1dGhcL2dvb2dsZVwvcmVkaXJlY3QiLCJyb3V0ZSI6ImF1dGguZ29vZ2xlLnJlZGlyZWN0In0sInN0YXRlIjoidHFPTFkxcHYycTRWbGdFam1PSjMyS2ZBalFKSGRsU2Z0Z21nZUxGVCJ9', 1796723413),
('9tmWR9I4gwBmjNd4AIXGjjj51evYskBta9KQLo6N', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIydUhKTWhQb0NhaFpyUlV4OFowbGpsd3p0Ynd3U2JZa3h0WE5PaHdUIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTIiLCJyb3V0ZSI6ImhvbWUifX0=', 1796724372),
('bbUQ5Aq5AeqS7y1kiBaU5XjBQ7sofJQzTSY17rKF', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJuS1pGQjV6c3VpSUF3QVBkWEg2QWlvRncxVFV2dmNJbFJVUkVESHd6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDkzXC9kYWZ0YXIiLCJyb3V0ZSI6InJlZ2lzdGVyIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796724146),
('bckDo0UzDkDVIiOA0oMaDD8U5LCANU0pN4UOcQUu', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJJTmVlSGRqNmJuNUFIeDRjT3ZUemZuR2NxemFOWGFPUWpqYXAxY0JVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDk5XC9tYXN1ayIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796722195),
('BEWjykI6ERxdeZkZz4S0oMoEzAUnMWbWdj0Y3w5G', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJBTDN1aHd3eWQ5N3NvbUtLY21iOFc3aTF3SlNITWlGekdmN0pmSExTIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwOTIiLCJyb3V0ZSI6ImhvbWUifX0=', 1796724304),
('dcTWivcMx8c3hNXtAWg773ll8qFlDryTmxPuIBsK', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIwZ3hnSzljOXNscTVSVUhwT1FvTEFNNHNZaGNYRlpiMmtpWHkzbHpMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDk0XC9kYWZ0YXIiLCJyb3V0ZSI6InJlZ2lzdGVyIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796723631),
('G5XHvxeSwguyN5A6ijsrQhnzoi1F6k1ny239hR6e', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaeEN4bVNiS0UwMUxDNm84b1Jyb21tMVlDcWd1MWtSTzlteThBaGtCIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1796724501),
('jQ17VmLNfM3Eyzp8mxwjjKytaVeS2rVaMlrN77EX', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ4R3JVZFZ6ZmN3WFBvQXRXb2tNQjdnRTcxeWx6ZW52SEFLRlZlcURMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDk1XC9kYWZ0YXIiLCJyb3V0ZSI6InJlZ2lzdGVyIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796723601),
('S5oGrc33P6LUihowMECHqI2417A0H9rrvKg6wjvS', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxdnFJOFUxTHVRdW5nNFFwVTNXWXZaR3I1aGlwdldIU0lMWHVEM0ExIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDkyXC9kYWZ0YXIiLCJyb3V0ZSI6InJlZ2lzdGVyIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796724228),
('yfJek2hyEEB3U0V1WlhUfmvOwxp5e16vae7RdOP3', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJZMFRoUzRJNTVDSUxQaGg2ZWFKS2l6OGd4U3RZcHg4OXFhTnVqVk41IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDk2XC9kYWZ0YXIiLCJyb3V0ZSI6InJlZ2lzdGVyIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796723195);

-- --------------------------------------------------------

--
-- Struktur dari tabel `student_achievements`
--

CREATE TABLE `student_achievements` (
  `id` bigint UNSIGNED NOT NULL,
  `student_profile_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('sekolah','regional','nasional','internasional') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nasional',
  `year` smallint UNSIGNED DEFAULT NULL,
  `organizer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `student_achievements`
--

INSERT INTO `student_achievements` (`id`, `student_profile_id`, `title`, `level`, `year`, `organizer`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Juara 1 Gemastik Divisi Data Mining', 'nasional', 2025, 'Puspresnas Kemendikbudristek', NULL, '2026-12-05 10:46:47', '2026-12-05 10:46:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `student_documents`
--

CREATE TABLE `student_documents` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `document_type` enum('ktp_identitas','transkrip','sertifikat','cv','surat_rekomendasi','esai','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint UNSIGNED NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `student_interests`
--

CREATE TABLE `student_interests` (
  `id` bigint UNSIGNED NOT NULL,
  `student_profile_id` bigint UNSIGNED NOT NULL,
  `interest` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `student_interests`
--

INSERT INTO `student_interests` (`id`, `student_profile_id`, `interest`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kecerdasan Buatan', '2026-12-05 10:46:47', '2026-12-05 10:46:47'),
(2, 1, 'Teknologi Pendidikan', '2026-12-05 10:46:47', '2026-12-05 10:46:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `student_profiles`
--

CREATE TABLE `student_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `education_level_id` bigint UNSIGNED DEFAULT NULL,
  `institution_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `major` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gpa` decimal(5,2) DEFAULT NULL,
  `gpa_scale` decimal(5,2) NOT NULL DEFAULT '4.00',
  `graduation_year` smallint UNSIGNED DEFAULT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `financial_status` enum('kurang_mampu','menengah','mampu') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_underprivileged` tinyint(1) NOT NULL DEFAULT '0',
  `is_remote_area` tinyint(1) NOT NULL DEFAULT '0',
  `has_achievements` tinyint(1) NOT NULL DEFAULT '0',
  `bio` text COLLATE utf8mb4_unicode_ci,
  `completion_percentage` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `student_profiles`
--

INSERT INTO `student_profiles` (`id`, `user_id`, `full_name`, `date_of_birth`, `education_level_id`, `institution_name`, `major`, `gpa`, `gpa_scale`, `graduation_year`, `province`, `city`, `financial_status`, `is_underprivileged`, `is_remote_area`, `has_achievements`, `bio`, `completion_percentage`, `created_at`, `updated_at`) VALUES
(1, 2, 'Ahmad Fauzi', '2003-08-17', 3, 'Institut Teknologi Bandung', 'Teknik Informatika', 3.65, 4.00, 2026, 'Jawa Barat', 'Bandung', 'menengah', 0, 0, 1, 'Mahasiswa S1 Teknik Informatika yang aktif dalam riset AI dan pengabdian masyarakat.', 100, '2026-12-05 10:46:47', '2026-12-05 10:46:47'),
(2, 3, 'Dewi Sartika', NULL, 3, NULL, 'Ilmu Ekonomi', 3.72, 4.00, NULL, 'DKI Jakarta', NULL, 'menengah', 0, 0, 0, NULL, 60, '2026-12-05 10:46:47', '2026-12-05 10:46:47'),
(3, 4, 'Hendra Kurniawan', NULL, 4, NULL, 'Teknik Sipil', 3.55, 4.00, NULL, 'DI Yogyakarta', NULL, 'menengah', 0, 0, 0, NULL, 60, '2026-12-05 10:46:48', '2026-12-05 10:46:48'),
(4, 5, 'Kartika Sari', NULL, 3, NULL, 'Kedokteran', 3.80, 4.00, NULL, 'Jawa Timur', NULL, 'menengah', 0, 0, 0, NULL, 60, '2026-12-05 10:46:48', '2026-12-05 10:46:48'),
(5, 13, 'Aslam 07', NULL, NULL, NULL, NULL, NULL, 4.00, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, 10, '2026-12-08 02:50:52', '2026-12-08 02:50:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `system_settings`
--

CREATE TABLE `system_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `system_settings`
--

INSERT INTO `system_settings` (`id`, `key`, `value`, `group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'platform_name', 'CEK BEASISWA', 'general', 'Nama platform', '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(2, 'match_weight_gpa', '30', 'matching', 'Bobot kriteria IPK (%)', '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(3, 'match_weight_level', '25', 'matching', 'Bobot kriteria Jenjang (%)', '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(4, 'match_weight_major', '20', 'matching', 'Bobot kriteria Jurusan (%)', '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(5, 'match_weight_province', '15', 'matching', 'Bobot kriteria Provinsi (%)', '2026-12-05 10:46:46', '2026-12-05 10:46:46'),
(6, 'match_weight_financial', '10', 'matching', 'Bobot kriteria Ekonomi/Prestasi (%)', '2026-12-05 10:46:46', '2026-12-05 10:46:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('student','provider','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `status` enum('active','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `status`, `phone`, `avatar_path`, `last_login_at`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Budi Santoso (Admin)', 'admin@cekbeasiswa.id', 'admin', 'active', NULL, NULL, '2026-12-08 03:06:07', '2026-12-05 10:46:46', '$2y$12$Q/HsFk7IE7zmV9iEN4q7weyoxMEhES0Bnv4kA38EaYHNCG.CZ6Fli', NULL, '2026-12-05 10:46:46', '2026-12-08 03:06:07', NULL),
(2, 'Ahmad Fauzi', 'pelajar@cekbeasiswa.id', 'student', 'active', NULL, NULL, '2026-12-05 11:20:04', '2026-12-05 10:46:47', '$2y$12$eebo7ZA7O2/dt8L5CnrbROa1tE982TMBZt4r9XSkSyj9wHV9p8yEi', NULL, '2026-12-05 10:46:47', '2026-12-05 11:20:04', NULL),
(3, 'Dewi Sartika', 'dewi.s@student.ui.ac.id', 'student', 'active', NULL, NULL, NULL, '2026-12-05 10:46:47', '$2y$12$wo40wC6vNFUyA64vt.pptODtAC0MGT25yCvAtBRmDUX.fgOWeey8a', NULL, '2026-12-05 10:46:47', '2026-12-05 10:46:47', NULL),
(4, 'Hendra Kurniawan', 'hendra.k@ugm.ac.id', 'student', 'active', NULL, NULL, NULL, '2026-12-05 10:46:48', '$2y$12$CsUQDVstaHy8cBheJ48Hhu//xCDcOIaUuGxHoMfQQGGqjyh13iXTu', NULL, '2026-12-05 10:46:48', '2026-12-05 10:46:48', NULL),
(5, 'Kartika Sari', 'kartika.s@unair.ac.id', 'student', 'active', NULL, NULL, NULL, '2026-12-05 10:46:48', '$2y$12$9mihO9NKeP76wzJk1xHB..cr9pzajZsNFCUmhFjRO6DUkiFsPj3P2', NULL, '2026-12-05 10:46:48', '2026-12-05 10:46:48', NULL),
(6, 'Siti Maesaroh (Djarum Foundation)', 'mitra@cekbeasiswa.id', 'provider', 'active', NULL, NULL, '2026-12-08 03:05:59', '2026-12-05 10:46:49', '$2y$12$nLMVNiOw/OAHZhy0LD/hhu81Ex/JkhuWp0JWVNgRa9de0TZwYgLyi', NULL, '2026-12-05 10:46:49', '2026-12-08 03:05:59', NULL),
(7, 'LPDP Kemenkeu RI', 'lpdp@kemenkeu.go.id', 'provider', 'active', NULL, NULL, NULL, '2026-12-05 10:46:49', '$2y$12$KrxxmxBQf.cs4vD4Y3yjCuORQL9HFVXX3z8YzOsCUGcLP.YNY1NJO', NULL, '2026-12-05 10:46:49', '2026-12-05 10:46:49', NULL),
(8, 'Puslapdik Kemendikbudristek', 'beasiswa@kemdikbud.go.id', 'provider', 'active', NULL, NULL, NULL, '2026-12-05 10:46:49', '$2y$12$QI1JwbYEM4hC10j.iX449Oi3QVQjE/2xyS4pVMhXotoBwPtGXj/AW', NULL, '2026-12-05 10:46:49', '2026-12-05 10:46:49', NULL),
(9, 'Program Sosial Bank Indonesia', 'csr@bi.go.id', 'provider', 'active', NULL, NULL, NULL, '2026-12-05 10:46:50', '$2y$12$i4r5qsSLcuzZU8vw7HyEleCsfHCn0DJDS.hsHjbDlmoSyHwwP2v4y', NULL, '2026-12-05 10:46:50', '2026-12-05 10:46:50', NULL),
(10, 'Bank BRI Human Capital', 'brilian@bri.co.id', 'provider', 'active', NULL, NULL, NULL, '2026-12-05 10:46:50', '$2y$12$VEp6LEMPZ71yCXkGUTRv1elF4.vnNu7sLl9au1T130IoxJSxs5HEW', NULL, '2026-12-05 10:46:50', '2026-12-05 10:46:50', NULL),
(11, 'BPSDM Pemerintah Aceh', 'bpsdm@acehprov.go.id', 'provider', 'active', NULL, NULL, NULL, '2026-12-05 10:46:51', '$2y$12$snwKgm3qldiWRu2dSKRaxe4e5tjobfIc.6IprEDrZcus4C/A0sEz6', NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51', NULL),
(12, 'Tanoto Foundation', 'tanoto@tanotofoundation.org', 'provider', 'active', NULL, NULL, NULL, '2026-12-05 10:46:51', '$2y$12$NEPqfKQbrXOTJtZDt1lyvepz0x7RpCAf0EGAU/CQY9dcELcJBm96S', NULL, '2026-12-05 10:46:51', '2026-12-05 10:46:51', NULL),
(13, 'Aslam 07', 'whaleaslam@gmail.com', 'student', 'active', NULL, NULL, '2026-12-08 02:50:52', '2026-12-08 02:50:52', '$2y$12$WBLzP7qJHRhcwwHnWHNDFuh1BFMkgTSmYpMoBapZl4ofOxiMcV3c2', 'Zpl763kzuy3nlFgfn9GIxDVMwhJmvfJ8cwjSB9352dz3GQfJpALEfeXEcbxS', '2026-12-08 02:50:52', '2026-12-08 02:50:52', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `verification_histories`
--

CREATE TABLE `verification_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `verifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `verifiable_id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED DEFAULT NULL,
  `action` enum('submitted','under_review','approved','rejected','published') COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_action_created_at_index` (`action`,`created_at`);

--
-- Indeks untuk tabel `application_documents`
--
ALTER TABLE `application_documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `app_doc_unique` (`bookmark_id`,`scholarship_document_id`),
  ADD KEY `application_documents_scholarship_document_id_foreign` (`scholarship_document_id`),
  ADD KEY `application_documents_student_document_id_foreign` (`student_document_id`);

--
-- Indeks untuk tabel `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bookmarks_user_id_scholarship_id_unique` (`user_id`,`scholarship_id`),
  ADD KEY `bookmarks_scholarship_id_foreign` (`scholarship_id`),
  ADD KEY `bookmarks_user_id_status_index` (`user_id`,`status`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `education_levels`
--
ALTER TABLE `education_levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `education_levels_slug_unique` (`slug`);

--
-- Indeks untuk tabel `eligibility_checks`
--
ALTER TABLE `eligibility_checks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eligibility_checks_scholarship_id_foreign` (`scholarship_id`),
  ADD KEY `eligibility_checks_user_id_scholarship_id_index` (`user_id`,`scholarship_id`),
  ADD KEY `eligibility_checks_user_id_match_percentage_index` (`user_id`,`match_percentage`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indeks untuk tabel `notification_preferences`
--
ALTER TABLE `notification_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notification_preferences_user_id_unique` (`user_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `providers`
--
ALTER TABLE `providers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `providers_user_id_unique` (`user_id`),
  ADD KEY `providers_verified_by_foreign` (`verified_by`),
  ADD KEY `providers_verification_status_index` (`verification_status`);

--
-- Indeks untuk tabel `provider_verifications`
--
ALTER TABLE `provider_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provider_verifications_provider_id_foreign` (`provider_id`);

--
-- Indeks untuk tabel `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scholarships_slug_unique` (`slug`),
  ADD KEY `scholarships_provider_id_foreign` (`provider_id`),
  ADD KEY `scholarships_category_id_foreign` (`category_id`),
  ADD KEY `scholarships_approved_by_foreign` (`approved_by`),
  ADD KEY `scholarships_status_deadline_index` (`status`,`deadline`),
  ADD KEY `scholarships_funding_type_is_featured_index` (`funding_type`,`is_featured`);

--
-- Indeks untuk tabel `scholarship_benefits`
--
ALTER TABLE `scholarship_benefits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarship_benefits_scholarship_id_foreign` (`scholarship_id`);

--
-- Indeks untuk tabel `scholarship_categories`
--
ALTER TABLE `scholarship_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scholarship_categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `scholarship_documents`
--
ALTER TABLE `scholarship_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarship_documents_scholarship_id_foreign` (`scholarship_id`);

--
-- Indeks untuk tabel `scholarship_education_level`
--
ALTER TABLE `scholarship_education_level`
  ADD PRIMARY KEY (`scholarship_id`,`education_level_id`),
  ADD KEY `scholarship_education_level_education_level_id_foreign` (`education_level_id`);

--
-- Indeks untuk tabel `scholarship_requirements`
--
ALTER TABLE `scholarship_requirements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scholarship_requirements_scholarship_id_unique` (`scholarship_id`);

--
-- Indeks untuk tabel `scholarship_status_histories`
--
ALTER TABLE `scholarship_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarship_status_histories_scholarship_id_foreign` (`scholarship_id`),
  ADD KEY `scholarship_status_histories_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `scholarship_timelines`
--
ALTER TABLE `scholarship_timelines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `scholarship_timelines_scholarship_id_foreign` (`scholarship_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `student_achievements`
--
ALTER TABLE `student_achievements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_achievements_student_profile_id_foreign` (`student_profile_id`);

--
-- Indeks untuk tabel `student_documents`
--
ALTER TABLE `student_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_documents_user_id_document_type_index` (`user_id`,`document_type`);

--
-- Indeks untuk tabel `student_interests`
--
ALTER TABLE `student_interests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_interests_student_profile_id_foreign` (`student_profile_id`);

--
-- Indeks untuk tabel `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_profiles_user_id_unique` (`user_id`),
  ADD KEY `student_profiles_education_level_id_province_index` (`education_level_id`,`province`);

--
-- Indeks untuk tabel `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `system_settings_key_unique` (`key`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_status_index` (`role`,`status`);

--
-- Indeks untuk tabel `verification_histories`
--
ALTER TABLE `verification_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `verification_histories_verifiable_type_verifiable_id_index` (`verifiable_type`,`verifiable_id`),
  ADD KEY `verification_histories_admin_id_foreign` (`admin_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `application_documents`
--
ALTER TABLE `application_documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `education_levels`
--
ALTER TABLE `education_levels`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `eligibility_checks`
--
ALTER TABLE `eligibility_checks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `notification_preferences`
--
ALTER TABLE `notification_preferences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `providers`
--
ALTER TABLE `providers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `provider_verifications`
--
ALTER TABLE `provider_verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `scholarship_benefits`
--
ALTER TABLE `scholarship_benefits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `scholarship_categories`
--
ALTER TABLE `scholarship_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `scholarship_documents`
--
ALTER TABLE `scholarship_documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `scholarship_requirements`
--
ALTER TABLE `scholarship_requirements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `scholarship_status_histories`
--
ALTER TABLE `scholarship_status_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `scholarship_timelines`
--
ALTER TABLE `scholarship_timelines`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `student_achievements`
--
ALTER TABLE `student_achievements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `student_documents`
--
ALTER TABLE `student_documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `student_interests`
--
ALTER TABLE `student_interests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `student_profiles`
--
ALTER TABLE `student_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `verification_histories`
--
ALTER TABLE `verification_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `application_documents`
--
ALTER TABLE `application_documents`
  ADD CONSTRAINT `application_documents_bookmark_id_foreign` FOREIGN KEY (`bookmark_id`) REFERENCES `bookmarks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `application_documents_scholarship_document_id_foreign` FOREIGN KEY (`scholarship_document_id`) REFERENCES `scholarship_documents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `application_documents_student_document_id_foreign` FOREIGN KEY (`student_document_id`) REFERENCES `student_documents` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD CONSTRAINT `bookmarks_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookmarks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `eligibility_checks`
--
ALTER TABLE `eligibility_checks`
  ADD CONSTRAINT `eligibility_checks_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `eligibility_checks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `notification_preferences`
--
ALTER TABLE `notification_preferences`
  ADD CONSTRAINT `notification_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `providers`
--
ALTER TABLE `providers`
  ADD CONSTRAINT `providers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `providers_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `provider_verifications`
--
ALTER TABLE `provider_verifications`
  ADD CONSTRAINT `provider_verifications_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `providers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scholarships`
--
ALTER TABLE `scholarships`
  ADD CONSTRAINT `scholarships_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `scholarships_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `scholarship_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `scholarships_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `providers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scholarship_benefits`
--
ALTER TABLE `scholarship_benefits`
  ADD CONSTRAINT `scholarship_benefits_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scholarship_documents`
--
ALTER TABLE `scholarship_documents`
  ADD CONSTRAINT `scholarship_documents_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scholarship_education_level`
--
ALTER TABLE `scholarship_education_level`
  ADD CONSTRAINT `scholarship_education_level_education_level_id_foreign` FOREIGN KEY (`education_level_id`) REFERENCES `education_levels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scholarship_education_level_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scholarship_requirements`
--
ALTER TABLE `scholarship_requirements`
  ADD CONSTRAINT `scholarship_requirements_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `scholarship_status_histories`
--
ALTER TABLE `scholarship_status_histories`
  ADD CONSTRAINT `scholarship_status_histories_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scholarship_status_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `scholarship_timelines`
--
ALTER TABLE `scholarship_timelines`
  ADD CONSTRAINT `scholarship_timelines_scholarship_id_foreign` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `student_achievements`
--
ALTER TABLE `student_achievements`
  ADD CONSTRAINT `student_achievements_student_profile_id_foreign` FOREIGN KEY (`student_profile_id`) REFERENCES `student_profiles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `student_documents`
--
ALTER TABLE `student_documents`
  ADD CONSTRAINT `student_documents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `student_interests`
--
ALTER TABLE `student_interests`
  ADD CONSTRAINT `student_interests_student_profile_id_foreign` FOREIGN KEY (`student_profile_id`) REFERENCES `student_profiles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD CONSTRAINT `student_profiles_education_level_id_foreign` FOREIGN KEY (`education_level_id`) REFERENCES `education_levels` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `student_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `verification_histories`
--
ALTER TABLE `verification_histories`
  ADD CONSTRAINT `verification_histories_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
