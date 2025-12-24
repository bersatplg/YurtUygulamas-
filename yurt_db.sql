-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 24 Ara 2025, 22:35:52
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

INSERT INTO `izinler` (`id`, `ogrenci_ad`, `oda_no`, `cikis_tarihi`, `donus_tarihi`, `sebep`, `durum`, `tarih`) VALUES
(1, 'Bersa Topaloğlu', '28', '2025-12-25', '2025-12-27', 'Akanzi.\r\n', 'Onaylandı', '2025-12-24 21:10:08'),
(2, 'Zülal Nur Badioğlu', '28', '2025-12-25', '2025-12-27', 'Akanzi.', 'Onaylandı', '2025-12-24 21:13:54'),
(3, 'Sıraç Sayıl', '313', '2025-12-25', '2025-12-27', 'Kocam geldi yazma.', 'Reddedildi', '2025-12-24 21:26:17'),
(4, 'Neva Demir', '28', '2025-12-25', '2025-12-27', 'Akanzi.', 'Onaylandı', '2025-12-24 21:27:02');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `izinler`
--
ALTER TABLE `izinler`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `izinler`
--
ALTER TABLE `izinler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
