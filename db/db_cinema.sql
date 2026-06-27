-- ======================================================
-- AUTOMATIC DATABASE BACKUP - LAYARTANCAP21
-- Generated: 2026-06-28 00:08:24
-- ======================================================

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `detail_kursi_jadwal`;
CREATE TABLE `detail_kursi_jadwal` (
  `id_detail_kursi` int(11) NOT NULL AUTO_INCREMENT,
  `id_jadwal` int(11) NOT NULL,
  `id_kursi` int(11) NOT NULL,
  `status_ketersediaan` enum('Kosong','Isi') DEFAULT 'Kosong',
  PRIMARY KEY (`id_detail_kursi`),
  KEY `id_jadwal` (`id_jadwal`),
  KEY `id_kursi` (`id_kursi`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `detail_kursi_jadwal` VALUES("1","1","1","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("2","1","2","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("3","1","3","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("4","1","4","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("5","1","5","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("6","1","6","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("7","1","7","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("8","1","8","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("9","1","9","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("10","1","10","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("11","3","11","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("12","3","12","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("13","3","13","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("14","3","14","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("15","3","15","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("16","3","16","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("17","3","17","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("18","3","18","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("19","3","19","Kosong");
INSERT INTO `detail_kursi_jadwal` VALUES("20","3","20","Kosong");

DROP TABLE IF EXISTS `detail_transaksi_fnb`;
CREATE TABLE `detail_transaksi_fnb` (
  `id_detail_fnb` int(11) NOT NULL AUTO_INCREMENT,
  `no_struk` varchar(20) NOT NULL,
  `id_produk_fnb` int(11) NOT NULL,
  `qty_fnb` int(11) NOT NULL,
  `subtotal_fnb` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detail_fnb`),
  KEY `no_struk` (`no_struk`),
  KEY `id_produk_fnb` (`id_produk_fnb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `detail_transaksi_tiket`;
CREATE TABLE `detail_transaksi_tiket` (
  `id_detail_tiket` int(11) NOT NULL AUTO_INCREMENT,
  `no_struk` varchar(20) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_detail_kursi` int(11) NOT NULL,
  PRIMARY KEY (`id_detail_tiket`),
  KEY `no_struk` (`no_struk`),
  KEY `id_jadwal` (`id_jadwal`),
  KEY `id_detail_kursi` (`id_detail_kursi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `film_genre`;
CREATE TABLE `film_genre` (
  `id_film` int(11) NOT NULL,
  `id_genre` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `film_genre` VALUES("1","1");
INSERT INTO `film_genre` VALUES("1","5");
INSERT INTO `film_genre` VALUES("2","2");
INSERT INTO `film_genre` VALUES("3","2");
INSERT INTO `film_genre` VALUES("3","3");
INSERT INTO `film_genre` VALUES("4","1");
INSERT INTO `film_genre` VALUES("5","4");

DROP TABLE IF EXISTS `jadwal_tayang`;
CREATE TABLE `jadwal_tayang` (
  `id_jadwal` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_tayang` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `harga_tiket` decimal(10,2) NOT NULL,
  `id_film` int(11) NOT NULL,
  `id_studio` int(11) NOT NULL,
  PRIMARY KEY (`id_jadwal`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jadwal_tayang` VALUES("1","2026-06-21","13:00:00","15:46:00","50000.00","1","1");
INSERT INTO `jadwal_tayang` VALUES("2","2026-06-21","16:00:00","18:46:00","50000.00","1","1");
INSERT INTO `jadwal_tayang` VALUES("3","2026-06-21","14:00:00","15:59:00","40000.00","2","2");
INSERT INTO `jadwal_tayang` VALUES("4","2026-06-21","19:00:00","21:15:00","70000.00","4","3");

DROP TABLE IF EXISTS `log_audit_transaksi`;
CREATE TABLE `log_audit_transaksi` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `no_struk_referensi` varchar(20) NOT NULL,
  `waktu_aksi` datetime NOT NULL,
  `jenis_aksi` varchar(20) NOT NULL,
  `pengguna_db` varchar(50) NOT NULL,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `log_stok_fnb`;
CREATE TABLE `log_stok_fnb` (
  `id_log_stok` int(11) NOT NULL AUTO_INCREMENT,
  `id_produk_fnb` int(11) NOT NULL,
  `tanggal_log` datetime NOT NULL,
  `jenis_perubahan` enum('Masuk','Keluar') NOT NULL,
  `jumlah_barang` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_log_stok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `master_film`;
CREATE TABLE `master_film` (
  `id_film` int(11) NOT NULL AUTO_INCREMENT,
  `judul_film` varchar(150) NOT NULL,
  `durasi` int(11) NOT NULL,
  `rating_usia` varchar(5) NOT NULL,
  PRIMARY KEY (`id_film`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_film` VALUES("1","Dune: Part Two","166","D17");
INSERT INTO `master_film` VALUES("2","Agak Laen","119","R13");
INSERT INTO `master_film` VALUES("3","Kung Fu Panda 4","94","SU");
INSERT INTO `master_film` VALUES("4","Godzilla x Kong","115","R13");
INSERT INTO `master_film` VALUES("5","Exhuma","134","D17");
INSERT INTO `master_film` VALUES("6","Dune: Part Two","166","D17");
INSERT INTO `master_film` VALUES("7","Agak Laen","119","R13");
INSERT INTO `master_film` VALUES("8","Kung Fu Panda 4","94","SU");
INSERT INTO `master_film` VALUES("9","Godzilla x Kong","115","R13");
INSERT INTO `master_film` VALUES("10","Exhuma","134","D17");

DROP TABLE IF EXISTS `master_genre`;
CREATE TABLE `master_genre` (
  `id_genre` int(11) NOT NULL AUTO_INCREMENT,
  `nama_genre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_genre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_genre` VALUES("1","Action");
INSERT INTO `master_genre` VALUES("2","Comedy");
INSERT INTO `master_genre` VALUES("3","Animation");
INSERT INTO `master_genre` VALUES("4","Horror");
INSERT INTO `master_genre` VALUES("5","Sci-Fi");

DROP TABLE IF EXISTS `master_jabatan`;
CREATE TABLE `master_jabatan` (
  `id_jabatan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jabatan` varchar(50) NOT NULL,
  `gaji_pokok` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_jabatan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_jabatan` VALUES("1","Manager","10000000.00");
INSERT INTO `master_jabatan` VALUES("2","Admin","7000000.00");
INSERT INTO `master_jabatan` VALUES("3","Kasir","5000000.00");

DROP TABLE IF EXISTS `master_karyawan`;
CREATE TABLE `master_karyawan` (
  `id_karyawan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_karyawan` varchar(100) NOT NULL,
  `id_jabatan` int(11) NOT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_karyawan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_karyawan` VALUES("1","Pak Joko","1","1");
INSERT INTO `master_karyawan` VALUES("2","Siska","2","1");
INSERT INTO `master_karyawan` VALUES("3","Rudi","3","1");
INSERT INTO `master_karyawan` VALUES("4","Toni","3","1");

DROP TABLE IF EXISTS `master_kategori_fnb`;
CREATE TABLE `master_kategori_fnb` (
  `id_kategori_fnb` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori_fnb` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kategori_fnb`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_kategori_fnb` VALUES("1","Snack");
INSERT INTO `master_kategori_fnb` VALUES("2","Beverage");
INSERT INTO `master_kategori_fnb` VALUES("3","Combo");

DROP TABLE IF EXISTS `master_kursi`;
CREATE TABLE `master_kursi` (
  `id_kursi` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kursi` varchar(10) NOT NULL,
  `id_studio` int(11) NOT NULL,
  PRIMARY KEY (`id_kursi`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_kursi` VALUES("1","A1","1");
INSERT INTO `master_kursi` VALUES("2","A2","1");
INSERT INTO `master_kursi` VALUES("3","A3","1");
INSERT INTO `master_kursi` VALUES("4","A4","1");
INSERT INTO `master_kursi` VALUES("5","A5","1");
INSERT INTO `master_kursi` VALUES("6","B1","1");
INSERT INTO `master_kursi` VALUES("7","B2","1");
INSERT INTO `master_kursi` VALUES("8","B3","1");
INSERT INTO `master_kursi` VALUES("9","B4","1");
INSERT INTO `master_kursi` VALUES("10","B5","1");
INSERT INTO `master_kursi` VALUES("11","A1","2");
INSERT INTO `master_kursi` VALUES("12","A2","2");
INSERT INTO `master_kursi` VALUES("13","A3","2");
INSERT INTO `master_kursi` VALUES("14","A4","2");
INSERT INTO `master_kursi` VALUES("15","A5","2");
INSERT INTO `master_kursi` VALUES("16","B1","2");
INSERT INTO `master_kursi` VALUES("17","B2","2");
INSERT INTO `master_kursi` VALUES("18","B3","2");
INSERT INTO `master_kursi` VALUES("19","B4","2");
INSERT INTO `master_kursi` VALUES("20","B5","2");

DROP TABLE IF EXISTS `master_metode_pembayaran`;
CREATE TABLE `master_metode_pembayaran` (
  `id_metode_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `nama_metode_pembayaran` varchar(50) NOT NULL,
  `tipe_pembayaran` varchar(30) NOT NULL,
  PRIMARY KEY (`id_metode_pembayaran`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_metode_pembayaran` VALUES("1","QRIS BCA","Digital");
INSERT INTO `master_metode_pembayaran` VALUES("2","Tunai","Cash");
INSERT INTO `master_metode_pembayaran` VALUES("3","Mandiri Debit","Bank Transfer");

DROP TABLE IF EXISTS `master_pelanggan`;
CREATE TABLE `master_pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `poin_member` int(11) DEFAULT 0,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_pelanggan` VALUES("1","Farhan","farhan@email.com","081111","100");
INSERT INTO `master_pelanggan` VALUES("2","Nadia","nadia@email.com","082222","50");
INSERT INTO `master_pelanggan` VALUES("3","Reza","reza@email.com","083333","0");
INSERT INTO `master_pelanggan` VALUES("4","Siti","siti@email.com","084444","200");
INSERT INTO `master_pelanggan` VALUES("5","Bagas","bagas@email.com","085555","10");

DROP TABLE IF EXISTS `master_produk_fnb`;
CREATE TABLE `master_produk_fnb` (
  `id_produk_fnb` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk_fnb` varchar(100) NOT NULL,
  `harga_satuan_fnb` decimal(10,2) NOT NULL,
  `id_kategori_fnb` int(11) NOT NULL,
  PRIMARY KEY (`id_produk_fnb`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_produk_fnb` VALUES("1","Popcorn Caramel XL","50000.00","1");
INSERT INTO `master_produk_fnb` VALUES("2","Popcorn Salty M","35000.00","1");
INSERT INTO `master_produk_fnb` VALUES("3","Iced Lemon Tea","20000.00","2");
INSERT INTO `master_produk_fnb` VALUES("4","Mineral Water","10000.00","2");
INSERT INTO `master_produk_fnb` VALUES("5","Combo 1 (Popcorn M + Drink)","50000.00","3");

DROP TABLE IF EXISTS `master_promo`;
CREATE TABLE `master_promo` (
  `id_promo` int(11) NOT NULL AUTO_INCREMENT,
  `nama_promo` varchar(50) NOT NULL,
  `potongan_harga` decimal(10,2) NOT NULL,
  `kuota_promo` int(11) NOT NULL,
  PRIMARY KEY (`id_promo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_promo` VALUES("1","Promo Kemerdekaan","15000.00","100");
INSERT INTO `master_promo` VALUES("2","Diskon Pelajar","10000.00","50");
INSERT INTO `master_promo` VALUES("3","Cashback BCA","5000.00","200");

DROP TABLE IF EXISTS `master_studio`;
CREATE TABLE `master_studio` (
  `id_studio` int(11) NOT NULL AUTO_INCREMENT,
  `nama_studio` varchar(50) NOT NULL,
  `kapasitas_total` int(11) NOT NULL,
  PRIMARY KEY (`id_studio`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_studio` VALUES("1","Studio 1","50");
INSERT INTO `master_studio` VALUES("2","Studio 2","50");
INSERT INTO `master_studio` VALUES("3","Studio IMAX","100");

DROP TABLE IF EXISTS `sesi_kasir`;
CREATE TABLE `sesi_kasir` (
  `id_sesi` int(11) NOT NULL AUTO_INCREMENT,
  `id_karyawan` int(11) NOT NULL,
  `waktu_buka` datetime NOT NULL,
  `waktu_tutup` datetime DEFAULT NULL,
  `saldo_awal` decimal(10,2) NOT NULL,
  `saldo_akhir` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_sesi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE `transaksi` (
  `no_struk` varchar(20) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `id_metode_pembayaran` int(11) NOT NULL,
  `id_promo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


SET FOREIGN_KEY_CHECKS=1;
