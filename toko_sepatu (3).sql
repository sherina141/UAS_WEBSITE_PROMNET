-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 06:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_sepatu`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_ukuran` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`, `id_ukuran`, `jumlah`, `harga`) VALUES
(5, 2, 2, 9, 1, 1350000),
(6, 3, 2, 9, 1, 1350000),
(7, 4, 9, 21, 1, 1250000),
(8, 5, 3, 11, 1, 850000),
(9, 6, 1, 6, 1, 1500000),
(10, 7, 2, 9, 1, 1350000),
(11, 8, 2, 9, 1, 1350000),
(12, 9, 3, 11, 1, 850000),
(13, 10, 2, 9, 1, 1350000),
(14, 11, 7, 19, 1, 1100000),
(15, 12, 2, 9, 1, 1350000),
(16, 13, 6, 18, 1, 1200000),
(17, 14, 7, 19, 1, 1100000),
(18, 44, 5, 16, 1, 2300000),
(19, 45, 6, 18, 1, 1200000),
(20, 46, 3, 11, 1, 850000),
(21, 47, 4, 14, 1, 950000);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Sneakers');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_ukuran` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `metode` enum('Transfer','COD') NOT NULL,
  `status` enum('pending','lunas','cod') DEFAULT 'pending',
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `bukti_bayar`, `metode`, `status`, `tanggal`) VALUES
(26, 44, NULL, 'COD', 'cod', '2026-01-04 10:48:37'),
(27, 45, NULL, 'COD', 'cod', '2026-01-04 10:49:10'),
(28, 46, '1767501217_WhatsApp Image 2025-12-20 at 16.56.58.jpeg', 'Transfer', '', '2026-01-04 11:33:20'),
(29, 47, NULL, 'COD', 'cod', '2026-01-04 12:34:04');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `status` enum('menunggu_pembayaran','diproses','menunggu_verifikasi','selesai') DEFAULT 'menunggu_pembayaran',
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `foto` varchar(255) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `nama_produk`, `harga`, `deskripsi`, `gambar`, `foto`) VALUES
(1, 1, 'Puma Speedcat OG pink white', 1500000, 'Sneakers klasik mewah, nyaman dipakai.', 'puma_pink.jpeg', 'default.png'),
(2, 1, 'New Balance 530 white silver navy', 1350000, 'Sneakers yang bagus, ringan dan stylish.', 'nb_putih.jpeg', 'default.png'),
(3, 1, 'Puma Speedcat black mauve', 850000, 'Sepatu sneakers keren, cocok untuk bergaya.', 'puma_hitam.jpeg', 'default.png'),
(4, 1, 'Nike Cortez Forrest white', 950000, 'Sneakers yang simpel, kuat dan nyaman.', 'nike.jpeg', 'default.png'),
(5, 1, 'Air Jordan 1 lowwolf grey', 2300000, 'Sneakers ikonik dengan desain high-top dan material premium.', 'jordan.jpeg', 'default.png'),
(6, 1, 'Onitsuka Tiger Mexico 66', 1200000, 'Sneakers legendaris dengan shell toe khas dan mewah.', 'onitsuka_pink.jpeg', 'default.png'),
(7, 1, 'New Balance 574 beige pink', 1100000, 'Sneakers berbahan suede dengan tampilan mewah.', 'nb_pink.jpeg', 'default.png'),
(8, 1, 'Puma Speedcat ballet black mauve', 1400000, 'Sneakers puma ballet dengan bantalan empuk dan desain klasik.', 'puma.jpeg', 'default.png'),
(9, 1, 'Compas Tribune black gum', 1250000, 'Sneakers dengan gaya clean dan casual.', 'compas.jpeg', 'default.png'),
(10, 1, 'Samba White blue gum', 1600000, 'Sneakers clasic dan super mewah dan elegan.', 'samba.jpeg', 'default.png');

-- --------------------------------------------------------

--
-- Table structure for table `produk_ukuran`
--

CREATE TABLE `produk_ukuran` (
  `id_ukuran` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `ukuran` int(11) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_ukuran`
--

INSERT INTO `produk_ukuran` (`id_ukuran`, `id_produk`, `ukuran`, `stok`) VALUES
(6, 1, 39, 10),
(7, 1, 38, 5),
(8, 1, 37, 10),
(9, 2, 40, 10),
(10, 2, 39, 10),
(11, 3, 38, 20),
(12, 3, 38, 10),
(14, 4, 39, 6),
(15, 4, 37, 10),
(16, 5, 39, 20),
(17, 5, 37, 6),
(18, 6, 39, 10),
(19, 7, 38, 5),
(20, 8, 38, 10),
(21, 9, 39, 10),
(22, 10, 38, 10);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id_review` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `komentar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id_review`, `id_user`, `id_transaksi`, `id_produk`, `rating`, `komentar`, `tanggal`) VALUES
(5, 33, 0, 3, 5, 'sepatu bagus', '2026-01-04 12:27:22'),
(6, 33, 0, 4, 2, 'sepatu terlalu kekecilan', '2026-01-04 12:36:08');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `status` enum('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu_pembayaran'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `total_harga`, `tanggal`, `status`) VALUES
(2, 28, 1350000, '2026-01-03 19:46:52', 'selesai'),
(3, 28, 1350000, '2026-01-03 20:07:09', 'selesai'),
(4, 28, 1250000, '2026-01-03 20:11:19', 'diproses'),
(5, 28, 850000, '2026-01-03 20:11:59', 'diproses'),
(6, 28, 1500000, '2026-01-03 20:20:34', 'diproses'),
(7, 28, 1350000, '2026-01-03 20:21:07', 'diproses'),
(8, 28, 1350000, '2026-01-03 20:26:31', 'diproses'),
(9, 28, 850000, '2026-01-03 20:27:37', 'selesai'),
(10, 28, 1350000, '2026-01-03 20:55:43', 'diproses'),
(11, 28, 1100000, '2026-01-03 20:57:13', 'selesai'),
(12, 28, 1350000, '2026-01-03 21:12:52', 'selesai'),
(13, 28, 1200000, '2026-01-03 21:13:16', 'selesai'),
(14, 28, 1100000, '2026-01-03 21:23:36', 'selesai'),
(44, 33, 2300000, '2026-01-04 10:48:37', 'diproses'),
(45, 33, 1200000, '2026-01-04 10:49:10', 'dikirim'),
(46, 33, 850000, '2026-01-04 11:33:20', 'diproses'),
(47, 33, 950000, '2026-01-04 12:34:04', 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(5, 'Admin', 'admin@toko.com', 'tokosepatu123', 'admin', '2025-12-22 15:26:44'),
(28, 'cantik', 'canti@gmail.com', '$2y$10$UPzZ21yyvECuMYxIacGzZOo1w9fHS7p8UvZ6tNfHG3LG8xRVlVkvi', 'user', '2026-01-03 07:28:33'),
(29, 'sherina@gmail.com', 'h@gmail.com', '$2y$10$y45CI6LoWVATL0OcGmnWLu5MsP8Q5SuSEqpnUDbWuCnPoAavA6vWO', 'user', '2026-01-03 15:41:33'),
(30, 'rina', 'rina@gmail.com', '$2y$10$3AP5lG2xTiYG.3zaxmSwUem/cX.se3fjrHHASLfgtSNmNxkqUoAbm', 'user', '2026-01-03 16:41:31'),
(31, 'dava', 'dava@gmail.com', '$2y$10$qR/uIKscug2da4jS78jpbuNG7XxQztPjcQdX117V4ng.KQMQV4qfO', 'user', '2026-01-03 16:53:08'),
(32, 'nama', 'nama@gmail.com', '$2y$10$uangQXhEN02x4eH/rJIuku5xsal.7wDLKBTnnWWTMrKep.FJYqPOa', 'user', '2026-01-03 18:35:06'),
(33, 'lova', 'lova@gmail.com', '$2y$10$Z7K6/wR.RKQiHbp926fbh.d6SE.OngdXh.VjU9ojrvFwfkUyw4iAG', 'user', '2026-01-04 00:52:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_ukuran` (`id_ukuran`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_ukuran` (`id_ukuran`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `pembayaran_ibfk_1` (`id_pesanan`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `produk_ukuran`
--
ALTER TABLE `produk_ukuran`
  ADD PRIMARY KEY (`id_ukuran`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id_review`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `produk_ukuran`
--
ALTER TABLE `produk_ukuran`
  MODIFY `id_ukuran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id_review` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `detail_transaksi_ibfk_3` FOREIGN KEY (`id_ukuran`) REFERENCES `produk_ukuran` (`id_ukuran`);

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `keranjang_ibfk_3` FOREIGN KEY (`id_ukuran`) REFERENCES `produk_ukuran` (`id_ukuran`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Constraints for table `produk_ukuran`
--
ALTER TABLE `produk_ukuran`
  ADD CONSTRAINT `produk_ukuran_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
