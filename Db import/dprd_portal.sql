-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Okt 2025 pada 03.34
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
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aspirasi`
--

INSERT INTO `aspirasi` (`id`, `nama`, `kontak`, `kategori`, `pesan`, `prioritas`, `status`, `created_at`) VALUES
(1, 'Rivni', 'rivnidetuage19@gmail.com', 'Kegiatan', 'tes', 3, 'baru', '2025-10-23 05:55:43'),
(2, 'Ar', 'we', 'Umum', 'ewewe', 2, 'baru', '2025-10-23 07:07:06'),
(3, 'Iv', 'we', 'Umum', 'ewewe', 2, 'baru', '2025-10-23 07:07:52'),
(4, 'hai', 'rivnidetuage19@gmail.com', 'Darurat', 'boleh tes', 5, 'baru', '2025-10-23 08:38:50'),
(5, 'tes', 'rivnidetuage19@gmial.com', 'Umum', 'hai', 2, 'baru', '2025-10-23 09:14:05');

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
(1, 'Harga Pangan', 'ikan', 'Tidur', 'img_68f9688d48b7b.jpeg', 5, 1, '2025-10-23 05:24:32', '2025-10-23 07:28:13');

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
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama`, `created_at`) VALUES
(1, 'admin', '$2y$10$EJfAlEPR22fCxdjwBZexvuXBruTj6UISkMKqxcSKYOgk.FxQ3VbQa', 'admin', 'Admin DPRD', '2025-10-23 05:00:13'),
(2, 'petugas', '$2y$10$kzD7m2uH1qJ5uH8xR4oWmeLQmJQe7G3uW0p2d/n5zE1Q7l0fF8Y4C', 'petugas', 'Petugas DPRD', '2025-10-23 05:00:13');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
