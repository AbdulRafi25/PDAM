-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table pdam-sinarmas.admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.admins: ~1 rows (approximately)
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin@pdam.test', '$2y$12$cqvwkzXTXQ4GRH/A9YCa3u8HS1u2dDqd.FtbginVAG9K2v4g61jbm', '2026-12-02 08:34:36', '2026-12-02 08:34:36');

-- Dumping structure for table pdam-sinarmas.artikels
CREATE TABLE IF NOT EXISTS `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','terbit') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikels_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.artikels: ~4 rows (approximately)
INSERT INTO `artikels` (`id`, `judul`, `slug`, `isi`, `gambar`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Selamat Datang di Website PDAM', 'selamat-datang-di-website-pdam', 'Website resmi PDAM kini dapat dikelola melalui halaman administrator.\n\nInformasi layanan, berita, dan galeri akan diperbarui secara berkala.', NULL, 'terbit', '2026-12-01 08:24:55', '2026-12-01 08:24:55'),
	(2, 'Jadwal Pemeliharaan Rutin Jaringan Pipa Distribusi', 'jadwal-pemeliharaan-jaringan-pipa-distribusi', 'Dalam rangka menjaga kelancaran distribusi air bersih, tim teknis PDAM akan melakukan pemeliharaan rutin pada pipa distribusi utama.\n\nPelanggan diimbau menampung air secukupnya sebelum pekerjaan berlangsung. Mohon maaf atas ketidaknyamanan yang ditimbulkan.', 'images/layanan/perbaikan-pipa.svg', 'terbit', '2026-12-02 08:24:03', '2026-12-02 08:24:03'),
	(3, 'Tips Sederhana Menghemat Air Bersih di Rumah Tangga', 'tips-menghemat-air-bersih-di-rumah', 'Menghemat air tidak hanya membantu menjaga lingkungan, tetapi juga menekan biaya tagihan bulanan.\n\nPastikan keran selalu tertutup rapat setelah digunakan, periksa secara berkala apakah ada pipa bocor, dan gunakan air secukupnya saat mencuci kendaraan atau menyiram tanaman.', 'images/layanan/edukasi-air.svg', 'terbit', '2026-12-02 08:24:03', '2026-12-02 08:24:03'),
	(4, 'Kemudahan Pembayaran Rekening Air Tepat Waktu', 'kemudahan-pembayaran-rekening-air-bulanan', 'Kini pelanggan dapat membayar rekening air bulanan melalui loket kantor pelayanan, transfer bank mitra, maupun kanal pembayaran digital.\n\nPembayaran sebelum tanggal jatuh tempo membantu menghindari denda keterlambatan dan menjaga kelancaran sambungan air Anda.', 'images/layanan/pembayaran-rekening.svg', 'terbit', '2026-12-02 08:24:03', '2026-12-02 08:24:03');

-- Dumping structure for table pdam-sinarmas.galeris
CREATE TABLE IF NOT EXISTS `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.galeris: ~2 rows (approximately)
INSERT INTO `galeris` (`id`, `judul`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
	(2, 'Pemeliharaan Pipa Distribusi', 'Petugas lapangan melakukan pengecekan dan perbaikan pipa di wilayah layanan.', 'images/layanan/perbaikan-pipa.svg', '2026-12-02 08:24:03', '2026-12-02 08:24:03'),
	(3, 'Layanan Mobil Tangki Air Bersih', 'Distribusi air bersih cepat tanggap untuk kebutuhan darurat pelanggan.', 'images/layanan/tangki-air.svg', '2026-12-02 08:24:03', '2026-12-02 08:24:03');

-- Dumping structure for table pdam-sinarmas.layanans
CREATE TABLE IF NOT EXISTS `layanans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tarif` int unsigned NOT NULL DEFAULT '0',
  `estimasi_waktu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.layanans: ~10 rows (approximately)
INSERT INTO `layanans` (`id`, `nama_layanan`, `kategori`, `deskripsi`, `tarif`, `estimasi_waktu`, `gambar`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Pemasangan Sambungan Baru', 'Pelanggan', 'Pemasangan sambungan air bersih baru untuk rumah tangga, lengkap dengan survei lokasi, pemasangan pipa, dan meter air.', 1500000, '7 - 14 hari kerja', 'images/layanan/sambungan-baru.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(2, 'Pembayaran Rekening Air', 'Pelanggan', 'Pembayaran tagihan bulanan melalui loket, bank mitra, dan kanal pembayaran digital agar lebih praktis.', 0, 'Langsung', 'images/layanan/pembayaran-rekening.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(3, 'Pengaduan Gangguan Air', 'Pengaduan', 'Laporan air mati, air keruh, atau tekanan kecil. Tim teknis menindaklanjuti sesuai prioritas wilayah.', 0, '1 x 24 jam', 'images/layanan/pengaduan-gangguan.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(4, 'Perbaikan Pipa Bocor', 'Teknis', 'Penanganan kebocoran pipa distribusi maupun sambungan rumah oleh petugas lapangan berpengalaman.', 0, '1 - 2 hari kerja', 'images/layanan/perbaikan-pipa.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(5, 'Penggantian Meter Air', 'Teknis', 'Penggantian meter air yang rusak atau buram agar pencatatan pemakaian tetap akurat.', 0, '3 - 5 hari kerja', 'images/layanan/ganti-meter.svg', 'aktif', '2026-10-12 01:35:09', '2026-12-01 08:22:21'),
	(6, 'Layanan Tangki Air Bersih', 'Darurat', 'Pengiriman air bersih menggunakan mobil tangki untuk wilayah terdampak gangguan atau kebutuhan acara.', 350000, 'Hari yang sama', 'images/layanan/tangki-air.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(7, 'Uji Kualitas Air', 'Laboratorium', 'Pemeriksaan parameter fisik, kimia, dan bakteriologis air untuk memastikan memenuhi standar air minum.', 400000, '3 - 7 hari kerja', 'images/layanan/uji-kualitas.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(8, 'Penyambungan Kembali', 'Pelanggan', 'Pengaktifan kembali sambungan yang sempat ditutup sementara setelah tagihan dan biaya administrasi dilunasi.', 100000, '1 hari kerja', 'images/layanan/sambung-kembali.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(9, 'Balik Nama Pelanggan', 'Administrasi', 'Perubahan nama pelanggan pada rekening air karena pindah kepemilikan atau pewarisan bangunan.', 50000, '2 - 3 hari kerja', 'images/layanan/balik-nama.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09'),
	(10, 'Edukasi Hemat Air', 'Edukasi', 'Program kunjungan dan penyuluhan ke sekolah serta komunitas tentang penghematan dan pelestarian sumber air.', 0, 'Sesuai jadwal', 'images/layanan/edukasi-air.svg', 'aktif', '2026-10-12 01:35:09', '2026-10-12 01:35:09');

-- Dumping structure for table pdam-sinarmas.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.migrations: ~4 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2026_10_11_000000_create_layanans_table', 1),
	(2, '2026_12_01_000000_create_users_table', 2),
	(3, '2026_12_01_000100_create_konten_tables', 3),
	(5, '2026_12_02_000000_create_admins_table', 4);

-- Dumping structure for table pdam-sinarmas.profil_perusahaans
CREATE TABLE IF NOT EXISTS `profil_perusahaans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tentang` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.profil_perusahaans: ~1 rows (approximately)
INSERT INTO `profil_perusahaans` (`id`, `nama_perusahaan`, `tentang`, `visi`, `misi`, `alamat`, `telepon`, `email`, `jam_layanan`, `logo`, `created_at`, `updated_at`) VALUES
	(1, 'PDAM Sinarmas', 'Perusahaan daerah yang bergerak di bidang penyediaan dan pendistribusian air bersih kepada masyarakat. Kami terus meningkatkan kualitas, kontinuitas, dan jangkauan layanan.', 'Menjadi penyedia air bersih terpercaya yang melayani seluruh lapisan masyarakat dengan prima.', 'Menyediakan air yang memenuhi standar kualitas.\nMemperluas jangkauan dan menjaga kontinuitas pasokan.\nMemberikan pelayanan pelanggan yang cepat dan transparan.', 'Jl. Boulevard Barat, West BSD, Sampora, Kec. Cisauk, Tangerang, Banten 15345', '1500765', 'customer.care@sinarmasland.com', 'Senin - Jumat 08.00 - 16.00. Pengaduan gangguan air diterima 24 jam.', NULL, '2026-12-01 08:24:55', '2026-12-01 08:24:55');

-- Dumping structure for table pdam-sinarmas.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pdam-sinarmas.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
	(2, 'Budi Santoso', 'pelanggan@pdam.test', '$2y$12$KSklx.6DmLHqYFvunyD1Mu7hSCkJZeKIidg4SDfus5/nqN7N0hGn6', '2026-12-02 08:23:58', '2026-12-02 08:34:40');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
