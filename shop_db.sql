-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2026 at 07:02 AM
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
-- Database: `shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `p_id` int(11) NOT NULL,
  `p_name` varchar(50) NOT NULL,
  `type_id` int(11) NOT NULL,
  `p_price` int(11) NOT NULL,
  `p_stock` int(11) NOT NULL,
  `p_detail` text NOT NULL,
  `p_img` varchar(100) NOT NULL,
  `datasave` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`p_id`, `p_name`, `type_id`, `p_price`, `p_stock`, `p_detail`, `p_img`, `datasave`) VALUES
(1, 'รถสังกะสี', 1, 560000, 5, '', '20261020490471754.jpg', '2026-10-20 03:42:07'),
(2, 'รถ F1 รุ่นปี 2023', 1, 100000000, 3, '', '202610201149576602.jpg', '2026-10-20 03:42:41'),
(3, 'Batmobile', 1, 67000, 1, '', '202610201389350249.jpg', '2026-10-20 03:43:07'),
(4, 'เครื่องบินรบ', 1, 67000, 100, '', '202610201389763946.jpg', '2026-10-20 03:43:48'),
(5, 'ยานอวกาศ Astra-X1 Voyager', 1, 569000, 15, '', '20261020944071001.jpg', '2026-10-20 03:44:29'),
(6, 'เสื้อ I know HTML', 2, 600, 50, '', '20261020891647793.jpg', '2026-10-20 03:45:09'),
(7, 'เสื้อขาว All stressed out', 2, 1200, 500, '', '2026102037700161.jpg', '2026-10-20 03:46:00'),
(8, 'เสื้อ warn a brother', 2, 758, 1000, '', '20261020814353008.jpg', '2026-10-20 03:46:25'),
(9, 'เสื้อ FBI', 2, 700, 10000, '', '20261020511484902.jpg', '2026-10-20 03:46:53'),
(10, 'เสื้อ Never give up', 2, 500, 200, '', '202610201981764751.jpg', '2026-10-20 03:47:19'),
(11, 'ธนูไฟ', 3, 800000, 10, '', '202610201323657226.jpg', '2026-10-20 03:47:49'),
(12, 'ไม้คาถา', 3, 6700000, 3, '', '202610201619597766.jpg', '2026-10-20 03:48:23'),
(13, 'ดาบยุคหิน', 3, 600000, 67, '', '20261020662022308.jpg', '2026-10-20 03:48:51'),
(14, 'ปืนพก Flintlock ยุค 1800s', 3, 70000, 40, '', '202610201486300511.jpg', '2026-10-20 03:49:34'),
(15, 'ดาบ Sparta', 3, 100000, 40, '', '20261020174325055.jpg', '2026-10-20 03:50:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_type`
--

CREATE TABLE `product_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_type`
--

INSERT INTO `product_type` (`type_id`, `type_name`) VALUES
(1, 'รถ'),
(2, 'เสื้อ'),
(3, 'อาวุธ');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `level` varchar(10) NOT NULL,
  `date_save` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID`, `username`, `password`, `name`, `level`, `date_save`) VALUES
(0, 'สมชาย', '6767', 'สมชาย แซ่ตั้ง', 'admin', '2026-10-06 02:52:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `product_type`
--
ALTER TABLE `product_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
