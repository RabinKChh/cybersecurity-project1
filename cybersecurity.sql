-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 04, 2025 at 04:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cybersecurity`
--

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `username` varchar(220) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) NOT NULL,
  `reset_token_expiry` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `username`, `email`, `password`, `created_at`, `reset_token`, `reset_token_expiry`) VALUES
(15, 'Rabin Kumar Chhatkuli', 'rabinchhatkuli2000@gmail.com', '$2y$10$bbzPXHegWffhWexVd84SJutMCEmqhw6wBbfIFa6DUzc84KH82KDaa', '2025-07-02 15:56:44', '9082f545bacb98a41e79ec79a8b15dde4645a07244c4dd178f16cb963d42e2bf', '2025-07-02 19:00:00'),
(18, 'Rabin Chhatkuli', 'rabinchhatkuli@gmail.com', '$2y$10$RoABTqhBgYbu2X9.AHORWOZeToLlJQqTT/HX85hj7zGlCjRbgW.TC', '2025-07-03 15:32:20', '22e9f05363b2fbd25ff997f439fa138381cf6c4a5cc81ad0db0c6285fe18561b', '2025-07-03 18:37:14'),
(19, '<script>alert(\'XSS\')</script>', 'testxss@gmail.com', '$2y$10$8eb5ypQ6p0S3zHao.FmWcO6Swo2.dK0vIdA8kdkf1fGNfd4DjPsVG', '2025-07-03 15:43:54', '', '2025-07-03 21:28:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
