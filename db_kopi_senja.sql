-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Des 2026 pada 13.01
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
-- Database: `db_kopi_senja`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `menu_id`, `harga_satuan`, `jumlah`, `subtotal`) VALUES
(1, 1, 5, 18000, 2, 36000),
(2, 2, 23, 22000, 1, 22000),
(3, 2, 4, 12000, 1, 12000),
(4, 3, 22, 18000, 1, 18000),
(5, 3, 11, 16000, 1, 16000),
(6, 4, 8, 17000, 3, 51000),
(7, 4, 21, 22000, 2, 44000),
(8, 4, 18, 14000, 1, 14000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `kategori` enum('Kopi','Non-Kopi','Makanan') NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `nama_menu`, `kategori`, `harga`, `stok`, `foto`) VALUES
(1, 'Nasi Goreng', 'Makanan', 300000, 10, NULL),
(2, 'Matcha Latte', 'Non-Kopi', 22000, 20, NULL),
(3, 'Kopi Susu Senja', 'Kopi', 15000, 30, NULL),
(4, 'Americano', 'Kopi', 12000, 24, NULL),
(5, 'Cafe Latte', 'Kopi', 18000, 18, NULL),
(6, 'Cappuccino', 'Kopi', 18000, 20, NULL),
(7, 'Caramel Macchiato', 'Kopi', 22000, 15, NULL),
(8, 'Kopi Gula Aren', 'Kopi', 17000, 22, NULL),
(9, 'Mocha Latte', 'Kopi', 20000, 15, NULL),
(10, 'Espresso', 'Kopi', 10000, 20, NULL),
(11, 'Chocolate', 'Non-Kopi', 16000, 19, NULL),
(12, 'Red Velvet', 'Non-Kopi', 18000, 15, NULL),
(13, 'Taro Latte', 'Non-Kopi', 17000, 15, NULL),
(14, 'Lemon Tea', 'Non-Kopi', 12000, 25, NULL),
(15, 'Lychee Tea', 'Non-Kopi', 15000, 20, NULL),
(16, 'Strawberry Milk', 'Non-Kopi', 17000, 15, NULL),
(17, 'Roti Bakar Cokelat', 'Makanan', 12000, 20, NULL),
(18, 'Roti Bakar Keju', 'Makanan', 14000, 19, NULL),
(19, 'Kentang Goreng', 'Makanan', 15000, 25, NULL),
(20, 'French Toast', 'Makanan', 18000, 15, NULL),
(21, 'Chicken Sandwich', 'Makanan', 22000, 13, NULL),
(22, 'Dimsum Ayam', 'Makanan', 18000, 19, NULL),
(23, 'Dimsum Mentai', 'Makanan', 22000, 14, NULL),
(24, 'Pangsit Chili Oil', 'Makanan', 18000, 20, NULL),
(25, 'Pangsit Goreng', 'Makanan', 15000, 20, NULL),
(26, 'Siomay Ayam', 'Makanan', 16000, 20, NULL),
(27, 'Cireng Bumbu Rujak', 'Makanan', 12000, 20, NULL),
(28, 'Pisang Cokelat', 'Makanan', 12000, 20, NULL),
(29, 'Sosis Bakar', 'Makanan', 15000, 15, NULL),
(31, 'lele', 'Makanan', 30000000, 5, '1796900841_3.-Cara-Masak-Ikan-Lele.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `tanggal_transaksi` datetime DEFAULT current_timestamp(),
  `nama_petugas` varchar(100) DEFAULT NULL,
  `role_petugas` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `nama_pelanggan`, `total_bayar`, `tanggal_transaksi`, `nama_petugas`, `role_petugas`) VALUES
(1, 'TRX-20261207-764', 'lisma', 36000, '2026-12-07 19:24:01', NULL, NULL),
(2, 'INV-20261207-0001', 'lili', 34000, '2026-12-07 19:47:05', NULL, NULL),
(3, 'INV-20261210-0001', 'juju', 34000, '2026-12-10 18:00:09', NULL, NULL),
(4, 'INV-20261210-0002', 'listi', 109000, '2026-12-10 18:58:50', 'lismawati', 'Owner');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Owner','Admin','Kasir') NOT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `tanggal_dibuat`) VALUES
(1, 'lismawati', 'owner', '$2y$10$XCn.mRnIHxIBXXOnVFc9jen5cDlkomtFwa2sq6dxcpczRZ6wG95mu', 'Owner', '2026-12-10 10:53:18'),
(2, 'Jensen', 'admin', '$2y$10$UQrUd0m8lKM/wSVSGRNHN.COZp2wAaV0WfgaiJXaDnEyfCe2YxjTK', 'Admin', '2026-12-10 11:52:30'),
(3, 'Joko', 'jokooo', '$2y$10$Bk/J9ksxrA04I20iYzw4xeqo/37j99XhZP6n8Y4jRdU9na8x2VYk6', 'Kasir', '2026-12-10 11:53:13');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
