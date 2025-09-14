-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Agu 2025 pada 07.16
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `admin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `content_full` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `title`, `content`, `content_full`, `image`, `image2`, `created_at`, `updated_at`) VALUES
(4, 'Learning a New Skill: Eco Printing Technique', 'YCI is very well known as an organisation that provides handicraft skills training for its residents, we also want to take part in developing the eco-products. It means a natural printing technique using leaves and flowers becomes a relevant skill to learn by our residents.', 'YCI is very well known as an organisation that provides handicraft skills training for its residents, we also want to take part in developing the eco-products. It means a natural printing technique using leaves and flowers becomes a relevant skill to learn by our residents. Eco prints use natural materials that can be renewed and do not require heavy industrial processes or hazardous chemicals and toxins, making them safe for the environment and human health.\r\n\r\nWe appreciated Rumah Kencana, a volunteer community that delivers the training to our residents. We plan to apply this technique to enrich the value of our handicraft products, becoming an environmentally friendly and sustainable choice for those who want to have unique products with high aesthetic value.', '1754626201_Ecoprint.JPG', '1754626201_Ecoprint2.jpg', '2025-08-08 04:10:01', '2025-08-08 04:10:01'),
(5, 'Inclusive Collaboration with Coding Bee Academy', 'Together with Coding Bee Academy, YCI highlighted the \"Technology for All\" as the spirit of the collaboration in providing coding training for our residents. This program aims to provide opportunities to develop coding skills and to give more opportunities for PWD to work in the field of information technology.', 'Together with Coding Bee Academy, YCI highlighted the \"Technology for All\" as the spirit of the collaboration in providing coding training for our residents. This program aims to provide opportunities to develop coding skills and to give more opportunities for PWD to work in the field of information technology. Residents attended the comprehensive coding training, including an introduction to programming languages and web development.\r\n\r\nWe hope that this program can be an inspiration and a very good example for the education sectors on how to give opportunities for PWD to learn the skills that support them for being able to achieve independent living in the future where technology is taking an important role in breaking the obstacles or limitations faced by PWD.', '1754626431_Coding bee.jpeg', '1754626431_Coding bee2.jpeg', '2025-08-08 04:13:51', '2025-08-08 04:13:51'),
(6, 'Global Accessibility Awareness Day (GAAD) at the Ascott Jakarta', 'Jakarta, May 14, 2025 – We had a wonderful opportunity to share our best practices in supporting Persons With Disabilities (PWD) at the Global Accessibility Awareness Day (GAAD) event at the Ascott Jakarta. This event aims to increase awareness and understanding of the importance of accessibility for everyone in the hospitality industry environment.', 'Jakarta, May 14, 2025 – We had a wonderful opportunity to share our best practices in supporting Persons With Disabilities (PWD) at the Global Accessibility Awareness Day (GAAD) event at the Ascott Jakarta. This event aims to increase awareness and understanding of the importance of accessibility for everyone in the hospitality industry environment.\r\n\r\nOur program manager, Fendo Parama Sardi, shared his knowledge and experience on how to create a more inclusive environment for PWD. This event also discussed the importance of accessibility in various aspects of life, including education, work, tourism and infrastructure. Our residents, Lutfiah Handayani and Billy Taufik, also attended this event. They have living experiences as PWD to share with the Ascott management and staff to inspire them on how to provide friendly facilities for all customers.\r\n\r\nYCI hopes that this event is not just a celebration, but we have to actively support global accessibility by action and collaboration. Hospitality industries can be leading models that drive the global inclusive movement by involving the PWD communities to evaluate the practices and implementations of the hotels\' operationals. So this program becomes a very good example that can be adopted by other stakeholders.', '1755525486_Ascott.jpg', '1755525486_Ascott2.jpg', '2025-08-08 04:15:25', '2025-08-18 13:58:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `success`
--

CREATE TABLE `success` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `content_full` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `success`
--

INSERT INTO `success` (`id`, `name`, `content`, `content_full`, `image`, `image2`, `created_at`, `updated_at`) VALUES
(3, 'Lutfiyah Handayani', 'Experiencing discrimination since she was young, she never had formal education. Arriving at YCI when she is 20 y.o., never late, we sent her', 'Experiencing discrimination since she was young, she never had formal education. Arriving at YCI when she is 20 y.o., never late, we sent her to study at an equalization program school (Kejar Paket) to achieve her high school certificate. We think that education is the best way for her to pursue a better future. While her study is in process, she also learns to sew and produce the beautiful handicraft items at YCI.', '1754716068_LalaBulet.png', '1754716068_Lala.png', '2025-08-09 05:07:48', '2025-08-09 05:07:48'),
(4, 'Riduan Purba', 'Born with a disability and comes from a farmer family in North Sumatera, he didn\'t have the opportunity to improve his life in his hometown due to the lack of', 'Born with a disability and comes from a farmer family in North Sumatera, he didn\'t have the opportunity to improve his life in his hometown due to the lack of accessible public facilities. At YCI he learned handicraft skills and joined the wheelchair basketball club in Jakarta. By having an inclusive supporting system at YCI and working hard, he got the opportunity to play at the ASEAN Para Games as a national athlete representing Indonesia in 2022.', '1754717304_RiduanBulet.png', '1754717304_riduan.png', '2025-08-09 05:28:24', '2025-08-09 07:02:44'),
(5, 'Hari Kumbara', 'He learned many skills at YCI such as computers, English language, administration, and eco enzyme production. He is now working at a renowned marketing', 'He learned many skills at YCI such as computers, English language, administration, and eco enzyme production. He is now working at a renowned marketing company in Jakarta as the content creator and marketing staff. He inspires his colleagues at work to break the limit and do the best in his job.', '1754718191_HariBulet.png', '1754718191_hari.png', '2025-08-09 05:43:11', '2025-08-09 05:49:57'),
(6, 'Ryo Afandi', 'He got in a motorbike accident when he was a high school student. Felt ended up with his future, sitting on a wheelchair forever, he wasn\'t motivated to continue', 'He got in a motorbike accident when he was a high school student. Felt ended up with his future, sitting on a wheelchair forever, he wasn\'t motivated to continue his life. When joining YCI, he opened his eyes seeing other residents having harder disability conditions than himself, but they all are very motivated and achievers, he changed his mindset. We sent him to school to finish his high school, he learned computer skills and joined English class. Now he is joining the disability sport community focusing on fencing.', '1755525717_RyoBulet.png', '1754718261_Ryo.png', '2025-08-09 05:44:21', '2025-08-18 14:01:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`, `updated_at`, `reset_token`, `token_expiry`) VALUES
(1, 'admin', '$2y$10$I7SAUnOvjex8rxl.Z1o2Zujuadvmmvict2AFKJq8gyjZOufeRqdXu', 'revoriwansyah84@gmail.com', '2025-08-02 04:31:46', '2025-08-11 06:35:17', 'ea89eec5b39ab1e80fd9cc157dcdd7a08320b9d82a892de39d9097f391f12e52', '2025-08-11 13:45:17'),
(18, 'iman', '$2y$10$OYGh0J5YlhlV3pOlZaM2u.5AsFGyT7hcZ5S7DiHem70KqAe7ssr02', 'iman.cheshire@gmail.com', '2025-08-19 13:06:23', '2025-08-19 13:06:39', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `success`
--
ALTER TABLE `success`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `success`
--
ALTER TABLE `success`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
