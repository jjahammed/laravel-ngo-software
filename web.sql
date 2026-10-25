-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2026 at 07:04 AM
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
-- Database: `web`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_heads`
--

CREATE TABLE `account_heads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('asset','liability','income','expense','equity') NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `level` int(11) NOT NULL DEFAULT 1,
  `is_system` tinyint(4) NOT NULL DEFAULT 0 COMMENT 'System accounts cannot be deleted',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account_heads`
--

INSERT INTO `account_heads` (`id`, `parent_id`, `type`, `code`, `name`, `level`, `is_system`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'asset', '1000', 'সম্পদ (Assets)', 1, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(2, NULL, 'liability', '2000', 'দায় (Liabilities)', 1, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(3, NULL, 'equity', '3000', 'ইকুইটি (Equity)', 1, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(4, NULL, 'income', '4000', 'আয় (Income)', 1, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(5, NULL, 'expense', '5000', 'ব্যয় (Expense)', 1, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(6, 1, 'asset', '1001', 'নগদ টাকা', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(7, 1, 'asset', '1002', 'ব্যাংক ব্যালেন্স', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(8, 1, 'asset', '1003', 'ঋণ বিতরণ (Loan Receivable)', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(9, 1, 'asset', '1004', 'সুদ প্রাপ্য', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(10, 2, 'liability', '2001', 'সদস্যদের সঞ্চয় (Member Savings)', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(11, 2, 'liability', '2002', 'DPS দায়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(12, 2, 'liability', '2003', 'FDR দায়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(13, 3, 'equity', '3001', 'শেয়ার মূলধন', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(14, 3, 'equity', '3002', 'সংরক্ষিত তহবিল', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(15, 4, 'income', '4001', 'ঋণের সুদ আয়', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(16, 4, 'income', '4002', 'প্রসেসিং ফি আয়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(17, 4, 'income', '4003', 'জরিমানা আয়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(18, 4, 'income', '4004', 'অন্যান্য আয়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(19, 5, 'expense', '5001', 'বেতন ও ভাতা', 2, 1, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(20, 5, 'expense', '5002', 'অফিস ভাড়া', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(21, 5, 'expense', '5003', 'সঞ্চয়ের সুদ ব্যয়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07'),
(22, 5, 'expense', '5004', 'অন্যান্য ব্যয়', 2, 0, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:07');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `role_id` int(11) NOT NULL DEFAULT 1,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `photo` varchar(191) DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `token` varchar(191) DEFAULT NULL,
  `verify` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `remember_token` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `role_id`, `branch_id`, `photo`, `password`, `token`, `verify`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Md Abu Sayed', 'info@creativedesign.com.bd', '01876685711', 1, NULL, '1760002392174940349662408843.png', '$2y$10$LGkzoXPdtiZjwzu8oZV8LOKTMHskZwOn9GqAL0EaicQVmMp6b1u3u', NULL, 1, 1, 'Vhd0yt1MlIcgMScvLlaCnbOFaHVo3FqRTnn9PnUBPlReLxf1pwbtEYUEfWRe', '2026-07-27 05:02:38', '2026-05-31 07:26:23'),
(17, 'Md Nayeem', 'nayeem@gmail.com', '01305069550', 1, NULL, NULL, '$2y$10$ejd4SX7w0lJ/esXgrrkfb.LdrepXvugAgo4sKmEeAakV9JCZl470a', NULL, 1, 1, NULL, '2026-05-30 07:23:48', '2026-05-30 07:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `admin_languages`
--

CREATE TABLE `admin_languages` (
  `id` int(11) NOT NULL,
  `is_default` tinyint(4) NOT NULL DEFAULT 0,
  `language` varchar(100) NOT NULL,
  `file` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rtl` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_languages`
--

INSERT INTO `admin_languages` (`id`, `is_default`, `language`, `file`, `name`, `rtl`) VALUES
(1, 1, 'English', '1605077901sgDxsDx1.json', '1605077901sgDxsDx1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attendance_code` varchar(30) DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_date` date NOT NULL,
  `attendance_type` enum('office','field_duty','remote') NOT NULL DEFAULT 'office',
  `status` enum('present','absent','late','half_day','holiday','leave','weekend') NOT NULL DEFAULT 'present',
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `late_minutes` int(11) NOT NULL DEFAULT 0,
  `working_hours` decimal(5,2) NOT NULL DEFAULT 0.00,
  `leave_type` enum('casual','sick','annual','maternity','without_pay') DEFAULT NULL,
  `approved_leave_by` bigint(20) UNSIGNED DEFAULT NULL,
  `location_verified` enum('yes','no') NOT NULL DEFAULT 'no',
  `biometric_verification` tinyint(1) NOT NULL DEFAULT 0,
  `fingerprint_verification` tinyint(1) NOT NULL DEFAULT 0,
  `face_verification` tinyint(1) NOT NULL DEFAULT 0,
  `gps_verification` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `selfie` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `marked_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `attendance_code`, `employee_id`, `attendance_date`, `attendance_type`, `status`, `check_in`, `check_out`, `late_minutes`, `working_hours`, `leave_type`, `approved_leave_by`, `location_verified`, `biometric_verification`, `fingerprint_verification`, `face_verification`, `gps_verification`, `ip_address`, `device_name`, `selfie`, `remarks`, `marked_by`, `created_at`, `updated_at`) VALUES
(1, 'ATT202607220001', 1, '2026-07-22', 'field_duty', 'present', '01:31:00', '13:36:00', 0, 12.08, NULL, NULL, 'no', 0, 0, 0, 1, '103.124.226.133', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko)', 'location_selfies/CNt0SudrNlZ72E4rmcni6bM3bVByoHevfqmSUzSC.jpg', NULL, 1, '2026-07-21 19:31:51', '2026-07-21 19:35:06');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `admin_id`, `action`, `module`, `description`, `ip_address`, `old_values`, `new_values`, `created_at`, `updated_at`) VALUES
(1, 1, 'update', 'Settings', 'Updated NGO settings', '::1', NULL, NULL, '2026-07-11 01:57:23', '2026-07-11 01:57:23'),
(2, 1, 'create', 'HR', 'Added employee: Hasan', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 14:45:56', '2026-07-10 14:45:56'),
(3, 1, 'update', 'HR', 'Updated login credentials for EMP030001', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 14:46:31', '2026-07-10 14:46:31'),
(4, 1, 'update', 'HR', 'Updated login credentials for EMP030001', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 14:49:08', '2026-07-10 14:49:08'),
(5, 1, 'create', 'Task', 'Task TSK202600001 — afmib', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 16:20:53', '2026-07-10 16:20:53'),
(6, 1, 'create', 'FundTransfer', 'Fund transfer ৳500', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 17:01:06', '2026-07-10 17:01:06'),
(7, 1, 'create', 'Voucher', 'Created journal voucher', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 17:03:58', '2026-07-10 17:03:58'),
(8, 1, 'create', 'Complaint', 'Ticket TKT2026000001 — Message Received', '2404:1c40:e2:93e7:1:0:3b28:e22a', NULL, NULL, '2026-07-10 17:05:10', '2026-07-10 17:05:10'),
(9, 1, 'backup', 'Database', 'Manual backup: backup_creativedesignbd_ngo_20260710_231836.sql', '103.124.226.132', NULL, NULL, '2026-07-10 17:18:36', '2026-07-10 17:18:36'),
(10, 1, 'update', 'Settings', 'Updated NGO settings', '103.124.226.132', NULL, NULL, '2026-07-10 17:23:18', '2026-07-10 17:23:18'),
(11, 1, 'status', 'Task', 'Task TSK202600001 → completed', '103.124.226.133', NULL, NULL, '2026-07-15 17:31:52', '2026-07-15 17:31:52'),
(12, 1, 'update', 'HR', 'Updated login credentials for EMP030001', '103.124.226.133', NULL, NULL, '2026-07-21 19:30:31', '2026-07-21 19:30:31'),
(13, 1, 'save', 'HR', 'Attendance saved for 2026-07-22', '103.124.226.133', NULL, NULL, '2026-07-21 19:35:06', '2026-07-21 19:35:06'),
(14, 1, 'create', 'Member', 'Enrolled member: Ritika Khanam (M003000001)', '103.124.226.133', NULL, NULL, '2026-07-21 19:36:56', '2026-07-21 19:36:56'),
(15, 1, 'update', 'Member', 'Updated login credentials for M003000001', '103.124.226.133', NULL, NULL, '2026-07-21 19:37:12', '2026-07-21 19:37:12'),
(16, 1, 'kyc_verify', 'Member', 'KYC verified for: Ritika Khanam', '103.124.226.133', NULL, NULL, '2026-07-21 19:37:20', '2026-07-21 19:37:20'),
(17, 1, 'create', 'FDR', 'Opened FDR FDR003202600001 for: Ritika Khanam', '103.124.226.133', NULL, NULL, '2026-07-21 19:40:38', '2026-07-21 19:40:38'),
(18, 1, 'create', 'Savings', 'Opened savings account for: Ritika Khanam', '103.124.226.133', NULL, NULL, '2026-07-21 19:41:25', '2026-07-21 19:41:25'),
(19, 1, 'deposit', 'Savings', 'Deposit ৳500 for account S003000001', '103.124.226.133', NULL, NULL, '2026-07-21 19:41:36', '2026-07-21 19:41:36'),
(20, 1, 'status', 'StatementRequest', 'Statement STMT202600001 → received', '103.124.226.133', NULL, NULL, '2026-07-21 19:42:32', '2026-07-21 19:42:32'),
(21, 1, 'status', 'StatementRequest', 'Statement STMT202600001 → approved', '103.124.226.133', NULL, NULL, '2026-07-21 19:44:41', '2026-07-21 19:44:41'),
(22, 1, 'create', 'Document', 'Document DOC202600001 for member M003000001', '103.124.226.133', NULL, NULL, '2026-07-21 19:45:46', '2026-07-21 19:45:46'),
(23, 1, 'status', 'Document', 'Document DOC202600001 → verified', '103.124.226.133', NULL, NULL, '2026-07-21 19:45:55', '2026-07-21 19:45:55'),
(24, 1, 'create', 'Complaint', 'Ticket TKT2026000003 — 93r9', '103.124.226.133', NULL, NULL, '2026-07-21 19:47:36', '2026-07-21 19:47:36'),
(25, 1, 'create', 'Complaint', 'Ticket TKT2026000004 — 93r9', '103.124.226.133', NULL, NULL, '2026-07-21 19:47:51', '2026-07-21 19:47:51'),
(26, 1, 'create', 'Loan', 'Loan application LA2026070001 submitted', '103.124.226.133', NULL, NULL, '2026-07-21 19:48:46', '2026-07-21 19:48:46'),
(27, 1, 'verify', 'Loan', 'Verified application LA2026070001', '103.124.226.133', NULL, NULL, '2026-07-21 19:48:57', '2026-07-21 19:48:57'),
(28, 1, 'approve', 'Loan', 'Approved application LA2026070001', '103.124.226.133', NULL, NULL, '2026-07-21 19:49:13', '2026-07-21 19:49:13'),
(29, 1, 'disburse', 'Loan', 'Disbursed loan for application LA2026070001', '103.124.226.133', NULL, NULL, '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(30, 1, 'status', 'StatementRequest', 'Statement STMT202600002 → received', '103.124.226.133', NULL, NULL, '2026-07-21 19:51:38', '2026-07-21 19:51:38'),
(31, 1, 'update', 'Settings', 'Updated NGO settings', '103.239.82.186', NULL, NULL, '2026-07-26 17:15:55', '2026-07-26 17:15:55'),
(32, 1, 'create', 'HR', 'Added employee: Ahsan Habib Nafi', '103.190.204.37', NULL, NULL, '2026-07-26 17:23:12', '2026-07-26 17:23:12'),
(33, 1, 'update', 'HR', 'Updated login credentials for EMP010001', '103.190.204.37', NULL, NULL, '2026-07-26 17:24:16', '2026-07-26 17:24:16'),
(34, 1, 'create', 'Voucher', 'Created journal voucher', '103.185.225.33', NULL, NULL, '2026-07-26 18:32:19', '2026-07-26 18:32:19'),
(35, 1, 'create', 'HR', 'Added employee: Fahad Fahad', '103.185.225.47', NULL, NULL, '2026-07-26 18:46:12', '2026-07-26 18:46:12'),
(36, 1, 'update', 'HR', 'Updated login credentials for EMP030002', '103.185.225.47', NULL, NULL, '2026-07-26 18:46:26', '2026-07-26 18:46:26'),
(37, 1, 'backup', 'Database', 'Manual backup: backup_creativedesignbd_ngo_20260727_095421.sql', '122.152.53.130', NULL, NULL, '2026-07-27 03:54:21', '2026-07-27 03:54:21'),
(38, 1, 'check_in', 'LocationTracking', 'Check-in LOC202607270001 — EMP010001', '122.152.53.128', NULL, NULL, '2026-07-27 03:57:22', '2026-07-27 03:57:22'),
(39, 1, 'create', 'Loan', 'Loan application LA2026070002 submitted', '122.152.53.128', NULL, NULL, '2026-07-27 04:00:16', '2026-07-27 04:00:16'),
(40, 1, 'update', 'Settings', 'Updated NGO settings', '::1', NULL, NULL, '2026-07-27 17:34:17', '2026-07-27 17:34:17'),
(41, 1, 'update', 'Settings', 'Updated NGO settings', '::1', NULL, NULL, '2026-07-27 17:41:51', '2026-07-27 17:41:51'),
(42, 1, 'update', 'Settings', 'Updated NGO settings', '::1', NULL, NULL, '2026-07-27 17:43:21', '2026-07-27 17:43:21'),
(43, 1, 'update', 'Settings', 'Updated NGO settings', '::1', NULL, NULL, '2026-07-27 17:52:28', '2026-07-27 17:52:28'),
(44, 1, 'update', 'Settings', 'Updated NGO settings', '::1', NULL, NULL, '2026-07-27 18:02:33', '2026-07-27 18:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `bank_name` varchar(255) NOT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(50) NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `account_type` enum('current','savings','stdr') NOT NULL DEFAULT 'current',
  `opening_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `current_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `routing_number` varchar(30) DEFAULT NULL,
  `swift_code` varchar(20) DEFAULT NULL,
  `checkbook_leaves` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `manager_name` varchar(255) DEFAULT NULL,
  `max_loan_limit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `max_savings_limit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `code`, `address`, `phone`, `email`, `manager_name`, `max_loan_limit`, `max_savings_limit`, `status`, `created_at`, `updated_at`) VALUES
(1, 'প্রধান কার্যালয়', 'HO', 'ঢাকা, বাংলাদেশ', '02-XXXXXXXX', NULL, 'সুপার অ্যাডমিন', 10000000.00, 50000000.00, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(2, 'ঢাকা শাখা', 'BR001', 'মিরপুর, ঢাকা', '01XXXXXXXXX', NULL, 'শাখা ম্যানেজার ১', 2000000.00, 5000000.00, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(3, 'চট্টগ্রাম শাখা', 'BR002', 'আগ্রাবাদ, চট্টগ্রাম', '01XXXXXXXXX', NULL, 'শাখা ম্যানেজার ২', 1500000.00, 3000000.00, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38');

-- --------------------------------------------------------

--
-- Table structure for table `cash_closes`
--

CREATE TABLE `cash_closes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cash_close_number` varchar(30) NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `closing_date` date NOT NULL,
  `opening_cash_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_cash_received` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_cash_payment` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_cash_collection` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_cash_deposit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_cash_withdrawal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_expenses` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_income` decimal(15,2) NOT NULL DEFAULT 0.00,
  `expected_closing_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `physical_cash_count` decimal(15,2) NOT NULL DEFAULT 0.00,
  `cash_difference` decimal(15,2) NOT NULL DEFAULT 0.00,
  `difference_reason` text DEFAULT NULL,
  `closed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `closing_time` time DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `centers`
--

CREATE TABLE `centers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `field_officer_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Admin ID of the assigned field officer',
  `collection_day` enum('saturday','sunday','monday','tuesday','wednesday','thursday','friday') DEFAULT NULL,
  `collection_time` time DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `centers`
--

INSERT INTO `centers` (`id`, `branch_id`, `name`, `code`, `address`, `field_officer_id`, `collection_day`, `collection_time`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'চট্টগ্রাম', '৪৬৪৬৯৪', NULL, 17, 'monday', '22:21:00', 'active', '2026-07-10 16:22:02', '2026-07-10 16:22:02');

-- --------------------------------------------------------

--
-- Table structure for table `collection_entries`
--

CREATE TABLE `collection_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `collection_sheet_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `savings_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `loan_repayment` decimal(12,2) NOT NULL DEFAULT 0.00,
  `dps_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `penalty` decimal(8,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collection_sheets`
--

CREATE TABLE `collection_sheets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `center_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `collection_date` date NOT NULL,
  `total_savings` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_loan_repayment` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_dps` decimal(15,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `field_officer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('open','submitted','verified') NOT NULL DEFAULT 'open',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collection_sheets`
--

INSERT INTO `collection_sheets` (`id`, `center_id`, `branch_id`, `collection_date`, `total_savings`, `total_loan_repayment`, `total_dps`, `grand_total`, `field_officer_id`, `status`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '2026-07-10', 0.00, 0.00, 0.00, 0.00, 1, 'open', NULL, NULL, '2026-07-10 16:22:13', '2026-07-10 16:22:13'),
(2, 1, 3, '2026-07-22', 0.00, 0.00, 0.00, 0.00, 1, 'open', NULL, NULL, '2026-07-21 19:50:16', '2026-07-21 19:50:16'),
(3, 1, 3, '2026-08-22', 0.00, 0.00, 0.00, 0.00, 1, 'submitted', NULL, NULL, '2026-07-21 19:50:39', '2026-07-21 19:50:49');

-- --------------------------------------------------------

--
-- Table structure for table `database_backups`
--

CREATE TABLE `database_backups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'bytes',
  `type` enum('manual','auto') NOT NULL DEFAULT 'manual',
  `status` enum('success','failed') NOT NULL DEFAULT 'success',
  `error_message` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `database_backups`
--

INSERT INTO `database_backups` (`id`, `filename`, `file_path`, `file_size`, `type`, `status`, `error_message`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'backup_creativedesignbd_ngo_20260710_231836.sql', '/home/creativedesignbd/ngo.creativedesign.com.bd/project/storage/app/backups/backup_creativedesignbd_ngo_20260710_231836.sql', 139787, 'manual', 'success', NULL, 1, '2026-07-10 17:18:36', '2026-07-10 17:18:36'),
(2, 'backup_creativedesignbd_ngo_20260727_095421.sql', '/home/creativedesignbd/ngo.creativedesign.com.bd/project/storage/app/backups/backup_creativedesignbd_ngo_20260727_095421.sql', 168092, 'manual', 'success', NULL, 1, '2026-07-27 03:54:21', '2026-07-27 03:54:21');

-- --------------------------------------------------------

--
-- Table structure for table `dps_accounts`
--

CREATE TABLE `dps_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `scheme_id` bigint(20) UNSIGNED NOT NULL,
  `account_number` varchar(30) NOT NULL,
  `installment_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `installment_frequency` enum('daily','weekly','monthly') NOT NULL DEFAULT 'monthly',
  `duration_months` int(11) NOT NULL,
  `interest_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `start_date` date NOT NULL,
  `maturity_date` date NOT NULL,
  `total_deposited` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_interest` decimal(15,2) NOT NULL DEFAULT 0.00,
  `maturity_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','matured','closed','defaulted') NOT NULL DEFAULT 'active',
  `close_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dps_installments`
--

CREATE TABLE `dps_installments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dps_account_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `installment_no` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `paid_date` date DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `fine` decimal(8,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid','overdue') NOT NULL DEFAULT 'pending',
  `voucher_number` varchar(30) DEFAULT NULL,
  `collected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message_number` varchar(30) DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `email_content` text NOT NULL,
  `sent_date` timestamp NULL DEFAULT NULL,
  `delivery_status` enum('sent','failed','pending','delivered') NOT NULL DEFAULT 'pending',
  `sent_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Links to admins table if staff has system access',
  `employee_id` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('male','female','other') NOT NULL DEFAULT 'male',
  `designation` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `join_date` date NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `login_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `address` text DEFAULT NULL,
  `nid_number` varchar(30) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `basic_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `house_rent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `medical_allowance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transport_allowance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `other_allowance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bank_account` varchar(30) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `status` enum('active','resigned','terminated') NOT NULL DEFAULT 'active',
  `resign_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `branch_id`, `admin_id`, `employee_id`, `name`, `gender`, `designation`, `department`, `join_date`, `phone`, `email`, `password`, `login_enabled`, `address`, `nid_number`, `photo`, `basic_salary`, `house_rent`, `medical_allowance`, `transport_allowance`, `other_allowance`, `bank_account`, `bank_name`, `status`, `resign_date`, `created_at`, `updated_at`, `last_login_at`, `remember_token`) VALUES
(1, 3, NULL, 'EMP030001', 'Hasan', 'male', 'Admin', NULL, '2026-07-10', NULL, NULL, '$2y$10$vmye7v6P0b3AubY1GoRaiOXSLyCcgk/h5raI0wP94fIycT.zKoewi', 1, NULL, NULL, NULL, 2000.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'active', NULL, '2026-07-10 14:45:56', '2026-07-21 19:30:51', '2026-07-21 19:30:51', NULL),
(2, 1, NULL, 'EMP010001', 'Ahsan Habib Nafi', 'male', 'collector', NULL, '2026-07-26', '01919596961', 'mdnafi779@gmail.com', '$2y$10$nrY7uxcUFYdVLtOBq.jdMu7OWGmtdg73AYiDJEvsRnE1nFTDg8lsa', 1, 'Nai', NULL, 'employees/zVMZXkDgok34sF8wqmfMIBArvoGamYxlS1H6eCZS.png', 10000.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'active', NULL, '2026-07-26 17:23:12', '2026-07-26 17:24:34', '2026-07-26 17:24:34', NULL),
(3, 3, NULL, 'EMP030002', 'Fahad Fahad', 'male', 'fgfghfh', NULL, '2026-07-27', NULL, 'fahadkingking017@gmail.com', '$2y$10$vgN0QtVrF6doWIv31mMuM.JCyyUDucxoc5GX6eHJmLkdnX8lHVz7m', 1, NULL, '34534563634634', NULL, 1000.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'active', NULL, '2026-07-26 18:46:12', '2026-07-26 18:46:45', '2026-07-26 18:46:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employee_location_trackings`
--

CREATE TABLE `employee_location_trackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_code` varchar(30) NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tracking_date` date NOT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `gps_accuracy` decimal(8,2) DEFAULT NULL,
  `location_address` text DEFAULT NULL,
  `travel_distance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `travel_duration` int(11) NOT NULL DEFAULT 0 COMMENT 'minutes',
  `device_name` varchar(255) DEFAULT NULL,
  `imei_number` varchar(30) DEFAULT NULL,
  `internet_status` enum('online','offline') NOT NULL DEFAULT 'online',
  `check_in_selfie` varchar(255) DEFAULT NULL,
  `check_out_selfie` varchar(255) DEFAULT NULL,
  `location_verification_status` enum('verified','unverified') NOT NULL DEFAULT 'unverified',
  `live_tracking_status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `battery_percentage` tinyint(4) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_location_trackings`
--

INSERT INTO `employee_location_trackings` (`id`, `location_code`, `employee_id`, `branch_id`, `tracking_date`, `check_in_time`, `check_out_time`, `latitude`, `longitude`, `gps_accuracy`, `location_address`, `travel_distance`, `travel_duration`, `device_name`, `imei_number`, `internet_status`, `check_in_selfie`, `check_out_selfie`, `location_verification_status`, `live_tracking_status`, `battery_percentage`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'LOC202607220001', 1, 3, '2026-07-22', '01:31:51', '01:32:57', 23.2399000, 90.6900000, 50000.00, 'Chandpur Highway, Sholaghar, Khan Bari, Damakergaon, Chandpur Sadar Upazila, Chandpur District, Chattogram Division, 3602, Bangladesh', 0.00, 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko)', NULL, 'online', 'location_selfies/kjmqj7IVKGOUMgnRV9qBTC8HXNvdEzVOnKohodOV.jpg', NULL, 'unverified', 'inactive', 96, NULL, '2026-07-21 19:31:51', '2026-07-21 19:32:57'),
(2, 'LOC202607220002', 1, 3, '2026-07-22', '01:34:04', NULL, 23.2399000, 90.6900000, 50000.00, 'Chandpur Highway, Sholaghar, Khan Bari, Damakergaon, Chandpur Sadar Upazila, Chandpur District, Chattogram Division, 3602, Bangladesh', 0.00, 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko)', NULL, 'online', 'location_selfies/CNt0SudrNlZ72E4rmcni6bM3bVByoHevfqmSUzSC.jpg', NULL, 'unverified', 'active', 96, 'admin', '2026-07-21 19:34:04', '2026-07-21 19:34:04'),
(3, 'LOC202607270001', 2, 3, '2026-07-27', '09:57:22', NULL, 21.5499899, 92.0653564, 20.00, 'Cox\'s Bazar Sadar Upazila, Cox\'s Bazar District, Chattogram Division, 4702, Bangladesh', 0.00, 0, 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/15', NULL, 'online', 'location_selfies/tkBVXk3T2mbzviODBmETQXRYhVzLoGeQdahCAoBt.jpg', NULL, 'unverified', 'active', 7, NULL, '2026-07-27 03:57:22', '2026-07-27 03:57:22');

-- --------------------------------------------------------

--
-- Table structure for table `employee_tasks`
--

CREATE TABLE `employee_tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `task_number` varchar(30) NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `task_priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `task_start_date` date DEFAULT NULL,
  `task_end_date` date DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `task_status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_tasks`
--

INSERT INTO `employee_tasks` (`id`, `task_number`, `employee_id`, `assigned_by`, `title`, `description`, `task_priority`, `task_start_date`, `task_end_date`, `completion_date`, `task_status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'TSK202600001', 1, 1, 'afmib', NULL, 'urgent', '2026-07-10', NULL, '2026-07-16', 'completed', 'করতেছি', '2026-07-10 16:20:53', '2026-07-15 17:31:52');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fdr_accounts`
--

CREATE TABLE `fdr_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `scheme_id` bigint(20) UNSIGNED NOT NULL,
  `account_type` enum('individual','joint') NOT NULL DEFAULT 'individual',
  `account_number` varchar(30) NOT NULL,
  `plan_code` varchar(30) DEFAULT NULL,
  `principal_amount` decimal(15,2) NOT NULL,
  `opening_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `interest_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `duration_months` int(11) NOT NULL,
  `deposit_tenure` enum('3_months','6_months','1_year','2_years','3_years','5_years','custom') NOT NULL DEFAULT '1_year',
  `custom_duration_months` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `maturity_date` date NOT NULL,
  `interest_earned` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_maturity` decimal(15,2) NOT NULL DEFAULT 0.00,
  `auto_renewal` tinyint(1) NOT NULL DEFAULT 0,
  `renewal_option` enum('principal','principal_interest') NOT NULL DEFAULT 'principal',
  `payment_method` enum('cash','bank_transfer','mobile_banking','cheque') NOT NULL DEFAULT 'cash',
  `nominee_name` varchar(255) DEFAULT NULL,
  `nominee_relation` varchar(255) DEFAULT NULL,
  `nominee_dob` date DEFAULT NULL,
  `nominee_id_type` enum('nid','birth_certificate','passport') DEFAULT NULL,
  `nominee_id_number` varchar(50) DEFAULT NULL,
  `nominee_phone` varchar(20) DEFAULT NULL,
  `nominee_address` text DEFAULT NULL,
  `nominee_photo` varchar(255) DEFAULT NULL,
  `nominee_nid_photo` varchar(255) DEFAULT NULL,
  `status` enum('pending','received','active','matured','closed','encashed','renewed') NOT NULL DEFAULT 'pending',
  `close_date` date DEFAULT NULL,
  `closing_reason` text DEFAULT NULL,
  `certificate_number` varchar(30) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fdr_accounts`
--

INSERT INTO `fdr_accounts` (`id`, `member_id`, `branch_id`, `scheme_id`, `account_type`, `account_number`, `plan_code`, `principal_amount`, `opening_balance`, `interest_rate`, `duration_months`, `deposit_tenure`, `custom_duration_months`, `start_date`, `maturity_date`, `interest_earned`, `total_maturity`, `auto_renewal`, `renewal_option`, `payment_method`, `nominee_name`, `nominee_relation`, `nominee_dob`, `nominee_id_type`, `nominee_id_number`, `nominee_phone`, `nominee_address`, `nominee_photo`, `nominee_nid_photo`, `status`, `close_date`, `closing_reason`, `certificate_number`, `remarks`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 7, 'individual', 'FDR003202600001', 'FDR-PLAN-20260001', 7000.00, 7.00, 11.0000, 12, '1_year', NULL, '2026-07-22', '2027-07-22', 770.00, 7770.00, 1, 'principal', 'cash', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'received', NULL, NULL, 'FDR-CERT-20260722014038', NULL, 1, '2026-07-21 19:40:38', '2026-07-21 19:40:38');

-- --------------------------------------------------------

--
-- Table structure for table `follows`
--

CREATE TABLE `follows` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `follower_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `follows`
--

INSERT INTO `follows` (`id`, `admin_id`, `follower_id`) VALUES
(3, 1, 6),
(4, 1, 3),
(5, 1, 7),
(6, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `fonts`
--

CREATE TABLE `fonts` (
  `id` int(11) NOT NULL,
  `is_default` tinyint(4) NOT NULL DEFAULT 0,
  `font_family` varchar(50) DEFAULT NULL,
  `font_value` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `fonts`
--

INSERT INTO `fonts` (`id`, `is_default`, `font_family`, `font_value`) VALUES
(1, 1, 'Roboto', 'Roboto'),
(2, 0, 'Spartan', 'Spartan'),
(3, 0, 'Oxanium', 'Oxanium'),
(4, 0, 'Open Sans', 'Open Sans'),
(5, 0, 'Caladea', 'Caladea'),
(6, 0, 'Montserrat', 'Montserrat'),
(7, 0, 'Trade Winds', 'Trade+Winds'),
(8, 0, 'New Rocker', 'New+Rocker'),
(9, 0, 'Lacquer', 'Lacquer');

-- --------------------------------------------------------

--
-- Table structure for table `fund_transfers`
--

CREATE TABLE `fund_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_branch_id` bigint(20) UNSIGNED NOT NULL,
  `to_branch_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `transfer_date` date NOT NULL,
  `reference_number` varchar(30) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `status` enum('pending','approved','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fund_transfers`
--

INSERT INTO `fund_transfers` (`id`, `from_branch_id`, `to_branch_id`, `amount`, `transfer_date`, `reference_number`, `purpose`, `status`, `created_by`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 500.00, '2026-07-10', 'FT20260710230106', NULL, 'completed', 1, NULL, '2026-07-10 17:01:06', '2026-07-10 17:01:06');

-- --------------------------------------------------------

--
-- Table structure for table `generalsettings`
--

CREATE TABLE `generalsettings` (
  `id` int(11) NOT NULL,
  `logo` varchar(100) NOT NULL,
  `footer_logo` varchar(100) NOT NULL,
  `lazy_baner` text DEFAULT NULL,
  `og_baner` text DEFAULT NULL,
  `social_logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(191) DEFAULT NULL,
  `loader` varchar(100) DEFAULT NULL,
  `is_loader` tinyint(4) NOT NULL DEFAULT 0,
  `admin_loader` varchar(100) DEFAULT NULL,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `editor_publisher` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `executive_editor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `news_editor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme_color` varchar(100) DEFAULT NULL,
  `footer_color` varchar(100) DEFAULT NULL,
  `tawk_to` varchar(100) DEFAULT NULL,
  `is_talkto` tinyint(4) NOT NULL DEFAULT 0,
  `disqus` varchar(100) DEFAULT NULL,
  `is_capcha` tinyint(4) NOT NULL DEFAULT 0,
  `is_notice` int(4) NOT NULL DEFAULT 0,
  `is_live_tv` int(4) NOT NULL DEFAULT 0,
  `is_epaper` tinyint(4) NOT NULL DEFAULT 0,
  `epaper_title` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `epaper_link` varchar(500) DEFAULT NULL,
  `is_disqus` tinyint(4) NOT NULL DEFAULT 0,
  `copyright_text` text DEFAULT NULL,
  `copyright_color` varchar(100) DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `error_photo` varchar(100) DEFAULT NULL,
  `error_title` varchar(191) DEFAULT NULL,
  `error_text` text DEFAULT NULL,
  `driver` varchar(100) DEFAULT NULL,
  `smtp_host` varchar(100) DEFAULT NULL,
  `smtp_port` varchar(100) DEFAULT NULL,
  `email_encryption` varchar(100) DEFAULT NULL,
  `smtp_user` varchar(100) DEFAULT NULL,
  `smtp_pass` varchar(100) DEFAULT NULL,
  `from_email` varchar(100) DEFAULT NULL,
  `from_name` varchar(100) DEFAULT NULL,
  `time_zone` varchar(100) DEFAULT NULL,
  `is_smtp` tinyint(4) NOT NULL DEFAULT 0,
  `is_verification_email` tinyint(4) NOT NULL DEFAULT 0,
  `version` varchar(255) DEFAULT NULL,
  `is_demo_mode` tinyint(1) NOT NULL DEFAULT 0,
  `script_name` varchar(120) DEFAULT NULL,
  `horizontal_adds1` longtext DEFAULT NULL,
  `header1_728` longtext DEFAULT NULL,
  `header2_728` longtext DEFAULT NULL,
  `header3_728` longtext DEFAULT NULL,
  `header4_728` longtext DEFAULT NULL,
  `homepageads1_970` longtext DEFAULT NULL,
  `homepageads2_970` longtext DEFAULT NULL,
  `homepageads3_970` longtext DEFAULT NULL,
  `homepageads4_970` longtext DEFAULT NULL,
  `sidebar_ads` longtext DEFAULT NULL,
  `ad_slots_meta` longtext DEFAULT NULL,
  `live_tv` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `notice_text` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `adsense_code` longtext DEFAULT NULL,
  `search_console` longtext DEFAULT NULL,
  `captcha_site_key` varchar(255) DEFAULT NULL,
  `captcha_secret_key` varchar(255) DEFAULT NULL,
  `facebook_page_link` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_facebook` int(4) NOT NULL DEFAULT 0,
  `is_national` int(4) NOT NULL DEFAULT 0,
  `is_pool_on` int(4) NOT NULL DEFAULT 0,
  `photo_card` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_card_logo` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_card_ads` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gemini_api_key` varchar(255) DEFAULT NULL,
  `prothom_alo_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `prothom_alo_auto_fetch` tinyint(1) NOT NULL DEFAULT 0,
  `prothom_alo_fetch_limit` smallint(5) UNSIGNED NOT NULL DEFAULT 10,
  `prothom_alo_fetch_interval` smallint(5) UNSIGNED NOT NULL DEFAULT 30,
  `prothom_alo_last_run_at` timestamp NULL DEFAULT NULL,
  `gemini_model` varchar(100) NOT NULL DEFAULT 'gemini-2.5-flash',
  `social_posting_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_posting_settings`)),
  `webpush_settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`webpush_settings`))
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `generalsettings`
--

INSERT INTO `generalsettings` (`id`, `logo`, `footer_logo`, `lazy_baner`, `og_baner`, `social_logo`, `favicon`, `loader`, `is_loader`, `admin_loader`, `title`, `email`, `contact_address`, `contact_phone`, `editor_publisher`, `executive_editor`, `news_editor`, `theme_color`, `footer_color`, `tawk_to`, `is_talkto`, `disqus`, `is_capcha`, `is_notice`, `is_live_tv`, `is_epaper`, `epaper_title`, `epaper_link`, `is_disqus`, `copyright_text`, `copyright_color`, `footer_text`, `tags`, `error_photo`, `error_title`, `error_text`, `driver`, `smtp_host`, `smtp_port`, `email_encryption`, `smtp_user`, `smtp_pass`, `from_email`, `from_name`, `time_zone`, `is_smtp`, `is_verification_email`, `version`, `is_demo_mode`, `script_name`, `horizontal_adds1`, `header1_728`, `header2_728`, `header3_728`, `header4_728`, `homepageads1_970`, `homepageads2_970`, `homepageads3_970`, `homepageads4_970`, `sidebar_ads`, `ad_slots_meta`, `live_tv`, `notice_text`, `adsense_code`, `search_console`, `captcha_site_key`, `captcha_secret_key`, `facebook_page_link`, `is_facebook`, `is_national`, `is_pool_on`, `photo_card`, `photo_card_logo`, `photo_card_ads`, `gemini_api_key`, `prothom_alo_category_id`, `prothom_alo_auto_fetch`, `prothom_alo_fetch_limit`, `prothom_alo_fetch_interval`, `prothom_alo_last_run_at`, `gemini_model`, `social_posting_settings`, `webpush_settings`) VALUES
(1, '175982252017371368861726831078logo.png', '175982252517371368721726831092footer-logo.png', '1780727440175982254417371365021726502582655003d27587f.png', '175982267517371368531726830883Screenshot_1.jpg', '1780284603Gemini_Generated_Image_vqswrvqswrvqswrv.png', '17598986671737208445172650264465500358d4d6f.png', '1759667930o6m7b0l6h6pz.gif', 0, '1759667920o6m7b0l6h6pz.gif', 'সংবাদ ৭১', 'info@creativedesign.com.bd', 'হাউজঃ মুন্সি বাড়ি, নয়ার হাট স্কুল সংলগ্ন, বড়বাড়ি, লালমনির হাট।', '০১৮৪৯৮৩২১৭৮', 'মোঃ আব্দুর রশিদ', 'মোঃ নজরুল ইসলাম', 'মোঃ নাইম হোসেন', '#0a4466', '#012e48', '5e37fe76298c395d1ce5e8b1', 0, 'newspaper-7', 0, 1, 1, 1, NULL, 'https://epaper.creativedesign.com.bd/', 0, 'Copyright © 2019. All Rights Reserved By GeniusOcean.com', '#212121', '<font size=\"3\">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmid tempor incididunt ut labore et dolore magna aliqua.</font>', 'sports, national, worlds, usa, popular, politics, election, science, bollywood, hollywood, barcalona, justin, brazil, australia, cricket, football, google, facebook, linkedin, bangladesh', '1579421576banner_error_404.jpg', 'fgf', 'fgh', 'smtp', 'smtp.gmail.com', '587', 'tls', 'creativedesign.com.bd@gmail.com', 'odmk wctn nuuh xhyi', 'creativedesign.com.bd@gmail.com', 'Songbad 71', 'Asia/Dhaka', 1, 0, '3.0', 0, 'Songbad71', '<img alt=\"ad728\" border=\"0\" src=\"https://4.bp.blogspot.com/-0vjyWEgMv-I/V1qVpS7vbRI/AAAAAAAAB70/occVjbuxm14nKSpIOmEWh31q-FhJaXSPwCLcB/s1600/16715760738488333078.gif\" title=\"ad728\">', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"horizontal_adds1\":{\"type\":\"image\",\"link\":\"https:\\/\\/creativedesign.com.bd\\/\",\"image\":\"horizontal_adds1_1780119497.gif\",\"code_enabled\":false,\"image_enabled\":true},\"header1_728\":{\"type\":\"image\",\"link\":\"https:\\/\\/creativedesign.com.bd\\/\",\"image\":\"header1_728_1780119678.png\",\"code_enabled\":false,\"image_enabled\":true},\"header2_728\":{\"type\":\"image\",\"link\":\"https:\\/\\/creativedesign.com.bd\\/\",\"image\":\"header2_728_1780119702.png\",\"code_enabled\":false,\"image_enabled\":true},\"header3_728\":{\"type\":\"image\",\"link\":\"https:\\/\\/creativedesign.com.bd\\/\",\"image\":\"header3_728_1780119702.jpg\",\"code_enabled\":false,\"image_enabled\":true},\"header4_728\":{\"type\":\"image\",\"link\":\"https:\\/\\/creativedesign.com.bd\\/\",\"image\":\"header4_728_1780119702.png\",\"code_enabled\":false,\"image_enabled\":true},\"homepageads1_970\":{\"type\":\"image\",\"link\":null,\"image\":\"homepageads1_970_1780119818.jpg\",\"code_enabled\":false,\"image_enabled\":true},\"homepageads2_970\":{\"type\":\"image\",\"link\":null,\"image\":\"homepageads2_970_1780119818.jpg\",\"code_enabled\":false,\"image_enabled\":true},\"homepageads3_970\":{\"type\":\"image\",\"link\":null,\"image\":\"homepageads3_970_1780119818.gif\",\"code_enabled\":false,\"image_enabled\":true},\"homepageads4_970\":{\"type\":\"image\",\"link\":null,\"image\":\"homepageads4_970_1780119818.gif\",\"code_enabled\":false,\"image_enabled\":true},\"sidebar_ads\":{\"type\":\"image\",\"link\":null,\"image\":\"sidebar_ads_1780119858.gif\",\"code_enabled\":false,\"image_enabled\":true},\"adsense_code\":{\"code_enabled\":true}}', '<iframe width=\"687\" height=\"386\" src=\"https://www.youtube.com/embed/8bV4_ry6m-c\" title=\"রাতের সময় | রাত ৯টা | ২৯ ডিসেম্বর ২০২৫ | Somoy TV Bulletin 9pm | Latest Bangladeshi News\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" referrerpolicy=\"strict-origin-when-cross-origin\" allowfullscreen></iframe>', 'আমাদের ওয়েব সাইটের সার্বিক উন্নয়ন এর কাজ চলছে। কাজ চলাকালীন অবস্থায় , আপনাদের সাময়িকভাবে কিছুটা অসুবিধা হতে পারে এর জন্য আমরা আন্তরিকভাবে দুক্ষিত । আমাদের ওয়েবসাইট উন্নয়নের কাজটি আগামিকাল শেষ হবে। আমাদের সাথে থাকার জন্য ধন্যবাদ।', '<meta name=\"google-site-verification\" content=\"27TFL9sedPA39difsO1J02G4qVJMOtna3LZv_0K4w6A\" />', '<meta name=\"google-site-verification\" content=\"27TFL9sedPA39difsO1J02G4qVJMOtna3LZv_0K4w6A\" />', 'fsasdf', 'fsdgdfgd', 'official.creativedesign', 1, 1, 1, '1762782945bg.png', '1762783604logo (2).png', '1762783698Al-Hera-Add.png', 'AQ.Ab8RN6K2UMElSIMFO-787744554', NULL, 0, 40, 30, '2026-06-02 16:46:01', 'gemini-2.5-flash', '{\"enabled\":false,\"platforms\":{\"facebook\":false,\"instagram\":false,\"linkedin\":false,\"twitter\":false},\"facebook\":{\"page_id\":\"5444444444\",\"access_token\":\"112222222222\",\"graph_version\":\"v21.0\"},\"instagram\":{\"business_account_id\":\"88888888888\",\"access_token\":\"44455555555555\",\"graph_version\":\"v21.0\"},\"linkedin\":{\"access_token\":\"544444444444444\",\"organization_id\":\"544444444444\",\"api_version\":\"202405\"},\"twitter\":{\"bearer_token\":\"12222222222\",\"api_key\":\"45555555555\",\"api_secret\":\"12222222222\",\"access_token\":\"44444444444444\",\"access_token_secret\":\"444445\",\"api_version\":\"2\"},\"queue\":\"default\"}', '{\"enabled\":true,\"vapid_public_key\":\"BILvrUSin2REUaI9wi4V120-eMlE9AEhijurY2x9R4_TepDhmmuwwgU-Rm05DgBWIpPrxPHdCIw_RJ2W4bIztJQ\",\"vapid_private_key\":\"\",\"vapid_subject\":\"http:\\/\\/localhost\",\"notification_title\":\"\\u09ad\\u09be\\u0987\\u09b0\\u09be\\u09b2 \\u09a8\\u09bf\\u0989\\u099c\"}');

-- --------------------------------------------------------

--
-- Table structure for table `internal_notices`
--

CREATE TABLE `internal_notices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notice_number` varchar(30) NOT NULL,
  `individual_number` varchar(6) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `notice_type` enum('general','holiday','meeting','training','emergency','policy','circular','department_notice') NOT NULL DEFAULT 'general',
  `branch_notice` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `notice_date` date NOT NULL,
  `effective_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `applicable_branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `applicable_department` varchar(255) DEFAULT NULL,
  `applicable_employees` text DEFAULT NULL COMMENT 'JSON employee IDs',
  `attachment` varchar(255) DEFAULT NULL,
  `published_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_by` bigint(20) UNSIGNED DEFAULT NULL,
  `notice_status` enum('draft','published','expired','cancelled') NOT NULL DEFAULT 'draft',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` int(11) NOT NULL,
  `is_default` tinyint(4) NOT NULL DEFAULT 0,
  `language` varchar(20) DEFAULT NULL,
  `file` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `rtl` varchar(100) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `is_default`, `language`, `file`, `name`, `rtl`, `status`) VALUES
(2, 1, 'বাংলা', '1766941047xi0AMqqb.json', '1766941047xi0AMqqb', '0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_number` varchar(30) DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type` enum('casual','sick','annual','maternity','paternity','without_pay','other') NOT NULL DEFAULT 'casual',
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `total_days` int(11) NOT NULL DEFAULT 1,
  `applied_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `application_number`, `employee_id`, `leave_type`, `from_date`, `to_date`, `total_days`, `applied_date`, `reason`, `status`, `approved_by`, `approved_at`, `approval_date`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'LV2026070001', 1, 'sick', '2026-07-10', '2026-07-10', 1, '2026-07-10', 'জর', 'rejected', 1, NULL, NULL, NULL, '2026-07-10 15:04:40', '2026-07-10 15:05:17'),
(2, 'LV2026070002', 1, 'annual', '2026-07-10', '2026-07-18', 9, '2026-07-10', 'জ্বর', 'approved', 1, '2026-07-10 17:20:37', '2026-07-10', NULL, '2026-07-10 17:20:05', '2026-07-10 17:20:37');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_application_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `scheme_id` bigint(20) UNSIGNED NOT NULL,
  `loan_number` varchar(30) NOT NULL,
  `principal_amount` decimal(15,2) NOT NULL,
  `interest_rate` decimal(8,4) NOT NULL,
  `interest_method` enum('flat','declining') NOT NULL DEFAULT 'flat',
  `duration_months` int(11) NOT NULL,
  `processing_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_payable` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_paid` decimal(15,2) NOT NULL DEFAULT 0.00,
  `outstanding` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_interest_paid` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_penalty_paid` decimal(15,2) NOT NULL DEFAULT 0.00,
  `disbursement_date` date NOT NULL,
  `first_installment_date` date NOT NULL,
  `last_installment_date` date DEFAULT NULL,
  `disbursement_method` enum('cash','bank','mobile_banking') NOT NULL DEFAULT 'cash',
  `bank_account_no` varchar(255) DEFAULT NULL,
  `status` enum('active','closed','defaulted','written_off') NOT NULL DEFAULT 'active',
  `disbursed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `loan_application_id`, `member_id`, `branch_id`, `scheme_id`, `loan_number`, `principal_amount`, `interest_rate`, `interest_method`, `duration_months`, `processing_fee`, `total_payable`, `total_paid`, `outstanding`, `total_interest_paid`, `total_penalty_paid`, `disbursement_date`, `first_installment_date`, `last_installment_date`, `disbursement_method`, `bank_account_no`, `status`, `disbursed_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, 1, 'LN2026070001', 30000.00, 12.0000, 'flat', 12, 0.00, 33600.00, 0.00, 30000.00, 0.00, 0.00, '2026-07-22', '2026-08-22', NULL, 'cash', NULL, 'active', 1, NULL, '2026-07-21 19:49:36', '2026-07-21 19:49:36');

-- --------------------------------------------------------

--
-- Table structure for table `loan_applications`
--

CREATE TABLE `loan_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `scheme_id` bigint(20) UNSIGNED NOT NULL,
  `application_number` varchar(30) NOT NULL,
  `requested_amount` decimal(15,2) NOT NULL,
  `duration_months` int(11) NOT NULL,
  `purpose` enum('agriculture','business','education','housing','emergency','other') NOT NULL DEFAULT 'other',
  `purpose_details` text DEFAULT NULL,
  `collateral` varchar(255) DEFAULT NULL,
  `collateral_details` text DEFAULT NULL,
  `status` enum('pending','verified','approved','rejected','disbursed','cancelled') NOT NULL DEFAULT 'pending',
  `submitted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `application_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_applications`
--

INSERT INTO `loan_applications` (`id`, `member_id`, `branch_id`, `scheme_id`, `application_number`, `requested_amount`, `duration_months`, `purpose`, `purpose_details`, `collateral`, `collateral_details`, `status`, `submitted_by`, `verified_by`, `approved_by`, `verified_at`, `approved_at`, `rejection_reason`, `remarks`, `application_date`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'LA2026070001', 30000.00, 12, 'agriculture', 'ব্যবসাি', 'মদিদ', NULL, 'disbursed', 1, 1, 1, '2026-07-21 19:48:57', '2026-07-21 19:49:13', NULL, NULL, '2026-07-22', '2026-07-21 19:48:46', '2026-07-21 19:49:36'),
(2, 1, 3, 2, 'LA2026070002', 100000.00, 12, 'business', 'Hdjeueh', 'Jomi', NULL, 'pending', 1, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-27', '2026-07-27 04:00:16', '2026-07-27 04:00:16');

-- --------------------------------------------------------

--
-- Table structure for table `loan_guarantors`
--

CREATE TABLE `loan_guarantors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_application_id` bigint(20) UNSIGNED NOT NULL,
  `guarantor_member_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'If guarantor is also a member',
  `name` varchar(255) NOT NULL,
  `nid_number` varchar(30) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `relation` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `nid_photo_front` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_guarantors`
--

INSERT INTO `loan_guarantors` (`id`, `loan_application_id`, `guarantor_member_id`, `name`, `nid_number`, `phone`, `address`, `relation`, `photo`, `nid_photo_front`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'হিাসার', NULL, NULL, NULL, 'ভাই', NULL, NULL, '2026-07-21 19:48:46', '2026-07-21 19:48:46'),
(2, 2, NULL, 'Bdgh', 'Bfhf56792', '01i2u26363', NULL, 'Jsjdt', NULL, NULL, '2026-07-27 04:00:16', '2026-07-27 04:00:16');

-- --------------------------------------------------------

--
-- Table structure for table `loan_penalties`
--

CREATE TABLE `loan_penalties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `loan_schedule_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `days_overdue` int(11) NOT NULL,
  `penalty_amount` decimal(12,2) NOT NULL,
  `status` enum('pending','paid','waived') NOT NULL DEFAULT 'pending',
  `generated_date` date NOT NULL,
  `paid_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_repayments`
--

CREATE TABLE `loan_repayments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `loan_schedule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `principal_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `interest_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `penalty_paid` decimal(8,2) NOT NULL DEFAULT 0.00,
  `total_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `outstanding_after` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_date` date NOT NULL,
  `voucher_number` varchar(30) DEFAULT NULL,
  `payment_method` enum('cash','bank','mobile_banking') NOT NULL DEFAULT 'cash',
  `collected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_schedules`
--

CREATE TABLE `loan_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `loan_id` bigint(20) UNSIGNED NOT NULL,
  `installment_no` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `principal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `interest` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','partial','paid','overdue') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loan_schedules`
--

INSERT INTO `loan_schedules` (`id`, `loan_id`, `installment_no`, `due_date`, `principal`, `interest`, `total_due`, `paid_amount`, `balance`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-08-22', 2500.00, 300.00, 2800.00, 0.00, 27500.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(2, 1, 2, '2026-09-22', 2500.00, 300.00, 2800.00, 0.00, 25000.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(3, 1, 3, '2026-10-22', 2500.00, 300.00, 2800.00, 0.00, 22500.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(4, 1, 4, '2026-11-22', 2500.00, 300.00, 2800.00, 0.00, 20000.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(5, 1, 5, '2026-12-22', 2500.00, 300.00, 2800.00, 0.00, 17500.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(6, 1, 6, '2027-01-22', 2500.00, 300.00, 2800.00, 0.00, 15000.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(7, 1, 7, '2027-02-22', 2500.00, 300.00, 2800.00, 0.00, 12500.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(8, 1, 8, '2027-03-22', 2500.00, 300.00, 2800.00, 0.00, 10000.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(9, 1, 9, '2027-04-22', 2500.00, 300.00, 2800.00, 0.00, 7500.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(10, 1, 10, '2027-05-22', 2500.00, 300.00, 2800.00, 0.00, 5000.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(11, 1, 11, '2027-06-22', 2500.00, 300.00, 2800.00, 0.00, 2500.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36'),
(12, 1, 12, '2027-07-22', 2500.00, 300.00, 2800.00, 0.00, 0.00, 'pending', '2026-07-21 19:49:36', '2026-07-21 19:49:36');

-- --------------------------------------------------------

--
-- Table structure for table `login_histories`
--

CREATE TABLE `login_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `status` enum('success','failed','logout') NOT NULL DEFAULT 'success',
  `login_at` timestamp NULL DEFAULT NULL,
  `logout_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_histories`
--

INSERT INTO `login_histories` (`id`, `admin_id`, `user_name`, `ip_address`, `device_name`, `browser`, `status`, `login_at`, `logout_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-10 21:43:05', NULL, '2026-07-10 21:43:05', '2026-07-10 21:43:05'),
(2, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-10 21:43:05', NULL, '2026-07-10 21:43:05', '2026-07-10 21:43:05'),
(3, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-10 21:46:14', NULL, '2026-07-10 21:46:14', '2026-07-10 21:46:14'),
(4, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-10 21:46:14', NULL, '2026-07-10 21:46:14', '2026-07-10 21:46:14'),
(5, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-11 01:13:41', NULL, '2026-07-11 01:13:41', '2026-07-11 01:13:41'),
(6, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-11 01:13:41', NULL, '2026-07-11 01:13:41', '2026-07-11 01:13:41'),
(7, 1, 'Md Abu Sayed', '2404:1c40:e2:93e7:1:0:3b28:e22a', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-10 13:38:36', NULL, '2026-07-10 13:38:36', '2026-07-10 13:38:36'),
(8, 1, 'Md Abu Sayed', '2404:1c40:e2:93e7:1:0:3b28:e22a', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-10 13:38:36', NULL, '2026-07-10 13:38:36', '2026-07-10 13:38:36'),
(9, 1, 'Md Abu Sayed', '103.25.249.251', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-10 13:41:20', NULL, '2026-07-10 13:41:20', '2026-07-10 13:41:20'),
(10, 1, 'Md Abu Sayed', '103.25.249.251', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-10 13:41:20', NULL, '2026-07-10 13:41:20', '2026-07-10 13:41:20'),
(11, 1, 'Md Abu Sayed', '103.73.46.169', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-14 17:45:33', NULL, '2026-07-14 17:45:33', '2026-07-14 17:45:33'),
(12, 1, 'Md Abu Sayed', '103.73.46.169', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-14 17:45:33', NULL, '2026-07-14 17:45:33', '2026-07-14 17:45:33'),
(13, 1, 'Md Abu Sayed', '103.73.46.164', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-15 06:13:07', NULL, '2026-07-15 06:13:07', '2026-07-15 06:13:07'),
(14, 1, 'Md Abu Sayed', '103.73.46.164', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-15 06:13:07', NULL, '2026-07-15 06:13:07', '2026-07-15 06:13:07'),
(15, 1, 'Md Abu Sayed', '103.124.226.133', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-15 17:29:12', NULL, '2026-07-15 17:29:12', '2026-07-15 17:29:12'),
(16, 1, 'Md Abu Sayed', '103.124.226.133', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-15 17:29:12', NULL, '2026-07-15 17:29:12', '2026-07-15 17:29:12'),
(17, 1, 'Md Abu Sayed', '2404:1c40:d2:9c23:1:0:62ee:cf92', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-18 03:28:43', NULL, '2026-07-18 03:28:43', '2026-07-18 03:28:43'),
(18, 1, 'Md Abu Sayed', '2404:1c40:d2:9c23:1:0:62ee:cf92', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-18 03:28:43', NULL, '2026-07-18 03:28:43', '2026-07-18 03:28:43'),
(19, 1, 'Md Abu Sayed', '103.124.226.133', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-21 19:27:43', NULL, '2026-07-21 19:27:43', '2026-07-21 19:27:43'),
(20, 1, 'Md Abu Sayed', '103.124.226.133', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-21 19:27:43', NULL, '2026-07-21 19:27:43', '2026-07-21 19:27:43'),
(21, 1, 'Md Abu Sayed', '103.124.226.133', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-22 05:04:16', NULL, '2026-07-22 05:04:16', '2026-07-22 05:04:16'),
(22, 1, 'Md Abu Sayed', '103.124.226.133', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-22 05:04:16', NULL, '2026-07-22 05:04:16', '2026-07-22 05:04:16'),
(23, 1, 'Md Abu Sayed', '2001:1a10:18c4:1301:d2b7:e7ea:d9dd:cf31', 'Mozilla/5.0 (Linux; Android 16; SM-A075F Build/BP4A.251205.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.124 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'Mozilla/5.0 (Linux; Android 16; SM-A075F Build/BP4A.251205.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.124 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'success', '2026-07-26 15:41:55', NULL, '2026-07-26 15:41:55', '2026-07-26 15:41:55'),
(24, 1, 'Md Abu Sayed', '2001:1a10:18c4:1301:d2b7:e7ea:d9dd:cf31', 'Mozilla/5.0 (Linux; Android 16; SM-A075F Build/BP4A.251205.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.124 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'Mozilla/5.0 (Linux; Android 16; SM-A075F Build/BP4A.251205.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.124 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'success', '2026-07-26 15:41:55', NULL, '2026-07-26 15:41:55', '2026-07-26 15:41:55'),
(25, 1, 'Md Abu Sayed', '103.239.83.111', 'Mozilla/5.0 (Linux; Android 16; V2333 Build/BP2A.250605.031.A3_CS; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'Mozilla/5.0 (Linux; Android 16; V2333 Build/BP2A.250605.031.A3_CS; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'success', '2026-07-26 16:05:52', NULL, '2026-07-26 16:05:52', '2026-07-26 16:05:52'),
(26, 1, 'Md Abu Sayed', '103.239.83.111', 'Mozilla/5.0 (Linux; Android 16; V2333 Build/BP2A.250605.031.A3_CS; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'Mozilla/5.0 (Linux; Android 16; V2333 Build/BP2A.250605.031.A3_CS; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'success', '2026-07-26 16:05:52', NULL, '2026-07-26 16:05:52', '2026-07-26 16:05:52'),
(27, 1, 'Md Abu Sayed', '103.73.46.108', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 16:06:57', NULL, '2026-07-26 16:06:57', '2026-07-26 16:06:57'),
(28, 1, 'Md Abu Sayed', '103.73.46.108', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 16:06:57', NULL, '2026-07-26 16:06:57', '2026-07-26 16:06:57'),
(29, 1, 'Md Abu Sayed', '103.190.204.39', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'success', '2026-07-26 17:00:53', NULL, '2026-07-26 17:00:53', '2026-07-26 17:00:53'),
(30, 1, 'Md Abu Sayed', '103.190.204.39', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/571.0.0.41.92;]', 'success', '2026-07-26 17:00:53', NULL, '2026-07-26 17:00:53', '2026-07-26 17:00:53'),
(31, 1, 'Md Abu Sayed', '103.190.204.39', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36', 'success', '2026-07-26 17:02:17', NULL, '2026-07-26 17:02:17', '2026-07-26 17:02:17'),
(32, 1, 'Md Abu Sayed', '103.190.204.39', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 17; Pixel 8 Build/CP2A.260705.006; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36', 'success', '2026-07-26 17:02:17', NULL, '2026-07-26 17:02:17', '2026-07-26 17:02:17'),
(33, 1, 'Md Abu Sayed', '103.185.225.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:09:04', NULL, '2026-07-26 17:09:04', '2026-07-26 17:09:04'),
(34, 1, 'Md Abu Sayed', '103.185.225.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:09:04', NULL, '2026-07-26 17:09:04', '2026-07-26 17:09:04'),
(35, 1, 'Md Abu Sayed', '103.239.82.186', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:14:30', NULL, '2026-07-26 17:14:30', '2026-07-26 17:14:30'),
(36, 1, 'Md Abu Sayed', '103.239.82.186', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:14:30', NULL, '2026-07-26 17:14:30', '2026-07-26 17:14:30'),
(37, 1, 'Md Abu Sayed', '103.190.204.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:15:05', NULL, '2026-07-26 17:15:05', '2026-07-26 17:15:05'),
(38, 1, 'Md Abu Sayed', '103.190.204.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:15:05', NULL, '2026-07-26 17:15:05', '2026-07-26 17:15:05'),
(39, 1, 'Md Abu Sayed', '103.190.204.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:25:44', NULL, '2026-07-26 17:25:44', '2026-07-26 17:25:44'),
(40, 1, 'Md Abu Sayed', '103.190.204.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-26 17:25:44', NULL, '2026-07-26 17:25:44', '2026-07-26 17:25:44'),
(41, 1, 'Md Abu Sayed', '2400:c600:5354:ac9e::1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-26 17:26:31', NULL, '2026-07-26 17:26:31', '2026-07-26 17:26:31'),
(42, 1, 'Md Abu Sayed', '2400:c600:5354:ac9e::1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-26 17:26:31', NULL, '2026-07-26 17:26:31', '2026-07-26 17:26:31'),
(43, 1, 'Md Abu Sayed', '103.138.250.11', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-26 17:49:06', NULL, '2026-07-26 17:49:06', '2026-07-26 17:49:06'),
(44, 1, 'Md Abu Sayed', '103.138.250.11', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-26 17:49:06', NULL, '2026-07-26 17:49:06', '2026-07-26 17:49:06'),
(45, 1, 'Md Abu Sayed', '103.100.234.223', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/150.0.7871.113 Mobile/15E148 Safari/604.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/150.0.7871.113 Mobile/15E148 Safari/604.1', 'success', '2026-07-26 19:35:51', NULL, '2026-07-26 19:35:51', '2026-07-26 19:35:51'),
(46, 1, 'Md Abu Sayed', '103.100.234.223', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/150.0.7871.113 Mobile/15E148 Safari/604.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/150.0.7871.113 Mobile/15E148 Safari/604.1', 'success', '2026-07-26 19:35:51', NULL, '2026-07-26 19:35:51', '2026-07-26 19:35:51'),
(47, NULL, 'info@creativedesign.com.bd', '114.130.168.29', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'failed', '2026-07-26 20:34:14', NULL, '2026-07-26 20:34:14', '2026-07-26 20:34:14'),
(48, NULL, 'info@creativedesign.com.bd', '114.130.168.29', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'failed', '2026-07-26 20:34:15', NULL, '2026-07-26 20:34:15', '2026-07-26 20:34:15'),
(49, 1, 'Md Abu Sayed', '114.130.168.29', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-26 20:34:42', NULL, '2026-07-26 20:34:42', '2026-07-26 20:34:42'),
(50, 1, 'Md Abu Sayed', '114.130.168.29', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-26 20:34:42', NULL, '2026-07-26 20:34:42', '2026-07-26 20:34:42'),
(51, 1, 'Md Abu Sayed', '103.239.82.179', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-27 02:35:48', NULL, '2026-07-27 02:35:48', '2026-07-27 02:35:48'),
(52, 1, 'Md Abu Sayed', '103.239.82.179', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', 'success', '2026-07-27 02:35:48', NULL, '2026-07-27 02:35:48', '2026-07-27 02:35:48'),
(53, 1, 'Md Abu Sayed', '122.152.53.130', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-27 03:51:25', NULL, '2026-07-27 03:51:25', '2026-07-27 03:51:25'),
(54, 1, 'Md Abu Sayed', '122.152.53.130', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-27 03:51:25', NULL, '2026-07-27 03:51:25', '2026-07-27 03:51:25'),
(55, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-27 17:26:37', NULL, '2026-07-27 17:26:37', '2026-07-27 17:26:37'),
(56, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-27 17:26:37', NULL, '2026-07-27 17:26:37', '2026-07-27 17:26:37'),
(57, 1, 'Md Abu Sayed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'success', '2026-07-27 18:02:11', NULL, '2026-07-27 18:02:11', '2026-07-27 18:02:11');

-- --------------------------------------------------------

--
-- Table structure for table `logos`
--

CREATE TABLE `logos` (
  `id` int(11) NOT NULL,
  `language_id` int(11) NOT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `account_number` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `mother_name` varchar(255) DEFAULT NULL,
  `spouse_name` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') NOT NULL DEFAULT 'male',
  `nid_number` varchar(30) DEFAULT NULL,
  `nid_photo_front` varchar(255) DEFAULT NULL,
  `nid_photo_back` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `village` varchar(255) DEFAULT NULL,
  `union_name` varchar(255) DEFAULT NULL,
  `upazila` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `phone2` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `login_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `occupation` enum('farmer','business','service','housewife','other') NOT NULL DEFAULT 'other',
  `monthly_income` decimal(12,2) NOT NULL DEFAULT 0.00,
  `join_date` date NOT NULL,
  `kyc_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `kyc_verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `kyc_verified_at` timestamp NULL DEFAULT NULL,
  `total_shares` int(11) NOT NULL DEFAULT 0,
  `share_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `branch_id`, `account_number`, `name`, `father_name`, `mother_name`, `spouse_name`, `date_of_birth`, `gender`, `nid_number`, `nid_photo_front`, `nid_photo_back`, `photo`, `address`, `village`, `union_name`, `upazila`, `district`, `phone`, `phone2`, `email`, `password`, `login_enabled`, `occupation`, `monthly_income`, `join_date`, `kyc_status`, `kyc_verified_by`, `kyc_verified_at`, `total_shares`, `share_amount`, `status`, `remarks`, `created_at`, `updated_at`, `last_login_at`, `remember_token`) VALUES
(1, 3, 'M003000001', 'Ritika Khanam', NULL, NULL, NULL, NULL, 'male', NULL, NULL, NULL, 'members/HWduETZykZJFrwbkVIp1KG9HxDltYc5rWRymnzEB.png', NULL, NULL, NULL, NULL, NULL, '018729363', NULL, 'ritikakhanam2@gmail.com', '$2y$10$V9SWKqnaqDSCpoQU9ixNBOsYvMK2PIIz.0TWkEb6eme0/Pl3h9gSK', 1, 'farmer', 6000.00, '2026-07-22', 'verified', 1, '2026-07-21 19:37:20', 0, 0.00, 'active', NULL, '2026-07-21 19:36:56', '2026-07-21 19:45:10', '2026-07-21 19:39:01', '7soh3j9M7hnt24tvUQBxHq4QLlqlnuDIMixgB6kezTR6JdTI0Ig7D1rvLC51');

-- --------------------------------------------------------

--
-- Table structure for table `member_documents`
--

CREATE TABLE `member_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `document_number` varchar(30) NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `document_type` varchar(255) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified','rejected','archived','returned','transferred') NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_date` date DEFAULT NULL,
  `courier_ref` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `member_documents`
--

INSERT INTO `member_documents` (`id`, `document_number`, `member_id`, `branch_id`, `document_type`, `file_path`, `status`, `verified_by`, `verified_date`, `courier_ref`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'DOC202600001', 1, 3, 'NID', 'member_documents/1J5ZicK6CjmusdZFwL5BvV6UYJ5Q7HqMktLHoFpy.png', 'verified', 1, '2026-07-23', NULL, NULL, '2026-07-21 19:45:46', '2026-07-21 19:45:55');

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
(1, '2026_05_29_000001_add_gemini_settings_to_generalsettings_table', 1),
(2, '2026_05_29_000002_add_prothom_alo_auto_fetch_to_generalsettings_table', 2),
(3, '2026_05_29_000004_add_gemini_model_to_generalsettings_table', 3),
(4, '2026_05_29_000005_add_ad_slots_meta_to_generalsettings_table', 4),
(5, '2026_05_30_000001_add_contact_fields_to_generalsettings_table', 5),
(6, '2026_05_30_000002_fix_contact_fields_charset_on_generalsettings_table', 6),
(7, '2026_05_30_000003_add_editorial_fields_to_generalsettings_table', 7),
(8, '2026_05_30_000004_fix_facebook_page_link_charset_on_generalsettings_table', 8),
(9, '2026_05_30_000005_add_prothom_alo_fetch_interval_to_generalsettings_table', 9),
(10, '2026_05_30_000006_create_jobs_table', 10),
(11, '2026_05_30_000007_add_social_posting_settings_to_generalsettings_table', 11),
(12, '2026_05_30_000008_create_post_traffic_stats_table', 12),
(13, '2026_05_30_000009_add_epaper_settings_to_generalsettings_table', 13),
(14, '2026_05_30_193145_create_push_subscriptions_table', 14),
(15, '2026_05_30_193200_create_push_subscribers_table', 15),
(16, '2026_05_30_000010_add_webpush_settings_to_generalsettings_table', 16),
(17, '2026_05_31_000001_add_script_name_to_generalsettings_table', 17),
(18, '2026_05_29_000011_add_is_demo_mode_to_generalsettings_table', 18),
(19, '2014_10_12_000000_create_users_table', 19),
(20, '2019_08_19_000000_create_failed_jobs_table', 19),
(21, '2026_07_09_000001_create_ngo_core_tables', 19),
(22, '2026_07_09_000002_create_member_tables', 19),
(23, '2026_07_09_000003_create_savings_tables', 19),
(24, '2026_07_09_000004_create_loan_tables', 19),
(25, '2026_07_09_000005_create_accounting_tables', 19),
(26, '2026_07_09_000006_create_collection_hr_tables', 19),
(27, '2026_07_09_000007_create_communication_security_tables', 19),
(28, '2026_07_09_000008_update_fdr_accounts_table', 20),
(29, '2026_07_09_000009_create_extended_ngo_modules', 21),
(30, '2026_07_09_000010_fix_attendance_leave_enums', 22),
(31, '2026_07_09_000011_add_google_map_key_to_settings', 23),
(32, '2026_07_09_000012_add_auth_to_members_employees', 24),
(33, '2026_07_26_000100_add_favicon_to_ngo_settings', 25);

-- --------------------------------------------------------

--
-- Table structure for table `ngo_settings`
--

CREATE TABLE `ngo_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `org_name` varchar(255) DEFAULT NULL,
  `org_short_name` varchar(50) DEFAULT NULL,
  `currency_symbol` varchar(10) NOT NULL DEFAULT '৳',
  `currency_code` varchar(10) NOT NULL DEFAULT 'BDT',
  `timezone` varchar(50) NOT NULL DEFAULT 'Asia/Dhaka',
  `financial_year_start` varchar(10) NOT NULL DEFAULT '01-01',
  `financial_year_end` varchar(10) NOT NULL DEFAULT '12-31',
  `reg_number` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `sms_api_key` varchar(255) DEFAULT NULL,
  `sms_api_url` varchar(255) DEFAULT NULL,
  `sms_sender_id` varchar(50) DEFAULT NULL,
  `sms_enabled` tinyint(4) NOT NULL DEFAULT 0,
  `google_map_api_key` varchar(255) DEFAULT NULL,
  `live_tracking_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `auto_logout_minutes` int(11) NOT NULL DEFAULT 30,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ngo_settings`
--

INSERT INTO `ngo_settings` (`id`, `org_name`, `org_short_name`, `currency_symbol`, `currency_code`, `timezone`, `financial_year_start`, `financial_year_end`, `reg_number`, `address`, `phone`, `email`, `logo`, `favicon`, `sms_api_key`, `sms_api_url`, `sms_sender_id`, `sms_enabled`, `google_map_api_key`, `live_tracking_enabled`, `auto_logout_minutes`, `created_at`, `updated_at`) VALUES
(1, 'বাংলাদেশ সমাজকল্যাণ সমিতি', 'BSS', '৳', 'BDT', 'Asia/Dhaka', '01-01', '12-31', '544588745454', NULL, '01775457008', 'info@creativedesign.com.bd', 'assets/images/ngo/logo_1785128553_6a66e6699256c.png', 'assets/images/ngo/favicon_1785127948_6a66e40c04f65.png', NULL, NULL, NULL, 0, NULL, 1, 30, '2026-07-10 18:33:07', '2026-07-27 18:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `nominees`
--

CREATE TABLE `nominees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `relation` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `nid_number` varchar(30) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `share_percent` decimal(5,2) NOT NULL DEFAULT 100.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nominees`
--

INSERT INTO `nominees` (`id`, `member_id`, `name`, `relation`, `date_of_birth`, `nid_number`, `phone`, `address`, `photo`, `share_percent`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 'admin', NULL, NULL, NULL, NULL, NULL, 100.00, '2026-07-21 19:36:56', '2026-07-21 19:36:56');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `language_id` int(11) NOT NULL,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slug` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf32 COLLATE utf32_general_ci DEFAULT NULL,
  `placement` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `wbsite_right_column` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `language_id`, `title`, `slug`, `description`, `placement`, `status`, `wbsite_right_column`) VALUES
(17, 2, 'ট্রমাস অ্যান্ড কন্ডিশন', 'ট্রমাস-অ্য', '<div class=\"header\" style=\"color: rgb(0, 0, 0); padding: 16px 0px; font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 16px;\"><div class=\"container\" style=\"position: relative; width: 1024px; max-width: 1024px; margin: 0px auto;\"><p class=\"title\" style=\"font-size: 24px; line-height: 24px; font-weight: 700; margin: 0px;\">Terms and Conditions for Creative Design</p></div></div><div class=\"translations-content-container\" style=\"padding-top: 8px; border-top: 1px solid rgb(238, 238, 238); color: rgb(0, 0, 0); font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 16px;\"><div class=\"container\" style=\"position: relative; width: 1024px; max-width: 1024px; margin: 0px auto;\"><div class=\"tab-content translations-content-item en visible\" id=\"en\"><p>The words whose initial letters are capitalized have meanings defined under the following conditions. The following definitions shall have the same meaning regardless of whether they appear in singular or in plural.</p><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Definitions</h3><p>For the purposes of these Terms and Conditions:</p><ul><li><p><strong>Affiliate</strong> means an entity that controls, is controlled by, or is under common control with a party, where \"control\" means ownership of 50% or more of the shares, equity interest or other securities entitled to vote for election of directors or other managing authority.</p></li><li><p><strong>Country</strong> refers to: Bangladesh</p></li><li><p><strong>Company</strong> (referred to as either \"the Company\", \"We\", \"Us\" or \"Our\" in these Terms and Conditions) refers to Creative Design .</p></li><li><p><strong>Device</strong> means any device that can access the Service such as a computer, a cell phone or a digital tablet.</p></li><li><p><strong>Service</strong> refers to the Website.</p></li><li><p><strong>Terms and Conditions</strong> (also referred to as \"Terms\") means these Terms and Conditions, including any documents expressly incorporated by reference, which govern Your access to and use of the Service and form the entire agreement between You and the Company regarding the Service. These Terms and Conditions have been created with the help of the <a href=\"https://www.termsfeed.com/terms-conditions-generator/\" target=\"_blank\" style=\"cursor: pointer; color: rgb(0, 0, 0);\">Terms and Conditions Generator</a>.</p></li><li><p><strong>Third-Party Social Media Service</strong> means any services or content (including data, information, products or services) provided by a third party that is displayed, included, made available, or linked to through the Service.</p></li><li><p><strong>Website</strong> refers to Creative Design , accessible from <a href=\"https://creativedesign.com.bd/\" rel=\"external nofollow noopener\" target=\"_blank\" style=\"text-decoration: underline; cursor: pointer; color: rgb(4, 82, 165);\">https://creativedesign.com.bd</a></p></li><li><p><strong>You</strong> means the individual accessing or using the Service, or the company, or other legal entity on behalf of which such individual is accessing or using the Service, as applicable.</p></li></ul><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Acknowledgment</h2><p>These are the Terms and Conditions governing the use of this Service and the agreement between You and the Company. These Terms and Conditions set out the rights and obligations of all users regarding the use of the Service.</p><p>Your access to and use of the Service is conditioned on Your acceptance of and compliance with these Terms and Conditions. These Terms and Conditions apply to all visitors, users and others who access or use the Service.</p><p>By accessing or using the Service You agree to be bound by these Terms and Conditions. If You disagree with any part of these Terms and Conditions then You may not access the Service.</p><p>You represent that you are over the age of 18. The Company does not permit those under 18 to use the Service.</p><p>Your access to and use of the Service is also subject to Our Privacy Policy, which describes how We collect, use, and disclose personal information. Please read Our Privacy Policy carefully before using Our Service.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Links to Other Websites</h2><p>Our Service may contain links to third-party websites or services that are not owned or controlled by the Company.</p><p>The Company has no control over, and assumes no responsibility for, the content, privacy policies, or practices of any third-party websites or services. You further acknowledge and agree that the Company shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with the use of or reliance on any such content, goods or services available on or through any such websites or services.</p><p>We strongly advise You to read the terms and conditions and privacy policies of any third-party websites or services that You visit.</p><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Links from a Third-Party Social Media Service</h3><p>The Service may display, include, make available, or link to content or services provided by a Third-Party Social Media Service. A Third-Party Social Media Service is not owned or controlled by the Company, and the Company does not endorse or assume responsibility for any Third-Party Social Media Service.</p><p>You acknowledge and agree that the Company shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with Your access to or use of any Third-Party Social Media Service, including any content, goods, or services made available through them. Your use of any Third-Party Social Media Service is governed by that Third-Party Social Media Service\'s terms and privacy policies.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Termination</h2><p>We may terminate or suspend Your access immediately, without prior notice or liability, for any reason whatsoever, including without limitation if You breach these Terms and Conditions.</p><p>Upon termination, Your right to use the Service will cease immediately.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Limitation of Liability</h2><p>Notwithstanding any damages that You might incur, the entire liability of the Company and any of its suppliers under any provision of these Terms and Your exclusive remedy for all of the foregoing shall be limited to the amount actually paid by You through the Service or 100 USD if You haven\'t purchased anything through the Service.</p><p>To the maximum extent permitted by applicable law, in no event shall the Company or its suppliers be liable for any special, incidental, indirect, or consequential damages whatsoever (including, but not limited to, damages for loss of profits, loss of data or other information, for business interruption, for personal injury, loss of privacy arising out of or in any way related to the use of or inability to use the Service, third-party software and/or third-party hardware used with the Service, or otherwise in connection with any provision of these Terms), even if the Company or any supplier has been advised of the possibility of such damages and even if the remedy fails of its essential purpose.</p><p>Some states do not allow the exclusion of implied warranties or limitation of liability for incidental or consequential damages, which means that some of the above limitations may not apply. In these states, each party\'s liability will be limited to the greatest extent permitted by law.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">\"AS IS\" and \"AS AVAILABLE\" Disclaimer</h2><p>The Service is provided to You \"AS IS\" and \"AS AVAILABLE\" and with all faults and defects without warranty of any kind. To the maximum extent permitted under applicable law, the Company, on its own behalf and on behalf of its Affiliates and its and their respective licensors and service providers, expressly disclaims all warranties, whether express, implied, statutory or otherwise, with respect to the Service, including all implied warranties of merchantability, fitness for a particular purpose, title and non-infringement, and warranties that may arise out of course of dealing, course of performance, usage or trade practice. Without limitation to the foregoing, the Company provides no warranty or undertaking, and makes no representation of any kind that the Service will meet Your requirements, achieve any intended results, be compatible or work with any other software, applications, systems or services, operate without interruption, meet any performance or reliability standards or be error free or that any errors or defects can or will be corrected.</p><p>Without limiting the foregoing, neither the Company nor any of the company\'s provider makes any representation or warranty of any kind, express or implied: (i) as to the operation or availability of the Service, or the information, content, and materials or products included thereon; (ii) that the Service will be uninterrupted or error-free; (iii) as to the accuracy, reliability, or currency of any information or content provided through the Service; or (iv) that the Service, its servers, the content, or e-mails sent from or on behalf of the Company are free of viruses, scripts, trojan horses, worms, malware, timebombs or other harmful components.</p><p>Some jurisdictions do not allow the exclusion of certain types of warranties or limitations on applicable statutory rights of a consumer, so some or all of the above exclusions and limitations may not apply to You. But in such a case the exclusions and limitations set forth in this section shall be applied to the greatest extent enforceable under applicable law.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Governing Law</h2><p>The laws of the Country, excluding its conflicts of law rules, shall govern these Terms and Your use of the Service. Your use of the Application may also be subject to other local, state, national, or international laws.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Disputes Resolution</h2><p>If You have any concern or dispute about the Service, You agree to first try to resolve the dispute informally by contacting the Company.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">For European Union (EU) Users</h2><p>If You are a European Union consumer, you will benefit from any mandatory provisions of the law of the country in which You are resident.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">United States Legal Compliance</h2><p>You represent and warrant that (i) You are not located in a country that is subject to the United States government embargo, or that has been designated by the United States government as a \"terrorist supporting\" country, and (ii) You are not listed on any United States government list of prohibited or restricted parties.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Severability and Waiver</h2><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Severability</h3><p>If any provision of these Terms is held to be unenforceable or invalid, such provision will be changed and interpreted to accomplish the objectives of such provision to the greatest extent possible under applicable law and the remaining provisions will continue in full force and effect.</p><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Waiver</h3><p>Except as provided herein, the failure to exercise a right or to require performance of an obligation under these Terms shall not affect a party\'s ability to exercise such right or require such performance at any time thereafter nor shall the waiver of a breach constitute a waiver of any subsequent breach.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Translation Interpretation</h2><p>These Terms and Conditions may have been translated if We have made them available to You on our Service. You agree that the original English text shall prevail in the case of a dispute.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Changes to These Terms and Conditions</h2><p>We reserve the right, at Our sole discretion, to modify or replace these Terms at any time. If a revision is material We will make reasonable efforts to provide at least 30 days\' notice prior to any new terms taking effect. What constitutes a material change will be determined at Our sole discretion.</p><p>By continuing to access or use Our Service after those revisions become effective, You agree to be bound by the revised terms. If You do not agree to the new terms, in whole or in part, please stop using the Service.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Contact Us</h2><p>If you have any questions about these Terms and Conditions, You can contact us:</p><ul><li>By email: info@creativeesign.com.bd</li></ul></div></div></div><div class=\"footer\" style=\"border-top: 1px solid rgb(238, 238, 238); margin: 32px 0px 0px; padding: 16px 0px; color: rgb(0, 0, 0); font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 16px;\"><div class=\"container\" style=\"position: relative; width: 1024px; max-width: 1024px; margin: 0px auto;\"><p>Generated using <a href=\"https://www.termsfeed.com/privacy-policy-generator/\" target=\"_blank\" style=\"cursor: pointer; color: rgb(0, 0, 0);\">TermsFeed Privacy Policy Generator</a></p></div></div>', 'footer', 1, 1),
(18, 2, 'প্রাইভেসি অ্যান্ড পলিসি', 'privacy', '<div class=\"header\" style=\"color: rgb(0, 0, 0); padding: 16px 0px; font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 16px;\"><div class=\"container\" style=\"position: relative; width: 1024px; max-width: 1024px; margin: 0px auto;\"><p class=\"title\" style=\"font-size: 24px; line-height: 24px; font-weight: 700; margin: 0px;\">Privacy and Policy for Creative Design</p></div></div><div class=\"translations-content-container\" style=\"padding-top: 8px; border-top: 1px solid rgb(238, 238, 238); color: rgb(0, 0, 0); font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 16px; background-color: rgb(255, 255, 255);\"><div class=\"container\" style=\"position: relative; width: 1024px; max-width: 1024px; margin: 0px auto;\"><div class=\"tab-content translations-content-item en visible\" id=\"en\"><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Interpretation and Definitions</h2><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Interpretation</h3><p>The words whose initial letters are capitalized have meanings defined under the following conditions. The following definitions shall have the same meaning regardless of whether they appear in singular or in plural.</p><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Definitions</h3><p>For the purposes of these Terms and Conditions:</p><ul><li><p><strong>Affiliate</strong> means an entity that controls, is controlled by, or is under common control with a party, where \"control\" means ownership of 50% or more of the shares, equity interest or other securities entitled to vote for election of directors or other managing authority.</p></li><li><p><strong>Country</strong> refers to: Bangladesh</p></li><li><p><strong>Company</strong> (referred to as either \"the Company\", \"We\", \"Us\" or \"Our\" in these Terms and Conditions) refers to Creative Design .</p></li><li><p><strong>Device</strong> means any device that can access the Service such as a computer, a cell phone or a digital tablet.</p></li><li><p><strong>Service</strong> refers to the Website.</p></li><li><p><strong>Terms and Conditions</strong> (also referred to as \"Terms\") means these Terms and Conditions, including any documents expressly incorporated by reference, which govern Your access to and use of the Service and form the entire agreement between You and the Company regarding the Service. These Terms and Conditions have been created with the help of the <a href=\"https://www.termsfeed.com/terms-conditions-generator/\" target=\"_blank\" style=\"cursor: pointer; color: rgb(0, 0, 0);\">Terms and Conditions Generator</a>.</p></li><li><p><strong>Third-Party Social Media Service</strong> means any services or content (including data, information, products or services) provided by a third party that is displayed, included, made available, or linked to through the Service.</p></li><li><p><strong>Website</strong> refers to Creative Design , accessible from <a href=\"https://creativedesign.com.bd/\" rel=\"external nofollow noopener\" target=\"_blank\" style=\"text-decoration: underline; cursor: pointer; color: rgb(4, 82, 165);\">https://creativedesign.com.bd</a></p></li><li><p><strong>You</strong> means the individual accessing or using the Service, or the company, or other legal entity on behalf of which such individual is accessing or using the Service, as applicable.</p></li></ul><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Acknowledgment</h2><p>These are the Terms and Conditions governing the use of this Service and the agreement between You and the Company. These Terms and Conditions set out the rights and obligations of all users regarding the use of the Service.</p><p>Your access to and use of the Service is conditioned on Your acceptance of and compliance with these Terms and Conditions. These Terms and Conditions apply to all visitors, users and others who access or use the Service.</p><p>By accessing or using the Service You agree to be bound by these Terms and Conditions. If You disagree with any part of these Terms and Conditions then You may not access the Service.</p><p>You represent that you are over the age of 18. The Company does not permit those under 18 to use the Service.</p><p>Your access to and use of the Service is also subject to Our Privacy Policy, which describes how We collect, use, and disclose personal information. Please read Our Privacy Policy carefully before using Our Service.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Links to Other Websites</h2><p>Our Service may contain links to third-party websites or services that are not owned or controlled by the Company.</p><p>The Company has no control over, and assumes no responsibility for, the content, privacy policies, or practices of any third-party websites or services. You further acknowledge and agree that the Company shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with the use of or reliance on any such content, goods or services available on or through any such websites or services.</p><p>We strongly advise You to read the terms and conditions and privacy policies of any third-party websites or services that You visit.</p><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Links from a Third-Party Social Media Service</h3><p>The Service may display, include, make available, or link to content or services provided by a Third-Party Social Media Service. A Third-Party Social Media Service is not owned or controlled by the Company, and the Company does not endorse or assume responsibility for any Third-Party Social Media Service.</p><p>You acknowledge and agree that the Company shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with Your access to or use of any Third-Party Social Media Service, including any content, goods, or services made available through them. Your use of any Third-Party Social Media Service is governed by that Third-Party Social Media Service\'s terms and privacy policies.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Termination</h2><p>We may terminate or suspend Your access immediately, without prior notice or liability, for any reason whatsoever, including without limitation if You breach these Terms and Conditions.</p><p>Upon termination, Your right to use the Service will cease immediately.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Limitation of Liability</h2><p>Notwithstanding any damages that You might incur, the entire liability of the Company and any of its suppliers under any provision of these Terms and Your exclusive remedy for all of the foregoing shall be limited to the amount actually paid by You through the Service or 100 USD if You haven\'t purchased anything through the Service.</p><p>To the maximum extent permitted by applicable law, in no event shall the Company or its suppliers be liable for any special, incidental, indirect, or consequential damages whatsoever (including, but not limited to, damages for loss of profits, loss of data or other information, for business interruption, for personal injury, loss of privacy arising out of or in any way related to the use of or inability to use the Service, third-party software and/or third-party hardware used with the Service, or otherwise in connection with any provision of these Terms), even if the Company or any supplier has been advised of the possibility of such damages and even if the remedy fails of its essential purpose.</p><p>Some states do not allow the exclusion of implied warranties or limitation of liability for incidental or consequential damages, which means that some of the above limitations may not apply. In these states, each party\'s liability will be limited to the greatest extent permitted by law.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">\"AS IS\" and \"AS AVAILABLE\" Disclaimer</h2><p>The Service is provided to You \"AS IS\" and \"AS AVAILABLE\" and with all faults and defects without warranty of any kind. To the maximum extent permitted under applicable law, the Company, on its own behalf and on behalf of its Affiliates and its and their respective licensors and service providers, expressly disclaims all warranties, whether express, implied, statutory or otherwise, with respect to the Service, including all implied warranties of merchantability, fitness for a particular purpose, title and non-infringement, and warranties that may arise out of course of dealing, course of performance, usage or trade practice. Without limitation to the foregoing, the Company provides no warranty or undertaking, and makes no representation of any kind that the Service will meet Your requirements, achieve any intended results, be compatible or work with any other software, applications, systems or services, operate without interruption, meet any performance or reliability standards or be error free or that any errors or defects can or will be corrected.</p><p>Without limiting the foregoing, neither the Company nor any of the company\'s provider makes any representation or warranty of any kind, express or implied: (i) as to the operation or availability of the Service, or the information, content, and materials or products included thereon; (ii) that the Service will be uninterrupted or error-free; (iii) as to the accuracy, reliability, or currency of any information or content provided through the Service; or (iv) that the Service, its servers, the content, or e-mails sent from or on behalf of the Company are free of viruses, scripts, trojan horses, worms, malware, timebombs or other harmful components.</p><p>Some jurisdictions do not allow the exclusion of certain types of warranties or limitations on applicable statutory rights of a consumer, so some or all of the above exclusions and limitations may not apply to You. But in such a case the exclusions and limitations set forth in this section shall be applied to the greatest extent enforceable under applicable law.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Governing Law</h2><p>The laws of the Country, excluding its conflicts of law rules, shall govern these Terms and Your use of the Service. Your use of the Application may also be subject to other local, state, national, or international laws.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Disputes Resolution</h2><p>If You have any concern or dispute about the Service, You agree to first try to resolve the dispute informally by contacting the Company.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">For European Union (EU) Users</h2><p>If You are a European Union consumer, you will benefit from any mandatory provisions of the law of the country in which You are resident.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">United States Legal Compliance</h2><p>You represent and warrant that (i) You are not located in a country that is subject to the United States government embargo, or that has been designated by the United States government as a \"terrorist supporting\" country, and (ii) You are not listed on any United States government list of prohibited or restricted parties.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Severability and Waiver</h2><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Severability</h3><p>If any provision of these Terms is held to be unenforceable or invalid, such provision will be changed and interpreted to accomplish the objectives of such provision to the greatest extent possible under applicable law and the remaining provisions will continue in full force and effect.</p><h3 style=\"font-size: 24px; line-height: 36px; font-weight: 700;\">Waiver</h3><p>Except as provided herein, the failure to exercise a right or to require performance of an obligation under these Terms shall not affect a party\'s ability to exercise such right or require such performance at any time thereafter nor shall the waiver of a breach constitute a waiver of any subsequent breach.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Translation Interpretation</h2><p>These Terms and Conditions may have been translated if We have made them available to You on our Service. You agree that the original English text shall prevail in the case of a dispute.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Changes to These Terms and Conditions</h2><p>We reserve the right, at Our sole discretion, to modify or replace these Terms at any time. If a revision is material We will make reasonable efforts to provide at least 30 days\' notice prior to any new terms taking effect. What constitutes a material change will be determined at Our sole discretion.</p><p>By continuing to access or use Our Service after those revisions become effective, You agree to be bound by the revised terms. If You do not agree to the new terms, in whole or in part, please stop using the Service.</p><h2 style=\"font-weight: 700; font-size: 32px; line-height: 48px;\">Contact Us</h2><p>If you have any questions about these Terms and Conditions, You can contact us:</p><ul><li>By email: info@creativeesign.com.bd</li></ul></div></div></div><div class=\"footer\" style=\"border-top: 1px solid rgb(238, 238, 238); margin: 32px 0px 0px; padding: 16px 0px; color: rgb(0, 0, 0); font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-size: 16px; background-color: rgb(255, 255, 255);\"><div class=\"container\" style=\"position: relative; width: 1024px; max-width: 1024px; margin: 0px auto;\"><p>Generated using <a href=\"https://www.termsfeed.com/privacy-policy-generator/\" target=\"_blank\" style=\"cursor: pointer; color: rgb(0, 0, 0);\">TermsFeed Privacy Policy Generator</a></p></div></div>', 'footer', 1, 1),
(19, 2, 'আমাদের সম্পর্কে', 'আমাদের-সম্পর্কে', 'about', 'footer', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `group` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(191) DEFAULT NULL,
  `section` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `section`) VALUES
(1, 'admin', '[\"menu_builder\",\"pages\",\"categories\",\"add_post\",\"add_gallery\",\"posts\",\"schedule_post\",\"drafts\",\"rss_feeds\",\"polls\",\"widgets\",\"create_ads\",\"newsLetter\",\"contact_messages\",\"languages\",\"general_settings\",\"social_settings\",\"seo_tools\",\"emails_settings\",\"role_management\",\"font_option\",\"user_management\",\"cache_management\",\"administration_management\"]');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary_sheets`
--

CREATE TABLE `salary_sheets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `month_year` varchar(10) NOT NULL COMMENT 'YYYY-MM format',
  `total_payable` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_paid` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('draft','approved','paid') NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_sheets`
--

INSERT INTO `salary_sheets` (`id`, `branch_id`, `month_year`, `total_payable`, `total_paid`, `status`, `created_by`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, NULL, '2026-07', 0.00, 0.00, 'draft', 1, NULL, '2026-07-10 16:19:57', '2026-07-10 16:19:57');

-- --------------------------------------------------------

--
-- Table structure for table `salary_sheet_items`
--

CREATE TABLE `salary_sheet_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salary_sheet_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `working_days` int(11) NOT NULL DEFAULT 0,
  `present_days` int(11) NOT NULL DEFAULT 0,
  `basic` decimal(12,2) NOT NULL DEFAULT 0.00,
  `house_rent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `medical` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transport` decimal(10,2) NOT NULL DEFAULT 0.00,
  `other_allowance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gross_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `loan_deduction` decimal(10,2) NOT NULL DEFAULT 0.00,
  `other_deduction` decimal(10,2) NOT NULL DEFAULT 0.00,
  `net_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `paid_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_sheet_items`
--

INSERT INTO `salary_sheet_items` (`id`, `salary_sheet_id`, `employee_id`, `working_days`, `present_days`, `basic`, `house_rent`, `medical`, `transport`, `other_allowance`, `gross_salary`, `loan_deduction`, `other_deduction`, `net_salary`, `status`, `paid_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 31, 0, 2000.00, 0.00, 0.00, 0.00, 0.00, 2000.00, 0.00, 0.00, 0.00, 'unpaid', NULL, '2026-07-10 16:19:57', '2026-07-10 16:19:57');

-- --------------------------------------------------------

--
-- Table structure for table `savings_accounts`
--

CREATE TABLE `savings_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `scheme_id` bigint(20) UNSIGNED DEFAULT NULL,
  `account_number` varchar(30) NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `interest_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `open_date` date NOT NULL,
  `status` enum('active','closed','frozen') NOT NULL DEFAULT 'active',
  `close_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `savings_accounts`
--

INSERT INTO `savings_accounts` (`id`, `member_id`, `branch_id`, `scheme_id`, `account_number`, `balance`, `interest_rate`, `open_date`, `status`, `close_date`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, 'S003000001', 500.00, 5.0000, '2026-07-22', 'active', NULL, NULL, '2026-07-21 19:41:25', '2026-07-21 19:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `savings_transactions`
--

CREATE TABLE `savings_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `savings_account_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('deposit','withdrawal','interest','transfer_in','transfer_out') NOT NULL DEFAULT 'deposit',
  `amount` decimal(15,2) NOT NULL,
  `balance_after` decimal(15,2) NOT NULL DEFAULT 0.00,
  `voucher_number` varchar(30) DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `collected_by` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Field officer who collected',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `savings_transactions`
--

INSERT INTO `savings_transactions` (`id`, `savings_account_id`, `member_id`, `branch_id`, `type`, `amount`, `balance_after`, `voucher_number`, `transaction_date`, `collected_by`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, 'deposit', 500.00, 500.00, 'DEP20260722014136', '2026-07-22', 1, 1, NULL, '2026-07-21 19:41:36', '2026-07-21 19:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `schemes`
--

CREATE TABLE `schemes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('loan','dps','fdr','savings') NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(30) NOT NULL,
  `interest_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `interest_method` enum('flat','declining') NOT NULL DEFAULT 'flat' COMMENT 'For loans',
  `duration_months` int(11) DEFAULT NULL COMMENT 'For DPS / FDR / Loan',
  `min_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `max_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `processing_fee_percent` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `late_fee_percent` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schemes`
--

INSERT INTO `schemes` (`id`, `type`, `name`, `code`, `interest_rate`, `interest_method`, `duration_months`, `min_amount`, `max_amount`, `processing_fee_percent`, `late_fee_percent`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'loan', 'সাধারণ ঋণ (৬ মাস)', 'LOAN-6M', 12.0000, 'flat', 6, 5000.00, 100000.00, 1.0000, 2.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(2, 'loan', 'সাধারণ ঋণ (১ বছর)', 'LOAN-12M', 12.0000, 'flat', 12, 10000.00, 500000.00, 1.0000, 2.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(3, 'loan', 'ক্ষুদ্র ব্যবসা ঋণ', 'LOAN-BIZ', 10.0000, 'declining', 24, 50000.00, 2000000.00, 1.5000, 2.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(4, 'loan', 'কৃষি ঋণ', 'LOAN-AGR', 8.0000, 'flat', 12, 5000.00, 200000.00, 0.5000, 1.5000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(5, 'dps', 'DPS ৩ বছর', 'DPS-3Y', 10.0000, 'flat', 36, 500.00, 50000.00, 0.0000, 0.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(6, 'dps', 'DPS ৫ বছর', 'DPS-5Y', 12.0000, 'flat', 60, 500.00, 50000.00, 0.0000, 0.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(7, 'fdr', 'FDR ১ বছর', 'FDR-1Y', 11.0000, 'flat', 12, 50000.00, 10000000.00, 0.0000, 0.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(8, 'fdr', 'FDR ২ বছর', 'FDR-2Y', 12.5000, 'flat', 24, 100000.00, 10000000.00, 0.0000, 0.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38'),
(9, 'savings', 'সাধারণ সঞ্চয়', 'SAV-GEN', 5.0000, 'flat', NULL, 0.00, 0.00, 0.0000, 0.0000, NULL, 'active', '2026-07-10 18:33:07', '2026-07-10 18:33:38');

-- --------------------------------------------------------

--
-- Table structure for table `seotools`
--

CREATE TABLE `seotools` (
  `id` int(11) NOT NULL,
  `google_analytics` varchar(100) DEFAULT NULL,
  `meta_keys` text DEFAULT NULL,
  `meta_description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `seotools`
--

INSERT INTO `seotools` (`id`, `google_analytics`, `meta_keys`, `meta_description`) VALUES
(1, '<meta name=\"google-site-verification\" content=\"27TFL9sedPA39difsO1J02G4qVJMOtna3LZv_0K4w6A\" />', 'newspaper,laravel bangla news protal,bangla laaravel theme', 'This is a Lravel Bangla News Papaer Source code.');

-- --------------------------------------------------------

--
-- Table structure for table `share_transactions`
--

CREATE TABLE `share_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('buy','sell','dividend') NOT NULL DEFAULT 'buy',
  `shares` int(11) NOT NULL DEFAULT 0,
  `amount_per_share` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `voucher_number` varchar(30) DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sitemaps`
--

CREATE TABLE `sitemaps` (
  `id` int(11) NOT NULL,
  `sitemap_url` varchar(255) DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `auto_update` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sms_logs`
--

CREATE TABLE `sms_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message_number` varchar(30) DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `type` enum('deposit','withdrawal','loan_disbursement','installment_reminder','installment_paid','general','otp') NOT NULL DEFAULT 'general',
  `status` enum('sent','failed','pending') NOT NULL DEFAULT 'pending',
  `provider_response` varchar(255) DEFAULT NULL,
  `gateway_response` text DEFAULT NULL,
  `sent_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `socialsettings`
--

CREATE TABLE `socialsettings` (
  `id` int(11) NOT NULL,
  `fclient_id` varchar(100) DEFAULT NULL,
  `fclient_secret` varchar(100) DEFAULT NULL,
  `fredirect` varchar(100) DEFAULT NULL,
  `gclient_id` varchar(100) DEFAULT NULL,
  `gclient_secret` varchar(100) DEFAULT NULL,
  `gredirect` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `socialsettings`
--

INSERT INTO `socialsettings` (`id`, `fclient_id`, `fclient_secret`, `fredirect`, `gclient_id`, `gclient_secret`, `gredirect`) VALUES
(1, '1576640346795900', 'ebcdaa2a847428152e8f254ea9f95bab', 'https://localhost/auth/facebook/callback', 'trttytyryt', 'yGBWmUpPtn5yWhDAsXnswEX3', 'http://localhost/auth/google/callback');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `link` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `name`, `link`, `icon`) VALUES
(7, 'facebook', 'https://creativedesign.com.bd', 'fab fa-facebook-f'),
(8, 'twitter', 'https://creativedesign.com.bd', 'fab fa-twitter'),
(9, 'linkedin', 'https://creativedesign.com.bd', 'fab fa-linkedin-in'),
(10, 'youtube', 'https://creativedesign.com.bd', 'fab fa-youtube');

-- --------------------------------------------------------

--
-- Table structure for table `social_providers`
--

CREATE TABLE `social_providers` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `provider_id` varchar(191) NOT NULL,
  `provider` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `statement_requests`
--

CREATE TABLE `statement_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `statement_number` varchar(30) NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `statement_type` enum('savings','loan','dps','fdr','share') NOT NULL DEFAULT 'savings',
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('request','received','approved','rejected','cancelled','complete') NOT NULL DEFAULT 'request',
  `remarks` text DEFAULT NULL,
  `processed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statement_requests`
--

INSERT INTO `statement_requests` (`id`, `statement_number`, `member_id`, `branch_id`, `statement_type`, `from_date`, `to_date`, `cost`, `status`, `remarks`, `processed_by`, `created_at`, `updated_at`) VALUES
(1, 'STMT202600001', 1, 3, 'savings', '2026-07-01', '2026-07-22', 0.00, 'approved', NULL, 1, '2026-07-21 19:42:15', '2026-07-21 19:44:41'),
(2, 'STMT202600002', 1, 3, 'loan', '2026-07-01', '2026-07-22', 0.00, 'received', NULL, 1, '2026-07-21 19:51:20', '2026-07-21 19:51:38');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`) VALUES
(16, 'mma.rifat66@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_number` varchar(30) NOT NULL,
  `individual_number` varchar(20) DEFAULT NULL,
  `member_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `complaint_category` varchar(255) DEFAULT NULL,
  `complaint_type` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('low','medium','high','emergency') NOT NULL DEFAULT 'medium',
  `complaint_date` date NOT NULL,
  `assigned_officer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expected_resolution_date` date DEFAULT NULL,
  `actual_resolution_date` date DEFAULT NULL,
  `resolution_details` text DEFAULT NULL,
  `supporting_document` varchar(255) DEFAULT NULL,
  `customer_feedback` text DEFAULT NULL,
  `customer_rating` tinyint(4) DEFAULT NULL,
  `ticket_status` enum('open','pending','under_investigation','in_progress','resolved','closed','rejected') NOT NULL DEFAULT 'open',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `ticket_number`, `individual_number`, `member_id`, `customer_name`, `mobile_number`, `branch_id`, `complaint_category`, `complaint_type`, `subject`, `description`, `priority`, `complaint_date`, `assigned_officer_id`, `expected_resolution_date`, `actual_resolution_date`, `resolution_details`, `supporting_document`, `customer_feedback`, `customer_rating`, `ticket_status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'TKT2026000001', '548812', NULL, 'admib', '018978896', 3, NULL, NULL, 'Message Received', NULL, 'emergency', '2026-07-10', NULL, '2026-07-11', NULL, NULL, NULL, NULL, NULL, 'open', NULL, '2026-07-10 17:05:10', '2026-07-10 17:05:10'),
(2, 'TKT2026000002', '336228', 1, 'Ritika Khanam', '018729363', 3, 'kdfi', NULL, 'anurok', 'fjsfiliq', 'emergency', '2026-07-22', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'open', NULL, '2026-07-21 19:46:34', '2026-07-21 19:46:34'),
(3, 'TKT2026000003', '613349', 1, 'asdkfidpl', '030309w1', 3, 'alsdfi', 'aksfi', '93r9', NULL, 'emergency', '2026-07-22', 1, NULL, NULL, NULL, NULL, NULL, NULL, 'open', NULL, '2026-07-21 19:47:36', '2026-07-21 19:47:36'),
(4, 'TKT2026000004', '842733', 1, 'asdkfidpl', '030309w1', 3, 'alsdfi', 'aksfi', '93r9', 'alfdio;', 'emergency', '2026-07-22', 1, NULL, NULL, NULL, NULL, NULL, NULL, 'open', NULL, '2026-07-21 19:47:51', '2026-07-21 19:47:51');

-- --------------------------------------------------------

--
-- Table structure for table `system_notifications`
--

CREATE TABLE `system_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'NULL = broadcast to all',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','success','danger') NOT NULL DEFAULT 'info',
  `icon` varchar(50) DEFAULT NULL,
  `is_read` tinyint(4) NOT NULL DEFAULT 0,
  `action_url` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `photo` varchar(191) DEFAULT NULL,
  `zip` varchar(191) DEFAULT NULL,
  `city` varchar(191) DEFAULT NULL,
  `address` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `fax` varchar(191) DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(191) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_provider` tinyint(10) NOT NULL DEFAULT 0,
  `status` tinyint(10) NOT NULL DEFAULT 0,
  `verification_link` text DEFAULT NULL,
  `email_verified` enum('Yes','No') NOT NULL DEFAULT 'No',
  `affilate_code` text DEFAULT NULL,
  `referral_id` tinyint(1) NOT NULL DEFAULT 0,
  `verified` tinyint(4) NOT NULL DEFAULT 0,
  `details` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `photo`, `zip`, `city`, `address`, `phone`, `fax`, `email`, `password`, `remember_token`, `is_provider`, `status`, `verification_link`, `email_verified`, `affilate_code`, `referral_id`, `verified`, `details`, `created_at`, `updated_at`, `designation`) VALUES
(115, 'মোঃ নজরুল ইসলাম', NULL, '176009402317372987031726676068FMS-Abdal-exported.jpg', NULL, NULL, NULL, '01775457008', NULL, 'creativedesign.com.bd@gmail.com', '$2y$10$fgUjJ/aONPvYuNL2SE9HKOKrIowx3MwpH6EgqXbDjCJluMxbJYH0C', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-06 12:43:12', '2026-05-31 07:13:21', 'সম্পাদক ও প্রকাশক'),
(116, 'মোঃ নাইম হোসেন', NULL, '176009412117372989521726676270images (1).jpeg', NULL, NULL, NULL, '01915711407', NULL, 'vorarkhontho444@gmail.com', '$2y$10$qA3Oz/3rQpZ.wUmi1c56ke7ToHu2007CBUdZdWWvhGqP2zrirEKWe', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-10 05:01:39', '2025-10-10 05:02:01', 'বার্তা সম্পাদক'),
(117, 'মোঃ জুবায়ের ইসলাম', NULL, '17600941671737298847172667620635868.jpg', NULL, NULL, NULL, '01775457009', NULL, 'info@uittiedu.com', '$2y$10$XQqFUvrNvw0J3HJrdGYhzul4ID7lIFNSHdohaOjX3UzsK2OtJ5xi6', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-10 05:02:47', '2025-10-10 05:02:55', 'এডিটর'),
(118, 'মোঃ কাদের মোল্লা', NULL, '176009423617372989241726676149images.jpeg', NULL, NULL, NULL, '01782295952', NULL, 'vorarkhontiho@gmail.com', '$2y$10$ph7GZd2D49qbPVfHCxWryuNhqOqlef8Jr1MlKfiGY/pWWRKYlztDq', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-10 05:03:56', '2025-10-10 05:04:08', 'নির্বাহী সম্পাদক'),
(119, 'মোঃ খালেদ ইসলাম', NULL, '176009431617372990221726676354PUST_200139.jpg', NULL, NULL, NULL, '01782295951', NULL, 'vorarkhonthrrro@gmail.com', '$2y$10$EpXnMChAp6he18BmeL3mTeD/tgTH3XhTUtAGDoiG6H9aegZyZGsb2', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-10 05:05:16', '2025-10-10 05:05:24', 'সিনিয়র রিপোর্টার'),
(120, 'মোঃ শামিম হোসেন', NULL, '176009438317372990951726676457Md. Shamsul Arefin.jpg', NULL, NULL, NULL, '01327949945', NULL, 'info@ummahislamicinstitute.xyz', '$2y$10$rQ/hanTlXBQRu6jQPcyJg.z0DG.PiSpP/fNiJqrVK2tyksiazgzra', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-10 05:06:15', '2026-02-08 09:18:41', 'রংপুর প্রতিনিধি'),
(121, 'মোঃ রাকিবুল ইসলাম', NULL, '176009443117372991721726676905ra.jpg', NULL, NULL, NULL, '01327949943', NULL, 'mdabusayed7575bd@gmail.com', '$2y$10$oiO1MHidVxR3pMn62.ojjOXySUAcQ0a1CFnyhYcMYq1Tp6.Zr4T7O', NULL, 0, 0, NULL, 'Yes', NULL, 0, 1, NULL, '2025-10-10 05:07:11', '2026-05-30 10:09:06', 'ভোলা প্রতিনিধি');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('debit','credit','journal','contra') NOT NULL,
  `voucher_number` varchar(30) NOT NULL,
  `voucher_date` date NOT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` text DEFAULT NULL,
  `status` enum('draft','posted','cancelled') NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `branch_id`, `type`, `voucher_number`, `voucher_date`, `total_amount`, `narration`, `status`, `created_by`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'journal', 'JO2026070001', '2026-07-10', 1000.00, NULL, 'posted', 1, 1, '2026-07-10 17:03:58', '2026-07-10 17:03:58', '2026-07-10 17:03:58'),
(2, NULL, 'journal', 'JO2026070002', '2026-07-27', 0.00, NULL, 'posted', 1, 1, '2026-07-26 18:32:19', '2026-07-26 18:32:19', '2026-07-26 18:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `voucher_items`
--

CREATE TABLE `voucher_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `voucher_id` bigint(20) UNSIGNED NOT NULL,
  `account_head_id` bigint(20) UNSIGNED NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `voucher_items`
--

INSERT INTO `voucher_items` (`id`, `voucher_id`, `account_head_id`, `debit`, `credit`, `narration`, `created_at`, `updated_at`) VALUES
(1, 1, 20, 500.00, 1000.00, NULL, '2026-07-10 17:03:58', '2026-07-10 17:03:58'),
(2, 1, 4, 500.00, 0.00, NULL, '2026-07-10 17:03:58', '2026-07-10 17:03:58'),
(3, 2, 19, 0.00, 0.00, NULL, '2026-07-26 18:32:19', '2026-07-26 18:32:19'),
(4, 2, 7, 0.00, 0.00, NULL, '2026-07-26 18:32:19', '2026-07-26 18:32:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_heads`
--
ALTER TABLE `account_heads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_heads_code_unique` (`code`),
  ADD KEY `account_heads_parent_id_index` (`parent_id`),
  ADD KEY `account_heads_type_index` (`type`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_languages`
--
ALTER TABLE `admin_languages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_employee_id_attendance_date_unique` (`employee_id`,`attendance_date`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_admin_id_index` (`admin_id`),
  ADD KEY `audit_logs_created_at_index` (`created_at`);

--
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bank_accounts_account_number_unique` (`account_number`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branches_code_unique` (`code`);

--
-- Indexes for table `cash_closes`
--
ALTER TABLE `cash_closes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cash_closes_branch_id_closing_date_unique` (`branch_id`,`closing_date`),
  ADD UNIQUE KEY `cash_closes_cash_close_number_unique` (`cash_close_number`);

--
-- Indexes for table `centers`
--
ALTER TABLE `centers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `centers_code_unique` (`code`),
  ADD KEY `centers_branch_id_index` (`branch_id`);

--
-- Indexes for table `collection_entries`
--
ALTER TABLE `collection_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `collection_entries_collection_sheet_id_index` (`collection_sheet_id`),
  ADD KEY `collection_entries_member_id_index` (`member_id`);

--
-- Indexes for table `collection_sheets`
--
ALTER TABLE `collection_sheets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `collection_sheets_center_id_collection_date_index` (`center_id`,`collection_date`);

--
-- Indexes for table `database_backups`
--
ALTER TABLE `database_backups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dps_accounts`
--
ALTER TABLE `dps_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dps_accounts_account_number_unique` (`account_number`),
  ADD KEY `dps_accounts_member_id_index` (`member_id`);

--
-- Indexes for table `dps_installments`
--
ALTER TABLE `dps_installments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dps_installments_dps_account_id_index` (`dps_account_id`),
  ADD KEY `dps_installments_due_date_index` (`due_date`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_employee_id_unique` (`employee_id`);

--
-- Indexes for table `employee_location_trackings`
--
ALTER TABLE `employee_location_trackings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_location_trackings_location_code_unique` (`location_code`),
  ADD KEY `employee_location_trackings_employee_id_tracking_date_index` (`employee_id`,`tracking_date`);

--
-- Indexes for table `employee_tasks`
--
ALTER TABLE `employee_tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_tasks_task_number_unique` (`task_number`),
  ADD KEY `employee_tasks_employee_id_index` (`employee_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fdr_accounts`
--
ALTER TABLE `fdr_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fdr_accounts_account_number_unique` (`account_number`),
  ADD UNIQUE KEY `fdr_accounts_plan_code_unique` (`plan_code`),
  ADD KEY `fdr_accounts_member_id_index` (`member_id`);

--
-- Indexes for table `follows`
--
ALTER TABLE `follows`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fonts`
--
ALTER TABLE `fonts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fund_transfers`
--
ALTER TABLE `fund_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `generalsettings`
--
ALTER TABLE `generalsettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `internal_notices`
--
ALTER TABLE `internal_notices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `internal_notices_notice_number_unique` (`notice_number`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leave_requests_application_number_unique` (`application_number`),
  ADD KEY `leave_requests_employee_id_index` (`employee_id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loans_loan_number_unique` (`loan_number`),
  ADD KEY `loans_member_id_index` (`member_id`),
  ADD KEY `loans_status_index` (`status`);

--
-- Indexes for table `loan_applications`
--
ALTER TABLE `loan_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_applications_application_number_unique` (`application_number`),
  ADD KEY `loan_applications_member_id_index` (`member_id`),
  ADD KEY `loan_applications_status_index` (`status`);

--
-- Indexes for table `loan_guarantors`
--
ALTER TABLE `loan_guarantors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_guarantors_loan_application_id_index` (`loan_application_id`);

--
-- Indexes for table `loan_penalties`
--
ALTER TABLE `loan_penalties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_penalties_loan_id_index` (`loan_id`);

--
-- Indexes for table `loan_repayments`
--
ALTER TABLE `loan_repayments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_repayments_loan_id_index` (`loan_id`),
  ADD KEY `loan_repayments_payment_date_index` (`payment_date`);

--
-- Indexes for table `loan_schedules`
--
ALTER TABLE `loan_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loan_schedules_loan_id_index` (`loan_id`),
  ADD KEY `loan_schedules_due_date_index` (`due_date`);

--
-- Indexes for table `login_histories`
--
ALTER TABLE `login_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_histories_admin_id_index` (`admin_id`),
  ADD KEY `login_histories_login_at_index` (`login_at`);

--
-- Indexes for table `logos`
--
ALTER TABLE `logos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_account_number_unique` (`account_number`),
  ADD KEY `members_branch_id_index` (`branch_id`),
  ADD KEY `members_account_number_index` (`account_number`);

--
-- Indexes for table `member_documents`
--
ALTER TABLE `member_documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_documents_document_number_unique` (`document_number`),
  ADD KEY `member_documents_member_id_index` (`member_id`),
  ADD KEY `member_documents_status_index` (`status`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ngo_settings`
--
ALTER TABLE `ngo_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nominees`
--
ALTER TABLE `nominees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nominees_member_id_index` (`member_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`);

--
-- Indexes for table `salary_sheets`
--
ALTER TABLE `salary_sheets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `salary_sheets_branch_id_month_year_unique` (`branch_id`,`month_year`);

--
-- Indexes for table `salary_sheet_items`
--
ALTER TABLE `salary_sheet_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salary_sheet_items_salary_sheet_id_index` (`salary_sheet_id`);

--
-- Indexes for table `savings_accounts`
--
ALTER TABLE `savings_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `savings_accounts_account_number_unique` (`account_number`),
  ADD KEY `savings_accounts_member_id_index` (`member_id`),
  ADD KEY `savings_accounts_branch_id_index` (`branch_id`);

--
-- Indexes for table `savings_transactions`
--
ALTER TABLE `savings_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `savings_transactions_savings_account_id_index` (`savings_account_id`),
  ADD KEY `savings_transactions_transaction_date_index` (`transaction_date`);

--
-- Indexes for table `schemes`
--
ALTER TABLE `schemes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `schemes_code_unique` (`code`),
  ADD KEY `schemes_type_index` (`type`);

--
-- Indexes for table `seotools`
--
ALTER TABLE `seotools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `share_transactions`
--
ALTER TABLE `share_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `share_transactions_member_id_index` (`member_id`);

--
-- Indexes for table `sitemaps`
--
ALTER TABLE `sitemaps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_logs`
--
ALTER TABLE `sms_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sms_logs_member_id_index` (`member_id`),
  ADD KEY `sms_logs_created_at_index` (`created_at`);

--
-- Indexes for table `socialsettings`
--
ALTER TABLE `socialsettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_providers`
--
ALTER TABLE `social_providers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statement_requests`
--
ALTER TABLE `statement_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `statement_requests_statement_number_unique` (`statement_number`),
  ADD KEY `statement_requests_member_id_index` (`member_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `support_tickets_ticket_number_unique` (`ticket_number`),
  ADD KEY `support_tickets_branch_id_index` (`branch_id`),
  ADD KEY `support_tickets_ticket_status_index` (`ticket_status`);

--
-- Indexes for table `system_notifications`
--
ALTER TABLE `system_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `system_notifications_admin_id_index` (`admin_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_voucher_number_unique` (`voucher_number`),
  ADD KEY `vouchers_voucher_date_index` (`voucher_date`),
  ADD KEY `vouchers_type_index` (`type`);

--
-- Indexes for table `voucher_items`
--
ALTER TABLE `voucher_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher_items_voucher_id_index` (`voucher_id`),
  ADD KEY `voucher_items_account_head_id_index` (`account_head_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_heads`
--
ALTER TABLE `account_heads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `admin_languages`
--
ALTER TABLE `admin_languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cash_closes`
--
ALTER TABLE `cash_closes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `centers`
--
ALTER TABLE `centers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `collection_entries`
--
ALTER TABLE `collection_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `collection_sheets`
--
ALTER TABLE `collection_sheets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `database_backups`
--
ALTER TABLE `database_backups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dps_accounts`
--
ALTER TABLE `dps_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dps_installments`
--
ALTER TABLE `dps_installments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee_location_trackings`
--
ALTER TABLE `employee_location_trackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee_tasks`
--
ALTER TABLE `employee_tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fdr_accounts`
--
ALTER TABLE `fdr_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `follows`
--
ALTER TABLE `follows`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fonts`
--
ALTER TABLE `fonts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `fund_transfers`
--
ALTER TABLE `fund_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `generalsettings`
--
ALTER TABLE `generalsettings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `internal_notices`
--
ALTER TABLE `internal_notices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loan_applications`
--
ALTER TABLE `loan_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `loan_guarantors`
--
ALTER TABLE `loan_guarantors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `loan_penalties`
--
ALTER TABLE `loan_penalties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_repayments`
--
ALTER TABLE `loan_repayments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_schedules`
--
ALTER TABLE `loan_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `login_histories`
--
ALTER TABLE `login_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `logos`
--
ALTER TABLE `logos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `member_documents`
--
ALTER TABLE `member_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `ngo_settings`
--
ALTER TABLE `ngo_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `nominees`
--
ALTER TABLE `nominees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `salary_sheets`
--
ALTER TABLE `salary_sheets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `salary_sheet_items`
--
ALTER TABLE `salary_sheet_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `savings_accounts`
--
ALTER TABLE `savings_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `savings_transactions`
--
ALTER TABLE `savings_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schemes`
--
ALTER TABLE `schemes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `seotools`
--
ALTER TABLE `seotools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `share_transactions`
--
ALTER TABLE `share_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sitemaps`
--
ALTER TABLE `sitemaps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_logs`
--
ALTER TABLE `sms_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `socialsettings`
--
ALTER TABLE `socialsettings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `social_providers`
--
ALTER TABLE `social_providers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `statement_requests`
--
ALTER TABLE `statement_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `system_notifications`
--
ALTER TABLE `system_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `voucher_items`
--
ALTER TABLE `voucher_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
