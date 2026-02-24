-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 24, 2026 at 02:06 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `movie_collection`
--

-- --------------------------------------------------------

--
-- Table structure for table `actors`
--

CREATE TABLE `actors` (
  `id` bigint UNSIGNED NOT NULL,
  `name_actor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birthdate` date NOT NULL,
  `gender` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `actors`
--

INSERT INTO `actors` (`id`, `name_actor`, `birthdate`, `gender`, `created_at`, `updated_at`, `photo`) VALUES
(1, 'Theo james', '1984-12-16', 'L', '2026-01-14 07:33:52', '2026-01-14 07:34:19', 'actors/5vKkkMO5NBlCD83CbTF2DTuz1D2xBrMdJOiK15LS.jpg'),
(2, 'Shailene Woodley', '1991-11-15', 'P', '2026-01-14 07:35:28', '2026-01-14 20:28:43', 'actors/dZChpHhnZTWgCnhYRSxvFcRpJ7OFxAJwiB8gCdsU.jpg'),
(3, 'Dylan O\'Brien', '1991-11-26', 'L', '2026-01-14 07:36:51', '2026-01-14 07:36:51', 'actors/QnZUrpB27IRqLPA0QszIVpf55sLGOCPtQCmuuy04.jpg'),
(4, 'Kaya Scodelario', '1992-03-13', 'P', '2026-01-14 07:37:39', '2026-01-14 07:37:39', 'actors/HiaxLNPg6LG93B2qXPNA4120hwvESfQMZBeLtsys.jpg'),
(5, 'Jefri Nichol', '1999-01-15', 'L', '2026-01-14 07:38:15', '2026-01-14 07:38:15', 'actors/Z2iQEbkoSfdlLnD6djRXsdd8WHxb5SxfGPDVnFL3.jpg'),
(6, 'Amanda Rawles', '2000-11-25', 'P', '2026-01-14 07:38:54', '2026-01-14 07:38:54', 'actors/cHAnUjGwGEg5xQ0PXi5EaftP7obPAhnGZ6vN6Vkt.jpg'),
(7, 'Iqbal Ramadhan', '1999-12-28', 'L', '2026-01-14 08:04:11', '2026-01-14 08:04:11', 'actors/xr2b77ctqr6h2NwcInkFu8wfteTjF2dj8o6Hjwpt.jpg'),
(8, 'Vanesha Prescilla', '2000-10-25', 'P', '2026-01-14 08:05:03', '2026-01-14 08:05:03', 'actors/VYBpjfoCHZrIgfrdaPsl4yAR30wUAt2TBTA61KuK.jpg'),
(9, 'Reese Witherspoon', '1976-03-22', 'P', '2026-01-17 21:08:34', '2026-01-17 21:08:34', 'actors/UfMYkmtsvjXJRHw0gdXoh6g0esYFjhbi8rNLEvl0.jpg'),
(10, 'Mark Ruffalo', '1967-11-22', 'L', '2026-01-17 21:10:15', '2026-01-17 21:10:15', 'actors/sedqnXtUNUyiHOdKvI5OgLolgw9JkCJg4gP5jDc6.jpg'),
(11, 'Kento Yamazaki', '1994-09-07', 'L', '2026-01-17 21:22:34', '2026-01-17 21:22:34', 'actors/oo4d2kjzjgwgmcIYS3CcUwg0vCnuwzMQBEuPRdYb.jpg'),
(12, 'Suzu Hirose', '1998-07-19', 'P', '2026-01-17 21:23:45', '2026-01-17 21:23:45', 'actors/R7S7UvLwigK9i05ZlUNMjNRaNqmwRRHSM3b4YE6g.jpg'),
(13, 'Kang Ha-neul', '1990-02-21', 'L', '2026-01-17 21:28:45', '2026-01-17 21:28:45', 'actors/8fHjqaFxfyFgaZUbl7G8UdnMc7l1eNnroo2jR1tl.jpg'),
(14, 'Jung So-min', '1989-03-16', 'P', '2026-01-17 21:29:55', '2026-01-17 21:30:23', 'actors/A5rANRqTIdbMOHZivoUonxtwLHIwf7LMdoiqyLTb.jpg'),
(15, 'Chen Zheyuan', '1996-10-29', 'L', '2026-01-17 21:37:08', '2026-01-17 21:37:08', 'actors/vTbi0eVx3m0RkoSoqhpMNQXhnl13Vwl6cQxDyP7z.jpg'),
(16, 'Zhao Lusi', '1998-11-09', 'P', '2026-01-17 21:38:28', '2026-01-17 21:38:28', 'actors/YvEmDrdOzFxd596vAlRZ6P7q5X2FzYfKr4uchz8p.jpg'),
(17, 'Omara Esteghlal', '1999-08-10', 'L', '2026-01-17 21:48:56', '2026-01-17 21:48:56', 'actors/Sj6vjwBrWt61YscXN1Zkp7it3LUOf6z1EM2IeSTB.jpg'),
(18, 'Sheila Kusnadi', '2004-11-25', 'P', '2026-01-17 21:50:37', '2026-01-17 21:50:37', 'actors/E547yluVgtXKP8BRzQqrJLyaiEyH0kzP1CLq2hSS.jpg'),
(19, 'Takeru Satoh', '1989-03-21', 'L', '2026-01-17 22:10:38', '2026-01-17 22:10:38', 'actors/ztX73fZCCDiAJtUXMMQFoaMENcMWEk9bNt6bGzrs.jpg'),
(20, 'Emi Takei', '1993-12-23', 'P', '2026-01-17 22:13:51', '2026-01-17 22:13:51', 'actors/Y6pXMWrmCCPEXZX4oSTgh4FgmrThaEypv3mkTYdH.jpg'),
(21, 'Wi Ha-joon', '1991-08-05', 'L', '2026-01-17 22:36:28', '2026-01-17 22:36:28', 'actors/6HuXZ71MoP3SFA3vD0FMYMptp3IZteNBlbwQWXY1.jpg'),
(22, 'Jin Ki-joo', '1989-11-26', 'P', '2026-01-17 22:38:23', '2026-01-17 22:38:23', 'actors/0a580pVmYKTNFXqAsaHXvXbaUkAwBRehKTKBU1so.jpg'),
(23, 'Liu Yifei', '1987-08-25', 'P', '2026-01-17 22:46:20', '2026-01-17 22:46:20', 'actors/ofwacKtYM0flyZSWXV8Ko6aJE7XEbBpTwgYmMxuB.jpg'),
(24, 'Luna Maya', '1983-08-26', 'P', '2026-01-17 23:17:11', '2026-01-17 23:17:11', 'actors/WRmN3QM3pYgyNMKyBytX63SYCcyYcxKHyXTsSuVG.jpg'),
(25, 'Darius Sinathrya', '1985-04-21', 'L', '2026-01-17 23:18:34', '2026-01-17 23:18:34', 'actors/4tWH188C8NU7fXanPq8uiAYczIPRGw8QdzLKLVOp.jpg'),
(26, 'David Howard Thornton', '1979-11-30', 'L', '2026-01-17 23:28:18', '2026-01-17 23:28:18', 'actors/J5ZXjQ86msumBjSbIPbdNcOGGMppHpNl7AzU7TYa.jpg'),
(27, 'Masami Nagasawa', '1987-06-03', 'P', '2026-01-17 23:43:47', '2026-01-17 23:43:47', 'actors/zxphhWLD8b4eCEVeCx3REnIqjvCocfNf12QczryX.jpg'),
(28, 'Berant Zhu', '1999-04-04', 'L', '2026-01-18 00:00:23', '2026-01-18 00:00:23', 'actors/r0v3VcWUzCVzEdEqKbXRJkMWgypUrPOul7BtLVH8.jpg'),
(29, 'Reza Rahadian', '1987-03-05', 'L', '2026-01-18 00:42:32', '2026-01-18 00:42:32', 'actors/2BJ6gkHpYt3KfyKa0CPtafOLbRTkA0bHqiB7PCN5.jpg'),
(30, 'Nijirō Murakami', '1997-03-17', 'L', '2026-01-18 00:51:44', '2026-01-18 00:51:44', 'actors/s0mxlx3tN2jtKiD4avedT94puVfYS5QiFEsELErF.jpg'),
(31, 'Shōta Sometani', '1992-09-03', 'L', '2026-01-18 00:53:03', '2026-01-18 00:53:03', 'actors/SlP9qHiKF1IuzMbEJc3AbbBwzPWvQIy7wOc8zW5D.jpg'),
(32, 'Seohyun', '1991-06-28', 'P', '2026-01-18 01:00:55', '2026-01-18 01:00:55', 'actors/wrCz21h4M5BgkgXmN8HzOp1PT8iquN4YqQEF7hu5.jpg'),
(33, 'Ma Dong-seok', '1971-03-01', 'L', '2026-01-18 01:02:28', '2026-01-18 01:02:28', 'actors/IoZsKMfuP7msGjkJ1WbTPlHLBYnwaRkC0hvHe9CU.jpg'),
(34, 'Hsuan-yen Tsai', '1987-11-20', 'P', '2026-01-18 01:11:44', '2026-01-18 01:11:44', 'actors/Hp09hSlY3XASmP0rNjYYbrteYYiXu4zxjSrLRgVI.jpg'),
(35, 'Takako Fuji', '1972-07-27', 'P', '2026-01-18 04:54:24', '2026-01-18 04:54:24', 'actors/g7gNQ3Jqebm4KzMon5C3yrz6HtYx17rqSAmOyBJi.jpg'),
(36, 'Park Shin-hye', '1990-02-18', 'P', '2026-01-18 05:01:35', '2026-01-18 05:01:35', 'actors/PhC5Lviu4ayw86ofcU7go8J5HaQbTqDXecde3gzx.jpg'),
(37, 'Jeon Jong-seo', '1994-07-05', 'P', '2026-01-18 05:02:44', '2026-01-18 05:02:44', 'actors/RaZxq4a8J57W92eN9h132ca6bd1vjaFgy8T2DZpl.jpg'),
(38, 'Jackie chan', '1954-04-07', 'L', '2026-01-18 05:10:22', '2026-01-18 05:10:22', 'actors/71dP6WfbSGpKNOZK51iaJO3J5LZEaVKDrA71HCVF.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `actor_film`
--

CREATE TABLE `actor_film` (
  `id` bigint UNSIGNED NOT NULL,
  `film_id` bigint UNSIGNED NOT NULL,
  `actor_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `actor_film`
--

INSERT INTO `actor_film` (`id`, `film_id`, `actor_id`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, NULL),
(2, 1, 4, NULL, NULL),
(3, 2, 1, NULL, NULL),
(4, 3, 5, NULL, NULL),
(5, 3, 6, NULL, NULL),
(6, 4, 7, NULL, NULL),
(7, 4, 8, NULL, NULL),
(8, 2, 2, NULL, NULL),
(9, 5, 9, NULL, NULL),
(10, 5, 10, NULL, NULL),
(11, 6, 11, NULL, NULL),
(12, 6, 12, NULL, NULL),
(13, 7, 13, NULL, NULL),
(14, 7, 14, NULL, NULL),
(15, 8, 15, NULL, NULL),
(16, 8, 16, NULL, NULL),
(17, 9, 17, NULL, NULL),
(18, 10, 19, NULL, NULL),
(19, 10, 20, NULL, NULL),
(20, 11, 21, NULL, NULL),
(21, 11, 22, NULL, NULL),
(22, 12, 23, NULL, NULL),
(23, 13, 25, NULL, NULL),
(24, 13, 24, NULL, NULL),
(25, 14, 26, NULL, NULL),
(26, 15, 27, NULL, NULL),
(27, 16, 13, NULL, NULL),
(28, 17, 28, NULL, NULL),
(29, 18, 1, NULL, NULL),
(30, 19, 29, NULL, NULL),
(31, 20, 30, NULL, NULL),
(32, 20, 31, NULL, NULL),
(33, 21, 33, NULL, NULL),
(34, 22, 34, NULL, NULL),
(35, 23, 35, NULL, NULL),
(36, 24, 37, NULL, NULL),
(37, 24, 36, NULL, NULL),
(38, 25, 38, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-zara@gmail.com|127.0.0.1', 'i:1;', 1770900571),
('laravel-cache-zara@gmail.com|127.0.0.1:timer', 'i:1770900571;', 1770900571),
('laravel-cache-zaraa@gmail.com|127.0.0.1', 'i:1;', 1770172143),
('laravel-cache-zaraa@gmail.com|127.0.0.1:timer', 'i:1770172143;', 1770172143);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL,
  `film_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `film_id`, `user_id`, `comment`, `created_at`, `updated_at`) VALUES
(1, 8, 6, 'good', '2026-02-04 19:03:47', '2026-02-04 19:03:47'),
(4, 2, 6, 'keren bgt', '2026-02-11 02:16:06', '2026-02-11 02:16:06'),
(5, 3, 6, 'baper bgt', '2026-02-11 02:19:08', '2026-02-11 02:19:08'),
(7, 16, 2, 'wah ga expect sih bakal kaya gt endingnya', '2026-02-11 02:31:31', '2026-02-11 02:31:31'),
(8, 19, 5, 'biasa', '2026-02-11 21:32:54', '2026-02-11 21:32:54'),
(11, 21, 2, 'aygeyae', '2026-02-12 18:38:25', '2026-02-12 18:38:25');

-- --------------------------------------------------------

--
-- Table structure for table `comment_likes`
--

CREATE TABLE `comment_likes` (
  `id` bigint UNSIGNED NOT NULL,
  `comment_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comment_likes`
--

INSERT INTO `comment_likes` (`id`, `comment_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 4, 6, '2026-02-11 02:27:45', '2026-02-11 02:27:45'),
(2, 5, 2, '2026-02-11 02:28:19', '2026-02-11 02:28:19'),
(3, 7, 6, '2026-02-11 02:32:12', '2026-02-11 02:32:12'),
(4, 5, 5, '2026-02-11 03:05:44', '2026-02-11 03:05:44'),
(5, 7, 5, '2026-02-11 03:05:56', '2026-02-11 03:05:56'),
(6, 4, 2, '2026-02-12 05:38:56', '2026-02-12 05:38:56');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint UNSIGNED NOT NULL,
  `name_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name_country`, `code`, `created_at`, `updated_at`) VALUES
(1, 'Indonesia', NULL, '2026-01-14 07:52:27', '2026-01-14 07:52:27'),
(2, 'United States', NULL, '2026-01-14 07:52:27', '2026-01-14 07:52:27'),
(3, 'Japan', NULL, '2026-01-14 07:52:27', '2026-01-14 07:52:27'),
(4, 'South Korea', NULL, '2026-01-14 07:52:27', '2026-01-14 07:52:27'),
(5, 'China', NULL, '2026-01-14 07:52:27', '2026-01-14 07:52:27');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

CREATE TABLE `films` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `director` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `release_year` int NOT NULL,
  `duration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `genre_id` bigint UNSIGNED NOT NULL,
  `country_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `trailer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `title`, `director`, `release_year`, `duration`, `poster`, `genre_id`, `country_id`, `created_at`, `updated_at`, `trailer`, `description`) VALUES
(1, 'The Maze Runner', 'Wes Ball', 2014, '113', 'posters/2qN4xNashAEQld7io5KbFblRPZsADRLprfwD6tLJ.jpg', 1, 2, '2026-01-14 07:54:41', '2026-01-14 07:55:11', 'trailers/BzNZsbKPBR2kc58qUQSkXUpEyQdnmcZjpmOjTVs0.mp4', 'The Maze Runner bercerita tentang Thomas, seorang remaja yang tiba-tiba terbangun di tengah lapangan bernama Glade, dikelilingi remaja laki-laki lain tanpa ingatan masa lalu mereka, terjebak di tengah labirin raksasa yang berbahaya dan dijaga monster bernama Grievers, hingga kemunculan Teresa memicu perubahan, memaksa mereka mencari jalan keluar dan mengungkap misteri organisasi WCKD yang mengendalikan mereka.'),
(2, 'Divergent', 'Neil Burger', 2014, '139', 'posters/FUdDDwfdSYgj3CR1z98cPJlVOEg0NCMFoRrAjVXv.jpg', 1, 2, '2026-01-14 07:57:25', '2026-01-14 07:58:57', 'trailers/CLiU7yNs55NB47pZidwtxb4CJ6LXPfsRUEBWT9T6.mp4', 'Divergent bercerita tentang dunia distopia di Chicago di mana masyarakat dibagi menjadi lima faksi berdasarkan kebajikan: Amity (kedamaian), Candor (kejujuran), Erudite (kecerdasan), Abnegation (tanpa pamrih), dan Dauntless (keberanian). Beatrice \"Tris\" Prior menemukan bahwa hasil tesnya tidak cocok dengan satu faksi saja, menjadikannya Divergent, yang dianggap berbahaya dan harus dirahasiakan. Ia memilih bergabung dengan faksi Dauntless yang pemberani, tetapi harus menjalani pelatihan keras sambil mengungkap konspirasi Erudite untuk menghancurkan Divergen'),
(3, 'Dear Nathan', 'Indra Gunawan', 2017, '99', 'posters/pB2zoDTuuQGErA7yKQDwbrIBJhmraCLeaI1B0whS.jpg', 3, 1, '2026-01-14 08:00:29', '2026-01-14 08:00:29', 'trailers/8MrwxNFpj9nWsGVB7D9O4y46XkE4j8bYKoxNEI6p.mp4', 'Dear Nathan adalah kisah cinta remaja antara Salma, siswi baru yang rajin, dan Nathan, cowok berandal di sekolahnya. Pertemuan tak terduga saat Salma terlambat upacara membuat Nathan jatuh hati dan berusaha mendekatinya, mengubah Nathan menjadi lebih baik demi Salma, sementara Salma perlahan luluh dan menghadapi tantangan seperti kesalahpahaman, penolakan ayah, hingga isu pelecehan seksual dan depresi di sekuel-sekuelnya, dengan tema utama perjuangan cinta remaja, perubahan diri, dan dukungan psikologis.'),
(4, 'Dilan 1990', 'Pidi Baiq', 2018, '110', 'posters/cH74A0y8Dqc6mjUNRp4KRjtvCbuEZlhVeagryPmf.jpg', 3, 1, '2026-01-14 08:03:28', '2026-01-14 08:03:28', 'trailers/aS04DldduQU3LkEBV7bRcOFbR6azL0kJPU1wh653.mp4', 'Pada September 1990, Milea dan keluarganya pindah dari Jakarta ke Bandung. Saat hendak masuk di sebuah SMA, Milea bertemu dengan Dilan sang panglima geng motor. Dilan tak memperkenalkan dirinya, tetapi dengan sangat percaya diri segera meramal kalau Milea akan naik motor bersamanya dan menjadi pacarnya. Dilan, entah bagaimana caranya, mengetahui segala tentang Milea, bahkan alamat rumah dan nomor teleponnya. Singkat cerita, Dilan merayu-rayu Milea dengan memberikan berbagai hadiah yang bermakna, misalnya buku teka-teki silang yang sudah diisi supaya \"tidak perlu pusing karena harus mengisinya.\" Pada titik ini, Milea masih memiliki seorang pacar bernama Benni, yang ia tinggalkan secara fisik di Jakarta.'),
(5, 'Just Like Heaven', 'Mark Watters', 2005, '60', 'posters/C0y60HqND8gVpXhyzIS40CZw4v90MOiFgBCFL6qz.jpg', 3, 2, '2026-01-17 21:15:08', '2026-01-17 21:15:08', 'trailers/FGW7elKaAkjkRqTlL15wNS7efdZOXayNfh8gtCz9.mp4', 'Elizabeth Masterson (Reese Witherspoon) adalah seorang dokter muda di sebuah rumah sakit wilayah San Francisco. Ia merupakan dokter siaga yang menangani banyak pasien dengan cepat. Satu kali, ia mendapatkan waktu pulang lebiih awal setelah atasan Eliza mengetahui dia sudah bekerja selama 26 jam penuh tanpa henti. Menggunakan waktunya yang masih banyak, ia mencoba untuk bertemu dengan seseorang lewat kencan buta yang dibuat oleh kakaknya yang juga menunggunya pulang untuk liburan. Celaka, Eliza yang saat itu mengendarai mobil mengalami insiden serius, mobilnya tertabrak truk hingga remuk.'),
(6, 'Your Lie In April', 'Takehiko Sinjo', 2016, '122', 'posters/KEIwPpwTzNUeqXTDN8OVWS6ZcILOJ20jRUMIdirH.jpg', 3, 3, '2026-01-17 21:20:35', '2026-01-17 21:20:35', 'trailers/FabBne6k6Rj2f7Wbw9i0SGLc5NGasgZba7lqPTPx.mp4', 'Your Lie in April (Shigatsu wa Kimi no Uso) bercerita tentang Kosei Arima, mantan pianis jenius yang trauma akibat kekerasan ibunya, membuatnya tak bisa mendengar piano, hingga bertemu Kaori Miyazono, pemain biola ceria yang membawa warna dan kebohongan ke dalam hidupnya, mendorongnya kembali bermusik untuk mengatasi masa lalu dan memenuhi impian tersembunyi Kaori, yang ternyata menyimpan rahasia penyakit serius.'),
(7, 'Love Reset', 'Nam Dae-jung', 2023, '119', 'posters/ZDyddiJ6ifZyso5cRCGgsuJd3wK1OCG4isIGX87E.jpg', 3, 4, '2026-01-17 21:33:51', '2026-01-17 21:33:51', 'trailers/ts5AyKAWELErgiFchEtD6oiWIyXcNKtTZfiZckWT.mp4', 'Love Reset (atau 30 Days) adalah komedi romantis tentang Jung-yeol (Kang Ha-neul) dan Na-ra (Jung So-min), pasangan yang membenci satu sama lain setelah menikah karena perbedaan kepribadian dan latar belakang, lalu memutuskan untuk bercerai. Ajaibnya, mereka mengalami kecelakaan mobil tepat sebelum perceraian disahkan dan terbangun amnesia, tidak saling mengingat satu sama lain, sehingga anggota keluarga mereka berusaha menyatukan mereka kembali dalam 30 hari yang diberikan pengadilan.'),
(8, 'Hidden Love', 'Lee Ching Jung', 2023, '119', 'posters/1mHzf0m3HipyhQXjHTq5vQp7DU4f0uTjsUb5EJfZ.jpg', 3, 5, '2026-01-17 21:42:40', '2026-01-17 21:42:40', 'trailers/jb3K7quYYVFoaGV25cjQTkqAfJd0AflYPWWxC1Qz.mp4', 'Hidden Love (Cinta Tersembunyi) bercerita tentang Sang Zhi yang jatuh cinta pada Duan Jiaxu, teman kakaknya yang lebih tua, sejak remaja. Setelah kehilangan kontak, takdir mempertemukan mereka kembali saat dewasa, di mana Sang Zhi kuliah di kota yang sama dengan Jiaxu dan berusaha memenangkan hatinya, mengubah rasa kagumnya menjadi cinta yang terbalas, meski menghadapi berbagai rintangan dalam hubungan mereka.'),
(9, 'Pengepungan Di Bukit Berduri', 'Joko Anwar', 2025, '118', 'posters/te3ohSPyCUR2b8fRCaqabwbA8mRgFn03qVCA9sR7.jpg', 1, 1, '2026-01-17 21:54:19', '2026-01-17 21:54:19', 'trailers/7qli13vntUFrIJLNjOFKnBWPvc8kipL9AuIRMqCq.mp4', 'Pengepungan di Bukit Duri (2025) bercerita tentang Edwin (Morgan Oey), guru pengganti Tionghoa di SMA Duri yang kacau, yang mencari keponakannya di tengah ketegangan sosial dan rasisme di Jakarta tahun 2027. Misi pribadinya berubah saat kerusuhan besar meletus, menjadikan sekolah itu medan perang di mana Edwin, keponakannya, guru lain Diana (Hana Malasan), dan para siswa harus bertahan hidup dari pengepungan brutal dan mengungkap rahasia kelam yang mengikat mereka. Film ini menyoroti isu diskriminasi, kekerasan sistemik, dan kegagalan pendidikan melalui aksi intens.'),
(10, 'Rurouni Kenshin Part I', 'Keishi Ohtomo', 2012, '134', 'posters/DwsU48eaT8D7CfkNkx6KBIbabFOu2vi4XTHJsLxv.jpg', 1, 3, '2026-01-17 22:25:42', '2026-01-17 22:25:42', 'trailers/m6XR4uKg6gS9ym6wCjOkf7abgIG6rcc4uqrszBuJ.mp4', 'Sinopsis Rurouni Kenshin Part I (yang sering merujuk pada musim pertama anime atau film Origins) bercerita tentang Himura Kenshin, mantan pembunuh legendaris Hitokiri Battousai, yang kini mengembara di era Meiji dengan pedang bermata terbalik (sakabatou) sambil bersumpah tidak akan membunuh lagi sebagai penebus dosa masa lalunya yang berdarah. Kenshin bertemu Kamiya Kaoru, pemilik dojo kecil, dan memutuskan tinggal bersamanya untuk menjalani hidup damai, namun masa lalu sebagai pembunuh terus menghantui dan mengundang konflik baru, seperti melawan penipu yang mengaku Battousai dan musuh-musuh lama yang muncul kembali, sambil berteman dengan Sagara Sanosuke, Myojin Yahiko, dan Takani Megumi.'),
(11, 'Midnight', 'Kwon Oh Seun', 2022, '109', 'posters/AjPEQ34ljQMwLz476DDSLJOHqsKN9E7KGGkFEVqL.jpg', 1, 4, '2026-01-17 22:40:43', '2026-01-17 22:40:43', 'trailers/ZqOfzYuNrmpEtgmuMmyN9IuTQ0iHPfbqVMQXsdyT.mp4', 'Sinopsis Midnight (2021) bercerita tentang Kyeong-mi (Jin Ki-joo), seorang wanita tunarungu, yang secara tak sengaja menjadi saksi pembunuhan sadis oleh pembunuh berantai psikopat bernama Do-sik (Wi Ha-joon). Karena menjadi satu-satunya saksi, Kyeong-mi menjadi buronan dan harus bertahan hidup dalam pengejaran berbahaya dan sunyi di malam hari, dibantu oleh kakaknya, Jong-tak (Park Hoon), dan ibunya. Film ini adalah thriller tegang tentang perjuangan melawan predator yang melihatnya sebagai target mudah karena disabilitasnya, mengeksplorasi isu diskriminasi dan ketegangan psikologis.'),
(12, 'Mulan', 'Niki Caro', 2020, '115', 'posters/tNiQ4rzG9DRsOvEo0L3CdEvzlr1Wjum0ekzDMJEP.jpg', 1, 5, '2026-01-17 22:49:22', '2026-01-17 22:49:22', 'trailers/ItW29RXR33vyOsNxeSI7u1dZ76hzcUZnBpLu59uL.mp4', 'Mulan bercerita tentang Hua Mulan, gadis Tiongkok pemberani yang menyamar menjadi pria untuk menggantikan ayahnya yang tua dan sakit untuk berperang melawan invasi bangsa Hun, demi kehormatan keluarga dan negara, melalui berbagai pelatihan militer hingga menjadi pahlawan tak terduga'),
(13, 'Sumala', 'Rizal Mantovani', 2024, '113', 'posters/pDSckBycyprFDJmMgR1g6VXr9pQzIFpSyuw29ORn.jpg', 2, 1, '2026-01-17 23:21:53', '2026-01-17 23:21:53', 'trailers/pIV7K5gsO2HVUcHwqkE40Hr6u3ljuGVDgW8A4Fsz.mp4', 'menceritakan pasangan Sulastri (Luna Maya) dan Soedjiman (Darius Sinathrya) yang membuat perjanjian dengan iblis agar punya anak, namun menghasilkan anak kembar: Sumala (anak iblis) dan Kumala (anak manusia) yang cacat. Setelah Sumala dibunuh ayahnya saat lahir, ia kembali dari alam baka untuk membalas dendam dengan meneror desa dan menguasai Kumala, yang juga menderita akibat perjanjian tersebut, membawa malapetaka dan kematian misterius pada penduduk desa.'),
(14, 'Terrifier', 'Damien Loene', 2018, '85', 'posters/Xej2PVMIAhRsIsRSNNDRN0okT1poCfmktxXVvFXr.jpg', 2, 2, '2026-01-17 23:31:14', '2026-01-17 23:31:14', 'trailers/GSdAvNstNpofYazxkFC5jdDQLpV35B2x5NnlafHq.mp4', 'Berfokus pada karakter Art the Clown, seorang badut sadis dan psikopat yang menebar teror pada malam Halloween'),
(15, 'Doll House', 'Shinobu Yaguchi', 2025, '110', 'posters/od2oMIEDaHrdQXNbY5I86sVg2PjgvuEy834C9LG3.jpg', 2, 3, '2026-01-17 23:47:01', '2026-01-17 23:47:01', 'trailers/VglGlY6tOeF9IorUJDXWiQu5GqYO3dT8nXhOE5n7.mp4', 'Sinopsis film horor Jepang \"Dollhouse\" (2025) bercerita tentang pasangan suami istri, Yoshie dan Tadahiko, yang berduka setelah kehilangan putri mereka, Mei; kesedihan Yoshie mereda saat membeli boneka antik mirip Mei, namun boneka itu berubah menjadi sumber teror setelah mereka punya anak kedua, Mai, yang mulai berinteraksi dengannya, mengungkapkan kekuatan gaib dan trauma mendalam keluarga tersebut.'),
(16, 'Forgotten', 'Jang Hang-jun', 2017, '109', 'posters/WBaQox3c2xB3SI51EBqiVx9AR9P8kdE8YF7mn5ev.jpg', 2, 4, '2026-01-17 23:55:22', '2026-01-18 00:27:09', 'trailers/LPQa5Dovkwk5sxvewlFvMaA1BXbXVAYLctno91CV.mp4', 'Forgotten adalah film Korea tentang Jin-seok (Kang Ha-neul) yang pindah ke rumah baru bersama keluarganya, namun setelah kakaknya, Yoo-seok (Kim Mu-yeol), diculik dan kembali 19 hari kemudian dengan amnesia, Jin-seok mulai curiga karena kakaknya tampak berubah, ditambah suara-suara aneh dari kamar terkunci, membuatnya mengungkap misteri kelam di balik keluarganya dan ingatan yang hilang'),
(17, 'The Sadness', 'Rob Jabbaz', 2021, '100', 'posters/KK3PhbEdyIyIMNk8RAnnrZltCz8Evljmlipkz9ln.jpg', 2, 5, '2026-01-18 00:02:49', '2026-01-18 00:02:49', 'trailers/fzTCCldoKW3VL2NF9KilHyVCzTL8ZPLGtw2mQXKt.mp4', 'he Sadness adalah film horor apokaliptik Taiwan tahun 2021 tentang wabah virus misterius yang mengubah manusia menjadi sadis dan pembunuh gila, mengikuti sepasang kekasih muda (Katrina dan Jim) yang berusaha keras untuk bersatu kembali di tengah kekacauan brutal di Taiwan, menghadapi kengerian ekstrem dan keganasan tanpa batas dari para korban virus yang kehilangan moralitas.'),
(18, 'How It Ends', 'David M', 2018, '114', 'posters/Sy0gflkoWkM1QbuJdftb6mujqDEVFRp96Jfyn84s.jpg', 4, 2, '2026-01-18 00:37:01', '2026-01-18 00:37:01', 'trailers/oLwy5OGBecyDF4OBke49DIPPo3ZhKZLemc0okpxN.mp4', 'How It Ends adalah film bencana Netflix tentang Will yang melakukan perjalanan berbahaya melintasi Amerika Serikat yang kacau balau bersama calon mertuanya, Tom untuk menyelamatkan tunangannya, Samantha (Kat Graham), yang sedang hamil di tengah peristiwa misterius yang melumpuhkan komunikasi dan listrik.'),
(19, 'Berbalas Kejam', 'Teddy Soeriaatmaja', 2023, '109', 'posters/BO9HswULOErD0lErk83K8LTYrOrXf94FLMtFuOjg.jpg', 4, 1, '2026-01-18 00:44:38', '2026-01-18 00:44:38', 'trailers/x3gSHsS0n5HTHTxb7Eq3Y5UKo4hE3Qi4YmrykIPM.mp4', 'erbalas Kejam adalah film thriller psikologis tentang Adam (Reza Rahadian), seorang arsitek yang hidup dalam trauma setelah menyaksikan pembunuhan istri dan anaknya, yang kemudian memulai misi balas dendam terhadap para pembunuh sambil mencari bantuan profesional dari psikiater Amanda, yang ternyata memiliki hubungan tak terduga dengan salah satu target dendamnya.'),
(20, 'As The Gods Will', 'Takashi Miike', 2014, '117', 'posters/EtHmDDRi5gXZAnXDxJHujDFgNEX2W1OJJXgNaMXP.jpg', 4, 3, '2026-01-18 00:57:10', '2026-01-18 00:57:10', 'trailers/VApYfHzHj4bGh1JAJEoDcijDQTZzlQjhJjGv02oO.mp4', 'As the Gods Will (Kami-sama no Iu Tōri) adalah film thriller Jepang tahun 2014 tentang siswa SMA biasa, Shun Takahata, yang hidupnya berubah drastis saat ia dan teman-temannya dipaksa mengikuti serangkaian permainan anak-anak yang mematikan oleh entitas supernatural misterius, di mana kekalahan berarti kematian, memaksa mereka bertarung demi hidup dalam permainan brutal seperti Daruma-san ga Koronda dan lainnya untuk bertahan hidup.'),
(21, 'Holy Night: Demon Hunters', 'Lim Dae-hee', 2025, '92', 'posters/Eqsdr1UaDZzykCjY9AaBS3LNqrYGWNz3BK5uoScr.jpg', 4, 4, '2026-01-18 01:07:05', '2026-01-18 01:07:05', 'trailers/a2zD4dBL4oyvxgK4EnUM5ywdVvmMUW91tHEUj10o.mp4', 'Holy Night: Demon Hunters bercerita tentang tim pemburu iblis rahasia bernama \"Holy Night\" yang berjuang membasmi sekte pemuja setan di kota Seoul yang kacau, dengan Ma Dong-seok sebagai pemimpin kuat (Ba Woo), Seohyun sebagai pengusir setan (Sharon), dan David Lee (Kim Gun) sebagai teknisi, menghadapi kasus kerasukan iblis super kuat yang menimpa adik seorang psikiater, memaksa mereka melawan kegelapan yang mengancam kota.'),
(22, 'Incantation', 'Kevin Ko', 2022, '111', 'posters/2E6vomHBQSNdHin7JiVqDeC11DSwp8pforatGFb6.jpg', 4, 5, '2026-01-18 01:15:17', '2026-01-18 01:15:17', 'trailers/DObeta19KjChWzAZiyTiGB8NmqPxCiDQ13jgAKDR.mp4', 'Bercerita tentang Li Rou-nan, seorang ibu yang mencoba menyelamatkan putrinya dari kutukan mematikan akibat pelanggaran ritual kuno yang ia lakukan enam tahun sebelumnya bersama kekasih dan teman-temannya saat membuat konten untuk vlog.'),
(23, 'Ju-On: The Grudge', 'Takashi Simizhu', 2002, '92', 'posters/6vNtrKTgTF9oLDXoSo0hOTeRBQArhyfWhsf7T3Wq.jpg', 2, 3, '2026-01-18 04:58:34', '2026-01-18 04:58:34', 'trailers/EEQvQItalmrjC4TxZIDYLGZhfEmUUJnOfk79ivua.mp4', 'Takeo Saeki membunuh istrinya, Kayako setelah perselingkuhan dengan pria lain terbongkar. Takeo juga membunuh Toshio, putra mereka, dan seekor kucing bernama Mar. Kayako lantas jadi hantu dan membunuh Takeo. Pembunuhan dilakukan di dalam rumah, membuat arwah penuh dendam gentayangan di rumah itu.'),
(24, 'The Call', 'Lee Chung-hyoen', 2020, '112', 'posters/DpXimDAEWyEnCvT37FbvmJ8jls0yfXIKZ2qillYD.jpg', 4, 4, '2026-01-18 05:05:46', '2026-01-18 05:05:46', 'trailers/BvSJvlnthBRJZb0o4pLVEci0o70RRb0Y1kDGsBu3.mp4', 'The Call (2020) adalah film thriller misteri Korea Selatan tentang Seo-yeon (Park Shin-hye) yang terhubung dengan Young-sook (Jeon Jong-seo) melalui telepon tua yang menghubungkan masa kini (2019) dan masa lalu (1999). Pertemanan lintas waktu ini berkembang menjadi teror saat mereka mencoba mengubah takdir, di mana Seo-yeon memperingatkan Young-sook tentang masa depannya yang tragis, dan Young-sook membantu menyelamatkan ayah Seo-yeon, tetapi akhirnya berubah menjadi pembunuh berantai yang mengancam Seo-yeon dan keluarganya, menyebabkan akhir yang ambigu dan mengerikan di mana Seo-yeon menjadi tawanan Young-sook.'),
(25, 'Vanguard', 'Stanley Tong', 2020, '107', 'posters/2gFNJtWuqIFxW5qvp6hrtMoIzmsFjrNjrVycU48i.jpg', 1, 5, '2026-01-18 05:12:56', '2026-01-18 05:12:56', 'trailers/PgZZvo9wjskITH6bfemrq0Bq6nxnkb7FolfcVwyF.mp4', 'Vanguard (2020) adalah film aksi laga yang dibintangi Jackie Chan, menceritakan tentang sebuah firma keamanan swasta bernama Vanguard yang dipimpin Tang Huating (Jackie Chan), yang bertugas melindungi seorang akuntan kaya dari organisasi tentara bayaran internasional yang mematikan, membawa mereka dalam kejar-kejaran global yang penuh aksi dan efek visual spektakuler untuk menghentikan rencana jahat musuh.');

-- --------------------------------------------------------

--
-- Table structure for table `film_comments`
--

CREATE TABLE `film_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `film_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_comments`
--

INSERT INTO `film_comments` (`id`, `film_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES
(1, 20, 2, 'detsokripi', '2026-02-02 05:30:03', '2026-02-02 05:30:03');

-- --------------------------------------------------------

--
-- Table structure for table `film_views`
--

CREATE TABLE `film_views` (
  `id` bigint UNSIGNED NOT NULL,
  `film_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_views`
--

INSERT INTO `film_views` (`id`, `film_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-01-15 21:28:12', '2026-01-15 21:28:12'),
(2, 2, 3, '2026-01-15 21:49:50', '2026-01-15 21:49:50'),
(3, 4, 3, '2026-01-15 21:49:59', '2026-01-15 21:49:59'),
(4, 3, 3, '2026-01-15 21:50:04', '2026-01-15 21:50:04'),
(5, 3, 3, '2026-01-15 21:50:11', '2026-01-15 21:50:11'),
(6, 2, 2, '2026-01-15 21:58:45', '2026-01-15 21:58:45'),
(7, 2, 2, '2026-01-15 21:58:45', '2026-01-15 21:58:45'),
(8, 4, NULL, '2026-01-17 20:47:04', '2026-01-17 20:47:04'),
(9, 4, NULL, '2026-01-17 20:47:04', '2026-01-17 20:47:04'),
(10, 3, NULL, '2026-01-17 20:47:12', '2026-01-17 20:47:12'),
(11, 3, NULL, '2026-01-17 20:47:12', '2026-01-17 20:47:12'),
(12, 4, NULL, '2026-01-17 20:47:27', '2026-01-17 20:47:27'),
(13, 4, NULL, '2026-01-17 20:47:27', '2026-01-17 20:47:27'),
(14, 6, NULL, '2026-01-17 21:43:35', '2026-01-17 21:43:35'),
(15, 6, NULL, '2026-01-17 21:43:36', '2026-01-17 21:43:36'),
(16, 14, NULL, '2026-01-17 23:37:43', '2026-01-17 23:37:43'),
(17, 14, NULL, '2026-01-17 23:37:43', '2026-01-17 23:37:43'),
(18, 16, 3, '2026-01-18 00:05:50', '2026-01-18 00:05:50'),
(19, 16, 3, '2026-01-18 00:05:50', '2026-01-18 00:05:50'),
(20, 7, 3, '2026-01-18 00:06:20', '2026-01-18 00:06:20'),
(21, 7, 3, '2026-01-18 00:06:20', '2026-01-18 00:06:20'),
(22, 20, 3, '2026-01-18 01:17:07', '2026-01-18 01:17:07'),
(23, 20, 3, '2026-01-18 01:17:07', '2026-01-18 01:17:07'),
(24, 20, 3, '2026-01-18 01:20:32', '2026-01-18 01:20:32'),
(25, 20, 3, '2026-01-18 01:20:32', '2026-01-18 01:20:32'),
(26, 20, 3, '2026-01-18 01:20:42', '2026-01-18 01:20:42'),
(27, 20, 3, '2026-01-18 01:20:42', '2026-01-18 01:20:42'),
(28, 20, 3, '2026-01-18 01:20:44', '2026-01-18 01:20:44'),
(29, 20, 3, '2026-01-18 01:20:44', '2026-01-18 01:20:44'),
(30, 20, 3, '2026-01-18 01:20:46', '2026-01-18 01:20:46'),
(31, 20, 3, '2026-01-18 01:20:46', '2026-01-18 01:20:46'),
(32, 20, 3, '2026-01-18 01:20:49', '2026-01-18 01:20:49'),
(33, 20, 3, '2026-01-18 01:20:49', '2026-01-18 01:20:49'),
(34, 20, 3, '2026-01-18 01:20:56', '2026-01-18 01:20:56'),
(35, 20, 3, '2026-01-18 01:20:56', '2026-01-18 01:20:56'),
(36, 20, 3, '2026-01-18 01:21:10', '2026-01-18 01:21:10'),
(37, 20, 3, '2026-01-18 01:21:10', '2026-01-18 01:21:10'),
(38, 20, 3, '2026-01-18 01:21:14', '2026-01-18 01:21:14'),
(39, 20, 3, '2026-01-18 01:21:14', '2026-01-18 01:21:14'),
(40, 20, 3, '2026-01-18 01:21:15', '2026-01-18 01:21:15'),
(41, 20, 3, '2026-01-18 01:21:15', '2026-01-18 01:21:15'),
(42, 20, 3, '2026-01-18 01:23:54', '2026-01-18 01:23:54'),
(43, 20, 3, '2026-01-18 01:23:54', '2026-01-18 01:23:54'),
(44, 20, 3, '2026-01-18 01:24:05', '2026-01-18 01:24:05'),
(45, 20, 3, '2026-01-18 01:24:05', '2026-01-18 01:24:05'),
(46, 20, 3, '2026-01-18 01:24:48', '2026-01-18 01:24:48'),
(47, 20, 3, '2026-01-18 01:24:48', '2026-01-18 01:24:48'),
(48, 20, 3, '2026-01-18 01:25:17', '2026-01-18 01:25:17'),
(49, 20, 3, '2026-01-18 01:25:17', '2026-01-18 01:25:17'),
(50, 20, 3, '2026-01-18 01:25:26', '2026-01-18 01:25:26'),
(51, 20, 3, '2026-01-18 01:25:26', '2026-01-18 01:25:26'),
(52, 20, 3, '2026-01-18 01:29:54', '2026-01-18 01:29:54'),
(53, 20, 3, '2026-01-18 01:29:54', '2026-01-18 01:29:54'),
(54, 20, 3, '2026-01-18 01:33:30', '2026-01-18 01:33:30'),
(55, 20, 3, '2026-01-18 01:33:30', '2026-01-18 01:33:30'),
(56, 20, 3, '2026-01-18 01:35:34', '2026-01-18 01:35:34'),
(57, 20, 3, '2026-01-18 01:35:34', '2026-01-18 01:35:34'),
(58, 20, 3, '2026-01-18 01:37:38', '2026-01-18 01:37:38'),
(59, 20, 3, '2026-01-18 01:37:38', '2026-01-18 01:37:38'),
(60, 20, 3, '2026-01-18 01:37:44', '2026-01-18 01:37:44'),
(61, 20, 3, '2026-01-18 01:37:44', '2026-01-18 01:37:44'),
(62, 20, 3, '2026-01-18 01:37:58', '2026-01-18 01:37:58'),
(63, 20, 3, '2026-01-18 01:37:58', '2026-01-18 01:37:58'),
(64, 3, 3, '2026-01-18 01:40:02', '2026-01-18 01:40:02'),
(65, 3, 3, '2026-01-18 01:40:02', '2026-01-18 01:40:02'),
(66, 16, 3, '2026-01-18 01:41:50', '2026-01-18 01:41:50'),
(67, 16, 3, '2026-01-18 01:41:50', '2026-01-18 01:41:50'),
(68, 7, 3, '2026-01-18 01:42:06', '2026-01-18 01:42:06'),
(69, 7, 3, '2026-01-18 01:42:06', '2026-01-18 01:42:06'),
(70, 15, 3, '2026-01-18 04:39:06', '2026-01-18 04:39:06'),
(71, 15, 3, '2026-01-18 04:39:07', '2026-01-18 04:39:07'),
(72, 15, 3, '2026-01-18 04:44:12', '2026-01-18 04:44:12'),
(73, 15, 3, '2026-01-18 04:44:12', '2026-01-18 04:44:12'),
(74, 14, 3, '2026-01-18 04:45:17', '2026-01-18 04:45:17'),
(75, 14, 3, '2026-01-18 04:45:17', '2026-01-18 04:45:17'),
(76, 14, 3, '2026-01-18 04:46:36', '2026-01-18 04:46:36'),
(77, 14, 3, '2026-01-18 04:46:36', '2026-01-18 04:46:36'),
(78, 16, 2, '2026-01-18 05:17:49', '2026-01-18 05:17:49'),
(79, 16, 2, '2026-01-18 05:17:49', '2026-01-18 05:17:49'),
(80, 7, 2, '2026-01-18 05:18:06', '2026-01-18 05:18:06'),
(81, 7, 2, '2026-01-18 05:18:06', '2026-01-18 05:18:06'),
(82, 3, NULL, '2026-01-18 17:58:57', '2026-01-18 17:58:57'),
(83, 3, NULL, '2026-01-18 17:58:57', '2026-01-18 17:58:57'),
(84, 14, NULL, '2026-01-18 17:59:39', '2026-01-18 17:59:39'),
(85, 14, NULL, '2026-01-18 17:59:39', '2026-01-18 17:59:39'),
(86, 8, NULL, '2026-01-18 18:02:11', '2026-01-18 18:02:11'),
(87, 8, NULL, '2026-01-18 18:02:11', '2026-01-18 18:02:11'),
(88, 3, 3, '2026-01-18 18:04:56', '2026-01-18 18:04:56'),
(89, 3, 3, '2026-01-18 18:04:56', '2026-01-18 18:04:56'),
(90, 4, 3, '2026-01-18 18:05:37', '2026-01-18 18:05:37'),
(91, 4, 3, '2026-01-18 18:05:37', '2026-01-18 18:05:37'),
(92, 14, NULL, '2026-01-18 19:53:18', '2026-01-18 19:53:18'),
(93, 14, NULL, '2026-01-18 19:53:18', '2026-01-18 19:53:18'),
(94, 3, NULL, '2026-01-18 20:27:01', '2026-01-18 20:27:01'),
(95, 3, NULL, '2026-01-18 20:27:01', '2026-01-18 20:27:01'),
(96, 20, NULL, '2026-01-18 20:35:11', '2026-01-18 20:35:11'),
(97, 20, NULL, '2026-01-18 20:35:11', '2026-01-18 20:35:11'),
(98, 3, NULL, '2026-01-18 20:39:16', '2026-01-18 20:39:16'),
(99, 3, NULL, '2026-01-18 20:39:16', '2026-01-18 20:39:16'),
(100, 7, 3, '2026-01-18 20:50:31', '2026-01-18 20:50:31'),
(101, 7, 3, '2026-01-18 20:50:31', '2026-01-18 20:50:31'),
(102, 20, 3, '2026-01-18 20:51:06', '2026-01-18 20:51:06'),
(103, 20, 3, '2026-01-18 20:51:06', '2026-01-18 20:51:06'),
(104, 20, NULL, '2026-01-19 18:44:55', '2026-01-19 18:44:55'),
(105, 20, NULL, '2026-01-19 18:44:56', '2026-01-19 18:44:56'),
(106, 20, NULL, '2026-02-02 04:30:21', '2026-02-02 04:30:21'),
(107, 20, NULL, '2026-02-02 04:30:21', '2026-02-02 04:30:21'),
(108, 20, 2, '2026-02-02 04:39:20', '2026-02-02 04:39:20'),
(109, 20, 2, '2026-02-02 04:39:20', '2026-02-02 04:39:20'),
(110, 21, 2, '2026-02-02 04:39:29', '2026-02-02 04:39:29'),
(111, 21, 2, '2026-02-02 04:39:29', '2026-02-02 04:39:29'),
(112, 20, 2, '2026-02-02 05:00:03', '2026-02-02 05:00:03'),
(113, 20, 2, '2026-02-02 05:00:03', '2026-02-02 05:00:03'),
(114, 20, 2, '2026-02-02 05:03:47', '2026-02-02 05:03:47'),
(115, 20, 2, '2026-02-02 05:03:47', '2026-02-02 05:03:47'),
(116, 20, 2, '2026-02-02 05:06:29', '2026-02-02 05:06:29'),
(117, 20, 2, '2026-02-02 05:06:29', '2026-02-02 05:06:29'),
(118, 20, 2, '2026-02-02 05:09:11', '2026-02-02 05:09:11'),
(119, 20, 2, '2026-02-02 05:09:11', '2026-02-02 05:09:11'),
(120, 20, 2, '2026-02-02 05:35:46', '2026-02-02 05:35:46'),
(121, 20, 2, '2026-02-02 05:35:46', '2026-02-02 05:35:46'),
(122, 20, 2, '2026-02-02 05:35:49', '2026-02-02 05:35:49'),
(123, 20, 2, '2026-02-02 05:35:49', '2026-02-02 05:35:49'),
(124, 20, 2, '2026-02-02 05:36:01', '2026-02-02 05:36:01'),
(125, 20, 2, '2026-02-02 05:36:01', '2026-02-02 05:36:01'),
(126, 1, NULL, '2026-02-02 05:38:23', '2026-02-02 05:38:23'),
(127, 1, NULL, '2026-02-02 05:38:23', '2026-02-02 05:38:23'),
(128, 14, NULL, '2026-02-02 17:11:28', '2026-02-02 17:11:28'),
(129, 14, NULL, '2026-02-02 17:11:28', '2026-02-02 17:11:28'),
(130, 10, 4, '2026-02-02 17:27:19', '2026-02-02 17:27:19'),
(131, 10, 4, '2026-02-02 17:27:19', '2026-02-02 17:27:19'),
(132, 19, 2, '2026-02-02 18:27:05', '2026-02-02 18:27:05'),
(133, 19, 2, '2026-02-02 18:27:06', '2026-02-02 18:27:06'),
(134, 20, NULL, '2026-02-03 00:53:33', '2026-02-03 00:53:33'),
(135, 20, NULL, '2026-02-03 00:53:34', '2026-02-03 00:53:34'),
(136, 5, NULL, '2026-02-03 00:53:38', '2026-02-03 00:53:38'),
(137, 5, NULL, '2026-02-03 00:53:38', '2026-02-03 00:53:38'),
(138, 21, NULL, '2026-02-03 19:13:49', '2026-02-03 19:13:49'),
(139, 21, NULL, '2026-02-03 19:13:49', '2026-02-03 19:13:49'),
(140, 14, NULL, '2026-02-03 23:02:05', '2026-02-03 23:02:05'),
(141, 14, NULL, '2026-02-03 23:02:05', '2026-02-03 23:02:05'),
(142, 19, 2, '2026-02-03 23:55:37', '2026-02-03 23:55:37'),
(143, 19, 2, '2026-02-03 23:55:37', '2026-02-03 23:55:37'),
(144, 3, 2, '2026-02-03 23:59:12', '2026-02-03 23:59:12'),
(145, 3, 2, '2026-02-03 23:59:12', '2026-02-03 23:59:12'),
(146, 17, 2, '2026-02-03 23:59:47', '2026-02-03 23:59:47'),
(147, 17, 2, '2026-02-03 23:59:47', '2026-02-03 23:59:47'),
(148, 4, 5, '2026-02-04 00:07:10', '2026-02-04 00:07:10'),
(149, 4, 5, '2026-02-04 00:07:10', '2026-02-04 00:07:10'),
(150, 8, 5, '2026-02-04 06:48:04', '2026-02-04 06:48:04'),
(151, 8, 5, '2026-02-04 06:48:05', '2026-02-04 06:48:05'),
(152, 8, 5, '2026-02-04 06:49:50', '2026-02-04 06:49:50'),
(153, 8, 5, '2026-02-04 06:49:50', '2026-02-04 06:49:50'),
(154, 3, 5, '2026-02-04 06:51:24', '2026-02-04 06:51:24'),
(155, 3, 5, '2026-02-04 06:51:24', '2026-02-04 06:51:24'),
(156, 3, 5, '2026-02-04 07:07:33', '2026-02-04 07:07:33'),
(157, 3, 5, '2026-02-04 07:07:33', '2026-02-04 07:07:33'),
(158, 3, 5, '2026-02-04 07:07:40', '2026-02-04 07:07:40'),
(159, 3, 5, '2026-02-04 07:07:40', '2026-02-04 07:07:40'),
(160, 3, 5, '2026-02-04 07:07:44', '2026-02-04 07:07:44'),
(161, 3, 5, '2026-02-04 07:07:44', '2026-02-04 07:07:44'),
(162, 3, 5, '2026-02-04 07:08:09', '2026-02-04 07:08:09'),
(163, 3, 5, '2026-02-04 07:08:09', '2026-02-04 07:08:09'),
(164, 4, 5, '2026-02-04 07:14:52', '2026-02-04 07:14:52'),
(165, 4, 5, '2026-02-04 07:14:52', '2026-02-04 07:14:52'),
(166, 4, 5, '2026-02-04 07:14:57', '2026-02-04 07:14:57'),
(167, 4, 5, '2026-02-04 07:14:57', '2026-02-04 07:14:57'),
(168, 2, 5, '2026-02-04 07:15:07', '2026-02-04 07:15:07'),
(169, 2, 5, '2026-02-04 07:15:07', '2026-02-04 07:15:07'),
(170, 2, 5, '2026-02-04 07:15:11', '2026-02-04 07:15:11'),
(171, 2, 5, '2026-02-04 07:15:11', '2026-02-04 07:15:11'),
(172, 16, 5, '2026-02-04 07:15:26', '2026-02-04 07:15:26'),
(173, 16, 5, '2026-02-04 07:15:26', '2026-02-04 07:15:26'),
(174, 16, 5, '2026-02-04 07:15:31', '2026-02-04 07:15:31'),
(175, 16, 5, '2026-02-04 07:15:31', '2026-02-04 07:15:31'),
(176, 1, 5, '2026-02-04 07:15:42', '2026-02-04 07:15:42'),
(177, 1, 5, '2026-02-04 07:15:42', '2026-02-04 07:15:42'),
(178, 1, 5, '2026-02-04 07:15:47', '2026-02-04 07:15:47'),
(179, 1, 5, '2026-02-04 07:15:47', '2026-02-04 07:15:47'),
(180, 4, 2, '2026-02-04 07:17:50', '2026-02-04 07:17:50'),
(181, 4, 2, '2026-02-04 07:17:50', '2026-02-04 07:17:50'),
(182, 4, 2, '2026-02-04 07:17:58', '2026-02-04 07:17:58'),
(183, 4, 2, '2026-02-04 07:17:58', '2026-02-04 07:17:58'),
(184, 3, 2, '2026-02-04 07:18:06', '2026-02-04 07:18:06'),
(185, 3, 2, '2026-02-04 07:18:06', '2026-02-04 07:18:06'),
(186, 3, 2, '2026-02-04 07:18:10', '2026-02-04 07:18:10'),
(187, 3, 2, '2026-02-04 07:18:10', '2026-02-04 07:18:10'),
(188, 16, 2, '2026-02-04 07:18:17', '2026-02-04 07:18:17'),
(189, 16, 2, '2026-02-04 07:18:17', '2026-02-04 07:18:17'),
(190, 16, 2, '2026-02-04 07:18:21', '2026-02-04 07:18:21'),
(191, 16, 2, '2026-02-04 07:18:21', '2026-02-04 07:18:21'),
(192, 2, 2, '2026-02-04 07:18:32', '2026-02-04 07:18:32'),
(193, 2, 2, '2026-02-04 07:18:32', '2026-02-04 07:18:32'),
(194, 2, 2, '2026-02-04 07:18:37', '2026-02-04 07:18:37'),
(195, 2, 2, '2026-02-04 07:18:37', '2026-02-04 07:18:37'),
(196, 16, 2, '2026-02-04 07:18:46', '2026-02-04 07:18:46'),
(197, 16, 2, '2026-02-04 07:18:46', '2026-02-04 07:18:46'),
(198, 1, 2, '2026-02-04 07:19:00', '2026-02-04 07:19:00'),
(199, 1, 2, '2026-02-04 07:19:00', '2026-02-04 07:19:00'),
(200, 1, 2, '2026-02-04 07:19:05', '2026-02-04 07:19:05'),
(201, 1, 2, '2026-02-04 07:19:05', '2026-02-04 07:19:05'),
(202, 3, 6, '2026-02-04 07:22:14', '2026-02-04 07:22:14'),
(203, 3, 6, '2026-02-04 07:22:14', '2026-02-04 07:22:14'),
(204, 3, 6, '2026-02-04 07:22:18', '2026-02-04 07:22:18'),
(205, 3, 6, '2026-02-04 07:22:18', '2026-02-04 07:22:18'),
(206, 16, 6, '2026-02-04 07:22:27', '2026-02-04 07:22:27'),
(207, 16, 6, '2026-02-04 07:22:27', '2026-02-04 07:22:27'),
(208, 16, 6, '2026-02-04 07:22:32', '2026-02-04 07:22:32'),
(209, 16, 6, '2026-02-04 07:22:32', '2026-02-04 07:22:32'),
(210, 3, 6, '2026-02-04 07:22:38', '2026-02-04 07:22:38'),
(211, 3, 6, '2026-02-04 07:22:38', '2026-02-04 07:22:38'),
(212, 4, 6, '2026-02-04 07:22:44', '2026-02-04 07:22:44'),
(213, 4, 6, '2026-02-04 07:22:44', '2026-02-04 07:22:44'),
(214, 4, 6, '2026-02-04 07:22:48', '2026-02-04 07:22:48'),
(215, 4, 6, '2026-02-04 07:22:48', '2026-02-04 07:22:48'),
(216, 2, 6, '2026-02-04 07:22:59', '2026-02-04 07:22:59'),
(217, 2, 6, '2026-02-04 07:22:59', '2026-02-04 07:22:59'),
(218, 2, 6, '2026-02-04 07:23:02', '2026-02-04 07:23:02'),
(219, 2, 6, '2026-02-04 07:23:02', '2026-02-04 07:23:02'),
(220, 16, 6, '2026-02-04 07:28:59', '2026-02-04 07:28:59'),
(221, 16, 6, '2026-02-04 07:28:59', '2026-02-04 07:28:59'),
(222, 14, 6, '2026-02-04 07:29:16', '2026-02-04 07:29:16'),
(223, 14, 6, '2026-02-04 07:29:17', '2026-02-04 07:29:17'),
(224, 14, 6, '2026-02-04 07:29:21', '2026-02-04 07:29:21'),
(225, 14, 6, '2026-02-04 07:29:21', '2026-02-04 07:29:21'),
(226, 14, 2, '2026-02-04 07:29:56', '2026-02-04 07:29:56'),
(227, 14, 2, '2026-02-04 07:29:56', '2026-02-04 07:29:56'),
(228, 14, 2, '2026-02-04 07:30:00', '2026-02-04 07:30:00'),
(229, 14, 2, '2026-02-04 07:30:00', '2026-02-04 07:30:00'),
(230, 14, 5, '2026-02-04 07:30:32', '2026-02-04 07:30:32'),
(231, 14, 5, '2026-02-04 07:30:32', '2026-02-04 07:30:32'),
(232, 14, 5, '2026-02-04 07:30:36', '2026-02-04 07:30:36'),
(233, 14, 5, '2026-02-04 07:30:36', '2026-02-04 07:30:36'),
(234, 3, 5, '2026-02-04 07:30:52', '2026-02-04 07:30:52'),
(235, 3, 5, '2026-02-04 07:30:52', '2026-02-04 07:30:52'),
(236, 3, 5, '2026-02-04 07:31:41', '2026-02-04 07:31:41'),
(237, 3, 5, '2026-02-04 07:31:41', '2026-02-04 07:31:41'),
(238, 3, 5, '2026-02-04 07:31:43', '2026-02-04 07:31:43'),
(239, 3, 5, '2026-02-04 07:31:43', '2026-02-04 07:31:43'),
(240, 3, 5, '2026-02-04 07:31:59', '2026-02-04 07:31:59'),
(241, 3, 5, '2026-02-04 07:31:59', '2026-02-04 07:31:59'),
(242, 3, 5, '2026-02-04 07:32:22', '2026-02-04 07:32:22'),
(243, 3, 5, '2026-02-04 07:32:22', '2026-02-04 07:32:22'),
(244, 3, 5, '2026-02-04 07:32:38', '2026-02-04 07:32:38'),
(245, 3, 5, '2026-02-04 07:32:38', '2026-02-04 07:32:38'),
(246, 3, 5, '2026-02-04 07:32:53', '2026-02-04 07:32:53'),
(247, 3, 5, '2026-02-04 07:32:53', '2026-02-04 07:32:53'),
(248, 3, 5, '2026-02-04 07:33:11', '2026-02-04 07:33:11'),
(249, 3, 5, '2026-02-04 07:33:11', '2026-02-04 07:33:11'),
(250, 3, 5, '2026-02-04 07:33:13', '2026-02-04 07:33:13'),
(251, 3, 5, '2026-02-04 07:33:13', '2026-02-04 07:33:13'),
(252, 3, 5, '2026-02-04 07:36:29', '2026-02-04 07:36:29'),
(253, 3, 5, '2026-02-04 07:36:29', '2026-02-04 07:36:29'),
(254, 3, 5, '2026-02-04 07:36:33', '2026-02-04 07:36:33'),
(255, 3, 5, '2026-02-04 07:36:33', '2026-02-04 07:36:33'),
(256, 3, 5, '2026-02-04 07:36:36', '2026-02-04 07:36:36'),
(257, 3, 5, '2026-02-04 07:36:36', '2026-02-04 07:36:36'),
(258, 3, 5, '2026-02-04 07:37:20', '2026-02-04 07:37:20'),
(259, 3, 5, '2026-02-04 07:37:20', '2026-02-04 07:37:20'),
(260, 3, 5, '2026-02-04 07:37:25', '2026-02-04 07:37:25'),
(261, 3, 5, '2026-02-04 07:37:25', '2026-02-04 07:37:25'),
(262, 16, 5, '2026-02-04 07:37:40', '2026-02-04 07:37:40'),
(263, 16, 5, '2026-02-04 07:37:40', '2026-02-04 07:37:40'),
(264, 19, 5, '2026-02-04 07:37:58', '2026-02-04 07:37:58'),
(265, 19, 5, '2026-02-04 07:37:58', '2026-02-04 07:37:58'),
(266, 19, 5, '2026-02-04 07:38:03', '2026-02-04 07:38:03'),
(267, 19, 5, '2026-02-04 07:38:03', '2026-02-04 07:38:03'),
(268, 20, NULL, '2026-02-04 17:31:07', '2026-02-04 17:31:07'),
(269, 20, NULL, '2026-02-04 17:31:07', '2026-02-04 17:31:07'),
(270, 3, 6, '2026-02-04 17:33:54', '2026-02-04 17:33:54'),
(271, 3, 6, '2026-02-04 17:33:54', '2026-02-04 17:33:54'),
(272, 3, 6, '2026-02-04 17:35:47', '2026-02-04 17:35:47'),
(273, 3, 6, '2026-02-04 17:35:47', '2026-02-04 17:35:47'),
(274, 3, 6, '2026-02-04 17:35:57', '2026-02-04 17:35:57'),
(275, 3, 6, '2026-02-04 17:35:57', '2026-02-04 17:35:57'),
(276, 3, 6, '2026-02-04 17:41:59', '2026-02-04 17:41:59'),
(277, 3, 6, '2026-02-04 17:41:59', '2026-02-04 17:41:59'),
(278, 3, 6, '2026-02-04 17:42:17', '2026-02-04 17:42:17'),
(279, 3, 6, '2026-02-04 17:42:17', '2026-02-04 17:42:17'),
(280, 3, 6, '2026-02-04 18:08:21', '2026-02-04 18:08:21'),
(281, 3, 6, '2026-02-04 18:08:21', '2026-02-04 18:08:21'),
(282, 2, 6, '2026-02-04 18:11:53', '2026-02-04 18:11:53'),
(283, 2, 6, '2026-02-04 18:11:53', '2026-02-04 18:11:53'),
(284, 2, 6, '2026-02-04 18:15:18', '2026-02-04 18:15:18'),
(285, 2, 6, '2026-02-04 18:15:18', '2026-02-04 18:15:18'),
(286, 3, 6, '2026-02-04 18:23:41', '2026-02-04 18:23:41'),
(287, 3, 6, '2026-02-04 18:23:41', '2026-02-04 18:23:41'),
(288, 3, 6, '2026-02-04 18:26:09', '2026-02-04 18:26:09'),
(289, 3, 6, '2026-02-04 18:26:09', '2026-02-04 18:26:09'),
(290, 3, 6, '2026-02-04 18:26:32', '2026-02-04 18:26:32'),
(291, 3, 6, '2026-02-04 18:26:32', '2026-02-04 18:26:32'),
(292, 3, 6, '2026-02-04 18:28:11', '2026-02-04 18:28:11'),
(293, 3, 6, '2026-02-04 18:28:11', '2026-02-04 18:28:11'),
(294, 3, 6, '2026-02-04 18:28:34', '2026-02-04 18:28:34'),
(295, 3, 6, '2026-02-04 18:28:34', '2026-02-04 18:28:34'),
(296, 3, 6, '2026-02-04 18:29:05', '2026-02-04 18:29:05'),
(297, 3, 6, '2026-02-04 18:29:05', '2026-02-04 18:29:05'),
(298, 3, 6, '2026-02-04 18:29:10', '2026-02-04 18:29:10'),
(299, 3, 6, '2026-02-04 18:29:10', '2026-02-04 18:29:10'),
(300, 3, 6, '2026-02-04 18:30:07', '2026-02-04 18:30:07'),
(301, 3, 6, '2026-02-04 18:30:07', '2026-02-04 18:30:07'),
(302, 3, 6, '2026-02-04 18:30:58', '2026-02-04 18:30:58'),
(303, 3, 6, '2026-02-04 18:30:58', '2026-02-04 18:30:58'),
(304, 3, 6, '2026-02-04 18:31:03', '2026-02-04 18:31:03'),
(305, 3, 6, '2026-02-04 18:31:03', '2026-02-04 18:31:03'),
(306, 3, 6, '2026-02-04 18:31:43', '2026-02-04 18:31:43'),
(307, 3, 6, '2026-02-04 18:31:43', '2026-02-04 18:31:43'),
(308, 3, 6, '2026-02-04 18:32:37', '2026-02-04 18:32:37'),
(309, 3, 6, '2026-02-04 18:32:37', '2026-02-04 18:32:37'),
(310, 21, 6, '2026-02-04 18:37:29', '2026-02-04 18:37:29'),
(311, 21, 6, '2026-02-04 18:37:29', '2026-02-04 18:37:29'),
(312, 8, 6, '2026-02-04 18:37:42', '2026-02-04 18:37:42'),
(313, 8, 6, '2026-02-04 18:37:42', '2026-02-04 18:37:42'),
(314, 8, 6, '2026-02-04 18:48:27', '2026-02-04 18:48:27'),
(315, 8, 6, '2026-02-04 18:48:27', '2026-02-04 18:48:27'),
(316, 8, 6, '2026-02-04 18:51:20', '2026-02-04 18:51:20'),
(317, 8, 6, '2026-02-04 18:51:20', '2026-02-04 18:51:20'),
(318, 8, 6, '2026-02-04 18:53:34', '2026-02-04 18:53:34'),
(319, 8, 6, '2026-02-04 18:53:34', '2026-02-04 18:53:34'),
(320, 8, 6, '2026-02-04 18:53:45', '2026-02-04 18:53:45'),
(321, 8, 6, '2026-02-04 18:53:45', '2026-02-04 18:53:45'),
(322, 8, 6, '2026-02-04 18:58:22', '2026-02-04 18:58:22'),
(323, 8, 6, '2026-02-04 18:58:22', '2026-02-04 18:58:22'),
(324, 8, 6, '2026-02-04 19:04:14', '2026-02-04 19:04:14'),
(325, 8, 6, '2026-02-04 19:04:14', '2026-02-04 19:04:14'),
(326, 8, 6, '2026-02-04 19:04:23', '2026-02-04 19:04:23'),
(327, 8, 6, '2026-02-04 19:04:23', '2026-02-04 19:04:23'),
(328, 8, 2, '2026-02-04 19:05:33', '2026-02-04 19:05:33'),
(329, 8, 2, '2026-02-04 19:05:33', '2026-02-04 19:05:33'),
(330, 8, 2, '2026-02-04 19:06:56', '2026-02-04 19:06:56'),
(331, 8, 2, '2026-02-04 19:06:56', '2026-02-04 19:06:56'),
(332, 3, 2, '2026-02-04 19:25:42', '2026-02-04 19:25:42'),
(333, 3, 2, '2026-02-04 19:25:43', '2026-02-04 19:25:43'),
(334, 8, 2, '2026-02-04 19:25:59', '2026-02-04 19:25:59'),
(335, 8, 2, '2026-02-04 19:25:59', '2026-02-04 19:25:59'),
(336, 19, NULL, '2026-02-05 01:07:40', '2026-02-05 01:07:40'),
(337, 19, NULL, '2026-02-05 01:07:40', '2026-02-05 01:07:40'),
(338, 3, 6, '2026-02-05 01:10:14', '2026-02-05 01:10:14'),
(339, 3, 6, '2026-02-05 01:10:14', '2026-02-05 01:10:14'),
(340, 7, 6, '2026-02-11 00:54:13', '2026-02-11 00:54:13'),
(341, 7, 6, '2026-02-11 00:54:13', '2026-02-11 00:54:13'),
(342, 3, 6, '2026-02-11 00:54:28', '2026-02-11 00:54:28'),
(343, 3, 6, '2026-02-11 00:54:28', '2026-02-11 00:54:28'),
(344, 3, 6, '2026-02-11 00:54:45', '2026-02-11 00:54:45'),
(345, 3, 6, '2026-02-11 00:54:45', '2026-02-11 00:54:45'),
(346, 3, 6, '2026-02-11 00:57:21', '2026-02-11 00:57:21'),
(347, 3, 6, '2026-02-11 00:57:21', '2026-02-11 00:57:21'),
(348, 3, 6, '2026-02-11 00:57:22', '2026-02-11 00:57:22'),
(349, 3, 6, '2026-02-11 00:57:23', '2026-02-11 00:57:23'),
(350, 3, 6, '2026-02-11 00:58:30', '2026-02-11 00:58:30'),
(351, 3, 6, '2026-02-11 00:58:30', '2026-02-11 00:58:30'),
(352, 3, 6, '2026-02-11 00:58:53', '2026-02-11 00:58:53'),
(353, 3, 6, '2026-02-11 00:58:53', '2026-02-11 00:58:53'),
(354, 3, 6, '2026-02-11 00:58:58', '2026-02-11 00:58:58'),
(355, 3, 6, '2026-02-11 00:58:58', '2026-02-11 00:58:58'),
(356, 3, 6, '2026-02-11 00:59:00', '2026-02-11 00:59:00'),
(357, 3, 6, '2026-02-11 00:59:00', '2026-02-11 00:59:00'),
(358, 3, 6, '2026-02-11 00:59:01', '2026-02-11 00:59:01'),
(359, 3, 6, '2026-02-11 00:59:01', '2026-02-11 00:59:01'),
(360, 3, 6, '2026-02-11 00:59:20', '2026-02-11 00:59:20'),
(361, 3, 6, '2026-02-11 00:59:20', '2026-02-11 00:59:20'),
(362, 19, 6, '2026-02-11 01:05:12', '2026-02-11 01:05:12'),
(363, 19, 6, '2026-02-11 01:05:12', '2026-02-11 01:05:12'),
(364, 3, 6, '2026-02-11 01:05:18', '2026-02-11 01:05:18'),
(365, 3, 6, '2026-02-11 01:05:18', '2026-02-11 01:05:18'),
(366, 3, 6, '2026-02-11 01:07:54', '2026-02-11 01:07:54'),
(367, 3, 6, '2026-02-11 01:07:54', '2026-02-11 01:07:54'),
(368, 3, 6, '2026-02-11 01:19:41', '2026-02-11 01:19:41'),
(369, 3, 6, '2026-02-11 01:19:41', '2026-02-11 01:19:41'),
(370, 3, 6, '2026-02-11 01:52:47', '2026-02-11 01:52:47'),
(371, 3, 6, '2026-02-11 01:52:47', '2026-02-11 01:52:47'),
(372, 3, 2, '2026-02-11 01:56:44', '2026-02-11 01:56:44'),
(373, 3, 2, '2026-02-11 01:56:44', '2026-02-11 01:56:44'),
(374, 3, 2, '2026-02-11 02:00:37', '2026-02-11 02:00:37'),
(375, 3, 2, '2026-02-11 02:00:37', '2026-02-11 02:00:37'),
(376, 4, 2, '2026-02-11 02:00:53', '2026-02-11 02:00:53'),
(377, 4, 2, '2026-02-11 02:00:53', '2026-02-11 02:00:53'),
(378, 19, 2, '2026-02-11 02:01:08', '2026-02-11 02:01:08'),
(379, 19, 2, '2026-02-11 02:01:08', '2026-02-11 02:01:08'),
(380, 19, 2, '2026-02-11 02:02:11', '2026-02-11 02:02:11'),
(381, 19, 2, '2026-02-11 02:02:11', '2026-02-11 02:02:11'),
(382, 3, 2, '2026-02-11 02:02:20', '2026-02-11 02:02:20'),
(383, 3, 2, '2026-02-11 02:02:20', '2026-02-11 02:02:20'),
(384, 3, 2, '2026-02-11 02:03:52', '2026-02-11 02:03:52'),
(385, 3, 2, '2026-02-11 02:03:52', '2026-02-11 02:03:52'),
(386, 19, 2, '2026-02-11 02:04:12', '2026-02-11 02:04:12'),
(387, 19, 2, '2026-02-11 02:04:12', '2026-02-11 02:04:12'),
(388, 3, 2, '2026-02-11 02:04:19', '2026-02-11 02:04:19'),
(389, 3, 2, '2026-02-11 02:04:19', '2026-02-11 02:04:19'),
(390, 3, 2, '2026-02-11 02:05:30', '2026-02-11 02:05:30'),
(391, 3, 2, '2026-02-11 02:05:30', '2026-02-11 02:05:30'),
(392, 3, 2, '2026-02-11 02:05:43', '2026-02-11 02:05:43'),
(393, 3, 2, '2026-02-11 02:05:43', '2026-02-11 02:05:43'),
(394, 3, 2, '2026-02-11 02:06:39', '2026-02-11 02:06:39'),
(395, 3, 2, '2026-02-11 02:06:39', '2026-02-11 02:06:39'),
(396, 3, 2, '2026-02-11 02:07:17', '2026-02-11 02:07:17'),
(397, 3, 2, '2026-02-11 02:07:17', '2026-02-11 02:07:17'),
(398, 3, 2, '2026-02-11 02:11:16', '2026-02-11 02:11:16'),
(399, 3, 2, '2026-02-11 02:11:16', '2026-02-11 02:11:16'),
(400, 3, 2, '2026-02-11 02:11:48', '2026-02-11 02:11:48'),
(401, 3, 2, '2026-02-11 02:11:48', '2026-02-11 02:11:48'),
(402, 3, 2, '2026-02-11 02:14:39', '2026-02-11 02:14:39'),
(403, 3, 2, '2026-02-11 02:14:39', '2026-02-11 02:14:39'),
(404, 3, 6, '2026-02-11 02:15:49', '2026-02-11 02:15:49'),
(405, 3, 6, '2026-02-11 02:15:50', '2026-02-11 02:15:50'),
(406, 2, 6, '2026-02-11 02:15:56', '2026-02-11 02:15:56'),
(407, 2, 6, '2026-02-11 02:15:56', '2026-02-11 02:15:56'),
(408, 2, 6, '2026-02-11 02:16:07', '2026-02-11 02:16:07'),
(409, 2, 6, '2026-02-11 02:16:07', '2026-02-11 02:16:07'),
(410, 2, 6, '2026-02-11 02:18:01', '2026-02-11 02:18:01'),
(411, 2, 6, '2026-02-11 02:18:01', '2026-02-11 02:18:01'),
(412, 3, 6, '2026-02-11 02:18:45', '2026-02-11 02:18:45'),
(413, 3, 6, '2026-02-11 02:18:45', '2026-02-11 02:18:45'),
(414, 3, 6, '2026-02-11 02:18:56', '2026-02-11 02:18:56'),
(415, 3, 6, '2026-02-11 02:18:56', '2026-02-11 02:18:56'),
(416, 3, 6, '2026-02-11 02:19:08', '2026-02-11 02:19:08'),
(417, 3, 6, '2026-02-11 02:19:08', '2026-02-11 02:19:08'),
(418, 2, 6, '2026-02-11 02:27:36', '2026-02-11 02:27:36'),
(419, 2, 6, '2026-02-11 02:27:36', '2026-02-11 02:27:36'),
(420, 2, 6, '2026-02-11 02:27:46', '2026-02-11 02:27:46'),
(421, 2, 6, '2026-02-11 02:27:46', '2026-02-11 02:27:46'),
(422, 3, 2, '2026-02-11 02:28:15', '2026-02-11 02:28:15'),
(423, 3, 2, '2026-02-11 02:28:15', '2026-02-11 02:28:15'),
(424, 3, 2, '2026-02-11 02:28:19', '2026-02-11 02:28:19'),
(425, 3, 2, '2026-02-11 02:28:19', '2026-02-11 02:28:19'),
(426, 3, 2, '2026-02-11 02:28:27', '2026-02-11 02:28:27'),
(427, 3, 2, '2026-02-11 02:28:27', '2026-02-11 02:28:27'),
(428, 3, 6, '2026-02-11 02:29:20', '2026-02-11 02:29:20'),
(429, 3, 6, '2026-02-11 02:29:20', '2026-02-11 02:29:20'),
(430, 16, 6, '2026-02-11 02:29:33', '2026-02-11 02:29:33'),
(431, 16, 6, '2026-02-11 02:29:33', '2026-02-11 02:29:33'),
(432, 16, 6, '2026-02-11 02:29:44', '2026-02-11 02:29:44'),
(433, 16, 6, '2026-02-11 02:29:45', '2026-02-11 02:29:45'),
(434, 16, 6, '2026-02-11 02:30:00', '2026-02-11 02:30:00'),
(435, 16, 6, '2026-02-11 02:30:00', '2026-02-11 02:30:00'),
(436, 16, 6, '2026-02-11 02:30:09', '2026-02-11 02:30:09'),
(437, 16, 6, '2026-02-11 02:30:09', '2026-02-11 02:30:09'),
(438, 16, 2, '2026-02-11 02:31:10', '2026-02-11 02:31:10'),
(439, 16, 2, '2026-02-11 02:31:10', '2026-02-11 02:31:10'),
(440, 16, 2, '2026-02-11 02:31:31', '2026-02-11 02:31:31'),
(441, 16, 2, '2026-02-11 02:31:31', '2026-02-11 02:31:31'),
(442, 16, 6, '2026-02-11 02:32:08', '2026-02-11 02:32:08'),
(443, 16, 6, '2026-02-11 02:32:08', '2026-02-11 02:32:08'),
(444, 16, 6, '2026-02-11 02:32:13', '2026-02-11 02:32:13'),
(445, 16, 6, '2026-02-11 02:32:13', '2026-02-11 02:32:13'),
(446, 16, 6, '2026-02-11 02:32:18', '2026-02-11 02:32:18'),
(447, 16, 6, '2026-02-11 02:32:18', '2026-02-11 02:32:18'),
(448, 3, 6, '2026-02-11 02:32:29', '2026-02-11 02:32:29'),
(449, 3, 6, '2026-02-11 02:32:29', '2026-02-11 02:32:29'),
(450, 16, 6, '2026-02-11 02:32:37', '2026-02-11 02:32:37'),
(451, 16, 6, '2026-02-11 02:32:37', '2026-02-11 02:32:37'),
(452, 16, 6, '2026-02-11 02:35:51', '2026-02-11 02:35:51'),
(453, 16, 6, '2026-02-11 02:35:51', '2026-02-11 02:35:51'),
(454, 2, 6, '2026-02-11 02:36:20', '2026-02-11 02:36:20'),
(455, 2, 6, '2026-02-11 02:36:20', '2026-02-11 02:36:20'),
(456, 2, 6, '2026-02-11 02:39:58', '2026-02-11 02:39:58'),
(457, 2, 6, '2026-02-11 02:39:58', '2026-02-11 02:39:58'),
(458, 19, 6, '2026-02-11 02:40:05', '2026-02-11 02:40:05'),
(459, 19, 6, '2026-02-11 02:40:05', '2026-02-11 02:40:05'),
(460, 19, 6, '2026-02-11 02:40:14', '2026-02-11 02:40:14'),
(461, 19, 6, '2026-02-11 02:40:15', '2026-02-11 02:40:15'),
(462, 8, 6, '2026-02-11 02:40:24', '2026-02-11 02:40:24'),
(463, 8, 6, '2026-02-11 02:40:24', '2026-02-11 02:40:24'),
(464, 8, 6, '2026-02-11 02:40:34', '2026-02-11 02:40:34'),
(465, 8, 6, '2026-02-11 02:40:34', '2026-02-11 02:40:34'),
(466, 3, 6, '2026-02-11 02:41:38', '2026-02-11 02:41:38'),
(467, 3, 6, '2026-02-11 02:41:38', '2026-02-11 02:41:38'),
(468, 3, 6, '2026-02-11 02:42:52', '2026-02-11 02:42:52'),
(469, 3, 6, '2026-02-11 02:42:52', '2026-02-11 02:42:52'),
(470, 3, 6, '2026-02-11 02:42:59', '2026-02-11 02:42:59'),
(471, 3, 6, '2026-02-11 02:42:59', '2026-02-11 02:42:59'),
(472, 3, 6, '2026-02-11 02:43:17', '2026-02-11 02:43:17'),
(473, 3, 6, '2026-02-11 02:43:17', '2026-02-11 02:43:17'),
(474, 3, 6, '2026-02-11 02:43:22', '2026-02-11 02:43:22'),
(475, 3, 6, '2026-02-11 02:43:22', '2026-02-11 02:43:22'),
(476, 3, 6, '2026-02-11 02:43:30', '2026-02-11 02:43:30'),
(477, 3, 6, '2026-02-11 02:43:30', '2026-02-11 02:43:30'),
(478, 3, 6, '2026-02-11 02:43:34', '2026-02-11 02:43:34'),
(479, 3, 6, '2026-02-11 02:43:34', '2026-02-11 02:43:34'),
(480, 3, 6, '2026-02-11 02:43:49', '2026-02-11 02:43:49'),
(481, 3, 6, '2026-02-11 02:43:49', '2026-02-11 02:43:49'),
(482, 3, 6, '2026-02-11 02:44:23', '2026-02-11 02:44:23'),
(483, 3, 6, '2026-02-11 02:44:23', '2026-02-11 02:44:23'),
(484, 3, 6, '2026-02-11 02:50:25', '2026-02-11 02:50:25'),
(485, 3, 6, '2026-02-11 02:50:25', '2026-02-11 02:50:25'),
(486, 16, 6, '2026-02-11 02:50:33', '2026-02-11 02:50:33'),
(487, 16, 6, '2026-02-11 02:50:33', '2026-02-11 02:50:33'),
(488, 3, NULL, '2026-02-11 02:50:45', '2026-02-11 02:50:45'),
(489, 3, NULL, '2026-02-11 02:50:45', '2026-02-11 02:50:45'),
(490, 3, NULL, '2026-02-11 02:53:32', '2026-02-11 02:53:32'),
(491, 3, NULL, '2026-02-11 02:53:32', '2026-02-11 02:53:32'),
(492, 3, 5, '2026-02-11 03:05:38', '2026-02-11 03:05:38'),
(493, 3, 5, '2026-02-11 03:05:38', '2026-02-11 03:05:38'),
(494, 3, 5, '2026-02-11 03:05:44', '2026-02-11 03:05:44'),
(495, 3, 5, '2026-02-11 03:05:44', '2026-02-11 03:05:44'),
(496, 16, 5, '2026-02-11 03:05:52', '2026-02-11 03:05:52'),
(497, 16, 5, '2026-02-11 03:05:52', '2026-02-11 03:05:52'),
(498, 16, 5, '2026-02-11 03:05:57', '2026-02-11 03:05:57'),
(499, 16, 5, '2026-02-11 03:05:57', '2026-02-11 03:05:57'),
(500, 3, 5, '2026-02-11 03:06:02', '2026-02-11 03:06:02'),
(501, 3, 5, '2026-02-11 03:06:02', '2026-02-11 03:06:02'),
(502, 3, NULL, '2026-02-11 03:09:39', '2026-02-11 03:09:39'),
(503, 3, NULL, '2026-02-11 03:09:39', '2026-02-11 03:09:39'),
(504, 3, NULL, '2026-02-11 03:13:46', '2026-02-11 03:13:46'),
(505, 3, NULL, '2026-02-11 03:13:46', '2026-02-11 03:13:46'),
(506, 3, 5, '2026-02-11 21:32:33', '2026-02-11 21:32:33'),
(507, 3, 5, '2026-02-11 21:32:34', '2026-02-11 21:32:34'),
(508, 19, 5, '2026-02-11 21:32:46', '2026-02-11 21:32:46'),
(509, 19, 5, '2026-02-11 21:32:46', '2026-02-11 21:32:46'),
(510, 19, 5, '2026-02-11 21:32:54', '2026-02-11 21:32:54'),
(511, 19, 5, '2026-02-11 21:32:54', '2026-02-11 21:32:54'),
(512, 2, 2, '2026-02-12 05:38:49', '2026-02-12 05:38:49'),
(513, 2, 2, '2026-02-12 05:38:50', '2026-02-12 05:38:50'),
(514, 2, 2, '2026-02-12 05:38:57', '2026-02-12 05:38:57'),
(515, 2, 2, '2026-02-12 05:38:57', '2026-02-12 05:38:57'),
(516, 3, 2, '2026-02-12 05:40:35', '2026-02-12 05:40:35'),
(517, 3, 2, '2026-02-12 05:40:35', '2026-02-12 05:40:35'),
(518, 2, 2, '2026-02-12 05:42:11', '2026-02-12 05:42:11'),
(519, 2, 2, '2026-02-12 05:42:11', '2026-02-12 05:42:11'),
(520, 16, 2, '2026-02-12 05:43:53', '2026-02-12 05:43:53'),
(521, 16, 2, '2026-02-12 05:43:53', '2026-02-12 05:43:53'),
(522, 15, 2, '2026-02-12 05:44:06', '2026-02-12 05:44:06'),
(523, 15, 2, '2026-02-12 05:44:06', '2026-02-12 05:44:06'),
(524, 15, 2, '2026-02-12 05:44:16', '2026-02-12 05:44:16'),
(525, 15, 2, '2026-02-12 05:44:16', '2026-02-12 05:44:16'),
(526, 15, 2, '2026-02-12 05:44:22', '2026-02-12 05:44:22'),
(527, 15, 2, '2026-02-12 05:44:22', '2026-02-12 05:44:22'),
(528, 2, 2, '2026-02-12 05:46:07', '2026-02-12 05:46:07'),
(529, 2, 2, '2026-02-12 05:46:07', '2026-02-12 05:46:07'),
(530, 4, NULL, '2026-02-12 05:56:07', '2026-02-12 05:56:07'),
(531, 4, NULL, '2026-02-12 05:56:08', '2026-02-12 05:56:08'),
(532, 16, NULL, '2026-02-12 06:22:53', '2026-02-12 06:22:53'),
(533, 16, NULL, '2026-02-12 06:22:53', '2026-02-12 06:22:53'),
(534, 18, 2, '2026-02-12 18:16:27', '2026-02-12 18:16:27'),
(535, 18, 2, '2026-02-12 18:16:28', '2026-02-12 18:16:28'),
(536, 18, 2, '2026-02-12 18:16:39', '2026-02-12 18:16:39'),
(537, 18, 2, '2026-02-12 18:16:39', '2026-02-12 18:16:39'),
(538, 18, 2, '2026-02-12 18:16:47', '2026-02-12 18:16:47'),
(539, 18, 2, '2026-02-12 18:16:47', '2026-02-12 18:16:47'),
(540, 18, 6, '2026-02-12 18:18:17', '2026-02-12 18:18:17'),
(541, 18, 6, '2026-02-12 18:18:17', '2026-02-12 18:18:17'),
(542, 18, 6, '2026-02-12 18:18:26', '2026-02-12 18:18:26'),
(543, 18, 6, '2026-02-12 18:18:26', '2026-02-12 18:18:26'),
(544, 18, 2, '2026-02-12 18:18:32', '2026-02-12 18:18:32'),
(545, 18, 2, '2026-02-12 18:18:32', '2026-02-12 18:18:32'),
(546, 18, 2, '2026-02-12 18:18:38', '2026-02-12 18:18:38'),
(547, 18, 2, '2026-02-12 18:18:38', '2026-02-12 18:18:38'),
(548, 18, 6, '2026-02-12 18:18:44', '2026-02-12 18:18:44'),
(549, 18, 6, '2026-02-12 18:18:44', '2026-02-12 18:18:44'),
(550, 4, 2, '2026-02-12 18:37:57', '2026-02-12 18:37:57'),
(551, 4, 2, '2026-02-12 18:37:57', '2026-02-12 18:37:57'),
(552, 21, 2, '2026-02-12 18:38:08', '2026-02-12 18:38:08'),
(553, 21, 2, '2026-02-12 18:38:08', '2026-02-12 18:38:08'),
(554, 21, 2, '2026-02-12 18:38:14', '2026-02-12 18:38:14'),
(555, 21, 2, '2026-02-12 18:38:14', '2026-02-12 18:38:14'),
(556, 21, 2, '2026-02-12 18:38:25', '2026-02-12 18:38:25'),
(557, 21, 2, '2026-02-12 18:38:25', '2026-02-12 18:38:25'),
(558, 13, 2, '2026-02-12 18:50:46', '2026-02-12 18:50:46'),
(559, 13, 2, '2026-02-12 18:50:46', '2026-02-12 18:50:46'),
(560, 15, 2, '2026-02-12 18:59:58', '2026-02-12 18:59:58'),
(561, 15, 2, '2026-02-12 18:59:58', '2026-02-12 18:59:58'),
(562, 15, 2, '2026-02-12 19:00:03', '2026-02-12 19:00:03'),
(563, 15, 2, '2026-02-12 19:00:03', '2026-02-12 19:00:03');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` bigint UNSIGNED NOT NULL,
  `name_genre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name_genre`, `created_at`, `updated_at`) VALUES
(1, 'Action', '2026-01-14 07:48:11', '2026-01-14 07:48:11'),
(2, 'Horror', '2026-01-14 07:48:11', '2026-01-14 07:48:11'),
(3, 'Romance', '2026-01-14 07:48:11', '2026-01-14 07:48:11'),
(4, 'Thriller', '2026-01-14 07:48:11', '2026-01-14 07:48:11');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `sender_type` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `type` enum('chat','discussion') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'discussion',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `sender_type`, `body`, `is_read`, `read_at`, `type`, `created_at`, `updated_at`) VALUES
(1, 3, 'user', 'hi', 0, NULL, 'discussion', '2026-01-14 20:20:03', '2026-01-14 20:20:03'),
(2, 2, 'user', 'haii', 0, NULL, 'discussion', '2026-01-14 20:21:05', '2026-01-14 20:21:05'),
(5, 3, 'user', 'salam', 0, NULL, 'discussion', '2026-01-18 20:47:08', '2026-01-18 20:47:08'),
(7, 2, 'user', 'hai', 0, NULL, 'discussion', '2026-02-02 04:40:06', '2026-02-02 04:40:06'),
(8, 4, 'user', 'p', 0, NULL, 'discussion', '2026-02-02 17:27:39', '2026-02-02 17:27:39'),
(9, 2, 'user', 'hi', 0, NULL, 'discussion', '2026-02-04 00:00:50', '2026-02-04 00:00:50'),
(10, 2, 'user', 'bagaimana movie dear nathan?', 0, NULL, 'discussion', '2026-02-04 00:02:06', '2026-02-04 00:02:06'),
(11, 5, 'user', 'baik', 1, '2026-02-11 04:40:35', 'discussion', '2026-02-04 00:05:45', '2026-02-11 04:40:35'),
(12, 5, 'user', 'sgt bagus', 1, '2026-02-11 04:40:35', 'discussion', '2026-02-04 00:06:09', '2026-02-11 04:40:35'),
(17, 6, 'user', 'halo', 0, NULL, 'discussion', '2026-02-11 04:58:26', '2026-02-11 04:58:26'),
(20, 6, 'user', 'hai', 1, '2026-02-11 05:35:50', 'chat', '2026-02-11 05:35:16', '2026-02-11 05:35:50'),
(21, 6, 'admin', 'iya, ada yang ingin saya bantu?', 0, NULL, 'chat', '2026-02-11 05:35:57', '2026-02-11 05:35:57'),
(22, 2, 'user', 'admin', 1, '2026-02-11 21:19:34', 'chat', '2026-02-11 21:18:56', '2026-02-11 21:19:34'),
(23, 2, 'user', 'permisi', 1, '2026-02-11 21:26:36', 'chat', '2026-02-11 21:26:26', '2026-02-11 21:26:36'),
(24, 5, 'user', 'admin', 1, '2026-02-11 21:36:46', 'chat', '2026-02-11 21:31:18', '2026-02-11 21:36:46'),
(25, 5, 'admin', 'iya, ada yang bisa saya bantu?', 0, NULL, 'chat', '2026-02-11 21:49:18', '2026-02-11 21:49:18'),
(26, 5, 'user', 'apakah ada film aojdaihda', 1, '2026-02-11 22:18:17', 'chat', '2026-02-11 22:18:07', '2026-02-11 22:18:17'),
(27, 5, 'admin', 'maaf, kami belum menyediakan', 0, NULL, 'chat', '2026-02-11 22:18:31', '2026-02-11 22:18:31'),
(28, 2, 'user', 'p', 1, '2026-02-11 23:13:15', 'chat', '2026-02-11 23:04:01', '2026-02-11 23:13:15'),
(29, 2, 'admin', 'iya, ada yang ingin saya bantu?', 0, NULL, 'chat', '2026-02-11 23:13:32', '2026-02-11 23:13:32'),
(30, 2, 'user', 'tidak jadi', 1, '2026-02-11 23:14:01', 'chat', '2026-02-11 23:13:53', '2026-02-11 23:14:01'),
(31, 6, 'user', 'tidak', 1, '2026-02-12 05:50:01', 'chat', '2026-02-12 05:49:53', '2026-02-12 05:50:01'),
(32, 6, 'admin', 'oke', 0, NULL, 'chat', '2026-02-12 05:50:09', '2026-02-12 05:50:09'),
(33, 6, 'user', 'iya', 1, '2026-02-12 18:19:21', 'chat', '2026-02-12 18:18:55', '2026-02-12 18:19:21'),
(34, 6, 'admin', 'ok', 0, NULL, 'chat', '2026-02-12 18:19:32', '2026-02-12 18:19:32');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(16, '0001_01_01_000000_create_users_table', 1),
(17, '0001_01_01_000001_create_cache_table', 1),
(18, '0001_01_01_000002_create_jobs_table', 1),
(19, '2025_12_10_020000_create_genres_table', 1),
(20, '2025_12_10_020100_create_countries_table', 1),
(21, '2025_12_10_020200_create_actors_table', 1),
(22, '2025_12_10_020300_create_films_table', 1),
(23, '2025_12_10_020400_create_actor_film_table', 1),
(24, '2025_12_12_041133_add_trailer_to_films_table', 1),
(25, '2025_12_12_041919_add_description_to_films_table', 1),
(26, '2026_01_04_042858_create_user_homes_table', 1),
(27, '2026_01_04_071237_add_photo_to_actors_table', 1),
(28, '2026_01_07_034104_create_messages_table', 1),
(29, '2026_01_07_034424_add_is_admin_to_users_table', 1),
(30, '2026_01_14_add_parent_id_to_messages_table', 1),
(31, '2026_01_16_040754_create_film_views_table', 2),
(32, '2026_02_02_120748_create_film_comments_table', 3),
(33, '2026_02_04_133957_create_ratings_table', 4),
(35, '2026_02_05_014417_create_comments_table', 5),
(36, '2026_02_11_092243_create_comment_likes_table', 6),
(37, '2026_02_11_103442_add_chat_fields_to_messages_table', 7),
(38, '2026_02_11_120943_add_type_to_messages_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `film_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `film_id`, `rating`, `created_at`, `updated_at`) VALUES
(1, 5, 3, 5, '2026-02-04 06:57:20', '2026-02-04 07:07:44'),
(2, 5, 4, 4, '2026-02-04 07:14:57', '2026-02-04 07:14:57'),
(3, 5, 2, 5, '2026-02-04 07:15:11', '2026-02-04 07:15:11'),
(4, 5, 16, 5, '2026-02-04 07:15:31', '2026-02-04 07:15:31'),
(5, 5, 1, 5, '2026-02-04 07:15:46', '2026-02-04 07:15:46'),
(6, 2, 4, 3, '2026-02-04 07:17:58', '2026-02-04 07:17:58'),
(7, 2, 3, 4, '2026-02-04 07:18:09', '2026-02-04 07:18:09'),
(8, 2, 16, 2, '2026-02-04 07:18:21', '2026-02-04 07:18:21'),
(9, 2, 2, 5, '2026-02-04 07:18:37', '2026-02-04 07:18:37'),
(10, 2, 1, 3, '2026-02-04 07:19:04', '2026-02-04 07:19:04'),
(11, 6, 3, 4, '2026-02-04 07:22:18', '2026-02-04 07:22:18'),
(12, 6, 16, 4, '2026-02-04 07:22:31', '2026-02-04 07:22:31'),
(13, 6, 4, 4, '2026-02-04 07:22:48', '2026-02-04 07:22:48'),
(14, 6, 2, 4, '2026-02-04 07:23:02', '2026-02-04 07:23:02'),
(15, 6, 14, 3, '2026-02-04 07:29:20', '2026-02-04 07:29:20'),
(16, 2, 14, 2, '2026-02-04 07:30:00', '2026-02-04 07:30:00'),
(17, 5, 14, 4, '2026-02-04 07:30:36', '2026-02-04 07:30:36'),
(18, 5, 19, 3, '2026-02-04 07:38:03', '2026-02-04 07:38:03'),
(19, 2, 8, 4, '2026-02-04 19:06:55', '2026-02-04 19:06:55'),
(20, 2, 18, 2, '2026-02-12 18:16:38', '2026-02-12 18:16:38'),
(21, 2, 21, 4, '2026-02-12 18:38:14', '2026-02-12 18:38:14'),
(22, 2, 15, 4, '2026-02-12 19:00:02', '2026-02-12 19:00:02');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('D8dNICkf3oQjaVCYjFMicTLTFINvotQBEUGw5nkp', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWFNjUkZCbThCcllvRDUxZDluSWwxRmNSSDlIb2poRnJhVkpWZjZGcCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9maWxtcy8xNSI7czo1OiJyb3V0ZSI7czoxNzoicHVibGljLmZpbG1zLnNob3ciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1770948003),
('dGQY7InrWAYs0i4OmymMO7j8x7bn1ZB4vXx1hBMN', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiR3FnRFRTbVAyMTRhNXlZMmVxRGxRMjh4ZEQzbk1zVzM2R3d5WHp2ciI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3VzZXIvaG9tZSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvdXNlci9ob21lIjtzOjU6InJvdXRlIjtzOjk6InVzZXIuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7fQ==', 1770948026);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name_users` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name_users`, `email`, `password`, `is_admin`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@mail.com', '$2y$12$1inwBA0PFE8Rnlo5Vd0XzOuiMAd3Yzz0PEYf5K9FrPRzjhVo4AOdK', 0, 'admin', '2026-01-14 07:14:35', '2026-01-14 07:23:37'),
(2, 'User', 'user@mail.com', '$2y$12$cC5OlNGqxpjNuX3dYttdcOGhMy0opj/xE8yu8eJkYDzIfk3/j/CfS', 0, 'user', '2026-01-14 07:14:49', '2026-01-14 07:24:03'),
(3, 'zara', 'zara@gmail.com', '$2y$12$mYYmQUKhvEISifqaTVjPweyx9BOf8PQ8lfqo2yoWv.xTOvNOsj5fm', 0, 'user', '2026-01-14 08:13:05', '2026-01-14 08:13:05'),
(4, 'zaraa', 'zaraa@gmail.com', '$2y$12$KNIHhdYaafKOjSigxFiLhuE4w.OEYJCX3RQGCxpbB.TalTvJFyw.a', 0, 'user', '2026-02-02 17:27:11', '2026-02-02 17:27:11'),
(5, 'user2', 'user2@gmail.com', '$2y$12$8mKC98m7C6wzY8R/M7U/LOyEEhSMUX.pGSq6hMHUYRMgL72quICoO', 0, 'user', '2026-02-04 00:04:36', '2026-02-04 00:04:36'),
(6, 'valerie', 'valerie@gmail.com', '$2y$12$TEMhnlSycs2Uml6hroPaO.ApBhFuZc2dhDzoWU83xg62AiDZsdo12', 0, 'user', '2026-02-04 07:21:59', '2026-02-04 07:21:59');

-- --------------------------------------------------------

--
-- Table structure for table `user_homes`
--

CREATE TABLE `user_homes` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `actor_film`
--
ALTER TABLE `actor_film`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `actor_film_film_id_actor_id_unique` (`film_id`,`actor_id`),
  ADD KEY `actor_film_actor_id_foreign` (`actor_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_film_id_foreign` (`film_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `comment_likes`
--
ALTER TABLE `comment_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `comment_likes_comment_id_user_id_unique` (`comment_id`,`user_id`),
  ADD KEY `comment_likes_user_id_foreign` (`user_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`),
  ADD KEY `films_genre_id_foreign` (`genre_id`),
  ADD KEY `films_country_id_foreign` (`country_id`);

--
-- Indexes for table `film_comments`
--
ALTER TABLE `film_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `film_comments_film_id_foreign` (`film_id`),
  ADD KEY `film_comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `film_views`
--
ALTER TABLE `film_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `film_views_film_id_foreign` (`film_id`),
  ADD KEY `film_views_user_id_foreign` (`user_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ratings_user_id_foreign` (`user_id`),
  ADD KEY `ratings_film_id_foreign` (`film_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_homes`
--
ALTER TABLE `user_homes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actors`
--
ALTER TABLE `actors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `actor_film`
--
ALTER TABLE `actor_film`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `comment_likes`
--
ALTER TABLE `comment_likes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `films`
--
ALTER TABLE `films`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `film_comments`
--
ALTER TABLE `film_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `film_views`
--
ALTER TABLE `film_views`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=564;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_homes`
--
ALTER TABLE `user_homes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `actor_film`
--
ALTER TABLE `actor_film`
  ADD CONSTRAINT `actor_film_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `actor_film_film_id_foreign` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_film_id_foreign` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comment_likes`
--
ALTER TABLE `comment_likes`
  ADD CONSTRAINT `comment_likes_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comment_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `films`
--
ALTER TABLE `films`
  ADD CONSTRAINT `films_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `films_genre_id_foreign` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `film_comments`
--
ALTER TABLE `film_comments`
  ADD CONSTRAINT `film_comments_film_id_foreign` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `film_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `film_views`
--
ALTER TABLE `film_views`
  ADD CONSTRAINT `film_views_film_id_foreign` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `film_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_film_id_foreign` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
