-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 25 Ara 2025, 21:12:43
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `yurt_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `izinler`
--

CREATE TABLE `izinler` (
  `id` int(11) NOT NULL,
  `tc_kimlik` varchar(11) NOT NULL,
  `ogrenci_ad` varchar(100) NOT NULL,
  `oda_no` varchar(10) NOT NULL,
  `cikis_tarihi` date NOT NULL,
  `donus_tarihi` date NOT NULL,
  `sebep` text NOT NULL,
  `durum` varchar(20) NOT NULL DEFAULT 'Beklemede',
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `izinler`
--

INSERT INTO `izinler` (`id`, `tc_kimlik`, `ogrenci_ad`, `oda_no`, `cikis_tarihi`, `donus_tarihi`, `sebep`, `durum`, `tarih`) VALUES
(1, '11111111111', 'Bersa Topaloğlu', '28', '2025-12-25', '2025-12-27', 'Akanzi.\r\n', 'Onaylandı', '2025-12-24 21:10:08'),
(2, '2222222222', 'Zülal Nur Badioğlu', '28', '2025-12-25', '2025-12-27', 'Akanzi.', 'Onaylandı', '2025-12-24 21:13:54'),
(3, '3333333333', 'Sıraç Sayıl', '313', '2025-12-25', '2025-12-27', 'Akanzi.\r\n', 'Reddedildi', '2025-12-24 21:26:17'),
(4, '4444444444', 'Neva Demir', '28', '2025-12-25', '2025-12-27', 'Akanzi.', 'Onaylandı', '2025-12-24 21:27:02'),
(5, '55555555555', 'Zafer Karakurt', '63', '2025-12-26', '2025-12-28', 'Akanzi.\r\n', 'Reddedildi', '2025-12-24 21:55:24'),
(6, '6666666666', 'Rana Kara', '300', '2025-12-25', '2025-12-28', 'Okuldayım.', 'Onaylandı', '2025-12-25 07:57:54'),
(7, '77777777777', 'Zeynep Yıldız', '60', '2025-12-26', '2025-12-29', 'Arkadaşımdayım.', 'Beklemede', '2025-12-25 20:09:39');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `izinler`
--
ALTER TABLE `izinler`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tc_kimlik` (`tc_kimlik`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `izinler`
--
ALTER TABLE `izinler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
