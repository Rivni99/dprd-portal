-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Nov 2025 pada 14.19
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
-- Database: `dprd_portal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kontak` varchar(150) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT 'Umum',
  `pesan` text NOT NULL,
  `prioritas` tinyint(4) NOT NULL DEFAULT 3,
  `status` enum('baru','proses','selesai') DEFAULT 'baru',
  `status_verifikasi` enum('pending','terverifikasi','ditolak','') NOT NULL,
  `lampiran` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aspirasi`
--

INSERT INTO `aspirasi` (`id`, `nama`, `kontak`, `kategori`, `pesan`, `prioritas`, `status`, `status_verifikasi`, `lampiran`, `created_at`) VALUES
(1, 'Basilius Mario Vikranta Rahanubun', 'fickyrahanubun@gmail.com', 'Kegiatan', 'tolong tambah doi', 3, '', 'ditolak', '', '2025-10-23 05:55:43'),
(2, 'Mario', 'we', 'Umum', 'ewewe', 2, 'baru', 'pending', '', '2025-10-23 07:07:06'),
(3, 'Mario', 'we', 'Umum', 'ewewe', 2, 'baru', 'pending', '', '2025-10-23 07:07:52'),
(4, 'Basilius Mario Vikranta Rahanubun', 'fickyrahanubun@gmail.com', 'Darurat', 'Puji syukur ke hadirat Tuhan Yang Maha Esa, atas limpahan rahmat, kasih, bimbingan, serta penyertaan-Nya, saya dapat menyelesaikan Laporan BKP Riset ini dengan baik dan tepat waktu. Tanpa tuntunan dan penyertaan dari-Nya, tentu laporan ini tidak akan dapat tersusun sebagaimana mestinya.\r\n	Laporan ini disusun sebagai salah satu syarat untuk memenuhi kelengkapan program BKP Riset yang telah saya kontrak pada semester ini. Dalam proses penyusunan laporan ini, saya mendapatkan banyak pelajaran berharga yang tidak hanya memperkaya wawasan akademis, tetapi juga melatih kemampuan berpikir kritis, analitis, dan sistematis. Proses ini memberikan pengalaman yang luar biasa dan menjadi salah satu tahapan penting dalam perjalanan saya sebagai mahasiswa.\r\n	Penyusunan Laporan BKP Riset ini tidak dapat diselesaikan dengan lancar tanpa dukungan, motivasi dan bantuan dari beberapa pihak, baik dari segi pengalaman, segi materi serta saran yang sagat mebantu saya dalam penyusunan dan penyelesaian laporan ini.', 5, 'baru', 'pending', '', '2025-10-23 08:38:50'),
(5, 'Yanto', 'fickyrahanubun@gmial.com', 'Umum', 'Puji syukur ke hadirat Tuhan Yang Maha Esa, atas limpahan rahmat, kasih, bimbingan, serta penyertaan-Nya, saya dapat menyelesaikan Laporan BKP Riset ini dengan baik dan tepat waktu. Tanpa tuntunan dan penyertaan dari-Nya, tentu laporan ini tidak akan dapat tersusun sebagaimana mestinya.\r\n	Laporan ini disusun sebagai salah satu syarat untuk memenuhi kelengkapan program BKP Riset yang telah saya kontrak pada semester ini. Dalam proses penyusunan laporan ini, saya mendapatkan banyak pelajaran berharga yang tidak hanya memperkaya wawasan akademis, tetapi juga melatih kemampuan berpikir kritis, analitis, dan sistematis. Proses ini memberikan pengalaman yang luar biasa dan menjadi salah satu tahapan penting dalam perjalanan saya sebagai mahasiswa.\r\n	Penyusunan Laporan BKP Riset ini tidak dapat diselesaikan dengan lancar tanpa dukungan, motivasi dan bantuan dari beberapa pihak, baik dari segi pengalaman, segi materi serta saran yang sagat mebantu saya dalam penyusunan dan penyelesaian laporan ini.', 2, '', 'ditolak', '', '2025-10-23 09:14:05'),
(8, 'Mario', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'fefwefewf', 3, 'baru', 'pending', 'file_68fa36368519e.jpg', '2025-10-23 22:05:42'),
(9, 'Friska Regina Maralantang', 'fickyrahanubun@gmail.com', 'Kegiatan', 'dwqdqwd', 3, 'baru', 'pending', 'file_68fa3a488847f.jpg', '2025-10-23 22:23:04'),
(10, 'fdef', 'fickyrahanubun@gmail.com', 'Pengumuman', 'fewfwe', 2, '', 'ditolak', 'file_68fa3c68bc2cf.jpg', '2025-10-23 22:32:08'),
(11, 'TPA Suwung', 'fickyrahanubun@gmail.com', 'Kegiatan', 'dqdq', 3, '', 'ditolak', 'file_68fa3e0cea891.jpg', '2025-10-23 22:39:08'),
(12, 'TPA Suwung', 'fickyrahanubun@gmail.com', 'Kegiatan', 'dqdq', 3, 'baru', 'pending', 'file_68fa3eb88e4fc.jpg', '2025-10-23 22:42:00'),
(13, 'TPA Suwung', 'fickyrahanubun@gmail.com', 'Kegiatan', 'dqdq', 3, 'baru', 'pending', 'file_68fa3ef45a166.jpg', '2025-10-23 22:43:00'),
(14, 'dd', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'da dad ada da', 3, '', 'ditolak', 'file_68fa3f7a68603.jpeg', '2025-10-23 22:45:14'),
(15, 'Friska Regina Maralantang', 'fickyrahanubun@gmail.com', 'Pengumuman', 'dqd dqd', 2, '', 'ditolak', 'file_68fa3f9f11dc0.jpg', '2025-10-23 22:45:51'),
(16, 'coba', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'faf faf', 3, 'baru', 'pending', 'file_68fa401c29756.pdf', '2025-10-23 22:47:56'),
(17, 'coba1', 'fickyrahanubun@gmail.com', 'Kegiatan', 'dwq q d qd', 3, '', 'terverifikasi', 'file_68fa40771e9df.docx', '2025-10-23 22:49:27'),
(18, 'coba23', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'f fwf gfwf wfw fwq qf', 3, '', 'ditolak', 'file_68fa415d3712c.jpg', '2025-10-23 22:53:17'),
(19, 'TPA Suwung', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'dqd dq dqd dq', 3, 'baru', 'pending', 'file_68fa41cc5da6c.jpg', '2025-10-23 22:55:08'),
(20, 'Musholah Perpustakaan', 'fickyrahanubun@gmail.com', 'Kegiatan', 'g gfa fa f f faf a fa', 3, 'baru', 'pending', 'file_68fa41fea73d0.png', '2025-10-23 22:55:58'),
(21, 'Musholah Perpustakaan', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'rqw dqw dqww', 3, 'baru', 'pending', 'file_68fa42248e68c.png', '2025-10-23 22:56:36'),
(22, 'Yanto', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'r fw wfw fwfw fw fw fw', 3, 'baru', 'pending', 'file_68fa450c553ba.jpg', '2025-10-23 23:09:00'),
(23, 'Mario', 'fickyrahanubun@gmail.com', 'Sosialisasi', 'd qd q dq dq d', 3, 'baru', 'pending', 'file_68fa5344c5bf9.jpeg', '2025-10-24 00:09:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `informasi`
--

CREATE TABLE `informasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` mediumtext NOT NULL,
  `kategori` varchar(100) DEFAULT 'Umum',
  `gambar` varchar(255) DEFAULT NULL,
  `prioritas` tinyint(4) NOT NULL DEFAULT 3,
  `published_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `informasi`
--

INSERT INTO `informasi` (`id`, `judul`, `isi`, `kategori`, `gambar`, `prioritas`, `published_by`, `created_at`, `updated_at`) VALUES
(1, 'tuf', 'ikan', 'bangun', 'img_68f9688d48b7b.jpeg', 5, 1, '2025-10-23 05:24:32', '2025-10-24 00:24:39'),
(7, 'Harga Pangan', 'f fgwf fwf fw fwf', 'Rapat cari doi', 'img_68fa5690ca480.jpeg', 5, 1, '2025-10-24 00:23:44', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar`
--

CREATE TABLE `komentar` (
  `id` int(11) NOT NULL,
  `informasi_id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `prioritas` int(11) DEFAULT 3,
  `created_at` datetime DEFAULT current_timestamp(),
  `published_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `prioritas`, `created_at`, `published_by`) VALUES
(1, 'Rapat Paripurna DPRD Minahasa', 'Rapat paripurna akan dilaksanakan pada tanggal 10 November di ruang sidang utama DPRD Minahasa.', 5, '2025-10-23 06:12:58', 1),
(2, 'Sosialisasi Peraturan Daerah', 'DPRD akan melakukan sosialisasi Perda terbaru terkait pengelolaan sampah.', 4, '2025-10-23 06:12:58', 2),
(3, 'Pemberitahuan Pemeliharaan Sistem', 'Sistem informasi DPRD akan mengalami pemeliharaan pada tanggal 12 November pukul 22.00 - 24.00.', 3, '2025-10-23 06:12:58', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL,
  `nama` varchar(200) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$EJfAlEPR22fCxdjwBZexvuXBruTj6UISkMKqxcSKYOgk.FxQ3VbQa', 'admin', 'Admin DPRD', 'fickyrahanubun@gmail.com', '2025-10-23 05:00:13'),
(2, 'petugas', '$2y$10$kzD7m2uH1qJ5uH8xR4oWmeLQmJQe7G3uW0p2d/n5zE1Q7l0fF8Y4C', 'petugas', 'Petugas DPRD', '', '2025-10-23 05:00:13');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `published_by` (`published_by`);

--
-- Indeks untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `informasi_id` (`informasi_id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `published_by` (`published_by`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD CONSTRAINT `informasi_ibfk_1` FOREIGN KEY (`published_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`informasi_id`) REFERENCES `informasi` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_ibfk_1` FOREIGN KEY (`published_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
