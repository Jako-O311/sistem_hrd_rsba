-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Okt 2026 pada 06.12
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rsba_hrd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat_medis`
--

CREATE TABLE `alat_medis` (
  `id` int(11) NOT NULL,
  `no_alat` varchar(100) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `merk` varchar(255) NOT NULL,
  `tgl_pengadaan` date DEFAULT NULL,
  `kalibrasi` date NOT NULL,
  `kondisi` varchar(500) NOT NULL,
  `id_ruang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat_medis`
--

INSERT INTO `alat_medis` (`id`, `no_alat`, `nama`, `merk`, `tgl_pengadaan`, `kalibrasi`, `kondisi`, `id_ruang`) VALUES
(1, '001', 'tesnama1', 'tesmerk1', '2026-09-29', '2026-08-28', 'baik', 1),
(4, '002/TEST/IT/2026', 'tesalatmedis2', 'Tester Brand', '2026-09-18', '2026-09-24', 'baik', 7),
(5, '01268', 'tensi', '-', '2026-09-18', '2026-09-18', 'norma;', 12);

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat_non_medis`
--

CREATE TABLE `alat_non_medis` (
  `id` int(11) NOT NULL,
  `no_alat` varchar(100) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `merk` varchar(255) NOT NULL,
  `tgl_pengadaan` date NOT NULL,
  `kondisi` varchar(500) NOT NULL,
  `id_ruang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat_non_medis`
--

INSERT INTO `alat_non_medis` (`id`, `no_alat`, `nama`, `merk`, `tgl_pengadaan`, `kondisi`, `id_ruang`) VALUES
(1, '011/non/it/2026', 'tesalatnonmedis11', 'tesmerknonmedis11', '2026-08-29', 'baik', 3),
(2, '002/NON/IT/2026', 'alatnonmedis2', 'brand merk', '2026-09-16', 'baik', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_eks`
--

CREATE TABLE `dokumen_eks` (
  `id` varchar(255) NOT NULL,
  `nama_berkas` varchar(500) NOT NULL,
  `deskripsi` varchar(1000) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `tgl_mou` date NOT NULL,
  `url_berkas` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen_eks`
--

INSERT INTO `dokumen_eks` (`id`, `nama_berkas`, `deskripsi`, `id_kategori`, `tgl_mou`, `url_berkas`) VALUES
('g71RPxGxki', 'tesberkaseksternal11111111111111111111111111111', 'deskripsi111nawfipnpawnf', 1, '2026-09-15', '20260914023700_S.Ket Selesai Magang - Copy.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_int`
--

CREATE TABLE `dokumen_int` (
  `id` varchar(255) NOT NULL,
  `nama_berkas` varchar(500) NOT NULL,
  `deskripsi` varchar(1000) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `url_berkas` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen_int`
--

INSERT INTO `dokumen_int` (`id`, `nama_berkas`, `deskripsi`, `id_kategori`, `tanggal`, `url_berkas`) VALUES
('mPADTuO0TD', 'dokumen internal 1', 'ini adalah deskripsi dokumen internal 1', 4, '2026-09-15', '20260917023515_CV ATS Jati Prakoso.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_rs`
--

CREATE TABLE `dokumen_rs` (
  `id` varchar(255) NOT NULL,
  `nama` varchar(500) NOT NULL,
  `deskripsi` varchar(1000) NOT NULL,
  `tgl_mou` date NOT NULL,
  `url_berkas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen_rs`
--

INSERT INTO `dokumen_rs` (`id`, `nama`, `deskripsi`, `tgl_mou`, `url_berkas`) VALUES
('2', 'PETUNJUK TEKNIS PELAKSANAAN PELAYANAN KEBIDANAN DAN NEONATAL DALAM RANGKA IMPLEMENTASI PERATURAN MENTERI KESEHATAN NOMOR 3 TAHUN 2023 TENTANG STANDAR TARIF PELAYANAN KESEHATAN DALAM PENYELENGGARAAN PROGRAM JAMINAN KESEHATAN', '', '2026-09-09', '20260903042618_Screenshot 2026-09-03 112532.png'),
('8jnRBfz2y4', 'surat A', '', '2026-09-07', '20260914040241_UU Nomor 44 Tahun 2009 (1).pdf'),
('GJZmXGCjEd', 'tesdeskripsidokumenrs1', 'ini adalah kolom deskripsi1', '2026-09-14', '20260914070049_CV ATS Jati Prakoso.pdf'),
('lU4E46gFcl', 'dhailhfipahwpfhp', '', '2026-09-14', '20260914064944_S.Ket Selesai Magang - Copy.pdf'),
('rffCwFGtWz', 'p', 'p', '2026-09-15', '20260915031133_BY NY KHUSNUL KHOTIMAH.pdf'),
('rUTQqcfiPhjICCEGF57QvVOR5BkVtnZr', 'tesdokumen3', '', '2026-09-03', '20260901074603_CV ATS Jati Prakoso.pdf'),
('yrLcc3z1KW', 'tes lagi 123', '', '2026-09-14', '20260914065347_S.Ket Selesai Magang - Copy (5).pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_sop`
--

CREATE TABLE `dokumen_sop` (
  `id` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` varchar(255) NOT NULL,
  `tgl_dikeluarkan` date NOT NULL,
  `url_berkas` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen_sop`
--

INSERT INTO `dokumen_sop` (`id`, `judul`, `isi`, `tgl_dikeluarkan`, `url_berkas`) VALUES
('BbSMxiNNLP', '111noihio', '2222222ytydtdty', '2026-09-23', '20260910072727_presensi aldri 1.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_berkas_eks`
--

CREATE TABLE `kategori_berkas_eks` (
  `id` int(11) NOT NULL,
  `kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_berkas_eks`
--

INSERT INTO `kategori_berkas_eks` (`id`, `kategori`) VALUES
(1, 'Surat Permohonan'),
(2, 'MOU'),
(3, 'PKS'),
(4, 'SPK'),
(5, 'teskategorieksternal5');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_berkas_int`
--

CREATE TABLE `kategori_berkas_int` (
  `id` int(11) NOT NULL,
  `kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_berkas_int`
--

INSERT INTO `kategori_berkas_int` (`id`, `kategori`) VALUES
(1, 'Pedoman'),
(2, 'SOP'),
(3, 'Laporan Internal'),
(4, 'Program Kerja'),
(5, 'Dokumen Akreditasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_ruang`
--

CREATE TABLE `kategori_ruang` (
  `id` int(11) NOT NULL,
  `nama_ruang` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_ruang`
--

INSERT INTO `kategori_ruang` (`id`, `nama_ruang`) VALUES
(1, 'Pendaftaran'),
(2, 'Farmasi'),
(3, 'IGD'),
(4, 'IKO'),
(5, 'Kantor'),
(6, 'Kelas 1 & VIP'),
(7, 'Kelas 2 & 3'),
(8, 'Nakes Lain'),
(9, 'Kasir'),
(10, 'Laboratorium'),
(11, 'Poli'),
(12, 'ICU'),
(13, 'VK'),
(14, 'SDM');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_kerusakan`
--

CREATE TABLE `laporan_kerusakan` (
  `id` int(11) NOT NULL,
  `id_ruang` int(11) NOT NULL,
  `nama_pengirim` varchar(255) NOT NULL,
  `jam_pengirim` time NOT NULL DEFAULT current_timestamp(),
  `jam_tindakan` time NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(4, '2014_10_12_000000_create_users_table', 1),
(5, '2014_10_12_100000_create_password_resets_table', 1),
(6, '2019_08_19_000000_create_failed_jobs_table', 1),
(7, '2026_08_22_013659_create_profils_table', 1),
(8, '2026_08_22_013757_create_ruangs_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `otoritas`
--

CREATE TABLE `otoritas` (
  `id` int(11) NOT NULL,
  `nama_otoritas` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `otoritas`
--

INSERT INTO `otoritas` (`id`, `nama_otoritas`) VALUES
(1, 'Admin'),
(2, 'SDM'),
(3, 'IPRS');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nrp` varchar(100) NOT NULL,
  `id_otoritas` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `nomor_hp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL,
  `tgl_kontrak_awal` date NOT NULL,
  `tgl_kontrak_akhir` date NOT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `cu` varchar(100) DEFAULT NULL,
  `kontrak_kerja` varchar(100) DEFAULT NULL,
  `sertifikat` varchar(100) DEFAULT NULL,
  `surat_keputusan` varchar(100) DEFAULT NULL,
  `sip` varchar(100) DEFAULT NULL,
  `str` varchar(100) DEFAULT NULL,
  `dokumen_lain` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id`, `username`, `password`, `nrp`, `id_otoritas`, `nama_lengkap`, `jenis_kelamin`, `alamat`, `nomor_hp`, `email`, `status_aktif`, `tgl_kontrak_awal`, `tgl_kontrak_akhir`, `foto`, `cu`, `kontrak_kerja`, `sertifikat`, `surat_keputusan`, `sip`, `str`, `dokumen_lain`) VALUES
(2, 'user1', '$2y$10$ax.9Uh89I6.5LCTtQWp7BO5B9foytzyFEQcBcwTslUCIfXnb.AoOi', '1234', 2, 'user1', 'L', 'asdf', '1234', 'a@a.mail.com', 1, '2026-08-26', '2026-09-30', NULL, '20260911030939_CV ATS Jati Prakoso.pdf', '20260912021959_b3211486-f185-4566-bf2f-e52c4c408880.pdf', '20260912022836_Sertifikat_Jati Prakoso_Pemasaran Digital Dasar.pdf', '20260912022353_Sertifikat Webinar Psychosocial First Aid Jati Prakoso.pdf', '20260912022420_Sertifikat_Jati Prakoso_Pemasaran Digital Dasar.pdf', '20260912022438_Sertikat ToC Literasi Digital Jati Prakoso.pdf', '20260915070124_CV ATS Jati Prakoso.pdf'),
(3, 'user2', '$2y$10$eU8bGVgsfnjZgkRfeF9pP.mWtZWCq3jT52zdxX4MT23kCG/EVg2Oe', '44433', 3, 'user2', 'P', 'awdawfafw', '123114', 'b@b.com', 1, '2026-08-26', '2026-08-28', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'user3', '$2y$10$Wywuh83p1duX0bPaAQXYW.0L9nu.90OoxYmtKuLOHtesbVN3V7FH2', '87655', 3, 'user3', 'L', 'adwadaw', '2141553252', 'e@e.com', 0, '2026-08-26', '2026-08-27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'user4', '$2y$10$m3rLCGEBhMS6ihz5YqbbGet88KNLv1ZCLWJowFM26XsCHJ3o/KP72', '6463447', 2, 'user4', 'L', 'sdagawegew', '253252362', 'f@f.com', 1, '2026-08-26', '2026-08-27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'user5', '$2y$10$N2LbSpYYMA17YpA5K8sH4ueXpNojXK.hyVn98xyJ3Lq6v.PW1EMea', '826196491', 3, 'user5', 'L', 'dawfwagawg', '2532523626346', 'h@h.com', 1, '2026-08-26', '2026-08-28', NULL, '20260826042925_CV ATS Jati Prakoso.pdf', '20260826042925_S.Ket Selesai Magang - Copy.pdf', '20260826042925_S.Ket Selesai Magang - Copy (4).pdf', '20260826042925_S.Ket Selesai Magang - Copy (2).pdf', '20260826042925_S.Ket Selesai Magang - Copy (5).pdf', '20260826042925_S.Ket Selesai Magang - Copy (3).pdf', NULL),
(8, 'user6', '$2y$10$qel/4XqoSEPgef2lDNST5uUlIrg6p1NKZsHR7wsdGGjbAJKSzUi0q', '34623454772', 2, 'user6', 'L', 'dawfawfwa', '3436277234745', 'w@w.com', 1, '2026-08-26', '2026-08-27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'admin1', '$2y$10$YUTKlufutFTRX2/JPFP6ruSJ2IfLcRuphONOWYmjF1o7UTKzs5h7e', '12345789982', 1, 'admin1', 'L', 'nfaowbofibowa', '17295715836019750', 'ad@ad.com', 1, '2026-09-08', '2026-09-09', '20260922014901_download.jpg', '20261008071420_CV ATS Jati Prakoso.pdf', '', '', '', '', '', NULL),
(10, 'usersdm5', '$2y$10$YR9OuVaEOIjQrT9YnoPa3udHT1dycTwCYQJ5ZaxDycBpP5xG.Pu2a', '519065263', 3, 'testfoto', 'L', 'fmanwfinawion', '23523562', 'foto@foto.com', 1, '2026-09-19', '2026-09-21', '20260919035154_download.jpg', '', '', '', '', '', '', ''),
(11, 'user8', '$2y$10$vDDZs5LE6bT5ewBW64qZx.zaUjS/ReWiZUQEvgA0xhY8eQ7No6qoy', '6916429', 2, 'user8', 'L', 'ndpaipfnioawnio', '17407140214', 'a@a.mail.com', 1, '2026-09-29', '2026-10-22', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profils`
--

CREATE TABLE `profils` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruangs`
--

CREATE TABLE `ruangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Indeks untuk tabel `alat_medis`
--
ALTER TABLE `alat_medis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ruang_alat_medis` (`id_ruang`);

--
-- Indeks untuk tabel `alat_non_medis`
--
ALTER TABLE `alat_non_medis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ruang_alat_non_medis` (`id_ruang`);

--
-- Indeks untuk tabel `dokumen_eks`
--
ALTER TABLE `dokumen_eks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kategori_berkas_eksternal` (`id_kategori`) USING BTREE;

--
-- Indeks untuk tabel `dokumen_int`
--
ALTER TABLE `dokumen_int`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kategori_berkas_internal` (`id_kategori`);

--
-- Indeks untuk tabel `dokumen_rs`
--
ALTER TABLE `dokumen_rs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dokumen_sop`
--
ALTER TABLE `dokumen_sop`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_berkas_eks`
--
ALTER TABLE `kategori_berkas_eks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_berkas_int`
--
ALTER TABLE `kategori_berkas_int`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_ruang`
--
ALTER TABLE `kategori_ruang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laporan_kerusakan`
--
ALTER TABLE `laporan_kerusakan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ruang` (`id_ruang`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `otoritas`
--
ALTER TABLE `otoritas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_otoritas` (`id_otoritas`);

--
-- Indeks untuk tabel `profils`
--
ALTER TABLE `profils`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ruangs`
--
ALTER TABLE `ruangs`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT untuk tabel `alat_medis`
--
ALTER TABLE `alat_medis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `alat_non_medis`
--
ALTER TABLE `alat_non_medis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_berkas_eks`
--
ALTER TABLE `kategori_berkas_eks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori_berkas_int`
--
ALTER TABLE `kategori_berkas_int`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori_ruang`
--
ALTER TABLE `kategori_ruang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `laporan_kerusakan`
--
ALTER TABLE `laporan_kerusakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `otoritas`
--
ALTER TABLE `otoritas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `profils`
--
ALTER TABLE `profils`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ruangs`
--
ALTER TABLE `ruangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alat_medis`
--
ALTER TABLE `alat_medis`
  ADD CONSTRAINT `fk_ruang_alat_medis` FOREIGN KEY (`id_ruang`) REFERENCES `kategori_ruang` (`id`);

--
-- Ketidakleluasaan untuk tabel `alat_non_medis`
--
ALTER TABLE `alat_non_medis`
  ADD CONSTRAINT `fk_ruang_alat_non_medis` FOREIGN KEY (`id_ruang`) REFERENCES `kategori_ruang` (`id`);

--
-- Ketidakleluasaan untuk tabel `dokumen_eks`
--
ALTER TABLE `dokumen_eks`
  ADD CONSTRAINT `fk_kategori_berkas` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_berkas_eks` (`id`);

--
-- Ketidakleluasaan untuk tabel `dokumen_int`
--
ALTER TABLE `dokumen_int`
  ADD CONSTRAINT `fk_kategori_berkas_internal` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_berkas_eks` (`id`);

--
-- Ketidakleluasaan untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `fk_otoritas` FOREIGN KEY (`id_otoritas`) REFERENCES `otoritas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
