-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2026 at 04:11 PM
-- Server version: 12.1.2-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toy`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(10, 'ณัฐพร แพรบุญ', 'nathphrphaerbuy@gmail.com', 'General Inquiry', 'heee', '2026-03-10 10:27:49'),
(11, 'นาย ภาคภูมิ กิจขุนทด', 'rovgamerpro123@gmail.com', 'sasdas', 'dsasdassd', '2026-03-10 13:48:21'),
(12, 'นาย ภาคภูมิ กิจขุนทด', 'rovgamerpro123@gmail.com', 'หิว', 'sssss', '2026-03-10 13:49:28'),
(13, 'นาย ภาคภูมิ กิจขุนทด', 'rovgamerpro123@gmail.com', 'หิว', 'sssss', '2026-03-10 13:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `genre` varchar(50) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `image_url_2` varchar(255) DEFAULT NULL,
  `image_url_3` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `long_description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `release_date` date DEFAULT NULL,
  `developer` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT 0.0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `title`, `description`, `genre`, `image_url`, `image_url_2`, `image_url_3`, `video_url`, `long_description`, `price`, `release_date`, `developer`, `rating`, `created_at`) VALUES
(8, 'LEGO Classic Bricks', 'ชุดตัวต่อเลโก้เสริมทักษะ ช่วยสร้างจินตนาการและฝึกสมาธิสำหรับเด็กและผู้ใหญ่', 'Building Blocks', 'https://inwfile.com/s-di/2ivhei.jpg', '', '', '', NULL, 1250.00, NULL, NULL, 0.0, '2026-03-10 22:03:53'),
(9, 'Monopoly Classic Edition', 'เกมเศรษฐีในตำนาน ฝึกทักษะการวางแผนการเงินและการเจรจาต่อรอง เล่นสนุกได้ทั้งครอบครัว', 'Board Games', 'https://www.hasbro.com/common/productimages/en_MY/7EABAF9750569047F5778F4663C79E75/6391588b30a50c012b79797c4735b2ebff9dae7b.jpg', '', '', '', NULL, 950.00, NULL, NULL, 0.0, '2026-03-10 22:03:53'),
(10, 'Labubu Art Toy - Random Box', 'กล่องสุ่มอาร์ตทอยสุดฮิต ของสะสมน่ารักๆ ที่กำลังเป็นกระแสในขณะนี้', 'Collectibles', 'https://down-th.img.susercontent.com/file/sg-11134201-7rd47-lueqgr9i8r1e21', 'https://down-th.img.susercontent.com/file/sg-11134201-7rd47-lueqgr9i8r1e21', '', '', NULL, 550.00, NULL, NULL, 0.0, '2026-03-10 22:03:53'),
(11, 'Solar Robot Kit 14-in-1', 'ชุดหุ่นยนต์พลังงานแสงอาทิตย์ เรียนรู้วิทยาศาสตร์ผ่านการลงมือทำ ต่อได้ถึง 14 แบบ', 'STEM Toys', 'https://m.media-amazon.com/images/I/71yaM59BibL.jpg', '', '', '', NULL, 790.00, NULL, NULL, 0.0, '2026-03-10 22:03:53'),
(12, 'Wooden Kitchen Playset', 'ชุดครัวไม้จำลองเกรดพรีเมียม ช่วยเสริมสร้างทักษะทางสังคมและจินตนาการการเป็นเชฟตัวน้อย', 'Role-Play', 'https://www.tptoys.com/cdn/shop/files/OF201_6.jpg?v=1740616093&width=800', '', '', '', NULL, 2400.00, NULL, NULL, 0.0, '2026-03-10 22:03:53');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `slip_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `fullname`, `email`, `address`, `phone`, `total_price`, `status`, `slip_image`, `created_at`) VALUES
(34, '', 'นาย ภาคภูมิ กิจขุนทด', 'rovgamerpro123@gmail.com', 'ฟหหกฟหหก', 'ฟหหกฟหหก', 1890.00, 'failed', 'slip_34_1773148996.png', '2026-03-10 13:23:13'),
(35, '', 'นาย ภาคภูมิ กิจขุนทดหฟหก', 'rovgamerpro123@gmail.com', 'หฟหกฟห', 'หกฟหหก', 300.00, 'paid', 'slip_35_1773153212.png', '2026-03-10 14:33:25');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `game_id` int(11) DEFAULT NULL,
  `game_title` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `game_id`, `game_title`, `price`) VALUES
(36, 34, 2, 'GTA V', 1890.00),
(37, 35, 3, 'Tetris', 300.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
