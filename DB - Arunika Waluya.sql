-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.34-MariaDB-log - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for arunika_waluya
CREATE DATABASE IF NOT EXISTS `arunika_waluya` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;
USE `arunika_waluya`;

-- Dumping structure for table arunika_waluya.account
CREATE TABLE IF NOT EXISTS `account` (
  `id_account` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `password` char(64) NOT NULL,
  PRIMARY KEY (`id_account`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Dumping data for table arunika_waluya.account: ~1 rows (approximately)
INSERT INTO `account` (`id_account`, `name`, `password`) VALUES
	(1, 'Fauzan', '2a97516c354b68848cdbd8f54a226a0a55b21ed138e207ad6c5cbb9c00aa5aea'),
	(2, 'demo', '2a97516c354b68848cdbd8f54a226a0a55b21ed138e207ad6c5cbb9c00aa5aea');

-- Dumping structure for table arunika_waluya.examination
CREATE TABLE IF NOT EXISTS `examination` (
  `id_examination` int(11) NOT NULL AUTO_INCREMENT,
  `id_patient` int(11) NOT NULL,
  `id_account` int(11) NOT NULL,
  `main_symptom` text NOT NULL,
  `temperature` decimal(4,1) NOT NULL,
  `spo2` int(3) NOT NULL,
  `systolic_bp` int(3) NOT NULL,
  `diastolic_bp` int(3) NOT NULL,
  `heart_rate` int(3) NOT NULL,
  `respiratory_rate` int(3) NOT NULL,
  `comorbidities` text NOT NULL,
  `triage_category` enum('Red','Yellow','Green','Black') NOT NULL,
  `last_triage_category` enum('Red','Yellow','Green','Black') NOT NULL,
  `ai_prediction` text NOT NULL,
  `first_aid_recommendation` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Waiting',
  `is_active` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_examination`),
  KEY `id_patient` (`id_patient`),
  KEY `id_account` (`id_account`),
  CONSTRAINT `examination_ibfk_1` FOREIGN KEY (`id_patient`) REFERENCES `patient` (`id_patient`),
  CONSTRAINT `id_account` FOREIGN KEY (`id_account`) REFERENCES `account` (`id_account`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table arunika_waluya.examination: ~6 rows (approximately)
INSERT INTO `examination` (`id_examination`, `id_patient`, `id_account`, `main_symptom`, `temperature`, `spo2`, `systolic_bp`, `diastolic_bp`, `heart_rate`, `respiratory_rate`, `comorbidities`, `triage_category`, `last_triage_category`, `ai_prediction`, `first_aid_recommendation`, `status`, `is_active`, `created_at`) VALUES
	(63, 70, 1, 'Sesak napas', 36.8, 99, 120, 80, 78, 18, '-', 'Green', 'Green', 'Dari prediksi risiko henti jantung iminens sebelumnya, kondisi pasien kini memburuk drastis dengan SpO2 turun ke 73% dan RR melonjak ke 41 x/menit, mengindikasikan kegagalan total mekanisme kompensasi napas. Tekanan darah 193/132 mmHg dan nadi 160 bpm menunjukkan krisis hemodinamik akut yang memperburuk beban kerja jantung dan risiko gagal jantung mendadak.', '1. Segera lakukan intubasi endotrakeal atau pemasangan BVM dengan tekanan positif (CPAP/BiPAP) karena SpO2 73% tidak responsif terhadap oksigenasi sederhana.\n2. Pasang defibrillator dan monitor EKG segera untuk antisipasi aritmia fatal akibat hipoksia dan stres hemodinamik tinggi.\n3. Ambil sampel ABG, elektrolit, dan kultur darah, serta siapkan akses IV kedua untuk pemberian vasodilator atau sedasi jika diperlukan.', 'Proses', 1, '2026-11-27 10:21:31'),
	(64, 71, 1, '-', 41.5, 65, 200, 135, 180, 42, '-', 'Red', 'Red', 'Dari dugaan distress respirasi berat atau syok sepsis sebelumnya, kondisi pasien kini MEMBURUK drastis menjadi kritis. SpO2 anjlok ke 75% (hipoksemia berat), RR melonjak ke 40, dan muncul hipertensi krisis (194/133 mmHg) disertai demam tinggi 40.4°C, mengindikasikan kegagalan kompensasi tubuh dan risiko iminens gagal napas serta kerusakan organ multi-sistem.', '1. Segera pasang High Flow Nasal Cannula (HFNC) atau Non-Rebreather Mask dengan O2 15 Lpm; jika tidak membaik dalam 1-2 menit, siapkan intubasi darurat.\n2. Pasang akses IV besar (16-18G) dan ambil sampel darah lengkap, gas darah arteri (ABG), serta kultur darah segera.\n3. Monitor EKG kontinu dan siapkan alat resusitasi (Ambu bag, suction) di sisi pasien karena risiko henti jantung tinggi.', 'Waiting', 1, '2026-11-27 13:01:13'),
	(65, 72, 1, 'Sesak napas', 39.0, 89, 130, 120, 135, 30, 'Jantung', 'Red', 'Red', 'Dugaan utama adalah gagal jantung akut atau syok kardiogenik dengan komplikasi hipoksia berat. SpO2 89% mengindikasikan hipoksemia kritis yang mengancam jiwa, sementara takikardia (135 bpm) dan takipnea (30 x/menit) menunjukkan kompensasi tubuh terhadap penurunan curah jantung dan distres respirasi pada pasien dengan riwayat komorbid jantung.', '1. Berikan oksigenasi segera dengan masker non-rebreather atau CPAP/BiPAP untuk meningkatkan saturasi oksigen.\n2. Posisikan pasien dalam posisi semi-Fowler (duduk tegak) untuk mengurangi beban kerja jantung dan memudahkan bernapas.\n3. Pasang akses intravena (IV) dan siapkan monitor EKG serta obat-obatan darurat (seperti diuretik atau vasodilator) sesuai protokol UGD.', 'Waiting', 1, '2026-11-27 13:04:51'),
	(66, 73, 1, 'Batuk Ringan', 36.8, 96, 115, 83, 78, 18, '-', 'Green', 'Green', 'Dugaan infeksi saluran napas atas ringan (common cold) atau bronkitis akut. Semua parameter tanda vital (TTV) berada dalam batas normal dan stabil, menunjukkan tidak ada tanda-tanda distress pernapasan, hipoksia, atau syok.', '1. Anjurkan pasien untuk banyak minum air putih hangat untuk membantu mengencerkan dahak.\n2. Berikan istirahat yang cukup dan pantau perkembangan gejala selama 24-48 jam ke depan.\n3. Jika muncul demam tinggi (>38.5°C), sesak napas, atau nyeri dada, segera kembali ke UGD.', 'Waiting', 1, '2026-11-27 13:06:04'),
	(67, 74, 1, '-', 32.0, 0, 0, 0, 0, 0, '-', 'Black', 'Black', 'Pasien dalam kondisi henti jantung (cardiac arrest) dan henti napas (respiratory arrest) yang ditandai dengan hilangnya tanda vital (nadi, tekanan darah, dan frekuensi napas 0) serta SpO2 0%. Kondisi ini mengindikasikan kematian klinis atau kegagalan total sistem kardiovaskular dan respirasi.', '1. Deklarasikan kematian klinis atau segera lakukan RJP (Resusitasi Jantung Paru) jika protokol unit memungkinkan upaya resusitasi.\n2. Pastikan jalur napas terbuka dan berikan ventilasi dengan BVM (Bag-Valve Mask) jika tersedia.\n3. Hubungi tim resusitasi atau dokter penanggung jawab untuk konfirmasi status dan tindakan lanjutan.', 'Waiting', 0, '2026-11-27 13:07:07'),
	(71, 78, 1, 'Batuk ringan', 36.8, 99, 120, 80, 78, 18, '-', 'Green', 'Green', 'Dari dugaan infeksi saluran pernapasan akut sebelumnya, kondisi pasien kini memburuk drastis menjadi syok sepsis dan gagal napas akut. SpO2 anjlok ke 75% (hipoksemia berat), disertai takikardia ekstrem (155 bpm), hipertensi krisis (196/132 mmHg), dan demam tinggi (40.5°C), yang mengindikasikan kegagalan kompensasi tubuh dan ancaman kematian iminens.', '1. Segera pasang High Flow Nasal Cannula (HFNC) atau NIV (CPAP/BiPAP) dengan FiO2 100% untuk koreksi hipoksemia berat.\n2. Pasang jalur IV besar (16-18G) dan berikan cairan kristaloid bolus cepat sambil menyiapkan vasopresor jika tekanan darah turun.\n3. Siapkan alat intubasi dan lakukan intubasi endotrakeal segera jika status kesadaran menurun atau gagal napas tidak membaik dengan NIV.\n4. Berikan antipiretik IV (misal: paracetamol IV) dan antibiotik spektrum luas segera sesuai protokol sepsis.', 'Selesai', 0, '2026-11-29 08:22:02');

-- Dumping structure for table arunika_waluya.gender
CREATE TABLE IF NOT EXISTS `gender` (
  `id_gender` int(10) NOT NULL AUTO_INCREMENT,
  `gender` varchar(15) NOT NULL,
  PRIMARY KEY (`id_gender`),
  KEY `id_gender` (`id_gender`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table arunika_waluya.gender: ~2 rows (approximately)
INSERT INTO `gender` (`id_gender`, `gender`) VALUES
	(1, 'Laki-laki'),
	(2, 'Perempuan');

-- Dumping structure for table arunika_waluya.log
CREATE TABLE IF NOT EXISTS `log` (
  `id_patient` int(11) NOT NULL,
  `temperature` decimal(4,1) NOT NULL,
  `spo2` int(3) NOT NULL,
  `systolic_bp` int(3) NOT NULL,
  `diastolic_bp` int(3) NOT NULL,
  `heart_rate` int(3) NOT NULL,
  `respiratory_rate` int(3) NOT NULL,
  `triage_category` enum('Red','Yellow','Green','Black') NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table arunika_waluya.log: ~133 rows (approximately)
INSERT INTO `log` (`id_patient`, `temperature`, `spo2`, `systolic_bp`, `diastolic_bp`, `heart_rate`, `respiratory_rate`, `triage_category`, `time`) VALUES
	(70, 39.2, 85, 120, 80, 110, 24, 'Red', '2026-11-27 03:21:31'),
	(70, 37.4, 97, 120, 80, 78, 18, 'Green', '2026-11-27 03:21:57'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:22:01'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:22:05'),
	(70, 39.6, 78, 176, 122, 134, 39, 'Red', '2026-11-27 03:46:52'),
	(70, 39.6, 78, 176, 122, 134, 39, 'Red', '2026-11-27 03:46:53'),
	(70, 41.5, 65, 200, 135, 174, 42, 'Red', '2026-11-27 03:46:56'),
	(70, 39.7, 77, 164, 111, 138, 24, 'Red', '2026-11-27 03:50:53'),
	(70, 38.2, 87, 134, 91, 108, 18, 'Red', '2026-11-27 03:50:57'),
	(70, 36.8, 97, 120, 80, 78, 18, 'Green', '2026-11-27 03:51:01'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:51:06'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:51:11'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:51:15'),
	(70, 39.6, 78, 176, 122, 134, 39, 'Red', '2026-11-27 03:51:22'),
	(70, 39.6, 78, 176, 122, 134, 39, 'Red', '2026-11-27 03:51:22'),
	(70, 37.8, 90, 140, 98, 98, 21, 'Yellow', '2026-11-27 03:51:37'),
	(70, 40.0, 73, 184, 132, 142, 39, 'Red', '2026-11-27 03:51:45'),
	(70, 40.0, 73, 184, 132, 142, 39, 'Red', '2026-11-27 03:51:45'),
	(70, 38.2, 85, 148, 108, 110, 27, 'Red', '2026-11-27 03:53:58'),
	(70, 38.0, 92, 146, 96, 113, 21, 'Yellow', '2026-11-27 03:54:02'),
	(70, 40.8, 70, 200, 135, 163, 42, 'Red', '2026-11-27 03:54:09'),
	(70, 40.8, 70, 200, 135, 163, 42, 'Red', '2026-11-27 03:54:10'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 03:54:13'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 03:54:17'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 03:54:34'),
	(70, 39.7, 77, 164, 111, 144, 24, 'Red', '2026-11-27 03:59:16'),
	(70, 38.2, 87, 134, 91, 114, 18, 'Red', '2026-11-27 03:59:21'),
	(70, 36.8, 97, 120, 80, 84, 18, 'Green', '2026-11-27 03:59:25'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:59:29'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:59:33'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 03:59:37'),
	(70, 39.6, 78, 176, 122, 134, 39, 'Red', '2026-11-27 03:59:43'),
	(70, 40.0, 75, 184, 128, 142, 42, 'Red', '2026-11-27 03:59:44'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 03:59:48'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 03:59:52'),
	(70, 38.5, 85, 145, 95, 120, 22, 'Red', '2026-11-27 05:41:49'),
	(70, 37.9, 92, 143, 96, 108, 21, 'Yellow', '2026-11-27 05:41:53'),
	(70, 40.8, 70, 200, 135, 168, 42, 'Red', '2026-11-27 05:42:02'),
	(70, 40.8, 70, 200, 135, 168, 42, 'Red', '2026-11-27 05:42:03'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 05:42:06'),
	(70, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-27 05:42:10'),
	(70, 39.7, 77, 164, 111, 144, 24, 'Red', '2026-11-27 05:42:19'),
	(70, 38.2, 87, 134, 91, 114, 18, 'Red', '2026-11-27 05:42:23'),
	(70, 36.8, 97, 120, 80, 84, 18, 'Green', '2026-11-27 05:42:27'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:31'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:35'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:39'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:44'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:49'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:54'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:42:59'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:04'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:09'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:14'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:19'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:24'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:29'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:34'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:43:39'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:45:59'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:50:59'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 05:55:59'),
	(71, 36.0, 99, 120, 80, 110, 40, 'Red', '2026-11-27 06:01:13'),
	(71, 36.8, 99, 120, 80, 78, 22, 'Yellow', '2026-11-27 06:01:32'),
	(70, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-27 06:01:42'),
	(71, 36.8, 99, 120, 80, 78, 19, 'Green', '2026-11-27 06:02:00'),
	(71, 38.1, 93, 142, 94, 110, 23, 'Yellow', '2026-11-27 06:02:10'),
	(71, 38.1, 92, 146, 93, 113, 22, 'Yellow', '2026-11-27 06:02:14'),
	(71, 38.0, 91, 145, 97, 107, 23, 'Yellow', '2026-11-27 06:02:18'),
	(72, 39.0, 89, 130, 120, 135, 30, 'Red', '2026-11-27 06:04:51'),
	(73, 36.8, 96, 115, 83, 78, 18, 'Green', '2026-11-27 06:06:04'),
	(74, 32.0, 0, 0, 0, 0, 0, 'Black', '2026-11-27 06:07:07'),
	(71, 40.8, 70, 200, 135, 163, 42, 'Red', '2026-11-28 06:34:09'),
	(71, 41.2, 67, 200, 135, 171, 42, 'Red', '2026-11-28 06:34:10'),
	(71, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-28 06:34:14'),
	(71, 39.7, 77, 164, 111, 144, 30, 'Red', '2026-11-28 06:34:22'),
	(71, 38.2, 87, 145, 95, 114, 22, 'Red', '2026-11-28 06:34:26'),
	(71, 38.1, 92, 147, 94, 108, 21, 'Yellow', '2026-11-28 06:34:30'),
	(71, 38.0, 92, 146, 93, 109, 22, 'Yellow', '2026-11-28 06:34:34'),
	(71, 38.1, 91, 146, 95, 108, 22, 'Yellow', '2026-11-28 06:34:38'),
	(71, 38.0, 93, 146, 96, 109, 22, 'Yellow', '2026-11-28 06:34:42'),
	(71, 38.0, 91, 147, 94, 112, 22, 'Yellow', '2026-11-28 06:34:47'),
	(71, 37.9, 93, 145, 95, 112, 22, 'Yellow', '2026-11-28 06:34:52'),
	(71, 38.0, 91, 144, 94, 110, 23, 'Yellow', '2026-11-28 06:34:57'),
	(71, 37.9, 92, 145, 93, 107, 22, 'Yellow', '2026-11-28 06:35:02'),
	(71, 38.0, 92, 147, 96, 112, 22, 'Yellow', '2026-11-28 06:35:07'),
	(71, 38.0, 92, 144, 94, 112, 21, 'Yellow', '2026-11-28 06:35:12'),
	(71, 38.0, 92, 145, 95, 112, 23, 'Yellow', '2026-11-28 06:35:17'),
	(71, 37.9, 92, 148, 95, 110, 22, 'Yellow', '2026-11-28 06:35:22'),
	(71, 38.0, 92, 146, 96, 110, 22, 'Yellow', '2026-11-28 06:35:27'),
	(71, 37.9, 92, 142, 96, 109, 23, 'Yellow', '2026-11-28 06:35:32'),
	(71, 38.0, 93, 147, 93, 110, 23, 'Yellow', '2026-11-28 06:35:37'),
	(71, 38.1, 93, 143, 96, 110, 21, 'Yellow', '2026-11-28 06:35:42'),
	(71, 38.0, 91, 147, 96, 111, 23, 'Yellow', '2026-11-28 06:35:47'),
	(71, 38.0, 91, 146, 96, 112, 21, 'Yellow', '2026-11-28 06:35:52'),
	(71, 38.0, 92, 144, 96, 112, 21, 'Yellow', '2026-11-28 06:35:57'),
	(71, 38.1, 93, 147, 94, 111, 22, 'Yellow', '2026-11-28 06:36:02'),
	(71, 38.0, 91, 143, 95, 112, 23, 'Yellow', '2026-11-28 06:36:07'),
	(71, 38.0, 92, 142, 95, 108, 22, 'Yellow', '2026-11-28 06:38:25'),
	(71, 38.0, 91, 147, 94, 112, 22, 'Yellow', '2026-11-28 06:43:25'),
	(71, 38.0, 93, 146, 97, 110, 22, 'Yellow', '2026-11-28 06:45:36'),
	(78, 38.0, 93, 125, 79, 120, 25, 'Yellow', '2026-11-29 01:22:02'),
	(78, 38.0, 93, 125, 79, 120, 25, 'Red', '2026-11-29 01:22:40'),
	(78, 36.8, 99, 120, 80, 84, 18, 'Green', '2026-11-29 01:22:57'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:23:01'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:23:05'),
	(78, 38.0, 93, 145, 94, 107, 23, 'Yellow', '2026-11-29 01:23:11'),
	(78, 37.9, 91, 148, 94, 111, 22, 'Yellow', '2026-11-29 01:23:16'),
	(78, 38.0, 92, 144, 94, 111, 21, 'Yellow', '2026-11-29 01:23:21'),
	(78, 37.9, 93, 147, 97, 112, 22, 'Yellow', '2026-11-29 01:23:26'),
	(78, 37.9, 91, 144, 96, 108, 22, 'Yellow', '2026-11-29 01:23:31'),
	(78, 38.0, 93, 145, 96, 112, 22, 'Yellow', '2026-11-29 01:23:36'),
	(78, 38.0, 91, 142, 94, 108, 22, 'Yellow', '2026-11-29 01:23:41'),
	(78, 38.0, 92, 147, 95, 113, 23, 'Yellow', '2026-11-29 01:23:46'),
	(78, 38.0, 92, 145, 94, 112, 22, 'Yellow', '2026-11-29 01:23:50'),
	(78, 38.1, 93, 148, 96, 107, 22, 'Yellow', '2026-11-29 01:23:54'),
	(78, 40.9, 72, 200, 135, 163, 42, 'Red', '2026-11-29 01:24:01'),
	(78, 41.3, 69, 200, 135, 171, 42, 'Red', '2026-11-29 01:24:02'),
	(78, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-29 01:24:06'),
	(78, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-29 01:24:10'),
	(78, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-29 01:24:14'),
	(78, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-29 01:24:18'),
	(78, 39.7, 77, 164, 111, 144, 24, 'Red', '2026-11-29 01:24:44'),
	(78, 38.2, 87, 134, 91, 114, 18, 'Red', '2026-11-29 01:24:48'),
	(78, 36.8, 97, 120, 80, 84, 18, 'Green', '2026-11-29 01:24:52'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:24:56'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:25:00'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:25:04'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:25:08'),
	(78, 36.8, 99, 120, 80, 78, 18, 'Green', '2026-11-29 01:25:12'),
	(71, 40.8, 72, 200, 135, 166, 42, 'Red', '2026-11-29 01:25:57'),
	(71, 41.2, 69, 200, 135, 174, 42, 'Red', '2026-11-29 01:25:58'),
	(71, 41.5, 65, 200, 135, 180, 42, 'Red', '2026-11-29 01:26:02');

-- Dumping structure for table arunika_waluya.patient
CREATE TABLE IF NOT EXISTS `patient` (
  `id_patient` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `id_gender` int(10) NOT NULL,
  PRIMARY KEY (`id_patient`),
  KEY `id_gender` (`id_gender`),
  CONSTRAINT `patient_ibfk_1` FOREIGN KEY (`id_gender`) REFERENCES `gender` (`id_gender`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table arunika_waluya.patient: ~6 rows (approximately)
INSERT INTO `patient` (`id_patient`, `name`, `age`, `id_gender`) VALUES
	(70, 'Budi Santoso', 45, 1),
	(71, 'Reza Auditore', 23, 1),
	(72, 'Alok Chou', 35, 1),
	(73, 'Ladusing Desh', 32, 1),
	(74, 'Kojodok WasWas', 22, 1),
	(78, 'Reza Pahlevi', 32, 1);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
