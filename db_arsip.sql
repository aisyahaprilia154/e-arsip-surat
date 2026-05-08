-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Bulan Mei 2023 pada 05.53
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_arsip`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `disposisi`
--

CREATE TABLE `disposisi` (
  `id` int(11) NOT NULL,
  `disposisi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `disposisi`
--

INSERT INTO `disposisi` (`id`, `disposisi`) VALUES
(1, 'Subkor seksi layanan dan otomasi'),
(2, 'Subkor seksi deposit '),
(3, 'Subkor seksi akuisisi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_surat` int(11) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_surat`, `kategori`) VALUES
(1, 'Kunjungan'),
(2, 'Survey-Riset'),
(3, 'Magang'),
(4, 'KCKR'),
(5, 'Permohonan'),
(6, 'Undangan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nota_dinas_keluar`
--

CREATE TABLE `nota_dinas_keluar` (
  `id_nota_dinas` int(11) NOT NULL,
  `dari` varchar(50) DEFAULT NULL,
  `kepada` varchar(255) DEFAULT NULL,
  `lewat` varchar(50) DEFAULT NULL,
  `nomor_nota_dinas` varchar(50) DEFAULT NULL,
  `tanggal_nota_dinas` date DEFAULT NULL,
  `perihal` varchar(50) DEFAULT NULL,
  `tanggal_terima` date DEFAULT NULL,
  `file_nota_dinas` varchar(255) DEFAULT NULL,
  `diterima_oleh` varchar(35) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nota_dinas_keluar`
--

INSERT INTO `nota_dinas_keluar` (`id_nota_dinas`, `dari`, `kepada`, `lewat`, `nomor_nota_dinas`, `tanggal_nota_dinas`, `perihal`, `tanggal_terima`, `file_nota_dinas`, `diterima_oleh`) VALUES
(1, 'Kepala Bidang Pengelolaan Perpustakaan', 'Kepala Dinas Kearsipan Dan Perpustkaan Provinsi Jawa Tengah', 'Sekretaris', '041/59/P2/III/2023', '0000-00-00', 'Permohonan kebutuhan ATK bulan Maret 2023 pada Tat', '0000-00-00', 'uploads/files/vbkznhw_iou6sl1.docx', 'TU');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nota_dinas_masuk`
--

CREATE TABLE `nota_dinas_masuk` (
  `id_nota_dinas` int(11) NOT NULL,
  `dari` varchar(50) DEFAULT NULL,
  `kepada` varchar(255) DEFAULT NULL,
  `nomor_nota_dinas` varchar(50) DEFAULT NULL,
  `tanggal_nota_dinas` date DEFAULT NULL,
  `perihal` varchar(50) DEFAULT NULL,
  `tanggal_terima` date DEFAULT NULL,
  `file_nota_dinas` varchar(255) DEFAULT NULL,
  `diterima_oleh` varchar(35) DEFAULT NULL,
  `lampiran_disposisi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `nota_dinas_masuk`
--

INSERT INTO `nota_dinas_masuk` (`id_nota_dinas`, `dari`, `kepada`, `nomor_nota_dinas`, `tanggal_nota_dinas`, `perihal`, `tanggal_terima`, `file_nota_dinas`, `diterima_oleh`, `lampiran_disposisi`) VALUES
(1, 'Sekertaris ', 'Para kepala bidang,Ketua dharma wanita di dinas kearsipan dan perpustakaan provinsi jawa tengah', '882/063/SEK/II/2023', '0000-00-00', 'Acara pengelepasan pensiun ', '0000-00-00', 'uploads/files/y5dxapct784ejsz.jpg', 'TU', 'uploads/files/dt5_oncg7umb0pq.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id_surat` int(11) NOT NULL,
  `nomor_surat` varchar(50) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `perihal_surart` varchar(50) DEFAULT NULL,
  `tanggal_terima` date DEFAULT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `diterima_oleh` varchar(35) DEFAULT NULL,
  `disposisi1` varchar(255) DEFAULT NULL,
  `disposisi2` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `lampiran_disposisi` varchar(255) DEFAULT NULL,
  `kategori_lainnya` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `surat_masuk`
--

INSERT INTO `surat_masuk` (`id_surat`, `nomor_surat`, `tanggal_surat`, `perihal_surart`, `tanggal_terima`, `file_surat`, `diterima_oleh`, `disposisi1`, `disposisi2`, `kategori`, `lampiran_disposisi`, `kategori_lainnya`) VALUES
(1, '002/TKSP18/I/2023', '2023-05-02', 'Kunjungan', '2023-05-04', 'uploads/files/4l6s8jm1ceq5w9v.pdf', 'TU', 'Subkor seksi deposit ', 'TU', 'Kunjungan', 'uploads/files/w29hjq_ckp7oz0x.jpg', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(25) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_pengguna` varchar(35) DEFAULT NULL,
  `login_session_key` varchar(255) DEFAULT NULL,
  `email_status` varchar(20) DEFAULT NULL,
  `password_reset_key` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama_pengguna`, `login_session_key`, `email_status`, `password_reset_key`) VALUES
(1, 'admin', '$2y$10$bTOb0AqiBSIsxnh47JD4/ekOVOPhW7K2eaoUu.Flu71E7kAHPrq7m', 'admin', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_surat`);

--
-- Indeks untuk tabel `nota_dinas_keluar`
--
ALTER TABLE `nota_dinas_keluar`
  ADD PRIMARY KEY (`id_nota_dinas`);

--
-- Indeks untuk tabel `nota_dinas_masuk`
--
ALTER TABLE `nota_dinas_masuk`
  ADD PRIMARY KEY (`id_nota_dinas`);

--
-- Indeks untuk tabel `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id_surat`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `nota_dinas_keluar`
--
ALTER TABLE `nota_dinas_keluar`
  MODIFY `id_nota_dinas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `nota_dinas_masuk`
--
ALTER TABLE `nota_dinas_masuk`
  MODIFY `id_nota_dinas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
