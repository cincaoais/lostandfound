-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2025 at 08:52 AM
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
-- Database: `lostandfound`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `adminID` bigint(20) UNSIGNED NOT NULL,
  `adminName` varchar(100) NOT NULL,
  `adminEmail` varchar(50) NOT NULL,
  `adminPhoneNumber` varchar(20) DEFAULT NULL,
  `adminPassword` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`adminID`, `adminName`, `adminEmail`, `adminPhoneNumber`, `adminPassword`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@gmail.com', '1234567890', '$2y$12$0Z83ifwJhParatB5ceLiGersisNG7rqbKl3VRkLH3Nya.9JReg5rK', 'admin', NULL, '2025-06-17 20:28:13', '2025-06-17 20:28:13'),
(2, 'System Admin', 'system@gmail.com', '0987654321', '$2y$12$TxcJw40lXgZSPIJB1HxE/.woeuODau7qzeIjIzJ09N8iVu.IUGEI2', 'admin', NULL, '2025-06-17 20:28:13', '2025-06-17 20:28:13');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `timestamp` datetime DEFAULT NULL,
  `adminID` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `statusID` bigint(20) UNSIGNED DEFAULT NULL,
  `clientID` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `itemID` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `userID`, `comment`, `timestamp`, `adminID`, `action`, `statusID`, `clientID`, `created_at`, `updated_at`, `itemID`) VALUES
(1, NULL, 'Admin Super Admin (admin@gmail.com) logged in successfully from IP: 127.0.0.1', '2025-06-18 06:45:54', 1, 'Admin Login', NULL, NULL, '2025-06-17 22:45:54', '2025-06-17 22:45:54', NULL),
(2, NULL, 'Admin Super Admin (admin@gmail.com) logged out from IP: 127.0.0.1', '2025-06-18 06:47:07', 1, 'Admin Logout', NULL, NULL, '2025-06-17 22:47:07', '2025-06-17 22:47:07', NULL),
(3, 2, 'OTP requested for user  (tangch-wm23@student.tarc.edu.my) login from IP: 127.0.0.1', '2025-06-18 06:47:18', NULL, 'User OTP Requested', NULL, NULL, '2025-06-17 22:47:18', '2025-06-17 22:47:18', NULL),
(4, 2, 'User  (tangch-wm23@student.tarc.edu.my) successfully logged in after OTP verification from IP: 127.0.0.1', '2025-06-18 06:47:38', NULL, 'User Login Success', NULL, NULL, '2025-06-17 22:47:38', '2025-06-17 22:47:38', NULL),
(5, NULL, 'Notifications created for new lost item (ID: 51) posted by user  (tangch-wm23@student.tarc.edu.my). Notified 3 recipients (admin + 2 users).', '2025-06-18 06:50:12', NULL, 'Item Notifications Created', NULL, NULL, '2025-06-17 22:50:12', '2025-06-17 22:50:12', NULL),
(6, NULL, 'Notifications created for new found item (ID: 52) posted by user  (tangch-wm23@student.tarc.edu.my). Notified 3 recipients (admin + 2 users).', '2025-06-18 06:50:29', NULL, 'Item Notifications Created', NULL, NULL, '2025-06-17 22:50:29', '2025-06-17 22:50:29', NULL),
(7, NULL, 'Admin Super Admin (admin@gmail.com) logged in successfully from IP: 127.0.0.1', '2025-06-18 06:50:44', 1, 'Admin Login', NULL, NULL, '2025-06-17 22:50:44', '2025-06-17 22:50:44', NULL),
(8, NULL, 'Admin Super Admin (admin@gmail.com) logged out from IP: 127.0.0.1', '2025-06-18 06:52:01', 1, 'Admin Logout', NULL, NULL, '2025-06-17 22:52:01', '2025-06-17 22:52:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chatbots`
--

CREATE TABLE `chatbots` (
  `chatID` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED NOT NULL,
  `message` varchar(100) NOT NULL,
  `timestamp` date NOT NULL,
  `sessionId` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `claims`
--

CREATE TABLE `claims` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED DEFAULT NULL,
  `itemID` bigint(20) UNSIGNED DEFAULT NULL,
  `verificationStatus` varchar(50) DEFAULT NULL,
  `evidenceDescription` text DEFAULT NULL,
  `evidenceImageUrl` varchar(255) DEFAULT NULL,
  `dateData` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `complaintID` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `dateSubmit` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedbackID` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED NOT NULL,
  `comment` varchar(100) NOT NULL,
  `timestamp` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `itemID` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(20) NOT NULL,
  `color` varchar(30) DEFAULT NULL,
  `size` varchar(30) DEFAULT NULL,
  `description` varchar(100) NOT NULL,
  `location` varchar(50) NOT NULL,
  `imageUrl` longtext DEFAULT NULL,
  `date` date NOT NULL,
  `itemType` enum('lost','found') NOT NULL,
  `status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`itemID`, `userID`, `category`, `color`, `size`, `description`, `location`, `imageUrl`, `date`, `itemType`, `status_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'Water Bottle', 'Blue', '1 Liter', 'Blue water bottle with TAR UMT logo', 'Block K', NULL, '2025-05-26', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(2, 1, 'Phone', 'Black', 'Medium', 'Black iPhone with cracked screen', 'Library', NULL, '2025-05-19', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(3, 1, 'Keys', 'Silver', 'Small', 'Car keys with Honda keychain', 'Parking Lot', NULL, '2025-05-26', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(4, 3, 'Wallet', 'Brown', 'Small', 'Brown leather wallet', 'Cafeteria', NULL, '2025-06-15', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(5, 2, 'Bag', 'Black', 'Large', 'Black backpack with laptop compartment', 'Block A', NULL, '2025-06-12', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(6, 2, 'Phone', 'Orange', 'A4', 'Sint consequatur repellendus autem. phone', 'Block I', NULL, '2025-06-14', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(7, 3, 'Water Bottle', 'Orange', 'Medium', 'Et omnis est. water bottle', 'Block D', NULL, '2025-06-17', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(8, 2, 'Bag', 'Yellow', 'Medium', 'Ipsam itaque ipsam asperiores reiciendis. bag', 'Block C', NULL, '2025-05-09', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(9, 2, 'Glasses', 'Pink', '500ml', 'Assumenda rem impedit doloribus et non. glasses', 'Block I', NULL, '2025-04-26', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(10, 3, 'Phone', 'Purple', 'Pocket Size', 'Cum consectetur mollitia ut ab. phone', 'Block B', NULL, '2025-06-16', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(11, 1, 'Wallet', 'Green', '500ml', 'Ullam enim et animi culpa. wallet', 'Block J', NULL, '2025-05-21', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(12, 3, 'Water Bottle', 'Green', 'Large', 'Rerum facilis eum dolores veniam. water bottle', 'Gymnasium', NULL, '2025-05-18', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(13, 3, 'Phone', 'White', 'Medium', 'Tempore sit temporibus aperiam neque. phone', 'Block A', NULL, '2025-05-17', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(14, 1, 'Bag', 'Blue', 'A4', 'Optio reiciendis eligendi et eos incidunt. bag', 'Parking Lot', NULL, '2025-06-11', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(15, 3, 'Bag', 'Red', '1 Liter', 'Et praesentium sunt repudiandae. bag', 'Block J', NULL, '2025-04-23', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(16, 3, 'Watch', 'Purple', '500ml', 'Est impedit culpa. watch', 'Block I', NULL, '2025-06-02', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(17, 1, 'Wallet', 'Orange', 'Pocket Size', 'Labore explicabo quis velit expedita mollitia. wallet', 'Block A', NULL, '2025-05-21', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(18, 1, 'Keys', 'Gray', '500ml', 'Voluptatem neque sint. keys', 'Block C', NULL, '2025-05-09', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(19, 3, 'Book', 'Blue', '500ml', 'Est et dignissimos voluptatem ut. book', 'Block F', NULL, '2025-05-06', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(20, 1, 'Book', 'Orange', 'Small', 'Aut fuga quo dignissimos velit. book', 'Block G', NULL, '2025-05-14', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(21, 2, 'Laptop', 'Yellow', '1 Liter', 'Numquam eos sit. laptop', 'Block G', NULL, '2025-05-17', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(22, 1, 'Keys', 'Purple', 'Small', 'Repudiandae voluptatum necessitatibus sunt velit. keys', 'Block H', NULL, '2025-06-10', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(23, 2, 'Book', 'Purple', '1 Liter', 'Quia in illum. book', 'Block G', NULL, '2025-05-16', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(24, 1, 'Water Bottle', 'Blue', 'Small', 'Commodi nihil reprehenderit consectetur. water bottle', 'Block E', NULL, '2025-06-08', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(25, 2, 'Watch', 'White', 'Small', 'Tempora repellat perspiciatis. watch', 'Block G', NULL, '2025-05-06', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(26, 1, 'Keys', 'Gray', '1 Liter', 'Rem ad quod dolores neque. keys', 'Block H', NULL, '2025-06-06', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(27, 1, 'Laptop', 'Orange', '1 Liter', 'Eos et qui. laptop', 'Block E', NULL, '2025-05-22', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(28, 3, 'Phone', 'White', '500ml', 'Nostrum accusantium suscipit. phone', 'Block A', NULL, '2025-05-20', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(29, 3, 'Laptop', 'Purple', 'Medium', 'Omnis vero voluptas nemo. laptop', 'Parking Lot', NULL, '2025-04-20', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(30, 2, 'Laptop', 'Pink', 'Pocket Size', 'Perferendis tenetur consectetur nihil. laptop', 'Block F', NULL, '2025-05-22', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(31, 1, 'Book', 'Pink', '500ml', 'Aut voluptas dicta itaque. book', 'Block A', NULL, '2025-05-05', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(32, 3, 'Phone', 'Orange', '500ml', 'Quis facere sit maxime. phone', 'Block J', NULL, '2025-06-03', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(33, 3, 'Phone', 'Purple', 'Small', 'Earum aspernatur voluptatem suscipit sequi magnam. phone', 'Block I', NULL, '2025-06-06', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(34, 2, 'Wallet', 'Yellow', 'Small', 'Sunt velit sapiente qui quae doloribus. wallet', 'Block A', NULL, '2025-05-17', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(35, 1, 'Laptop', 'Green', 'Pocket Size', 'Voluptates eius eos placeat qui. laptop', 'Library', NULL, '2025-05-19', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(36, 1, 'Phone', 'Green', 'Medium', 'Est blanditiis laboriosam dolorem qui quae. phone', 'Cafeteria', NULL, '2025-06-01', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(37, 1, 'Keys', 'Pink', 'A4', 'Sit expedita rem blanditiis qui consectetur. keys', 'Block E', NULL, '2025-06-17', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(38, 2, 'Laptop', 'White', 'Medium', 'Quisquam accusantium esse. laptop', 'Gymnasium', NULL, '2025-06-11', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(39, 1, 'Phone', 'Blue', 'A4', 'Recusandae fugit porro laborum exercitationem. phone', 'Block J', NULL, '2025-05-03', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(40, 3, 'Watch', 'Blue', 'Pocket Size', 'Quas rerum aspernatur dolor fugit sit. watch', 'Block B', NULL, '2025-05-05', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(41, 1, 'Watch', 'Green', '1 Liter', 'Error quod sed ab. watch', 'Block A', NULL, '2025-06-10', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(42, 2, 'Bag', 'Purple', '1 Liter', 'In quo voluptate sint explicabo. bag', 'Block D', NULL, '2025-04-28', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(43, 3, 'Headphones', 'Yellow', 'Pocket Size', 'Rerum consequatur quia rerum sunt. headphones', 'Cafeteria', NULL, '2025-05-08', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(44, 3, 'Book', 'Orange', 'Pocket Size', 'Accusantium eum ut et. book', 'Gymnasium', NULL, '2025-05-30', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(45, 3, 'Bag', 'Pink', 'Medium', 'Sed quidem quae dicta praesentium praesentium. bag', 'Block C', NULL, '2025-05-26', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(46, 1, 'Book', 'Blue', 'Small', 'Quia eos repellat rerum reprehenderit. book', 'Block J', NULL, '2025-04-26', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(47, 1, 'Laptop', 'White', '1 Liter', 'Doloremque est enim repellat natus officiis. laptop', 'Parking Lot', NULL, '2025-04-27', 'lost', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(48, 1, 'Headphones', 'Pink', '1 Liter', 'Veritatis id enim temporibus. headphones', 'Library', NULL, '2025-06-06', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(49, 1, 'Headphones', 'Orange', 'Pocket Size', 'Perspiciatis dicta minus occaecati minima. headphones', 'Block A', NULL, '2025-05-24', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(50, 1, 'Book', 'White', 'Small', 'Ut necessitatibus sed ad. book', 'Parking Lot', NULL, '2025-04-23', 'found', NULL, '2025-06-17 20:28:14', '2025-06-17 20:28:14'),
(51, 2, 'Other', 'Yellow', 'Medium', 'Pikachu', 'TARUMT', 'data:image/jpeg;base64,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', '2025-06-18', 'lost', NULL, '2025-06-17 22:50:12', '2025-06-17 22:50:12'),
(52, 2, 'Other', 'Yellow', 'Large', 'Raichu', 'TARUMT', 'data:image/jpeg;base64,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', '2025-06-18', 'found', NULL, '2025-06-17 22:50:29', '2025-06-17 22:50:29');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_07_094654_create_admins_table', 1),
(5, '2025_06_07_094702_create_chatbots_table', 1),
(6, '2025_06_07_094713_create_notifications_table', 1),
(7, '2025_06_07_094718_create_feedback_table', 1),
(8, '2025_06_07_094725_create_complaints_table', 1),
(9, '2025_06_07_094730_create_statuses_table', 1),
(10, '2025_06_07_094733_create_items_table', 1),
(11, '2025_06_07_094734_create_claims_table', 1),
(12, '2025_06_07_094741_create_reward_items_table', 1),
(13, '2025_06_07_094750_create_audit_logs_table', 1),
(14, '2025_06_07_094803_create_reward_claims_table', 1),
(15, '2025_06_13_151017_add_email_verification_and_otp_tables', 1),
(16, '2025_06_15_075522_create_search_bookmarks', 1),
(17, '2025_06_17_100346_add_data_column_to_notifications_table', 1),
(18, '2025_06_17_160603_add_status_id_to_items_table', 1),
(19, '2025_06_17_160722_update_statuses_table_structure', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED DEFAULT NULL,
  `message` text DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `timestamp` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `userID`, `message`, `data`, `is_read`, `timestamp`, `created_at`, `updated_at`) VALUES
(1, NULL, 'New Lost Item: Other (Yellow) - Medium - Pikachu at TARUMT by ', NULL, 0, '2025-06-18 06:50:12', '2025-06-17 22:50:12', '2025-06-17 22:50:12'),
(2, 1, 'New Lost Item: Other (Yellow) - Medium - Pikachu at TARUMT by ', '{\"item_id\":51,\"item_type\":\"lost\",\"user_name\":null,\"category\":\"Other\",\"location\":\"TARUMT\"}', 0, '2025-06-18 06:50:12', '2025-06-17 22:50:12', '2025-06-17 22:50:12'),
(3, 3, 'New Lost Item: Other (Yellow) - Medium - Pikachu at TARUMT by ', '{\"item_id\":51,\"item_type\":\"lost\",\"user_name\":null,\"category\":\"Other\",\"location\":\"TARUMT\"}', 0, '2025-06-18 06:50:12', '2025-06-17 22:50:12', '2025-06-17 22:50:12'),
(4, NULL, 'New Found Item: Other (Yellow) - Large - Raichu at TARUMT by ', NULL, 0, '2025-06-18 06:50:29', '2025-06-17 22:50:29', '2025-06-17 22:50:29'),
(5, 1, 'New Found Item: Other (Yellow) - Large - Raichu at TARUMT by ', '{\"item_id\":52,\"item_type\":\"found\",\"user_name\":null,\"category\":\"Other\",\"location\":\"TARUMT\"}', 0, '2025-06-18 06:50:29', '2025-06-17 22:50:29', '2025-06-17 22:50:29'),
(6, 3, 'New Found Item: Other (Yellow) - Large - Raichu at TARUMT by ', '{\"item_id\":52,\"item_type\":\"found\",\"user_name\":null,\"category\":\"Other\",\"location\":\"TARUMT\"}', 0, '2025-06-18 06:50:29', '2025-06-17 22:50:29', '2025-06-17 22:50:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reward_claims`
--

CREATE TABLE `reward_claims` (
  `claimId` bigint(20) UNSIGNED NOT NULL,
  `userID` bigint(20) UNSIGNED DEFAULT NULL,
  `rewardItemID` bigint(20) UNSIGNED DEFAULT NULL,
  `claimDate` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reward_items`
--

CREATE TABLE `reward_items` (
  `rewarditemID` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `pointCost` int(11) NOT NULL,
  `imageUrl` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `search_bookmarks`
--

CREATE TABLE `search_bookmarks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `search_params` text NOT NULL,
  `scroll_position` int(11) NOT NULL DEFAULT 0,
  `page` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('doCFQrobYO6rejej98gJXbmpduB1wI3qI3laOD6J', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36 Edg/137.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWE1TdEF6MU5MRGdrWW9OTURQNndIN1ViM3F3QTV0aDl4ZWhleXp2TSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1750229522);

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(20) NOT NULL DEFAULT 'gray',
  `userID` bigint(20) UNSIGNED DEFAULT NULL,
  `itemId` bigint(20) UNSIGNED DEFAULT NULL,
  `clientId` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `userEmail` varchar(50) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `email_verification_token` varchar(255) DEFAULT NULL,
  `userPhoneNumber` bigint(20) UNSIGNED NOT NULL,
  `userGender` varchar(10) NOT NULL,
  `userDateOfBirth` date NOT NULL,
  `userPassword` varchar(100) NOT NULL,
  `role` char(10) NOT NULL DEFAULT 'User',
  `userStatus` varchar(255) NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `securityQuestion1` varchar(255) NOT NULL,
  `securityQuestion2` varchar(255) NOT NULL,
  `securityAnswer1` varchar(255) NOT NULL,
  `securityAnswer2` varchar(255) NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `username`, `userEmail`, `email_verified_at`, `email_verification_token`, `userPhoneNumber`, `userGender`, `userDateOfBirth`, `userPassword`, `role`, `userStatus`, `remember_token`, `securityQuestion1`, `securityQuestion2`, `securityAnswer1`, `securityAnswer2`, `points`, `created_at`, `updated_at`) VALUES
(1, 'Joha', 'johannes69123@gmail.com', '2025-06-12 20:59:31', NULL, 166766234, 'Male', '2025-06-01', '$2y$12$TG7GR4cExqfgzZDaTCva/OZslJpbCd7OhRlcLezKia7IgmcrJZwg6', 'User', 'Active', NULL, 'What was the name of your first pet?', 'What was the name of your elementary school?', '$2y$12$vFPmOGA3/IX3mRX/e48rvuJInrI6IYQNmz4l64Hf9srfrRQEUikEC', '$2y$12$3Wdq856ut0qe70PsOIcZEuU2BjP7UL/R.S38sCeCwp/REbHFt.11K', 0, '2025-06-12 20:59:18', '2025-06-12 20:59:31'),
(2, 'Johan', 'tangch-wm23@student.tarc.edu.my', '2025-06-12 21:01:20', NULL, 124596365, 'Male', '2025-01-01', '$2y$12$a2FralcAoDD9.FHs2.1/r.ap4pd6H7UqWjblZBf1gaJEUkiYAwt7C', 'User', 'Active', NULL, 'What was the name of your first pet?', 'What was the name of your elementary school?', '$2y$12$9GYuazdgGkxX8OcKAz.RVuIZIR1hGDMz.s4./U2DROjbDuwS7iK7a', '$2y$12$bczzqGcLrXihDK4VUlZpieQp1cc5GPNFUHoStULapYN4AAoMe4BE2', 0, '2025-06-12 21:01:10', '2025-06-14 19:41:13'),
(3, 'Person A', 'persona.creative123@gmail.com', '2025-06-12 21:27:07', NULL, 165655478, 'Male', '2025-01-23', '$2y$12$JvC32jlj5zwao4wZQRaEPO9OtNJ3bdHHF0FNWHYS4BXvyfvJOKHzG', 'User', 'Active', NULL, 'What was the name of your first pet?', 'What was the name of your elementary school?', '$2y$12$/5bJZyPI7R83IVpvaZs8VeWk6fdFjZi6oOEHlPNzwU.9F.Ht0HQQ2', '$2y$12$MZ7KGbP2XU4crQ7USu1/C.CLXnW4n9tWaMr7lTWQ.aHyP9MiXBRSW', 0, '2025-06-12 21:26:54', '2025-06-15 07:37:14');

-- --------------------------------------------------------

--
-- Table structure for table `user_otps`
--

CREATE TABLE `user_otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `purpose` varchar(255) NOT NULL DEFAULT 'login',
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_otps`
--

INSERT INTO `user_otps` (`id`, `user_id`, `otp_code`, `purpose`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES
(1, 2, '513797', 'login', '2025-06-18 06:47:38', 1, '2025-06-17 22:47:18', '2025-06-17 22:47:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`adminID`),
  ADD UNIQUE KEY `admins_adminemail_unique` (`adminEmail`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_itemid_foreign` (`itemID`),
  ADD KEY `audit_logs_userid_foreign` (`userID`),
  ADD KEY `audit_logs_adminid_foreign` (`adminID`),
  ADD KEY `audit_logs_statusid_foreign` (`statusID`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `chatbots`
--
ALTER TABLE `chatbots`
  ADD PRIMARY KEY (`chatID`),
  ADD KEY `chatbots_userid_foreign` (`userID`);

--
-- Indexes for table `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `claims_userid_foreign` (`userID`),
  ADD KEY `claims_itemid_foreign` (`itemID`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`complaintID`),
  ADD KEY `complaints_userid_foreign` (`userID`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedbackID`),
  ADD KEY `feedback_userid_foreign` (`userID`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`itemID`),
  ADD KEY `items_itemtype_index` (`itemType`),
  ADD KEY `items_category_index` (`category`),
  ADD KEY `items_location_index` (`location`),
  ADD KEY `items_date_index` (`date`),
  ADD KEY `items_userid_index` (`userID`),
  ADD KEY `items_status_id_index` (`status_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_userid_foreign` (`userID`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reward_claims`
--
ALTER TABLE `reward_claims`
  ADD PRIMARY KEY (`claimId`),
  ADD KEY `reward_claims_userid_foreign` (`userID`),
  ADD KEY `reward_claims_rewarditemid_foreign` (`rewardItemID`);

--
-- Indexes for table `reward_items`
--
ALTER TABLE `reward_items`
  ADD PRIMARY KEY (`rewarditemID`);

--
-- Indexes for table `search_bookmarks`
--
ALTER TABLE `search_bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `search_bookmarks_user_id_created_at_index` (`user_id`,`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `statuses_userid_foreign` (`userID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `users_useremail_unique` (`userEmail`);

--
-- Indexes for table `user_otps`
--
ALTER TABLE `user_otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_otps_user_id_otp_code_is_used_index` (`user_id`,`otp_code`,`is_used`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `adminID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `chatbots`
--
ALTER TABLE `chatbots`
  MODIFY `chatID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `claims`
--
ALTER TABLE `claims`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `complaintID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedbackID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `itemID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reward_claims`
--
ALTER TABLE `reward_claims`
  MODIFY `claimId` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reward_items`
--
ALTER TABLE `reward_items`
  MODIFY `rewarditemID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `search_bookmarks`
--
ALTER TABLE `search_bookmarks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_otps`
--
ALTER TABLE `user_otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_adminid_foreign` FOREIGN KEY (`adminID`) REFERENCES `admins` (`adminID`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_logs_itemid_foreign` FOREIGN KEY (`itemID`) REFERENCES `items` (`itemID`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_logs_statusid_foreign` FOREIGN KEY (`statusID`) REFERENCES `statuses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_logs_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE SET NULL;

--
-- Constraints for table `chatbots`
--
ALTER TABLE `chatbots`
  ADD CONSTRAINT `chatbots_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `claims`
--
ALTER TABLE `claims`
  ADD CONSTRAINT `claims_itemid_foreign` FOREIGN KEY (`itemID`) REFERENCES `items` (`itemID`) ON DELETE SET NULL,
  ADD CONSTRAINT `claims_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE SET NULL;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE SET NULL;

--
-- Constraints for table `reward_claims`
--
ALTER TABLE `reward_claims`
  ADD CONSTRAINT `reward_claims_rewarditemid_foreign` FOREIGN KEY (`rewardItemID`) REFERENCES `reward_items` (`rewarditemID`) ON DELETE SET NULL,
  ADD CONSTRAINT `reward_claims_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE SET NULL;

--
-- Constraints for table `search_bookmarks`
--
ALTER TABLE `search_bookmarks`
  ADD CONSTRAINT `search_bookmarks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `statuses`
--
ALTER TABLE `statuses`
  ADD CONSTRAINT `statuses_userid_foreign` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE SET NULL;

--
-- Constraints for table `user_otps`
--
ALTER TABLE `user_otps`
  ADD CONSTRAINT `user_otps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`userID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
