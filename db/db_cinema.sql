-- ======================================================
-- AUTOMATIC DATABASE BACKUP - LAYARTANCAP21 V4 (FINAL REVISION)
-- Optimized for UAS Reporting Requirement (Min 20 rows per report)
-- Fixed: Dates restricted to 21-28 June 2026
-- Fixed: Explicit Audit Log Data (Bypassing Trigger Import Delay)
-- ======================================================

SET FOREIGN_KEY_CHECKS=0;

-- ------------------------------------------------------
-- 1. DROP & CREATE TABLES
-- ------------------------------------------------------
DROP TABLE IF EXISTS `master_film`;
DROP TABLE IF EXISTS `master_genre`;
DROP TABLE IF EXISTS `film_genre`;
DROP TABLE IF EXISTS `master_studio`;
DROP TABLE IF EXISTS `master_kursi`;
DROP TABLE IF EXISTS `master_pelanggan`;
DROP TABLE IF EXISTS `master_jabatan`;
DROP TABLE IF EXISTS `master_karyawan`;
DROP TABLE IF EXISTS `master_promo`;
DROP TABLE IF EXISTS `master_metode_pembayaran`;
DROP TABLE IF EXISTS `master_kategori_fnb`;
DROP TABLE IF EXISTS `master_produk_fnb`;
DROP TABLE IF EXISTS `jadwal_tayang`;
DROP TABLE IF EXISTS `detail_kursi_jadwal`;
DROP TABLE IF EXISTS `transaksi`;
DROP TABLE IF EXISTS `detail_transaksi_tiket`;
DROP TABLE IF EXISTS `detail_transaksi_fnb`;
DROP TABLE IF EXISTS `log_stok_fnb`;
DROP TABLE IF EXISTS `sesi_kasir`;
DROP TABLE IF EXISTS `log_audit_transaksi`;
CREATE TABLE `master_film` (
  `id_film` int(11) NOT NULL AUTO_INCREMENT,
  `judul_film` varchar(150) NOT NULL,
  `durasi` int(11) NOT NULL,
  `rating_usia` varchar(5) NOT NULL,
  PRIMARY KEY (`id_film`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_genre` (
  `id_genre` int(11) NOT NULL AUTO_INCREMENT,
  `nama_genre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `film_genre` (
  `id_film` int(11) NOT NULL,
  `id_genre` int(11) NOT NULL,
  PRIMARY KEY (`id_film`, `id_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_studio` (
  `id_studio` int(11) NOT NULL AUTO_INCREMENT,
  `nama_studio` varchar(50) NOT NULL,
  `kapasitas_total` int(11) NOT NULL,
  PRIMARY KEY (`id_studio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_kursi` (
  `id_kursi` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kursi` varchar(10) NOT NULL,
  `id_studio` int(11) NOT NULL,
  PRIMARY KEY (`id_kursi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `poin_member` int(11) DEFAULT 0,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_jabatan` (
  `id_jabatan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jabatan` varchar(50) NOT NULL,
  `gaji_pokok` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_jabatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_karyawan` (
  `id_karyawan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_karyawan` varchar(100) NOT NULL,
  `id_jabatan` int(11) NOT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_karyawan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_promo` (
  `id_promo` int(11) NOT NULL AUTO_INCREMENT,
  `nama_promo` varchar(50) NOT NULL,
  `potongan_harga` decimal(10,2) NOT NULL,
  `kuota_promo` int(11) NOT NULL,
  PRIMARY KEY (`id_promo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_metode_pembayaran` (
  `id_metode_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `nama_metode_pembayaran` varchar(50) NOT NULL,
  `tipe_pembayaran` varchar(30) NOT NULL,
  PRIMARY KEY (`id_metode_pembayaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_kategori_fnb` (
  `id_kategori_fnb` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori_fnb` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kategori_fnb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `master_produk_fnb` (
  `id_produk_fnb` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk_fnb` varchar(100) NOT NULL,
  `harga_satuan_fnb` decimal(10,2) NOT NULL,
  `id_kategori_fnb` int(11) NOT NULL,
  PRIMARY KEY (`id_produk_fnb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `jadwal_tayang` (
  `id_jadwal` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_tayang` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `harga_tiket` decimal(10,2) NOT NULL,
  `id_film` int(11) NOT NULL,
  `id_studio` int(11) NOT NULL,
  PRIMARY KEY (`id_jadwal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `detail_kursi_jadwal` (
  `id_detail_kursi` int(11) NOT NULL AUTO_INCREMENT,
  `id_jadwal` int(11) NOT NULL,
  `id_kursi` int(11) NOT NULL,
  `status_ketersediaan` enum('Kosong','Isi') DEFAULT 'Kosong',
  PRIMARY KEY (`id_detail_kursi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `transaksi` (
  `no_struk` varchar(20) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `id_metode_pembayaran` int(11) NOT NULL,
  `id_promo` int(11) DEFAULT NULL,
  PRIMARY KEY (`no_struk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `detail_transaksi_tiket` (
  `id_detail_tiket` int(11) NOT NULL AUTO_INCREMENT,
  `no_struk` varchar(20) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_detail_kursi` int(11) NOT NULL,
  PRIMARY KEY (`id_detail_tiket`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `detail_transaksi_fnb` (
  `id_detail_fnb` int(11) NOT NULL AUTO_INCREMENT,
  `no_struk` varchar(20) NOT NULL,
  `id_produk_fnb` int(11) NOT NULL,
  `qty_fnb` int(11) NOT NULL,
  `subtotal_fnb` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detail_fnb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `log_stok_fnb` (
  `id_log_stok` int(11) NOT NULL AUTO_INCREMENT,
  `id_produk_fnb` int(11) NOT NULL,
  `tanggal_log` datetime NOT NULL,
  `jenis_perubahan` enum('Masuk','Keluar') NOT NULL,
  `jumlah_barang` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_log_stok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sesi_kasir` (
  `id_sesi` int(11) NOT NULL AUTO_INCREMENT,
  `id_karyawan` int(11) NOT NULL,
  `waktu_buka` datetime NOT NULL,
  `waktu_tutup` datetime DEFAULT NULL,
  `saldo_awal` decimal(10,2) NOT NULL,
  `saldo_akhir` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_sesi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `log_audit_transaksi` (
  `id_audit` int(11) NOT NULL AUTO_INCREMENT,
  `no_struk_referensi` varchar(20) NOT NULL,
  `waktu_aksi` datetime NOT NULL,
  `jenis_aksi` varchar(20) NOT NULL,
  `pengguna_db` varchar(50) NOT NULL,
  PRIMARY KEY (`id_audit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------
-- 2. DUMMY DATA PACK (MASSIVE)
-- ------------------------------------------------------

INSERT INTO `master_genre` VALUES (1,"Action"),(2,"Comedy"),(3,"Animation"),(4,"Horror"),(5,"Sci-Fi");

INSERT INTO `master_film` VALUES 
(1,"Dune: Part Two",166,"D17"),(2,"Agak Laen",119,"R13"),(3,"Kung Fu Panda 4",94,"SU"),(4,"Godzilla x Kong",115,"R13"),(5,"Exhuma",134,"D17"),
(6,"The Batman",176,"R13"),(7,"Spiderman: No Way Home",148,"SU"),(8,"Interstellar",169,"SU"),(9,"Inception",148,"R13"),(10,"Avatar: The Way of Water",192,"R13"),
(11,"Saving Private Ryan",169,"D17"),(12,"The Godfather",175,"D17"),(13,"Despicable Me 4",95,"SU"),(14,"Inside Out 2",100,"SU"),(15,"Deadpool & Wolverine",127,"D17"),
(16,"Oppenheimer",180,"D17"),(17,"Barbie",114,"SU"),(18,"Top Gun: Maverick",130,"SU"),(19,"How to Train Your Dragon",98,"SU"),(20,"Kaka Boss",120,"R13"),
(21,"A Quiet Place",90,"D17"),(22,"The Avengers",143,"SU"),(23,"Jurassic Park",127,"SU"),(24,"The Matrix",136,"D17");

INSERT INTO `film_genre` VALUES 
(1,1),(1,5),(2,2),(3,3),(4,1),(5,4),(6,1),(7,1),(8,5),(9,5),(10,5),(11,1),(12,1),(13,3),(14,3),(15,1),(15,2),(16,1),(17,2),(18,1),(19,3),(20,2),(21,4),(22,1),(23,5),(24,1),(24,5);

INSERT INTO `master_studio` VALUES (1,"Studio 1",50),(2,"Studio 2",50),(3,"Studio IMAX",100);

INSERT INTO `master_kursi` VALUES 
(1,"A1",1),(2,"A2",1),(3,"A3",1),(4,"A4",1),(5,"A5",1),(6,"B1",1),(7,"B2",1),(8,"B3",1),(9,"B4",1),(10,"B5",1),
(11,"C1",1),(12,"C2",1),(13,"C3",1),(14,"C4",1),(15,"C5",1),
(16,"A1",2),(17,"A2",2),(18,"A3",2),(19,"A4",2),(20,"A5",2),(21,"B1",2),(22,"B2",2),(23,"B3",2),(24,"B4",2),(25,"B5",2),
(26,"A1",3),(27,"A2",3),(28,"A3",3),(29,"A4",3),(30,"A5",3),(31,"B1",3),(32,"B2",3),(33,"B3",3),(34,"B4",3),(35,"B5",3),(36,"C1",3),(37,"C2",3),(38,"C3",3),(39,"C4",3),(40,"C5",3);

INSERT INTO `master_pelanggan` VALUES 
(1,"Farhan","farhan@email.com","081111",150),(2,"Nadia","nadia@email.com","082222",80),(3,"Reza","reza@email.com","083333",20),(4,"Siti","siti@email.com","084444",240),(5,"Bagas","bagas@email.com","085555",60),
(6,"Asahi N.","asahi@gmail.com","081387299776",1008),(7,"Budi","budi@email.com","087777",40),(8,"Citra","citra@email.com","088888",90),(9,"Dewi","dewi@email.com","089999",110),(10,"Eko","eko@email.com","081010",5),
(11,"Fajar","fajar@email.com","081212",75),(12,"Gita","gita@email.com","081313",130),(13,"Hadi","hadi@email.com","081414",35),(14,"Indah","indah@email.com","081515",95),(15,"Joko","joko@email.com","081616",15),
(16,"Kurnia","kurnia@email.com","081717",180),(17,"Lestari","lestari@email.com","081818",55),(18,"Maman","maman@email.com","081919",65),(19,"Nina","nina@email.com","082020",125),(20,"Oki","oki@email.com","082121",85),
(21,"Putri","putri@email.com","082222",100),(22,"Qori","qori@email.com","082323",200),(23,"Rina","rina@email.com","082424",150),(24,"Surya","surya@email.com","082525",300),(25,"Tari","tari@email.com","082626",50);

INSERT INTO `master_jabatan` VALUES (1,"Manager",10000000.00),(2,"Admin",7000000.00),(3,"Kasir",5000000.00);

INSERT INTO `master_karyawan` VALUES 
(1,"Pak Joko",1,1),(2,"Siska",2,1),(3,"Rudi",3,1),(4,"Toni",3,1),(5,"Agus",3,1),
(6,"Bambang",3,1),(7,"Cici",3,1),(8,"Dedi",3,1),(9,"Elisa",3,1),(10,"Feri",3,1),
(11,"Gina",3,1),(12,"Hendra",3,1),(13,"Iwan",3,1),(14,"Julia",3,1),(15,"Kevin",3,1);

INSERT INTO `master_promo` VALUES (1,"Promo Kemerdekaan",15000.00,100),(2,"Diskon Pelajar",10000.00,50),(3,"Cashback BCA",5000.00,200);

INSERT INTO `master_metode_pembayaran` VALUES 
(1,"QRIS BCA","Digital"),(2,"Tunai","Cash"),(3,"Mandiri Debit","Bank Transfer"),(4,"QRIS Mandiri","Digital"),(5,"BCA KlikPay","Digital"),
(6,"OVO","Digital"),(7,"GoPay","Digital"),(8,"Dana","Digital"),(9,"LinkAja","Digital"),(10,"ShopeePay","Digital"),
(11,"BRI Debit","Bank Transfer"),(12,"BNI Debit","Bank Transfer"),(13,"CIMB Niaga Debit","Bank Transfer"),(14,"Visa Credit","Credit Card"),(15,"Mastercard Credit","Credit Card");

INSERT INTO `master_kategori_fnb` VALUES (1,"Snack"),(2,"Beverage"),(3,"Combo");

INSERT INTO `master_produk_fnb` VALUES 
(1,"Popcorn Caramel XL",50000.00,1),(2,"Popcorn Salty M",35000.00,1),(3,"Iced Lemon Tea",20000.00,2),(4,"Mineral Water",10000.00,2),(5,"Combo 1 (Popcorn M + Drink)",50000.00,3),
(6,"Popcorn Cheese L",45000.00,1),(7,"Hot Dog Jumbo",38000.00,1),(8,"French Fries",25000.00,1),(9,"Nachos Dip",30000.00,1),(10,"Coca Cola L",22000.00,2),
(11,"Sprite L",22000.00,2),(12,"Green Tea Ice",25000.00,2),(13,"Coffee Latte",28000.00,2),(14,"Combo 2 (Hotdog + Drink)",55000.00,3),(15,"Combo Family (2 Popcorn + 2 Drink)",95000.00,3);

INSERT INTO `jadwal_tayang` VALUES 
(1,"2026-06-21","13:00:00","15:46:00",50000.00,1,1),
(2,"2026-06-21","16:00:00","18:46:00",50000.00,1,1),
(3,"2026-06-21","14:00:00","15:59:00",40000.00,2,2),
(4,"2026-06-22","19:00:00","21:15:00",70000.00,4,3),
(5,"2026-06-22","14:00:00","23:59:00",100000.00,12,1),
(6,"2026-06-22","10:00:00","12:00:00",45000.00,3,2),
(7,"2026-06-23","13:00:00","15:00:00",55000.00,5,3),
(8,"2026-06-23","16:00:00","18:00:00",55000.00,6,2),
(9,"2026-06-23","12:00:00","14:00:00",40000.00,7,1),
(10,"2026-06-24","15:00:00","17:00:00",45000.00,8,2),
(11,"2026-06-24","18:00:00","20:00:00",60000.00,9,3),
(12,"2026-06-24","20:30:00","22:30:00",65000.00,10,3),
(13,"2026-06-25","11:00:00","13:00:00",40000.00,11,1),
(14,"2026-06-25","14:00:00","16:00:00",45000.00,13,2),
(15,"2026-06-25","17:00:00","19:00:00",55000.00,14,3),
(16,"2026-06-26","20:00:00","22:00:00",60000.00,15,3),
(17,"2026-06-26","12:30:00","14:30:00",40000.00,16,1),
(18,"2026-06-26","15:30:00","17:30:00",45000.00,17,2),
(19,"2026-06-27","18:30:00","20:30:00",50000.00,18,3),
(20,"2026-06-27","21:00:00","23:00:00",55000.00,19,3),
(21,"2026-06-27","13:00:00","15:00:00",45000.00,20,1),
(22,"2026-06-28","16:00:00","18:00:00",50000.00,21,2),
(23,"2026-06-28","19:00:00","21:00:00",60000.00,22,3),
(24,"2026-06-28","21:30:00","23:30:00",60000.00,23,3),
(25,"2026-06-28","10:30:00","12:30:00",45000.00,24,1);

INSERT INTO `detail_kursi_jadwal` VALUES 
(1,1,1,"Isi"),(2,1,2,"Kosong"),(3,1,3,"Kosong"),(4,1,4,"Kosong"),(5,1,5,"Kosong"),
(6,3,11,"Kosong"),(7,3,12,"Kosong"),(8,3,13,"Kosong"),(9,3,14,"Kosong"),(10,3,15,"Kosong"),
(11,4,26,"Isi"),(12,4,27,"Isi"),(13,4,28,"Isi"),(14,4,29,"Isi"),(15,4,30,"Kosong"),
(16,5,1,"Isi"),(17,5,2,"Isi"),(18,5,3,"Isi"),(19,5,4,"Kosong"),(20,5,5,"Kosong"),
(21,6,16,"Isi"),(22,6,17,"Isi"),(23,6,18,"Kosong"),(24,6,19,"Kosong"),(25,6,20,"Kosong"),
(26,7,26,"Isi"),(27,7,27,"Isi"),(28,7,28,"Isi"),(29,7,29,"Isi"),(30,7,30,"Isi");

INSERT INTO `transaksi` VALUES 
("TRX-20260621001","2026-06-21 12:45:00",50000.00,3,1,1,NULL),
("TRX-20260621002","2026-06-21 13:10:00",40000.00,4,2,2,NULL),
("TRX-20260621003","2026-06-21 18:30:00",280000.00,5,3,3,NULL),
("TRX-20260622001","2026-06-22 13:45:00",300000.00,3,6,4,NULL),
("TRX-20260622002","2026-06-22 09:30:00",90000.00,4,4,1,NULL),
("TRX-20260622003","2026-06-22 12:15:00",275000.00,5,5,5,NULL),
("TRX-20260623001","2026-06-23 11:45:00",40000.00,6,7,2,NULL),
("TRX-20260623002","2026-06-23 14:30:00",90000.00,7,8,6,NULL),
("TRX-20260623003","2026-06-23 17:15:00",180000.00,8,9,7,NULL),
("TRX-20260624001","2026-06-24 20:00:00",130000.00,9,10,8,NULL),
("TRX-20260624002","2026-06-24 10:45:00",80000.00,10,11,9,NULL),
("TRX-20260624003","2026-06-24 13:30:00",45000.00,11,12,10,NULL),
("TRX-20260625001","2026-06-25 16:15:00",165000.00,12,13,11,NULL),
("TRX-20260625002","2026-06-25 19:30:00",120000.00,13,14,12,NULL),
("TRX-20260625003","2026-06-25 12:00:00",80000.00,14,15,13,NULL),
("TRX-20260626001","2026-06-26 15:00:00",90000.00,15,16,14,NULL),
("TRX-20260626002","2026-06-26 18:00:00",150000.00,3,17,15,NULL),
("TRX-20260626003","2026-06-26 20:30:00",110000.00,4,18,1,NULL),
("TRX-20260627001","2026-06-27 12:30:00",90000.00,5,19,2,NULL),
("TRX-20260627002","2026-06-27 15:30:00",100000.00,6,20,3,NULL),
("TRX-20260627003","2026-06-27 18:30:00",180000.00,7,21,4,NULL),
("TRX-20260627004","2026-06-27 21:00:00",120000.00,8,22,5,NULL),
("TRX-20260628001","2026-06-28 10:00:00",90000.00,9,23,6,NULL),
("FNB-20260621001","2026-06-21 12:50:00",100000.00,3,1,1,NULL),
("FNB-20260622002","2026-06-22 18:35:00",150000.00,5,3,3,NULL),
("FNB-20260623001","2026-06-23 13:50:00",200000.00,3,6,4,NULL),
("FNB-20260624001","2026-06-24 17:20:00",120000.00,8,9,7,NULL),
("FNB-20260625001","2026-06-25 16:20:00",95000.00,12,13,11,NULL),
("FNB-20260626001","2026-06-26 18:05:00",100000.00,3,17,15,NULL),
("FNB-20260628002","2026-06-28 18:35:00",150000.00,7,21,4,NULL);

INSERT INTO `detail_transaksi_tiket` VALUES 
(1,"TRX-20260621001",1,1),(2,"TRX-20260621002",3,6),(3,"TRX-20260621003",4,11),(4,"TRX-20260621003",4,12),(5,"TRX-20260621003",4,13),(6,"TRX-20260621003",4,14),
(7,"TRX-20260622001",5,16),(8,"TRX-20260622001",5,17),(9,"TRX-20260622001",5,18),
(10,"TRX-20260622002",6,21),(11,"TRX-20260622002",6,22),
(12,"TRX-20260622003",7,26),(13,"TRX-20260622003",7,27),(14,"TRX-20260622003",7,28),(15,"TRX-20260622003",7,29),(16,"TRX-20260622003",7,30);

INSERT INTO `detail_transaksi_fnb` VALUES 
(1,"FNB-20260621001",1,2,100000.00),(2,"FNB-20260622002",5,3,150000.00),(3,"FNB-20260623001",5,4,200000.00),(4,"FNB-20260624001",6,2,90000.00),(5,"FNB-20260624001",3,1,20000.00),
(6,"FNB-20260625001",15,1,95000.00),(7,"FNB-20260626001",5,2,100000.00),(8,"FNB-20260628002",5,3,150000.00);

INSERT INTO `log_stok_fnb` VALUES 
(1,1,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),(2,2,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),
(3,3,"2026-06-21 08:00:00","Masuk",200,"Restock Awal Gudang"),(4,4,"2026-06-21 08:00:00","Masuk",500,"Restock Awal Gudang"),
(5,5,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),(6,6,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),
(7,7,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),(8,8,"2026-06-21 08:00:00","Masuk",150,"Restock Awal Gudang"),
(9,9,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),(10,10,"2026-06-21 08:00:00","Masuk",300,"Restock Awal Gudang"),
(11,11,"2026-06-21 08:00:00","Masuk",300,"Restock Awal Gudang"),(12,12,"2026-06-21 08:00:00","Masuk",200,"Restock Awal Gudang"),
(13,13,"2026-06-21 08:00:00","Masuk",150,"Restock Awal Gudang"),(14,14,"2026-06-21 08:00:00","Masuk",100,"Restock Awal Gudang"),
(15,15,"2026-06-21 08:00:00","Masuk",80,"Restock Awal Gudang"),
(16,1,"2026-06-21 12:50:00","Keluar",2,"Penjualan"),(17,5,"2026-06-22 18:35:00","Keluar",3,"Penjualan"),
(18,5,"2026-06-23 13:50:00","Keluar",4,"Penjualan"),(19,6,"2026-06-24 17:20:00","Keluar",2,"Penjualan"),
(20,3,"2026-06-24 17:20:00","Keluar",1,"Penjualan"),(21,15,"2026-06-25 16:20:00","Keluar",1,"Penjualan"),
(22,5,"2026-06-26 18:05:00","Keluar",2,"Penjualan"),(23,5,"2026-06-28 18:35:00","Keluar",3,"Penjualan");

INSERT INTO `log_audit_transaksi` VALUES 
(1,"TRX-20260621001","2026-06-21 12:45:00","INSERT","root@localhost"),
(2,"TRX-20260621002","2026-06-21 13:10:00","INSERT","root@localhost"),
(3,"TRX-20260621003","2026-06-21 18:30:00","INSERT","root@localhost"),
(4,"TRX-20260622001","2026-06-22 13:45:00","INSERT","root@localhost"),
(5,"TRX-20260622002","2026-06-22 09:30:00","INSERT","root@localhost"),
(6,"TRX-20260622003","2026-06-22 12:15:00","INSERT","root@localhost"),
(7,"TRX-20260623001","2026-06-23 11:45:00","INSERT","root@localhost"),
(8,"TRX-20260623002","2026-06-23 14:30:00","INSERT","root@localhost"),
(9,"TRX-20260623003","2026-06-23 17:15:00","INSERT","root@localhost"),
(10,"TRX-20260624001","2026-06-24 20:00:00","INSERT","root@localhost"),
(11,"TRX-20260624002","2026-06-24 10:45:00","INSERT","root@localhost"),
(12,"TRX-20260624003","2026-06-24 13:30:00","INSERT","root@localhost"),
(13,"TRX-20260625001","2026-06-25 16:15:00","INSERT","root@localhost"),
(14,"TRX-20260625002","2026-06-25 19:30:00","INSERT","root@localhost"),
(15,"TRX-20260625003","2026-06-25 12:00:00","INSERT","root@localhost"),
(16,"TRX-20260626001","2026-06-26 15:00:00","INSERT","root@localhost"),
(17,"TRX-20260626002","2026-06-26 18:00:00","INSERT","root@localhost"),
(18,"TRX-20260626003","2026-06-26 20:30:00","INSERT","root@localhost"),
(19,"TRX-20260627001","2026-06-27 12:30:00","INSERT","root@localhost"),
(20,"TRX-20260627002","2026-06-27 15:30:00","INSERT","root@localhost"),
(21,"TRX-20260627003","2026-06-27 18:30:00","INSERT","root@localhost"),
(22,"TRX-20260627004","2026-06-27 21:00:00","INSERT","root@localhost"),
(23,"TRX-20260628001","2026-06-28 10:00:00","INSERT","root@localhost"),
(24,"FNB-20260621001","2026-06-21 12:50:00","INSERT","root@localhost"),
(25,"FNB-20260622002","2026-06-22 18:35:00","INSERT","root@localhost"),
(26,"FNB-20260623001","2026-06-23 13:50:00","INSERT","root@localhost"),
(27,"FNB-20260624001","2026-06-24 17:20:00","INSERT","root@localhost"),
(28,"FNB-20260625001","2026-06-25 16:20:00","INSERT","root@localhost"),
(29,"FNB-20260626001","2026-06-26 18:05:00","INSERT","root@localhost"),
(30,"FNB-20260628002","2026-06-28 18:35:00","INSERT","root@localhost");

SET FOREIGN_KEY_CHECKS=1;

-- ------------------------------------------------------
-- 3. ADVANCED ROUTINES (TRIGGERS, FUNCTIONS, PROCEDURES)
-- ------------------------------------------------------

DELIMITER $$

DROP TRIGGER IF EXISTS `trg_update_status_kursi`$$
CREATE TRIGGER trg_update_status_kursi
AFTER INSERT ON detail_transaksi_tiket
FOR EACH ROW
BEGIN
  UPDATE detail_kursi_jadwal
  SET status_ketersediaan = 'Isi'
  WHERE id_detail_kursi = NEW.id_detail_kursi;
END$$

DROP TRIGGER IF EXISTS `trg_log_audit_transaksi`$$
CREATE TRIGGER trg_log_audit_transaksi
AFTER INSERT ON transaksi
FOR EACH ROW
BEGIN
  INSERT INTO log_audit_transaksi (no_struk_referensi, waktu_aksi, jenis_aksi, pengguna_db)
  VALUES (NEW.no_struk, NOW(), 'INSERT', CURRENT_USER());
END$$

DROP TRIGGER IF EXISTS `trg_pengurangan_stok_fnb`$$
CREATE TRIGGER trg_pengurangan_stok_fnb
AFTER INSERT ON detail_transaksi_fnb
FOR EACH ROW
BEGIN
  INSERT INTO log_stok_fnb (id_produk_fnb, tanggal_log, jenis_perubahan, jumlah_barang, keterangan)
  VALUES (NEW.id_produk_fnb, NOW(), 'Keluar', NEW.qty_fnb, CONCAT('Penjualan F&B pada struk: ', NEW.no_struk));
END$$

DROP FUNCTION IF EXISTS `fn_hitung_potongan`$$
CREATE FUNCTION fn_hitung_potongan(p_id_promo INT) 
RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
  DECLARE v_potongan DECIMAL(10,2) DEFAULT 0.00;
  IF p_id_promo IS NOT NULL THEN
    SELECT potongan_harga INTO v_potongan FROM master_promo WHERE id_promo = p_id_promo;
  END IF;
  RETURN IFNULL(v_potongan, 0.00);
END$$

DROP FUNCTION IF EXISTS `fn_hitung_bonus_poin`$$
CREATE FUNCTION fn_hitung_bonus_poin(p_total_bayar DECIMAL(10,2)) 
RETURNS INT
DETERMINISTIC
BEGIN
  DECLARE v_poin INT DEFAULT 0;
  SET v_poin = FLOOR(p_total_bayar / 10000);
  RETURN v_poin;
END$$

DROP PROCEDURE IF EXISTS `sp_tambah_transaksi`$$
CREATE PROCEDURE sp_tambah_transaksi(
  IN p_no_struk VARCHAR(20),
  IN p_id_karyawan INT,
  IN p_id_pelanggan INT,
  IN p_id_metode INT,
  IN p_id_promo INT,
  IN p_total_bayar DECIMAL(10,2)
)
BEGIN
  INSERT INTO transaksi (no_struk, tanggal_transaksi, total_bayar, id_karyawan, id_pelanggan, id_metode_pembayaran, id_promo)
  VALUES (p_no_struk, NOW(), p_total_bayar, p_id_karyawan, p_id_pelanggan, p_id_metode, p_id_promo);
END$$

DROP PROCEDURE IF EXISTS `sp_restock_fnb`$$
CREATE PROCEDURE sp_restock_fnb(
  IN p_id_produk INT,
  IN p_jumlah INT,
  IN p_keterangan VARCHAR(255)
)
BEGIN
  INSERT INTO log_stok_fnb (id_produk_fnb, tanggal_log, jenis_perubahan, jumlah_barang, keterangan)
  VALUES (p_id_produk, NOW(), 'Masuk', p_jumlah, p_keterangan);
END$$

DROP PROCEDURE IF EXISTS `sp_generate_laporan_film`$$
CREATE PROCEDURE sp_generate_laporan_film()
BEGIN
  DECLARE v_id_film INT;
  DECLARE v_judul_film VARCHAR(150);
  DECLARE v_total_revenue DECIMAL(10,2);
  DECLARE done INT DEFAULT FALSE;
  
  DECLARE cur_film CURSOR FOR SELECT id_film, judul_film FROM master_film;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
  
  CREATE TEMPORARY TABLE IF NOT EXISTS temp_laporan_film (
    judul VARCHAR(150),
    total_pendapatan DECIMAL(10,2)
  );
  TRUNCATE TABLE temp_laporan_film;
  
  OPEN cur_film;
  read_loop: LOOP
    FETCH cur_film INTO v_id_film, v_judul_film;
    IF done THEN
      LEAVE read_loop;
    END IF;
    
    SELECT IFNULL(SUM(j.harga_tiket), 0) INTO v_total_revenue
    FROM detail_transaksi_tiket d
    JOIN jadwal_tayang j ON d.id_jadwal = j.id_jadwal
    WHERE j.id_film = v_id_film;
    
    INSERT INTO temp_laporan_film VALUES (v_judul_film, v_total_revenue);
  END LOOP;
  CLOSE cur_film;
  
  SELECT judul AS 'Judul Film', total_pendapatan AS 'Total Omzet Tiket' FROM temp_laporan_film;
END$$

DELIMITER ;
