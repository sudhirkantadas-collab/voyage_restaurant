-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2026 at 08:47 AM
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
-- Database: `voyage`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `total_guests` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `message` text DEFAULT NULL,
  `selected_platters` text DEFAULT NULL COMMENT 'JSON array of selected menu_image IDs',
  `razorpay_payment_id` varchar(200) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `phone`, `email`, `booking_date`, `booking_time`, `total_guests`, `event_id`, `amount`, `message`, `selected_platters`, `razorpay_payment_id`, `ip_address`, `created_at`) VALUES
(13, 'Sudhir kanta das Das', '06370180517', 'sudhirkantadasdas@gmail.com', '2026-05-31', '16:21:00', 88, 6, 1.00, 'ggfdgr', '[2]', 'pay_Sul2QLufOf31iY', '::1', '2026-05-28 10:52:17');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `is_read`, `submitted_at`) VALUES
(1, 'Sudhir kanta das Das', 'sudhirkantadasdas@gmail.com', '06370180517', 'hii', 1, '2026-05-07 16:35:46');

-- --------------------------------------------------------

--
-- Table structure for table `dish_types`
--

CREATE TABLE `dish_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dish_types`
--

INSERT INTO `dish_types` (`id`, `name`, `created_at`) VALUES
(1, 'Indian', '2026-05-08 10:29:36'),
(2, 'Chinese', '2026-05-08 10:29:36'),
(3, 'Italian', '2026-05-08 10:29:36'),
(4, 'Continental', '2026-05-08 10:29:36'),
(5, 'Mexican', '2026-05-08 10:29:36'),
(6, 'Thai', '2026-05-08 10:29:36'),
(7, 'Mughlai', '2026-05-08 10:29:36'),
(8, 'South Indian', '2026-05-08 10:29:36'),
(9, 'Fast Food', '2026-05-08 10:29:36'),
(10, 'Beverages', '2026-05-08 10:29:36');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `icon` varchar(100) DEFAULT 'bi bi-calendar-event',
  `icon_bg` varchar(20) DEFAULT '#faeeda',
  `icon_color` varchar(20) DEFAULT '#854f0b',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `name`, `description`, `image`, `amount`, `icon`, `icon_bg`, `icon_color`, `created_at`) VALUES
(1, 'Banquet Hall', 'Grand venue for 50–500 guests. Full AV setup, stage, and fully customisable décor packages to match your vision.', './assets/images/v7.jpeg', 25000.00, 'bi bi-building', '#faeeda', '#854f0b', '2026-05-08 06:08:49'),
(2, 'Birthday Party', 'Personalised themed setups, custom cakes, live music, and curated menus for all ages from kids to milestone birthdays.', './assets/images/v4.jpeg', 8000.00, 'bi bi-cake2', '#fbeaf0', '#993556', '2026-05-08 06:08:49'),
(3, 'Corporate Party', 'Professional setups for annual dinners, team outings, product launches, award nights, and client entertainment events.', 'assets/images/events/event_1778221872_882.jpg', 15000.00, 'bi bi-briefcase', '#e6f1fb', '#185fa5', '2026-05-08 06:08:49'),
(4, 'Haldi Function', 'Traditional yellow-themed décor, marigold floral arrangements, dhol performers, and authentic Indian festive catering.', './assets/images/haldi.png', 10000.00, 'bi bi-flower1', '#faeeda', '#854f0b', '2026-05-08 06:08:49'),
(5, 'Wedding Reception', 'Elegant floral setups, premium multi-cuisine buffet, and dedicated event planners to bring your dream reception to life.', './assets/images/bh.png', 50000.00, 'bi bi-heart', '#fbeaf0', '#993556', '2026-05-08 06:08:49'),
(6, 'Anniversary Dinner', 'Intimate candlelit setups, curated fine-dining menus, floral centrepieces, and live acoustic music available on request.', './assets/images/v9.jpeg', 1.00, 'bi bi-stars', '#e1f5ee', '#0f6e56', '2026-05-08 06:08:49');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'adminvoyage@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `gallery_name` varchar(255) NOT NULL,
  `batch_id` varchar(50) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` enum('image','video') NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `gallery_name`, `batch_id`, `file_name`, `file_path`, `file_type`, `mime_type`, `file_size`, `uploaded_at`) VALUES
(3, 'hero', 'batch_69fc6e0b87cb1', 'v9.jpeg', 'uploads/images/1778150923_8819.jpeg', 'image', 'image/jpeg', 167456, '2026-05-07 16:18:43'),
(4, 'hero', 'batch_69fc6e0b87cb1', 'vv.mp4', 'uploads/videos/1778150923_5781.mp4', 'video', 'video/mp4', 3257660, '2026-05-07 16:18:43'),
(5, 'testing', 'batch_69fc6eb04b02c', 'v4.jpeg', 'uploads/images/1778154312_6143.jpeg', 'image', 'image/jpeg', 271229, '2026-05-07 16:21:28'),
(9, 'hero', 'batch_6a1809e3c03fd', 'aadhar_front.jpeg', 'uploads/images/1779960291_9012.jpeg', 'image', 'image/jpeg', 325828, '2026-05-28 14:54:51'),
(10, 'hero', 'batch_6a180a14d7206', 'SWARAJFRONT.jpeg', 'uploads/images/1779960340_7318.jpeg', 'image', 'image/jpeg', 325828, '2026-05-28 14:55:40');

-- --------------------------------------------------------

--
-- Table structure for table `menu_image`
--

CREATE TABLE `menu_image` (
  `id` int(11) NOT NULL,
  `image_name` varchar(1000) NOT NULL,
  `price` int(11) NOT NULL,
  `path` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_image`
--

INSERT INTO `menu_image` (`id`, `image_name`, `price`, `path`, `created_at`) VALUES
(2, 'kkk', 60, 'uploads/menu_images/1779964778_3057.jpeg', '2026-05-28 16:09:38'),
(4, 'test', 999, 'uploads/menu_images/1780056456_2204.jpeg', '2026-05-29 17:37:36');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT 'Main Course',
  `dish_type_id` int(11) NOT NULL DEFAULT 1,
  `is_veg` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `image`, `category`, `dish_type_id`, `is_veg`, `created_at`) VALUES
(27, 'Paneer Tikka Masala', 'Cottage cheese cubes grilled in a tandoor, finished in a velvety tomato-cashew gravy with kasuri methi.', 240.00, 'assets/images/menu/menu_1778239902_707.png', 'Main Course', 1, 1, '2026-05-08 11:31:42');

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`id`, `name`, `price`) VALUES
(1, 'testing1', '1'),
(2, 'testing2', '2'),
(3, 'SUDHIR KANTA DAS', '22');

-- --------------------------------------------------------

--
-- Table structure for table `table_bookings`
--

CREATE TABLE `table_bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `table_id` int(10) UNSIGNED NOT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `selected_menu_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`selected_menu_items`)),
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `razorpay_payment_id` varchar(100) NOT NULL,
  `razorpay_order_id` varchar(100) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `table_bookings`
--

INSERT INTO `table_bookings` (`id`, `name`, `phone`, `email`, `table_id`, `booking_date`, `booking_time`, `selected_menu_items`, `amount`, `razorpay_payment_id`, `razorpay_order_id`, `ip_address`, `created_at`) VALUES
(3, 'Sudhir kanta das Das', '06370180517', 'sudhirkantadasdas@gmail.com', 1, '2026-05-31', '10:00:00', '[27]', 1.00, 'pay_SvSg9bo1xW9Xuz', 'order_SvSfl8xkfpZ3Bs', '::1', '2026-05-30 05:33:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dish_types`
--
ALTER TABLE `dish_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_image`
--
ALTER TABLE `menu_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dish_type_id` (`dish_type_id`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `table_bookings`
--
ALTER TABLE `table_bookings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dish_types`
--
ALTER TABLE `dish_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `menu_image`
--
ALTER TABLE `menu_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `table_bookings`
--
ALTER TABLE `table_bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`dish_type_id`) REFERENCES `dish_types` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
