-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306:3306
-- Generation Time: Jan 05, 2025 at 05:23 PM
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
-- Database: `db_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(10) NOT NULL,
  `admin_name` varchar(30) NOT NULL,
  `admin_email` varchar(30) NOT NULL,
  `admin_password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'adhya', 'adhyaks@gmail.com', '111'),
(2, 'nandana', 'nandana@gmail.com', '07'),
(3, 'Gouri Nandana.M', 'gourinandanam11@gmail.com', 'akku@2004');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_date` varchar(100) NOT NULL DEFAULT '0',
  `booking_status` varchar(100) NOT NULL DEFAULT '0',
  `booking_amount` int(11) NOT NULL DEFAULT 0,
  `customer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_date`, `booking_status`, `booking_amount`, `customer_id`) VALUES
(1, '2024-11-07', '1', 1103, 10),
(2, '2024-11-07', '1', 1103, 10),
(3, '2024-11-07', '1', 1103, 10),
(4, '2024-11-07', '1', 1103, 10),
(5, '2024-11-07', '1', 1103, 10),
(6, '2024-11-07', '1', 1103, 10),
(7, '2024-11-07', '1', 1103, 10),
(8, '2024-11-07', '5', 1103, 10),
(9, '2024-11-09', '5', 500, 11),
(10, '2025-01-05', '1', 700, 13),
(11, '2024-11-29', '5', 1000, 12),
(12, '2025-01-05', '1', 700, 13),
(13, '2025-01-05', '5', 700, 13),
(14, '2025-01-05', '0', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `brand_id` int(110) NOT NULL,
  `brand_name` varchar(110) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`brand_id`, `brand_name`) VALUES
(2, 'Maybeline'),
(6, 'Loreal Paris'),
(7, '82 E'),
(8, 'Anomaly'),
(9, 'Dove'),
(10, 'Minimalist'),
(13, 'Tony and Guy');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `cart_quantity` varchar(100) NOT NULL DEFAULT '1',
  `product_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `cart_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `cart_quantity`, `product_id`, `booking_id`, `cart_status`) VALUES
(1, '1', 1, 1, 1),
(2, '1', 1, 2, 1),
(3, '1', 1, 3, 1),
(4, '1', 2, 4, 1),
(5, '1', 4, 5, 1),
(6, '1', 5, 6, 1),
(7, '1', 6, 6, 1),
(8, '1', 7, 6, 1),
(9, '1', 4, 7, 1),
(10, '1', 5, 7, 1),
(11, '1', 4, 8, 1),
(12, '1', 6, 8, 1),
(13, '1', 5, 8, 1),
(14, '1', 6, 9, 1),
(15, '1', 7, 9, 1),
(16, '1', 5, 10, 2),
(17, '1', 7, 10, 2),
(18, '1', 8, 11, 2),
(19, '1', 7, 11, 1),
(20, '1', 11, 12, 2),
(21, '1', 12, 12, 2),
(22, '1', 13, 12, 2),
(23, '1', 12, 13, 2),
(24, '1', 12, 14, 0),
(25, '1', 11, 14, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(15, 'Hair Treatments'),
(16, 'Skincare and Facials'),
(17, 'Body'),
(18, 'Nails'),
(20, 'Makeup'),
(21, 'Hair Styling');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(50) NOT NULL,
  `complaint_file` varchar(100) NOT NULL,
  `complaint_content` varchar(500) NOT NULL,
  `complaint_date` varchar(10) NOT NULL,
  `complaint_status` int(11) DEFAULT 0,
  `complaint_reply` varchar(500) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_file`, `complaint_content`, `complaint_date`, `complaint_status`, `complaint_reply`, `customer_id`, `product_id`) VALUES
(1, 'Haooo', '', 'gkjkhj', '2024-10-31', 0, '', 10, 1),
(2, 'Haooo', 'log.jpeg', 'gkjj', '2024-10-31', 0, '', 10, 2),
(3, 'jhghjgk', 'download (4).jpeg', 'ffhgjmb', '2024-11-29', 0, '', 12, 7);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `customer_id` int(10) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_gender` varchar(100) NOT NULL,
  `customer_address` varchar(100) NOT NULL,
  `district_id` int(11) NOT NULL,
  `place_id` int(11) NOT NULL,
  `customer_photo` varchar(100) NOT NULL,
  `customer_pass` varchar(100) NOT NULL,
  `customer_contact` varchar(110) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`customer_id`, `customer_name`, `customer_email`, `customer_gender`, `customer_address`, `district_id`, `place_id`, `customer_photo`, `customer_pass`, `customer_contact`) VALUES
(7, 'anju', 'anju@gmail', 'Female', '     ambalamedu     ', 6, 18, 'WhatsApp Image 2024-07-03 at 11.20.10 PM.jpeg', '345', '00'),
(8, 'Nandu', 'navendunandu@gmail.com', 'Male', 'Home', 6, 18, 'polish.jpg', 'Q1q2q3q4q5q6q7q8q9', '8289900958'),
(9, 'adhya', 'abc@gmail.com', 'Female', 'gfahgghjv', 6, 22, 'pic3.jpg', '333', '8289900958'),
(10, 'Anu', 'anu12@gmail.com', 'Female', 'abcd', 1, 1, 'log.jpeg', '123', '1234'),
(11, 'Ben Ten', 'benyohannanillickal@gmail.com', 'Male', 'illickal ', 1, 3, 'facial (1).png', 'ben@2004', '8289900958'),
(12, 'Adhya KS', 'adhya1704@gmail.com', 'Female', 'chottanikkara 123', 2, 2, 'download (4).jpeg', 'asdf', '8289955868'),
(13, 'Ben Ten', 'benyohannanillickal@gmail.com', 'Male', 'chottanikkara', 1, 3, 'download (3).jpeg', 'ben', '8289955868');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'Ernakulam'),
(2, 'kottayam'),
(3, 'Thrissur');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_manageservice`
--

CREATE TABLE `tbl_manageservice` (
  `ms_id` int(110) NOT NULL,
  `ms_rate` varchar(110) NOT NULL,
  `service_id` int(110) NOT NULL,
  `salon_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(10) NOT NULL,
  `place_name` varchar(30) NOT NULL,
  `district_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(5, 'Kothamangalam', 1),
(6, 'Thripunithara', 1),
(7, 'Aluva', 1),
(8, 'Pala', 2),
(9, 'Kaduthuruthy', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(110) NOT NULL,
  `product_price` varchar(110) NOT NULL,
  `product_photo` varchar(200) NOT NULL,
  `salon_id` int(110) NOT NULL,
  `subcategory_id` int(110) NOT NULL,
  `brand_id` int(110) NOT NULL,
  `product_details` varchar(110) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_name`, `product_price`, `product_photo`, `salon_id`, `subcategory_id`, `brand_id`, `product_details`) VALUES
(1, 'Product1', '200', '2de3ee525c65676e8b3dde781a6f463f.jpg', 2, 22, 1, 'Hi'),
(3, 'Maybelline fit me foundation', '203', 'mp.jpeg', 1, 0, 2, 'Maybelline fit me foundation '),
(4, 'Foundation', '203', 'mp.jpeg', 1, 27, 2, 'Maybelline fit me foundation'),
(5, 'Hair Repairing Shampoo', '700', 'download (2).jpeg', 5, 39, 6, 'Hair Repairing Shampoo Loreal'),
(6, 'Face Serum', '200', 'f65a364502031b15e7a95680af582899.jpg', 5, 30, 7, 'Face serum for all skin types'),
(7, 'Body Lotion', '300', 'hcare.jpg', 5, 37, 3, 'body lotion'),
(8, 'lipstick', '700', 'download (1).jpeg', 4, 28, 2, '345edfhvn'),
(9, 'Loreal Paris Revitalift ', '540', 's1.jpg', 9, 0, 6, 'Loreal Paris Revitalift'),
(10, 'Loreal Paris Revitalift 1.5 Hyaluronic Acid Serum', '516', 's1.jpg', 9, 30, 6, 'loreal Paris Revitalift 1.5 Hyaluronic Acid Serum, Volume: 30ml, Intensely hydrates, smooths, and replumps ski'),
(11, 'Dove spa kit', '500', 'spa.jpg', 9, 33, 9, 'spa kit'),
(12, 'Hair repairing masks', '700', 'Toni & Guy Colour Amplify Hair Mask Sunset Blonde 200ml.jpg', 10, 34, 13, 'This is an hair repairing mask.'),
(13, 'Tony and GUy conditioner', '1000', 'http___helensfashionblog_blogspot.co (1).uk_ Tony & Guy shampoo review', 10, 36, 13, 'Conditioner fo all hair type\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(110) NOT NULL,
  `rating_values` int(110) NOT NULL,
  `rating_content` varchar(110) NOT NULL,
  `rating_datetime` varchar(200) NOT NULL,
  `product_id` int(110) NOT NULL,
  `customer_id` int(110) NOT NULL,
  `salon_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_values`, `rating_content`, `rating_datetime`, `product_id`, `customer_id`, `salon_id`) VALUES
(1, 5, 'Good Servece', '2024-10-31 13:44:46', 0, 10, 6),
(2, 2, 'gjhg', '2024-10-31 14:39:42', 2, 10, 0),
(3, 3, 'avg', '2024-11-07 01:27:40', 5, 10, 0),
(4, 4, 'bbekjh', '2024-11-09 14:10:15', 7, 11, 0),
(5, 3, 'good', '2024-11-09 14:10:45', 6, 11, 0),
(6, 3, 'tfgvb', '2024-11-29 11:51:33', 7, 12, 0),
(7, 3, 'good', '2025-01-05 13:22:47', 12, 13, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_salon`
--

CREATE TABLE `tbl_salon` (
  `salon_id` int(11) NOT NULL,
  `salon_name` varchar(110) NOT NULL,
  `salon_email` varchar(110) NOT NULL,
  `salon_address` varchar(100) NOT NULL,
  `place_id` varchar(110) NOT NULL,
  `salon_logo` varchar(300) NOT NULL,
  `salon_proof` varchar(300) NOT NULL,
  `salon_pass` varchar(110) NOT NULL,
  `salon_contact` varchar(110) NOT NULL,
  `salon_vstatus` int(11) NOT NULL,
  `salon_stime` varchar(50) NOT NULL,
  `salon_ctime` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_salon`
--

INSERT INTO `tbl_salon` (`salon_id`, `salon_name`, `salon_email`, `salon_address`, `place_id`, `salon_logo`, `salon_proof`, `salon_pass`, `salon_contact`, `salon_vstatus`, `salon_stime`, `salon_ctime`) VALUES
(5, 'Lyra Salon', 'gourinandanam11@gmail.com', 'lyra salon,Thripunithara', '1', 'brush.jpg', '', 'Akku', '.8289900958', 1, '04:28', '05:29'),
(9, 'Fashion Fleek', 'hradyaeldhose23@gmail.com', 'Fashion Fleek,Kothamangalm,Ernakulam', '5', 's1.jpeg', 'Tulum Luxury Collection.jpg', '123', '8129429893', 1, '09:00', '20:00'),
(10, 'Tony And Guy', 'rajimg81@gmail.com', 'Tony & Guy ,Thripunithara,Ekm', '6', 'Download premium png of Hair salon Instagram post template about beauty salon, absence, architecture, barber shop, and bathroom 13049599.jpg', 'WhatsApp Image 2025-01-04 at 11.35.25 PM.jpeg', 'raji', '.8848982724', 1, '10:00', '07:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_salonservices`
--

CREATE TABLE `tbl_salonservices` (
  `ss_id` int(100) NOT NULL,
  `service_id` int(100) NOT NULL,
  `ss_rate` int(100) NOT NULL,
  `salon_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_salonservices`
--

INSERT INTO `tbl_salonservices` (`ss_id`, `service_id`, `ss_rate`, `salon_id`) VALUES
(5, 12, 700, 5),
(6, 13, 300, 4),
(7, 19, 800, 4),
(8, 14, 700, 9),
(9, 13, 250, 10),
(10, 19, 750, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_servicebooking`
--

CREATE TABLE `tbl_servicebooking` (
  `sb_id` int(100) NOT NULL,
  `sb_date` varchar(20) NOT NULL,
  `sb_fordate` varchar(20) NOT NULL,
  `sb_time` varchar(20) NOT NULL,
  `customer_id` int(100) NOT NULL,
  `ss_id` int(100) NOT NULL,
  `sb_status` varchar(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_servicebooking`
--

INSERT INTO `tbl_servicebooking` (`sb_id`, `sb_date`, `sb_fordate`, `sb_time`, `customer_id`, `ss_id`, `sb_status`) VALUES
(1, '2024-08-18', '2024-08-16', '16:00:00.000000', 9, 5, '1'),
(2, '2024-09-03', '2024-08-31', '10:43:00.000000', 7, 1, '0'),
(3, '2024-12-31', '2024-08-31', '23:59:00.000000', 0, 5, '1'),
(4, '2024-12-31', '2024-08-31', '23:59', 0, 5, '1'),
(5, '2024-12-31', '2024-08-31', '23:59', 7, 5, '4'),
(6, '2024-10-30', '2024-10-30', '22:19', 10, 1, '4'),
(7, '2024-11-01', '2024-10-31', '17:31', 10, 1, '1'),
(8, '2024-10-31', '2024-10-31', '16:34', 10, 1, '1'),
(9, '2024-11-21', '2024-11-07', '06:22', 10, 3, '1'),
(10, '2024-11-23', '2024-11-07', '14:59', 10, 5, '0'),
(11, '2024-11-28', '2024-11-07', '11:51', 10, 5, '0'),
(12, '2024-11-12', '2024-11-07', '15:55', 10, 3, '1'),
(13, '2024-11-29', '2024-11-09', '17:03', 11, 3, '1'),
(14, '2024-11-29', '2024-11-29', '15:20', 13, 5, '0'),
(15, '2024-11-30', '2024-11-29', '10:36', 13, 3, '0'),
(16, '2024-11-29', '2024-11-29', '10:40', 13, 3, '0'),
(17, '2024-11-30', '2024-11-29', '13:35', 13, 3, '0'),
(18, '2024-11-30', '2024-11-29', '14:37', 13, 4, '0'),
(19, '2024-11-30', '2024-11-29', '14:47', 12, 7, '1'),
(20, '2025-01-07', '2025-01-05', '13:18', 13, 9, '1');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services`
--

CREATE TABLE `tbl_services` (
  `service_id` int(30) NOT NULL,
  `service_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_services`
--

INSERT INTO `tbl_services` (`service_id`, `service_name`) VALUES
(12, 'hair service'),
(13, 'Nail Services'),
(14, 'Skin Services'),
(15, 'Products'),
(16, 'consultation'),
(17, 'Speciality Services'),
(18, 'body'),
(19, 'Makeup');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` int(110) NOT NULL,
  `stock_quantity` varchar(110) NOT NULL,
  `stock_date` date NOT NULL,
  `product_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `stock_quantity`, `stock_date`, `product_id`) VALUES
(2, '20', '2024-11-06', 0),
(3, '20', '2024-11-06', 0),
(6, '20', '2025-01-04', 0),
(7, '', '2025-01-04', 0),
(8, '2', '2025-01-04', 0),
(9, '7', '2025-01-04', 0),
(10, '20', '2025-01-04', 0),
(12, '20', '2025-01-04', 0),
(13, '20', '2025-01-04', 0),
(14, '20', '2025-01-04', 0),
(15, '20', '2025-01-04', 5),
(16, '10', '2025-01-04', 11),
(17, '20', '2025-01-05', 12),
(19, '11', '2025-01-05', 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(10) NOT NULL,
  `subcategory_name` varchar(30) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'haircut', 0),
(2, 'haircut', 0),
(3, 'haircut', 0),
(4, 'haircut', 0),
(5, 'haircut', 0),
(6, 'haircut', 0),
(7, 'haircut', 0),
(8, 'haircut', 0),
(9, 'haircut', 0),
(10, 'haircut', 0),
(11, 'haircut', 0),
(12, 'haircut', 0),
(13, 'haircut', 0),
(16, 'efg', 1),
(18, 'lair', 10),
(19, 'ped', 13),
(20, 'manicure', 13),
(21, 'bangs', 12),
(23, 'Hair Colouring', 15),
(24, 'manicure', 18),
(25, 'extension', 18),
(26, 'pedicure', 18),
(27, 'bridal', 20),
(28, 'Essentials', 20),
(29, 'Face Masks', 16),
(30, 'Serum', 16),
(31, 'Scrubs', 16),
(32, 'Moisturizer', 16),
(33, 'Spa kits', 15),
(34, 'Hair masks', 15),
(36, 'Conditioner', 15),
(37, 'Lotions', 17),
(38, 'Essentiall oils', 17),
(39, 'Shampoo', 15);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_manageservice`
--
ALTER TABLE `tbl_manageservice`
  ADD PRIMARY KEY (`ms_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_salon`
--
ALTER TABLE `tbl_salon`
  ADD PRIMARY KEY (`salon_id`);

--
-- Indexes for table `tbl_salonservices`
--
ALTER TABLE `tbl_salonservices`
  ADD PRIMARY KEY (`ss_id`);

--
-- Indexes for table `tbl_servicebooking`
--
ALTER TABLE `tbl_servicebooking`
  ADD PRIMARY KEY (`sb_id`);

--
-- Indexes for table `tbl_services`
--
ALTER TABLE `tbl_services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `brand_id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `customer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_manageservice`
--
ALTER TABLE `tbl_manageservice`
  MODIFY `ms_id` int(110) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_salon`
--
ALTER TABLE `tbl_salon`
  MODIFY `salon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_salonservices`
--
ALTER TABLE `tbl_salonservices`
  MODIFY `ss_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_servicebooking`
--
ALTER TABLE `tbl_servicebooking`
  MODIFY `sb_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_services`
--
ALTER TABLE `tbl_services`
  MODIFY `service_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
