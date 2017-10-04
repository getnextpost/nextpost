-- phpMyAdmin SQL Dump
-- version 4.4.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2017 at 02:55 PM
-- Server version: 5.6.26
-- PHP Version: 5.6.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `app_nextpost`
--

-- --------------------------------------------------------

--
-- Table structure for table `TABLE_ACCOUNTS`
--

DROP TABLE IF EXISTS `TABLE_ACCOUNTS`;
CREATE TABLE IF NOT EXISTS `TABLE_ACCOUNTS` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `instagram_id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` text COLLATE utf8_unicode_ci NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `TABLE_GENERAL_DATA`
--

DROP TABLE IF EXISTS `TABLE_GENERAL_DATA`;
CREATE TABLE IF NOT EXISTS `TABLE_GENERAL_DATA` (
  `id` int(11) NOT NULL,
  `name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `data` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `TABLE_GENERAL_DATA`
--

INSERT INTO `TABLE_GENERAL_DATA` (`id`, `name`, `data`) VALUES
(1, 'general-settings', '{"google_api_key":"",\r\n"google_client_id":"",\r\n"google_client_secret":"",\r\n"dropbox_api_key":"",\r\n"onedrive_api_id":""}'),
(2, 'payment-settings', '{"paypal_email":"","currency":"USD"}');

-- --------------------------------------------------------

--
-- Table structure for table `TABLE_ORDERS`
--

DROP TABLE IF EXISTS `TABLE_ORDERS`;
CREATE TABLE IF NOT EXISTS `TABLE_ORDERS` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `txn_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `total` double(10,2) NOT NULL,
  `paid` double(10,2) NOT NULL,
  `currency` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `package_id` int(11) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Table structure for table `TABLE_PACKAGES`
--

DROP TABLE IF EXISTS `TABLE_PACKAGES`;
CREATE TABLE IF NOT EXISTS `TABLE_PACKAGES` (
  `id` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `size` int(11) NOT NULL,
  `price` double(10,2) NOT NULL,
  `settings` text COLLATE utf8_unicode_ci NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `TABLE_PACKAGES`
--

INSERT INTO `TABLE_PACKAGES` (`id`, `type`, `title`, `size`, `price`, `settings`, `date`) VALUES
(1, 1, 'Free', -1, 0.00, '{"max_accounts":-1}', '2017-01-01 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `TABLE_POSTS`
--

DROP TABLE IF EXISTS `TABLE_POSTS`;
CREATE TABLE IF NOT EXISTS `TABLE_POSTS` (
  `id` int(11) NOT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `caption` text COLLATE utf8_unicode_ci NOT NULL,
  `media_url` text COLLATE utf8_unicode_ci NOT NULL,
  `accounts` text COLLATE utf8_unicode_ci NOT NULL,
  `is_scheduled` tinyint(1) NOT NULL,
  `create_date` datetime NOT NULL,
  `schedule_date` datetime NOT NULL,
  `publish_date` datetime NOT NULL,
  `is_hidden` tinyint(1) NOT NULL,
  `data` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `TABLE_USERS`
--

DROP TABLE IF EXISTS `TABLE_USERS`;
CREATE TABLE IF NOT EXISTS `TABLE_USERS` (
  `id` int(11) NOT NULL,
  `account_type` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `firstname` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `lastname` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `package_id` int(11) NOT NULL,
  `time_zone` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `is_active` int(11) NOT NULL,
  `expire_date` datetime NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `TABLE_USERS`
--

INSERT INTO `TABLE_USERS` (`id`, `account_type`, `email`, `username`, `password`, `firstname`, `lastname`, `package_id`, `time_zone`, `is_active`, `expire_date`, `date`) VALUES
(1, 'admin', 'ADMIN_EMAIL', 'admin', 'ADMIN_PASSWORD', 'ADMIN_FIRSTNAME', 'ADMIN_LASTNAME', 1, 'ADMIN_TIMEZONE', 1, '2099-12-31 23:59:59', 'ADMIN_DATE');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `TABLE_ACCOUNTS`
--
ALTER TABLE `TABLE_ACCOUNTS`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id_2` (`user_id`,`username`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `TABLE_GENERAL_DATA`
--
ALTER TABLE `TABLE_GENERAL_DATA`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `TABLE_ORDERS`
--
ALTER TABLE `TABLE_ORDERS`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `TABLE_PACKAGES`
--
ALTER TABLE `TABLE_PACKAGES`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `TABLE_POSTS`
--
ALTER TABLE `TABLE_POSTS`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `TABLE_USERS`
--
ALTER TABLE `TABLE_USERS`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `TABLE_ACCOUNTS`
--
ALTER TABLE `TABLE_ACCOUNTS`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1;
--
-- AUTO_INCREMENT for table `TABLE_GENERAL_DATA`
--
ALTER TABLE `TABLE_GENERAL_DATA`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `TABLE_ORDERS`
--
ALTER TABLE `TABLE_ORDERS`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1;
--
-- AUTO_INCREMENT for table `TABLE_PACKAGES`
--
ALTER TABLE `TABLE_PACKAGES`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `TABLE_POSTS`
--
ALTER TABLE `TABLE_POSTS`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1;
--
-- AUTO_INCREMENT for table `TABLE_USERS`
--
ALTER TABLE `TABLE_USERS`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `TABLE_ACCOUNTS`
--
ALTER TABLE `TABLE_ACCOUNTS`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `TABLE_USERS` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `TABLE_POSTS`
--
ALTER TABLE `TABLE_POSTS`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `TABLE_USERS` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
