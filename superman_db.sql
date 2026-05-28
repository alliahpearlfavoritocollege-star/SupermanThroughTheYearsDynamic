-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 28, 2026 at 09:37 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `superman_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `actors`
--

CREATE TABLE `actors` (
  `actor_id` int(11) NOT NULL,
  `actor_name` varchar(255) NOT NULL,
  `active_years` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `actors`
--

INSERT INTO `actors` (`actor_id`, `actor_name`, `active_years`) VALUES
(1, 'Christopher Reeve', '1978-1987'),
(2, 'Henry Cavill', '2013–2023'),
(3, 'George Reeves', '1951–1958'),
(4, 'John Haymes Newton', '1988–1989');

-- --------------------------------------------------------

--
-- Table structure for table `appearances`
--

CREATE TABLE `appearances` (
  `appearance_id` int(11) NOT NULL,
  `media_id` int(11) DEFAULT NULL,
  `actor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appearances`
--

INSERT INTO `appearances` (`appearance_id`, `media_id`, `actor_id`) VALUES
(2, 3, 2),
(3, 1, 1),
(5, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `eras`
--

CREATE TABLE `eras` (
  `era_id` int(11) NOT NULL,
  `era_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eras`
--

INSERT INTO `eras` (`era_id`, `era_name`) VALUES
(1, 'Golden Age'),
(2, 'Silver Age'),
(3, 'Bronze Age'),
(4, 'Modern Age');

-- --------------------------------------------------------

--
-- Table structure for table `insights`
--

CREATE TABLE `insights` (
  `insight_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `insights`
--

INSERT INTO `insights` (`insight_id`, `user_id`, `title`, `content`, `created_at`) VALUES
(4, 6, 'WTD?', 'Hi, superman!', '2026-05-27 15:07:35'),
(5, 5, 'Superman', 'I love superman. I\'m a fan.', '2026-05-27 15:08:32'),
(6, 6, 'New Fan', 'Suggest where to start please.', '2026-05-27 15:40:25'),
(7, 10, 'adsa', 'asdsad', '2026-05-28 06:55:43');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `media_id` int(11) NOT NULL,
  `era_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `media_type` varchar(50) DEFAULT NULL,
  `release_year` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`media_id`, `era_id`, `title`, `media_type`, `release_year`, `description`, `image_url`) VALUES
(1, 2, 'Superman (1978)', 'Movie', 1978, 'Directed by Richard Donner and starring Christopher Reeve, this groundbreaking film made audiences believe a man could fly.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRsLqM50AgFisoT6bxb7rEQoaLv2oJLiHEZhQ&s'),
(2, 1, 'Action Comics #1', 'Comic', 1938, 'The very first appearance of Superman, published by DC Comics in 1938. This landmark issue introduced Clark Kent and Lois Lane to the world.', 'https://static.wikia.nocookie.net/marvel_dc/images/a/a9/Action_Comics_Vol_1_1.jpg/revision/latest?cb=20220730182205'),
(3, 4, 'Man of Steel (2013)', 'Movie', 2013, 'Directed by Zack Snyder and starring Henry Cavill, this gritty reimagining of Superman\'s origin story launched the DC Extended Universe.', 'https://media.themoviedb.org/t/p/w440_and_h660_face/fqe7zy7ODKB1ImhrGhbZ1HdLEk9.jpg'),
(5, 4, 'Man of Steel (2013) — Official Trailer', 'Video', 2013, 'The official trailer for Zack Snyder\'s Man of Steel starring Henry Cavill as the new Superman in the DC Extended Universe.', 'https://youtu.be/T6DJcgm3wNY?si=BS8fPVyV1Ou0Tg9T'),
(6, 4, ' Final Fight: Superman vs Zod / Man of Steel ', 'Video', 2013, 'Final fight of Superman and Zod.', 'https://youtu.be/lcjJSuRDhmQ?si=JZAONuegSzd7pLMq'),
(7, 4, 'Superman 2025 Official Trailer', 'Video', 2025, 'The official trailer of the newest Superman.', 'https://youtu.be/uhUht6vAsMY?si=TJCtAn6TAQkJg2a0'),
(8, 4, 'Superman: The Animated Series', 'Animated Series', 1996, 'Produced by Bruce Timm and Paul Dini, this critically acclaimed animated series reimagined Superman for a new generation. It introduced a sleek art deco style and explored complex villains like Brainiac and Darkseid.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQUOv01HU_OE4gPUJeBPJeGaQlNj4TYp39ILQ&s'),
(9, 3, 'Superman III ', 'Movie', 1983, 'The third installment of the Christopher Reeve Superman film series. This film introduced a synthetic Kryptonite that split Superman into two personalities — one heroic and one corrupt.', 'https://images.moviesanywhere.com/b13469baf44a2c4a51bc2c729094c7d4/bef195ce-da7e-493b-b1bc-e180ab63362c.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `memorabilia`
--

CREATE TABLE `memorabilia` (
  `memo_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `memo_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memorabilia`
--

INSERT INTO `memorabilia` (`memo_id`, `user_id`, `memo_name`, `description`, `image_url`) VALUES
(3, 3, 'Red Kryptonite (1949)', 'In Superman III, a synthetic version of Kryptonite was created by Gus Gorman. Due to an unknown substance mixed in, it acted like Red Kryptonite — causing Superman to split into two personalities: the heroic Clark Kent and a corrupt, evil Superman who behaved recklessly and dangerously.', 'https://static.wikia.nocookie.net/superman/images/9/99/Green_Kryptonite.jpg/revision/latest?cb=20090603173837'),
(4, 3, 'Green Kryptonite (1943)', 'Famous for its completely unpredictable effects. It causes wild physical mutations or acts as a psychological drug that strips away Superman\'s moral inhibitions, making him malicious or rebellious.', 'https://static.wikia.nocookie.net/krypto/images/6/6e/Red_Kryptonite.png/revision/latest?cb=20161202214223'),
(5, 3, 'Blue Kryptonite (1960)', 'The \"Bizarro\" counterpart. It is entirely harmless to Superman, but it weakens and hurts Bizarro clones the exact same way Green Kryptonite hurts regular Kryptonians.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1UQTs9kIVRLvUf14SptmuTipNgKyLBXQekA&s');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Admin'),
(2, 'Member');

-- --------------------------------------------------------

--
-- Table structure for table `search_logs`
--

CREATE TABLE `search_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `query_text` text NOT NULL,
  `searched_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `search_logs`
--

INSERT INTO `search_logs` (`log_id`, `user_id`, `query_text`, `searched_at`) VALUES
(1, 3, 'man of steel', '2026-04-23 16:11:16'),
(2, 3, 'man', '2026-04-23 16:11:19'),
(3, 6, 'man of steel', '2026-05-27 16:11:25'),
(4, 6, 'man of steel', '2026-05-27 16:12:12'),
(5, 6, 'man of steel', '2026-05-27 16:12:17'),
(6, 6, 'man of steel', '2026-05-27 16:12:20'),
(7, 10, 'superman', '2026-05-28 06:56:58'),
(8, 10, 'superman', '2026-05-28 06:57:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `username`, `password_hash`, `email`, `created_at`, `profile_pic`) VALUES
(3, 1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@superman.com', '2026-04-23 15:41:56', 'user_3_1777194289.jpg'),
(5, 2, 'porl', '$2y$10$C3FnL9aT6JMWwhd8wOUR6.ktVIdE1WK62BwHtQJGGrUdPmvsZiiOW', 'porl1@superman.com', '2026-05-27 15:02:55', NULL),
(6, 2, 'alli', '$2y$10$jl.dv1KfE5ZfRN2h64Wn2uf/5gNm/8B4oNwqPRpn9wT3na0kAt5pC', 'alli1@hello.com', '2026-05-27 15:05:25', 'user_6_1779897877.jpg'),
(7, 2, 'jmj', '$2y$10$mf5L//eoB2HregQ.8rwYy.PjW2AnU63bW98fnt74z5KPcAvfb2c3G', 'jmj@superman.com', '2026-05-28 05:25:18', NULL),
(8, 2, 'amdg', '$2y$10$lQA2IiKzlfOXjmRfraiRH.nkh17mruzPcc.FKiraUUDER/7zvyJ96', 'amdg@superman.com', '2026-05-28 05:38:21', NULL),
(10, 2, 'alliahpearl', '$2y$10$51wSp6w5qRsYEjAwySmQiegIJ0OCMw2/IxastiE2WKL.YeexYx6AC', 'alliahpearl@superman.com', '2026-05-28 06:53:55', 'user_10_1779951874.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_favorites`
--

CREATE TABLE `user_favorites` (
  `favorite_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `media_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_favorites`
--

INSERT INTO `user_favorites` (`favorite_id`, `user_id`, `media_id`) VALUES
(3, 10, 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`actor_id`);

--
-- Indexes for table `appearances`
--
ALTER TABLE `appearances`
  ADD PRIMARY KEY (`appearance_id`),
  ADD KEY `media_id` (`media_id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- Indexes for table `eras`
--
ALTER TABLE `eras`
  ADD PRIMARY KEY (`era_id`);

--
-- Indexes for table `insights`
--
ALTER TABLE `insights`
  ADD PRIMARY KEY (`insight_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `era_id` (`era_id`);

--
-- Indexes for table `memorabilia`
--
ALTER TABLE `memorabilia`
  ADD PRIMARY KEY (`memo_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `search_logs`
--
ALTER TABLE `search_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `user_favorites`
--
ALTER TABLE `user_favorites`
  ADD PRIMARY KEY (`favorite_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `media_id` (`media_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actors`
--
ALTER TABLE `actors`
  MODIFY `actor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `appearances`
--
ALTER TABLE `appearances`
  MODIFY `appearance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `eras`
--
ALTER TABLE `eras`
  MODIFY `era_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `insights`
--
ALTER TABLE `insights`
  MODIFY `insight_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `memorabilia`
--
ALTER TABLE `memorabilia`
  MODIFY `memo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `search_logs`
--
ALTER TABLE `search_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_favorites`
--
ALTER TABLE `user_favorites`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appearances`
--
ALTER TABLE `appearances`
  ADD CONSTRAINT `appearances_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`),
  ADD CONSTRAINT `appearances_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`actor_id`);

--
-- Constraints for table `insights`
--
ALTER TABLE `insights`
  ADD CONSTRAINT `insights_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_ibfk_1` FOREIGN KEY (`era_id`) REFERENCES `eras` (`era_id`) ON DELETE SET NULL;

--
-- Constraints for table `memorabilia`
--
ALTER TABLE `memorabilia`
  ADD CONSTRAINT `memorabilia_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `search_logs`
--
ALTER TABLE `search_logs`
  ADD CONSTRAINT `search_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE SET NULL;

--
-- Constraints for table `user_favorites`
--
ALTER TABLE `user_favorites`
  ADD CONSTRAINT `user_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `user_favorites_ibfk_2` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
