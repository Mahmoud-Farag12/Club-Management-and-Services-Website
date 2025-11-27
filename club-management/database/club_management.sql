-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2025 at 11:28 PM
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
-- Database: `club_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `title`, `content`, `image`, `created_at`) VALUES
(5, 'Rerum molestiae nesc', 'Modi pariatur Quasi Modi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur QuasiModi pariatur Quasi', '1746926283-next-match-bg.jpg', '2025-05-11 00:18:03'),
(6, 'Eligendi in non volu', 'Et eum deserunt veli Et eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veliEt eum deserunt veli', '1746926316-club-gallery-img5.jpg', '2025-05-11 00:18:36');

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('available','full') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `name`, `image`, `description`, `price`, `status`, `created_at`) VALUES
(9, 'FootBall', 'uploads/68194f09c9de2.jpg', 'Et cupiditate est vo', 120000.00, 'available', '2025-05-05 23:51:37'),
(11, 'Tennis', 'uploads/681df8c778f07.jpg', 'sadsfdgfhg', 801.00, 'available', '2025-05-09 12:44:55');

-- --------------------------------------------------------

--
-- Table structure for table `activity_bookings`
--

CREATE TABLE `activity_bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity_id` int(11) NOT NULL,
  `playground_id` int(11) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `time_slot_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_bookings`
--

INSERT INTO `activity_bookings` (`id`, `user_id`, `activity_id`, `playground_id`, `booking_date`, `status`, `time_slot_id`, `created_at`) VALUES
(35, 96, 9, 13, '2025-05-09 22:52:18', 'cancelled', 17, '2025-05-09 22:52:18'),
(36, 96, 9, 13, '2025-05-09 22:55:46', 'confirmed', 12, '2025-05-09 22:55:46'),
(37, 97, 9, 13, '2025-05-13 20:51:58', 'confirmed', 16, '2025-05-13 20:51:58'),
(38, 96, 9, 13, '2025-05-17 10:19:33', 'cancelled', 20, '2025-05-17 10:19:33'),
(41, 96, 9, 13, '2025-05-17 19:07:36', 'cancelled', 15, '2025-05-17 19:07:36'),
(42, 96, 9, 13, '2025-05-18 19:18:49', 'pending', 15, '2025-05-18 19:18:49'),
(43, 96, 9, 13, '2025-05-18 19:19:50', 'pending', 12, '2025-05-18 19:19:50'),
(44, 97, 9, 13, '2025-05-18 21:09:26', 'cancelled', 16, '2025-05-18 21:09:26'),
(45, 97, 9, 13, '2025-05-18 21:19:32', 'pending', 20, '2025-05-18 21:19:32'),
(46, 96, 9, 13, '2025-05-19 07:05:27', 'cancelled', 13, '2025-05-19 07:05:27'),
(47, 96, 9, 13, '2025-05-22 19:20:38', 'confirmed', 14, '2025-05-22 19:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `activity_time_slots`
--

CREATE TABLE `activity_time_slots` (
  `id` int(11) NOT NULL,
  `playground_id` int(11) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `status` enum('available','booked') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_time_slots`
--

INSERT INTO `activity_time_slots` (`id`, `playground_id`, `start_time`, `end_time`, `price`, `status`, `created_at`) VALUES
(12, 13, '14:22:00', '22:05:00', 189.00, 'booked', '2025-05-09 12:45:13'),
(13, 13, '05:41:00', '06:44:00', 147.00, 'available', '2025-05-09 12:45:19'),
(14, 13, '10:35:00', '19:40:00', 822.00, 'booked', '2025-05-09 12:45:23'),
(15, 13, '05:22:00', '10:20:00', 126.00, 'booked', '2025-05-09 12:45:42'),
(16, 13, '15:46:25', '16:46:25', 801.00, 'available', '2025-05-09 12:46:25'),
(17, 13, '17:46:25', '18:46:25', 801.00, 'available', '2025-05-09 12:46:25'),
(18, 13, '19:46:25', '20:46:25', 801.00, 'available', '2025-05-09 12:46:25'),
(19, 13, '08:38:00', '00:42:00', 121.00, 'available', '2025-05-09 15:59:08'),
(20, 13, '01:45:00', '21:24:00', 424.00, 'booked', '2025-05-09 15:59:22');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` int(55) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `password`, `created_at`, `role`, `image`) VALUES
(9, 'Ahmed Hesham', 'ahmedhesh392002@gmail.com', 1026704358, '$2y$10$qC3v9lPb1rle1kbJQ4QhiemqDK3knfz2ft/CMkzqHigKgQtDyaj1W', '2025-03-25 13:03:42', 'admin', 'app/users/uploads/88805372bdbb269c20b00c9c96db1fc8872.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `approved_memberships`
--

CREATE TABLE `approved_memberships` (
  `id` int(11) NOT NULL,
  `membership_request_id` int(11) NOT NULL,
  `approval_code` varchar(255) NOT NULL,
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `valid_until` date DEFAULT NULL,
  `status` enum('active','expired') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approved_memberships`
--

INSERT INTO `approved_memberships` (`id`, `membership_request_id`, `approval_code`, `approved_at`, `valid_until`, `status`) VALUES
(12, 65, 'A583C7F909', '2025-05-04 00:46:59', '2026-05-04', 'active'),
(13, 66, '034FDDF9A7', '2025-05-04 00:51:12', '2026-05-04', 'active'),
(14, 71, '5AE2A036A8', '2025-05-04 00:57:10', '2026-05-04', 'active'),
(25, 83, '437FFE4348', '2025-05-15 23:02:38', '2026-05-16', 'active'),
(27, 85, '23E6D765A7', '2025-05-15 23:07:49', '2026-05-16', 'active'),
(28, 87, 'B184A1D0E2', '2025-05-15 23:20:13', '2026-05-16', 'active'),
(30, 89, '8B650982BA', '2025-05-15 23:24:20', '2026-05-16', 'active'),
(31, 90, 'EC303997A9', '2025-05-15 23:26:34', '2026-05-16', 'active'),
(32, 91, 'D3BCFD6087', '2025-05-15 23:29:56', '2026-05-16', 'active'),
(33, 92, '27A49BD0C1', '2025-05-15 23:34:20', '2026-05-16', 'active'),
(34, 93, 'F915B91464', '2025-05-15 23:36:08', '2026-05-16', 'active'),
(36, 95, '1B479949D7', '2025-05-17 09:47:14', '2026-05-17', 'active'),
(37, 72, '090851615C', '2025-05-17 18:52:11', '2026-05-17', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `category_merchandise`
--

CREATE TABLE `category_merchandise` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_merchandise`
--

INSERT INTO `category_merchandise` (`id`, `name`, `description`, `created_at`) VALUES
(8, 'T-Shirts', 'Club-branded athletic and casual tees.', '2025-03-27 23:59:42'),
(9, 'Hats & Caps', 'Club-logo caps and beanies.', '2025-03-28 00:07:17'),
(14, 'Socks', 'Comfortable, athletic club socks.', '2025-04-21 19:43:18'),
(15, 'Shoes', 'Shoes fit all (Men - Women - childern)', '2025-05-03 21:02:21'),
(16, 'Bags & Backpacks', 'Gear bags with club branding.', '2025-05-24 09:18:53'),
(17, 'Balls', 'Official balls for training and matches.', '2025-05-24 09:19:55'),
(18, 'Gym Equipment', 'Basic gear for fitness and workouts.', '2025-05-24 09:21:18'),
(19, 'Shorts', 'Lightweight and breathable sport shorts.', '2025-05-24 09:28:14');

-- --------------------------------------------------------

--
-- Stand-in structure for view `category_performance`
-- (See below for the actual view)
--
CREATE TABLE `category_performance` (
`id` int(11)
,`name` varchar(100)
,`product_count` bigint(21)
,`order_count` bigint(21)
,`units_sold` decimal(32,0)
,`total_revenue` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(4, 'Mohamed Tarek', 'mohamed@example.com', 'Bug Report', 'There is a bug in the payment page.', '2025-04-15 22:07:41'),
(6, 'Omar Khaled', 'omar@example.com', 'Suggestion', 'Add more payment options please.', '2025-04-15 22:07:41'),
(7, 'Nour Ayman', 'nour@example.com', 'Complaint', 'I am not satisfied with the response time.', '2025-04-15 22:07:41'),
(8, 'Youssef Adel', 'youssef@example.com', 'Contact Info', 'Can you call me back at 01112345678?', '2025-04-15 22:07:41'),
(9, 'Mona Fathy', 'mona@example.com', 'Request', 'Please reset my password.', '2025-04-15 22:07:41'),
(10, 'Tamer Emad', 'tamer@example.com', 'Business Proposal', 'Let’s discuss a partnership.', '2025-04-15 22:07:41'),
(14, 'Stephanie Black', 'vonulu@mailinator.com', 'Magna est dolores ve', 'Esse est consequatu', '2025-05-03 23:36:53'),
(15, 'Irma Buck', 'myxopyxyxo@mailinator.com', 'Eius adipisicing ea ', 'Deleniti minima ab a', '2025-05-03 23:37:00'),
(16, 'Danielle Gibbs', 'qifura@mailinator.com', 'Delectus rerum dolo', 'Necessitatibus aliqu', '2025-05-03 23:37:20'),
(17, 'Danielle Gibbs', 'qifura@mailinator.com', 'Delectus rerum dolo', 'Necessitatibus aliqu', '2025-05-03 23:39:47'),
(18, 'Danielle Gibbs', 'qifura@mailinator.com', 'Delectus rerum dolo', 'Necessitatibus aliqu', '2025-05-03 23:42:16'),
(19, 'Danielle Gibbs', 'qifura@mailinator.com', 'Delectus rerum dolo', 'Necessitatibus aliqu', '2025-05-03 23:42:24'),
(20, 'Harding Contreras', 'sosagehav@mailinator.com', 'Perferendis pariatur', 'Dolore qui vero dist', '2025-05-03 23:42:30'),
(21, 'Harding Contreras', 'sosagehav@mailinator.com', 'Perferendis pariatur', 'Dolore qui vero dist', '2025-05-03 23:42:33'),
(22, 'Harding Contreras', 'sosagehav@mailinator.com', 'Perferendis pariatur', 'Dolore qui vero dist', '2025-05-03 23:50:03'),
(23, 'Harding Contreras', 'sosagehav@mailinator.com', 'Perferendis pariatur', 'Dolore qui vero dist', '2025-05-03 23:50:41'),
(24, 'Harding Contreras', 'sosagehav@mailinator.com', 'Perferendis pariatur', 'Dolore qui vero dist', '2025-05-03 23:50:48'),
(25, 'Harding Contreras', 'sosagehav@mailinator.com', 'Perferendis pariatur', 'Dolore qui vero dist', '2025-05-03 23:50:57'),
(26, 'Drake Shepard', 'kozu@mailinator.com', 'Nam ipsam voluptatem', 'Reprehenderit enim s', '2025-05-03 23:51:15'),
(27, 'Drake Shepard', 'kozu@mailinator.com', 'Nam ipsam voluptatem', 'sdasfgh', '2025-05-03 23:51:29'),
(28, 'Victoria Craft', 'rokuw@mailinator.com', 'Qui id voluptatum e', 'Adipisicing nesciunt', '2025-05-03 23:52:03'),
(29, 'Victoria Craft', 'rokuw@mailinator.com', 'Qui id voluptatum e', 'Adipisicing nesciunt', '2025-05-03 23:54:17'),
(30, 'Victoria Craft', 'rokuw@mailinator.com', 'Qui id voluptatum e', 'doqycopufe@mailinator.com', '2025-05-03 23:54:29'),
(31, 'Ahmed', 'rokuw@mailinator.com', 'Qui id voluptatum e', 'Zxcvbvnm,', '2025-05-03 23:54:47'),
(33, 'Harlan Jennings', 'cehikivumu@mailinator.com', 'Incididunt impedit ', 'Dolores sapiente et ', '2025-05-03 23:56:21'),
(34, 'Rhea Marshall', 'qezezy@mailinator.com', 'Nulla aut natus nobi', 'Autem dignissimos ve', '2025-05-03 23:56:40'),
(37, 'Silas Cline', 'jimuzawit@mailinator.com', 'Excepturi sint cons', 'Dolorem nisi molesti', '2025-05-03 23:58:08'),
(38, 'Zephania Frederick', 'punusyn@mailinator.com', 'Est accusantium maio', 'Illum cumque sint e', '2025-05-04 01:00:02'),
(39, 'Ahmed Hesham Ahmed Ayad', 'nada@gmail.com', 'Qui id voluptatum e', 'qwrwtyrj', '2025-05-13 20:55:47');

-- --------------------------------------------------------

--
-- Stand-in structure for view `customer_order_summary`
-- (See below for the actual view)
--
CREATE TABLE `customer_order_summary` (
`customer_id` int(11)
,`customer_name` varchar(100)
,`order_count` bigint(21)
,`total_spent` decimal(32,2)
,`last_order_date` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `dashboard_summary`
-- (See below for the actual view)
--
CREATE TABLE `dashboard_summary` (
`total_orders` bigint(21)
,`total_revenue` decimal(32,2)
,`avg_order_value` decimal(14,6)
,`recent_orders_count` bigint(21)
,`recent_revenue` decimal(32,2)
,`in_stock_count` bigint(21)
,`out_of_stock_count` bigint(21)
,`cash_payments_count` bigint(21)
,`pending_orders_count` bigint(21)
,`shipped_orders_count` bigint(21)
,`delivered_orders_count` bigint(21)
,`canceled_orders_count` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('available','out_of_stock') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`id`, `restaurant_id`, `name`, `description`, `image`, `price`, `status`, `created_at`, `updated_at`) VALUES
(24, 15, 'pizza', 'Perferendis quaerat ', 'papa4.jpeg', 0.00, 'out_of_stock', '2025-05-01 22:24:54', '2025-05-01 22:24:54'),
(25, 15, 'Chiquita Kim', 'Ducimus dolores ex ', 'papa5.jpeg', 0.00, 'available', '2025-05-01 22:34:06', '2025-05-01 22:34:06'),
(26, 10, 'Chicken Ranch', 'Officia deserunt lau', 'bazooka3.jpeg', 0.00, 'available', '2025-05-01 22:45:25', '2025-05-01 22:47:56'),
(27, 15, 'pizza sea ranch', 'nice pizza with sea food', 'papa1.jpeg', 0.00, 'available', '2025-05-02 00:27:25', '2025-05-02 00:27:25'),
(28, 15, 'Ima Faulkner', 'Molestiae et beatae ', 'papa33.jpg', 0.00, 'available', '2025-05-05 18:55:57', '2025-05-05 18:56:13'),
(29, 10, 'Chicken Sandwich', 'Grilled chicken with lettuce and sauce in soft bun.\r\n', 'burger1.jpeg', 0.00, 'available', '2025-05-24 11:10:06', '2025-05-24 11:10:06'),
(30, 10, 'Beef Burger', 'Juicy beef patty with cheese and fresh toppings.', 'burger3.jpeg', 0.00, 'available', '2025-05-24 11:10:32', '2025-05-24 11:10:32'),
(31, 10, 'Cheese Fries', 'Crispy fries topped with melted cheese.', 'buk1.jpg', 0.00, 'available', '2025-05-24 11:11:11', '2025-05-24 11:11:11');

-- --------------------------------------------------------

--
-- Table structure for table `food_item_sizes`
--

CREATE TABLE `food_item_sizes` (
  `id` int(11) NOT NULL,
  `food_item_id` int(11) NOT NULL,
  `size` enum('small','medium','large') NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_item_sizes`
--

INSERT INTO `food_item_sizes` (`id`, `food_item_id`, `size`, `price`) VALUES
(1, 24, 'small', 783.00),
(2, 24, 'medium', 472.00),
(3, 24, 'large', 682.00),
(4, 25, 'small', 837.00),
(5, 25, 'medium', 209.00),
(6, 25, 'large', 639.00),
(7, 26, 'small', 100.00),
(8, 26, 'medium', 200.00),
(9, 26, 'large', 250.00),
(10, 27, 'small', 230.00),
(11, 27, 'medium', 280.00),
(12, 27, 'large', 310.00),
(13, 28, 'small', 506.00),
(14, 28, 'medium', 956.00),
(15, 28, 'large', 308.00),
(16, 29, 'small', 100.00),
(17, 29, 'medium', 160.00),
(18, 29, 'large', 210.00),
(19, 30, 'small', 200.00),
(20, 30, 'medium', 250.00),
(21, 30, 'large', 300.00),
(22, 31, 'small', 120.00),
(23, 31, 'medium', 180.00),
(24, 31, 'large', 240.00);

-- --------------------------------------------------------

--
-- Table structure for table `food_orders`
--

CREATE TABLE `food_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed','canceled') DEFAULT 'pending',
  `total_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_orders`
--

INSERT INTO `food_orders` (`id`, `user_id`, `restaurant_id`, `order_date`, `status`, `total_price`) VALUES
(17, 96, 15, '2025-05-05 22:40:52', 'completed', 506.00),
(18, 96, 15, '2025-05-05 22:42:28', 'pending', 230.00),
(19, 96, 15, '2025-05-05 23:05:39', 'pending', 230.00),
(20, 96, 10, '2025-05-09 13:27:01', 'completed', 100.00),
(21, 96, 15, '2025-05-09 13:50:18', 'completed', 439.00),
(22, 96, 15, '2025-05-11 08:35:57', 'completed', 837.00),
(23, 96, 15, '2025-05-13 20:54:19', 'completed', 1236.00),
(24, 96, 15, '2025-05-17 10:00:28', 'pending', 230.00),
(25, 96, 15, '2025-05-17 10:02:07', 'pending', 506.00),
(26, 96, 15, '2025-05-20 20:10:16', 'pending', 506.00),
(27, 96, 15, '2025-05-20 20:18:26', 'pending', 1196.00),
(28, 96, 15, '2025-05-20 21:24:30', 'pending', 1573.00),
(29, 96, 15, '2025-05-20 22:08:14', 'pending', 1242.00),
(30, 96, 10, '2025-05-20 22:08:53', 'pending', 100.00),
(31, 96, 15, '2025-05-20 22:10:16', 'pending', 230.00),
(32, 96, 10, '2025-05-20 22:11:57', 'pending', 200.00),
(33, 96, 10, '2025-05-20 22:16:19', 'pending', 110.00),
(34, 96, 15, '2025-05-20 22:17:01', 'pending', 520.00);

-- --------------------------------------------------------

--
-- Table structure for table `food_order_items`
--

CREATE TABLE `food_order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price_at_order` decimal(10,2) NOT NULL,
  `size` enum('small','medium','large') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guests`
--

CREATE TABLE `guests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `register_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guests`
--

INSERT INTO `guests` (`id`, `user_id`, `register_date`) VALUES
(14, 97, '2025-05-04 21:00:00'),
(15, 98, '2025-05-08 21:00:00'),
(18, 115, '2025-05-23 21:00:00'),
(19, 116, '2025-05-23 21:00:00');

-- --------------------------------------------------------

--
-- Stand-in structure for view `inventory_status`
-- (See below for the actual view)
--
CREATE TABLE `inventory_status` (
`stock_status` enum('in_stock','out_of_stock')
,`product_count` bigint(21)
,`total_quantity` decimal(32,0)
,`percentage` varchar(29)
);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `membership_number` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive','expired') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `user_id`, `membership_number`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(30, 96, 'MEM-681129a3d9f38', '2025-04-29', '2025-05-23', 'active', '2025-04-29 19:33:55'),
(31, 99, 'MEM-68267c2aa82e2', '2025-05-16', '2026-05-16', 'active', '2025-05-15 23:43:38'),
(35, 104, 'MEM-68268114b3adf', '2025-05-16', '2025-11-16', 'active', '2025-05-16 00:04:36'),
(36, 105, 'MEM-6826820a9ad64', '2025-05-16', '2026-05-16', 'active', '2025-05-16 00:08:42'),
(37, 106, 'MEM-682684278a9f4', '2025-05-16', '2026-05-16', 'active', '2025-05-16 00:17:43'),
(38, 107, 'MEM-682689852b1f0', '2025-05-16', '2026-05-16', 'active', '2025-05-16 00:40:37'),
(39, 108, 'MEM-68275c3ec0006', '2025-05-16', '2026-05-16', 'active', '2025-05-16 15:39:42'),
(40, 109, 'MEM-6827847189dac', '2025-05-16', '2026-05-16', 'active', '2025-05-16 18:31:13'),
(41, 110, 'MEM-682789e2aab26', '2025-05-16', '2026-05-16', 'active', '2025-05-16 18:54:26'),
(42, 112, 'MEM-682858422c79e', '2025-05-17', '2026-05-17', 'active', '2025-05-17 09:34:58'),
(43, 113, 'MEM-6828dc02415ea', '2025-05-17', '2026-05-17', 'active', '2025-05-17 18:57:06'),
(44, 114, 'MEM-682f79e64922e', '2025-05-22', '2026-05-22', 'active', '2025-05-22 19:24:22');

-- --------------------------------------------------------

--
-- Table structure for table `membership_request`
--

CREATE TABLE `membership_request` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `membership_type` enum('individual','family','student','corporate') NOT NULL,
  `reason` text DEFAULT NULL,
  `terms_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership_request`
--

INSERT INTO `membership_request` (`id`, `first_name`, `last_name`, `email`, `phone`, `profile_picture`, `membership_type`, `reason`, `terms_accepted`, `created_at`, `status`) VALUES
(65, 'Lacey', 'Murray', 'liwebyk@mailinator.com', '+1 (704) 635-59', '1746319354_6816b7fae98da.jpg', 'individual', 'Dolor dicta eos par', 1, '2025-05-04 00:42:34', 'approved'),
(66, 'Mohammad', 'Barton', 'wedesizase@mailinator.com', '+1 (944) 618-87', '1746319865_6816b9f97f438.jpg', 'corporate', 'Debitis esse sit e', 1, '2025-05-04 00:51:05', 'approved'),
(67, 'Karly', 'Heath', 'cijodyhyqe@mailinator.com', '+1 (361) 689-88', '1746319887_6816ba0f2f14c.jpg', 'corporate', 'Aperiam veniam sunt', 1, '2025-05-04 00:51:27', 'pending'),
(68, 'Casey', 'Crawford', 'bopyfeq@mailinator.com', '+1 (801) 406-75', 'ss42.jpg', 'corporate', 'Ut mollitia eaque do', 0, '2025-05-04 00:55:39', 'pending'),
(71, 'Fredericka', 'Ferrell', 'wimatezi@mailinator.com', '+1 (965) 753-89', '7ecd9158-62ff-4859-ae4a-ce1e53d795a0.jpeg', 'corporate', 'Rerum ut est repelle', 1, '2025-05-04 00:56:58', 'approved'),
(72, 'Nash', 'Peters', 'vydo@mailinator.com', '+1 (863) 299-96', '7b8f214302940c95cd2cb4242d39a9f6.jpg', 'individual', 'Mollitia est irure d', 1, '2025-05-04 01:02:23', 'approved'),
(83, 'Rooney', 'Brock', 'pyretewos@mailinator.com', '+1 (979) 474-69', '', 'student', 'Natus est et est e', 1, '2025-05-15 23:01:57', 'approved'),
(85, 'Britanni', 'Lloyd', 'tosufaw@mailinator.com', '+201064072554', '1747350462_682673be2a5b2.jpg', 'corporate', 'Et quaerat deserunt ', 1, '2025-05-15 23:07:42', 'approved'),
(87, 'Blair', 'Vang', 'elshaikh3c@gmail.com', '+1 (391) 511-91', '1747351207_682676a7a0e49.jpg', 'individual', 'sads', 1, '2025-05-15 23:20:07', 'approved'),
(89, 'Ahmed', 'Mohamed', 'elshaikh1932004@gmail.com', '01914032174', '1747351453_6826779dc61bd.jpeg', 'individual', 'i want to join club', 1, '2025-05-15 23:24:13', 'approved'),
(90, 'Ahmed', 'Mohamed', 'xx4124xx@gmail.com', '01914032174', '1747351587_68267823b76bd.jpg', 'individual', 'dasfgd', 1, '2025-05-15 23:26:27', 'approved'),
(91, 'Ahmed', 'Mohamed', '214039@eru.edu.eg', '01914032174', '1747351789_682678edb6f52.jpg', 'individual', 'i want to join your club', 1, '2025-05-15 23:29:49', 'approved'),
(92, 'Mahmoud ', 'Mohamed Farag', 'modyfarag56567@gmail.com', '0123456789', '1747352054_682679f6d91a9.jpg', 'individual', 'i want to goin ', 1, '2025-05-15 23:34:14', 'approved'),
(93, 'Mahmoud ', 'Mohamed Farag', 'modyfarag1212@gmail.com', '0123456789', '1747352162_68267a6266140.jpg', 'individual', 'asdfghj', 1, '2025-05-15 23:36:02', 'approved'),
(95, 'dr', 'reham', 'Reham-abdallah@eru.edu.eg', '741852', 'cup1.png', 'individual', 'i want to join ', 1, '2025-05-17 09:37:20', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `merchandise`
--

CREATE TABLE `merchandise` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `image4` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sku` varchar(50) NOT NULL,
  `category_id` int(11) NOT NULL,
  `stock_status` enum('in_stock','out_of_stock') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `merchandise`
--

INSERT INTO `merchandise` (`id`, `name`, `description`, `image`, `image2`, `image3`, `image4`, `quantity`, `price`, `size`, `color`, `review`, `created_at`, `sku`, `category_id`, `stock_status`) VALUES
(16, 'Nike T-Shirt', NULL, '1747443211_training-tank-2.jpg', '680acb2a839e9.jpg', '680acb2a83b9f.jpg', '680acb2a83dad.jpg', 1000, 600.00, 'S, M, L, XL, XXL, XXXL', 'Red, Blue, Black, White, Orange, Purple', 'Club-branded athletic and casual tees.', '2025-04-24 23:37:14', 'XEN5585', 8, 'in_stock'),
(20, 'Short', NULL, '6816a2704801f.jpg', '6816a270482b7.jpg', '6816a270484b1.jpg', '6816a27048678.jpg', 1500, 450.00, 'S, M, L, XL, XXL', 'Black, White, Red, Blue, Green, Yellow, Grey', 'Lightweight and breathable sport shorts.', '2025-05-03 23:10:40', 'SHO1683', 19, 'in_stock'),
(21, 'Shoes', NULL, '681df7be8cd7d.jpg', '681df7be8d0de.png', '681df7be8d33e.png', '681df7be8d56d.png', 380, 920.00, '38, 43,44 , 45', 'Black, White, Red', 'Sport-specific and training footwear.', '2025-05-09 12:40:30', 'KEL2224', 15, 'in_stock'),
(22, 'Adidas T-Shirt', NULL, '68319237a27b2.jpg', '68319237a2ace.jpg', '68319237a2d1e.jpg', '68319237a2f50.jpg', 200, 2500.00, 'S, M, L, XL, XXL', 'Black, White, Red', '(Great fit and quality)', '2025-05-24 09:32:39', 'ADI2107', 8, 'in_stock'),
(23, 'Puma Fan Tee', NULL, '683192a418fac.jpg', '683192a41938b.jpg', '683192a4195f5.jpg', '683192a4197fc.jpg', 120, 800.00, 'M, L, XL', 'Black, White', '(Good for everyday wear)', '2025-05-24 09:34:28', 'PUM2476', 8, 'in_stock'),
(24, 'Nike Air Zoom', NULL, '6831931cdd516.png', '6831931cdd799.png', '6831931cdd9a8.png', '6831931cddcea.png', 120, 800.00, 'M, L, XL', 'Black, White', '(Excellent support and style)', '2025-05-24 09:36:28', 'NIK4799', 15, 'in_stock'),
(25, 'Club Classic', NULL, '68319ceebc1b3.jpg', '68319ceebc545.jpg', '68319ceebc7a8.jpg', '68319ceebc9d1.jpg', 500, 300.00, 'S, M, L, XL, XXL', 'Black, White, Red', '(Great fit and quality)', '2025-05-24 10:18:22', 'CLU3869', 8, 'in_stock'),
(26, 'Adidas Sport Shorts', NULL, '68319e944f662.jpg', '68319e944f9f4.jpg', '68319e944fc25.jpg', '68319e944ff30.jpg', 200, 1200.00, 'S, M, L, XL, XXL', 'Black, White', '(Breathable and light)', '2025-05-24 10:25:24', 'ADI8092', 19, 'in_stock'),
(27, 'Kettlebell', NULL, '68319f4fec1fd.jpg', '68319f4fec544.jpg', '68319f4fec846.jpg', '68319f4fecba5.jpg', 5, 200.00, '2KG, 5KG, 10KG', 'Black', '(Great grip and balance)', '2025-05-24 10:28:31', 'KET2359', 18, 'in_stock'),
(28, 'Kettlebell 8KG', NULL, '68319f872b178.jpg', '68319f872b4f8.jpg', '68319f872b8ad.jpg', '68319f872bbf8.jpg', 5, 200.00, '2KG, 5KG, 10KG', 'Black', '(Great grip and balance)', '2025-05-24 10:29:27', 'KET4164', 18, 'in_stock'),
(29, 'Dumbbell Set', NULL, '68319fd69109b.jpeg', '68319fd69157b.jpeg', '68319fd69191c.jpeg', '68319fd691ce8.jpeg', 200, 150.00, '5KG', 'Black', '(Perfect for home workouts)', '2025-05-24 10:30:46', 'DUM6306', 18, 'in_stock'),
(30, 'Resistance Bands Set', NULL, '6831a0346920a.jpeg', '6831a0346957a.jpeg', '6831a0346981d.jpeg', '6831a03469a84.jpg', 10, 300.00, 'Light, Medium, Heavy', 'Red, Green, Blue', '(Durable and effective)', '2025-05-24 10:32:20', 'RES8362', 18, 'in_stock'),
(31, 'Adidas Ankle Socks', NULL, '6831a082a895a.jpeg', '6831a082a8dd9.jpeg', '6831a082a91f2.jpeg', '6831a082a95d0.jpeg', 10, 300.00, 'Light, Medium, Heavy', 'Black, White', '(Soft and breathable)', '2025-05-24 10:33:38', 'ADI6108', 14, 'in_stock');

-- --------------------------------------------------------

--
-- Table structure for table `merchandise_payments`
--

CREATE TABLE `merchandise_payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `merchandise_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('cash') NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `merchandise_payments`
--

INSERT INTO `merchandise_payments` (`id`, `order_id`, `merchandise_id`, `user_id`, `amount`, `method`, `status`, `created_at`) VALUES
(72, 57, 16, 96, 347.00, 'cash', 'pending', '2025-05-13 19:55:09'),
(73, 58, 16, 96, 694.00, 'cash', 'pending', '2025-05-13 19:59:53'),
(74, 59, 16, 96, 1041.00, 'cash', 'pending', '2025-05-13 20:01:59'),
(75, 60, 16, 96, 1041.00, 'cash', 'pending', '2025-05-13 20:13:34'),
(86, 61, 16, 96, 347.00, 'cash', 'paid', '2025-05-13 21:02:00'),
(87, 67, 21, 96, 917.00, 'cash', 'pending', '2025-05-14 08:58:26'),
(89, 68, 16, 96, 347.00, 'cash', 'paid', '2025-05-15 18:53:06'),
(90, 69, 16, 97, 1735.00, 'cash', 'pending', '2025-05-16 17:32:24'),
(91, 70, 21, 96, 54103.00, 'cash', 'pending', '2025-05-20 19:26:23'),
(92, 70, 16, 96, 347.00, 'cash', 'pending', '2025-05-20 19:26:23'),
(93, 71, 16, 96, 22555.00, 'cash', 'pending', '2025-05-20 19:28:45'),
(94, 72, 16, 96, 22208.00, 'cash', 'pending', '2025-05-20 19:29:42'),
(95, 73, 16, 96, 3817.00, 'cash', 'pending', '2025-05-20 21:12:31');

-- --------------------------------------------------------

--
-- Stand-in structure for view `monthly_sales`
-- (See below for the actual view)
--
CREATE TABLE `monthly_sales` (
`year` int(4)
,`month` int(2)
,`order_count` bigint(21)
,`monthly_revenue` decimal(32,2)
,`avg_order_value` decimal(14,6)
);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `image`, `content`, `created_at`, `updated_at`) VALUES
(4, 'Proident laudantium', '1744574878.jpg', 'فلسطين حرة ', '2025-04-13 20:07:58', '2025-04-13 20:07:58'),
(5, 'Qui officia aut accu', '1744575462_1689071095937.png', 'Dolores enasasdasim ut culp', '2025-04-13 20:12:45', '2025-04-13 20:17:42'),
(9, 'football', '6806a34562951.jpg', 'fadfsghdh', '2025-04-21 19:57:57', '2025-04-21 19:57:57'),
(11, 'Voluptates est conse', '6816a228e65a0.jpg', 'Velit do officia eli', '2025-05-03 23:09:28', '2025-05-03 23:09:28');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(20) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','shipped','delivered','canceled') DEFAULT 'pending',
  `total_price` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_method` enum('cash') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `order_date`, `status`, `total_price`, `payment_status`, `payment_method`) VALUES
(57, 'ORD-20250513215509-6', 96, '2025-05-13 19:55:09', 'pending', 372.00, 'pending', 'cash'),
(58, 'ORD-20250513215953-1', 96, '2025-05-13 19:59:53', 'pending', 719.00, 'pending', 'cash'),
(59, 'ORD-20250513220159-b', 96, '2025-05-13 20:01:59', 'pending', 1066.00, 'pending', 'cash'),
(60, 'ORD-20250513221334-3', 96, '2025-05-13 20:13:34', 'pending', 1066.00, 'pending', 'cash'),
(61, 'ORD-20250513223027-1', 96, '2025-05-13 20:30:27', 'pending', 347.00, 'paid', 'cash'),
(67, 'ORD-20250514105826-1', 96, '2025-05-14 08:58:26', 'pending', 942.00, 'pending', 'cash'),
(68, 'ORD-20250515205212-7', 96, '2025-05-15 18:52:12', 'pending', 347.00, 'paid', 'cash'),
(69, 'ORD-20250516193224-8', 97, '2025-05-16 17:32:24', 'pending', 1760.00, 'pending', 'cash'),
(70, 'ORD-20250520212623-5', 96, '2025-05-20 19:26:23', 'pending', 54475.00, 'pending', 'cash'),
(71, 'ORD-20250520212845-7', 96, '2025-05-20 19:28:45', 'pending', 22580.00, 'pending', 'cash'),
(72, 'ORD-20250520212942-b', 96, '2025-05-20 19:29:42', 'pending', 22233.00, 'pending', 'cash'),
(73, 'ORD-20250520231231-0', 96, '2025-05-20 21:12:31', 'pending', 3842.00, 'pending', 'cash');

--
-- Triggers `orders`
--
DELIMITER $$
CREATE TRIGGER `record_paid_order` AFTER UPDATE ON `orders` FOR EACH ROW BEGIN
    IF NEW.payment_status = 'paid' AND (OLD.payment_status != 'paid' OR OLD.payment_status IS NULL) THEN
        INSERT INTO paid_orders (order_id, user_id, total_price, payment_method, created_at)
        VALUES (NEW.id, NEW.user_id, NEW.total_price, NEW.payment_method, NEW.order_date);
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `order_billing_details`
--

CREATE TABLE `order_billing_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `address_line1` text NOT NULL,
  `address_line2` text DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_billing_details`
--

INSERT INTO `order_billing_details` (`id`, `order_id`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `address_line1`, `address_line2`, `city`, `state`, `zip`, `country`, `created_at`) VALUES
(2, 57, 96, 'Ariel Rowe', 'bulu@mailinator.com', '+1 (554) 706-8578', '934 Rocky Fabien Drive', 'Elit dolor aut labo', 'Deserunt natus in ei', 'Dolor culpa aut ali', '31327', 'Ipsum eaque dolor o', '2025-05-13 19:55:09'),
(3, 58, 96, 'Briar Hudson', 'hazyhyxur@mailinator.com', '+1 (493) 119-8245', '447 Oak Boulevard', 'Labore non exercitat', 'Adipisci eius fugiat', 'Numquam non et nulla', '15423', 'Qui omnis perspiciat', '2025-05-13 19:59:53'),
(4, 59, 96, 'Burke Pierce', 'takyvywaf@mailinator.com', '+1 (674) 777-9538', '275 South New Court', 'Et sunt iste quisqua', 'Maiores qui beatae q', 'Earum repudiandae su', '54370', 'Dolorem inventore au', '2025-05-13 20:01:59'),
(5, 60, 96, 'Shoshana Mueller', 'kofujo@mailinator.com', '+1 (795) 629-4797', '16 West Clarendon Avenue', 'Cum quia provident ', 'Voluptatem dolorem i', 'Ut eligendi itaque c', '84232', 'Fugit totam iure ni', '2025-05-13 20:13:34'),
(6, 61, 96, 'Grace Wong', 'wejumak@mailinator.com', '+1 (751) 348-3846', '280 East Milton Boulevard', 'Maiores voluptas dol', 'Autem temporibus sap', 'Consectetur est exc', '63107', 'Sit harum praesenti', '2025-05-13 20:30:27'),
(10, 67, 96, 'Nada', 'nada@gmail.com', '1234567892345678', 'El Shorouk City, Egypt', 'Id quae pariatur Do', 'Doloremque aute repr', 'Expedita lorem aut v', '86822', 'Rerum alias ipsum si', '2025-05-14 08:58:26'),
(11, 68, 96, 'Adrian Lester', 'ramytaso@mailinator.com', '+1 (818) 294-2783', '166 East First Street', 'Consectetur laudant', 'Laboriosam ut ut ne', 'Quos provident obca', '49053', 'Ex vero irure ab mol', '2025-05-15 18:52:12'),
(12, 69, 97, 'Ingrid Snyder', 'xizomekus@mailinator.com', '+1 (472) 395-6606', '26 Old Road', 'Officia hic rerum ve', 'Est elit commodi do', 'Est officiis consequ', '46842', 'Ut animi dolorem ac', '2025-05-16 17:32:24'),
(13, 70, 96, 'Eaton Warner', 'favocihoce@mailinator.com', '+1 (886) 939-3327', '242 Second Road', 'Quibusdam vel deleni', 'Est ipsum aut beatae', 'Itaque suscipit qui ', '58534', 'Perspiciatis omnis ', '2025-05-20 19:26:23'),
(14, 71, 96, 'Deirdre Montgomery', 'wapixyde@mailinator.com', '+1 (555) 537-6158', '25 Oak Street', 'Laudantium enim aut', 'Quisquam distinctio', 'Accusamus velit ex ', '24882', 'Totam omnis repellen', '2025-05-20 19:28:45'),
(15, 72, 96, 'Daniel Lawrence', 'dovaq@mailinator.com', '+1 (696) 361-4869', '88 East Green Hague Drive', 'Ut reiciendis aliqui', 'Maxime eveniet est ', 'Quia est eos rerum ', '45284', 'Ut perspiciatis qui', '2025-05-20 19:29:42'),
(16, 73, 96, 'Devin Lowe', 'conekedade@mailinator.com', '+1 (593) 269-7445', '33 White Second Lane', 'Id fugit totam qui ', 'Voluptas molestiae f', 'Itaque in magni cons', '20592', 'A corporis culpa vo', '2025-05-20 21:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `merchandise_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price_at_purchase` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) GENERATED ALWAYS AS (`quantity` * `price_at_purchase`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `merchandise_id`, `quantity`, `price_at_purchase`) VALUES
(206, 57, 16, 1, 347.00),
(207, 58, 16, 2, 347.00),
(208, 59, 16, 3, 347.00),
(209, 60, 16, 3, 347.00),
(220, 61, 16, 1, 347.00),
(221, 67, 21, 1, 917.00),
(223, 68, 16, 1, 347.00),
(224, 69, 16, 5, 347.00),
(225, 70, 21, 59, 917.00),
(226, 70, 16, 1, 347.00),
(227, 71, 16, 65, 347.00),
(228, 72, 16, 64, 347.00),
(229, 73, 16, 11, 347.00);

-- --------------------------------------------------------

--
-- Table structure for table `paid_orders`
--

CREATE TABLE `paid_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `payment_method` enum('cash') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paid_orders`
--

INSERT INTO `paid_orders` (`id`, `user_id`, `total_price`, `payment_method`, `created_at`, `order_id`) VALUES
(5, NULL, 14573.00, 'cash', '2025-05-12 21:32:19', NULL),
(6, 97, 21686.00, 'cash', '2025-05-12 21:32:38', NULL),
(8, NULL, 28452.00, 'cash', '2025-05-12 21:52:15', NULL),
(9, NULL, 4486.00, 'cash', '2025-05-12 22:23:59', NULL),
(10, 96, 942.00, 'cash', '2025-05-13 19:31:12', NULL),
(11, NULL, 6593.00, 'cash', '2025-05-13 19:10:21', NULL),
(12, 96, 1859.00, 'cash', '2025-05-13 20:45:37', NULL),
(13, 97, 719.00, 'cash', '2025-05-13 20:50:44', NULL),
(14, 96, 372.00, 'cash', '2025-05-13 20:30:27', 61),
(15, 96, 372.00, 'cash', '2025-05-15 18:52:12', 68);

-- --------------------------------------------------------

--
-- Stand-in structure for view `payment_analysis`
-- (See below for the actual view)
--
CREATE TABLE `payment_analysis` (
`payment_method` enum('cash')
,`payment_count` bigint(21)
,`total_amount` decimal(32,2)
,`percentage` varchar(29)
);

-- --------------------------------------------------------

--
-- Table structure for table `playgrounds`
--

CREATE TABLE `playgrounds` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `activity_id` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `playgrounds`
--

INSERT INTO `playgrounds` (`id`, `name`, `activity_id`, `location`, `capacity`, `created_at`, `type`) VALUES
(13, 'Trevor Campos', 9, 'Quidem eos blanditi', 95, '2025-05-09 12:43:53', 'Explicabo Ullam qui'),
(14, 'Felicia Ryan', 9, 'Quis vel nulla delen', 55, '2025-05-09 12:45:03', 'Mollitia laboris con'),
(16, 'Ginger Mcdowell', 9, 'Nihil deleniti adipi', 70, '2025-05-18 22:11:06', 'Excepturi est molest');

-- --------------------------------------------------------

--
-- Stand-in structure for view `product_reviews_summary`
-- (See below for the actual view)
--
CREATE TABLE `product_reviews_summary` (
`product_id` int(11)
,`product_name` varchar(100)
,`review_count` bigint(21)
,`avg_review_length` decimal(13,4)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `recent_orders`
-- (See below for the actual view)
--
CREATE TABLE `recent_orders` (
`id` int(11)
,`order_number` varchar(20)
,`customer_name` varchar(100)
,`total_price` decimal(10,2)
,`payment_method` enum('cash')
,`created_at` timestamp
,`order_status` enum('pending','shipped','delivered','canceled')
);

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `location`, `image`, `created_at`) VALUES
(10, 'Bazooka', 'Fried Chicken and Burger', 'images.jpeg', '2025-04-15 12:03:09'),
(13, 'costa', 'Egypt', 'costa logo.png', '2025-04-21 19:49:29'),
(14, 'B labn', '53, Club street', 'blaban logo.png', '2025-04-24 14:19:24'),
(15, 'papa johns', '53, Club street', 'papa johns.jpg', '2025-05-01 20:42:54');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `merchandise_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `comment`, `created_at`, `merchandise_id`) VALUES
(5, 'Ahmed', 'doqycopufe@mailinator.com', 'Commodo eum id ad co', '2025-05-03 22:40:11', 16),
(8, 'Osama Sherif', 'osama@gmail.com', 'hello', '2025-05-13 20:56:24', 21);

-- --------------------------------------------------------

--
-- Stand-in structure for view `sales_trend_30days`
-- (See below for the actual view)
--
CREATE TABLE `sales_trend_30days` (
`sale_date` date
,`order_count` bigint(21)
,`daily_revenue` decimal(32,2)
,`avg_order_value` decimal(14,6)
);

-- --------------------------------------------------------

--
-- Table structure for table `sponsorships`
--

CREATE TABLE `sponsorships` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `type` enum('gold','silver','bronze') DEFAULT 'bronze',
  `status` enum('active','inactive') DEFAULT 'active',
  `duration` int(11) NOT NULL COMMENT 'Duration in months',
  `start_date` date NOT NULL,
  `end_date` date GENERATED ALWAYS AS (`start_date` + interval `duration` month) STORED,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sponsorships`
--

INSERT INTO `sponsorships` (`id`, `name`, `logo`, `type`, `status`, `duration`, `start_date`, `created_at`) VALUES
(2, 'pepsi', '1745243523_pepsi-logo-png-transparent.png', 'silver', 'active', 0, '2025-04-21', '2025-04-21 15:52:03'),
(3, 'costa', '1745265657_costa logo.png', 'gold', 'active', 0, '2025-04-08', '2025-04-21 22:00:57'),
(4, 'Adidas', '1746321424_l1.png', 'gold', 'active', 0, '2025-05-08', '2025-05-04 04:17:04'),
(7, 'TikTok', '1746928028_f1.png', 'bronze', 'active', 0, '2025-05-11', '2025-05-11 04:47:08');

-- --------------------------------------------------------

--
-- Stand-in structure for view `top_selling_products`
-- (See below for the actual view)
--
CREATE TABLE `top_selling_products` (
`id` int(11)
,`name` varchar(100)
,`image` varchar(255)
,`price` decimal(10,2)
,`stock_status` enum('in_stock','out_of_stock')
,`total_sold` decimal(32,0)
,`total_revenue` decimal(32,2)
,`order_count` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('member','guest') NOT NULL DEFAULT 'guest',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password`, `role`, `phone`, `address`, `image`, `created_at`, `reset_token`, `reset_expires`) VALUES
(96, 'Nada', 'nada@gmail.com', 'nada_n', '$2y$10$tLHJauIXJ8KD39Y.NNbkEeHrdhK1FnPbAUmqrKqSYV.MeGoh9ZpDW', 'member', '123663256', 'El Ciity, Egypt', 'kitty.jpeg', '2025-04-29 19:33:55', NULL, NULL),
(97, 'elsheikh', 'elsheikh@gmail.com', 'elsheikh_12', '$2y$10$Xk8N6xFZEkkcmXyR3YIo8OPPMye9lV6Qw1HGxfzTNHWVBDx/q3Rie', 'guest', '1914032174', 'El Shorouk City, Egypt', '1746479592_coach.png', '2025-05-05 21:13:12', NULL, NULL),
(98, 'Benjamin Spencer', 'body@gmail.com', 'byqap', '$2y$10$AkSF3vQ9hJfViqkn00vpL.AgHQzCk7sMFbkirBzHxMmP2s/6B6M1S', 'guest', '+1 (232) 342-7157', 'Minima qui recusanda', '1746797532_papa1.jpeg', '2025-05-09 13:32:12', NULL, NULL),
(99, 'Ahmed', '214039@eru.edu.eg', 'hamada', '$2y$10$pJDeOy6bwIQc.MOvrqV0BOsp4u45SaXFJJjPHOya9ZPhhrpfNbPsu', 'member', '01914032174', 'El Shorouk City, Egypt', '1747352618_7ecd9158-62ff-4859-ae4a-ce1e53d795a0.jpeg', '2025-05-15 23:43:38', NULL, NULL),
(104, 'Ahmed elsheikh', 'elshaikh1932004@gmail.com', 'Kutty', '$2y$10$CGySwqpnIHN5RunGhOvfOO4Fn9yQvDKqvkqOUjYBDlgt8dJUdHfBm', 'member', '019124032174', 'El Shorouk City, Egypt', '1747353876_0154a9d507670d45d4b7605ad5352e41.jpg', '2025-05-16 00:04:36', NULL, NULL),
(105, 'Mahmoud Mohamed Farag', 'modyfarag1212@gmail.com', 'Faroga', '$2y$10$y7Gc6f8YHYKcpCVLXmmK5eCjJ3/Zq6kM7RbmLt7GbhBpztda6dt.O', 'member', '14452234569', 'Ain-Shams', '1747354122_01a066fc1db6e759d815e905cbec0af6.jpg', '2025-05-16 00:08:42', NULL, NULL),
(106, 'Amr Ayman', 'amrayman15820021@gmail.com', 'MshMsh', '$2y$10$uHUXQ98/1pT45t.dGc/b6.vsZp2ReoYAhx2WY5MY1Db5BEnfsSWpW', 'member', '0123456789', 'Nasr City', '1747354663_05372bdbb269c20b00c9c96db1fc8872.jpg', '2025-05-16 00:17:43', NULL, NULL),
(107, 'Nada Elshafey', 'Nadaamedhat181@gmail.com', 'Noody', '$2y$10$b7d1rlobmDJXGqLKqtbixuxm8UGMzCwiD/w2ixClZPnjfBEZMFcYq', 'member', '12345670789', 'Nadaamedhat181@gmail.com', '1747356037_244a9c2628ffafda851f7cb190f848f4.jpg', '2025-05-16 00:40:37', NULL, NULL),
(108, 'Osama Sherif', 'osamasherifradwan12@gmail.com', 'Osos_s', '$2y$10$0p2I8QN5Qy9PFW8r4V92cuBNzVmaY2wgPpmQ3/YuJhJper6v7e3FK', 'member', '012034563789', 'El Qalag', '1747409982_marvels-spider-man-3840x2160-11990.jpeg', '2025-05-16 15:39:42', NULL, NULL),
(109, 'Body elhob', '214126@eru.edu.eg', 'Kuuty', '$2y$10$g65EjXNmrXlVLU0CWTituu4q/UM7VlLMNJ5qRXu/UdQLiYfd4mEhq', 'member', '019140002174', '26 Old Road\r\nOfficia hic rerum ve', '1747420273_0154a9d507670d45d4b7605ad5352e41.jpg', '2025-05-16 18:31:13', NULL, NULL),
(110, 'Amr Ayman', '214026@eru.edu.eg', 'amr_r', '$2y$10$0mgLOpX/f.MN8Q9.FTrI1.cisuo6uBIr3COkPXleiERxulwA0QRz6', 'member', '019140032174', 'El Shorouk City, Egypt', '1747421666_0154a9d507670d45d4b7605ad5352e41.jpg', '2025-05-16 18:54:26', NULL, NULL),
(112, 'Dr Reham', 'Reham-abdallah@eru.edu.eg', 'DR_Reham', '$2y$10$aCMNEoSLJH27Bt8OsQtuseumLNSPMMl3/LF7VJEolC1hx/sPvuWlW', 'member', '123401356', '26 Old Road\r\nOfficia hic rerum ve', '1748076709_244a9c2628ffafda851f7cb190f848f4.jpg', '2025-05-17 09:34:58', NULL, NULL),
(113, 'Rania Ayad', 'raniaayad6100@gmail.com', 'Rania_r', '$2y$10$/NxXVTwpXIk8hHltIU6WqOHPX7gg/.fq2GFvkyrgX9TsQD.VQN.OS', 'member', '0267032258', 'El Shorouk City, Egypt', '1747508226_244a9c2628ffafda851f7cb190f848f4.jpg', '2025-05-17 18:57:06', NULL, NULL),
(114, 'Omar Hammam', '214075@eru.edu.eg', 'hemo_h', '$2y$10$7PidkYkoSwjsh5ePqyPsGutySsRCyVQINEx0jD1kmO4O/YxSKjyDK', 'member', '123254568542', '26 Old Road\r\nOfficia hic rerum ve', '1747941862_marvels-spider-man-3840x2160-11990.jpeg', '2025-05-22 19:24:22', NULL, NULL),
(115, 'Ahmed Mohamed', 'ahmedhe@gmail.com', 'ahmed_e', '$2y$10$tgSqTG.rTA2YnMd1Bt7wPO03H98oqdDYChzKvBYOhwUDRgK3Pbghi', 'guest', '01024358', 'Nasr city, Cairo, Egypt', '1748077419_01a066fc1db6e759d815e905cbec0af6.jpg', '2025-05-24 09:03:39', NULL, NULL),
(116, 'Mohsen', 'zza@gmail.com', 'Mohsen_m', '$2y$10$a8JHXGcK1jBelqGcq1Hto..3i7PNmYaadxVnxa4sw57xnDN0zW0ui', 'guest', '01456965210', 'El City, Egypt', '1748077895_OIP (9).jpeg', '2025-05-24 09:11:35', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure for view `category_performance`
--
DROP TABLE IF EXISTS `category_performance`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `category_performance`  AS SELECT `cm`.`id` AS `id`, `cm`.`name` AS `name`, count(distinct `m`.`id`) AS `product_count`, count(distinct `od`.`order_id`) AS `order_count`, sum(`od`.`quantity`) AS `units_sold`, sum(`od`.`subtotal`) AS `total_revenue` FROM ((`category_merchandise` `cm` left join `merchandise` `m` on(`cm`.`id` = `m`.`category_id`)) left join `order_details` `od` on(`m`.`id` = `od`.`merchandise_id`)) GROUP BY `cm`.`id` ORDER BY sum(`od`.`subtotal`) DESC ;

-- --------------------------------------------------------

--
-- Structure for view `customer_order_summary`
--
DROP TABLE IF EXISTS `customer_order_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `customer_order_summary`  AS SELECT `u`.`id` AS `customer_id`, `u`.`name` AS `customer_name`, count(`po`.`id`) AS `order_count`, sum(`po`.`total_price`) AS `total_spent`, max(`po`.`created_at`) AS `last_order_date` FROM (`paid_orders` `po` join `users` `u` on(`po`.`user_id` = `u`.`id`)) GROUP BY `u`.`id` ORDER BY sum(`po`.`total_price`) DESC ;

-- --------------------------------------------------------

--
-- Structure for view `dashboard_summary`
--
DROP TABLE IF EXISTS `dashboard_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `dashboard_summary`  AS SELECT (select count(0) from `paid_orders`) AS `total_orders`, (select sum(`paid_orders`.`total_price`) from `paid_orders`) AS `total_revenue`, (select avg(`paid_orders`.`total_price`) from `paid_orders`) AS `avg_order_value`, (select count(0) from `paid_orders` where `paid_orders`.`created_at` >= curdate() - interval 30 day) AS `recent_orders_count`, (select sum(`paid_orders`.`total_price`) from `paid_orders` where `paid_orders`.`created_at` >= curdate() - interval 30 day) AS `recent_revenue`, (select count(0) from `merchandise` where `merchandise`.`stock_status` = 'in_stock') AS `in_stock_count`, (select count(0) from `merchandise` where `merchandise`.`stock_status` = 'out_of_stock') AS `out_of_stock_count`, (select count(0) from `paid_orders` where `paid_orders`.`payment_method` = 'cash') AS `cash_payments_count`, (select count(0) from `orders` where `orders`.`status` = 'pending') AS `pending_orders_count`, (select count(0) from `orders` where `orders`.`status` = 'shipped') AS `shipped_orders_count`, (select count(0) from `orders` where `orders`.`status` = 'delivered') AS `delivered_orders_count`, (select count(0) from `orders` where `orders`.`status` = 'canceled') AS `canceled_orders_count` ;

-- --------------------------------------------------------

--
-- Structure for view `inventory_status`
--
DROP TABLE IF EXISTS `inventory_status`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `inventory_status`  AS SELECT `merchandise`.`stock_status` AS `stock_status`, count(0) AS `product_count`, sum(`merchandise`.`quantity`) AS `total_quantity`, concat(round(count(0) * 100.0 / (select count(0) from `merchandise`),2),'%') AS `percentage` FROM `merchandise` GROUP BY `merchandise`.`stock_status` ;

-- --------------------------------------------------------

--
-- Structure for view `monthly_sales`
--
DROP TABLE IF EXISTS `monthly_sales`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `monthly_sales`  AS SELECT year(`po`.`created_at`) AS `year`, month(`po`.`created_at`) AS `month`, count(0) AS `order_count`, sum(`po`.`total_price`) AS `monthly_revenue`, avg(`po`.`total_price`) AS `avg_order_value` FROM `paid_orders` AS `po` GROUP BY year(`po`.`created_at`), month(`po`.`created_at`) ORDER BY year(`po`.`created_at`) DESC, month(`po`.`created_at`) DESC ;

-- --------------------------------------------------------

--
-- Structure for view `payment_analysis`
--
DROP TABLE IF EXISTS `payment_analysis`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `payment_analysis`  AS SELECT `paid_orders`.`payment_method` AS `payment_method`, count(0) AS `payment_count`, sum(`paid_orders`.`total_price`) AS `total_amount`, concat(round(count(0) * 100.0 / (select count(0) from `paid_orders`),2),'%') AS `percentage` FROM `paid_orders` GROUP BY `paid_orders`.`payment_method` ;

-- --------------------------------------------------------

--
-- Structure for view `product_reviews_summary`
--
DROP TABLE IF EXISTS `product_reviews_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `product_reviews_summary`  AS SELECT `m`.`id` AS `product_id`, `m`.`name` AS `product_name`, count(`r`.`id`) AS `review_count`, avg(octet_length(`r`.`comment`)) AS `avg_review_length` FROM (`merchandise` `m` left join `reviews` `r` on(`m`.`id` = `r`.`merchandise_id`)) GROUP BY `m`.`id` ORDER BY count(`r`.`id`) DESC ;

-- --------------------------------------------------------

--
-- Structure for view `recent_orders`
--
DROP TABLE IF EXISTS `recent_orders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `recent_orders`  AS SELECT `po`.`id` AS `id`, `o`.`order_number` AS `order_number`, `u`.`name` AS `customer_name`, `po`.`total_price` AS `total_price`, `po`.`payment_method` AS `payment_method`, `po`.`created_at` AS `created_at`, `o`.`status` AS `order_status` FROM ((`paid_orders` `po` join `orders` `o` on(`po`.`order_id` = `o`.`id`)) left join `users` `u` on(`po`.`user_id` = `u`.`id`)) ORDER BY `po`.`created_at` DESC LIMIT 0, 10 ;

-- --------------------------------------------------------

--
-- Structure for view `sales_trend_30days`
--
DROP TABLE IF EXISTS `sales_trend_30days`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `sales_trend_30days`  AS SELECT cast(`po`.`created_at` as date) AS `sale_date`, count(0) AS `order_count`, sum(`po`.`total_price`) AS `daily_revenue`, avg(`po`.`total_price`) AS `avg_order_value` FROM `paid_orders` AS `po` WHERE `po`.`created_at` >= curdate() - interval 30 day GROUP BY cast(`po`.`created_at` as date) ORDER BY cast(`po`.`created_at` as date) ASC ;

-- --------------------------------------------------------

--
-- Structure for view `top_selling_products`
--
DROP TABLE IF EXISTS `top_selling_products`;

CREATE ALGORITHM=UNDEFINED DEFINER=`` SQL SECURITY DEFINER VIEW `top_selling_products`  AS SELECT `m`.`id` AS `id`, `m`.`name` AS `name`, `m`.`image` AS `image`, `m`.`price` AS `price`, `m`.`stock_status` AS `stock_status`, sum(`od`.`quantity`) AS `total_sold`, sum(`od`.`subtotal`) AS `total_revenue`, count(distinct `o`.`id`) AS `order_count` FROM ((`merchandise` `m` join `order_details` `od` on(`m`.`id` = `od`.`merchandise_id`)) join `orders` `o` on(`od`.`order_id` = `o`.`id`)) GROUP BY `m`.`id` ORDER BY sum(`od`.`quantity`) DESC LIMIT 0, 10 ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_bookings`
--
ALTER TABLE `activity_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_booking_activity` (`activity_id`),
  ADD KEY `fk_booking_time_slot` (`time_slot_id`),
  ADD KEY `playground_id` (`playground_id`);

--
-- Indexes for table `activity_time_slots`
--
ALTER TABLE `activity_time_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_slots_playground` (`playground_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `approved_memberships`
--
ALTER TABLE `approved_memberships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `approval_code` (`approval_code`),
  ADD KEY `membership_request_id` (`membership_request_id`);

--
-- Indexes for table `category_merchandise`
--
ALTER TABLE `category_merchandise`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `food_item_sizes`
--
ALTER TABLE `food_item_sizes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_item_id` (`food_item_id`);

--
-- Indexes for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `food_order_items`
--
ALTER TABLE `food_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_item_id` (`food_item_id`),
  ADD KEY `order_id` (`order_id`,`food_item_id`);

--
-- Indexes for table `guests`
--
ALTER TABLE `guests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_guests_user_id` (`user_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `membership_number` (`membership_number`),
  ADD KEY `idx_members_user_id` (`user_id`);

--
-- Indexes for table `membership_request`
--
ALTER TABLE `membership_request`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `merchandise`
--
ALTER TABLE `merchandise`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `fk_merchandise_category` (`category_id`);

--
-- Indexes for table `merchandise_payments`
--
ALTER TABLE `merchandise_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_billing_details`
--
ALTER TABLE `order_billing_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `merchandise_id` (`merchandise_id`);

--
-- Indexes for table `paid_orders`
--
ALTER TABLE `paid_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `paid_orders_ibfk_2` (`order_id`);

--
-- Indexes for table `playgrounds`
--
ALTER TABLE `playgrounds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_playgrounds_activity` (`activity_id`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_merchandise_id` (`merchandise_id`);

--
-- Indexes for table `sponsorships`
--
ALTER TABLE `sponsorships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `activity_bookings`
--
ALTER TABLE `activity_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `activity_time_slots`
--
ALTER TABLE `activity_time_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `approved_memberships`
--
ALTER TABLE `approved_memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `category_merchandise`
--
ALTER TABLE `category_merchandise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `food_item_sizes`
--
ALTER TABLE `food_item_sizes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `food_orders`
--
ALTER TABLE `food_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `food_order_items`
--
ALTER TABLE `food_order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guests`
--
ALTER TABLE `guests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `membership_request`
--
ALTER TABLE `membership_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `merchandise`
--
ALTER TABLE `merchandise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `merchandise_payments`
--
ALTER TABLE `merchandise_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `order_billing_details`
--
ALTER TABLE `order_billing_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=230;

--
-- AUTO_INCREMENT for table `paid_orders`
--
ALTER TABLE `paid_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `playgrounds`
--
ALTER TABLE `playgrounds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sponsorships`
--
ALTER TABLE `sponsorships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_bookings`
--
ALTER TABLE `activity_bookings`
  ADD CONSTRAINT `activity_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_bookings_ibfk_3` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_time_slot` FOREIGN KEY (`time_slot_id`) REFERENCES `activity_time_slots` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `activity_time_slots`
--
ALTER TABLE `activity_time_slots`
  ADD CONSTRAINT `fk_slots_playground` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `approved_memberships`
--
ALTER TABLE `approved_memberships`
  ADD CONSTRAINT `approved_memberships_ibfk_1` FOREIGN KEY (`membership_request_id`) REFERENCES `membership_request` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_items`
--
ALTER TABLE `food_items`
  ADD CONSTRAINT `food_items_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_item_sizes`
--
ALTER TABLE `food_item_sizes`
  ADD CONSTRAINT `food_item_sizes_ibfk_1` FOREIGN KEY (`food_item_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD CONSTRAINT `food_orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_orders_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_order_items`
--
ALTER TABLE `food_order_items`
  ADD CONSTRAINT `food_order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `food_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_order_items_ibfk_2` FOREIGN KEY (`food_item_id`) REFERENCES `food_items` (`id`);

--
-- Constraints for table `guests`
--
ALTER TABLE `guests`
  ADD CONSTRAINT `fk_guests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `guests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `fk_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `members_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `merchandise`
--
ALTER TABLE `merchandise`
  ADD CONSTRAINT `fk_merchandise_category` FOREIGN KEY (`category_id`) REFERENCES `category_merchandise` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `merchandise_payments`
--
ALTER TABLE `merchandise_payments`
  ADD CONSTRAINT `merchandise_payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `merchandise_payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_billing_details`
--
ALTER TABLE `order_billing_details`
  ADD CONSTRAINT `order_billing_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_billing_details_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`merchandise_id`) REFERENCES `merchandise` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `paid_orders`
--
ALTER TABLE `paid_orders`
  ADD CONSTRAINT `paid_orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `paid_orders_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `playgrounds`
--
ALTER TABLE `playgrounds`
  ADD CONSTRAINT `fk_playgrounds_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_merchandise_id` FOREIGN KEY (`merchandise_id`) REFERENCES `merchandise` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
