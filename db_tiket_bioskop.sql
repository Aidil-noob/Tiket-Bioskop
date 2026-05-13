-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Bulan Mei 2026 pada 08.37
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
-- Database: `db_tiket_bioskop`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `film`
--

CREATE TABLE `film` (
  `id_film` char(5) NOT NULL,
  `judul_film` varchar(100) NOT NULL,
  `genre` varchar(30) NOT NULL,
  `durasi_menit` int(11) NOT NULL,
  `rating_usia` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `film`
--

INSERT INTO `film` (`id_film`, `judul_film`, `genre`, `durasi_menit`, `rating_usia`) VALUES
('F0001', 'Avengers: Endgame', 'Action', 181, '13+'),
('F0002', 'Keluarga Cemara', 'Drama', 110, 'SU'),
('F0003', 'Pengabdi Setan 2', 'Horor', 119, '17+'),
('F0004', 'Spider-Man: No Way Home', 'Action', 148, '13+'),
('F0005', 'Dilan 1991', 'Romance', 118, '13+'),
('F0006', 'Joker', 'Drama', 122, '17+'),
('F0007', 'Frozen II', 'Animation', 103, 'SU'),
('F0008', 'The Batman', 'Action', 176, '17+'),
('F0009', 'Interstellar', 'Sci-Fi', 169, '13+'),
('F0010', 'Parasite', 'Thriller', 132, '17+'),
('F0011', 'Up', 'Animation', 96, 'SU'),
('F0012', 'Titanic', 'Romance', 195, '13+'),
('F0013', 'Conjuring', 'Horor', 112, '17+'),
('F0014', 'Fast & Furious 9', 'Action', 145, '13+'),
('F0015', 'Toy Story 5', 'Animation', 150, 'SU');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_tayang`
--

CREATE TABLE `jadwal_tayang` (
  `id_jadwal` char(5) NOT NULL,
  `id_film` char(5) NOT NULL,
  `id_studio` char(5) NOT NULL,
  `tanggal_tayang` date NOT NULL,
  `jam_tayang` time NOT NULL,
  `harga_tiket` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_tayang`
--

INSERT INTO `jadwal_tayang` (`id_jadwal`, `id_film`, `id_studio`, `tanggal_tayang`, `jam_tayang`, `harga_tiket`) VALUES
('J0001', 'F0001', 'S0001', '2026-04-10', '13:00:00', 50000.00),
('J0002', 'F0002', 'S0002', '2026-04-10', '15:30:00', 42000.00),
('J0003', 'F0003', 'S0003', '2026-04-10', '19:00:00', 45000.00),
('J0004', 'F0001', 'S0001', '2026-04-11', '18:30:00', 55000.00),
('J0005', 'F0005', 'S0002', '2026-04-11', '14:00:00', 35000.00),
('J0006', 'F0006', 'S0003', '2026-04-11', '20:00:00', 50000.00),
('J0007', 'F0007', 'S0004', '2026-04-12', '13:00:00', 30000.00),
('J0008', 'F0008', 'S0005', '2026-04-12', '16:00:00', 60000.00),
('J0009', 'F0009', 'S0001', '2026-04-12', '19:00:00', 55000.00),
('J0010', 'F0010', 'S0002', '2026-04-13', '21:00:00', 50000.00),
('J0011', 'F0011', 'S0003', '2026-04-13', '10:00:00', 30000.00),
('J0012', 'F0012', 'S0004', '2026-04-13', '17:00:00', 45000.00),
('J0013', 'F0013', 'S0005', '2026-04-14', '20:30:00', 50000.00),
('J0014', 'F0014', 'S0001', '2026-04-14', '15:00:00', 55000.00),
('J0015', 'F0015', 'S0002', '2026-04-14', '12:00:00', 30000.00),
('J0016', 'F0015', 'S0006', '2026-04-29', '13:52:00', 90000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` char(5) NOT NULL,
  `nama_pelanggan` varchar(60) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_hp`, `jenis_kelamin`) VALUES
('P0001', 'Andi Saputra', '081234567890', 'L'),
('P0002', 'Siti Rahma', '081298765432', 'P'),
('P0003', 'Budi Santoso', '081300008111', 'L'),
('P0004', 'Nadia Putri', '085677889900', 'P'),
('P0005', 'Rizky Pratama', '081345678901', 'L'),
('P0006', 'Dewi Lestari', '082233445566', 'P'),
('P0007', 'Fajar Hidayat', '083344556677', 'L'),
('P0008', 'Ayu Lestari', '084455667788', 'P'),
('P0009', 'Reza Maulana', '085566778899', 'L'),
('P0010', 'Putri Ayu', '086677889900', 'P'),
('P0011', 'Dimas Saputra', '087788990011', 'L'),
('P0012', 'Citra Dewi', '088899001122', 'P'),
('P0013', 'Yoga Pratama', '089900112233', 'L'),
('P0014', 'Lina Marlina', '081122334455', 'P'),
('P0015', 'Ardiansyah', '082233445577', 'L'),
('P0016', 'Aidil', '089613483509', 'L'),
('P0017', 'Zetian', '0899667774343', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `studio`
--

CREATE TABLE `studio` (
  `id_studio` char(5) NOT NULL,
  `nama_studio` varchar(30) NOT NULL,
  `kapasitas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `studio`
--

INSERT INTO `studio` (`id_studio`, `nama_studio`, `kapasitas`) VALUES
('S0001', 'Studio 1', 150),
('S0002', 'Studio 2', 120),
('S0003', 'Studio 3', 100),
('S0004', 'Studio 4', 80),
('S0005', 'Studio 5', 200),
('S0006', 'Studio 6', 300);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` char(5) NOT NULL,
  `id_jadwal` char(5) NOT NULL,
  `id_pelanggan` char(5) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `jumlah_tiket` int(11) NOT NULL,
  `total_bayar` decimal(12,2) NOT NULL,
  `metode_bayar` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_jadwal`, `id_pelanggan`, `tanggal_transaksi`, `jumlah_tiket`, `total_bayar`, `metode_bayar`) VALUES
('T0001', 'J0001', 'P0001', '2026-04-08', 2, 100000.00, 'QRIS'),
('T0002', 'J0002', 'P0002', '2026-04-08', 3, 120000.00, 'Tunai'),
('T0003', 'J0003', 'P0003', '2026-04-09', 1, 45000.00, 'Debit'),
('T0004', 'J0001', 'P0004', '2026-04-09', 2, 100000.00, 'QRIS'),
('T0006', 'J0006', 'P0006', '2026-04-10', 2, 100000.00, 'Tunai'),
('T0007', 'J0007', 'P0007', '2026-04-10', 4, 120000.00, 'QRIS'),
('T0008', 'J0008', 'P0008', '2026-04-10', 1, 60000.00, 'Debit'),
('T0009', 'J0009', 'P0009', '2026-04-11', 2, 110000.00, 'Transfer'),
('T0010', 'J0010', 'P0010', '2026-04-11', 3, 150000.00, 'QRIS'),
('T0011', 'J0011', 'P0011', '2026-04-11', 2, 60000.00, 'Tunai'),
('T0012', 'J0012', 'P0012', '2026-04-12', 1, 45000.00, 'Debit'),
('T0013', 'J0013', 'P0013', '2026-04-12', 2, 100000.00, 'QRIS'),
('T0014', 'J0014', 'P0014', '2026-04-12', 3, 165000.00, 'Transfer'),
('T0015', 'J0015', 'P0015', '2026-04-12', 2, 60000.00, 'Tunai'),
('T0016', 'J0003', 'P0002', '2026-04-10', 2, 90000.00, 'QRIS'),
('T0017', 'J0016', 'P0016', '2026-04-29', 1, 90000.00, '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id_film`);

--
-- Indeks untuk tabel `jadwal_tayang`
--
ALTER TABLE `jadwal_tayang`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_film` (`id_film`),
  ADD KEY `id_studio` (`id_studio`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `studio`
--
ALTER TABLE `studio`
  ADD PRIMARY KEY (`id_studio`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_jadwal` (`id_jadwal`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jadwal_tayang`
--
ALTER TABLE `jadwal_tayang`
  ADD CONSTRAINT `jadwal_tayang_ibfk_1` FOREIGN KEY (`id_film`) REFERENCES `film` (`id_film`),
  ADD CONSTRAINT `jadwal_tayang_ibfk_2` FOREIGN KEY (`id_studio`) REFERENCES `studio` (`id_studio`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_tayang` (`id_jadwal`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
