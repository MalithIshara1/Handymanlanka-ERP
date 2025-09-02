-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 22, 2025 at 06:36 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `handyman_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `employeeId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeeName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeeGender` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeeDateOfBirth` timestamp NULL DEFAULT NULL,
  `employeeEmail` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employeeContact` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeePosition` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employeeAddressStreet` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employeeAddressCity` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employeeAddressPostalCode` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employeeStatus` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`employeeId`),
  UNIQUE KEY `employees_employeeemail_unique` (`employeeEmail`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employeeId`, `employeeName`, `employeeGender`, `employeeDateOfBirth`, `employeeEmail`, `employeeContact`, `employeePosition`, `employeeAddressStreet`, `employeeAddressCity`, `employeeAddressPostalCode`, `employeeStatus`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('EMP001/lk', 'Mr. Ash', 'Male', '1998-07-16 18:30:00', 'ash@gmail.com', '0701234567', 'HR Manager', 'No.454', 'Kegalle', '71000', 'Active', 0, NULL, '2025-04-08 03:22:31', '2025-04-08 03:22:31'),
('EMP002/lk', 'Mr. Wikramasinghe', 'Male', '1978-06-12 18:30:00', 'rwick@gmail.com', '0751234567', 'Supervisor', 'No. 75', 'Peradeniya', '23157', 'Active', 0, NULL, '2025-04-08 04:03:12', '2025-04-08 04:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `expensesId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expensesCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` timestamp NOT NULL,
  `voucherNo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`expensesId`),
  KEY `expenses_projectid_foreign` (`projectId`),
  KEY `expenses_expensescategoryid_foreign` (`expensesCategoryId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses_categories`
--

DROP TABLE IF EXISTS `expenses_categories`;
CREATE TABLE IF NOT EXISTS `expenses_categories` (
  `expensesCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoryName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`expensesCategoryId`),
  UNIQUE KEY `expenses_categories_categoryname_unique` (`categoryName`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `goods_received_notes`
--

DROP TABLE IF EXISTS `goods_received_notes`;
CREATE TABLE IF NOT EXISTS `goods_received_notes` (
  `grnId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchaseOrderId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplierId` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grnDate` timestamp NOT NULL,
  `discount` double NOT NULL,
  `vat` double NOT NULL,
  `grandTotal` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`grnId`),
  KEY `goods_received_notes_purchaseorderid_foreign` (`purchaseOrderId`),
  KEY `goods_received_notes_supplierid_foreign` (`supplierId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goods_received_notes`
--

INSERT INTO `goods_received_notes` (`grnId`, `purchaseOrderId`, `supplierId`, `grnDate`, `discount`, `vat`, `grandTotal`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('GRN001/lk', 'PO001/lk', 'SP001/lk', '2025-04-07 18:30:00', 5, 0, 178125, 0, NULL, '2025-04-08 03:44:55', '2025-04-08 03:44:55');

-- --------------------------------------------------------

--
-- Table structure for table `goods_received_note_items`
--

DROP TABLE IF EXISTS `goods_received_note_items`;
CREATE TABLE IF NOT EXISTS `goods_received_note_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `grnId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` int NOT NULL,
  `batchNumber` int NOT NULL,
  `unitPrice` double NOT NULL,
  `receivedQuantity` double NOT NULL,
  `totalAmount` double NOT NULL,
  `total` double NOT NULL DEFAULT '0',
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_item_grn_sequence` (`grnId`,`itemId`,`sequenceNumber`),
  KEY `goods_received_note_items_itemid_foreign` (`itemId`),
  KEY `goods_received_note_items_itemcategoryid_foreign` (`itemCategoryId`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goods_received_note_items`
--

INSERT INTO `goods_received_note_items` (`id`, `grnId`, `itemId`, `itemCategoryId`, `sequenceNumber`, `batchNumber`, `unitPrice`, `receivedQuantity`, `totalAmount`, `total`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 'GRN001/lk', 'ITM001/lk', 'ITC001/lk', 1, 3, 3750, 50, 187500, 0, 0, NULL, '2025-04-08 03:44:55', '2025-04-08 03:44:55');

-- --------------------------------------------------------

--
-- Table structure for table `issues`
--

DROP TABLE IF EXISTS `issues`;
CREATE TABLE IF NOT EXISTS `issues` (
  `issueId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeeId` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issuedBy` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `issueDate` timestamp NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`issueId`),
  KEY `issues_projectid_foreign` (`projectId`),
  KEY `issues_employeeid_foreign` (`employeeId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `issue_items`
--

DROP TABLE IF EXISTS `issue_items`;
CREATE TABLE IF NOT EXISTS `issue_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `issueId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` int NOT NULL,
  `quantity` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_issue_item_sequence` (`itemId`,`issueId`,`sequenceNumber`),
  KEY `issue_items_issueid_foreign` (`issueId`),
  KEY `issue_items_itemcategoryid_foreign` (`itemCategoryId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
CREATE TABLE IF NOT EXISTS `items` (
  `itemId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fixed` tinyint(1) NOT NULL,
  `stockUnit` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplierId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`itemId`),
  UNIQUE KEY `items_itemname_unique` (`itemName`),
  KEY `items_itemcategoryid_foreign` (`itemCategoryId`),
  KEY `items_supplierid_foreign` (`supplierId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`itemId`, `itemName`, `fixed`, `stockUnit`, `status`, `itemCategoryId`, `supplierId`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('ITM001/lk', 'Cement', 1, 'Bundles', 'Active', 'ITC001/lk', 'SP001/lk', 0, NULL, '2025-04-08 03:23:58', '2025-04-08 03:23:58'),
('ITM002/lk', 'PVC 1 1/4 pipe', 0, 'pieces', 'Active', 'ITC002/lk', 'SP001/lk', 0, NULL, '2025-04-08 03:24:40', '2025-04-08 03:24:40'),
('ITM003/lk', 'Bricks', 1, 'pieces', 'Active', 'ITC001/lk', 'SP001/lk', 0, NULL, '2025-04-08 03:58:27', '2025-04-08 03:58:27'),
('ITM004/lk', 'L-Joint', 1, 'pieces', 'Active', 'ITC002/lk', 'SP001/lk', 0, NULL, '2025-04-08 03:58:56', '2025-04-08 03:58:56');

-- --------------------------------------------------------

--
-- Table structure for table `item_batches`
--

DROP TABLE IF EXISTS `item_batches`;
CREATE TABLE IF NOT EXISTS `item_batches` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `itemId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batchNumber` int NOT NULL,
  `price` double DEFAULT NULL,
  `quantity` double NOT NULL,
  `receivedDate` date DEFAULT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_batches_itemid_foreign` (`itemId`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_batches`
--

INSERT INTO `item_batches` (`id`, `itemId`, `batchNumber`, `price`, `quantity`, `receivedDate`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 'ITM001/lk', 1, 3750, 100, NULL, 0, NULL, '2025-04-08 03:23:58', '2025-04-08 03:44:55'),
(2, 'ITM002/lk', 2, 770, 50, NULL, 0, NULL, '2025-04-08 03:24:40', '2025-04-08 03:24:40'),
(3, 'ITM001/lk', 3, 3750, 50, NULL, 0, NULL, '2025-04-08 03:44:55', '2025-04-08 03:44:55'),
(4, 'ITM003/lk', 4, 0, 200, NULL, 0, NULL, '2025-04-08 03:58:27', '2025-04-08 03:58:27'),
(5, 'ITM004/lk', 5, 0, 50, NULL, 0, NULL, '2025-04-08 03:58:56', '2025-04-08 03:58:56');

-- --------------------------------------------------------

--
-- Table structure for table `item_categories`
--

DROP TABLE IF EXISTS `item_categories`;
CREATE TABLE IF NOT EXISTS `item_categories` (
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoryName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`itemCategoryId`),
  UNIQUE KEY `item_categories_categoryname_unique` (`categoryName`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_categories`
--

INSERT INTO `item_categories` (`itemCategoryId`, `categoryName`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('ITC001/lk', 'Construction', 0, NULL, '2025-04-08 03:18:56', '2025-04-08 03:18:56'),
('ITC002/lk', 'Plumbing', 0, NULL, '2025-04-08 03:19:24', '2025-04-08 03:19:38');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_10_16_070201_create_expenses_categories_table', 1),
(5, '2024_10_16_070220_project_categories', 1),
(6, '2024_10_16_070221_create_project_details_table', 1),
(7, '2024_10_16_070222_create_expenses_table', 1),
(8, '2024_10_16_070300_employees_table', 1),
(9, '2024_10_16_070301_create_item_categories_table', 1),
(10, '2024_10_16_070308_create_suppliers_table', 1),
(11, '2024_10_16_070310_create_items_table', 1),
(12, '2024_10_16_070403_item_batches', 1),
(13, '2024_10_16_070406_create_issues_table', 1),
(14, '2024_10_16_070407_create_issue_items_table', 1),
(15, '2024_10_16_070458_create_petty_cash_expenses_table', 1),
(16, '2024_10_16_070534_create_project_incomes_table', 1),
(17, '2024_10_16_070548_purchase_requests', 1),
(18, '2024_10_16_070549_purchase_request_items', 1),
(19, '2024_10_16_070550_create_purchase_orders_table', 1),
(20, '2024_10_16_070551_create_purchase_order_items_table', 1),
(21, '2024_10_16_070609_create_goods_received_notes_table', 1),
(22, '2024_10_16_070610_create_goods_received_note_items_table', 1),
(23, '2024_10_16_070643_create_supplier_payments_table', 1),
(24, '2024_10_16_070717_create_work_orders_table', 1),
(25, '2024_10_16_070718_create_work_order_items_table', 1),
(26, '2025_03_11_103323_work_order_progress', 1),
(27, '2025_03_24_035835_work_order_progress_items', 1),
(28, '2025_03_24_041314_work_order_progress_employee', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `petty_cash_expenses`
--

DROP TABLE IF EXISTS `petty_cash_expenses`;
CREATE TABLE IF NOT EXISTS `petty_cash_expenses` (
  `pettyCashId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeeId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` timestamp NOT NULL,
  `amount` double NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`pettyCashId`),
  KEY `petty_cash_expenses_projectid_foreign` (`projectId`),
  KEY `petty_cash_expenses_employeeid_foreign` (`employeeId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_categories`
--

DROP TABLE IF EXISTS `project_categories`;
CREATE TABLE IF NOT EXISTS `project_categories` (
  `projectCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectCategoryName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`projectCategoryId`),
  UNIQUE KEY `project_categories_projectcategoryname_unique` (`projectCategoryName`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_categories`
--

INSERT INTO `project_categories` (`projectCategoryId`, `projectCategoryName`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('PC001/lk', 'Construction', 0, NULL, '2025-04-08 03:15:34', '2025-04-08 03:15:34'),
('PC00/lk', 'Maintenance', 0, NULL, '2025-04-08 03:16:59', '2025-04-08 03:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `project_details`
--

DROP TABLE IF EXISTS `project_details`;
CREATE TABLE IF NOT EXISTS `project_details` (
  `projectId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clientName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clientContact` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clientAddressStreet` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clientAddressCity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clientAddressPostalCode` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`projectId`),
  UNIQUE KEY `project_details_projectname_unique` (`projectName`),
  KEY `project_details_projectcategoryid_foreign` (`projectCategoryId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_details`
--

INSERT INTO `project_details` (`projectId`, `projectCategoryId`, `projectName`, `clientName`, `clientContact`, `description`, `clientAddressStreet`, `clientAddressCity`, `clientAddressPostalCode`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('P001/lk', 'PC001/lk', 'Aurora Apartments', 'Mr.Fernando', '0771234567', 'lol', 'No.15', 'Kandy', '231213', 0, NULL, '2025-04-08 03:18:33', '2025-04-08 03:18:33'),
('P002/lk', 'PC00/lk', 'Wajira House', 'Mr. Perera', '0761111111', 'sdahuwh a', 'No.15', 'Kandy', '231213', 0, NULL, '2025-04-09 22:01:33', '2025-04-09 22:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `project_incomes`
--

DROP TABLE IF EXISTS `project_incomes`;
CREATE TABLE IF NOT EXISTS `project_incomes` (
  `projectIncomeId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` timestamp NOT NULL,
  `amount` double NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`projectIncomeId`),
  KEY `project_incomes_projectid_foreign` (`projectId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

DROP TABLE IF EXISTS `purchase_orders`;
CREATE TABLE IF NOT EXISTS `purchase_orders` (
  `purchaseOrderId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchaseOrderDate` timestamp NOT NULL,
  `expectedDelivery` timestamp NULL DEFAULT NULL,
  `grandTotal` double NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `purchaseRequestId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplierId` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`purchaseOrderId`),
  KEY `purchase_orders_purchaserequestid_foreign` (`purchaseRequestId`),
  KEY `purchase_orders_supplierid_foreign` (`supplierId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`purchaseOrderId`, `purchaseOrderDate`, `expectedDelivery`, `grandTotal`, `status`, `purchaseRequestId`, `supplierId`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('PO001/lk', '2025-04-07 18:30:00', '2025-04-21 18:30:00', 187500, 'Approved', 'PR001/lk', 'SP001/lk', 0, NULL, '2025-04-08 03:44:11', '2025-04-08 03:44:23');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

DROP TABLE IF EXISTS `purchase_order_items`;
CREATE TABLE IF NOT EXISTS `purchase_order_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `purchaseOrderId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` int NOT NULL,
  `quantity` double NOT NULL,
  `unitPrice` double NOT NULL,
  `totalAmount` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_item_order_sequence` (`itemId`,`purchaseOrderId`,`sequenceNumber`),
  KEY `purchase_order_items_purchaseorderid_foreign` (`purchaseOrderId`),
  KEY `purchase_order_items_itemcategoryid_foreign` (`itemCategoryId`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_order_items`
--

INSERT INTO `purchase_order_items` (`id`, `purchaseOrderId`, `itemId`, `itemCategoryId`, `sequenceNumber`, `quantity`, `unitPrice`, `totalAmount`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 'PO001/lk', 'ITM001/lk', 'ITC001/lk', 1, 50, 3750, 187500, 0, NULL, '2025-04-08 03:44:11', '2025-04-08 03:44:11');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_requests`
--

DROP TABLE IF EXISTS `purchase_requests`;
CREATE TABLE IF NOT EXISTS `purchase_requests` (
  `purchaseRequestId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchaseRequestDate` timestamp NOT NULL,
  `expectedDelivery` timestamp NULL DEFAULT NULL,
  `grandTotal` double NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `supplierId` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`purchaseRequestId`),
  KEY `purchase_requests_supplierid_foreign` (`supplierId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_requests`
--

INSERT INTO `purchase_requests` (`purchaseRequestId`, `purchaseRequestDate`, `expectedDelivery`, `grandTotal`, `status`, `supplierId`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('PR001/lk', '2025-04-07 18:30:00', '2025-04-21 18:30:00', 187500, 'Approved', 'SP001/lk', 0, NULL, '2025-04-08 03:38:04', '2025-04-08 03:43:13');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_request_items`
--

DROP TABLE IF EXISTS `purchase_request_items`;
CREATE TABLE IF NOT EXISTS `purchase_request_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `purchaseRequestId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` int NOT NULL,
  `quantity` double NOT NULL,
  `unitPrice` double NOT NULL,
  `totalAmount` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_item_request_sequence` (`itemId`,`purchaseRequestId`,`sequenceNumber`),
  KEY `purchase_request_items_purchaserequestid_foreign` (`purchaseRequestId`),
  KEY `purchase_request_items_itemcategoryid_foreign` (`itemCategoryId`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_request_items`
--

INSERT INTO `purchase_request_items` (`id`, `purchaseRequestId`, `itemId`, `itemCategoryId`, `sequenceNumber`, `quantity`, `unitPrice`, `totalAmount`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 'PR001/lk', 'ITM001/lk', 'ITC001/lk', 1, 50, 3750, 187500, 0, NULL, '2025-04-08 03:38:04', '2025-04-08 03:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('93LwNIODcHa9WDVpzzrdFqKPxteF9MTPrvYAIHFp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMXVORU9uUFFVN01lT2wyZnZES2JGUjBGdUZvZ1lTOHFSRFFnOTJvdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6MTg6ImZsYXNoZXI6OmVudmVsb3BlcyI7YTowOnt9fQ==', 1745303521);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `supplierId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplierName` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contactPerson` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phoneOne` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phoneTwo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postalCode` int NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`supplierId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplierId`, `supplierName`, `contactPerson`, `email`, `phoneOne`, `phoneTwo`, `street`, `city`, `postalCode`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('SP001/lk', 'Acme Groups', 'Mr. Anthony', 'anthony@gmail.com', '0781234567', NULL, 'No.932', 'Colombo', 55000, 0, NULL, '2025-04-08 03:20:54', '2025-04-08 03:20:54');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_payments`
--

DROP TABLE IF EXISTS `supplier_payments`;
CREATE TABLE IF NOT EXISTS `supplier_payments` (
  `supplierPaymentId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplierId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paymentDate` timestamp NOT NULL,
  `paymentAmount` double NOT NULL,
  `paymentMethod` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`supplierPaymentId`),
  KEY `supplier_payments_supplierid_foreign` (`supplierId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `usertype` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `usertype`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin John Doe', 'admin@gmail.com', '2025-04-08 03:11:43', 'admin', '$2y$12$uJAqUObKkFoTZMCV5Sw/Fu1UkNU5HF.VhLYuwnubwwbRerjOG0NS2', 'q1g6pZVoOkL0ugNQZhApviPMEpMNx0iy8NXzwGd8u2dbgk4Ntw968KAfnfWD', '2025-04-08 03:11:44', '2025-04-08 03:12:54'),
(2, 'John Doe', 'stock@gmail.com', '2025-04-08 03:11:44', 'stock', '$2y$12$9QRdc0A380cmRXvcSpB3gu2z/3dPyJdlEHOUAPl0UK7oUD8Nl9iFK', 'Y6wBtTzWXj', '2025-04-08 03:11:44', '2025-04-08 03:11:44'),
(3, 'User John Doe', 'user@gmail.com', '2025-04-08 03:11:45', 'user', '$2y$12$R5wm7kvct60GRLz6DH4Xt.Id7CXzW3W4ulLkF6uoz3iauRyUgId0u', 'tVr9r7mWsTxcMDpkapaY1c2Ut3rr6w4pv7BonYrq447YkqYoyvtwFRDIheqY', '2025-04-08 03:11:45', '2025-04-09 00:45:56');

-- --------------------------------------------------------

--
-- Table structure for table `work_orders`
--

DROP TABLE IF EXISTS `work_orders`;
CREATE TABLE IF NOT EXISTS `work_orders` (
  `workOrderId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `projectId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `assignedTo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `startDate` timestamp NOT NULL,
  `endDate` timestamp NULL DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`workOrderId`),
  KEY `work_orders_projectid_foreign` (`projectId`),
  KEY `work_orders_assignedto_foreign` (`assignedTo`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_orders`
--

INSERT INTO `work_orders` (`workOrderId`, `projectId`, `assignedTo`, `description`, `startDate`, `endDate`, `status`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
('WO001/lk', 'P002/lk', 'EMP001/lk', 'oooooooooooooooo', '2025-04-13 18:30:00', '2025-04-27 18:30:00', 'Completed', 0, NULL, '2025-04-08 03:28:25', '2025-04-22 00:59:20');

-- --------------------------------------------------------

--
-- Table structure for table `work_order_items`
--

DROP TABLE IF EXISTS `work_order_items`;
CREATE TABLE IF NOT EXISTS `work_order_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `itemId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `workOrderId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` int NOT NULL,
  `quantity` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_work_order_item_sequence` (`itemId`,`workOrderId`,`sequenceNumber`),
  KEY `work_order_items_itemcategoryid_foreign` (`itemCategoryId`),
  KEY `work_order_items_workorderid_foreign` (`workOrderId`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_order_items`
--

INSERT INTO `work_order_items` (`id`, `itemId`, `itemCategoryId`, `workOrderId`, `sequenceNumber`, `quantity`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(8, 'ITM004/lk', 'ITC002/lk', 'WO001/lk', 1, 45, 0, NULL, '2025-04-11 03:32:25', '2025-04-11 03:33:19');

-- --------------------------------------------------------

--
-- Table structure for table `work_order_progress`
--

DROP TABLE IF EXISTS `work_order_progress`;
CREATE TABLE IF NOT EXISTS `work_order_progress` (
  `WorkOrderProgressId` int NOT NULL,
  `workOrderId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updatedBy` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` timestamp NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`WorkOrderProgressId`),
  KEY `work_order_progress_workorderid_foreign` (`workOrderId`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_order_progress`
--

INSERT INTO `work_order_progress` (`WorkOrderProgressId`, `workOrderId`, `updatedBy`, `date`, `description`, `status`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 'WO001/lk', 'Admin John Doe', '2025-04-07 18:30:00', 'srddhhjbhg', 'Completed', 0, NULL, '2025-04-08 03:33:18', '2025-04-08 03:33:18'),
(2, 'WO001/lk', 'Admin John Doe', '2025-04-07 18:30:00', '2nd day', 'Completed', 0, NULL, '2025-04-08 04:00:18', '2025-04-08 04:00:18'),
(3, 'WO001/lk', 'Admin John Doe', '2025-04-07 18:30:00', 'Day 3', 'Completed', 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `work_order_progress_employee`
--

DROP TABLE IF EXISTS `work_order_progress_employee`;
CREATE TABLE IF NOT EXISTS `work_order_progress_employee` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `WorkOrderProgressId` int NOT NULL,
  `workOrderId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employeeId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` double NOT NULL,
  `startTime` time NOT NULL,
  `endTime` time NOT NULL,
  `workedHours` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_order_progress_employee_workorderprogressid_foreign` (`WorkOrderProgressId`),
  KEY `work_order_progress_employee_workorderid_foreign` (`workOrderId`),
  KEY `work_order_progress_employee_employeeid_foreign` (`employeeId`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_order_progress_employee`
--

INSERT INTO `work_order_progress_employee` (`id`, `WorkOrderProgressId`, `workOrderId`, `employeeId`, `sequenceNumber`, `startTime`, `endTime`, `workedHours`, `payment`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 1, 'WO001/lk', 'EMP001/lk', 1, '08:32:00', '16:33:00', '8h 1m', 5000, 0, NULL, '2025-04-08 03:33:18', '2025-04-08 03:33:18'),
(2, 2, 'WO001/lk', 'EMP001/lk', 1, '09:00:00', '17:00:00', '8h 0m', 5500, 0, NULL, '2025-04-08 04:00:18', '2025-04-08 04:00:18'),
(3, 3, 'WO001/lk', 'EMP002/lk', 1, '08:30:00', '16:30:00', '8h 0m', 2500, 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28'),
(4, 3, 'WO001/lk', 'EMP001/lk', 2, '09:00:00', '17:00:00', '8h 0m', 4500, 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `work_order_progress_items`
--

DROP TABLE IF EXISTS `work_order_progress_items`;
CREATE TABLE IF NOT EXISTS `work_order_progress_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `WorkOrderProgressId` int NOT NULL,
  `workOrderId` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemCategoryId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemId` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sequenceNumber` double NOT NULL,
  `quantity` double NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `deletedBy` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_order_progress_items_workorderprogressid_foreign` (`WorkOrderProgressId`),
  KEY `work_order_progress_items_workorderid_foreign` (`workOrderId`),
  KEY `work_order_progress_items_itemcategoryid_foreign` (`itemCategoryId`),
  KEY `work_order_progress_items_itemid_foreign` (`itemId`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `work_order_progress_items`
--

INSERT INTO `work_order_progress_items` (`id`, `WorkOrderProgressId`, `workOrderId`, `itemCategoryId`, `itemId`, `sequenceNumber`, `quantity`, `deleted`, `deletedBy`, `created_at`, `updated_at`) VALUES
(1, 1, 'WO001/lk', 'ITC001/lk', 'ITM001/lk', 1, 10, 0, NULL, '2025-04-08 03:33:18', '2025-04-08 03:33:18'),
(2, 1, 'WO001/lk', 'ITC002/lk', 'ITM002/lk', 2, 5, 0, NULL, '2025-04-08 03:33:18', '2025-04-08 03:33:18'),
(3, 2, 'WO001/lk', 'ITC001/lk', 'ITM003/lk', 1, 70, 0, NULL, '2025-04-08 04:00:18', '2025-04-08 04:00:18'),
(4, 2, 'WO001/lk', 'ITC002/lk', 'ITM002/lk', 2, 2, 0, NULL, '2025-04-08 04:00:18', '2025-04-08 04:00:18'),
(5, 2, 'WO001/lk', 'ITC001/lk', 'ITM001/lk', 3, 5, 0, NULL, '2025-04-08 04:00:18', '2025-04-08 04:00:18'),
(6, 2, 'WO001/lk', 'ITC002/lk', 'ITM004/lk', 4, 6, 0, NULL, '2025-04-08 04:00:18', '2025-04-08 04:00:18'),
(7, 3, 'WO001/lk', 'ITC001/lk', 'ITM001/lk', 1, 5, 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28'),
(8, 3, 'WO001/lk', 'ITC001/lk', 'ITM003/lk', 2, 30, 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28'),
(9, 3, 'WO001/lk', 'ITC002/lk', 'ITM002/lk', 3, 4, 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28'),
(10, 3, 'WO001/lk', 'ITC002/lk', 'ITM004/lk', 4, 8, 0, NULL, '2025-04-08 04:05:28', '2025-04-08 04:05:28');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
