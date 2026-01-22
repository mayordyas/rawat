
DROP TABLE IF EXISTS `dokter`;

CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL AUTO_INCREMENT,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialisasi` varchar(100) DEFAULT NULL,
  `no_str` varchar(30) NOT NULL,
  `alamat` varchar(150) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `jadwal_praktek` varchar(100) DEFAULT NULL COMMENT 'Contoh: Senin-Jumat 08.00-15.00',
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_dokter`),
  KEY `idx_dokter_nama` (`nama_dokter`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `dokter` */

insert  into `dokter`(`id_dokter`,`nama_dokter`,`spesialisasi`,`no_str`,`alamat`,`no_telp`,`jenis_kelamin`,`jadwal_praktek`,`foto`) values 
(3,'Dr. Mbi','Dokter spesialis saraf (neurolog)','0002','Setiabakti','083829833838','Laki-laki','Senin - Rabu : 09.00 - 16.00','dokter_1759978946_68e725c2f3da3.jpg'),
(4,'Dr. Diaz Muhamad','Dokter spesialis bedah','0001','Bandung','083820635978','Laki-laki','Senin & Jum\'at : 09.00 - 19.00','dokter_1759979072_68e7264045624.jpg'),
(7,'Dr. Firdaus','Dokter spesialis kulit dan kelamin','0005','Ciguruwik','082199875771','Laki-laki','Sabtu & Minggu : 16.00 - 19.00','dokter_1759978730_68e724ea6785f.jpg'),
(8,'Dr. Farhan','Dokter spesialis THT (telinga, hidung, dan tenggorokan)','0005','Ciwastra','082129388293','Laki-laki','Rabu - Jum\'at : 09.00 - 14.00','dokter_1759979256_68e726f8924c4.jpg'),
(9,'Dr. Bagus','Dokter spesialis penyakit dalam','0006','Margahayu','082129388293','Laki-laki','Senin - Jum\'at : 16.00 : 19.00','dokter_1759979393_68e72781acc71.jpg'),
(10,'Dr. Verrel','Dokter spesialis ortopedi','0006','Margahayu','083874478232','Laki-laki','Setiap Hari : 19.00 - 00.00','dokter_1759979525_68e728053391b.jpg'),
(11,'Dr. Tirta','Dokter spesialis kulit dan kelamin','0007','Cileunyi','083020635978','Laki-laki','Senin - Minggu : 08.00 - 20.00','dokter_1760320547_68ec5c2397240.png');

/*Table structure for table `kunjungan` */

DROP TABLE IF EXISTS `kunjungan`;

CREATE TABLE `kunjungan` (
  `id_kunjungan` int(11) NOT NULL AUTO_INCREMENT,
  `id_pasien` int(11) NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `keluhan` text DEFAULT NULL,
  `diagnosa` text DEFAULT NULL,
  `biaya` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_kunjungan`),
  KEY `id_pasien` (`id_pasien`),
  KEY `id_dokter` (`id_dokter`),
  KEY `idx_kunjungan_tanggal` (`tanggal_kunjungan`),
  CONSTRAINT `kunjungan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `kunjungan_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kunjungan` */

insert  into `kunjungan`(`id_kunjungan`,`id_pasien`,`id_dokter`,`tanggal_kunjungan`,`keluhan`,`diagnosa`,`biaya`) values 
(3,3,4,'2025-10-09','Gatal gatal di bagian kelamin','Kesrek',NULL);

/*Table structure for table `pasien` */

DROP TABLE IF EXISTS `pasien`;

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pasien` varchar(100) NOT NULL,
  `no_ktp` varchar(20) NOT NULL,
  `alamat` varchar(150) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  PRIMARY KEY (`id_pasien`),
  KEY `idx_pasien_nama` (`nama_pasien`),
  KEY `idx_pasien_ktp` (`no_ktp`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `pasien` */

insert  into `pasien`(`id_pasien`,`nama_pasien`,`no_ktp`,`alamat`,`no_telp`,`tanggal_lahir`,`jenis_kelamin`) values 
(1,'diaz','928392839291839','bandung','083829832983','2025-10-08','Laki-laki'),
(2,'Muhamad Farhan Fadhilah','0092830182192877','Ciwastra','082129388293','1991-02-11','Laki-laki'),
(3,'Bagus Setiawan','009281029183922','Margahayu','083892883782','2007-02-09','Laki-laki');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`username`,`email`,`password`,`full_name`,`phone`,`address`,`role`,`status`,`created_at`,`updated_at`) values 
(3,'Dyas','diazmuhamad2011@gmail.com','$2y$10$GT4Vmv8Aiw/OMJloTPE67.BMe6s6nA/7vJQIdQobdNcN2SYFxDntu','Diaz Muhamad','083020635978','','admin','active','2025-10-08 09:49:40','2025-10-09 07:18:10'),
(4,'Setiawan','febri@gmali.com','$2y$10$5wXSA9ptE/rgHIqrIqBgbu60GzROYKoYTngEcz8cLbFCoMqAIDrO6','Setiawan','084211907645','','user','active','2025-10-09 07:25:21','2025-10-09 09:08:23'),
(5,'Farhan','farhan@gmail.com','$2y$10$XIBlvsPeNNCXhgfoY83LQOkiiU7RVHRi6w7UkcR0Um4mSDnixNqIS','Farhan','083892833892','','','active','2025-10-13 10:06:32','2025-10-13 10:07:14');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
