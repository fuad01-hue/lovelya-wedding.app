SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `denda`;
DROP TABLE IF EXISTS `pergerakan_barang`;
DROP TABLE IF EXISTS `barang_inventaris`;
DROP TABLE IF EXISTS `pembayaran`;
DROP TABLE IF EXISTS `penugasan_tim`;
DROP TABLE IF EXISTS `pesanan_jadwal`;
DROP TABLE IF EXISTS `paket_layanan`;
DROP TABLE IF EXISTS `klien`;
DROP TABLE IF EXISTS `pengguna`;

-- 1. Tabel PENGGUNA (FR-01, FR-02, FR-03, NFR-05)
CREATE TABLE `pengguna` (
  `id_user` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `peran` ENUM('Owner', 'Admin', 'Tim Lapangan') NOT NULL,
  `sub_peran` VARCHAR(50) DEFAULT NULL COMMENT 'Misal: MUA, Dekorasi',
  `status_aktif` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel KLIEN (FR-04)
CREATE TABLE `klien` (
  `id_klien` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_klien` VARCHAR(100) NOT NULL,
  `no_telepon` VARCHAR(25) NOT NULL,
  `alamat` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabel PAKET_LAYANAN (FR-05)
CREATE TABLE `paket_layanan` (
  `id_paket` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_paket` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `harga` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Tabel PESANAN_JADWAL (FR-06, FR-07, FR-08, NFR-09)
CREATE TABLE `pesanan_jadwal` (
  `id_pesanan` INT AUTO_INCREMENT PRIMARY KEY,
  `id_klien` INT NOT NULL,
  `id_paket` INT NOT NULL,
  `tanggal_acara` DATE NOT NULL,
  `slot_waktu` ENUM('Pagi (08:00 - 13:00)', 'Siang/Sore (14:00 - 19:00)', 'Full Day (08:00 - 21:00)') NOT NULL,
  `lokasi_acara` TEXT NOT NULL,
  `catatan_dekorasi` TEXT DEFAULT NULL COMMENT 'Hasil konsultasi dekorasi & pakaian (KF-04)',
  `status_pesanan` ENUM('Booked', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Booked',
  `total_tagihan` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `status_pembayaran` ENUM('Belum Bayar', 'DP', 'Lunas') NOT NULL DEFAULT 'Belum Bayar',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_pesanan_klien` FOREIGN KEY (`id_klien`) REFERENCES `klien`(`id_klien`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_pesanan_paket` FOREIGN KEY (`id_paket`) REFERENCES `paket_layanan`(`id_paket`) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX `idx_tanggal_slot` (`tanggal_acara`, `slot_waktu`)
) ENGINE=InnoDB;

-- 5. Tabel PENUGASAN_TIM (FR-09, FR-10)
CREATE TABLE `penugasan_tim` (
  `id_penugasan` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pesanan` INT NOT NULL,
  `id_user` INT NOT NULL,
  `peran_penugasan` VARCHAR(80) NOT NULL COMMENT 'Contoh: Koordinator Dekorasi, MUA Pengantin',
  CONSTRAINT `fk_tugas_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan_jadwal`(`id_pesanan`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_tugas_user` FOREIGN KEY (`id_user`) REFERENCES `pengguna`(`id_user`) ON UPDATE CASCADE ON DELETE RESTRICT,
  UNIQUE KEY `uq_pesanan_user` (`id_pesanan`, `id_user`)
) ENGINE=InnoDB;

-- 6. Tabel PEMBAYARAN (FR-11 s.d. FR-15)
CREATE TABLE `pembayaran` (
  `id_pembayaran` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pesanan` INT NOT NULL,
  `tanggal_bayar` DATETIME NOT NULL,
  `nominal` DECIMAL(15,2) NOT NULL,
  `metode_bayar` ENUM('Tunai', 'Transfer Bank', 'QRIS') NOT NULL,
  `no_kuitansi` VARCHAR(40) NOT NULL UNIQUE,
  `status_pembayaran` ENUM('DP', 'Pelunasan') NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan_jadwal`(`id_pesanan`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 7. Tabel BARANG_INVENTARIS (FR-16)
CREATE TABLE `barang_inventaris` (
  `id_barang` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_barang` VARCHAR(30) NOT NULL UNIQUE,
  `nama_barang` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(60) NOT NULL,
  `jumlah_stok` INT NOT NULL DEFAULT 0,
  `kondisi` ENUM('Baik', 'Perlu Perbaikan', 'Rusak') NOT NULL DEFAULT 'Baik'
) ENGINE=InnoDB;

-- 8. Tabel PERGERAKAN_BARANG (FR-17, FR-18, FR-19)
CREATE TABLE `pergerakan_barang` (
  `id_pergerakan` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pesanan` INT NOT NULL,
  `id_barang` INT NOT NULL,
  `id_penanggung_jawab` INT NOT NULL,
  `jenis_pergerakan` ENUM('Keluar', 'Masuk') NOT NULL,
  `jumlah` INT NOT NULL,
  `tanggal` DATETIME NOT NULL,
  `kondisi_kembali` ENUM('Baik', 'Rusak', 'Hilang') DEFAULT 'Baik',
  `catatan` VARCHAR(255) DEFAULT NULL,
  CONSTRAINT `fk_gerak_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan_jadwal`(`id_pesanan`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_gerak_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang_inventaris`(`id_barang`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_gerak_user` FOREIGN KEY (`id_penanggung_jawab`) REFERENCES `pengguna`(`id_user`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 9. Tabel DENDA (FR-20)
CREATE TABLE `denda` (
  `id_denda` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pesanan` INT NOT NULL,
  `id_barang` INT NOT NULL,
  `jenis_denda` ENUM('Rusak', 'Hilang') NOT NULL,
  `jumlah_unit` INT NOT NULL DEFAULT 1,
  `nominal` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `catatan` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_denda_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan_jadwal`(`id_pesanan`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_denda_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang_inventaris`(`id_barang`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- DATA AWAL (SEED DATA) - Kata sandi seluruh akun demo: "password123"
-- ============================================================================
INSERT INTO `pengguna` (`nama_lengkap`, `username`, `password_hash`, `peran`, `sub_peran`, `status_aktif`) VALUES
('Bapak Zulfikar', 'owner', '$2b$12$JjQxcFRUeTzU2QlKjEtJ5uUnJSPh/4pF81egfu/7iIBLPuCBo3J9y', 'Owner', 'Pemilik WO', 1),
('Siti Rahma', 'admin', '$2b$12$JjQxcFRUeTzU2QlKjEtJ5uUnJSPh/4pF81egfu/7iIBLPuCBo3J9y', 'Admin', 'Administrasi', 1),
('Rina Kartika', 'mua_rina', '$2b$12$JjQxcFRUeTzU2QlKjEtJ5uUnJSPh/4pF81egfu/7iIBLPuCBo3J9y', 'Tim Lapangan', 'MUA', 1),
('Andi Pratama', 'dekor_andi', '$2b$12$JjQxcFRUeTzU2QlKjEtJ5uUnJSPh/4pF81egfu/7iIBLPuCBo3J9y', 'Tim Lapangan', 'Dekorasi', 1);

INSERT INTO `paket_layanan` (`nama_paket`, `deskripsi`, `harga`) VALUES
('Pelaminan Sedang (Ukuran 5 meter)', 'Kategori Pelaminan - Dekorasi pelaminan ukuran 5 meter dengan rangkaian bunga elegan dan pencahayaan.', 10000000.00),
('Pelaminan Tinggi', 'Kategori Pelaminan - Dekorasi pelaminan megah (Rp 25.000.000 - Rp 30.000.000 sesuai desain & kebutuhan acara).', 25000000.00),
('Rias Wedding', 'Kategori Rias & Makeup - Rias pengantin lengkap untuk acara resepsi pernikahan.', 3500000.00),
('Rias Unduh Mantu', 'Kategori Rias & Makeup - Rias pengantin lengkap untuk acara ngunduh mantu.', 3000000.00),
('Rias Akad Nikah', 'Kategori Rias & Makeup - Rias pengantin khidmat khusus prosesi akad nikah.', 2000000.00),
('Makeup Wisuda', 'Kategori Rias & Makeup - Makeup flawless dan tahan lama untuk acara wisuda.', 300000.00),
('Dekor Photobooth Wedding & Tunangan', 'Kategori Dekorasi Tambahan - Dekorasi sudut photobooth estetik untuk acara wedding maupun tunangan.', 1000000.00);

INSERT INTO `klien` (`nama_klien`, `no_telepon`, `alamat`) VALUES
('Nadia Putri & Dimas Saputra', '081265432101', 'Jl. Merdeka No. 45, Lhokseumawe'),
('Aulia Rahman & Rizky Fadhilah', '085277889900', 'Jl. Banda Aceh - Medan, Krueng Geukueh');

INSERT INTO `barang_inventaris` (`kode_barang`, `nama_barang`, `kategori`, `jumlah_stok`, `kondisi`) VALUES
('INV-001', 'Set Kursi Pelaminan Ukir Putih', 'Furnitur Pelaminan', 4, 'Baik'),
('INV-002', 'Standing Flower Besi Gold', 'Aksesori Dekorasi', 20, 'Baik'),
('INV-003', 'Lampu Sorot LED Warm White 100W', 'Pencahayaan', 16, 'Baik'),
('INV-004', 'Karpet Permadani Merah 3x5m', 'Alas & Tenda', 6, 'Baik'),
('INV-005', 'Kotak Angpao Akrilik Eksklusif', 'Perlengkapan Resepsi', 8, 'Baik');

INSERT INTO `pesanan_jadwal` (`id_klien`, `id_paket`, `tanggal_acara`, `slot_waktu`, `lokasi_acara`, `catatan_dekorasi`, `status_pesanan`, `total_tagihan`, `status_pembayaran`) VALUES
(1, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Pagi (08:00 - 13:00)', 'Gedung Islamic Center Lhokseumawe', 'Tema sage green & putih, baju adat Aceh saat akad.', 'Booked', 25000000.00, 'DP'),
(2, 1, DATE_ADD(CURDATE(), INTERVAL 21 DAY), 'Siang/Sore (14:00 - 19:00)', 'Aula Serbaguna Reuleut', 'Tema rustic pastel.', 'Booked', 10000000.00, 'Belum Bayar');

INSERT INTO `penugasan_tim` (`id_pesanan`, `id_user`, `peran_penugasan`) VALUES
(1, 3, 'MUA Utama Pengantin'),
(1, 4, 'Koordinator Tim Dekorasi');

INSERT INTO `pembayaran` (`id_pesanan`, `tanggal_bayar`, `nominal`, `metode_bayar`, `no_kuitansi`, `status_pembayaran`, `keterangan`) VALUES
(1, NOW(), 7000000.00, 'Transfer Bank', 'KWT-20261202-0001', 'DP', 'DP Awal > 30% sesuai BR-01');
