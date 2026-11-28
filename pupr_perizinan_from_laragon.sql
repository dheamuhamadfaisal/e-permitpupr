-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: pupr_perizinan
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `berita`
--

DROP TABLE IF EXISTS `berita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `berita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `konten` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('informasi_terkini','berita') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berita',
  `link_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `berita_penulis_id_foreign` (`penulis_id`),
  CONSTRAINT `berita_penulis_id_foreign` FOREIGN KEY (`penulis_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `berita`
--

LOCK TABLES `berita` WRITE;
/*!40000 ALTER TABLE `berita` DISABLE KEYS */;
INSERT INTO `berita` VALUES (2,'Banner',NULL,'Banner Item','informasi_terkini','https://vt.tiktok.com/ZSqXvPje2/','berita/2TERepc4t2IegniBkwfeZZnPHBg5dsnnW0hPv2Pd.jpg',2,'2026-09-15 02:31:51','2026-09-15 02:31:51'),(3,'Banner',NULL,'Banner Item','informasi_terkini','https://www.instagram.com/p/DciSzmVkZ50/?stkn=Z2RpbTMwb3h0bHI=','berita/dxBPISGxFfBXBjH8PLRJWcwAFI8ClKJG5dbvgsjo.jpg',2,'2026-09-15 02:33:16','2026-09-15 02:33:16'),(4,'Penanganan Luapan Air Jl. Cikuray, Pakuwon, Garut Kota','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiat...','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiatan ini dilakukan untuk mengatasi genangan air (air yang meluap ke jalan) akibat tersumbatnya saluran oleh sampah dan sedimen. Proses meliputi pembersihan lumpur dan pengangkatan material penyumbat agar aliran air kembali lancar. 🌊🧹 Terima kasih kepada warga sekitar atas dukungannya. Mari bersama jaga kebersihan saluran air dengan tidak membuang sampah sembarangan 🙌♻️','berita',NULL,'berita/vPH9xNNlRPoSMNGxTaFFTt5NQ4eE1JqdXI4PzfYQ.jpg',2,'2026-09-15 02:34:50','2026-09-15 02:34:50'),(5,'Pemkab garut dorong masyrakarat untuk memanfaatkan program subsidi','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiat...','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiatan ini dilakukan untuk mengatasi genangan air (air yang meluap ke jalan) akibat tersumbatnya saluran oleh sampah dan sedimen. Proses meliputi pembersihan lumpur dan pengangkatan material penyumbat agar aliran air kembali lancar. 🌊🧹 Terima kasih kepada warga sekitar atas dukungannya. Mari bersama jaga kebersihan saluran air dengan tidak membuang sampah sembarangan 🙌♻️','berita',NULL,'berita/7LymHFUVsmIx1AV0s1HUIRp0xxrsNrxt0AlNfIqF.jpg',2,'2026-09-15 02:48:25','2026-09-15 02:48:25'),(6,'Tsunami door prize perumahan subsidi di garut mulai dari 1 jutaan','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiat...','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiatan ini dilakukan untuk mengatasi genangan air (air yang meluap ke jalan) akibat tersumbatnya saluran oleh sampah dan sedimen. Proses meliputi pembersihan lumpur dan pengangkatan material penyumbat agar aliran air kembali lancar. 🌊🧹 Terima kasih kepada warga sekitar atas dukungannya. Mari bersama jaga kebersihan saluran air dengan tidak membuang sampah sembarangan 🙌♻️','berita',NULL,'berita/7D7k8jmLPyBbWVDr6nX3f2EUrdHdquYUJfXheOAb.jpg',2,'2026-09-15 02:49:07','2026-09-15 02:49:07'),(7,'DPD Dan KNPI bersihkan hutan kerkof','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiat...','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiatan ini dilakukan untuk mengatasi genangan air (air yang meluap ke jalan) akibat tersumbatnya saluran oleh sampah dan sedimen. Proses meliputi pembersihan lumpur dan pengangkatan material penyumbat agar aliran air kembali lancar. 🌊🧹 Terima kasih kepada warga sekitar atas dukungannya. Mari bersama jaga kebersihan saluran air dengan tidak membuang sampah sembarangan 🙌♻️','berita',NULL,'berita/uD7Rz6uXGoNDd7xlnaZbhDw03kflyS2pwPvmv4Re.jpg',2,'2026-09-15 02:49:48','2026-09-15 02:49:48'),(8,'Daftar jalan yang Akan di perbaiki pada tahun 2026','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiat...','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiatan ini dilakukan untuk mengatasi genangan air (air yang meluap ke jalan) akibat tersumbatnya saluran oleh sampah dan sedimen. Proses meliputi pembersihan lumpur dan pengangkatan material penyumbat agar aliran air kembali lancar. 🌊🧹 Terima kasih kepada warga sekitar atas dukungannya. Mari bersama jaga kebersihan saluran air dengan tidak membuang sampah sembarangan 🙌♻️','berita',NULL,'berita/OOdXNJwIv5rCHqZp16ObnldQ55BKe13fbiuewJxB.jpg',2,'2026-09-15 02:50:53','2026-09-15 02:50:53'),(10,'Berita hoax tentang covid','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiat...','Sampurasun Wargi! Dinas PUPR Garut melakukan normalisasi saluran drainase di Jalan Cikuray, Pakuwon, Garut Kota (seberang Kantor Pos Garut). Kegiatan ini dilakukan untuk mengatasi genangan air (air yang meluap ke jalan) akibat tersumbatnya saluran oleh sampah dan sedimen. Proses meliputi pembersihan lumpur dan pengangkatan material penyumbat agar aliran air kembali lancar. 🌊🧹 Terima kasih kepada warga sekitar atas dukungannya. Mari bersama jaga kebersihan saluran air dengan tidak membuang sampah sembarangan 🙌♻️','berita',NULL,'berita/FVW4EGDic7oGDsR7X2Wp3slhbk0u0gOV8XsSjZro.jpg',2,'2026-09-15 23:15:13','2026-10-21 23:47:14');
/*!40000 ALTER TABLE `berita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informasi_layanan`
--

DROP TABLE IF EXISTS `informasi_layanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `informasi_layanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `tentang` text COLLATE utf8mb4_unicode_ci,
  `alur` json DEFAULT NULL,
  `persyaratan` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `informasi_layanan_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informasi_layanan`
--

LOCK TABLES `informasi_layanan` WRITE;
/*!40000 ALTER TABLE `informasi_layanan` DISABLE KEYS */;
INSERT INTO `informasi_layanan` VALUES (1,'KRK','Keterangan Rencana Kota','Keterangan Rencana Kabupaten/Kota untuk rencana pemanfaatan ruang','Keterangan Rencana Kota (KRK) adalah dokumen informasi kesesuaian rencana tata ruang yang memuat garis sempadan, peruntukan lahan, dan koefisien tata bangunan di wilayah Kabupaten Garut.','[\"1. Pemohon mengajukan permohonan KRK secara online\", \"2. Validasi kelengkapan berkas oleh Bidang Tata Ruang\", \"3. Kunjungan lapangan & survey lokasi (kondisional)\", \"4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang\", \"5. Penerbitan Surat Keterangan Rencana Kota (KRK).\"]','[\"Foto KTP Pemohon (PDF/Gambar Jelas)\", \"Dokumen Sertifikat Tanah (PDF)\", \"Polygon Batas Lahan (SHP/KML/KMZ)\"]','2026-09-09 08:35:09','2026-09-15 02:30:22'),(2,'SITEPLAN','Site Plan','Pengesahan Tata Letak dan Perencanaan Lahan','Pengesahan Site Plan adalah persetujuan atas gambaran rancangan penataan tata letak bangunan dan fasilitas penunjang di atas lahan perencanaan di Kabupaten Garut.','[\"1. Pemohon mengajukan permohonan Pengesahan Siteplan online\", \"2. Validasi kelengkapan berkas oleh Bidang Tata Ruang\", \"3. Kunjungan lapangan & survey lokasi (WAJIB)\", \"4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang\", \"5. Penerbitan Surat Pengesahan Site Plan\"]','[\"NIB (Nomor Induk Berusaha)\", \"Dokumen KKPR & Surat KRK (Terbit)\", \"Dokumen kepemilikan lahan (SHM/AJB/SPH)\", \"Dokumen Lingkungan (Amdal/UKL UPL/SPPL)\", \"Rekomendasi Peil Banjir & Andalalin\", \"Rencana Gambar Site Plan format DWG\"]','2026-09-09 08:35:09','2026-09-09 08:35:09'),(3,'PKKPR','PKKPR','Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang untuk Kegiatan usaha','Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang (PKKPR) adalah persetujuan yang diberikan oleh pemerintah daerah kepada pelaku usaha atau masyarakat yang akan melakukan kegiatan pemanfaatan ruang. PKKPR memastikan bahwa kegiatan yang akan dilakukan sesuai dengan rencana tata ruang yang berlaku.','[\"1. Pemohon mengajukan permohonan PKKPR\", \"2. Verifikasi berkas dan dokumen oleh Bidang Tata Ruang\", \"3. Koordinasi dengan instansi terkait & kunjungan lapangan\", \"4. Rapat tim teknis & analisis tata ruang\", \"5. Penerbitan PKKPR\"]','[\"Fotokopi KTP pemohon\", \"Fotokopi NPWP\", \"Surat permohonan\", \"Proposal rencana kegiatan\", \"Peta lokasi\"]','2026-09-09 08:35:09','2026-09-09 08:35:09'),(4,'PEIL','Peil Banjir','Rekomendasi Evaluasi Bangunan untuk mengurangi resiko banjir','Peil Banjir adalah rekomendasi ketinggian elevasi bangunan yang diterbitkan untuk memastikan bangunan yang akan dibangun berada pada ketinggian yang aman dari risiko banjir. Layanan ini penting untuk perencanaan pembangunan di daerah rawan banjir.','[\"1. Pemohon mengajukan permohonan Peil Banjir\", \"2. Verifikasi berkas dan penentuan lokasi survey\", \"3. Survey elevasi tanah dan sistem drainase\", \"4. Analisis hidrologi dan penentuan peil banjir\", \"5. Penerbitan rekomendasi Peil Banjir\"]','[\"Fotokopi KTP pemohon\", \"Bukti kepemilikan tanah\", \"Peta lokasi rencana bangunan\", \"Gambar rencana tapak (site plan)\"]','2026-09-09 08:35:09','2026-09-09 08:35:09'),(5,'RUMIJA','Rumija','Izin Pemanfaatan Ruang Milik Jalan untuk berbagai keperluan','Izin Pemanfaatan Ruang Milik Jalan (Rumija) adalah izin yang diberikan untuk memanfaatkan bagian-bagian jalan seperti ruang manfaat jalan, ruang milik jalan, dan ruang pengawasan jalan untuk keperluan tertentu tanpa mengganggu fungsi utama jalan.','[\"1. Pemohon mengajukan permohonan izin Rumija\", \"2. Verifikasi persyaratan administrasi\", \"3. Survey lokasi jalan dan dampak lalu lintas\", \"4. Pembayaran retribusi (jika ada)\", \"5. Penerbitan izin Rumija\"]','[\"Surat permohonan resmi\", \"Identitas pemohon (KTP/NPWP)\", \"Gambar denah lokasi kegiatan\", \"Rencana teknis pemanfaatan\", \"Surat pernyataan sanggup memperbaiki kerusakan\"]','2026-09-09 08:35:09','2026-09-09 08:35:09'),(6,'PBG','PBG','Persetujuan Bangunan Gedung sebagai pengganti IMB','Persetujuan Bangunan Gedung (PBG) adalah perizinan yang diberikan kepada pemilik bangunan gedung untuk membangun baru, mengubah, memperluas, mengurangi, dan memelihara bangunan gedung sesuai dengan standar teknis bangunan gedung yang berlaku.','[\"1. Pemohon mengajukan dokumen rencana teknis\", \"2. Konsultasi perencanaan bangunan gedung\", \"3. Pemeriksaan pemenuhan standar teknis\", \"4. Penerbitan Sertifikat Laik Fungsi (SLF) awal\", \"5. Penerbitan PBG\"]','[\"Dokumen data pemohon dan data tanah\", \"Dokumen rencana arsitektur\", \"Dokumen rencana struktur\", \"Dokumen rencana utilitas (MEP)\", \"Dokumen lingkungan (jika dipersyaratkan)\"]','2026-09-09 08:35:09','2026-09-10 04:31:08'),(7,'SLF','SLF','Sertifikat Laik Fungsi untuk bangunan yang telah selesai dibangun','Sertifikat Laik Fungsi (SLF) adalah sertifikat yang diterbitkan oleh pemerintah daerah untuk menyatakan kelaikan fungsi suatu bangunan gedung sebelum dimanfaatkan. SLF memastikan bahwa bangunan aman, nyaman, andal, dan ramah lingkungan.','[\"1. Pemohon mengajukan permohonan SLF\", \"2. Pemeriksaan dokumen as-built drawing\", \"3. Inspeksi lapangan oleh tim pengawas\", \"4. Rapat pleno penilaian kelaikan fungsi\", \"5. Penerbitan Sertifikat Laik Fungsi\"]','[\"Surat permohonan SLF\", \"Dokumen PBG / IMB beserta lampirannya\", \"Gambar terbangun (as-built drawings)\", \"Laporan kelaikan fungsi dari pengawas/penguji independen\", \"Dokumen manajemen keselamatan bangunan\"]','2026-09-09 08:35:09','2026-09-09 08:35:09'),(8,'IRIGASI','Irigasi Teknis','Izin Pemanfaatan Air dan Jaringan Irigasi untuk kegiatan tertentu','Izin Pemanfaatan Air dan Jaringan Irigasi Teknis adalah perizinan yang mengatur penggunaan sumber daya air dan infrastruktur irigasi milik daerah agar tetap terjaga kelestariannya serta tidak mengganggu pasokan air untuk pertanian.','[\"1. Pemohon mengajukan permohonan izin irigasi\", \"2. Verifikasi berkas administrasi dan teknis\", \"3. Survey lapangan bersama dinas terkait\", \"4. Penilaian kelayakan teknis debit air\", \"5. Penerbitan izin pemanfaatan\"]','[\"Surat permohonan\", \"Fotokopi KTP\", \"Peta lokasi jaringan irigasi\", \"Rencana pemanfaatan air\", \"Rekomendasi dari kelompok tani (jika ada)\"]','2026-09-09 08:35:09','2026-09-10 04:33:08');
/*!40000 ALTER TABLE `informasi_layanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_perizinan`
--

DROP TABLE IF EXISTS `jenis_perizinan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_perizinan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Kode unik jenis perizinan, contoh: IMB, SLF, SKRK',
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama lengkap jenis perizinan',
  `deskripsi` text COLLATE utf8mb4_unicode_ci COMMENT 'Penjelasan singkat tentang jenis perizinan',
  `tentang` text COLLATE utf8mb4_unicode_ci COMMENT 'Deskripsi panjang tentang layanan untuk ditampilkan di halaman informasi publik',
  `persyaratan` json DEFAULT NULL COMMENT 'Daftar persyaratan dokumen dalam format JSON array',
  `alur` json DEFAULT NULL COMMENT 'Daftar langkah alur pelayanan dalam format JSON array of strings',
  `estimasi_waktu` smallint unsigned NOT NULL DEFAULT '14' COMMENT 'Estimasi waktu penyelesaian dalam hari kerja',
  `max_file_size_mb` int NOT NULL DEFAULT '5',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif' COMMENT 'Status: aktif = tersedia untuk pemohon, nonaktif = disembunyikan',
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jenis_perizinan_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_perizinan`
--

LOCK TABLES `jenis_perizinan` WRITE;
/*!40000 ALTER TABLE `jenis_perizinan` DISABLE KEYS */;
INSERT INTO `jenis_perizinan` VALUES (1,'KRK','Keterangan Rencana Kota','Keterangan Rencana Kabupaten/Kota untuk rencana pemanfaatan ruang','Keterangan Rencana Kota (KRK) adalah dokumen informasi kesesuaian rencana tata ruang yang memuat garis sempadan, peruntukan lahan, dan koefisien tata bangunan di wilayah Kabupaten Garut.','[{\"nama\": \"Foto KTP Pemohon\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Dokumen Sertifikat Tanah\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"10\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Polygon Batas Lahan\", \"allow_link\": \"1\", \"is_opsional\": \"0\", \"max_size_mb\": \"15\", \"allowed_types\": \"kml, shp, kmz\"}]','[\"1. Pemohon mengajukan permohonan KRK secara online\", \"2. Validasi kelengkapan berkas oleh Bidang Tata Ruang\", \"3. Kunjungan lapangan & survey lokasi (kondisional)\", \"4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang\", \"5. Penerbitan Surat Keterangan Rencana Kota (KRK)\"]',7,5,'aktif','logos/ocEl6u8S3SOvQNxByiLUtS3EGzS7aPnJ9I9ezdR7.png','2026-09-09 08:35:09','2026-10-19 20:05:03'),(2,'SITEPLAN','Site Plan','Pengesahan Tata Letak dan Perencanaan Lahan','Pengesahan Site Plan adalah persetujuan atas gambaran rancangan penataan tata letak bangunan dan fasilitas penunjang di atas lahan perencanaan di Kabupaten Garut.','[{\"nama\": \"NIB (Nomor Induk Berusaha)\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Dokumen KKPR\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Dokumen kepemilikan lahan (SHM/AJB/SPH)\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Dokumen Lingkungan (Amdal/UKL UPL/SPPL)\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Rekomendasi Peil Banjir\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Rencana Gambar Site Plan\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"30\", \"allowed_types\": \"dwg\"}, {\"nama\": \"Rekomendasi Andalalin\", \"allow_link\": \"1\", \"is_opsional\": \"0\", \"max_size_mb\": \"30\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Rekomendasi Irigasi Teknis (Apabila Berada Pada Area Irigasi)\", \"allow_link\": \"0\", \"is_opsional\": \"1\", \"max_size_mb\": \"10\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Rekomendasi Pemadam Kebakaran\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Surat Keterangan Desa Terkait Lokasi Penyediaan Lahan Pemakaman (Apabila Kegiatan Perumahan)\", \"allow_link\": \"0\", \"is_opsional\": \"1\", \"max_size_mb\": \"10\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Rekomendasi atau Surat Keterangan Pemanfaatan Bagian Jalan\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"10\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Surat Keterangan Lahan Tidak Produktif (Apabila Lokasi Berada Pada Peruntukan Lahan Kawasan Pertanian Lahan Kering RT/RW)\", \"allow_link\": \"0\", \"is_opsional\": \"1\", \"max_size_mb\": \"10\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Surat Rekomendasi atas Dikeluarkan dari Penetapan LSD dari Kementerian ATR/BPN (Apabila lokasi Berada Pada Area LSD)\", \"allow_link\": \"0\", \"is_opsional\": \"1\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Rekomendasi Lainnya Sesuai Dengan Kebutuhan\", \"allow_link\": \"0\", \"is_opsional\": \"1\", \"max_size_mb\": \"10\", \"allowed_types\": \"pdf\"}, {\"nama\": \"Surat KRK\", \"allow_link\": \"0\", \"is_opsional\": \"0\", \"max_size_mb\": \"5\", \"allowed_types\": \"pdf\"}]','[\"1. Pemohon mengajukan permohonan Pengesahan Siteplan online\", \"2. Validasi kelengkapan berkas oleh Bidang Tata Ruang\", \"3. Kunjungan lapangan & survey lokasi (WAJIB)\", \"4. Analisis kesesuaian tata ruang oleh Bidang Tata Ruang\", \"5. Penerbitan Surat Pengesahan Site Plan\"]',7,5,'aktif','logos/9MYwhprKhkmtFHP2yhMhh6SJYXI3y6YM6wnLmz7Q.png','2026-09-09 08:35:09','2026-10-29 06:53:32');
/*!40000 ALTER TABLE `jenis_perizinan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_08_10_144627_create_personal_access_tokens_table',1),(5,'2026_08_11_051122_create_roles_table',1),(6,'2026_08_11_051150_create_role_user_table',1),(7,'2026_08_11_054807_add_nik_and_phone_to_users_table',1),(8,'2026_08_11_074510_add_is_active_to_users_table',1),(9,'2026_08_11_082908_create_jenis_perizinan_table',1),(10,'2026_08_11_084316_create_permohonan_table',1),(11,'2026_08_11_084317_create_permohonan_histories_table',1),(12,'2026_08_11_085639_create_permohonan_dokumen_table',1),(13,'2026_08_11_090513_add_catatan_fields_to_permohonan_table',1),(14,'2026_08_11_092048_add_verifikator_fields_to_permohonan_table',1),(15,'2026_08_11_093305_create_notifications_table',1),(16,'2026_08_18_151000_add_form_fields_to_permohonan_table',1),(17,'2026_08_18_152000_create_berita_table',1),(18,'2026_08_18_170000_add_avatar_to_users_table',1),(19,'2026_08_18_171000_create_profil_dinas_table',1),(20,'2026_08_19_000000_update_permohonan_workflow_fields',1),(21,'2026_08_19_100250_update_status_enum_on_permohonan_table',1),(22,'2026_08_19_190837_add_batas_waktu_revisi_to_permohonan_table',1),(23,'2026_08_19_190843_add_batas_waktu_revisi_to_permohonan_table',1),(24,'2026_08_21_033932_add_link_url_to_berita_table',1),(25,'2026_08_26_130253_add_perusahaan_fields_to_permohonan_table',1),(26,'2026_08_26_165000_replace_nik_with_alamat_in_users_table',1),(27,'2026_08_28_101601_add_logo_to_jenis_perizinan_table',1),(28,'2026_08_29_113558_add_file_hasil_survey_to_permohonan',1),(29,'2026_08_29_175623_add_max_file_size_to_jenis_perizinan_table',1),(30,'2026_08_31_061309_update_persyaratan_format_on_jenis_perizinan_table',1),(31,'2026_09_07_190000_add_alur_tentang_to_jenis_perizinan_table',1),(32,'2026_09_08_054057_alter_jenis_dokumen_length_on_permohonan_dokumen_table',1),(33,'2026_09_09_144925_create_informasi_layanan_table',1),(34,'2026_09_20_120750_make_phone_nullable_in_users_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES ('01bef218-589a-4cce-87ef-f4b110dbe43d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',8,'{\"permohonan_id\":18,\"nomor_permohonan\":\"PM-2026-00008\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00008\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-19 00:37:29','2026-09-19 00:37:29'),('077a0875-bc30-403f-a5a5-f79b2d2f86a0','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":16,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-15 02:42:36','2026-09-15 02:42:36'),('08f69b13-5d6a-4c45-8667-801517e5c3de','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":27,\"nomor_permohonan\":\"PM-2026-00017\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00017\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-10-21 23:06:27','2026-10-21 23:06:27'),('090b1d30-a074-4fe8-b797-0d88057ae287','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":5,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 20:34:40','2026-09-09 20:34:40'),('0912cfbe-8864-49fa-a8dc-d3c7d0fa19ad','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":21,\"nomor_permohonan\":\"PM-2026-00011\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00011\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-05 06:34:06','2026-10-05 06:34:06'),('0c0fb3ac-5b32-41a2-ac4d-3cf19db0fb8e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":28,\"nomor_permohonan\":\"PM-2026-00018\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00018\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-10-21 23:08:48','2026-10-21 23:08:48'),('0d085736-3b50-4b0a-831b-9a90067b603f','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":19,\"nomor_permohonan\":\"PM-2026-00009\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00009\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-19 02:36:55','2026-09-19 02:36:55'),('0e3ad85a-2aaa-4161-bc51-9d2a219fa472','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":14,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 22:02:30','2026-09-12 22:02:30'),('0e3ccc00-7005-40dd-aa99-327402c5ff80','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":12,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 05:49:23','2026-09-12 05:49:23'),('0e686de9-fc43-471f-8a9a-978566e3881c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":2,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 10:05:46','2026-09-09 10:05:46'),('1006006a-2061-4a61-b271-0d9e703479b1','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":24,\"nomor_permohonan\":\"PM-2026-00014\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00014\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen. Permohonan Dikunci. Alasan: Tidak sesuai\"}',NULL,'2026-10-19 20:24:31','2026-10-19 20:24:31'),('1050168b-a2d8-4d5b-85a1-882f11e28356','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":6,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 20:38:12','2026-09-09 20:38:12'),('12048e7f-4e44-4782-acb0-4919efd359a3','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":22,\"nomor_permohonan\":\"PM-2026-00012\",\"status\":\"perlu_revisi\",\"title\":\"Perubahan Status Permohonan #PM-2026-00012\",\"message\":\"Status permohonan Anda kini: PERLU REVISI. Catatan: Permohonan dikembalikan untuk direvisi. Catatan: Gg\"}',NULL,'2026-10-11 06:02:06','2026-10-11 06:02:06'),('16eade28-d339-4509-bdc2-9f0eb42f2031','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":31,\"nomor_permohonan\":\"PM-2026-00021\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00021\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-10-29 06:58:15','2026-10-29 06:58:15'),('17bc7959-53ff-465b-9a69-0bedc3a529b7','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":13,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 07:20:44','2026-09-12 07:20:44'),('18116a90-4aef-4956-a10b-aa85d2d0c309','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":16,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-09-15 02:42:08','2026-09-15 02:42:08'),('18603924-7173-455e-989a-6ebec3ae908f','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":4,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 20:27:46','2026-09-09 20:27:46'),('1bfed967-739d-4aed-9e1b-d01db9f750f8','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":26,\"nomor_permohonan\":\"PM-2026-00016\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00016\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-19 20:21:49','2026-10-19 20:21:49'),('1c674dc2-b54b-42a2-b0e1-65e94d6bc93b','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":5,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 20:34:47','2026-09-09 20:34:47'),('1f31bcbd-dc1d-43bd-a2e0-70e9d06372cd','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":8,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-12 21:28:02','2026-09-12 21:28:02'),('2029b47e-7700-436f-a53e-5ee66e680b03','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":15,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-15 02:46:13','2026-09-15 02:46:13'),('2257c286-349b-4a3b-bea4-695f427f94f9','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":23,\"nomor_permohonan\":\"PM-2026-00013\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00013\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen. Permohonan Dikunci. Alasan: Op\"}',NULL,'2026-10-11 05:56:59','2026-10-11 05:56:59'),('22f9aa6f-9d86-4ba5-bb36-f97b6a979271','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":11,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-13 03:29:20','2026-09-13 03:29:20'),('242bcfb3-0391-48cf-bfec-b746eeb8cebe','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":26,\"nomor_permohonan\":\"PM-2026-00016\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00016\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-10-19 20:22:18','2026-10-19 20:22:18'),('24d09aa5-b5c0-437d-8f7b-deb58fc5aeb0','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":2,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen. Permohonan Dikunci. Alasan: Tidak Sesuai\"}',NULL,'2026-09-09 20:08:08','2026-09-09 20:08:08'),('251a5f7b-e69e-4aba-afe9-b0456c451b8b','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":31,\"nomor_permohonan\":\"PM-2026-00021\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00021\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-29 06:46:16','2026-10-29 06:46:16'),('25f53d1b-16ee-4cdc-aabd-6815cfcf7097','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":11,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-13 03:22:58','2026-09-13 03:22:58'),('27055709-0b82-4291-b20f-b19b00a452d7','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":17,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-17 23:27:46','2026-09-17 23:27:46'),('29417aa6-d532-43b6-80c8-f2cb7033936d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":23,\"nomor_permohonan\":\"PM-2026-00013\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00013\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-11 05:52:26','2026-10-11 05:52:26'),('2a971135-82b1-496f-ac26-4c95c0f9acc4','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":28,\"nomor_permohonan\":\"PM-2026-00018\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00018\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-21 23:07:58','2026-10-21 23:07:58'),('2aefc354-9774-4574-9f15-59342b86cf88','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":23,\"nomor_permohonan\":\"PM-2026-00013\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00013\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-11 05:52:24','2026-10-11 05:52:24'),('2de88c06-2a47-436e-b256-3db5f8a0a8bd','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":3,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 10:07:25','2026-09-09 10:07:25'),('2f75a552-837f-4e88-aa68-18474c17ac14','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":11,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-09-13 03:06:38','2026-09-13 03:06:38'),('32a164d1-8c48-4469-857d-10464c6224f7','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":26,\"nomor_permohonan\":\"PM-2026-00016\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00016\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-10-19 20:22:34','2026-10-19 20:22:34'),('33f60e1b-5477-4900-b917-31c843cf7ec6','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":4,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 20:27:48','2026-09-09 20:27:48'),('3656e9dd-355e-47e4-a179-bbe642efa75d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":22,\"nomor_permohonan\":\"PM-2026-00012\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00012\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-11 05:51:42','2026-10-11 05:51:42'),('3e02665c-4ea1-4bac-9cf4-09e849edf247','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":24,\"nomor_permohonan\":\"PM-2026-00014\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00014\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-19 20:09:17','2026-10-19 20:09:17'),('3fcb69ee-bd52-4341-a365-e2eb8ed793c2','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":6,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 20:38:15','2026-09-09 20:38:15'),('40325814-c065-417c-b9de-dcde9364f4de','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":25,\"nomor_permohonan\":\"PM-2026-00015\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00015\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-10-19 20:19:19','2026-10-19 20:19:19'),('418e52fd-5424-451f-b2f3-00d976a7384d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":2,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 10:05:44','2026-09-09 10:05:44'),('41eb46f2-2bea-4dc3-bd28-f947815a1abf','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":3,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen. Permohonan Dikunci. Alasan: T\"}',NULL,'2026-09-09 20:12:13','2026-09-09 20:12:13'),('43d1d5ff-f190-49b5-8f39-5f8a303002d8','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":25,\"nomor_permohonan\":\"PM-2026-00015\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00015\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-10-19 20:18:34','2026-10-19 20:18:34'),('444b1207-0b2c-427a-afae-67c77c38ca9c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":9,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 00:48:49','2026-09-12 00:48:49'),('4640306f-b7b8-49b2-99e4-15d3509d5788','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":9,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen Otomatis: Pemohon tidak melakukan perbaikan hingga batas waktu yang ditentukan habis.\"}',NULL,'2026-09-15 00:04:52','2026-09-15 00:04:52'),('474ac64e-d6dc-48ca-a569-f03c484e33b5','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":13,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 07:20:48','2026-09-12 07:20:48'),('4aedc012-1ec2-4892-81d5-1c6f013c5407','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":16,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-15 02:42:43','2026-09-15 02:42:43'),('4e19d04b-8ff3-475b-95be-130f2e94a01c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":11,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 05:16:25','2026-09-12 05:16:25'),('53d7055f-269c-4183-9372-c16c7b570951','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":11,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 05:16:12','2026-09-12 05:16:12'),('55644660-f08e-401c-bd70-04f130b0529d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":15,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-15 02:36:56','2026-09-15 02:36:56'),('5acaa3ae-45f2-4a16-be7c-8e9d98761b77','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":17,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-17 23:25:23','2026-09-17 23:25:23'),('5b7990f9-41e4-4366-8851-c6800a52eb36','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":31,\"nomor_permohonan\":\"PM-2026-00021\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00021\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-10-29 06:59:57','2026-10-29 06:59:57'),('5da67a89-b227-4477-97ef-5f676ceb608d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":13,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-09-12 07:21:31','2026-09-12 07:21:31'),('5f07124f-74c6-4b4a-845b-5376508425c4','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":26,\"nomor_permohonan\":\"PM-2026-00016\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00016\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-19 20:21:50','2026-10-19 20:21:50'),('5fa86235-1f51-4ab0-babf-6f2acbb2e6fb','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',8,'{\"permohonan_id\":18,\"nomor_permohonan\":\"PM-2026-00008\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00008\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-19 00:37:28','2026-09-19 00:37:28'),('63472126-edf6-4c59-9511-e8ee271fd5fd','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":21,\"nomor_permohonan\":\"PM-2026-00011\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00011\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-10-10 22:20:02','2026-10-10 22:20:02'),('67183d38-916e-4949-b886-1ecdf286f833','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":12,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 05:46:48','2026-09-12 05:46:48'),('68377745-b4c1-4c89-8818-8c1d7ee24c5b','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":3,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: Bagus\"}',NULL,'2026-09-09 20:11:47','2026-09-09 20:11:47'),('6938b306-1839-41c2-aee0-2a033efb7a13','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":1,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 09:18:59','2026-09-09 09:18:59'),('6cd23ecc-78ff-4ddc-991a-268bbef606e5','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":26,\"nomor_permohonan\":\"PM-2026-00016\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00016\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-10-19 20:23:10','2026-10-19 20:23:10'),('6f57a810-af7a-4afe-b3e9-a38632fa93cd','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":11,\"nomor_permohonan\":\"PM-2026-00004\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00004\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: Sesuai\"}',NULL,'2026-09-13 03:17:52','2026-09-13 03:17:52'),('706a7aee-a748-413e-b41f-3819b3ded2da','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":20,\"nomor_permohonan\":\"PM-2026-00010\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00010\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-20 06:36:03','2026-09-20 06:36:03'),('7287c658-a3df-4d97-b7cb-c7f06635944a','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":21,\"nomor_permohonan\":\"PM-2026-00011\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00011\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-10-10 22:16:24','2026-10-10 22:16:24'),('75c89339-6840-4e56-abc5-2000b558f2db','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":8,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-12 21:31:16','2026-09-12 21:31:16'),('764aabc3-5988-4cb2-bab1-cc1770c71473','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":28,\"nomor_permohonan\":\"PM-2026-00018\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00018\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-10-21 23:08:54','2026-10-21 23:08:54'),('76ab87ae-1fac-4e38-b817-a8d5773710dd','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":20,\"nomor_permohonan\":\"PM-2026-00010\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00010\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-09-20 06:33:35','2026-09-20 06:33:35'),('77a994f3-db9f-4c90-9235-41bf9d0c570b','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":8,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 00:18:41','2026-09-12 00:18:41'),('7a3cae43-cf55-4c0e-95d8-cd8ae8ed3022','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":14,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"perlu_revisi\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: PERLU REVISI. Catatan: Permohonan dikembalikan untuk direvisi. Catatan: Persyaratan tidak sesuai\"}',NULL,'2026-09-12 22:03:11','2026-09-12 22:03:11'),('7c90ecc5-e463-49d8-bf23-9fb94b65d245','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":6,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-09-09 20:50:25','2026-09-09 20:50:25'),('848d48b0-091f-444c-b3d3-6543f24f19a4','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":10,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 05:13:41','2026-09-12 05:13:41'),('855dfa0b-0ab5-40c2-b41f-7400c1611094','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":6,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-09 20:51:02','2026-09-09 20:51:02'),('8906e601-bb24-42f9-a046-13e41a9bc40e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":20,\"nomor_permohonan\":\"PM-2026-00010\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00010\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-20 06:41:37','2026-09-20 06:41:37'),('8b1d89eb-680f-400d-8d6a-ec93dd5e0e17','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":21,\"nomor_permohonan\":\"PM-2026-00011\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00011\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-10-10 22:13:51','2026-10-10 22:13:51'),('8b95e6c5-b52a-47ec-ae8a-ed387f80f31c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":25,\"nomor_permohonan\":\"PM-2026-00015\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00015\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: Bagus\"}',NULL,'2026-10-19 20:18:56','2026-10-19 20:18:56'),('8df10bb3-0608-46aa-846a-8d46b02fb011','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":13,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-12 07:35:40','2026-09-12 07:35:40'),('8fab34f9-8b06-4cd3-a24d-cbe242d5ff74','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":8,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 00:18:38','2026-09-12 00:18:38'),('93208f08-3ea7-4ae8-ae56-125917a53802','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":27,\"nomor_permohonan\":\"PM-2026-00017\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00017\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-21 23:05:22','2026-10-21 23:05:22'),('941c63cc-b661-4f10-8917-3d0076ffb635','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":17,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-09-17 23:26:51','2026-09-17 23:26:51'),('970df14a-d7d5-4a05-bd81-538e625a1a8d','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":24,\"nomor_permohonan\":\"PM-2026-00014\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00014\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-19 20:09:15','2026-10-19 20:09:15'),('982cb80f-2c5a-41d7-b8b6-c97409b23dea','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":1,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 09:18:58','2026-09-09 09:18:58'),('982dfe98-80d9-4f78-a999-642de43f269a','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":31,\"nomor_permohonan\":\"PM-2026-00021\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00021\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-10-29 06:59:40','2026-10-29 06:59:40'),('9a09e969-25f7-4ea1-8b7e-e2ef17e4a9af','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":13,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-12 07:28:23','2026-09-12 07:28:23'),('9cf52f7f-8894-47ee-b292-3e01c4d8c9f9','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":15,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-15 02:36:54','2026-09-15 02:36:54'),('9e3977e8-632c-4171-9105-541f290940dc','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":27,\"nomor_permohonan\":\"PM-2026-00017\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00017\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-21 23:05:23','2026-10-21 23:05:23'),('9f917ce6-43f0-4b31-a04d-014bd95eb550','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":5,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-09-09 20:51:51','2026-09-09 20:51:51'),('a0339349-3488-4d18-870d-059d395a27fd','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":21,\"nomor_permohonan\":\"PM-2026-00011\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00011\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-05 06:34:02','2026-10-05 06:34:02'),('a070adb2-c61b-4c18-a6c0-f3508e49a7dc','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":19,\"nomor_permohonan\":\"PM-2026-00009\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00009\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-19 02:36:53','2026-09-19 02:36:53'),('a7c8628f-ad38-422b-b039-1c5076255b71','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":5,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-09 20:53:43','2026-09-09 20:53:43'),('a935b5fd-67f3-40b5-813c-30442d7954a9','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":6,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-09 20:50:52','2026-09-09 20:50:52'),('a94528f9-6fdc-414a-b132-c7396d00878e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":28,\"nomor_permohonan\":\"PM-2026-00018\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00018\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-10-21 23:08:43','2026-10-21 23:08:43'),('ae35e431-475a-40c8-8cd6-30d9b42ffcaa','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":29,\"nomor_permohonan\":\"PM-2026-00019\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00019\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-21 23:45:38','2026-10-21 23:45:38'),('b067405f-b2ef-4e67-914f-04561523d7f5','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":28,\"nomor_permohonan\":\"PM-2026-00018\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00018\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-21 23:08:00','2026-10-21 23:08:00'),('b391a035-a039-43c7-b84f-fe368432f16c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":22,\"nomor_permohonan\":\"PM-2026-00012\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00012\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-11 05:51:41','2026-10-11 05:51:41'),('b4f77b65-e519-4931-8924-850a34103ffc','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":17,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-17 23:25:26','2026-09-17 23:25:26'),('ba4d2498-27ff-49b5-b785-51de52a522a6','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":9,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 00:48:46','2026-09-12 00:48:46'),('bb816ca8-e447-4c0e-a6b9-3a0af02a60ee','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',11,'{\"permohonan_id\":29,\"nomor_permohonan\":\"PM-2026-00019\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00019\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-21 23:45:45','2026-10-21 23:45:45'),('bc30aba1-7c9c-4ecb-9a0a-1e4f7b97bc08','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":19,\"nomor_permohonan\":\"PM-2026-00009\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00009\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-09-20 06:02:25','2026-09-20 06:02:25'),('bc67bcfe-9578-4240-a7e8-eb3efc01a6d7','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":30,\"nomor_permohonan\":\"PM-2026-00020\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00020\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-29 06:43:30','2026-10-29 06:43:30'),('c130744f-47a5-4db1-a58b-ec4b91e23f79','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":1,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen. Permohonan Dikunci. Alasan: Tidak Sesuai\"}',NULL,'2026-09-09 10:04:02','2026-09-09 10:04:02'),('c6b76726-4853-4b43-a535-803094a2439c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":9,\"nomor_permohonan\":\"PM-2026-00002\",\"status\":\"perlu_revisi\",\"title\":\"Perubahan Status Permohonan #PM-2026-00002\",\"message\":\"Status permohonan Anda kini: PERLU REVISI. Catatan: Permohonan dikembalikan untuk direvisi. Catatan: Bl\"}',NULL,'2026-09-12 21:57:32','2026-09-12 21:57:32'),('c8a37cc0-aa5e-406e-97a4-3e82f3c65ee2','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":16,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-15 02:39:20','2026-09-15 02:39:20'),('ca0e7c34-3361-48ae-ae64-a45f3f86fce9','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":10,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-12 05:13:30','2026-09-12 05:13:30'),('caa7d6fa-e0cd-4aae-bd41-b7df70e7d9eb','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":15,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"perlu_revisi\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: PERLU REVISI. Catatan: Permohonan dikembalikan untuk direvisi. Catatan: nnn\"}',NULL,'2026-09-15 02:41:31','2026-09-15 02:41:31'),('d1227c8c-7862-42fd-a995-f6efde4e4847','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":17,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: ggg\"}',NULL,'2026-09-17 23:27:08','2026-09-17 23:27:08'),('d4d40dc5-525d-4e22-a290-8289f22f655e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":22,\"nomor_permohonan\":\"PM-2026-00012\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00012\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen Otomatis: Pemohon tidak melakukan perbaikan hingga batas waktu yang ditentukan habis.\"}',NULL,'2026-10-18 20:48:51','2026-10-18 20:48:51'),('d75c1950-89d3-4f1d-b475-882e1d988b2a','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":25,\"nomor_permohonan\":\"PM-2026-00015\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00015\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-19 20:16:07','2026-10-19 20:16:07'),('d765d0f4-6826-4d87-8e3e-7bb0fced38d7','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":26,\"nomor_permohonan\":\"PM-2026-00016\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00016\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: Bagus\"}',NULL,'2026-10-19 20:22:30','2026-10-19 20:22:30'),('da3700b4-42be-445c-8599-d209fc0e5223','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":25,\"nomor_permohonan\":\"PM-2026-00015\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00015\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-10-19 20:19:10','2026-10-19 20:19:10'),('df19a846-9bfb-4f66-b87b-5aa411aae04e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":16,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: xx\"}',NULL,'2026-09-15 02:42:21','2026-09-15 02:42:21'),('dfaa1ed5-ca63-412e-ba12-cdd538990407','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":31,\"nomor_permohonan\":\"PM-2026-00021\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00021\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-29 06:46:19','2026-10-29 06:46:19'),('e015679c-cecf-45b1-a810-425e5f4be38e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":7,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-09 20:48:01','2026-09-09 20:48:01'),('e016aaf7-d5d0-4c67-849b-e144d291ea1b','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":10,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"ditolak_permanen\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DITOLAK PERMANEN. Catatan: Penolakan Permanen. Permohonan Dikunci. Alasan: Tidak Sesuai\"}',NULL,'2026-09-13 02:50:44','2026-09-13 02:50:44'),('e6e8a7a2-f585-4794-9d02-98354407f0b5','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":16,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-15 02:39:22','2026-09-15 02:39:22'),('e7334e2e-915d-4b3e-b2a6-c3c2049fa461','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":14,\"nomor_permohonan\":\"PM-2026-00006\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00006\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-12 22:02:32','2026-09-12 22:02:32'),('eafd60f9-eb93-4698-98a5-45a16968edc8','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":19,\"nomor_permohonan\":\"PM-2026-00009\",\"status\":\"siap_terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00009\",\"message\":\"Status permohonan Anda kini: SIAP TERBIT. Catatan: Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.\"}',NULL,'2026-09-20 06:02:29','2026-09-20 06:02:29'),('eb1778d0-a836-43be-a351-d91ca6fe9ff6','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',6,'{\"permohonan_id\":17,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-17 23:28:29','2026-09-17 23:28:29'),('ebfbd095-0d79-4a24-aaa1-0c3bec4e4d2e','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":30,\"nomor_permohonan\":\"PM-2026-00020\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00020\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-10-29 06:43:32','2026-10-29 06:43:32'),('ee14b981-341a-4435-a2c7-3e2c956817ef','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',12,'{\"permohonan_id\":31,\"nomor_permohonan\":\"PM-2026-00021\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00021\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: bagus\"}',NULL,'2026-10-29 06:59:24','2026-10-29 06:59:24'),('f1a9bf2b-5203-49e5-8c27-af94a5a97fa1','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":25,\"nomor_permohonan\":\"PM-2026-00015\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00015\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-10-19 20:16:03','2026-10-19 20:16:03'),('f267a786-777c-4d73-b135-2c3415059562','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":20,\"nomor_permohonan\":\"PM-2026-00010\",\"status\":\"diajukan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00010\",\"message\":\"Status permohonan Anda kini: DIAJUKAN. Catatan: Permohonan diajukan oleh pemohon.\"}',NULL,'2026-09-20 06:10:42','2026-09-20 06:10:42'),('f3c46aaf-3304-48cb-836d-1bc67defd82c','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":8,\"nomor_permohonan\":\"PM-2026-00001\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00001\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis\"}',NULL,'2026-09-12 21:22:05','2026-09-12 21:22:05'),('f3f82e20-3785-4019-ab87-49442a96c6a7','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":19,\"nomor_permohonan\":\"PM-2026-00009\",\"status\":\"terbit\",\"title\":\"Perubahan Status Permohonan #PM-2026-00009\",\"message\":\"Status permohonan Anda kini: TERBIT. Catatan: Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).\"}',NULL,'2026-09-20 06:02:37','2026-09-20 06:02:37'),('f56f8db4-c40f-4581-bd21-6aabb55a48af','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":7,\"nomor_permohonan\":\"PM-2026-00007\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00007\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 20:47:58','2026-09-09 20:47:58'),('f71f64e9-a20a-4f99-9d9a-c9239d131ff5','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":5,\"nomor_permohonan\":\"PM-2026-00005\",\"status\":\"dalam_analisis\",\"title\":\"Perubahan Status Permohonan #PM-2026-00005\",\"message\":\"Status permohonan Anda kini: DALAM ANALISIS. Catatan: Kunjungan lapangan selesai. Hasil: Bagus\"}',NULL,'2026-09-09 20:52:46','2026-09-09 20:52:46'),('fa47e18d-c687-4c2c-b436-68c61ff5e228','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":20,\"nomor_permohonan\":\"PM-2026-00010\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00010\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-20 06:10:40','2026-09-20 06:10:40'),('fc90f5a3-88c6-44e0-bf6b-1fc10feed20b','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":3,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"perlu_kunjungan_lapangan\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: PERLU KUNJUNGAN LAPANGAN. Catatan: Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan\"}',NULL,'2026-09-09 20:11:22','2026-09-09 20:11:22'),('ff32a76a-a83c-471c-ad4a-a813a766d63f','App\\Notifications\\PermohonanStatusNotification','App\\Models\\User',5,'{\"permohonan_id\":3,\"nomor_permohonan\":\"PM-2026-00003\",\"status\":\"draft\",\"title\":\"Perubahan Status Permohonan #PM-2026-00003\",\"message\":\"Status permohonan Anda kini: DRAFT. Catatan: Permohonan dibuat oleh pemohon.\"}',NULL,'2026-09-09 10:07:20','2026-09-09 10:07:20');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permohonan`
--

DROP TABLE IF EXISTS `permohonan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_permohonan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nomor permohonan unik, format: PM-YYYY-NNNNN',
  `user_id` bigint unsigned NOT NULL,
  `operator_id` bigint unsigned DEFAULT NULL,
  `petugas_id` bigint unsigned DEFAULT NULL,
  `verifikator_id` bigint unsigned DEFAULT NULL,
  `jenis_perizinan_id` bigint unsigned NOT NULL,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama Perusahaan pemohon',
  `nama_direktur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama Direktur / Penanggung Jawab',
  `no_hp_penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'No HP Penanggung Jawab',
  `krk_terkait_id` bigint unsigned DEFAULT NULL,
  `rencana_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Rencana kegiatan / pembangunan (KRK & Siteplan)',
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci COMMENT 'Alamat lokasi: KP, RT, RW, Desa, Kecamatan, Garut',
  `luas_area` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Luas area lokasi (m2)',
  `tanggal_pengajuan` date DEFAULT NULL COMMENT 'Diisi saat pemohon submit permohonan',
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `percobaan_revisi` tinyint NOT NULL DEFAULT '0',
  `batas_waktu_revisi` timestamp NULL DEFAULT NULL,
  `catatan_penolakan` text COLLATE utf8mb4_unicode_ci,
  `field_bermasalah` text COLLATE utf8mb4_unicode_ci,
  `keterangan` text COLLATE utf8mb4_unicode_ci COMMENT 'Keterangan atau catatan dari pemohon',
  `catatan_operator` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan hasil pemeriksaan administrasi oleh Operator',
  `catatan_teknis` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan pemeriksaan teknis oleh Petugas',
  `hasil_survey` text COLLATE utf8mb4_unicode_ci COMMENT 'Hasil survey lapangan oleh Petugas',
  `file_hasil_survey` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rekomendasi_petugas` text COLLATE utf8mb4_unicode_ci COMMENT 'Rekomendasi teknis oleh Petugas',
  `catatan_verifikator` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan atau alasan keputusan oleh Verifikator (Kabid/Kadis)',
  `file_surat_terbit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_keputusan` timestamp NULL DEFAULT NULL COMMENT 'Waktu keputusan verifikasi ditetapkan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permohonan_nomor_permohonan_unique` (`nomor_permohonan`),
  KEY `permohonan_user_id_foreign` (`user_id`),
  KEY `permohonan_jenis_perizinan_id_foreign` (`jenis_perizinan_id`),
  KEY `permohonan_operator_id_foreign` (`operator_id`),
  KEY `permohonan_petugas_id_foreign` (`petugas_id`),
  KEY `permohonan_verifikator_id_foreign` (`verifikator_id`),
  KEY `permohonan_krk_terkait_id_foreign` (`krk_terkait_id`),
  CONSTRAINT `permohonan_jenis_perizinan_id_foreign` FOREIGN KEY (`jenis_perizinan_id`) REFERENCES `jenis_perizinan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `permohonan_krk_terkait_id_foreign` FOREIGN KEY (`krk_terkait_id`) REFERENCES `permohonan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_operator_id_foreign` FOREIGN KEY (`operator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_verifikator_id_foreign` FOREIGN KEY (`verifikator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan`
--

LOCK TABLES `permohonan` WRITE;
/*!40000 ALTER TABLE `permohonan` DISABLE KEYS */;
INSERT INTO `permohonan` VALUES (19,'PM-2026-00009',5,NULL,3,NULL,1,NULL,NULL,NULL,NULL,'Pabrik','Bandung','90000','2026-09-19','terbit',0,NULL,NULL,NULL,NULL,NULL,'Analisis kesesuaian berkas disetujui.',NULL,NULL,NULL,NULL,'surat_terbit/Qggn831Ut2E4giYFQ9ueiC1m5v5u5NgkjbJ7RY48.pdf','2026-09-20 06:02:37','2026-09-19 02:36:53','2026-09-20 06:02:37'),(20,'PM-2026-00010',5,NULL,3,NULL,1,NULL,NULL,NULL,NULL,'Pabrik','Bali','90000','2026-09-20','terbit',0,NULL,NULL,NULL,NULL,NULL,'Analisis kesesuaian berkas disetujui.',NULL,NULL,NULL,NULL,'surat_terbit/bunkV2LZ6YN6uCtwXc7bqBNqjBBD0sJ7XVbnRngU.pdf','2026-09-20 06:41:37','2026-09-20 06:10:40','2026-09-20 06:41:37'),(21,'PM-2026-00011',5,NULL,3,NULL,1,NULL,NULL,NULL,NULL,'Gedung','Bandung','9000','2026-10-05','terbit',0,NULL,NULL,NULL,NULL,NULL,'Analisis kesesuaian berkas disetujui.',NULL,NULL,NULL,NULL,'surat_terbit/5VDHNQv2uHN47ajKFlqtV1i9f47bEjpmhSKTQg8D.pdf','2026-10-10 22:20:02','2026-10-05 06:34:00','2026-10-10 22:20:02'),(22,'PM-2026-00012',5,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,'Pabrik','Bandung','30000','2026-10-11','ditolak_permanen',1,'2026-10-13 06:02:06','Gg','[\"Polygon Batas Lahan\"]',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-18 20:48:48','2026-10-11 05:51:41','2026-10-18 20:48:48'),(23,'PM-2026-00013',5,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,'Bangunan','Tasikmalaya','60000','2026-10-11','ditolak_permanen',0,NULL,'Op','[\"Foto KTP Pemohon\"]',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-11 05:56:59','2026-10-11 05:52:24','2026-10-11 05:56:59'),(24,'PM-2026-00014',5,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,'Pabrik','Bandung','6000','2026-10-20','ditolak_permanen',0,NULL,'Tidak sesuai','[\"Polygon Batas Lahan\"]',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-19 20:24:31','2026-10-19 20:09:14','2026-10-19 20:24:31'),(25,'PM-2026-00015',5,NULL,3,NULL,2,'SUZUKI','Stefano','085693258',21,'Gedung','Bandung','990000','2026-10-20','terbit',0,NULL,NULL,NULL,NULL,NULL,'Analisis kesesuaian berkas disetujui.','Bagus','survey_files/IElQHdTiGQ6JqprlDA2kzCchOn8grOBgh39O0Vzf.pdf',NULL,NULL,'surat_terbit/1CNgZbNgyLC9ZlT4eL7WkTekGqpWcBvXggdy9sE6.pdf','2026-10-19 20:19:19','2026-10-19 20:16:01','2026-10-19 20:19:19'),(26,'PM-2026-00016',5,NULL,3,NULL,1,NULL,NULL,NULL,NULL,'Gedung','Bandung','6000','2026-10-20','terbit',0,NULL,NULL,NULL,NULL,NULL,'Analisis kesesuaian berkas disetujui.','Bagus','survey_files/uAxzcPtN2NlB0TqVPKb4rh6NpagygHUp1br0y0mm.pdf',NULL,NULL,'surat_terbit/DWj50WRiACdnNeoWHFah1M042YjuvEnU0gX4RHRs.pdf','2026-10-19 20:23:10','2026-10-19 20:21:49','2026-10-19 20:23:10'),(27,'PM-2026-00017',11,NULL,3,NULL,1,NULL,NULL,NULL,NULL,'xbxhx','xjxj','8968','2026-10-22','perlu_kunjungan_lapangan',0,NULL,NULL,NULL,'xjhx',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-21 23:05:21','2026-10-21 23:06:27'),(28,'PM-2026-00018',11,NULL,3,NULL,1,NULL,NULL,NULL,NULL,'bjxjx','Garut','4667','2026-10-22','terbit',0,NULL,NULL,NULL,'hzhz',NULL,'Analisis kesesuaian berkas disetujui.',NULL,NULL,NULL,NULL,'surat_terbit/5QdJyJV2Ruh9zBsLCCsAlkmiNK7e8DIVhnJUFrMN.pdf','2026-10-21 23:08:54','2026-10-21 23:07:58','2026-10-21 23:08:54'),(29,'PM-2026-00019',11,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,'vjj','gh','99','2026-10-22','diajukan',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-21 23:45:36','2026-10-21 23:45:45'),(30,'PM-2026-00020',12,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,'PABRIK','Garut','3000','2026-10-29','diajukan',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-29 06:43:28','2026-10-29 06:43:32'),(31,'PM-2026-00021',12,NULL,3,NULL,2,NULL,NULL,NULL,NULL,'Cafe','Garut','4000','2026-10-29','terbit',0,NULL,NULL,NULL,NULL,NULL,'Analisis kesesuaian berkas disetujui.','bagus',NULL,NULL,NULL,'surat_terbit/neQn01nlrNKj1PZUTNBxhec97O47pP01gW5lgiy4.pdf','2026-10-29 06:59:57','2026-10-29 06:46:16','2026-10-29 06:59:57');
/*!40000 ALTER TABLE `permohonan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permohonan_dokumen`
--

DROP TABLE IF EXISTS `permohonan_dokumen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan_dokumen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint unsigned NOT NULL,
  `jenis_dokumen` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama file asli dari pemohon',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Path file relatif di storage disk',
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'MIME type file, contoh: application/pdf',
  `ukuran` bigint unsigned NOT NULL COMMENT 'Ukuran file dalam bytes',
  `status_verifikasi` enum('pending','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'Status verifikasi: pending, diterima, ditolak',
  `catatan` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan dari operator terkait dokumen ini',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permohonan_dokumen_permohonan_id_foreign` (`permohonan_id`),
  CONSTRAINT `permohonan_dokumen_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=165 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_dokumen`
--

LOCK TABLES `permohonan_dokumen` WRITE;
/*!40000 ALTER TABLE `permohonan_dokumen` DISABLE KEYS */;
INSERT INTO `permohonan_dokumen` VALUES (109,19,'Foto KTP Pemohon','1698576618P7. Logika Percabangan 2.pdf','dokumen/19/7a375a34-24f6-46c7-bfd5-4808e4bb0a27.pdf','application/pdf',507129,'pending',NULL,'2026-09-19 02:36:54','2026-09-19 02:36:54'),(110,19,'Dokumen Sertifikat Tanah','1698576618P7. Logika Percabangan 2.pdf','dokumen/19/724b04d2-ba01-42c6-9e9c-10ffb4d22092.pdf','application/pdf',507129,'pending',NULL,'2026-09-19 02:36:54','2026-09-19 02:36:54'),(111,19,'Polygon Batas Lahan','contoh.kml','dokumen/19/9eaf0f6a-686c-4f4e-b73f-a61a6aa029a1.kml','text/xml',605,'pending',NULL,'2026-09-19 02:36:54','2026-09-19 02:36:54'),(112,19,'Polygon Batas Lahan','Link Google Drive','https://drive.google.com/drive/folders/1UMfKb06bMK648fj8Vq9QmXNbQn9xMZRW?usp=sharing','url',0,'pending',NULL,'2026-09-19 02:36:54','2026-09-19 02:36:54'),(113,20,'Foto KTP Pemohon','1698576618P7. Logika Percabangan 2.pdf','dokumen/20/40eeac34-3385-4f04-b3d2-a4090d97e1b8.pdf','application/pdf',507129,'pending',NULL,'2026-09-20 06:10:41','2026-09-20 06:10:41'),(114,20,'Dokumen Sertifikat Tanah','1698576618P7. Logika Percabangan 2.pdf','dokumen/20/f56c5901-1ca8-443d-8912-bb8dde72b24d.pdf','application/pdf',507129,'pending',NULL,'2026-09-20 06:10:42','2026-09-20 06:10:42'),(115,20,'Polygon Batas Lahan','contoh.kml','dokumen/20/86c07a76-6fcb-4aa2-8c45-5d58a0fa02f0.kml','text/xml',605,'pending',NULL,'2026-09-20 06:10:42','2026-09-20 06:10:42'),(116,20,'Polygon Batas Lahan','Link Google Drive','https://drive.google.com/drive/folders/1UMfKb06bMK648fj8Vq9QmXNbQn9xMZRW?usp=sharing','url',0,'pending',NULL,'2026-09-20 06:10:42','2026-09-20 06:10:42'),(117,21,'Foto KTP Pemohon','1698576618P7. Logika Percabangan 2.pdf','dokumen/21/99e2f0c8-b73b-452d-9e94-a491a0b5e7ab.pdf','application/pdf',507129,'pending',NULL,'2026-10-05 06:34:05','2026-10-05 06:34:05'),(118,21,'Dokumen Sertifikat Tanah','1698576618P7. Logika Percabangan 2.pdf','dokumen/21/60160b10-3c79-45b5-9bcb-8dcabd85b731.pdf','application/pdf',507129,'pending',NULL,'2026-10-05 06:34:05','2026-10-05 06:34:05'),(119,21,'Polygon Batas Lahan','contoh.kml','dokumen/21/ab13ae8b-b16a-4c12-b433-4d3b1fd0bd5e.kml','text/xml',605,'pending',NULL,'2026-10-05 06:34:05','2026-10-05 06:34:05'),(120,22,'Foto KTP Pemohon','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/22/c76c9013-cd90-4715-bed1-948afb8847e9.pdf','application/pdf',254398,'pending',NULL,'2026-10-11 05:51:41','2026-10-11 05:51:41'),(121,22,'Dokumen Sertifikat Tanah','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/22/fd485e22-91f2-4437-bd11-80a8b0d9486b.pdf','application/pdf',254398,'pending',NULL,'2026-10-11 05:51:41','2026-10-11 05:51:41'),(122,22,'Polygon Batas Lahan','contoh.kml','dokumen/22/8225046a-169a-4967-8c63-c8083660ce19.kml','text/xml',605,'pending',NULL,'2026-10-11 05:51:42','2026-10-11 05:51:42'),(123,23,'Polygon Batas Lahan','contoh.kml','dokumen/23/91fab409-6357-492f-919a-99b90ffa0613.kml','text/xml',605,'pending',NULL,'2026-10-11 05:52:25','2026-10-11 05:52:25'),(124,23,'Dokumen Sertifikat Tanah','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/23/019cbcca-711f-495f-b4e3-72515b28bc3f.pdf','application/pdf',254398,'pending',NULL,'2026-10-11 05:52:25','2026-10-11 05:52:25'),(125,23,'Foto KTP Pemohon','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/23/4df81865-cde2-4f8d-9411-3db222219c07.pdf','application/pdf',254398,'pending',NULL,'2026-10-11 05:52:25','2026-10-11 05:52:25'),(126,24,'Foto KTP Pemohon','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/24/937622f3-a670-4919-ae43-e729910e4b11.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:09:16','2026-10-19 20:09:16'),(127,24,'Dokumen Sertifikat Tanah','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/24/7ca02d6a-d367-4479-854b-f3e6861a34d4.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:09:16','2026-10-19 20:09:16'),(128,24,'Polygon Batas Lahan','contoh.kml','dokumen/24/dbfcf30d-afa1-4266-812a-a0a5e145f53d.kml','text/xml',605,'pending',NULL,'2026-10-19 20:09:16','2026-10-19 20:09:16'),(129,25,'NIB (Nomor Induk Berusaha)','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/25915440-64e9-4105-862c-dd8187a5ad3c.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:05','2026-10-19 20:16:05'),(130,25,'Dokumen KKPR','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/5e918f6d-6327-44bf-a8f8-25cf1d224da4.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:05','2026-10-19 20:16:05'),(131,25,'Dokumen kepemilikan lahan (SHM/AJB/SPH)','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/b2e9865f-dcd1-475c-864d-afd8ef2f7609.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:05','2026-10-19 20:16:05'),(132,25,'Dokumen Lingkungan (Amdal/UKL UPL/SPPL)','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/67c2b448-d054-484c-bd06-429752062c96.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:05','2026-10-19 20:16:05'),(133,25,'Rekomendasi Peil Banjir','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/d408ce19-0404-4425-83f5-042a0fa97fc8.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:06','2026-10-19 20:16:06'),(134,25,'Rekomendasi Andalalin','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/dcc70036-8c8c-400d-8d08-f3b61e021c0a.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:06','2026-10-19 20:16:06'),(135,25,'Rekomendasi Pemadam Kebakaran','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/50cf5ad9-a788-4052-8355-e4c68d9f443d.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:06','2026-10-19 20:16:06'),(136,25,'Rekomendasi atau Surat Keterangan Pemanfaatan Bagian Jalan','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/92b791ad-1789-48aa-ac3a-e1399321734d.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:06','2026-10-19 20:16:06'),(137,25,'Surat KRK','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/616cfa7d-1fc5-4383-b54c-83311dc6bbbc.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:07','2026-10-19 20:16:07'),(138,25,'r','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/25/bcc06d41-4d3a-4ad7-b2ff-ea985f2d99ea.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:16:07','2026-10-19 20:16:07'),(139,25,'Rencana Gambar Site Plan','Link Google Drive','https://drive.google.com/drive/folders/1UMfKb06bMK648fj8Vq9QmXNbQn9xMZRW?usp=sharing','url',0,'pending',NULL,'2026-10-19 20:16:07','2026-10-19 20:16:07'),(140,26,'Foto KTP Pemohon','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/26/7be1b41d-f4a0-46ee-bb6d-23a16029a779.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:21:50','2026-10-19 20:21:50'),(141,26,'Dokumen Sertifikat Tanah','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/26/dadfbe76-ec64-4d4b-8d51-50ecdde4e3e4.pdf','application/pdf',254398,'pending',NULL,'2026-10-19 20:21:50','2026-10-19 20:21:50'),(142,26,'Polygon Batas Lahan','contoh.kml','dokumen/26/8ccc9d26-4438-4642-a8a1-ba2ed151d8b5.kml','text/xml',605,'pending',NULL,'2026-10-19 20:21:50','2026-10-19 20:21:50'),(143,27,'Foto KTP Pemohon','PPT KP.pdf','dokumen/27/34bf34e1-ea2d-4531-afd8-9df78502d7b5.pdf','application/pdf',1605308,'pending',NULL,'2026-10-21 23:05:23','2026-10-21 23:05:23'),(144,27,'Dokumen Sertifikat Tanah','PPT KP.pdf','dokumen/27/38175a81-907d-4755-8515-91c1c7449389.pdf','application/pdf',1605308,'pending',NULL,'2026-10-21 23:05:23','2026-10-21 23:05:23'),(145,28,'Foto KTP Pemohon','PPT KP.pdf','dokumen/28/9ca555e6-c64b-4fd5-9d60-d4607a876ed6.pdf','application/pdf',1605308,'pending',NULL,'2026-10-21 23:07:59','2026-10-21 23:07:59'),(146,28,'Dokumen Sertifikat Tanah','PPT KP.pdf','dokumen/28/80bbc88f-473c-4e8a-875f-bdfe0c3eda2b.pdf','application/pdf',1605308,'pending',NULL,'2026-10-21 23:08:00','2026-10-21 23:08:00'),(147,28,'Polygon Batas Lahan','Link Google Drive','https://drive.google.com/file/d/1jy2qJyP6B-VKilzOKcXxnKPl-Xx9mT2Z/view?usp=drivesdk','url',0,'pending',NULL,'2026-10-21 23:08:00','2026-10-21 23:08:00'),(148,29,'Foto KTP Pemohon','PPT KP.pdf','dokumen/29/176acab3-e070-45e3-a1eb-464b3a0bae1b.pdf','application/pdf',1605308,'pending',NULL,'2026-10-21 23:45:41','2026-10-21 23:45:41'),(149,29,'Dokumen Sertifikat Tanah','PPT KP.pdf','dokumen/29/e917a9f1-b7f8-48ea-82f2-0718afdaaebc.pdf','application/pdf',1605308,'pending',NULL,'2026-10-21 23:45:44','2026-10-21 23:45:44'),(150,29,'Polygon Batas Lahan','Link Google Drive','https://vt.tiktok.com/ZSgfyho1R/','url',0,'pending',NULL,'2026-10-21 23:45:45','2026-10-21 23:45:45'),(151,30,'Polygon Batas Lahan','contoh.kml','dokumen/30/e923a516-8d0b-4dbf-a5e8-97296497beb6.kml','text/xml',605,'pending',NULL,'2026-10-29 06:43:31','2026-10-29 06:43:31'),(152,30,'Dokumen Sertifikat Tanah','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/30/26942fac-2d59-4175-ba69-af68939c7acd.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:43:31','2026-10-29 06:43:31'),(153,30,'Foto KTP Pemohon','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/30/23dc2949-541a-4d38-83dd-ae885ff2a565.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:43:31','2026-10-29 06:43:31'),(154,31,'NIB (Nomor Induk Berusaha)','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/98c7636e-9209-4182-a15e-12e5903b16e5.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:16','2026-10-29 06:46:16'),(155,31,'Dokumen KKPR','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/7f93307c-a75e-411f-a490-8bf24b9fdcfc.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:17','2026-10-29 06:46:17'),(156,31,'Dokumen kepemilikan lahan (SHM/AJB/SPH)','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/11f74aa2-1046-413b-a5db-180013fd5026.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:17','2026-10-29 06:46:17'),(157,31,'Dokumen Lingkungan (Amdal/UKL UPL/SPPL)','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/b83157f5-1c4d-4bdb-8f0a-1623c02fc29e.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:17','2026-10-29 06:46:17'),(158,31,'Rekomendasi Peil Banjir','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/9a6b8785-fc5b-4bae-9afd-7b7824ff1a0e.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:17','2026-10-29 06:46:17'),(159,31,'Rekomendasi Andalalin','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/98ca1237-fb5b-4318-9a36-78ec14eae7ee.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:18','2026-10-29 06:46:18'),(160,31,'Rekomendasi Pemadam Kebakaran','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/5c881ca5-c345-4dcd-821a-6492c386ced9.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:18','2026-10-29 06:46:18'),(161,31,'Rekomendasi atau Surat Keterangan Pemanfaatan Bagian Jalan','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/cc3cbdba-40c8-44f2-b138-89787939025d.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:18','2026-10-29 06:46:18'),(162,31,'Surat KRK','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/917db7dd-cb38-4f7f-bbf0-e8800656ab61.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:18','2026-10-29 06:46:18'),(163,31,'r','INSTRUMEN PENGUMPULAN DATA (1).pdf','dokumen/31/e1955158-834a-46a3-82d6-774a700e83c1.pdf','application/pdf',254398,'pending',NULL,'2026-10-29 06:46:19','2026-10-29 06:46:19'),(164,31,'Rencana Gambar Site Plan','Link Google Drive','https://s.id/capstone_inf26','url',0,'pending',NULL,'2026-10-29 06:46:19','2026-10-29 06:46:19');
/*!40000 ALTER TABLE `permohonan_dokumen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permohonan_histories`
--

DROP TABLE IF EXISTS `permohonan_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `status_lama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Status sebelum perubahan',
  `status_baru` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Status setelah perubahan',
  `catatan` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan atau alasan perubahan status',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `permohonan_histories_permohonan_id_foreign` (`permohonan_id`),
  KEY `permohonan_histories_user_id_foreign` (`user_id`),
  CONSTRAINT `permohonan_histories_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=127 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_histories`
--

LOCK TABLES `permohonan_histories` WRITE;
/*!40000 ALTER TABLE `permohonan_histories` DISABLE KEYS */;
INSERT INTO `permohonan_histories` VALUES (72,19,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-09-19 09:36:53'),(73,19,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-09-19 09:36:55'),(74,19,3,'diajukan','dalam_analisis','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis','2026-09-20 13:02:24'),(75,19,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-09-20 13:02:29'),(76,19,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-09-20 13:02:37'),(77,20,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-09-20 13:10:40'),(78,20,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-09-20 13:10:42'),(79,20,3,'diajukan','dalam_analisis','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis','2026-09-20 13:33:35'),(80,20,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-09-20 13:36:03'),(81,20,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-09-20 13:41:37'),(82,21,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-05 13:34:00'),(83,21,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-05 13:34:06'),(84,21,3,'diajukan','dalam_analisis','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis','2026-10-11 05:13:49'),(85,21,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-10-11 05:16:24'),(86,21,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-10-11 05:20:02'),(87,22,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-11 12:51:41'),(88,22,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-11 12:51:42'),(89,23,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-11 12:52:24'),(90,23,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-11 12:52:26'),(91,23,3,'diajukan','ditolak_permanen','Penolakan Permanen. Permohonan Dikunci. Alasan: Op','2026-10-11 12:56:59'),(92,22,3,'diajukan','perlu_revisi','Permohonan dikembalikan untuk direvisi. Catatan: Gg','2026-10-11 13:02:06'),(93,22,1,'perlu_revisi','ditolak_permanen','Penolakan Permanen Otomatis: Pemohon tidak melakukan perbaikan hingga batas waktu yang ditentukan habis.','2026-10-19 03:48:48'),(94,24,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-20 03:09:14'),(95,24,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-20 03:09:17'),(96,25,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-20 03:16:01'),(97,25,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-20 03:16:07'),(98,25,3,'diajukan','perlu_kunjungan_lapangan','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan','2026-10-20 03:18:34'),(99,25,3,'perlu_kunjungan_lapangan','dalam_analisis','Kunjungan lapangan selesai. Hasil: Bagus','2026-10-20 03:18:56'),(100,25,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-10-20 03:19:10'),(101,25,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-10-20 03:19:19'),(102,26,5,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-20 03:21:49'),(103,26,5,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-20 03:21:50'),(104,26,3,'diajukan','perlu_kunjungan_lapangan','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan','2026-10-20 03:22:18'),(105,26,3,'perlu_kunjungan_lapangan','dalam_analisis','Kunjungan lapangan selesai. Hasil: Bagus','2026-10-20 03:22:30'),(106,26,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-10-20 03:22:34'),(107,26,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-10-20 03:23:10'),(108,24,3,'diajukan','ditolak_permanen','Penolakan Permanen. Permohonan Dikunci. Alasan: Tidak sesuai','2026-10-20 03:24:31'),(109,27,11,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-22 06:05:21'),(110,27,11,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-22 06:05:23'),(111,27,3,'diajukan','perlu_kunjungan_lapangan','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan','2026-10-22 06:06:27'),(112,28,11,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-22 06:07:58'),(113,28,11,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-22 06:08:00'),(114,28,3,'diajukan','dalam_analisis','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: dalam_analisis','2026-10-22 06:08:43'),(115,28,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-10-22 06:08:48'),(116,28,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-10-22 06:08:54'),(117,29,11,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-22 06:45:36'),(118,29,11,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-22 06:45:45'),(119,30,12,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-29 13:43:28'),(120,30,12,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-29 13:43:32'),(121,31,12,NULL,'draft','Permohonan dibuat oleh pemohon.','2026-10-29 13:46:16'),(122,31,12,'draft','diajukan','Permohonan diajukan oleh pemohon.','2026-10-29 13:46:19'),(123,31,3,'diajukan','perlu_kunjungan_lapangan','Validasi kelengkapan berkas ACC oleh Bidang Tata Ruang. Status: perlu_kunjungan_lapangan','2026-10-29 13:58:15'),(124,31,3,'perlu_kunjungan_lapangan','dalam_analisis','Kunjungan lapangan selesai. Hasil: bagus','2026-10-29 13:59:24'),(125,31,3,'dalam_analisis','siap_terbit','Analisis kesesuaian berkas ACC. Menunggu penerbitan surat.','2026-10-29 13:59:40'),(126,31,3,'siap_terbit','terbit','Surat Resmi Perizinan berhasil diterbitkan (Status: TERBIT).','2026-10-29 13:59:57');
/*!40000 ALTER TABLE `permohonan_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=174 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (71,'App\\Models\\User',1,'auth-token','59d54a9002ba4e496b44ab1f7c73a46a99227ea6d4f8a649aed73fdaa7a75765','[\"*\"]','2026-09-15 02:26:11',NULL,'2026-09-15 00:55:12','2026-09-15 02:26:11'),(81,'App\\Models\\User',3,'auth-token','90d01bc8510d5707c694fe83f1bf26c5897cdf60db262fbb35e87c4aa4f10cd6','[\"*\"]','2026-09-15 03:24:20',NULL,'2026-09-15 03:17:55','2026-09-15 03:24:20'),(113,'App\\Models\\User',5,'auth-token','600cfcb55467fc68bdab8cc474f84ee641050df2ad6675dfd1ab041c6e7d309d','[\"*\"]','2026-09-21 06:59:04',NULL,'2026-09-21 06:59:00','2026-09-21 06:59:04'),(127,'App\\Models\\User',3,'auth-token','1c320c0302a1be3873ff8ca5bf26c6890c82aa3b60ed677b4372d375fd7ca388','[\"*\"]','2026-10-11 06:02:07',NULL,'2026-10-11 05:53:28','2026-10-11 06:02:07'),(128,'App\\Models\\User',11,'auth-token','a02306ecbf8ff81e73a9003ed058b793f2b5d05d78d2f8d6429f69eb688567d9','[\"*\"]','2026-10-18 20:48:59',NULL,'2026-10-18 20:48:53','2026-10-18 20:48:59'),(137,'App\\Models\\User',5,'auth-token','a6fe07b88fcbf46fc8aed23558a82298a8d32f4c0a4e10d53bd218f11e41d5d2','[\"*\"]','2026-10-19 06:29:02',NULL,'2026-10-19 06:28:59','2026-10-19 06:29:02'),(151,'App\\Models\\User',2,'auth-token','5551fd176d477854d79b955c1150859b4dca1a32ee192bc9c1c89c348138e0a4','[\"*\"]','2026-10-20 06:57:27',NULL,'2026-10-20 06:57:24','2026-10-20 06:57:27'),(157,'App\\Models\\User',11,'auth-token','003ca49613e3e098d7b40002fec1058331e2dc889fdc7b678c54c637ed4440ef','[\"*\"]','2026-10-21 23:26:21',NULL,'2026-10-21 23:09:19','2026-10-21 23:26:21'),(160,'App\\Models\\User',2,'auth-token','008f21c17d3d18afbf49347dd7b4f54e6fb7faf38e8a6d95eb2fc41a3ebc9a14','[\"*\"]','2026-10-21 23:47:15',NULL,'2026-10-21 23:46:49','2026-10-21 23:47:15'),(162,'App\\Models\\User',5,'auth-token','49c1525b193d902c9a7a242a1fbfd0dd7006f43f6e595021ae8015049f6207d3','[\"*\"]','2026-10-23 01:42:42',NULL,'2026-10-23 01:42:35','2026-10-23 01:42:42'),(163,'App\\Models\\User',5,'auth-token','f15452119f2e5bcc9f1c88ad77a3c050d469ca505933fe08a05412f9513010e7','[\"*\"]','2026-10-25 02:03:36',NULL,'2026-10-25 02:03:26','2026-10-25 02:03:36'),(167,'App\\Models\\User',12,'auth-token','62bd28ca947ab4c8f7bc2f60af9bea593bcc2adf00ce25e5904363d1a96ffd8f','[\"*\"]',NULL,NULL,'2026-10-29 06:20:13','2026-10-29 06:20:13'),(173,'App\\Models\\User',2,'auth-token','74172521b84faf4b097f80f29ecb9a1df12216d4b66caeab614110d145d92a12','[\"*\"]','2026-10-29 07:13:10',NULL,'2026-10-29 07:12:43','2026-10-29 07:13:10');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_dinas`
--

DROP TABLE IF EXISTS `profil_dinas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_dinas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_dinas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dinas PUPR Kabupaten Garut',
  `sub_nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dinas Pekerjaan Umum dan Penataan Ruang',
  `visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` json NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_dinas`
--

LOCK TABLES `profil_dinas` WRITE;
/*!40000 ALTER TABLE `profil_dinas` DISABLE KEYS */;
INSERT INTO `profil_dinas` VALUES (1,'Dinas PUPR Kabupaten Garut','Dinas Pekerjaan Umum dan Penataan Ruang','Terwujudnya Infrastruktur Pekerjaan Umum dan Penataan Ruang yang Berkualitas dalam Mendukung Kabupaten Garut Bermartabat, Nyaman dan Sejahtera','[\"Meningkatkan kualitas aparatur sipil negara yang profesional dan beretika.\", \"Meningkatkan tata kelola organisasi dalam perencanaan, pelaksanaan dan pengawasan yang terpadu dan tepat sasaran.\", \"Mewujudkan infrastruktur jalan, permukiman, sumber daya air, bangunan, yang berkualitas dan memadai dengan berbasis penataan ruang.\", \"Meningkatkan kualitas dan kuantitas sarana penunjang sumber daya manusia dan infrastruktur.\"]','Jl. Raya Samarang No.117, Sukagalih, Kec. Tarogong Kidul, Kabupaten Garut, Jawa Barat 44151','(0262) 233730','pupr@garutkab.go.id',NULL,'2026-09-09 08:42:09','2026-09-11 07:15:32');
/*!40000 ALTER TABLE `profil_dinas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_user_user_id_role_id_unique` (`user_id`,`role_id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (1,1,4,NULL,NULL),(2,2,2,NULL,NULL),(3,3,3,NULL,NULL),(4,4,1,NULL,NULL),(5,5,1,NULL,NULL),(11,11,1,NULL,NULL),(12,12,1,NULL,NULL);
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Pemohon','pemohon','Masyarakat yang mengajukan permohonan layanan.','2026-09-09 08:35:08','2026-09-09 08:35:08'),(2,'Operator','operator','Bagian Umum yang menangani administrasi dan disposisi permohonan.','2026-09-09 08:35:08','2026-09-09 08:35:08'),(3,'Petugas','petugas','Bagian Tata Ruang yang menangani pemeriksaan teknis, survey, analisis, dan penerbitan permohonan.','2026-09-09 08:35:08','2026-09-09 08:35:08'),(4,'Admin','admin','Staf IT Dinas yang mengelola sistem, user, master data, monitoring, dan laporan.','2026-09-09 08:35:08','2026-09-09 08:35:08');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Status aktif user: true = aktif, false = nonaktif',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Sistem','Jl. Pembangunan No.1',NULL,'081100000001',1,'admin@pupr.test','avatars/ysfGzfwZUeoefSyVtR8kJyeHkDGYIS36RbPr8R1f.jpg',NULL,'$2y$12$siQvtGu04SNSI3pxNUW0XuZjBV1LI/cNYJVsLAoVaBQm20VhA/e1S',NULL,'2026-09-09 08:35:09','2026-09-09 08:56:11'),(2,'Operator Umum','Jl. Pembangunan No.2',NULL,'081100000002',1,'operator@pupr.test',NULL,NULL,'$2y$12$0cqtC53hS5Hc2KkS6PTrGuaMvYM0JkvL71p6MqoHrPAMAQgw5rnVC',NULL,'2026-09-09 08:35:09','2026-10-29 07:13:10'),(3,'Petugas Tata Ruang','Jl. Pembangunan No.3',NULL,'081100000003',1,'petugas@pupr.test',NULL,NULL,'$2y$12$kuBz/6E8n/LytZoMD.O//ugnjGcknsS8kjebhbhUGTTNtsOc5xxQC',NULL,'2026-09-09 08:35:09','2026-09-09 08:35:09'),(4,'Pemohon Contoh','Jl. Pembangunan No.5',NULL,'081100000005',1,'pemohon@pupr.test',NULL,NULL,'$2y$12$taciUJW4DTnTBdOOtyB23.e5MPFBSSDBhvHnF1kTRAxmgnVMoZoTm',NULL,'2026-09-09 08:35:09','2026-09-09 08:35:09'),(5,'Mhmd Faisal','Garut','102340678902792549031','085794336414',1,'faisalmhmd411@gmail.com','avatars/2MIOf9cju1DERNT8q7cA4hRZtnSVGmGEXEDy1TW9.jpg',NULL,'$2y$12$1m8aIBBLqpova0Fq5X5B/u1rlNRPuzcIrmduTI66u3UL0AKTMNIS2',NULL,'2026-09-09 08:43:22','2026-10-10 21:24:47'),(11,'Muhammad Ramdani','Garut','111981238237421538605','085794336414',1,'zkram48@gmail.com',NULL,NULL,'$2y$12$G5bbK2XiIHSGdHsA9DIqfesHcJdW7nejC272r3atfxnany8LlDQAu',NULL,'2026-10-18 20:48:53','2026-10-18 21:10:23'),(12,'Dhea','Garut',NULL,'085794336414',1,'asepfaisal@gmail.com',NULL,NULL,'$2y$12$aXYkeoEWpOKjK1F5Sq8QNuiVoSvmKFO/4yxT5ridUAirE4siugZRO',NULL,'2026-10-29 06:20:13','2026-10-29 06:20:13');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-30  5:45:58
