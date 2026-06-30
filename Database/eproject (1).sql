-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2025 at 05:17 PM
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
-- Database: `eproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `seat_class` enum('Gold','Platinum','Box') NOT NULL,
  `ticket_qty` int(11) NOT NULL,
  `is_kid` tinyint(1) DEFAULT 0,
  `total_price` decimal(10,2) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `movie_name` varchar(100) DEFAULT NULL,
  `theater_name` varchar(200) DEFAULT NULL,
  `show_time` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `seat_class`, `ticket_qty`, `is_kid`, `total_price`, `booking_date`, `movie_name`, `theater_name`, `show_time`) VALUES
(3, 1, 'Platinum', 6, 0, 120.00, '2025-06-29 14:03:09', NULL, NULL, NULL),
(4, 1, 'Platinum', 2, 1, 0.00, '2025-06-30 14:27:42', 'Inception', 'Metro Theater', NULL),
(5, 1, 'Gold', 2, 1, 1280.00, '2025-07-01 14:39:51', 'Night', 'Metro Theater', '0'),
(6, 1, '', 2, 0, 5000.00, '2025-07-01 14:43:02', 'Afternoon', 'Cineplex Downtown', '0'),
(7, 1, 'Gold', 2, 0, 1600.00, '2025-07-01 14:44:29', 'Night', 'Oceanview Cinema', '0'),
(8, 8, '', 2, 1, 4000.00, '2025-07-04 12:23:20', 'Afternoon', 'Cineplex Downtown', '0'),
(9, 8, '', 2, 1, 4000.00, '2025-07-04 15:21:57', 'Mission: Impossible – The Final Reckoning', 'Cineplex Downtown', '0'),
(10, 8, '', 3, 0, 7500.00, '2025-07-04 15:22:16', 'Mission: Impossible – The Final Reckoning', 'Starlight Cinema', '0'),
(11, 0, '', 3, 0, 7500.00, '2025-07-04 15:29:23', 'Mission: Impossible – The Final Reckoning', 'Starlight Cinema', '0'),
(12, 0, '', 2, 1, 4000.00, '2025-07-04 15:29:33', 'Mission: Impossible – The Final Reckoning', 'Cineplex Downtown', '0'),
(13, 8, 'Gold', 4, 1, 2560.00, '2025-07-04 15:35:21', 'The Dark Knight', 'Cineplex Downtown', '0'),
(14, 8, '', 2, 1, 4000.00, '2025-07-04 15:35:49', 'The Dark Knight', 'Cineplex Downtown', '0'),
(15, 8, '', 2, 1, 4000.00, '2025-07-04 15:41:19', 'The Dark Knight', 'Metro Theater', '0'),
(16, 8, '', 1, 0, 2500.00, '2025-07-04 15:41:45', 'The VENOM 3', 'Metro Theater', '0'),
(17, 8, 'Box', 2, 1, 4000.00, '2025-07-04 15:47:33', 'The VENOM 3', 'Starlight Cinema', '0'),
(18, 8, 'Box', 2, 1, 4000.00, '2025-07-04 15:53:03', 'Inception', 'Starlight Cinema', 'Afternoon'),
(19, 0, 'Gold', 2, 1, 1280.00, '2025-07-04 17:08:28', 'Avengers: Endgame', 'Cineplex Downtown', 'Afternoon'),
(21, 1, 'Gold', 6, 0, 4800.00, '2025-07-08 15:21:14', 'Knee', 'umer', 'Afternoon');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `rating` float DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `trailer_url` varchar(255) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `time_slot_1` varchar(20) DEFAULT NULL,
  `time_slot_2` varchar(20) DEFAULT NULL,
  `category` varchar(20) DEFAULT 'adult'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `rating`, `image_url`, `created_at`, `trailer_url`, `genre`, `duration`, `time_slot_1`, `time_slot_2`, `category`) VALUES
(38, 'Elemental', 'Elemental (2023) is a heartwarming animated film from Pixar set in a vibrant city where beings of the four classical elements—fire, water, earth, and air—coexist. The story centers on Ember, a fiery, independent woman, and Wade, an easygoing water guy. Their unlikely friendship grows as they learn to embrace each other’s differences in a touching tale about identity, empathy, and multicultural unity .', 7.9, '../assets/uploads/1751916660_image_def91c72.jpeg', '2025-07-07 19:31:00', 'https://www.youtube.com/embed/hXzcyx9V0xw', 'Fantasy', '1hr 25min', '11:00 AM', '12:00 PM', 'kid'),
(39, 'The Super Mario Bros.', 'Mario and Luigi journey through the Mushroom Kingdom to rescue Princess Peach and stop Bowser’s evil plans. Full of action, humor, and iconic characters!', 8.2, '../assets/uploads/1751917312_images.jpg', '2025-07-07 19:41:52', 'https://www.youtube.com/embed/RjNcTBXTk4I', 'Comedy', '1hr 44min', '11:00 AM', '1:00 PM', 'kid'),
(40, 'KUNG FU PANDA 4 ', 'Po must train a new warrior while battling the wicked Chameleon, a shape-shifting villain with dangerous powers.\r\nWith courage and dumplings, Po returns for another epic adventure full of action and laughs!', 9.6, '../assets/uploads/1752141680_panda.jpg', '2025-07-10 10:01:20', 'https://www.youtube.com/embed/_inKs4eeHiI', 'Fantasy', '2hr 20min', '1:00 PM', '9:00 PM', 'kid'),
(41, 'Sonic the Hedgehog 3', 'Sonic, Tails, and Knuckles team up again to face the mysterious and powerful Shadow the Hedgehog, who emerges from stasis with a dark agenda. They must join forces—alongside surprise allies—to stop a world-ending weapon and save the day.', 9.5, '../assets/uploads/1752142255_sonic 3.jpg', '2025-07-10 10:10:55', 'https://www.youtube.com/embed/qSu6i2iFMO0', 'Action', '1hr 40min', '11:00 AM', '10:00 PM ', 'kid'),
(42, 'Penguins of Madagascar ', ' Super-spy penguins ek dangerous villain ko rokne ke liye ek secret mission par nikalte hain — full of action, laughs, and teamwork!', 9.2, '../assets/uploads/1752142877_panguin.jpg', '2025-07-10 10:21:17', 'https://www.youtube.com/embed/4jsFpmFWOSs', 'Sci-Fi', '1hr 35min', '12:00 AM', '11:00 PM', 'kid'),
(43, 'Minions: The Rise of Gru', '😈 Young Gru apne villain banne ka sapna pura karne nikalta hai jab Minions uske saath milkar ek zabardast adventure shuru karte hain — full of fun, chaos, and laughter!', 9, '../assets/uploads/1752143106_minions.jpg', '2025-07-10 10:25:06', 'https://www.youtube.com/embed/6DxjJzmYsXo', 'Drama', '1hr 44min', '10:00 AM', '1:30 PM', 'kid'),
(44, 'Inception', 'A thief who steals corporate secrets through dream-sharing technology is given the task of planting an idea into the mind of a C.E.O.', 8.2, '../assets/uploads/1752143596_inception.png', '2025-07-10 10:33:16', 'https://www.youtube.com/embed/YoHD9XEInc0', 'Action', '1hr 25min', '11:00 AM', '1:30 PM', 'adult'),
(45, 'John Wick: Chapter 4', 'Legendary assassin John Wick uncovers a path to defeating the High Table. But before he can earn his freedom, he must face a new enemy with powerful alliances across the globe—and forces that turn old friends into foes.\r\n\r\n', 9.7, '../assets/uploads/1752143845_john wick.jpg', '2025-07-10 10:37:25', 'https://www.youtube.com/embed/qEVUtrk8_B4', 'Action', '2hr 20min', '1:00 PM', '12:00 PM', 'adult'),
(46, 'Civil War', 'America is torn apart in a near-future civil war, and a group of journalists travels through the war-torn country to capture the truth. With intense action and a gripping political theme, it’s a powerful movie for mature audiences.', 9, '../assets/uploads/1752145599_civil.jpg', '2025-07-10 11:06:39', 'https://www.youtube.com/embed/aDyQxtg0V2w', 'Action', '1hr 35min', '1:00 PM', '9:00 PM', 'adult'),
(47, 'FURIOSA : A MAD MAX SAGA', 'This prequel to Mad Max: Fury Road follows the story of a young Furiosa as she is kidnapped and survives in a chaotic post-apocalyptic world. High-octane action, brutal visuals, and deep character development make it perfect for adult viewers.', 9.3, '../assets/uploads/1752145774_mad max.jpg', '2025-07-10 11:09:34', 'https://www.youtube.com/embed/XJMuhwVlca4', 'Thriller', '1hr 30min', '12:00 AM', '11:00 PM', 'adult'),
(48, 'Mission: Impossible – The Final Reckoning', 'Mission: Impossible – The Final Reckoning delivers a high-stakes conclusion to Ethan Hunts saga as he races to prevent a sentient AI from igniting nuclear Armageddon. Featuring jaw-dropping submarine rescues, mid-air biplane battles, and deep character stakes, its an adrenaline-fueled and emotionally resonant send-off for one of action cinema’s most iconic heroes.', 8.4, '../assets/uploads/1752146180_mis.jpg', '2025-07-10 11:16:20', 'https://www.youtube.com/embed/fsQgc9pCyDU', 'Action', '1hr 25min', '11:00 AM', '1:30 PM', 'adult'),
(49, 'Avengers: Doomsday', 'Avengers: Doomsday is an upcoming Marvel movie where the Avengers, X-Men, and Fantastic Four team up to stop a powerful villain, Doctor Doom, from destroying the multiverse. It will be the biggest battle in the Marvel Universe yet.', 9, '../assets/uploads/1752146403_Avengers doom.jpg', '2025-07-10 11:20:03', 'https://www.youtube.com/embed/PJtDDPtn2D0', 'Action', '3h 1m', '10:00 AM', '2:00 PM', 'adult'),
(50, 'KARATE KID: LEGENDS ', 'Karate Kid: Legends is the sixth film in the Karate Kid series. It follows Li Fong, a young kung‑fu prodigy who moves from Beijing to New York for a fresh start. When trouble finds him, hes guided by two legendary mentors—Mr. Han (Jackie Chan) and Daniel LaRusso (Ralph Macchio)—to compete in a karate tournament and learn life‑changing lessons along the way', 9.5, '../assets/uploads/1752146663_karte 2.jpg', '2025-07-10 11:24:23', 'https://www.youtube.com/embed/uPzOyzsnmio', 'Action', '1hr 44min', '12:00 AM', '3:00 PM', 'adult'),
(51, 'Jurassic World Rebirth', 'In Jurassic World: Rebirth, dinosaurs have returned stronger than ever, and a hidden island holds the key to a powerful secret that could change the world—or destroy it.', 8.4, '../assets/uploads/1752146865_jurasic.jpg', '2025-07-10 11:27:45', 'https://www.youtube.com/embed/jan5CFWs9ic', 'Thriller', '2hr 10min', '1:00 PM', '9:00 PM', 'adult'),
(52, 'VENOM: THE LAST DANCE ', 'Venom: The Last Dance follows Eddie Brock and his alien symbiote Venom as they face their most dangerous enemy yet. A powerful force from space threatens to destroy Earth, and Venom must make a difficult choice between survival and sacrifice. This thrilling chapter brings action, emotion, and a powerful conclusion to the Venom story.', 9.6, '../assets/uploads/1752147097_Venom.jpg', '2025-07-10 11:31:37', 'https://www.youtube.com/embed/__2bjWbetsA&t', 'Action', '2hr 44min', '1:00 PM', '3:00 PM', 'adult');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reviewer_name` varchar(100) DEFAULT NULL,
  `movie_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `reviewer_name`, `movie_id`, `rating`, `review`, `created_at`) VALUES
(11, 1, 'M.umer', 41, 8, 'The story was thrilling and full of surprises. I loved the visuals and the way characters were developed. One of the best movies I’ve seen this year', '2025-07-10 11:46:52'),
(12, 1, 'M.umer', 41, 8, 'The story was thrilling and full of surprises. I loved the visuals and the way characters were developed. One of the best movies I’ve seen this year', '2025-07-10 11:47:51'),
(13, 1, 'M.umer', 50, 9, 'very nice movie for adult or kids alse', '2025-07-10 15:09:55');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` int(11) NOT NULL,
  `class_name` enum('Gold','Platinum','Box') NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `theaters`
--

CREATE TABLE `theaters` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `image_url` varchar(200) DEFAULT NULL,
  `facilities` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theaters`
--

INSERT INTO `theaters` (`id`, `name`, `location`, `description`, `image_url`, `facilities`) VALUES
(16, 'Cineplex Downtown', ' 123 Main Street, New York City', 'Experience movies in our flagship theater with state-of-the-art Dolby Atmos sound and IMAX screens.', 'th 1.avif', 'IMAX ,Dolby Atmos ,Recliner Seats, Cafe'),
(17, 'Starlight Cinema', ' 456 Broadway, Los Angeles', 'Luxury cinema experience with gourmet dining options and premium seating.', 'th2.avif', '4K Projection, Dine-in Service, VIP Lounges, Bar'),
(18, 'Metro Theater', ' 789 Oak Avenue, Chicago', 'Historic theater with modern upgrades, featuring classic movie nights and special events.', 'th3.avif', 'Classic Screenings, Events Space, Retro Decor, Comfort Seating'),
(19, 'Oceanview Cinema', ' 101 Beach Boulevard, Miami', 'Enjoy movies with an ocean view in our beachfront location with open-air screenings.', 'th4.avif', 'Beachfront, Open Air Screenings, Bar & Grill, Family Friendly');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'M.umer', 'M.umer@gmail.com', 'umer123', '2025-06-25 10:20:48'),
(2, 'Anas ', 'Anas@gmail.com', 'Anas123', '2025-06-25 10:21:53'),
(7, 'M.ali', 'ali@gmail.cpm', 'ali123', '2025-06-25 10:24:59'),
(8, 'salman', 'salman@gmail.com', 'salman123', '2025-06-25 10:25:22'),
(9, 'Uzair', 'Uzair@gmail.com', 'Uzair123', '2025-06-25 10:26:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theaters`
--
ALTER TABLE `theaters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `theaters`
--
ALTER TABLE `theaters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
