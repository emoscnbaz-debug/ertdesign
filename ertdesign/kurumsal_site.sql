-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 01 Mar 2026, 21:48:56
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `kurumsal_site`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `adminler`
--

CREATE TABLE `adminler` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `son_giris` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `adminler`
--

INSERT INTO `adminler` (`id`, `kullanici_adi`, `sifre`, `son_giris`) VALUES
(1, 'oguz', 'oguz01', '2026-02-27 07:11:32');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ayarlar`
--

CREATE TABLE `ayarlar` (
  `id` int(11) NOT NULL,
  `ayar_anahtar` varchar(50) DEFAULT NULL,
  `ayar_deger` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ayarlar`
--

INSERT INTO `ayarlar` (`id`, `ayar_anahtar`, `ayar_deger`) VALUES
(1, 'site_baslik', 'ege'),
(2, 'admin_email', 'adminegerg@site.com'),
(3, 'bakim_modu', '1'),
(5, 'telefon1', '05384550340'),
(6, 'telefon2', '05526840642'),
(7, 'instagram', 'https://www.instagram.com/ert_designn?igsh=bWZuYWxidHRsYzN1'),
(8, 'hero_baslik', 'ERT DEISING '),
(9, 'hero_alt_baslik', 'OGUZ YILMAZ ');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `baslik` varchar(255) DEFAULT NULL,
  `aciklama` text DEFAULT NULL,
  `resim_adi` varchar(255) DEFAULT NULL,
  `upload_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `galeri`
--

INSERT INTO `galeri` (`id`, `baslik`, `aciklama`, `resim_adi`, `upload_tarihi`) VALUES
(6, 'Modern İç Mimari', '', 'galeri_1772296728.jpg', '2026-02-28 16:38:48'),
(7, 'Modern İç Mimari', '', 'galeri_1772296750.jpg', '2026-02-28 16:39:10'),
(8, 'Modern İç Mimari', '', 'galeri_1772296778.jpg', '2026-02-28 16:39:38'),
(13, 'Modern Ofis Tasarımlarımız', '', 'galeri_1772297824.png', '2026-02-28 16:57:04'),
(18, 'Modern Ofis Tasarımlarımız', '', 'galeri_1772298599.png', '2026-02-28 17:09:59'),
(19, 'eviniz için tasarımlarımız', '', 'galeri_1772298718.jpeg', '2026-02-28 17:11:58');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `iletisim_mesajlari`
--

CREATE TABLE `iletisim_mesajlari` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefon` varchar(20) DEFAULT NULL,
  `mesaj` text DEFAULT NULL,
  `gonderim_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `iletisim_mesajlari`
--

INSERT INTO `iletisim_mesajlari` (`id`, `ad_soyad`, `email`, `telefon`, `mesaj`, `gonderim_tarihi`) VALUES
(1, 'Emirhan Canbaz', 'emoscnbaz@gmail.com', '05364965878', 'naber', '2026-02-27 18:33:09'),
(2, 'Egemen', 'egemen@gmail.com', '05453456789', 'Bilgi Almak İstiyorum', '2026-02-28 19:05:21');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yasakli_iplar`
--

CREATE TABLE `yasakli_iplar` (
  `id` int(11) NOT NULL,
  `ip_adresi` varchar(45) NOT NULL,
  `yasaklama_nedeni` varchar(255) DEFAULT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `adminler`
--
ALTER TABLE `adminler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ayarlar`
--
ALTER TABLE `ayarlar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ayar_anahtar` (`ayar_anahtar`);

--
-- Tablo için indeksler `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `iletisim_mesajlari`
--
ALTER TABLE `iletisim_mesajlari`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yasakli_iplar`
--
ALTER TABLE `yasakli_iplar`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `adminler`
--
ALTER TABLE `adminler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `ayarlar`
--
ALTER TABLE `ayarlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Tablo için AUTO_INCREMENT değeri `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Tablo için AUTO_INCREMENT değeri `iletisim_mesajlari`
--
ALTER TABLE `iletisim_mesajlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `yasakli_iplar`
--
ALTER TABLE `yasakli_iplar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
