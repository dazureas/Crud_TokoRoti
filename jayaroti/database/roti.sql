-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Waktu pembuatan: 10 Des 2025 pada 14.31
-- Versi server: 8.0.44
-- Versi PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `roti`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(3, 'admin', '$2y$10$sMZpNfHZFdy03OSW3/tDa.3/c4T0n8lPv70/nqgIOyJbd5vac9Fzi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bom_produk`
--

CREATE TABLE `bom_produk` (
  `kode_bom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_bk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_produk` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `kebutuhan` varchar(200) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bom_produk`
--

INSERT INTO `bom_produk` (`kode_bom`, `kode_bk`, `kode_produk`, `nama_produk`, `kebutuhan`) VALUES
('B0001', 'M0002', 'P0001', 'Roti Sobek', '2'),
('B0001', 'M0001', 'P0001', 'Roti Sobek', '4'),
('B0001', 'M0004', 'P0001', 'Roti Sobek', '3'),
('B0002', 'M0001', 'P0002', 'Maryam', '4'),
('B0002', 'M0004', 'P0002', 'Maryam', '3'),
('B0002', 'M0003', 'P0002', 'Maryam', '2'),
('B0003', 'M0002', 'P0003', 'Kue tart coklat', '2'),
('B0003', 'M0003', 'P0003', 'Kue tart coklat', '5'),
('B0003', 'M0005', 'P0003', 'Kue tart coklat', '5');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer`
--

CREATE TABLE `customer` (
  `kode_customer` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telp` varchar(200) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customer`
--

INSERT INTO `customer` (`kode_customer`, `nama`, `email`, `username`, `password`, `telp`) VALUES
('C0002', 'Rafi Akbar', 'a.rafy@gmail.com', 'rafi', '$2y$10$/UjGYbisTPJhr8MgmT37qOXo1o/HJn3dhafPoSYbOlSN1E7olHIb.', '0856748564'),
('C0003', 'Nagita Silvana', 'bambang@gmail.com', 'Nagita', '$2y$10$47./qEeA/y3rNx3UkoKmkuxoAtmz4ebHSR0t0Bc.cFEEg7cK34M3C', '087804616097'),
('C0004', 'Nadiya', 'nadiya@gmail.com', 'nadiya', '$2y$10$6wHH.7rF1q3JtzKgAhNFy.4URchgJC8R.POT1osTAWmasDXTTO7ZG', '0898765432'),
('C0005', 'Agus', 'agus@gmail.com', 'agus', '$2y$10$nMpGeqG9bvq7HTnHR6TKjeTKkv7vOcXdaWtVsGT.YRzWSf671MiEO', '+62812345678');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventory`
--

CREATE TABLE `inventory` (
  `kode_bk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `qty` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `satuan` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `harga` int NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `inventory`
--

INSERT INTO `inventory` (`kode_bk`, `nama`, `qty`, `satuan`, `harga`, `tanggal`) VALUES
('M0001', 'Tepung', '76', 'Kg', 1000, '2020-07-26'),
('M0002', 'Pengembang', '0', 'Kg', 1000, '2020-07-27'),
('M0003', 'Cream', '17', 'Kg', 3000, '2020-07-26'),
('M0004', 'Keju', '82', 'Kg', 4000, '2020-07-26'),
('M0005', 'Coklat', '0', 'Kg', 5000, '2020-07-27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int NOT NULL,
  `kode_customer` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `qty` int NOT NULL,
  `harga` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id_keranjang`, `kode_customer`, `kode_produk`, `nama_produk`, `qty`, `harga`) VALUES
(16, 'C0003', 'P0002', 'Maryam', 5, 15000),
(17, 'C0003', 'P0003', 'Kue tart coklat', 2, 100000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `image` text COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `harga` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`kode_produk`, `nama`, `image`, `deskripsi`, `harga`) VALUES
('P0001', 'Produk 1', 'product1.png', 'Deskripsi Produk 1', 10000),
('P0002', 'Produk 2', 'product2.png', 'Deskripsi Produk 2', 11000),
('P0003', 'Produk 3', 'product3.png', 'Deskripsi Produk 3', 12000),
('P0004', 'Produk 4', 'product4.png', 'Deskripsi Produk 4', 13000),
('P0005', 'Produk 5', 'product5.png', 'Deskripsi Produk 5', 14000),
('P0006', 'Produk 6', 'product6.png', 'Deskripsi Produk 6', 15000),
('P0007', 'Produk 7', 'product7.png', 'Deskripsi Produk 7', 16000),
('P0008', 'Produk 8', 'product8.png', 'Deskripsi Produk 8', 17000),
('P0009', 'Produk 9', 'product9.png', 'Deskripsi Produk 9', 18000),
('P0010', 'Produk 10', 'product10.png', 'Deskripsi Produk 10', 19000),
('P0011', 'Produk 11', 'product11.png', 'Deskripsi Produk 11', 20000),
('P0012', 'Produk 12', 'product12.png', 'Deskripsi Produk 12', 21000),
('P0013', 'Produk 13', 'product13.png', 'Deskripsi Produk 13', 22000),
('P0014', 'Produk 14', 'product14.png', 'Deskripsi Produk 14', 23000),
('P0015', 'Produk 15', 'product15.png', 'Deskripsi Produk 15', 24000),
('P0016', 'Produk 16', 'product16.png', 'Deskripsi Produk 16', 25000),
('P0017', 'Produk 17', 'product17.png', 'Deskripsi Produk 17', 26000),
('P0018', 'Produk 18', 'product18.png', 'Deskripsi Produk 18', 27000),
('P0019', 'Produk 19', 'product19.png', 'Deskripsi Produk 19', 28000),
('P0020', 'Produk 20', 'product20.png', 'Deskripsi Produk 20', 29000),
('P0021', 'Produk 21', 'product21.png', 'Deskripsi Produk 21', 30000),
('P0022', 'Produk 22', 'product22.png', 'Deskripsi Produk 22', 31000),
('P0023', 'Produk 23', 'product23.png', 'Deskripsi Produk 23', 32000),
('P0024', 'Produk 24', 'product24.png', 'Deskripsi Produk 24', 33000),
('P0025', 'Produk 25', 'product25.png', 'Deskripsi Produk 25', 34000),
('P0026', 'Produk 26', 'product26.png', 'Deskripsi Produk 26', 35000),
('P0027', 'Produk 27', 'product27.png', 'Deskripsi Produk 27', 36000),
('P0028', 'Produk 28', 'product28.png', 'Deskripsi Produk 28', 37000),
('P0029', 'Produk 29', 'product29.png', 'Deskripsi Produk 29', 38000),
('P0030', 'Produk 30', 'product30.png', 'Deskripsi Produk 30', 39000),
('P0031', 'Produk 31', 'product31.png', 'Deskripsi Produk 31', 40000),
('P0032', 'Produk 32', 'product32.png', 'Deskripsi Produk 32', 41000),
('P0033', 'Produk 33', 'product33.png', 'Deskripsi Produk 33', 42000),
('P0034', 'Produk 34', 'product34.png', 'Deskripsi Produk 34', 43000),
('P0035', 'Produk 35', 'product35.png', 'Deskripsi Produk 35', 44000),
('P0036', 'Produk 36', 'product36.png', 'Deskripsi Produk 36', 45000),
('P0037', 'Produk 37', 'product37.png', 'Deskripsi Produk 37', 46000),
('P0038', 'Produk 38', 'product38.png', 'Deskripsi Produk 38', 47000),
('P0039', 'Produk 39', 'product39.png', 'Deskripsi Produk 39', 48000),
('P0040', 'Produk 40', 'product40.png', 'Deskripsi Produk 40', 49000),
('P0041', 'Produk 41', 'product41.png', 'Deskripsi Produk 41', 50000),
('P0042', 'Produk 42', 'product42.png', 'Deskripsi Produk 42', 51000),
('P0043', 'Produk 43', 'product43.png', 'Deskripsi Produk 43', 52000),
('P0044', 'Produk 44', 'product44.png', 'Deskripsi Produk 44', 53000),
('P0045', 'Produk 45', 'product45.png', 'Deskripsi Produk 45', 54000),
('P0046', 'Produk 46', 'product46.png', 'Deskripsi Produk 46', 55000),
('P0047', 'Produk 47', 'product47.png', 'Deskripsi Produk 47', 56000),
('P0048', 'Produk 48', 'product48.png', 'Deskripsi Produk 48', 57000),
('P0049', 'Produk 49', 'product49.png', 'Deskripsi Produk 49', 58000),
('P0050', 'Produk 50', 'product50.png', 'Deskripsi Produk 50', 59000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produksi`
--

CREATE TABLE `produksi` (
  `id_order` int NOT NULL,
  `invoice` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_customer` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_produk` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `qty` int NOT NULL,
  `harga` int NOT NULL,
  `status` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL,
  `provinsi` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `kota` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `alamat` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_pos` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `terima` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `tolak` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `cek` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produksi`
--

INSERT INTO `produksi` (`id_order`, `invoice`, `kode_customer`, `kode_produk`, `nama_produk`, `qty`, `harga`, `status`, `tanggal`, `provinsi`, `kota`, `alamat`, `kode_pos`, `terima`, `tolak`, `cek`) VALUES
(8, 'INV0001', 'C0002', 'P0003', 'Kue tart coklat', 1, 100000, 'Pesanan Baru', '2020-07-27', 'Jawa Timur', 'Surabaya', 'Jl.Tanah Merah Indah 1', '60129', '2', '1', 0),
(9, 'INV0002', 'C0002', 'P0001', 'Roti Sobek', 3, 10000, 'Pesanan Baru', '2020-07-27', 'Jawa Barat', 'Bandung', 'Jl.Jati Nangor Blok C, 10', '30712', '0', '0', 1),
(10, 'INV0003', 'C0003', 'P0002', 'Maryam', 2, 15000, '0', '2020-07-27', 'Jawa Tengah', 'Yogyakarta', 'Jl.Malioboro, Blok A 10D', '30123', '1', '0', 0),
(11, 'INV0003', 'C0003', 'P0003', 'Kue tart coklat', 1, 100000, '0', '2020-07-27', 'Jawa Tengah', 'Yogyakarta', 'Jl.Malioboro, Blok A 10D', '30123', '1', '0', 0),
(12, 'INV0003', 'C0003', 'P0001', 'Roti Sobek', 1, 10000, '0', '2020-07-27', 'Jawa Tengah', 'Yogyakarta', 'Jl.Malioboro, Blok A 10D', '30123', '1', '0', 0),
(13, 'INV0004', 'C0004', 'P0002', 'Maryam', 1, 15000, 'Pesanan Baru', '2020-07-26', 'Jawa Timur', 'Sidoarjo', 'Jl.KH Syukur Blok C 18 A', '50987', '0', '0', 0),
(14, 'INV0005', 'C0005', 'P0001', 'Roti Sobek', 1, 10000, 'Pesanan Baru', '2323-07-15', 'Jawa Barat', 'Bandung', 'Ujung Berung', '40397', '0', '0', 1),
(15, 'INV2025121013262991', '085163177193', 'P0001', 'Roti Sobek', 4, 10000, 'Pesanan Baru', '2025-12-10', '', 'lampung', 'wayhalim', '', '0', '0', 0),
(16, 'INV2025121014251482', '082280695128', 'P0001', 'Produk 1', 3, 10000, 'Pesanan Baru', '2025-12-10', '', 'lampung', 'wayhalim', '', '0', '0', 0),
(17, 'INV2025121014251482', '082280695128', 'P0003', 'Produk 3', 1, 12000, 'Pesanan Baru', '2025-12-10', '', 'lampung', 'wayhalim', '', '0', '0', 0),
(18, 'INV2025121014251482', '082280695128', 'P0004', 'Produk 4', 1, 13000, 'Pesanan Baru', '2025-12-10', '', 'lampung', 'wayhalim', '', '0', '0', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_cancel`
--

CREATE TABLE `report_cancel` (
  `id_report_cancel` int NOT NULL,
  `id_order` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_inventory`
--

CREATE TABLE `report_inventory` (
  `id_report_inv` int NOT NULL,
  `kode_bk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_bahanbaku` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jml_stok_bk` int NOT NULL,
  `tanggal` varchar(11) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_omset`
--

CREATE TABLE `report_omset` (
  `id_report_omset` int NOT NULL,
  `invoice` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` int NOT NULL,
  `total_omset` int NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report _penjualan`
--

CREATE TABLE `report _penjualan` (
  `id_report_sell` int NOT NULL,
  `invoice` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah_terjual` int NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_produksi`
--

CREATE TABLE `report_produksi` (
  `id_report_prd` int NOT NULL,
  `invoice` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `qty` int NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `report_profit`
--

CREATE TABLE `report_profit` (
  `id_report_profit` int NOT NULL,
  `kode_bom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `invoice` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_produk` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` varchar(11) COLLATE utf8mb4_general_ci NOT NULL,
  `total_profit` varchar(11) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`kode_customer`);

--
-- Indeks untuk tabel `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`kode_bk`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`kode_produk`);

--
-- Indeks untuk tabel `produksi`
--
ALTER TABLE `produksi`
  ADD PRIMARY KEY (`id_order`);

--
-- Indeks untuk tabel `report_cancel`
--
ALTER TABLE `report_cancel`
  ADD PRIMARY KEY (`id_report_cancel`);

--
-- Indeks untuk tabel `report_inventory`
--
ALTER TABLE `report_inventory`
  ADD PRIMARY KEY (`id_report_inv`);

--
-- Indeks untuk tabel `report_omset`
--
ALTER TABLE `report_omset`
  ADD PRIMARY KEY (`id_report_omset`);

--
-- Indeks untuk tabel `report _penjualan`
--
ALTER TABLE `report _penjualan`
  ADD PRIMARY KEY (`id_report_sell`);

--
-- Indeks untuk tabel `report_produksi`
--
ALTER TABLE `report_produksi`
  ADD PRIMARY KEY (`id_report_prd`);

--
-- Indeks untuk tabel `report_profit`
--
ALTER TABLE `report_profit`
  ADD PRIMARY KEY (`id_report_profit`),
  ADD UNIQUE KEY `kode_bom` (`kode_bom`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `produksi`
--
ALTER TABLE `produksi`
  MODIFY `id_order` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `report_cancel`
--
ALTER TABLE `report_cancel`
  MODIFY `id_report_cancel` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report_inventory`
--
ALTER TABLE `report_inventory`
  MODIFY `id_report_inv` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report_omset`
--
ALTER TABLE `report_omset`
  MODIFY `id_report_omset` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report _penjualan`
--
ALTER TABLE `report _penjualan`
  MODIFY `id_report_sell` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report_produksi`
--
ALTER TABLE `report_produksi`
  MODIFY `id_report_prd` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `report_profit`
--
ALTER TABLE `report_profit`
  MODIFY `id_report_profit` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
