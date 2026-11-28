-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 28, 2026 at 08:26 AM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u482187749_school`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `month` varchar(255) DEFAULT NULL,
  `building_rent` decimal(10,2) NOT NULL,
  `electricity_bill` decimal(10,2) NOT NULL,
  `other_expenses` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `paid` decimal(10,2) NOT NULL,
  `profit` decimal(10,2) NOT NULL,
  `profit_percentage` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `salary`, `month`, `building_rent`, `electricity_bill`, `other_expenses`, `total`, `paid`, `profit`, `profit_percentage`, `created_at`, `updated_at`) VALUES
(1, 130000.00, '2024-08', 66.00, 6.00, 6.00, 130078.00, 196931.00, 66853.00, 51.39, '2024-08-30 16:23:36', '2024-08-30 16:23:36'),
(2, 130000.00, '2024-09', 50000.00, 30000.00, 0.00, 210000.00, 22300.00, -187700.00, -89.38, '2024-09-06 18:21:04', '2024-09-06 18:21:04'),
(3, 130000.00, '2024-09', 50000.00, 2000.00, 0.00, 182000.00, 22300.00, -159700.00, -87.75, '2024-09-16 19:49:39', '2024-09-16 19:49:39');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `attendance_date` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `types` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `title`, `recipient`, `types`, `description`, `created_at`, `updated_at`) VALUES
(3, 'School Leaving Certificate', 'M.Ahmad', 'certificate', '<p>A school leaving certificate is&nbsp;a document proof that is issued by the academic institution where the student was enrolled in a course. It is issued when the student is shifting to another city, country, school/college, etc.</p>', '2024-08-23 05:03:18', '2024-08-23 12:45:03'),
(4, 'Experience Letter', 'Mr. Hamid Saood', 'Experience Letter', '<p><strong>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin a libero tempus, consequat eros quis, feugiat augue. Donec elit leo, fringilla eget vulputate mollis, commodo convallis neque. Cras et elit velit. In libero lacus, posuere et fermentum ut, feugiat et quam. Suspendisse potenti. Donec tempus nibh quis mi pulvinar maximus. Proin dictum lobortis lacus, ut iaculis ligula eleifend nec. Maecenas venenatis nibh quis convallis imperdiet. Aliquam euismod ullamcorper magna eget congue. Morbi malesuada suscipit nulla, elementum maximus massa venenatis quis. In hendrerit, nunc eu fermentum pellentesque, tortor metus aliquet dui, sit amet aliquet turpis sapien eget turpis. Nullam accumsan dui vel lorem commodo venenatis. Donec in felis quam. Aliquam facilisis ante nunc, sed interdum sapien fringilla sit amet.</strong></p>', '2024-08-23 12:04:50', '2024-08-26 02:31:18'),
(5, 'Experience Letter', 'Mr. Hamid Saood', 'Experience Letter', '<blockquote><p><strong>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</strong></p></blockquote>', '2024-08-26 16:42:59', '2024-08-26 16:46:06'),
(6, 'Certificate of Achievement', 'M Bin Amir', 'Certificate of Achievement', '<p>This Certificate of Achievement is Awarded to&nbsp;</p><p><strong>M Bin Amir</strong></p><p><strong>S/O Saood</strong></p><p>For Achieving 1st Position In One&nbsp;</p><p>Held on 19-03-2025</p><p>Principal</p>', '2025-03-29 00:33:36', '2025-03-29 00:33:36');

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL,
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
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `name`, `amount`, `type`, `type_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admission Fee', 2000.00, 'one-time', NULL, 1, '2023-09-30 12:30:35', '2023-10-03 10:42:02'),
(2, 'Tuition Fee', 6000.00, 'monthly', NULL, 1, '2023-09-30 12:41:38', '2023-09-30 12:42:45'),
(4, 'Annual Fund', 2000.00, 'annually', NULL, 1, '2023-10-04 11:30:16', '2024-01-15 10:52:51'),
(5, 'exam fee', 2000.00, 'other', NULL, 1, '2024-06-07 16:50:05', '2024-06-07 16:50:05'),
(6, 'paper fund', 500.00, 'other', NULL, 1, '2024-06-10 12:25:27', '2024-06-10 12:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `feetypes`
--

CREATE TABLE `feetypes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fee_id` int(11) DEFAULT NULL,
  `type` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feetypes`
--

INSERT INTO `feetypes` (`id`, `fee_id`, `type`, `created_at`, `updated_at`) VALUES
(1, NULL, 'monthly', '2024-06-07 16:40:45', '2024-06-07 16:40:45'),
(2, NULL, 'annually', '2024-06-07 16:41:10', '2024-06-07 16:41:10');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_09_06_103829_create_students_table', 2),
(6, '2023_09_06_111208_create_class_table', 3),
(7, '2023_09_06_111522_create_tbclass_table', 4),
(8, '2023_09_29_140059_create_sessiont_table', 5),
(9, '2023_09_30_165515_create_fees_table', 6),
(10, '2023_10_06_162156_create_student_fee_table', 7),
(11, '2023_10_10_150748_create_student_fee_vouchers_table', 8),
(12, '2024_01_19_163044_create_vouchers_table', 9),
(13, '2024_01_19_163745_create_student_vouchers_table', 10),
(14, '2024_06_07_211527_create_feetypes_table', 11),
(15, '2024_08_22_160401_create_certificates_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessionts`
--

CREATE TABLE `sessionts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessionts`
--

INSERT INTO `sessionts` (`id`, `name`, `created_at`, `updated_at`) VALUES
(3, '2025-2026', '2025-08-09 08:18:57', '2025-08-09 08:18:57');

-- --------------------------------------------------------

--
-- Table structure for table `stdudent_fees`
--

CREATE TABLE `stdudent_fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `fee_id` int(11) NOT NULL,
  `voucher_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stdudent_fees`
--

INSERT INTO `stdudent_fees` (`id`, `student_id`, `fee_id`, `voucher_id`, `total`, `discount`, `grand_total`, `created_at`, `updated_at`) VALUES
(37, 92, 1, NULL, 2000.00, 0.00, 2000.00, '2025-08-09 08:21:12', '2025-08-09 08:21:12'),
(38, 92, 2, NULL, 6000.00, 0.00, 6000.00, '2025-08-09 08:21:12', '2025-08-09 08:21:12'),
(39, 92, 4, NULL, 2000.00, 500.00, 1500.00, '2025-08-09 08:21:12', '2025-08-09 08:21:12'),
(41, 267, 5, NULL, 2000.00, 0.00, 2000.00, '2026-06-19 21:19:53', '2026-06-19 21:19:53'),
(42, 267, 6, NULL, 500.00, 0.00, 500.00, '2026-06-19 21:19:53', '2026-06-19 21:19:53'),
(43, 267, 1, NULL, 2000.00, 0.00, 2000.00, '2026-06-19 21:19:53', '2026-06-19 21:19:53'),
(44, 267, 4, NULL, 2000.00, 0.00, 2000.00, '2026-06-19 21:19:53', '2026-06-19 21:19:53'),
(45, 267, 2, NULL, 6000.00, 0.00, 6000.00, '2026-06-19 21:19:53', '2026-06-19 21:19:53');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `serial_number` bigint(20) DEFAULT NULL,
  `reg_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `fname` varchar(255) NOT NULL,
  `student_bform` varchar(255) NOT NULL,
  `father_cnic` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `f_cellno` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `class_id` bigint(11) NOT NULL,
  `sessiont_id` int(11) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `serial_number`, `reg_id`, `name`, `photo`, `fname`, `student_bform`, `father_cnic`, `address`, `phone`, `f_cellno`, `city`, `country`, `state`, `class_id`, `sessiont_id`, `gender`, `status`, `created_at`, `updated_at`) VALUES
(93, 1, 'R93007', 'Zara Fatima', NULL, 'Imtiaz Ahmed', '3660175590489', '3660175590489', 'Burewala', '3211052517', '3211052517', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(94, 2, 'R94007', 'Ansa Fatima', NULL, 'Javed', '3660175590489', '3660175590489', 'Burewala', '3196945617', '3196945617', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(95, 3, 'R95004', 'Fajar Adnan', NULL, 'Adnan', '3660175590489', '3660175590489', 'Burewala', '3004455979', '3004455979', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(96, 4, 'R96007', 'Abdul Manan', NULL, 'Adnan', '3660175590489', '3660175590489', 'Burewala', '3004455979', '3004455979', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(97, 5, 'R97008', 'Eman Fatima', NULL, 'M.Taimoor', '3660175590489', '3660175590489', 'Burewala', '3428619548', '3428619548', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(98, 6, 'R98007', 'M.Junaid', NULL, 'Javed', '3660175590489', '3660175590489', 'Burewala', '3106575417', '3106575417', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(99, 7, 'R99009', 'M.Arham Jameel', NULL, 'Akram Jameel', '3660175590489', '3660175590489', 'Burewala', '3049359387', '3049359387', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(100, 8, 'R100003', 'Abdul Ahad', NULL, 'Naeem', '3660175590489', '3660175590489', 'Burewala', '3000420135', '3000420135', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(101, 9, 'R101006', 'Ali Hassan', NULL, 'Hassan Nawaz', '3660175590489', '3660175590489', 'Burewala', '3271803534', '3271803534', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(102, 10, 'R102003', 'Sadan Rauf', NULL, 'Abdul Rauf', '3660175590489', '3660175590489', 'Burewala', '3236800298', '3236800298', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(103, 11, 'R103006', 'Aftab Ali', NULL, 'Sarfraz', '3660175590489', '3660175590489', 'Burewala', '3437497921', '3437497921', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(104, 12, 'R104003', 'Dua Amir', NULL, 'Amir Shahzad', '3660175590489', '3660175590489', 'Burewala', '3266987769', '3266987769', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(105, 13, 'R105004', 'Haram Fatima', NULL, 'M.Akram', '3660175590489', '3660175590489', 'Burewala', '3251915644', '3251915644', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(106, 14, 'R106002', 'Abdul Wali', NULL, 'M.Shakeel', '3660175590489', '3660175590489', 'Burewala', '3083759517', '3083759517', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(107, 15, 'R107004', 'M.Shazil', NULL, 'Noor Nabi', '3660175590489', '3660175590489', 'Burewala', '3086992108', '3086992108', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(108, 16, 'R108008', 'M.Sooban', NULL, 'Waseem', '3660175590489', '3660175590489', 'Burewala', '3150203153', '3150203153', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(109, 17, 'R109000', 'Maheen Yousaf', NULL, 'Yousaf', '3660175590489', '3660175590489', 'Burewala', '3076993322', '3076993322', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(110, 18, 'R110002', 'Hussnain Abbas', NULL, 'M.Rasheed', '3660175590489', '3660175590489', 'Burewala', '3070573966', '3070573966', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(111, 19, 'R111007', 'Zainab Fatima', NULL, 'Asim Khan', '3660175590489', '3660175590489', 'Burewala', '3106106691', '3106106691', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(112, 20, 'R112009', 'Zarnab Fatima', NULL, 'Manzoor', '3660175590489', '3660175590489', 'Burewala', '3059570358', '3059570358', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(113, 21, 'R113009', 'Abdullah Raheel', NULL, 'M. Imran', '3660175590489', '3660175590489', 'Burewala', '3035167599', '3035167599', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(114, 22, 'R114002', 'Anaya Rashid', NULL, 'M. Rashid', '3660175590489', '3660175590489', 'Burewala', '3181661995', '3181661995', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(115, 23, 'R115008', 'Saman Zahra', NULL, 'M. Shafiq Dogar', '3660175590489', '3660175590489', 'Burewala', '3064923097', '3064923097', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(116, 24, 'R116009', 'Seerat Irshad', NULL, 'M. Irshad-ul-haq', '3660175590489', '3660175590489', 'Burewala', '3276625078', '3276625078', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(117, 25, 'R117003', 'Saad Rasool', NULL, 'Ghulam Rasool', '3660175590489', '3660175590489', 'Burewala', '3416238106', '3416238106', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(118, 26, 'R118008', 'Umm-e-Habiba', NULL, 'M. Sarwar', '3660175590489', '3660175590489', 'Burewala', '308577663', '308577663', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(119, 27, 'R119006', 'Arham Raza', NULL, 'Ahmad Raza', '3660175590489', '3660175590489', 'Burewala', '3260722256', '3260722256', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(120, 28, 'R120006', 'Kanzul Emaan', NULL, 'M. Rizwan', '3660175590489', '3660175590489', 'Burewala', '3297629585', '3297629585', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(121, 29, 'R121004', 'Hamid Raza', NULL, 'Ahmad Raza', '3660175590489', '3660175590489', 'Burewala', '3108962912', '3108962912', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(122, 30, 'R122009', 'Haram Jabeen', NULL, 'Allah Ditta', '3660175590489', '3660175590489', 'Burewala', '3016506721', '3016506721', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(123, 31, 'R123006', 'Amna Asghar', NULL, 'M. Asghar', '3660175590489', '3660175590489', 'Burewala', '3076852950', '3076852950', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(124, 32, 'R124006', 'Adan Fatima', NULL, 'Tanveer Saqib', '3660175590489', '3660175590489', 'Burewala', '3148774304', '3148774304', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(125, 33, 'R125009', 'Kinza Fatima', NULL, 'Amant Ali', '3660175590489', '3660175590489', 'Burewala', '3291015445', '3291015445', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Female', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(126, 34, 'R126000', 'M. Moeed Ajmal', NULL, 'M. Ajmal Farooq', '3660175590489', '3660175590489', 'Burewala', '3049886219', '3049886219', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(127, 35, 'R127004', 'Hussain Shahid', NULL, 'M. Shahid', '3660175590489', '3660175590489', 'Burewala', '3180068325', '3180068325', 'Burewala', 'Pakistan', 'Punjab', 10, 3, 'Male', NULL, '2025-08-10 07:43:22', '2025-08-10 07:43:22'),
(128, 1, 'R128005', 'Minal', NULL, 'M.Kashif', '3660175590489', '3660175590489', 'Burewala', '3186699189', '3186699189', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(129, 2, 'R129002', 'Areesha', NULL, 'M.Umair', '3660175590489', '3660175590489', 'Burewala', '3065082030', '3065082030', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(130, 3, 'R130007', 'Umaish', NULL, 'Gulam Abbas', '3660175590489', '3660175590489', 'Burewala', '3006997233', '3006997233', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(131, 4, 'R131008', 'M.Ali', NULL, 'M.Kaleem', '3660175590489', '3660175590489', 'Burewala', '3350420135', '3350420135', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(132, 5, 'R132002', 'Zain Shakeel', NULL, 'M.Shakeel', '3660175590489', '3660175590489', 'Burewala', '3026993482', '3026993482', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(133, 6, 'R133006', 'M.Ahsan', NULL, 'M.Habib', '3660175590489', '3660175590489', 'Burewala', '3226752987', '3226752987', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(134, 7, 'R134002', 'Minahil', NULL, 'M.Ali Shah', '3660175590489', '3660175590489', 'Burewala', '3064166392', '3064166392', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(135, 8, 'R135000', 'Abdul Mateen ', NULL, 'Shahbaz Ali', '3660175590489', '3660175590489', 'Burewala', '3026594946', '3026594946', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(136, 9, 'R136009', 'Musab', NULL, 'Qadir Khan', '3660175590489', '3660175590489', 'Burewala', '3030372473', '3030372473', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(137, 10, 'R137004', 'Musa', NULL, 'Ghulam Jilani', '3660175590489', '3660175590489', 'Burewala', '3060736388', '3060736388', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(138, 11, 'R138001', 'Yashfa', NULL, 'Mudassir Ahmed', '3660175590489', '3660175590489', 'Burewala', '3067937570', '3067937570', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(139, 12, 'R139005', 'Ifra', NULL, 'M.Irshad', '3660175590489', '3660175590489', 'Burewala', '3076625078', '3076625078', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(140, 13, 'R140002', 'Hassan Iqbal', NULL, 'M.Aslam', '3660175590489', '3660175590489', 'Burewala', '3006997233', '3006997233', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(141, 14, 'R141002', 'Hussain Iqbal', NULL, 'M.Aslam', '3660175590489', '3660175590489', 'Burewala', '3006997233', '3006997233', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(142, 15, 'R142007', 'Hussain Mazoor', NULL, 'M.Mazoor', '3660175590489', '3660175590489', 'Burewala', '3156497191', '3156497191', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(143, 16, 'R143000', 'Dua Noor', NULL, 'Sanaullah', '3660175590489', '3660175590489', 'Burewala', '3149611516', '3149611516', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(144, 17, 'R144007', 'Hiba', NULL, 'M.Ali ', '3660175590489', '3660175590489', 'Burewala', '3096830240', '3096830240', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(145, 18, 'R145007', 'Farhan', NULL, 'Shahzad Anjum', '3660175590489', '3660175590489', 'Burewala', '3006990458', '3006990458', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(146, 19, 'R146004', 'Aiza', NULL, 'Amir Shahzad', '3660175590489', '3660175590489', 'Burewala', '3266987769', '3266987769', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(147, 20, 'R147005', 'Samar Abbas ', NULL, 'M.Ramzan', '3660175590489', '3660175590489', 'Burewala', '3022812781', '3022812781', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(148, 21, 'R148003', 'Haziq ', NULL, 'M.Nadeem', '3660175590489', '3660175590489', 'Burewala', '3077123244', '3077123244', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(149, 22, 'R149002', 'Javeria', NULL, 'M.Nadeem', '3660175590489', '3660175590489', 'Burewala', '3077123244', '3077123244', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(150, 23, 'R150002', 'Faisal', NULL, 'M.Ramzan', '3660175590489', '3660175590489', 'Burewala', '3023337967', '3023337967', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(151, 24, 'R151004', 'Saim Khalid', NULL, 'Khalid Hussain', '3660175590489', '3660175590489', 'Burewala', '3078633157', '3078633157', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(152, 25, 'R152002', 'Haiqa Khalid', NULL, 'Mubashir', '3660175590489', '3660175590489', 'Burewala', '3071228296', '3071228296', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(153, 26, 'R153001', 'M.Ali', NULL, 'M.Naeem', '3660175590489', '3660175590489', 'Burewala', '3286037265', '3286037265', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(154, 27, 'R154005', 'Abeeha Bilal', NULL, 'M.Bilal', '3660175590489', '3660175590489', 'Burewala', '3096991672', '3096991672', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(155, 28, 'R155005', 'Ayan Ali', NULL, 'Sajjad Ahmad ', '3660175590489', '3660175590489', 'Burewala', '3487189160', '3487189160', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(156, 29, 'R156007', 'Dua-e-Haram', NULL, 'Nadeem Hussain', '3660175590489', '3660175590489', 'Burewala', '3066999657', '3066999657', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(157, 30, 'R157007', 'Maryam', NULL, 'M.Imran', '3660175590489', '3660175590489', 'Burewala', '3007592176', '3007592176', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(158, 31, 'R158004', 'Fahad Bilal', NULL, 'M.Bilal', '3660175590489', '3660175590489', 'Burewala', '3096991672', '3096991672', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(159, 32, 'R159009', 'Zain Abbas ', NULL, 'Farooq Javed', '3660175590489', '3660175590489', 'Burewala', '3038126989', '3038126989', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(160, 33, 'R160005', 'Hadia Samiullah', NULL, 'Samiullah', '3660175590489', '3660175590489', 'Burewala', '3014646615', '3014646615', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(161, 34, 'R161006', 'Altamash', NULL, 'Sher Dil', '3660175590489', '3660175590489', 'Burewala', '3093133313', '3093133313', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(162, 35, 'R162001', 'Rabia Khan', NULL, 'M.Naeem Khan', '3660175590489', '3660175590489', 'Burewala', '3070182521', '3070182521', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(163, 36, 'R163005', 'Huzaifa Khan', NULL, 'M.Arshad Khan', '3660175590489', '3660175590489', 'Burewala', '3001203318', '3001203318', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(164, 37, 'R164004', 'Rehan', NULL, 'Hafiz Nazar', '3660175590489', '3660175590489', 'Burewala', '3047080786', '3047080786', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(165, 38, 'R165007', 'Husnain Imtiaz', NULL, 'M.Imtiaz', '3660175590489', '3660175590489', 'Burewala', '3211052517', '3211052517', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(166, 39, 'R166006', 'Fahad Shahbaz', NULL, 'M.Shahbaz', '3660175590489', '3660175590489', 'Burewala', '3076299528', '3076299528', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(167, 40, 'R167008', 'Fatima Shahbaz', NULL, 'M.Shahbaz', '3660175590489', '3660175590489', 'Burewala', '3076299528', '3076299528', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(168, 41, 'R168002', 'Jizza Fatima', NULL, 'M.Asif', '3660175590489', '3660175590489', 'Burewala', '3468900600', '3468900600', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(169, 42, 'R169000', 'Hadia Waqar', NULL, 'Waqar Ali', '3660175590489', '3660175590489', 'Burewala', '3017828440', '3017828440', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(170, 43, 'R170005', 'Hifza Taimoor', NULL, 'Taimoor Ali', '3660175590489', '3660175590489', 'Burewala', '3326040526', '3366040526', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(171, 44, 'R171002', 'Ayat', NULL, 'Sher Dil', '3660175590489', '3660175590489', 'Burewala', '3093133313', '3093133313', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(172, 45, 'R172000', 'Shizza Fatima', NULL, 'M.Majid', '3660175590489', '3660175590489', 'Burewala', '3094531447', '3094531447', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(173, 46, 'R173002', 'Arqam Raza ', NULL, 'Ahmad Raza', '3660175590489', '3660175590489', 'Burewala', '3260272256', '3260272256', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(174, 47, 'R174006', 'Neelam Khan', NULL, 'Iftikhar Ahmad', '3660175590489', '3660175590489', 'Burewala', '3086835061', '3086835061', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Female', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(175, 48, 'R175004', 'Arham Javed', NULL, 'M.Tanveer', '3660175590489', '3660175590489', 'Burewala', '3148774304', '3148774304', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(176, 49, 'R176001', 'Abdul Hadi', NULL, 'M.Shahid', '3660175590489', '3660175590489', 'Burewala', '3180068325', '3180068325', 'Burewala', 'Pakistan', 'Punjab', 11, 3, 'Male', NULL, '2025-08-10 09:28:58', '2025-08-10 09:28:58'),
(177, 1, 'R177005', 'Maaz', NULL, 'Qasim Ali', '3660175590489', '3660175590489', 'Burewala', '0300-2823040', '0300-2823040', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(178, 2, 'R178008', 'Ibrahim', NULL, 'M. Mubeen', '3660175590489', '3660175590489', 'Burewala', '0302-9001033', '0302-9001033', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(179, 3, 'R179007', 'Umme-Amara', NULL, 'Hafiz-Amir', '3660175590489', '3660175590489', 'Burewala', '0343-6570557', '0343-6570557', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(180, 4, 'R180008', 'Eman', NULL, 'M. Imran', '3660175590489', '3660175590489', 'Burewala', '0313-6036000', '0313-6036000', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(181, 5, 'R181004', 'Huzaifa', NULL, 'M. Imran', '3660175590489', '3660175590489', 'Burewala', '0313-6036000', '0313-6036000', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(182, 6, 'R182005', 'Mehreen', NULL, 'Allah Bakhsh', '3660175590489', '3660175590489', 'Burewala', '0302-3337967', '0302-3337967', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(183, 7, 'R183002', 'M. Haris', NULL, 'M. Sajjad', '3660175590489', '3660175590489', 'Burewala', '0324-8536801', '0324-8536801', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(184, 8, 'R184003', 'Bisma Shokat', NULL, 'Shokat Ali', '3660175590489', '3660175590489', 'Burewala', '0314-1475406', '0314-1475406', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(185, 9, 'R185004', 'Zeemal', NULL, 'Asad Jahangir', '3660175590489', '3660175590489', 'Burewala', '0305-2447234', '0305-2447234', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(186, 10, 'R186008', 'Talha', NULL, 'Javeed Ali', '3660175590489', '3660175590489', 'Burewala', '0319-6945617', '0319-6945617', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(187, 11, 'R187001', 'Nalain', NULL, 'M. Iftikhar Ali', '3660175590489', '3660175590489', 'Burewala', '0301-7991958', '0301-7991958', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(188, 12, 'R188002', 'Sumaiya', NULL, 'M. Sajid', '3660175590489', '3660175590489', 'Burewala', '0333-6996616', '0333-6996616', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(189, 13, 'R189004', 'Kavish Raza', NULL, 'Farya Javeed', '3660175590489', '3660175590489', 'Burewala', '0303-8126989, 0308-3759517', '0303-8126989, 0308-3759517', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(190, 14, 'R190008', 'Ali Ahmad', NULL, 'M. Shakeel', '3660175590489', '3660175590489', 'Burewala', '0321-6290919', '0321-6290919', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(191, 15, 'R191006', 'Samiya', NULL, 'M. Farhan', '3660175590489', '3660175590489', 'Burewala', '0313-8542537', '0313-8542537', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(192, 16, 'R192003', 'Hanan', NULL, 'Hafiz. Nazary', '3660175590489', '3660175590489', 'Burewala', '0304-7864077', '0304-7864077', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(193, 17, 'R193007', 'Abdul-ul-Rehman', NULL, 'Abdul-Rehman Khan', '3660175590489', '3660175590489', 'Burewala', '0300-6948942', '0300-6948942', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(194, 18, 'R194007', 'Afhseen', NULL, 'M. Yousaf', '3660175590489', '3660175590489', 'Burewala', '0307-6993322', '0307-6993322', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(195, 19, 'R195008', 'Abdul-Rehman', NULL, 'M. Majid', '3660175590489', '3660175590489', 'Burewala', '0309-4531446', '0309-4531446', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(196, 20, 'R196009', 'Syeda Hareem', NULL, 'Mujahid', '3660175590489', '3660175590489', 'Burewala', '0370-1461458', '0370-1461458', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(197, 21, 'R197005', 'Rabia', NULL, 'M. Azhar', '3660175590489', '3660175590489', 'Burewala', '0341-6994983', '0341-6994983', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(198, 22, 'R198002', 'Nehal', NULL, 'Nazar Rasool', '3660175590489', '3660175590489', 'Burewala', '0309-0781010', '0309-0781010', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(199, 23, 'R199007', 'Zohaib', NULL, 'M. Mohsan', '3660175590489', '3660175590489', 'Burewala', '0327-4928572', '0327-4928572', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(200, 24, 'R200002', 'Hareem Fatima', NULL, 'Sajjad', '3660175590489', '3660175590489', 'Burewala', '0327-4928572', '0327-4928572', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(201, 25, 'R201006', 'Abiha', NULL, 'M. Zulfiqar', '3660175590489', '3660175590489', 'Burewala', '0327-4928572', '0327-4928572', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(202, 26, 'R202009', 'Eraj Khan', NULL, 'Abdul Qadir', '3660175590489', '3660175590489', 'Burewala', '0303-0372473', '0303-0372473', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(203, 27, 'R203002', 'Abdul Hadi', NULL, 'Intezar Ahmad', '3660175590489', '3660175590489', 'Burewala', '0302-7597491', '0302-7597491', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(204, 28, 'R204002', 'Hureeza', NULL, 'Mehmood Ahmad', '3660175590489', '3660175590489', 'Burewala', '0301-7305484', '0301-7305484', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(205, 29, 'R205008', 'Ali Hussnain', NULL, 'Mirza Wajib', '3660175590489', '3660175590489', 'Burewala', '0300-4036714', '0300-4036714', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(206, 30, 'R206001', 'Haram Fatima', NULL, 'M. Shahzad', '3660175590489', '3660175590489', 'Burewala', '0304-1277725', '0304-1277725', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(207, 31, 'R207008', 'M. Hassan Raza', NULL, 'M. Habib', '3660175590489', '3660175590489', 'Burewala', '0327-4228629', '0327-4228629', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(208, 32, 'R208002', 'Adan Amir', NULL, 'M. Amir Ameen', '3660175590489', '3660175590489', 'Burewala', '0311-8497497', '0311-8497497', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(209, 33, 'R209004', 'Abdullah Altaf', NULL, 'Altaf', '3660175590489', '3660175590489', 'Burewala', '0302-7596883', '0302-7596883', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(210, 34, 'R210009', 'Ahmad', NULL, 'Arslan Sajid', '3660175590489', '3660175590489', 'Burewala', '0336-7136436', '0336-7136436', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(211, 35, 'R211003', 'Ayaan', NULL, 'Arslan Sajid', '3660175590489', '3660175590489', 'Burewala', '0336-7136436', '0336-7136436', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(212, 36, 'R212003', 'Meeshal Fatima', NULL, 'Asif Javeed', '3660175590489', '3660175590489', 'Burewala', '0304-6954811', '0304-6954811', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(213, 37, 'R213000', 'Hatib', NULL, 'Nadeem Ahmad Jutt', '3660175590489', '3660175590489', 'Burewala', '0306-4985634', '0306-4985634', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(214, 38, 'R214002', 'Saif Ullah', NULL, 'Umer Daraz', '3660175590489', '3660175590489', 'Burewala', '0303-0251419', '0303-0251419', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(215, 39, 'R215007', 'Zainab Waqar', NULL, 'Waqar Ali', '3660175590489', '3660175590489', 'Burewala', '0301-7994805', '0301-7994805', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(216, 40, 'R216007', 'Inamullah', NULL, 'Ahmad Ali', '3660175590489', '3660175590489', 'Burewala', '0300-2667315', '0300-2667315', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(217, 41, 'R217007', 'Bisma', NULL, 'Sarfraz', '3660175590489', '3660175590489', 'Burewala', '0301-2260505', '0301-2260505', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(218, 42, 'R218005', 'Ayat', NULL, 'Waseem Khan', '3660175590489', '3660175590489', 'Burewala', '0315-0203153', '0315-0203153', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(219, 43, 'R219008', 'Tayyaba Noor', NULL, 'Abdul Jabbar', '3660175590489', '3660175590489', 'Burewala', '0305-6728572', '0305-6728572', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(220, 44, 'R220006', 'Horain', NULL, 'Aslam', '3660175590489', '3660175590489', 'Burewala', '0300-1056515', '0300-1056515', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(221, 45, 'R221003', 'M. Ahad', NULL, 'M. Ameen', '3660175590489', '3660175590489', 'Burewala', '0317-9603471', '0317-9603471', 'Burewala', 'Pakistan', 'Punjab', 12, 3, 'Male', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(222, 46, 'R222004', 'Alia', NULL, 'M. Ameen', '3660175590489', '3660175590489', 'Burewala', '0317-9603471', '0317-9603471', '', '', '', 13, 3, 'Female', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(223, 1, 'R223009', 'M. Bin Abid', NULL, 'Abid Ali', '3660175590489', '3660175590489', 'Burewala', '0300-7590883', '0300-7590883', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(224, 2, 'R224001', 'Khayam Ahmed', NULL, 'Asad Jahongir', '3660175590489', '3660175590489', 'Burewala', '0305-2244708', '0305-2244708', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(225, 3, 'R225002', 'Lala-Rukh', NULL, 'Iftikhar', '3660175590489', '3660175590489', 'Burewala', '0304-1712268', '0304-1712268', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(226, 4, 'R226006', 'Ruman Addrees', NULL, 'M. Addrees', '3660175590489', '3660175590489', 'Burewala', '0305-6429789', '0305-6429789', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(227, 5, 'R227008', 'Arham Addrees', NULL, 'M. Addrees', '3660175590489', '3660175590489', 'Burewala', '0305-6429789', '0305-6429789', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(228, 6, 'R228007', 'Hareem Fatima', NULL, 'Wagar Hussain', '3660175590489', '3660175590489', 'Burewala', '0300-6990541', '0300-6990541', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(229, 7, 'R229003', 'M. Meesam', NULL, 'Sajad Hussain', '3660175590489', '3660175590489', 'Burewala', '0313-6689751', '0313-6689751', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(230, 8, 'R230006', 'Hadia Asif', NULL, 'M. Asif', '3660175590489', '3660175590489', 'Burewala', '0310-0370489', '0310-0370489', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(231, 9, 'R231000', 'Usman Ghani', NULL, 'M. Shams', '3660175590489', '3660175590489', 'Burewala', '0319-0721327', '0319-0721327', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(232, 10, 'R232005', 'M. Ahil', NULL, 'M. Asif', '3660175590489', '3660175590489', 'Burewala', '0342-6976399', '0342-6976399', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(233, 11, 'R233002', 'Haris Zia', NULL, 'Zia-ur-Rehman', '3660175590489', '3660175590489', 'Burewala', '0300-6999712', '0300-6999712', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(234, 12, 'R234009', 'Hoor-ul-Ain', NULL, 'Imran Khuram', '3660175590489', '3660175590489', 'Burewala', '0310-7592179', '0310-7592179', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(235, 13, 'R235005', 'Fatima Mudassir', NULL, 'Mudassir Hussain', '3660175590489', '3660175590489', 'Burewala', '0307-2425567', '0307-2425567', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(236, 14, 'R236004', 'M. Arsal', NULL, 'Manzoor Hussain', '3660175590489', '3660175590489', 'Burewala', '0311-0933154', '0311-0933154', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(237, 15, 'R237006', 'Urwa Javeed', NULL, 'M. Javeed', '3660175590489', '3660175590489', 'Burewala', '0308-6998606', '0308-6998606', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(238, 16, 'R238005', 'Amna Batool', NULL, 'Zulafqar Ali', '3660175590489', '3660175590489', 'Burewala', '0340-4377786', '0340-4377786', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(239, 17, 'R239004', 'Haider Ali', NULL, 'M. Mushtaq', '3660175590489', '3660175590489', 'Burewala', '0325-4455011', '0325-4455011', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Male', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(240, 18, 'R240004', 'Eman Zahra', NULL, 'Sohail', '3660175590489', '3660175590489', 'Burewala', '0307-7601413', '0307-7601413', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(241, 19, 'R241000', 'Hoorain Fatima', NULL, 'Sajjad Ahmed', '3660175590489', '3660175590489', 'Burewala', '0348-1189160', '0348-1189160', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(242, 20, 'R242004', 'Meerab Irshad', NULL, 'M. Irshad', '3660175590489', '3660175590489', 'Burewala', '0313-6854544', '0313-6854544', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(243, 21, 'R243003', 'Erdam Fatima', NULL, 'Gulam Jalani', '3660175590489', '3660175590489', 'Burewala', '0306-7363888', '0306-7363888', 'Burewala', 'Pakistan', 'Punjab', 14, 3, 'Female', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(244, 1, 'R244005', 'Ishal Fatima', NULL, 'Wajab Ali', '3660175590489', '3660175590489', 'Burewala', '0300-4036714', '0300-4036714', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(245, 2, 'R245006', 'Abubakr', NULL, 'Abdul Sattar', '3660175590489', '3660175590489', 'Burewala', '0330-8554446', '0330-8554446', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(246, 3, 'R246007', 'Anaya', NULL, 'M. Muzammil', '3660175590489', '3660175590489', 'Burewala', '0325-1915644', '0325-1915644', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(247, 4, 'R247001', 'Mubashir Khan', NULL, 'Abdul Ghaffar', '3660175590489', '3660175590489', 'Burewala', '0301-9188842', '0301-9188842', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(248, 5, 'R248008', 'Arooj Khan', NULL, 'Ghulam Myhuddin', '3660175590489', '3660175590489', 'Burewala', '0301-9188842', '0301-9188842', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(249, 6, 'R249001', 'Eman Fatima', NULL, 'Manzoor Hussain', '3660175590489', '3660175590489', 'Burewala', '0315-6497191', '0315-6497191', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(250, 7, 'R250005', 'Haris Tariq', NULL, 'Tariq Mehmood', '3660175590489', '3660175590489', 'Burewala', '0305-7589865', '0305-7589865', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(251, 8, 'R251005', 'Areej Fatima', NULL, 'Naseer Hussain', '3660175590489', '3660175590489', 'Burewala', '0302-6780883', '0302-6780883', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(252, 9, 'R252008', 'M. Bilal', NULL, 'M. Umair', '3660175590489', '3660175590489', 'Burewala', '0309-6863871', '0309-6863871', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(253, 10, 'R253009', 'Tehreem Fatima', NULL, 'Niaz Ahmad', '3660175590489', '3660175590489', 'Burewala', '0318-4742140', '0318-4742140', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(254, 11, 'R254003', 'Ayesha Sajid', NULL, 'M. Sajid', '3660175590489', '3660175590489', 'Burewala', '0328-1156314', '0328-1156314', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(255, 12, 'R255009', 'Saim', NULL, 'Manzoor Hussain', '3660175590489', '3660175590489', 'Burewala', '0311-0933154', '0311-0933154', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(256, 13, 'R256007', 'Talha Sarfraz', NULL, 'M. Sarfraz', '3660175590489', '3660175590489', 'Burewala', '0300-6990457', '0300-6990457', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(257, 14, 'R257005', 'Hina Khan', NULL, 'Faqeer M.', '3660175590489', '3660175590489', 'Burewala', '0308-0195320', '0308-0195320', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Female', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(258, 15, 'R258004', 'Bilal Zia', NULL, 'Zia-ur-Rehman', '3660175590489', '3660175590489', 'Burewala', '0300-6999712', '0300-6999712', 'Burewala', 'Pakistan', 'Punjab', 15, 3, 'Male', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(267, 1, 'R267008', 'Asma', NULL, 'M. Ahmad', '3660175590489', '3660175590489', 'Burewala', '0321-9776451', '0321-9776452', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Female', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(268, 2, 'R268009', 'Sadia', NULL, 'M. Yousaf', '3660175590489', '3660175590489', 'Burewala', '0326-7754679', '0326-7754680', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Female', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(269, 3, 'R269009', 'Haris', NULL, 'M. Waqar', '3660175590489', '3660175590489', 'Burewala', '0300-6996541', '0300-6996542', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Male', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(270, 4, 'R270007', 'Ali Hassan', NULL, 'Aazy Sha', '3660175590489', '3660175590489', 'Burewala', '0303-0692505', '0303-0692506', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Male', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(271, 5, 'R271007', 'Hussain Ali', NULL, 'Mohsain Ali', '3660175590489', '3660175590489', 'Burewala', '0321-9427559', '0321-9427560', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Male', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(272, 6, 'R272007', 'Abdullah', NULL, 'Umar Draz', '3660175590489', '3660175590489', 'Burewala', '0303-0251419', '0303-0251420', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Male', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(273, 7, 'R273002', 'Zargham', NULL, 'M. Yassen', '3660175590489', '3660175590489', 'Burewala', '0301-6581017', '0301-6581018', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Male', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(274, 8, 'R274009', 'Hakim', NULL, 'M. Ameen', '3660175590489', '3660175590489', 'Burewala', '0303-0692505', '0303-0692506', 'Burewala', 'Pakistan', 'Punjab', 16, 3, 'Male', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(275, 1, 'R275008', 'Saleeha', NULL, 'Abdul Rehman', '3660175590489', '3660175590489', 'Burewala', '0300-6998942', '0300-6998942', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(276, 2, 'R276003', 'Ayesha', NULL, 'M. Imran', '3660175590489', '3660175590489', 'Burewala', '0300-7592179', '0300-7592179', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(277, 3, 'R277004', 'Eshal', NULL, 'M. Miraj', '3660175590489', '3660175590489', 'Burewala', '0336-1160870', '0336-1160871', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(278, 4, 'R278006', 'Arooj', NULL, 'M. Iqbal', '3660175590489', '3660175590489', 'Burewala', '0308-1335829', '0308-1335830', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(279, 5, 'R279004', 'Sabeeha', NULL, 'M. Ashraf', '3660175590489', '3660175590489', 'Burewala', '0302-7491379', '0302-7491379', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(280, 6, 'R280000', 'Noor-UL-Eman', NULL, 'Qassir', '3660175590489', '3660175590489', 'Burewala', '0302-6584459', '0302-6584459', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(281, 7, 'R281006', 'Azka', NULL, 'Mudassir', '3660175590489', '3660175590489', 'Burewala', '0307-2425567', '0307-2425568', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(282, 8, 'R282003', 'Noor-Fatima', NULL, 'M. Younas', '3660175590489', '3660175590489', 'Burewala', '0327-8161925', '0327-8161926', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(283, 9, 'R283005', 'Ansha', NULL, 'M. Zahid', '3660175590489', '3660175590489', 'Burewala', '0313-7452539', '0313-7452540', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Female', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(284, 10, 'R284006', 'Ubaid', NULL, 'M. Akram', '3660175590489', '3660175590489', 'Burewala', '0343-2807410', '0343-2807411', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Male', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34'),
(285, 11, 'R285003', 'Anas Raza', NULL, 'M. Ameen', '3660175590489', '3660175590489', 'Burewala', '0304-7022564', '0304-7022565', 'Burewala', 'Pakistan', 'Punjab', 17, 3, 'Male', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34');

-- --------------------------------------------------------

--
-- Table structure for table `student_vouchers`
--

CREATE TABLE `student_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fee_id` int(11) NOT NULL,
  `voucher_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `paid` decimal(10,2) DEFAULT NULL,
  `due` decimal(10,2) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'Unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_vouchers`
--

INSERT INTO `student_vouchers` (`id`, `fee_id`, `voucher_id`, `student_id`, `total`, `discount`, `grand_total`, `paid`, `due`, `status`, `created_at`, `updated_at`) VALUES
(183, 5, 107, 92, 2000.00, 0.00, 2000.00, NULL, 2000.00, 'Unpaid', '2025-08-09 08:29:54', '2025-08-09 08:29:54'),
(184, 6, 107, 92, 500.00, 0.00, 500.00, NULL, 500.00, 'Unpaid', '2025-08-09 08:29:54', '2025-08-09 08:29:54'),
(185, 1, 107, 92, 2000.00, 0.00, 2000.00, NULL, 2000.00, 'Unpaid', '2025-08-09 08:29:54', '2025-08-09 08:29:54'),
(186, 2, 107, 92, 6000.00, 0.00, 6000.00, NULL, 6000.00, 'Unpaid', '2025-08-09 08:29:54', '2025-08-09 08:29:54'),
(187, 4, 107, 92, 2000.00, 500.00, 1500.00, NULL, 1500.00, 'Unpaid', '2025-08-09 08:29:54', '2025-08-09 08:29:54'),
(188, 1, 108, 267, 2000.00, 0.00, 2000.00, 2000.00, 0.00, 'Paid', '2026-06-19 21:23:11', '2026-06-19 21:26:08'),
(189, 4, 108, 267, 2000.00, 0.00, 2000.00, 2000.00, 0.00, 'Paid', '2026-06-19 21:23:11', '2026-06-19 21:26:08'),
(190, 2, 108, 267, 6000.00, 0.00, 6000.00, 6000.00, 0.00, 'Paid', '2026-06-19 21:23:11', '2026-06-19 21:26:08'),
(191, 5, 109, 267, 2000.00, 0.00, 2000.00, NULL, 2000.00, 'Unpaid', '2026-11-16 07:17:58', '2026-11-16 07:17:58'),
(192, 6, 109, 267, 500.00, 0.00, 500.00, NULL, 500.00, 'Unpaid', '2026-11-16 07:17:58', '2026-11-16 07:17:58'),
(193, 2, 109, 267, 6000.00, 0.00, 6000.00, NULL, 6000.00, 'Unpaid', '2026-11-16 07:17:58', '2026-11-16 07:17:58');

-- --------------------------------------------------------

--
-- Table structure for table `tbclasses`
--

CREATE TABLE `tbclasses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbclasses`
--

INSERT INTO `tbclasses` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(9, 'Reception', 1, '2025-08-09 08:17:41', '2025-08-09 08:17:41'),
(10, 'Level 1', 1, '2025-08-10 07:31:59', '2025-08-10 07:45:03'),
(11, 'Level 2', 1, '2025-08-10 09:28:58', '2025-08-10 09:31:22'),
(12, 'One', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(13, '', NULL, '2025-08-11 04:09:38', '2025-08-11 04:09:38'),
(14, 'Two', NULL, '2025-08-11 05:16:40', '2025-08-11 05:16:40'),
(15, 'Three', NULL, '2025-08-11 05:32:06', '2025-08-11 05:32:06'),
(16, 'Four', NULL, '2025-08-11 05:47:12', '2025-08-11 05:47:12'),
(17, 'Five', NULL, '2025-08-11 06:07:34', '2025-08-11 06:07:34');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `cnic` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `cellno` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `salary` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `school_name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `school_name`, `image`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Hamza Saood', 'hamzasaood9@gmail.com', NULL, '$2y$10$XOyLWQq3R/eMrJhApXW07uBiNIHtUXPTaYsmM5XklKqkdKNWsfhyG', 'Kids Castle', '1725280795.png', 'heNMenMbADcqNVQ5DE0zNjcIoGZ8UBdUiJXS6YaMxBZJveAB5UxGpIIxO4g2', '2023-09-05 18:28:18', '2024-09-02 17:39:55');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `date_month` varchar(255) NOT NULL,
  `date_start` varchar(255) DEFAULT NULL,
  `due_date` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT 'Unpaid',
  `due_amount` decimal(10,2) NOT NULL,
  `paid` decimal(10,2) DEFAULT NULL,
  `pdate` date DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `student_id`, `date_month`, `date_start`, `due_date`, `status`, `due_amount`, `paid`, `pdate`, `total`, `discount`, `grand_total`, `created_at`, `updated_at`) VALUES
(107, 92, '2025-08', '2025-08', '2025-08-23', 'Unpaid', 12000.00, NULL, NULL, 10000.00, 500.00, 12000.00, '2025-08-09 08:29:54', '2025-08-09 08:29:54'),
(108, 267, '2026-07', '2026-06', '2026-06-20', 'Paid', 0.00, 12500.00, '2026-06-19', 12500.00, 0.00, 12500.00, '2026-06-19 21:23:11', '2026-06-19 21:26:08'),
(109, 267, '2026-11', '2026-10', '2026-11-03', 'Unpaid', 11000.00, NULL, NULL, 8500.00, 0.00, 11000.00, '2026-11-16 07:17:58', '2026-11-16 07:17:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feetypes`
--
ALTER TABLE `feetypes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sessionts`
--
ALTER TABLE `sessionts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stdudent_fees`
--
ALTER TABLE `stdudent_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_vouchers`
--
ALTER TABLE `student_vouchers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbclasses`
--
ALTER TABLE `tbclasses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feetypes`
--
ALTER TABLE `feetypes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sessionts`
--
ALTER TABLE `sessionts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stdudent_fees`
--
ALTER TABLE `stdudent_fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=286;

--
-- AUTO_INCREMENT for table `student_vouchers`
--
ALTER TABLE `student_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- AUTO_INCREMENT for table `tbclasses`
--
ALTER TABLE `tbclasses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
