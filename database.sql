-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 18, 2026 at 10:44 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlinetravels`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`admin_id`, `admin_name`, `email`, `password`) VALUES
(1, 'Jigar', 'jigar@gmail.com', '3110');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `booking_date` varchar(255) NOT NULL,
  `no_of_people` int(11) NOT NULL,
  `total_cost` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `tour_id`, `booking_date`, `no_of_people`, `total_cost`, `status`) VALUES
(1, 1, 2, '1-7-2024 to 1-7-2024 ', 1, '2000', '0'),
(2, 2, 3, '31-10-2024 to 14-11-2024 ', 2, '60000', '1'),
(3, 1, 2, '1-7-2024 to 1-7-2024 ', 2, '4000', '1'),
(5, 1, 3, '31-10-2024 to 14-11-2024 ', 2, '60000', '0');

-- --------------------------------------------------------

--
-- Table structure for table `destination`
--

CREATE TABLE `destination` (
  `dest_id` int(11) NOT NULL,
  `dest_name` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `description` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destination`
--

INSERT INTO `destination` (`dest_id`, `dest_name`, `country`, `city`, `description`) VALUES
(1, 'Statue Of Unity    ', 'India    ', 'Bharuch    ', 'The Statue of Unity is an awe-inspiring monument located near Kevadia in the state of Gujarat, India. Standing at a remarkable height of 182 meters (597 feet), it holds the distinction of being the world’s tallest statue. The statue depicts Vallabhbhai Patel, a prominent Indian statesman and independence activist. Patel served as the first deputy prime minister and home minister of independent India, playing a crucial role in the country’s political integration.'),
(2, 'Mount Abu', 'India', 'Sirohi', 'Mount Abu forms a distinct rocky plateau that stretches 22 km in length and 9 km in width. The highest peak, Guru Shikhar, stands at an impressive 1,722 meters (5,650 feet) above sea level. Often referred to as “an oasis in the desert,” its heights are adorned with rivers, lakes, waterfalls, and evergreen forests.'),
(3, 'Shimla State Museum', 'India', 'Shimla', 'The museum was established in 1974 in a house atop Inverarm Hill, which once belonged to Lord William Beresford during the British Raj. It was later renovated and converted into a museum by the state of Himachal Pradesh. The aim was to safeguard historical and archaeological artifacts that would otherwise have been lost. The museum houses an impressive array of exhibits: Wood carvings, Bronzes, Archaeological artifacts, Coins, Jewelry, Manuscripts, Paintings (including miniatures), Postage stamps, Weapons.'),
(4, 'Disney Land', 'China', 'Hong Kong', 'Hong Kong Disneyland is a captivating theme park located on reclaimed land in Penny’s Bay, Lantau Island, Hong Kong exploring Adventureland, meeting Disney characters, or enjoying thrilling rides, Hong Kong Disneyland promises an unforgettable experience.');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `img_id` int(11) NOT NULL,
  `img_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`img_id`, `img_name`) VALUES
(1, 'travel.jpeg'),
(2, 'waterfall.jpeg'),
(3, 'pexels.jpg'),
(4, 'pexelsmonument.jpg'),
(5, 'pexelsroad.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `payment_date` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `amount`, `payment_date`, `payment_method`, `status`) VALUES
(1, 1, 2000, 'Saturday, August 10, 2024', 'Online', '1'),
(2, 2, 60000, 'Monday, August 12, 2024', 'Online', '1'),
(3, 3, 4000, 'Tuesday, August 20, 2024', 'Online', '1'),
(4, 4, 30000, 'Wednesday, December 18, 2024', 'Online', '1'),
(5, 5, 60000, 'Thursday, December 19, 2024', 'Online', '1');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `review_date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `tour_id`, `comment`, `review_date`) VALUES
(1, 2, 3, 'The only way to live your life best is to travel and travel. ', '2024-08-07'),
(2, 1, 2, 'The best part of traveling is meeting new people there. ', '2024-08-07');

-- --------------------------------------------------------

--
-- Table structure for table `specialoffers`
--

CREATE TABLE `specialoffers` (
  `offer_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `offer_description` longtext NOT NULL,
  `discount_percentage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specialoffers`
--

INSERT INTO `specialoffers` (`offer_id`, `tour_id`, `offer_description`, `discount_percentage`) VALUES
(1, 2, 'If you’re planning a trip, consider checking out other attractions in the area, such as the Sardar Sarovar Dam and the beautiful surroundings. Enjoy your visit! 😊🌟', '12%');

-- --------------------------------------------------------

--
-- Table structure for table `tours`
--

CREATE TABLE `tours` (
  `tour_id` int(11) NOT NULL,
  `tour_type` varchar(255) NOT NULL,
  `tour_name` varchar(255) NOT NULL,
  `dest_id` int(11) NOT NULL,
  `duration` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `start_date` varchar(255) NOT NULL,
  `end_date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tours`
--

INSERT INTO `tours` (`tour_id`, `tour_type`, `tour_name`, `dest_id`, `duration`, `price`, `start_date`, `end_date`) VALUES
(1, 'Domestic', 'Mesmeric Mount Abu Package', 2, '3 days', 8000, '28-7-2024', '31-7-2024'),
(2, 'Domestic', 'Statue Of Unity', 1, '1 day', 2000, '1-7-2024', '1-7-2024'),
(3, 'International', 'Disney World', 4, '14 days', 30000, '31-10-2024', '14-11-2024');

-- --------------------------------------------------------

--
-- Table structure for table `tour_img`
--

CREATE TABLE `tour_img` (
  `image_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `image_description` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_img`
--

INSERT INTO `tour_img` (`image_id`, `tour_id`, `image_url`, `image_description`) VALUES
(1, 2, 'sou.jpg', 'SOU is a unique place developed by Govt. of Gujarat having its own attractions. SOU embodies the values of unity and strength, symbolizing Patel’s contributions to India’s freedom struggle.'),
(2, 3, 'disney.jpg', 'HKDL features classic Disney attractions. From meeting beloved Disney characters to experiencing heart-pounding adventures, there’s something for everyone.'),
(3, 1, 'abu.jpg', 'Around the lake, there are various structures, which could be residential or commercial buildings. The rugged terrain features hills in the background, and lush greenery covers the area. ');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact_number` double NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `contact_number`, `address`) VALUES
(1, 'Jigar Kayasth', 'jigar@gmail.com', '3110', 9724581412, 'Bharuch');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `destination`
--
ALTER TABLE `destination`
  ADD PRIMARY KEY (`dest_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`img_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `specialoffers`
--
ALTER TABLE `specialoffers`
  ADD PRIMARY KEY (`offer_id`);

--
-- Indexes for table `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`tour_id`);

--
-- Indexes for table `tour_img`
--
ALTER TABLE `tour_img`
  ADD PRIMARY KEY (`image_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `destination`
--
ALTER TABLE `destination`
  MODIFY `dest_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `img_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `specialoffers`
--
ALTER TABLE `specialoffers`
  MODIFY `offer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tours`
--
ALTER TABLE `tours`
  MODIFY `tour_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tour_img`
--
ALTER TABLE `tour_img`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
