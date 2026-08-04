-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Agu 2026 pada 23.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_mobil`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_mobils`
--

CREATE TABLE `kategori_mobils` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_mobils`
--

INSERT INTO `kategori_mobils` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(9, 'Low MPV', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(10, 'City Car / Hatchback', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(11, 'Medium MPV', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(12, 'Medium MPV / Hybrid', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(13, 'SUV / High', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(14, 'Luxury MPV', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(15, 'Commercial Minibus', '2026-07-30 08:48:55', '2026-07-30 08:48:55'),
(16, 'Compact SUV', '2026-07-31 06:09:35', '2026-07-31 06:09:35'),
(17, 'LCGC / MPV', '2026-07-31 06:09:35', '2026-07-31 06:09:35'),
(18, 'LCGC / City Car', '2026-07-31 06:09:35', '2026-07-31 06:09:35'),
(19, 'Crossover MPV', '2026-07-31 06:09:35', '2026-07-31 06:09:35'),
(20, 'Electric City Car', '2026-07-31 06:09:35', '2026-07-31 06:09:35'),
(21, 'Electric SUV', '2026-07-31 06:09:35', '2026-07-31 06:09:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_15_040901_create_kategori_mobils_table', 1),
(5, '2026_07_15_040924_create_mobils_table', 1),
(6, '2026_07_15_041009_create_pelanggans_table', 1),
(7, '2026_07_15_041025_create_penyewaans_table', 1),
(8, '2026_07_15_041041_create_pengembalians_table', 1),
(9, '2026_07_21_065651_create_pemilik_mobils_table', 2),
(10, '2026_07_21_070234_add_pemilik_id_to_mobils_table', 3),
(11, '2026_07_21_091852_add_gender_foto_ktp_to_pelanggans_table', 3),
(12, '2026_07_28_045651_add_bukti_pelunasan_to_pengembalians_table', 4),
(13, '2026_07_28_053450_add_status_bayar_to_penyewaans_table', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mobils`
--

CREATE TABLE `mobils` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pemilik_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `merk` varchar(255) NOT NULL,
  `nama_mobil` varchar(255) NOT NULL,
  `plat_nomor` varchar(255) NOT NULL,
  `tahun` year(4) NOT NULL,
  `harga_sewa` decimal(10,2) NOT NULL,
  `status` enum('tersedia','disewa') NOT NULL DEFAULT 'tersedia',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mobils`
--

INSERT INTO `mobils` (`id`, `pemilik_id`, `kategori_id`, `merk`, `nama_mobil`, `plat_nomor`, `tahun`, `harga_sewa`, `status`, `foto`, `created_at`, `updated_at`) VALUES
(39, 5, 9, 'Toyota', 'Avanza 1.3 G CVT', 'B 1428 DKP', '2022', 350000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-30 23:42:30'),
(40, 6, 9, 'Daihatsu', 'Xenia 1.5 R CVT', 'B 2109 SFO', '2023', 330000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(41, 7, 10, 'Honda', 'Brio Satya E CVT', 'D 1842 ABJ', '2021', 300000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(42, 8, 11, 'Toyota', 'Innova Reborn 2.4 G Diesel', 'BK 1357 AF', '2022', 500000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(43, 9, 9, 'Mitsubishi', 'Xpander Ultimate CVT', 'L 1982 CXX', '2023', 400000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(44, 10, 12, 'Toyota', 'Kijang Innova Zenix 2.0 V HV', 'B 1082 TZN', '2023', 650000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(45, 11, 9, 'Suzuki', 'Ertiga GX AT', 'AB 1604 QA', '2022', 325000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(46, 12, 13, 'Toyota', 'Fortuner 2.8 VRZ 4x2', 'B 888 TRK', '2023', 750000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(47, 13, 14, 'Toyota', 'Alphard 2.5 G AT', 'B 1 TRC', '2022', 1200000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(48, 14, 15, 'Toyota', 'HiAce Commuter 2.5', 'B 7412 SAA', '2021', 900000.00, 'tersedia', NULL, '2026-07-31 05:29:44', '2026-07-31 05:29:44'),
(49, 9, 16, 'Honda', 'HR-V 1.5 SE CVT', 'B 2419 PQR', '2022', 550000.00, 'tersedia', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(50, 6, 9, 'Hyundai', 'Stargazer Prime IVT', 'B 1782 WXY', '2023', 380000.00, 'tersedia', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(51, 7, 16, 'Toyota', 'Raize 1.0 Turbo GR Sport', 'D 1523 KMN', '2022', 400000.00, 'tersedia', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(52, 14, 13, 'Mitsubishi', 'Pajero Sport 2.4 Dakar 4x2', 'B 999 MSH', '2023', 1150000.00, 'tersedia', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(53, 15, 17, 'Daihatsu', 'Sigra 1.2 R DLX AT', 'BK 1672 OP', '2021', 250000.00, 'tersedia', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(54, 16, 18, 'Toyota', 'Agya 1.2 G CVT', 'L 1421 RTY', '2023', 280000.00, 'disewa', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(55, 17, 19, 'Suzuki', 'XL7 Alpha AT', 'AB 1903 ZX', '2022', 400000.00, 'disewa', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(56, 17, 15, 'Toyota', 'HiAce Premio 2.8', 'B 7801 SBB', '2022', 1400000.00, 'disewa', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(57, 18, 20, 'Wuling', 'Air ev Long Range', 'B 2026 EV', '2023', 450000.00, 'disewa', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45'),
(58, 19, 21, 'Hyundai', 'Ioniq 5 Signature Long Range', 'B 1001 ION', '2023', 1800000.00, 'disewa', NULL, '2026-07-31 06:19:45', '2026-07-31 06:19:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggans`
--

CREATE TABLE `pelanggans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `no_ktp` varchar(255) DEFAULT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pelanggans`
--

INSERT INTO `pelanggans` (`id`, `nama`, `jenis_kelamin`, `alamat`, `no_hp`, `no_ktp`, `foto_ktp`, `created_at`, `updated_at`) VALUES
(9, 'Budi Santoso', 'Laki-laki', 'Jl. Merdeka No. 45, Jakarta Selatan', '081289012345', NULL, 'ktp_budi_santoso.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(10, 'Siti Nurhaliza', 'Perempuan', 'Jl. Mawar No. 12, Bandung', '085712345678', NULL, 'ktp_siti_nurhaliza.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(11, 'Rian Hidayat', 'Laki-laki', 'Jl. Diponegoro No. 88, Surabaya', '081345678901', NULL, 'ktp_rian_hidayat.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(12, 'Dewi Lestari', 'Perempuan', 'Jl. Gajah Mada No. 34, Medan', '082198765432', NULL, 'ktp_dewi_lestari.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(13, 'Ahmad Fauzi', 'Laki-laki', 'Jl. Sudirman No. 102, Yogyakarta', '085234567890', NULL, 'ktp_ahmad_fauzi.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(14, 'Maya Putri', 'Perempuan', 'Jl. Pemuda No. 17, Semarang', '087865432109', NULL, 'ktp_maya_putri.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(15, 'Eko Prasetyo', 'Laki-laki', 'Jl. Veterans No. 56, Malang', '081901234567', NULL, 'ktp_eko_prasetyo.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(16, 'Nia Ramadhani', 'Perempuan', 'Jl. Gatot Subroto No. 23, Denpasar', '083887654321', NULL, 'ktp_nia_ramadhani.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(17, 'Rizky Febrian', 'Laki-laki', 'Jl. Ahmad Yani No. 78, Makassar', '081123456789', NULL, 'ktp_rizky_febrian.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(18, 'Indah Permata', 'Perempuan', 'Jl. Pahlawan No. 9, Palembang', '085376543210', NULL, 'ktp_indah_permata.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(19, 'Fajar Nugraha', 'Laki-laki', 'Jl. Asia Afrika No. 65, Bandung', '081234561122', NULL, 'ktp_fajar_nugraha.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(20, 'Dina Kusumawat', 'Perempuan', 'Jl. Imam Bonjol No. 41, Padang', '085678903344', NULL, 'ktp_dina_kusuma.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(21, 'Bagus Setiawan', 'Laki-laki', 'Jl. Urip Sumoharjo No. 19, Surakarta', '081390125566', NULL, 'ktp_bagus_setiawan.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(22, 'Fitri Handayani', 'Perempuan', 'Jl. Kartini No. 8, Pekanbaru', '082211227788', NULL, 'ktp_fitri_handayani.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(23, 'Aditya Pratama', 'Laki-laki', 'Jl. Suprapto No. 31, Balikpapan', '085133449900', NULL, 'ktp_aditya_pratama.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(24, 'Novi Anggraini', 'Perempuan', 'Jl. Raden Intan No. 50, Bandar Lampung', '087755661133', NULL, 'ktp_novi_anggraini.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(25, 'Hendra Wijaya', 'Laki-laki', 'Jl. Yos Sudarso No. 14, Samarinda', '081877882244', NULL, 'ktp_hendra_wijaya.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(26, 'Tari Kurnia', 'Perempuan', 'Jl. Hayam Wuruk No. 27, Jambi', '083199003355', NULL, 'ktp_tari_kurnia.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(27, 'Aris Munandar', 'Laki-laki', 'Jl. Teuku Umar No. 82, Banda Aceh', '085211335577', NULL, 'ktp_aris_munandar.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31'),
(28, 'Rina Marlina', 'Perempuan', 'Jl. Sam Ratulangi No. 15, Manado', '081222446688', NULL, 'ktp_rina_marlina.jpg', '2026-07-31 05:43:31', '2026-07-31 05:43:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemilik_mobils`
--

CREATE TABLE `pemilik_mobils` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pemilik` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pemilik_mobils`
--

INSERT INTO `pemilik_mobils` (`id`, `nama_pemilik`, `alamat`, `no_hp`, `created_at`, `updated_at`) VALUES
(5, 'Budi Santoso', 'Jl. Merdeka No.45, Jakarta Selatan', '081234567801', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(6, 'Siti Nurhaliza', 'Jl. Mawar No.12, Bandung', '081234567802', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(7, 'Rian Hidayat', 'Jl. Diponegoro No.88, Surabaya', '081234567803', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(8, 'Dewi Lestari', 'Jl. Gajah Mada No.34, Medan', '081234567804', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(9, 'Ahmad Fauzi', 'Jl. Sudirman No.102, Yogyakarta', '081234567805', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(10, 'Maya Putri', 'Jl. Pemuda No.17, Semarang', '081234567806', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(11, 'Eko Prasetyo', 'Jl. Veteran No.56, Malang', '081234567807', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(12, 'Nia Ramadhani', 'Jl. Gatot Subroto No.23, Denpasar', '081234567808', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(13, 'Rizky Febrian', 'Jl. Ahmad Yani No.78, Makassar', '081234567809', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(14, 'Indah Permata', 'Jl. Pahlawan No.9, Palembang', '081234567810', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(15, 'Fajar Nugraha', 'Jl. Asia Afrika No.65, Bandung', '081234567811', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(16, 'Dina Kusumawati', 'Jl. Imam Bonjol No.41, Padang', '081234567812', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(17, 'Bagus Setiawan', 'Jl. Urip Sumoharjo No.19, Surakarta', '081234567813', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(18, 'Fitri Handayani', 'Jl. Kartini No.8, Pekanbaru', '081234567814', '2026-07-30 08:46:26', '2026-07-30 08:46:26'),
(19, 'Aditya Pratama', 'Jl. Suprapto No.31, Balikpapan', '081234567815', '2026-07-30 08:46:26', '2026-07-30 08:46:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalians`
--

CREATE TABLE `pengembalians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penyewaan_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_dikembalikan` date NOT NULL,
  `denda` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bukti_pelunasan` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengembalians`
--

INSERT INTO `pengembalians` (`id`, `penyewaan_id`, `tanggal_dikembalikan`, `denda`, `bukti_pelunasan`, `keterangan`, `created_at`, `updated_at`) VALUES
(16, 21, '2026-07-04', 0.00, 'bukti_pelunasan/pelunasan_1.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(17, 22, '2026-07-05', 0.00, 'bukti_pelunasan/pelunasan_2.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(18, 23, '2026-07-07', 100000.00, 'bukti_pelunasan/pelunasan_3.jpg', 'Terlambat 1 hari', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(19, 24, '2026-07-08', 0.00, 'bukti_pelunasan/pelunasan_4.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(20, 25, '2026-07-10', 200000.00, 'bukti_pelunasan/pelunasan_5.jpg', 'Terlambat 2 hari', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(21, 26, '2026-07-09', 0.00, 'bukti_pelunasan/pelunasan_6.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(22, 27, '2026-07-11', 100000.00, 'bukti_pelunasan/pelunasan_7.jpg', 'Terlambat 1 hari', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(23, 28, '2026-07-11', 0.00, 'bukti_pelunasan/pelunasan_8.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(24, 29, '2026-07-14', 300000.00, 'bukti_pelunasan/pelunasan_9.jpg', 'Terlambat 3 hari', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(25, 30, '2026-07-12', 0.00, 'bukti_pelunasan/pelunasan_10.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(26, 31, '2026-07-14', 0.00, 'bukti_pelunasan/pelunasan_11.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(27, 32, '2026-07-16', 100000.00, 'bukti_pelunasan/pelunasan_12.jpg', 'Terlambat 1 hari', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(28, 33, '2026-07-16', 0.00, 'bukti_pelunasan/pelunasan_13.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(29, 34, '2026-07-19', 200000.00, 'bukti_pelunasan/pelunasan_14.jpg', 'Terlambat 2 hari', '2026-07-31 07:16:20', '2026-07-31 07:16:20'),
(30, 35, '2026-07-19', 0.00, 'bukti_pelunasan/pelunasan_15.jpg', 'Tepat waktu', '2026-07-31 07:16:20', '2026-07-31 07:16:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyewaans`
--

CREATE TABLE `penyewaans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `mobil_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_sewa` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `dp` decimal(12,2) NOT NULL,
  `sisa_bayar` decimal(12,2) NOT NULL,
  `status_pembayaran` enum('Belum Lunas','Lunas') NOT NULL DEFAULT 'Belum Lunas',
  `status` enum('disewa','selesai') NOT NULL DEFAULT 'disewa',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `bukti_dp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penyewaans`
--

INSERT INTO `penyewaans` (`id`, `pelanggan_id`, `mobil_id`, `tanggal_sewa`, `tanggal_kembali`, `total_harga`, `dp`, `sisa_bayar`, `status_pembayaran`, `status`, `created_at`, `updated_at`, `bukti_dp`) VALUES
(21, 9, 39, '2026-07-01', '2026-07-04', 1050000.00, 840000.00, 210000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_1.jpg'),
(22, 10, 40, '2026-07-02', '2026-07-05', 990000.00, 792000.00, 198000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_2.jpg'),
(23, 11, 41, '2026-07-03', '2026-07-06', 900000.00, 720000.00, 180000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_3.jpg'),
(24, 12, 42, '2026-07-04', '2026-07-08', 2000000.00, 1600000.00, 400000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_4.jpg'),
(25, 13, 43, '2026-07-05', '2026-07-08', 1200000.00, 960000.00, 240000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_5.jpg'),
(26, 14, 44, '2026-07-06', '2026-07-09', 1950000.00, 1560000.00, 390000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_6.jpg'),
(27, 15, 45, '2026-07-07', '2026-07-10', 975000.00, 780000.00, 195000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_7.jpg'),
(28, 16, 46, '2026-07-08', '2026-07-11', 2250000.00, 1800000.00, 450000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_8.jpg'),
(29, 17, 47, '2026-07-09', '2026-07-11', 2400000.00, 1920000.00, 480000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_9.jpg'),
(30, 18, 48, '2026-07-10', '2026-07-12', 1800000.00, 1440000.00, 360000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_10.jpg'),
(31, 19, 49, '2026-07-11', '2026-07-14', 1650000.00, 1320000.00, 330000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_11.jpg'),
(32, 20, 50, '2026-07-12', '2026-07-15', 1140000.00, 912000.00, 228000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_12.jpg'),
(33, 21, 51, '2026-07-13', '2026-07-16', 1200000.00, 960000.00, 240000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_13.jpg'),
(34, 22, 52, '2026-07-14', '2026-07-17', 3450000.00, 2760000.00, 690000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_14.jpg'),
(35, 23, 53, '2026-07-15', '2026-07-19', 1000000.00, 800000.00, 200000.00, 'Lunas', 'selesai', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_15.jpg'),
(36, 24, 54, '2026-07-16', '2026-07-19', 840000.00, 672000.00, 168000.00, 'Belum Lunas', 'disewa', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_1.jpg'),
(37, 25, 55, '2026-07-17', '2026-07-20', 1200000.00, 960000.00, 240000.00, 'Belum Lunas', 'disewa', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_2.jpg'),
(38, 26, 56, '2026-07-18', '2026-07-21', 4200000.00, 3360000.00, 840000.00, 'Belum Lunas', 'disewa', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_3.jpg'),
(39, 27, 57, '2026-07-19', '2026-07-22', 1350000.00, 1080000.00, 270000.00, 'Belum Lunas', 'disewa', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_4.jpg'),
(40, 28, 58, '2026-07-20', '2026-07-23', 5400000.00, 4320000.00, 1080000.00, 'Belum Lunas', 'disewa', '2026-07-31 07:09:53', '2026-07-31 07:09:53', 'dp/dp_5.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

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
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indeks untuk tabel `kategori_mobils`
--
ALTER TABLE `kategori_mobils`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mobils`
--
ALTER TABLE `mobils`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mobils_plat_nomor_unique` (`plat_nomor`),
  ADD KEY `mobils_kategori_id_foreign` (`kategori_id`),
  ADD KEY `mobils_pemilik_id_foreign` (`pemilik_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pelanggans`
--
ALTER TABLE `pelanggans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pelanggans_no_ktp_unique` (`no_ktp`) USING BTREE;

--
-- Indeks untuk tabel `pemilik_mobils`
--
ALTER TABLE `pemilik_mobils`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengembalians`
--
ALTER TABLE `pengembalians`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengembalians_penyewaan_id_foreign` (`penyewaan_id`);

--
-- Indeks untuk tabel `penyewaans`
--
ALTER TABLE `penyewaans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penyewaans_pelanggan_id_foreign` (`pelanggan_id`),
  ADD KEY `penyewaans_mobil_id_foreign` (`mobil_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_mobils`
--
ALTER TABLE `kategori_mobils`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `mobils`
--
ALTER TABLE `mobils`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `pelanggans`
--
ALTER TABLE `pelanggans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `pemilik_mobils`
--
ALTER TABLE `pemilik_mobils`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `pengembalians`
--
ALTER TABLE `pengembalians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `penyewaans`
--
ALTER TABLE `penyewaans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `mobils`
--
ALTER TABLE `mobils`
  ADD CONSTRAINT `mobils_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_mobils` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mobils_pemilik_id_foreign` FOREIGN KEY (`pemilik_id`) REFERENCES `pemilik_mobils` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengembalians`
--
ALTER TABLE `pengembalians`
  ADD CONSTRAINT `pengembalians_penyewaan_id_foreign` FOREIGN KEY (`penyewaan_id`) REFERENCES `penyewaans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penyewaans`
--
ALTER TABLE `penyewaans`
  ADD CONSTRAINT `penyewaans_mobil_id_foreign` FOREIGN KEY (`mobil_id`) REFERENCES `mobils` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penyewaans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
