-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 16, 2025 at 01:15 PM
-- Server version: 11.4.4-MariaDB-log
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uts_cv_web`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `tentang_saya` mediumtext DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `alamat` mediumtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama_lengkap`, `foto_profil`, `tentang_saya`, `email`, `telepon`, `instagram`, `alamat`) VALUES
(1, 'Muhammad Zidane Naufal Azzam', 'profil.jpg', 'Mahasiswa Teknik Informatika UMMI (2330511034) berusia 20 tahun. Saya memiliki semangat belajar yang kuat dalam bidang teknologi dan bisnis. Minat saya tidak terbatas pada pengembangan web, tetapi juga meluas ke business mindset, terbukti dari peran saya sebagai Founder dan Manager Brand. Selain akademis, saya juga antusias terhadap budaya Jepang (anime & game), menjadikannya sumber inspirasi kreatif. Saya adalah individu yang tekun, disiplin, dan selalu mencari kesempatan untuk beradaptasi serta menguasai hal-hal baru.', 'zidanenaufal034@ummi.ac.id', '0823-2163-1420', 'zidane_naufalz', 'JL. SAWAHBERA BABAKAN PENDEUY KEL. DAYEUHLUHUR, KEC WARUDOYONG, SUKABUMI, JAWA BARAT, INDONESIA.');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `level_keahlian` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `nama_keahlian`, `level_keahlian`) VALUES
(9, 1, 'Manajemen Waktu', 'Tinggi'),
(10, 1, 'Critical Thinking', 'Tinggi'),
(11, 1, 'Disiplin', 'Menengah'),
(12, 1, 'Adaptabilitas', 'Menengah'),
(13, 1, 'Business Mindset', 'Dasar'),
(14, 1, 'Kepemimpinan', 'Menengah'),
(15, 1, 'Komunikasi', 'Menengah'),
(16, 1, 'Problem Solving', 'Menengah'),
(17, 1, 'Teamwork', 'Menengah'),
(18, 1, 'Bahasa Jepang (N5)', 'Dasar');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `institusi` varchar(255) NOT NULL,
  `jurusan` varchar(255) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `institusi`, `jurusan`, `tahun_mulai`, `tahun_selesai`) VALUES
(2, 1, 'SDN Dayeuhluhur CBM', '-', 2011, '2017'),
(3, 1, 'SMP IT Hayatan Thayyibah', '-', 2017, '2020'),
(4, 1, 'SMA Negeri 4 Kota Sukabumi', 'IPA', 2020, '2023'),
(5, 1, 'Universitas Muhammadiyah Sukabumi', 'S1 Teknik Informatika', 2023, 'Sekarang');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `posisi` varchar(255) NOT NULL,
  `perusahaan` varchar(255) DEFAULT NULL,
  `deskripsi` mediumtext DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `posisi`, `perusahaan`, `deskripsi`, `tahun_mulai`, `tahun_selesai`) VALUES
(9, 1, 'Siswa Balap', 'Astra Honda Racing School (AHRS)', 'Mengikuti pendidikan dan pelatihan balap motor resmi.', 2015, '2015'),
(10, 1, 'Anggota Kontingen', 'Thailand National Scout Jamboree', 'Berpartisipasi dalam jambore pramuka nasional Thailand.', 2017, '2017'),
(11, 1, 'Siswa Boxing', 'WSBC (Wiem Sapulette Boxing Club)', 'Mengikuti pendidikan dan pelatihan olahraga tinju.', 2018, '2018'),
(12, 1, 'Ketua OSIS', 'SMA/Sekolah', 'Menjabat sebagai Ketua Organisasi Siswa Intra Sekolah.', 2021, '2022'),
(13, 1, 'Anggota Tim Basket', 'Garuda Academy Bandung', 'Pemain aktif di tim akademi basket.', 2022, '2024'),
(14, 1, 'Manager Brand', 'Brand ELA', 'Bertanggung jawab dalam pengelolaan brand.', 2023, 'Sekarang'),
(15, 1, 'Model & Investor', 'Brand HOTE', 'Berperan sebagai model promosi sekaligus pemodal.', 2024, 'Sekarang'),
(16, 1, 'Liaison Officer (Penghubung)', 'Studio SHOH Entertainment & SMK Pasim', 'Menjembatani kerja sama dan komunikasi antara studio dan sekolah.', 2025, '2025'),
(17, 1, 'Marketing & Promosi', 'SMK Pasim Sukabumi', 'Bagian dari tim promosi dan marketing kampus/sekolah.', 2025, '2025'),
(18, 1, 'Founder', 'Produk Boenda', 'Pendiri dan pengembang produk sendiri.', 2025, '2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
