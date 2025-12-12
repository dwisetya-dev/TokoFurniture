-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2025 pada 04.47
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
-- Database: `toko_furniture`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun_users`
--

CREATE TABLE `akun_users` (
  `id` int(100) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `akun_users`
--

INSERT INTO `akun_users` (`id`, `nama`, `email`, `password`) VALUES
(18, 'Dwi Setyawan', 'dwisetyawan474@gmail.com', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama`) VALUES
(1, 'Kursi Tamu'),
(2, 'Furniture Outdoor'),
(3, 'Dapur dan Ruang Makan'),
(4, 'Aksesoris dan Dekorasi'),
(5, 'Lemari dan Penyimpanan'),
(6, 'Tempat Tidur'),
(7, 'Kursi Kantor'),
(8, 'data_1765500538'),
(9, ''),
(10, 'Sofa'),
(11, 'data_1765501358');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kategori` int(11) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `harga` double DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `stok` enum('habis','tersedia') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `kategori`, `nama`, `harga`, `foto`, `detail`, `stok`) VALUES
(6, 1, 'Tanaman Hias', 50000, 'nFcAP6xctpIIMTOXT7JM.jpeg', 'Tanaman bonsai hias pohon sakura.', 'tersedia'),
(7, 3, 'Meja Makan', 1000000, 'TkWKiFNmSVWTw8XnE6W0.jpg', 'Meja makan minimalis', 'tersedia'),
(11, 5, 'Lemari Kamar', 1500000, 'Gfr0MBg2UfEberIumC06.jpg', 'Lemari kamar minimalis', 'tersedia'),
(12, 5, 'Rak Buku', 500000, '2jLQbGopHM6eY807iXTH.jpg', 'Rak buku dari kayu', 'tersedia'),
(13, 1, 'Sofa ', 600000, 'FrZnLYIjjgPSvXZoFFnO.jpg', 'Sofa ruang tamu dan kamar', 'tersedia'),
(14, 3, 'Rak Dapur', 3000000, 'hr5EV1RzZV7avp89LE3n.jpg', 'Rak dapur minimalis', 'tersedia'),
(15, 1, 'Rak Sepatu', 150000, 'WAmsQ1WxcvLkGz2HBgTg.jpg', 'Rak sepatu murah minimalis dari bahan yang ringan.', 'tersedia'),
(16, 1, 'Meja Ruang Tamu', 500000, 'fEwLsPlA9wh2Mow7dD5D.jpg', 'Meja ruang tamu ', 'tersedia'),
(17, 1, 'Kursi', 230000, '5MIE7ELZXKss8JppNnPV.jpg', '-', 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(4, 'admin', '$2a$12$hBDZp2eb7T6OJMzTfR8iEuAUUIwo.pOQb2AsoC2rDf5oussg/miWi');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akun_users`
--
ALTER TABLE `akun_users`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nama` (`nama`),
  ADD KEY `kategori_produk` (`kategori`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akun_users`
--
ALTER TABLE `akun_users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `kategori_produk` FOREIGN KEY (`kategori`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
