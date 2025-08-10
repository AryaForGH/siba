-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Agu 2025 pada 06.35
-- Versi server: 10.1.38-MariaDB
-- Versi PHP: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siba`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`, `foto`, `created_at`) VALUES
(1, 'admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFXvf2V0kTR/aiLjkZ4v3yJjgpIVfZz2', 'Administrator', 'default.jpg', '2025-08-10 02:49:46'),
(2, 'admin1', '$2y$10$R7RvfqU7FK3YwJH6joGcxOf43hUsnhftr/gOPyaCyutqUZt0T0ulG', 'Administrator', 'default.jpg', '2025-08-10 02:57:14'),
(3, 'cli', '$2y$10$ABpmIFhyKbWLieDEMmlKwuvJZYN14iXQhOmSXHkv7rFtkle3z4Smi', 'Cli Administrator', 'default.jpg', '2025-08-10 03:00:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bencana`
--

CREATE TABLE `bencana` (
  `id_bencana` int(11) NOT NULL,
  `nama_bencana` varchar(100) NOT NULL,
  `jenis_bencana` enum('Banjir','Gempa Bumi','Tsunami','Gunung Meletus','Tanah Longsor','Kebakaran','Lainnya') NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `bencana`
--

INSERT INTO `bencana` (`id_bencana`, `nama_bencana`, `jenis_bencana`, `lokasi`, `tanggal`, `deskripsi`, `foto`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Banjir Bandang di Kota Pagar Alam, Sumatera Selatan', 'Banjir', 'Pagar Alam Utara, Sumatera Selatan', '2024-01-27', 'Informasi Awal Banjir-Bandang di 1 Kecamatan, KOTA-PAGAR-ALAM, SUMATERA-SELATAN | 27-01-2024\r\n\r\nInformasi Awal Pusat Krisis Kesehatan terhadap bencana Banjir-Bandang yang terjadi di 1 kecamatan, yaitu Pagar Alam Utara, KOTA-PAGAR-ALAM, SUMATERA-SELATAN pada tanggal 27-01-2024.\r\n\r\nHujan dengan intensitas tinggi menyebabkan banjir bandang di Kelurahan Beringin Jaya, Curup Jahe dan Pagaralam, Kecamatan Pagaralam Utara dengan ketinggian air 30-80 cm. Akibat kejadian ini 21 KK terdampak.\r\n\r\nDalam data awal yang diperoleh dari dinas kesehatan setempat berkoordinasi dengan beberapa dinas terkait maka jumlah korban yang dapat diinformasikan adalah sebanyak 0 Orang, terdiri dari 0 orang meninggal, 0 orang hilang, 0 Luka Berat/Rawat Inap , 0 Luka Ringan/Rawat Jalan dan 0 Orang pengungsi.\r\n\r\nUPAYA YANG DILAKUKAN\r\n\r\nUpaya Dinas Kesehatan Kabupaten/Kota :\r\n\r\nMelakukan kaji cepat melalui puskesmas setempat Melakukan pemantauan kejadian bencana Membuat laporan kejadian bencana.\r\n', '1754795433_banjir-bandang-terjadi-di-2-daerah-di-sumsel-polisi-dan-tim-bpbd-setempat-membantu-evakuasi-warga_169.jpeg', 3, '2025-08-10 03:10:33', '2025-08-10 03:10:33'),
(2, 'Jalan Penghubung 3 Desa di Pagar Alam Putus Total Akibat Tanah Longsor', 'Lainnya', 'Desa Tebing Tinggi, Kelurahan Lubuk Buntak, Kecamatan Dempo Selatan, Kota Pagar Alam', '2025-07-15', 'Hujan deras yang mengguyur Kota Pagar Alam sejak Senin malam (14/7/2025) menyebabkan jalan penghubung antar tiga desa di Kecamatan Dempo Selatan putus total. Jalan tersebut tergerus longsor dan saat ini proses evakuasi masih berlangsung.\r\n\r\nBencana ini terjadi di Desa Tebing Tinggi, Kelurahan Lubuk Buntak, Kecamatan Dempo Selatan, Kota Pagar Alam pada Selasa (15/7/2025) sekitar pukul 02.00 WIB.\r\n\r\nKepala Bidang Kedaruratan dan Logistik BPBD Kota Pagar Alam, Anjas Hariansyah membenarkan peristiwa tersebut. Akibatnya, akses menuju Desa Tebing Tinggi, Muara Sindang, dan Meringang lumpuh total dan tidak bisa dilalui kendaraan.', '1754796724_longsor-di-pagar-alam-yang-sebabkan-akses-antar-desa-terputus-1752578307791_169.jpeg', 3, '2025-08-10 03:32:04', '2025-08-10 03:32:04'),
(3, 'halah', 'Banjir', 'halah', '2026-12-11', 'hala', 'default.jpg', 3, '2025-08-10 03:39:32', '2025-08-10 03:39:32'),
(4, 'yaya', 'Gunung Meletus', 'yaya', '2023-01-11', 'yaya', 'default.jpg', 3, '2025-08-10 03:40:35', '2025-08-10 03:40:35');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `bencana`
--
ALTER TABLE `bencana`
  ADD PRIMARY KEY (`id_bencana`),
  ADD KEY `created_by` (`created_by`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `bencana`
--
ALTER TABLE `bencana`
  MODIFY `id_bencana` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bencana`
--
ALTER TABLE `bencana`
  ADD CONSTRAINT `bencana_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admin` (`id_admin`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
