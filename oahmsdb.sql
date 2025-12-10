-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2024 at 08:29 AM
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
-- Database: `oahmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `consumables`
--

CREATE TABLE `consumables` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `donation_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `donationNum` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consumables`
--

INSERT INTO `consumables` (`id`, `title`, `quantity`, `price`, `donation_time`, `username`, `email`, `phone`, `address`, `remark`, `donationNum`) VALUES
(38, 'Chilli Sauce', 29, 10000, '2024-09-07 02:17:23', 'htet', 'h@gmail.com', '098766537885', 'yangon', 'for birthday', 1725675443),
(39, 'Goat Milk Body Wash', 5, 10000, '2024-09-07 02:17:23', 'htet', 'h@gmail.com', '098766537885', 'yangon', 'for birthday', 1725675443),
(41, 'Ensure Vanilla 850G', 4, 10000, '2024-09-07 02:17:23', 'htet', 'h@gmail.com', '098766537885', 'yangon', 'for birthday', 1725675443),
(42, 'Detergent Powder', 56, 10000, '2024-09-07 02:17:23', 'htet', 'h@gmail.com', '098766537885', 'yangon', 'for birthday', 1725675443),
(43, 'CIF Cream', 23, 10000, '2024-09-07 02:29:55', 'hsu', 'h@gmail.com', '09-12345678', 'yangon', 'hh', 1725676195),
(44, '3-in-1 Milo', 30, 10000, '2024-09-07 02:29:55', 'hsu', 'h@gmail.com', '09-12345678', 'yangon', 'hh', 1725676195),
(45, 'Goat Milk Body Wash', 4, 10000, '2024-09-07 02:37:27', 'htay', 'htay@gmail.com', '0987654321', 'Inbin', 'hhh', 1725676647),
(46, 'Adult Diapers Strap M Size', 3, 10000, '2024-09-07 02:37:27', 'htay', 'htay@gmail.com', '0987654321', 'Inbin', 'hhh', 1725676647),
(47, 'Dettol Cleaner', 3, 10000, '2024-09-07 02:40:41', 'may', 'may@gmail.com', '0934567892', 'yangon', 'jjjj', 1725676841),
(48, '3-in-1 Milo', 4, 10000, '2024-09-07 02:40:41', 'may', 'may@gmail.com', '0934567892', 'yangon', 'jjjj', 1725676841),
(49, 'Dettol Cleaner', 10, 10000, '2024-09-07 02:49:01', 'Tun Tun', 'tun@gmail.com', '09877654456', 'Mandalay', 'qqq', 1725677341),
(50, 'Chilli Sauce', 10, 10000, '2024-09-07 02:50:28', 'Soe', 'soe@gmail.com', '098746666', 'Naypitaw', 'oooo', 1725677428),
(51, 'Chilli Sauce', 2, 10000, '2024-09-07 03:16:44', 'Chaw', 'chaw@gmail.com', '0987647788', 'Mandalay', '99dkfjeo', 1725679004),
(52, 'Adult Diapers Strap L Size', 2, 10000, '2024-09-07 03:16:44', 'Chaw', 'chaw@gmail.com', '0987647788', 'Mandalay', '99dkfjeo', 1725679004),
(53, 'Clorox Bleach', 2, 10000, '2024-09-07 03:16:44', 'Chaw', 'chaw@gmail.com', '0987647788', 'Mandalay', '99dkfjeo', 1725679004),
(54, '3-in-1 Coffee', 10, 10000, '2024-09-07 03:24:04', 'Win', 'w@gmail.com', '0945454536', 'Naypitaw', 'dfdf', 1725679444),
(55, 'Chilli Sauce', 10, 10000, '2024-09-07 03:29:29', 'Win', 'win@gmail.com', '0987654323', 'sagaing', 'djfds', 1725679769),
(56, 'Tissue Boxes', 4, 10000, '2024-09-07 03:31:00', 'myat', 'myat@gmail.com', '09367826478', 'myawady', 'hhh', 1725679860),
(57, 'Tomato Sauce', 4, 10000, '2024-09-07 03:31:00', 'myat', 'myat@gmail.com', '09367826478', 'myawady', 'hhh', 1725679860),
(58, 'Dettol Cleaner', 4, 10000, '2024-09-07 03:36:01', 'Noe', 'noe@gamil.com', '0934567892', 'yangon', 'ddd', 1725680161),
(59, 'Chilli Sauce', 3, 10000, '2024-09-07 03:37:33', 'Htet', 'htet@gmail.com', '09776647389', 'yangon', 'jdkfh', 1725680253),
(60, 'Toothpaste', 10, 10000, '2024-09-07 07:21:28', 'kyawminwai', 'kyaw@gmail.com', '09757987423', 'yangon', 'Hello World ', 1725693688),
(61, 'Quaker Instant Oatmeal', 10, 20000, '2024-09-07 08:41:31', 'kyawminwai', 'kyaw@gmail.com', '09757987423', 'yangon', 'Helo', 1725698491),
(62, 'Quaker Instant Oatmeal', 10, 20000, '2024-09-07 08:41:38', 'kyawminwai', 'kyaw@gmail.com', '09757987423', 'yangon', 'Helo', 1725698498),
(63, '3-in-1 Cereal', 10, 31000, '2024-09-07 08:43:02', 'htethtetoowai64@gmail.com', 'htethtetoowai64@gmail.com', '0987654321', 'yangon', 'Hello', 1725698582),
(64, 'Quaker Instant Oatmeal', 10, 20000, '2024-09-07 08:44:40', 'b9-htethtetoowai', 'kyaw@gmail.com', '0987654321', 'yangon', 'Hello', 1725698680),
(65, 'Quaker Instant Oatmeal', 10, 20000, '2024-09-07 08:45:52', 'htethtetoowai64@gmail.com', 'htethtetoowai64@gmail.com', '0987654321', 'yangon', 'Hello', 1725698752),
(66, 'CIF Cream', 10, 11000, '2024-09-07 08:47:31', 'b9-htethtetoowai', 'htethtetoowai64@gmail.com', '0987654321', 'yangon', 'h', 1725698851),
(67, 'Quaker Instant Oatmeal', 10, 20000, '2024-09-07 09:28:40', 'kyawminwai', 'kyaw@gmail.com', '09757987423', 'yangon', 'HaHa', 1725701320),
(68, 'Toothpaste', 1, 3000, '2024-09-07 09:29:51', 'kyawminwai', 'kyaw@gmail.com', '09757987423', 'yangon', 'HaHa', 1725701391),
(69, '3-in-1 Cereal', 2, 31000, '2024-09-07 17:17:48', 'htet', 'ha@gmail.com', '09887651235', 'yangon', 'hhhh', 1725729468),
(70, 'Quaker Instant Oatmeal', 2, 20000, '2024-09-07 17:17:48', 'htet', 'ha@gmail.com', '09887651235', 'yangon', 'hhhh', 1725729468),
(71, '3-in-1 Cereal', 2, 31000, '2024-09-07 17:18:18', 'cho', 'ha@gmail.com', '0987654321', 'yangon', 'yys', 1725729498),
(72, 'Adult Diapers Strap L Size', 2, 20000, '2024-09-07 17:20:22', 'saw', 's@gmail.com', '098765334567', 'yangon', 'eee', 1725729622),
(73, 'Quaker Instant Oatmeal', 2, 20000, '2024-09-07 17:23:32', 'phoolhaymanzaw', 'htethtetoowai64@gmail.com', '09887651235', 'yangon', 'rtty', 1725729812),
(74, '3-in-1 Cereal', 4, 31000, '2024-09-08 05:30:50', 'htet', 'ha@gmail.com', '09678654234', 'Inbin', 'fdgr', 1725773450),
(75, 'Chilli Sauce', 2, 8000, '2024-09-08 09:20:30', 'Hsu Thiri Mon', 'hsu64@gmail.com', '09982333810', 'TaungGyi', 'For my boyfriend\'s birthday', 1725787230),
(76, '3-in-1 Cereal', 2, 31000, '2024-09-08 09:20:30', 'Hsu Thiri Mon', 'hsu64@gmail.com', '09982333810', 'TaungGyi', 'For my boyfriend\'s birthday', 1725787230);

-- --------------------------------------------------------

--
-- Table structure for table `donation_form`
--

CREATE TABLE `donation_form` (
  `id` int(11) NOT NULL,
  `day` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `meal_type` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phone` int(20) NOT NULL,
  `status` enum('availabe','taken') NOT NULL,
  `donation_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation_form`
--

INSERT INTO `donation_form` (`id`, `day`, `month`, `year`, `meal_type`, `name`, `email`, `address`, `phone`, `status`, `donation_time`) VALUES
(7, 10, 12, 2024, 'Lunch', 'moe', 'm@gmail.com', 'myanmar', 912345678, 'taken', '2024-09-02 10:07:47'),
(8, 10, 12, 2024, 'Breakfast', 'Kyaw Min Wai', 'minwai@gmail.com', 'heart', 987654321, 'taken', '2024-09-02 10:07:47'),
(9, 10, 12, 2024, 'Dinner', 'Htet Htet Oo Wai', 'ha@gmail.com', 'yangon', 2147483647, 'taken', '2024-09-02 10:07:47'),
(10, 30, 9, 2024, 'Wholeday', 'May Lay', 'may@gmail.com', 'Inbin', 2147483647, 'taken', '2024-09-02 10:07:47'),
(11, 2, 9, 2024, 'Wholeday', 'kyi', 'k@gmail.com', 'yangon', 98765432, 'taken', '2024-09-02 10:07:47'),
(12, 4, 9, 2024, 'Wholeday', 'Kyi', 'kyi@gmail.com', 'yangon', 935467829, 'taken', '2024-09-02 10:07:47'),
(13, 3, 9, 2024, 'Wholeday', 'Htet', 'h@gmail.com', 'Inbin', 2147483647, 'taken', '2024-09-02 16:21:31'),
(14, 5, 9, 2024, 'Breakfast', 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 'taken', '2024-09-03 08:20:09'),
(15, 24, 10, 2024, 'Wholeday', 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 'taken', '2024-09-07 09:04:02'),
(16, 1, 10, 2024, 'Breakfast', 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 'taken', '2024-09-07 09:27:49'),
(17, 25, 11, 2024, 'Wholeday', 'Htet Htet Oo Wai', 'ha@gmail.com', 'jug', 0, 'taken', '2024-09-08 09:12:23'),
(18, 24, 12, 2024, 'Wholeday', 'Hsu Thiri Mon', 'hsy64@gmail.com', 'TaungGyi', 2147483647, 'taken', '2024-09-08 09:18:58');

-- --------------------------------------------------------

--
-- Table structure for table `donation_table`
--

CREATE TABLE `donation_table` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` int(20) NOT NULL,
  `amount` int(20) NOT NULL DEFAULT current_timestamp(),
  `donation_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation_table`
--

INSERT INTO `donation_table` (`id`, `name`, `email`, `address`, `phone`, `amount`, `donation_time`) VALUES
(1, 'Htet Htet', 'htethtetoowai@gmail.com', 'yangon', 2147483647, 10000, '2024-08-31 09:09:39'),
(2, 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 1000000, '2024-08-31 09:12:30'),
(3, 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 1000000, '2024-08-31 09:17:02'),
(4, 'Htet Htet Oo Wai', 'htethtetoowai64@gmail.com', 'yangon', 987654321, 20000, '2024-08-31 16:37:40'),
(5, 'Htet Htet Oo Wai', 'htethtetoowai64@gmail.com', 'yangon', 987654321, 20000, '2024-08-31 16:38:22'),
(6, 'Htet Htet Oo Wai', 'htethtetoowai64@gmail.com', 'yangon', 987654321, 50000, '2024-08-31 16:39:22'),
(7, 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 1000000000, '2024-09-02 10:42:59'),
(8, 'kk', 'k@gmail.com', 'k', 9887, 1000, '2024-09-02 10:48:50'),
(9, 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 100000, '2024-09-02 10:49:47'),
(10, 'kay', 'kay@gmail.com', 'yangon', 2147483647, 1000000000, '2024-09-07 09:22:44'),
(11, 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 1000000000, '2024-09-07 09:24:05'),
(12, 'kyawminwai', 'kyaw@gmail.com', 'yangon', 2147483647, 100, '2024-09-07 09:26:00'),
(13, 'Htet Htet Oo Wai', 'htethtetoowai64@gmail.com', 'yangon', 2147483647, 50000, '2024-09-07 17:25:58'),
(14, 'haymann', 'ha@gmail.com', 'yangon', 912345678, 20000, '2024-09-07 17:26:19'),
(15, 'moe', 'm@gmail.com', 'yangon', 2147483647, 20000, '2024-09-07 17:29:39'),
(16, 'moe', 'm@gmail.com', 'yangon', 2147483647, 20000, '2024-09-07 17:29:56'),
(17, 'May Lay', 'm@gmail.com', 'yangon', 912345678, 50000, '2024-09-07 17:30:32'),
(18, 'mie mie', 'mie@gmail.com', 'yangon', 2147483647, 100000, '2024-09-07 17:38:32'),
(19, 'Nyo Mya', 'nyomya@gmail.com', 'Inbin', 2147483647, 10000, '2024-09-08 04:31:50'),
(20, 'Hsu Thiri Mon', 'hsy64@gmail.com', 'TaungGyi', 2147483647, 70000, '2024-09-08 09:03:49');

-- --------------------------------------------------------

--
-- Table structure for table `registrationform`
--

CREATE TABLE `registrationform` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(10) NOT NULL,
  `email` varchar(255) NOT NULL,
  `family_history` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrationform`
--

INSERT INTO `registrationform` (`id`, `name`, `dob`, `gender`, `address`, `phone`, `email`, `family_history`, `created_at`) VALUES
(10, 'peter', '1870-12-05', 'Male', '', '12456789', '1214moeuit@gamil.com', 'Mr. William \r\nwilliam@gmail.com', '2024-09-11 16:03:35'),
(11, 'Audrey', '1920-12-31', 'Female', '12th,yangon', '9667990959', '', '', '2024-09-11 16:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `Password` varchar(120) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Admin', 'admin', 8989898989, 'admin@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2022-05-23 18:30:00'),
(2, 'HtetHtet', 'HtetHtetOoWai', 9757987423, 'htethtet@gmail.com', '11111111', '2024-09-07 09:43:16');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontact`
--

CREATE TABLE `tblcontact` (
  `ID` int(10) NOT NULL,
  `FirstName` varchar(200) DEFAULT NULL,
  `LastName` varchar(200) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Phone` bigint(10) DEFAULT NULL,
  `Message` mediumtext DEFAULT NULL,
  `EnquiryDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `IsRead` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcontact`
--

INSERT INTO `tblcontact` (`ID`, `FirstName`, `LastName`, `Email`, `Phone`, `Message`, `EnquiryDate`, `IsRead`) VALUES
(1, 'Manu', 'Sharma', 'manu@gmail.com', 9879879879, 'Tell me fee of play school', '2021-11-01 04:53:55', 1),
(2, 'Anuj', 'Kumar', 'ak@gmail.com', 1234567890, 'test', '2021-11-09 17:42:29', 1),
(3, 'kjhkjh', 'kjhkjh', 'gh@gmao.com', 6879879879, 'hjghgjhgjhghjghjgj ', '2022-05-27 10:45:14', 1),
(4, 'Anuj', 'Kumar', 'ak@gmail.coim', 1425362514, 'New test emssage ', '2022-06-05 09:43:45', 1),
(5, 'keller', 'lee', '1214moeuit@gamil.com', 4568971000, '  thank you for your help!!!', '2024-08-14 15:18:22', NULL),
(6, 'keller', 'lee', 'phuehamenzaw@gmail.com', 4568971000, ' ', '2024-08-17 13:47:41', NULL),
(7, 'keller', 'lee', 'phuehamenzaw@gmail.com', 4568971000, '', '2024-08-17 16:53:36', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

CREATE TABLE `tblpage` (
  `ID` int(10) NOT NULL,
  `PageType` varchar(200) DEFAULT NULL,
  `PageTitle` mediumtext DEFAULT NULL,
  `PageDescription` mediumtext DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `UpdationDate` date DEFAULT NULL,
  `Timing` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`ID`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`, `Timing`) VALUES
(1, 'aboutus', 'About Us', '<div style=\"text-align: center;\"><font color=\"#202124\" face=\"arial, sans-serif\"><b>Old Age Home Management System!!</b></font></div><div style=\"text-align: left;\"><font face=\"arial\"><font color=\"#202124\">We care of our elders.</font><span style=\"color: rgb(122, 122, 122); font-size: 18px; text-align: justify; font-weight: initial;\">That is why we are here to help you and your loved ones facing difficulty in going about their daily routines. The elderly of the house need constant attention and care post-surgery or during the recuperating period. You cannot stay by their side every day, and there is nowhere else they would rather be than in the comforts of their home.</span></font></div>', NULL, NULL, NULL, ''),
(2, 'contactus', 'Contact Us', '890,Sector 62, Gyan Sarovar, GAIL Noida(Delhi/NCR)', 'info@gmail.com', 8989998989, NULL, '10:30 am to 7:30 pm'),
(3, 'rules', 'Rules', '<div class=\"wpb_row vc_row-fluid vc_custom_1415091130045\" style=\"box-sizing: inherit; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><div class=\"vc_col-sm-12 wpb_column column_container\" style=\"box-sizing: inherit;\"><div class=\"wpb_wrapper\" style=\"box-sizing: inherit;\"><div class=\"wpb_text_column wpb_content_element \" style=\"box-sizing: inherit;\"><div class=\"wpb_wrapper\" style=\"box-sizing: inherit;\"><ul style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 0.5em; margin-left: 1em; list-style-position: initial; list-style-image: initial; padding: 0px;\"><li style=\"text-align: left; box-sizing: inherit;\">Firearms and weapons are not allowed in premises.</li><li style=\"text-align: left; box-sizing: inherit;\">Keeping pets are not allowed in premises .</li><li style=\"text-align: left; box-sizing: inherit;\">Non Vegetarian Food is Prohibited</li><li style=\"text-align: left; box-sizing: inherit;\">All residents shall maintain discipline and ensure that other residents are not disturbed by their any act.</li><li style=\"text-align: left; box-sizing: inherit;\">our minimum lock in period is six month and after six month if discharge require than minimum two month notice require for refund of security.</li></ul></div></div></div></div></div><div class=\"wpb_row vc_row-fluid vc_custom_1415091139991\" style=\"box-sizing: inherit; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><div class=\"vc_col-sm-12 wpb_column column_container\" style=\"box-sizing: inherit;\"><div class=\"wpb_wrapper\" style=\"box-sizing: inherit;\"><div id=\"section-14-1416982836\" class=\" dt-section-head left size-default\" style=\"box-sizing: inherit;\"><h4 class=\"section-main-title\" style=\"text-align: left; box-sizing: inherit; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; color: rgb(47, 163, 173); font-weight: 600; font-size: 18px;\">Rules for Visitors</h4><ul style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 0.5em; margin-left: 1em; list-style-position: initial; list-style-image: initial; padding: 0px;\"><li style=\"text-align: left; box-sizing: inherit;\">Visiting hours for the guest will be from 10am to 6pm , Only identified guests are allowed inside the home.</li><li style=\"text-align: left; box-sizing: inherit;\">Guests are not allowed to stay overnight in their residentâ€™s without the permission from the management.</li></ul><h3 class=\"section-main-title\" style=\"text-align: left; box-sizing: inherit; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; color: rgb(47, 163, 173); font-weight: 600; font-size: 20px;\">In case of Emergency / Mishappening</h3></div><div class=\"wpb_text_column wpb_content_element \" style=\"box-sizing: inherit;\"><div class=\"wpb_wrapper\" style=\"box-sizing: inherit;\"><p align=\"justify\" style=\"text-align: left; box-sizing: inherit; margin-right: 0px; margin-bottom: 15px; margin-left: 0px;\">In case of any mishappening or any emergency situation with any resident, the management shall take steps to intimate the relatives/ next of kin immediately. We will also take the necessary steps as per the protocol to control the situation in safe and respected manner.</p></div></div></div></div></div>', NULL, NULL, NULL, ''),
(4, 'eligibility', 'Eligibility', '<ul style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 0.5em; margin-left: 1em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\">Minimum Age Required is 50 years.</li><li style=\"box-sizing: inherit;\">Person should not be suffering from any infectious disease.</li><li style=\"box-sizing: inherit;\">The Person should be free from addiction of any kind.</li></ul>', NULL, NULL, NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `tblregistration`
--

CREATE TABLE `tblregistration` (
  `ID` int(11) NOT NULL,
  `LastName` varchar(100) NOT NULL,
  `DOB` date NOT NULL,
  `Gender` varchar(10) NOT NULL,
  `Address` text NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `FamilyHistory` text DEFAULT NULL,
  `DateSubmitted` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblregistration`
--

INSERT INTO `tblregistration` (`ID`, `LastName`, `DOB`, `Gender`, `Address`, `Phone`, `Email`, `FamilyHistory`, `DateSubmitted`) VALUES
(6, 'Reily', '2024-07-31', 'Male', '4444', '4568971000', '1214moeuit@gamil.com', '', '2024-08-24 15:49:54'),
(14, 'Phool Hayman Zaw', '1999-02-12', 'Female', '12th,yangon', '9667990959', '1214moeuit!@gamil.com', 'asd', '2024-09-11 20:52:31'),
(15, 'Moe Thu Thu Khin', '1954-12-12', 'Female', '12th,yangon', '0966799095', '1214moeuit!@gamil.com', 'kloi', '2024-09-11 21:09:33'),
(16, 'sam', '1925-12-04', 'Male', '', '9667990959', '', '', '2024-09-11 22:18:55'),
(17, 'Moroe', '1978-12-04', 'Female', '', '09456789', '', '', '2024-09-11 22:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `tblseniorcitizen`
--

CREATE TABLE `tblseniorcitizen` (
  `ID` int(5) NOT NULL,
  `Name` varchar(250) DEFAULT NULL,
  `DateofBirth` date DEFAULT NULL,
  `ContactNumber` bigint(10) DEFAULT NULL,
  `CommunicationAddress` mediumtext DEFAULT NULL,
  `EmergencyAddress` mediumtext DEFAULT NULL,
  `EmergencyContactnumber` bigint(10) DEFAULT NULL,
  `AddedBy` varchar(100) DEFAULT NULL,
  `RegitrationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblseniorcitizen`
--

INSERT INTO `tblseniorcitizen` (`ID`, `Name`, `DateofBirth`, `ContactNumber`, `CommunicationAddress`, `EmergencyAddress`, `EmergencyContactnumber`, `AddedBy`, `RegitrationDate`) VALUES
(1, 'mm', '1956-01-05', 8978979878, 'hiyyiuiyuiyiuyuiyuiyuuihiuyiuyiu-90909', 'hkjhkjhjkhkjhkjhjkhkjhjjkhjkhjkvurtrcyetret', 9789798789, 'admin', '2022-05-26 12:55:43'),
(4, 'moo', '1966-01-05', 1111111111, 'J-890 Jaslamer', 'J-890 Jaslamer<br>', 0, 'admin', '2022-05-27 05:38:02');

-- --------------------------------------------------------

--
-- Table structure for table `tblservices`
--

CREATE TABLE `tblservices` (
  `ID` int(5) NOT NULL,
  `ServiceTitle` varchar(250) DEFAULT NULL,
  `ServiceDescription` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblservices`
--

INSERT INTO `tblservices` (`ID`, `ServiceTitle`, `ServiceDescription`, `CreationDate`) VALUES
(1, 'Security Facilities', '<p align=\"justify\" style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Safety and security is an important responsibility of management, Old Age Home Delhi is well equiped with all safety and security features to provide safe and secure environment to the residents.</span></p><ul style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 0.5em; margin-left: 1em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Emergency Alarm System.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">24Ã—7 well trained security Guard.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">CCTV Coverage of entire Building.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Fire Alarm System &amp; Fire Extinguisher Available</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Emergency Button in all Rooms and Washrooms.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Intercom Facility.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Railings available in whole building for support.</span></li></ul>', '2022-05-26 06:22:10'),
(2, 'Medical Facilities', '<p align=\"justify\" style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Depending on the level of care required, our compassionate and caring staff provides around-the-clock personal care, assists with medical needs, health and exercise and also facilitates strong social connections. Our healthcare center is well-stocked with medicines and equipped to administer First Aid for most emergencies. Old Age Home Delhi provides the basic medical needs to the residents.</span></p><ul style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 0.5em; margin-left: 1em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">24Ã—7 Ambulance Facility</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Nurses available</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Doctors available</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Emergency care equipment available</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Physiotherapy &amp; Personal Care Assistance</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Wheel Chair Assistance.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Dietician Consultation.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Tie up with near by multi speciality hospital.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">House Attendant</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Naturopathy.</span></li></ul>', '2022-05-26 06:22:52'),
(3, 'House Keeping Facilities', '<span style=\"color: rgb(0, 0, 0); font-family: Asap, sans-serif; font-size: 14px;\">We have professionally trained, courteous housekeeping staff experienced in elderly care keeping, rather than just housekeeping. They are responsible for maintaining cleanliness of all living units as well as the common areas and to set the highest standard of hygience and sanitation of the facility.</span><br>', '2022-05-26 06:26:26'),
(4, 'Optional Facilities', '<p align=\"justify\" style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Keeping in mind that some senior citizens require Some unique and extra personal care, Old Age Home Delhi offers optional facilities at an extra cost :-</span></p><ul style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 0.5em; margin-left: 1em; list-style-position: initial; list-style-image: initial; padding: 0px; color: rgb(153, 153, 153); font-family: Asap, sans-serif; font-size: 14px;\"><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Personal Attendant.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Guest Room.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">ISD Calling.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Daily need Physiotherapy.</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Toiletries Accessories .</span></li><li style=\"box-sizing: inherit;\"><span style=\"box-sizing: inherit; color: rgb(0, 0, 0);\">Dr. on Call.</span></li></ul>', '2022-05-26 06:26:58');

-- --------------------------------------------------------

--
-- Table structure for table `tblvolregister`
--

CREATE TABLE `tblvolregister` (
  `ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `DOB` date NOT NULL,
  `Gender` varchar(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(11) NOT NULL,
  `Address` text NOT NULL,
  `ZipCode` varchar(11) NOT NULL,
  `School` text DEFAULT NULL,
  `Department` text NOT NULL,
  `Interest` text NOT NULL,
  `Available` varchar(255) NOT NULL,
  `Schedule` text NOT NULL,
  `Reason` text DEFAULT NULL,
  `Experience` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblvolunteer`
--

CREATE TABLE `tblvolunteer` (
  `ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `DOB` date NOT NULL,
  `Gender` varchar(10) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Phone` varchar(11) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `ZipCode` varchar(10) NOT NULL,
  `School` text NOT NULL,
  `Department` text NOT NULL,
  `Interest` text NOT NULL,
  `Available` text NOT NULL,
  `Schedule` text DEFAULT NULL,
  `Reason` text DEFAULT NULL,
  `Experience` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblvolunteer`
--

INSERT INTO `tblvolunteer` (`ID`, `Name`, `DOB`, `Gender`, `Email`, `Phone`, `Address`, `ZipCode`, `School`, `Department`, `Interest`, `Available`, `Schedule`, `Reason`, `Experience`) VALUES
(7, 'Su Su', '2004-08-12', 'Female', 'su@gmail.com', '0974658392', 'Yangon', '', '', '', 'Tidying rooms/Laundry', 'Wednesday', '', '', ''),
(8, 'April Nwe', '2002-04-04', 'Female', 'april@gmail.com', '0987654321', 'Thit San', '04011', '', '', 'Reading books', 'Wednesday, Friday', '', '<br>', '<br>'),
(9, 'KiKi', '1999-05-08', 'Female', 'kiki@gmail.com', '09567839212', 'Thandar (1) street', '11234', 'UCSY', '', 'Meal preparation', 'Monday, Tuesday', '', '', ''),
(12, 'Thazin', '2005-07-06', 'Male', 'thazin@gmail.com', '01356482', 'Mandalay', '11111', '', '', 'Reading books, Gardening', 'Saturday', '', 'I love my grandparents.\r\n', ''),
(13, 'Moe Thu', '2007-09-12', 'Female', 'moe@gmail.com', '09876467453', 'Yangon', '', '', '', 'Gardening', 'Wednesday, Thursday', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `consumables`
--
ALTER TABLE `consumables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donation_form`
--
ALTER TABLE `donation_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donation_table`
--
ALTER TABLE `donation_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrationform`
--
ALTER TABLE `registrationform`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblcontact`
--
ALTER TABLE `tblcontact`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblpage`
--
ALTER TABLE `tblpage`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblregistration`
--
ALTER TABLE `tblregistration`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblseniorcitizen`
--
ALTER TABLE `tblseniorcitizen`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblservices`
--
ALTER TABLE `tblservices`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblvolregister`
--
ALTER TABLE `tblvolregister`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblvolunteer`
--
ALTER TABLE `tblvolunteer`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `consumables`
--
ALTER TABLE `consumables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `donation_form`
--
ALTER TABLE `donation_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `donation_table`
--
ALTER TABLE `donation_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `registrationform`
--
ALTER TABLE `registrationform`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblcontact`
--
ALTER TABLE `tblcontact`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblpage`
--
ALTER TABLE `tblpage`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblregistration`
--
ALTER TABLE `tblregistration`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tblseniorcitizen`
--
ALTER TABLE `tblseniorcitizen`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblservices`
--
ALTER TABLE `tblservices`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblvolregister`
--
ALTER TABLE `tblvolregister`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblvolunteer`
--
ALTER TABLE `tblvolunteer`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
