-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2025 at 12:23 PM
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
-- Database: `student_discipline_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `assigned_staff`
--

CREATE TABLE `assigned_staff` (
  `d_assign_id` int(11) NOT NULL,
  `d_staff_id` varchar(50) NOT NULL,
  `d_role` varchar(100) NOT NULL,
  `d_assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `d_phone_number` varchar(20) NOT NULL,
  `d_email` varchar(150) NOT NULL,
  `d_status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assigned_staff`
--

INSERT INTO `assigned_staff` (`d_assign_id`, `d_staff_id`, `d_role`, `d_assigned_at`, `d_phone_number`, `d_email`, `d_status`) VALUES
(1, '123456', 'Yearly Incharge', '2025-11-21 01:55:37', '08248289043', 'thanush205@gmail.com', 1),
(2, 'CSE001', 'Department Incharge', '2025-11-21 01:58:05', '082482890434', 'thanush205@gmail.com', 1);

-- --------------------------------------------------------

--
-- Table structure for table `deleted_discipline`
--

CREATE TABLE `deleted_discipline` (
  `deleted_id` bigint(20) UNSIGNED NOT NULL,
  `s_id` bigint(20) UNSIGNED NOT NULL,
  `sreg_no` varchar(255) NOT NULL,
  `s_name` varchar(255) NOT NULL,
  `year` varchar(4) NOT NULL,
  `batch` varchar(20) NOT NULL,
  `dept` varchar(255) NOT NULL,
  `entry_date` datetime NOT NULL,
  `issue_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('Closed','Pending') DEFAULT 'Pending',
  `close_date` datetime DEFAULT NULL,
  `occurrence` bigint(20) DEFAULT NULL,
  `file_upload` varchar(255) DEFAULT NULL,
  `action_taken` varchar(255) DEFAULT NULL,
  `mentor` varchar(255) DEFAULT NULL,
  `advisor` varchar(255) DEFAULT NULL,
  `high_alert` tinyint(1) NOT NULL DEFAULT 0,
  `academic_year` varchar(15) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `t_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `entered_by` varchar(100) DEFAULT NULL,
  `sem_status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deleted_discipline`
--

INSERT INTO `deleted_discipline` (`deleted_id`, `s_id`, `sreg_no`, `s_name`, `year`, `batch`, `dept`, `entry_date`, `issue_id`, `status`, `close_date`, `occurrence`, `file_upload`, `action_taken`, `mentor`, `advisor`, `high_alert`, `academic_year`, `semester`, `t_id`, `remarks`, `entered_by`, `sem_status`) VALUES
(1, 45, '927623BCS001', 'Aarav', 'III', '2023-2027', 'CSE', '2025-11-20 00:00:00', 95, 'Pending', NULL, 1, NULL, 'warned', 'Dr. Meena', NULL, 0, '2025-2026', 5, 1, 'Seen in cafe', 'Mr.S.Nandhakumar', 0),
(2, 0, '927623BCS001', 'Aarav', 'III', '2023-2027', 'CSE', '2025-11-20 00:00:00', 95, 'Pending', NULL, 1, NULL, 'warned', 'Dr. Meena', NULL, 0, '2025-2026', 5, 1, 'Seen in cafe', 'Mr.S.Nandhakumar', 0),
(3, 25, '927622BCS011', 'Ahan', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 21, 'Closed', '2025-11-25 00:00:00', 1, 'discipline/normal_records/1764060088_IMG-20251025-WA0014.JPG', 'Allowed them to attend class with a warning.', 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(4, 0, '927622BCS011', 'Ahan', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 21, 'Closed', '2025-11-25 00:00:00', 1, 'discipline/normal_records/1764060088_IMG-20251025-WA0014.JPG', 'Allowed them to attend class with a warning.', 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0);

-- --------------------------------------------------------

--
-- Table structure for table `high_alert`
--

CREATE TABLE `high_alert` (
  `h_id` bigint(20) UNSIGNED NOT NULL,
  `sreg_no` varchar(255) NOT NULL,
  `enquiry_date` datetime DEFAULT NULL,
  `suspension_sdate` datetime DEFAULT NULL,
  `suspension_edate` datetime DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `s_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `high_alert`
--

INSERT INTO `high_alert` (`h_id`, `sreg_no`, `enquiry_date`, `suspension_sdate`, `suspension_edate`, `reason`, `s_id`) VALUES
(11, '927623BCS001', '2025-11-20 00:00:00', '2025-11-21 00:00:00', '2025-12-20 00:00:00', 'Ragging', 44),
(12, '927623BAD003', '2025-11-26 00:00:00', '2025-12-01 00:00:00', NULL, '', 54),
(13, '927623BAD003', '2025-11-20 00:00:00', '2025-11-01 00:00:00', NULL, '', 55);

-- --------------------------------------------------------

--
-- Table structure for table `issue_table`
--

CREATE TABLE `issue_table` (
  `i_id` bigint(20) UNSIGNED NOT NULL,
  `issue_name` varchar(255) NOT NULL,
  `i_status` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issue_table`
--

INSERT INTO `issue_table` (`i_id`, `issue_name`, `i_status`) VALUES
(17, 'Mobile Usage', 1),
(18, 'Bunking', 0),
(19, 'Late Comer', 1),
(20, 'Improper Dress Code', 1),
(21, 'Beard Unshaven', 1),
(22, 'Student Conflict', 1),
(23, 'Student Misconduct', 1),
(91, 'highalert', 0),
(92, 'time based', 0),
(93, 'Others', 0),
(95, 'Timebased', 1),
(111, 'Unauthorized roaming', 1);

-- --------------------------------------------------------

--
-- Table structure for table `regular_discipline`
--

CREATE TABLE `regular_discipline` (
  `s_id` bigint(20) UNSIGNED NOT NULL,
  `sreg_no` varchar(255) NOT NULL,
  `s_name` varchar(255) NOT NULL,
  `year` varchar(4) NOT NULL,
  `batch` varchar(20) NOT NULL,
  `dept` varchar(255) NOT NULL,
  `entry_date` datetime NOT NULL,
  `issue_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('Closed','Pending') DEFAULT 'Pending',
  `close_date` datetime DEFAULT NULL,
  `occurrence` bigint(20) DEFAULT NULL,
  `file_upload` varchar(255) DEFAULT NULL,
  `action_taken` varchar(255) DEFAULT NULL,
  `mentor` varchar(255) DEFAULT NULL,
  `advisor` varchar(255) DEFAULT NULL,
  `high_alert` tinyint(1) NOT NULL DEFAULT 0,
  `academic_year` varchar(15) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `t_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `entered_by` varchar(100) DEFAULT NULL,
  `sem_status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `regular_discipline`
--

INSERT INTO `regular_discipline` (`s_id`, `sreg_no`, `s_name`, `year`, `batch`, `dept`, `entry_date`, `issue_id`, `status`, `close_date`, `occurrence`, `file_upload`, `action_taken`, `mentor`, `advisor`, `high_alert`, `academic_year`, `semester`, `t_id`, `remarks`, `entered_by`, `sem_status`) VALUES
(9, '927623BAD002', 'Kavin ', 'III', '2023-2027', 'AIDS', '2025-11-19 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Rajesh', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(10, '927623BCS002', 'Priya Sharma', 'III', '2023-2027', 'CSE', '2025-11-19 00:00:00', 17, 'Closed', '2025-11-24 00:00:00', 1, 'discipline/normal_records1763977651_Screenshot2025-11-20210146.png', 'Collected phones from student', 'Dr. Meena', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(11, '927622BCS001', 'Aditya', 'IV', '2022-2026', 'CSE', '2025-11-19 00:00:00', 20, 'Pending', NULL, 1, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(12, '927622BCS002', 'Shreya', 'IV', '2022-2026', 'CSE', '2025-11-19 00:00:00', 95, 'Pending', NULL, 1, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 7, 2, 'Cafe', 'Mr.S.Nandhakumar', 0),
(13, '927623BIT001', 'Divya Ramesh', 'III', '2023-2027', 'IT', '2025-11-19 00:00:00', 20, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(14, '927623BIT002', 'Vignesh S', 'III', '2023-2027', 'IT', '2025-11-19 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(15, '927622BIT001', 'Snehal R', 'IV', '2022-2026', 'IT', '2025-11-19 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(16, '927622BIT002', 'Abhishek M', 'IV', '2022-2026', 'IT', '2025-11-19 00:00:00', 95, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 7, 1, 'Canteen', 'Mr.S.Nandhakumar', 0),
(17, '927623BAD001', 'Sahana Murthy', 'III', '2023-2027', 'AIDS', '2025-11-19 00:00:00', 19, 'Pending', NULL, 1, NULL, NULL, 'Dr. Rajesh', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(18, '927623BAD002', 'Kavin Raj', 'III', '2023-2027', 'AIDS', '2025-11-19 00:00:00', 21, 'Pending', NULL, 2, NULL, NULL, 'Dr. Rajesh', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(19, '927622BAD001', 'Ishaan P', 'IV', '2022-2026', 'AIDS', '2025-11-19 00:00:00', 95, 'Pending', NULL, 1, NULL, NULL, 'Dr. Rajesh', NULL, 0, '2025-2026', 7, 4, 'APJ block', 'Mr.K.Kalaiarasan', 0),
(20, '927622BAD002', 'Neha S', 'IV', '2022-2026', 'AIDS', '2025-11-19 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Rajesh', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(21, '927623BAM001', 'Mithun K', 'III', '2023-2027', 'AIML', '2025-11-19 00:00:00', 21, 'Pending', NULL, 1, NULL, NULL, 'Dr. Latha', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(22, '927623BAM002', 'Preethi S', 'III', '2023-2027', 'AIML', '2025-11-19 00:00:00', 19, 'Pending', NULL, 1, NULL, NULL, 'Dr. Latha', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(23, '927622BAM001', 'Pranav K', 'IV', '2022-2026', 'AIML', '2025-11-19 00:00:00', 95, 'Pending', NULL, 1, NULL, NULL, 'Dr. Latha', NULL, 0, '2025-2026', 7, 1, 'Cafe', 'Mr.K.Kalaiarasan', 0),
(24, '927622BAM002', 'Harini RK', 'IV', '2022-2026', 'AIML', '2025-11-19 00:00:00', 19, 'Pending', NULL, 1, NULL, NULL, 'Dr.Nithyasri', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(26, '927622BCS012', 'Liyana', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 17, 'Closed', '2025-11-24 00:00:00', 1, 'discipline/normal_records/1763979293_Screenshot2025-11-05140929.png', 'Warned', 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(27, '927622BCS013', 'Reyhan', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 20, 'Pending', NULL, 1, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(28, '927622BIT011', 'Krithi', 'IV', '2022-2026', 'IT', '2025-11-20 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(29, '927622BIT012', 'Eshan', 'IV', '2022-2026', 'IT', '2025-11-20 00:00:00', 95, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 7, 3, 'Canteen', 'Mr.S.Nandhakumar', 0),
(30, '927624BCS001', 'Meghana D', 'II', '2024-2028', 'CSE', '2025-11-20 00:00:00', 19, 'Pending', NULL, 1, NULL, 'Informed parents about the student’s late arrival', 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(31, '927624BAM001', 'Sanjana R', 'II', '2024-2028', 'AIML', '2025-11-20 00:00:00', 95, 'Pending', NULL, 1, NULL, NULL, 'Dr. Latha', NULL, 0, '2025-2026', 3, 3, 'Seen in Canteen', 'Mr.K.Kalaiarasan', 0),
(32, '927622BCS002', 'Shreya Nair', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 95, 'Closed', '2025-11-24 00:00:00', 2, 'discipline/1763973552_WhatsAppImage2025-11-18at07.24.521410d9b8.jpg', 'Informed to parents', 'Dr. Meena', NULL, 0, '2025-2026', 7, 4, 'Hostel', 'Mr.K.Kalaiarasan', 0),
(33, '927624BEC001', 'Harini P', 'II', '2024-2028', 'ECE', '2025-11-20 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Karthika', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(34, '927624BME001', 'Vivek S', 'II', '2024-2028', 'Mechanical', '2025-11-20 00:00:00', 22, 'Pending', NULL, 1, NULL, NULL, 'Dr. Venkat', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(35, '927624BIT001', 'Deepak T', 'II', '2024-2028', 'IT', '2025-11-20 00:00:00', 19, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(36, '927624BIT002', 'Varsha M', 'II', '2024-2028', 'IT', '2025-11-20 00:00:00', 20, 'Pending', NULL, 1, NULL, NULL, 'Dr. Nirmala', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(37, '927623BCS002', 'Priya ', 'III', '2023-2027', 'CSE', '2025-11-20 00:00:00', 17, 'Closed', '2025-11-20 00:00:00', 2, 'uploads/1763622974_1763612930letter-cdh.jpg', 'Mobile phone seized', 'Dr. Meena', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(38, '927622BCS002', 'Shreya', 'IV', '2022-2026', 'CSE', '2025-11-18 00:00:00', 17, 'Closed', '2025-11-20 00:00:00', 3, 'uploads/1763627443_1763541672letterfordiscipline.jpg', 'Mobile phone seized', 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(39, '927622BCS012', 'Liyana', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 21, 'Pending', NULL, 2, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(40, '927622BCS012', 'Reyhan', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 19, 'Pending', NULL, 3, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.K.Kalaiarasan', 0),
(41, '927622BCS002', 'Shreya', 'IV', '2022-2026', 'CSE', '2025-11-20 00:00:00', 17, 'Closed', '2025-11-24 00:00:00', 4, '/discipline/1763973603_istockphoto-1478379224-612x612.jpg', 'warned', 'Dr. Meena', NULL, 0, '2025-2026', 7, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(43, '927623BAD003', 'Nisha R', 'III', '2023-2027', 'AIDS', '2025-11-20 00:00:00', 17, 'Pending', NULL, 1, NULL, NULL, 'Dr. Rajesh', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(44, '927623BCS001', 'Aarav', 'III', '2023-2027', 'CSE', '2025-11-20 00:00:00', NULL, '', NULL, NULL, 'uploads/high_alerts/1763630261_1763569910_1760510762letter1.jpeg', 'Suspended', 'Dr. Meena', 'Nithyasri', 1, '2025-2026', 5, NULL, NULL, NULL, 0),
(46, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-14 00:00:00', 21, 'Pending', NULL, 1, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(47, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-15 00:00:00', 20, 'Pending', NULL, 2, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(48, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-16 00:00:00', 19, 'Pending', NULL, 3, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(49, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-17 00:00:00', 17, 'Pending', NULL, 4, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(50, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-18 00:00:00', 22, 'Pending', NULL, 5, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(51, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-19 00:00:00', 23, 'Pending', NULL, 6, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 3, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(52, '927624BCS002', 'Nitin R', 'II', '2024-2028', 'CSE', '2025-11-20 00:00:00', 95, 'Closed', '2025-11-20 00:00:00', 7, 'uploads/1763652669_1763533769IMG-20251113-WA00051.jpg', 'Called parent', 'Dr. Meena', NULL, 0, '2025-2026', 3, 2, 'Canteen', 'Mr.S.Nandhakumar', 0),
(53, '927623BAM009', 'DEEKSHITA S', 'III', '2023-2027', 'AIML', '2025-11-21 00:00:00', 22, 'Pending', NULL, 1, NULL, NULL, 'Dr.S.BHARANI NAYAGI', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.S.Nandhakumar', 0),
(54, '927623BAD003', 'Nisha R', 'III', '2023-2027', 'AIDS', '2025-11-25 00:00:00', NULL, '', NULL, NULL, '/discipline/high_alerts/1763972776_Discipline_Report_20-11-2025__1_.pdf', '', 'Dr. Rajesh', '', 1, '2025-2026', 5, NULL, NULL, NULL, 0),
(55, '927623BAD003', 'Nisha R', 'III', '2023-2027', 'AIDS', '2025-11-14 00:00:00', NULL, '', NULL, NULL, 'discipline/high_alerts/1763972936_istockphoto-1478379224-612x612.jpg', '', 'Dr. Rajesh', '', 1, '2025-2026', 5, NULL, NULL, NULL, 0),
(56, '927623BCS001', 'Aarav', 'III', '2023-2027', 'CSE', '2025-11-24 00:00:00', 111, 'Closed', '2025-11-24 00:00:00', 1, 'discipline/1763975192_ml.jpg', 'warned', 'Dr. Meena', NULL, 0, '2025-2026', 5, 1, 'apj', 'Mr.S.Nandhakumar', 0),
(57, '927623BCS003', 'Rahul', 'III', '2023-2027', 'CSE', '2025-11-24 00:00:00', 23, 'Pending', NULL, 1, NULL, NULL, 'Dr. Meena', NULL, 0, '2025-2026', 5, NULL, NULL, 'Mr.S.Nandhakumar', 0);

--
-- Triggers `regular_discipline`
--
DELIMITER $$
CREATE TRIGGER `tigger_set_year_before_update` BEFORE UPDATE ON `regular_discipline` FOR EACH ROW BEGIN
    SET NEW.year = CASE
        WHEN NEW.batch = '2022-2026' THEN 'IV'
        WHEN NEW.batch = '2023-2027' THEN 'III'
        WHEN NEW.batch = '2024-2028' THEN 'II'
        WHEN NEW.batch = '2025-2029' THEN 'I'
        ELSE NEW.year
    END;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_move_to_deleted` BEFORE DELETE ON `regular_discipline` FOR EACH ROW BEGIN
    INSERT INTO deleted_discipline
    (
        sreg_no, s_name, year, batch, dept, entry_date,
        issue_id, status, close_date, occurrence, file_upload,
        action_taken, mentor, advisor, high_alert, academic_year,
        semester, t_id, remarks, entered_by
    )
    VALUES
    (
        OLD.sreg_no, OLD.s_name, OLD.year, OLD.batch, OLD.dept, OLD.entry_date,
        OLD.issue_id, OLD.status, OLD.close_date, OLD.occurrence, OLD.file_upload,
        OLD.action_taken, OLD.mentor, OLD.advisor, OLD.high_alert, OLD.academic_year,
        OLD.semester, OLD.t_id, OLD.remarks, OLD.entered_by
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trig_set_year_before_update` BEFORE UPDATE ON `regular_discipline` FOR EACH ROW BEGIN
    SET NEW.year = CASE
        WHEN NEW.batch = '2022-2026' THEN 'IV'
        WHEN NEW.batch = '2023-2027' THEN 'III'
        WHEN NEW.batch = '2024-2028' THEN 'II'
        WHEN NEW.batch = '2025-2029' THEN 'I'
        ELSE NEW.year
    END;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trigger_set_year_before_update` BEFORE UPDATE ON `regular_discipline` FOR EACH ROW BEGIN
    SET NEW.year = CASE
        WHEN NEW.batch = '2022-2026' THEN 'IV'
        WHEN NEW.batch = '2023-2027' THEN 'III'
        WHEN NEW.batch = '2024-2028' THEN 'II'
        WHEN NEW.batch = '2025-2029' THEN 'I'
        ELSE NEW.year
    END;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `facbefore` int(11) NOT NULL,
  `fac_id` varchar(50) NOT NULL,
  `fac_name` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `designation` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `additional_role` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`facbefore`, `fac_id`, `fac_name`, `department`, `status`, `designation`, `role`, `pass`, `additional_role`, `created_at`) VALUES
(1, '123456', 'Nandhakumar', 'DD', 1, 'Assistant Professor', 'staff', '123456', 'Discipline Coordinator', '2025-11-20 23:43:41'),
(2, 'CSE001', 'Kalaiarasan', 'CSE', 1, 'Assistant Professor', 'staff', 'CSE001', 'Staff', '2025-11-21 01:54:12');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `uid` int(11) NOT NULL,
  `sid` varchar(100) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `batch` varchar(20) NOT NULL,
  `dept` varchar(100) NOT NULL,
  `section` varchar(20) DEFAULT NULL,
  `mentor` varchar(100) DEFAULT NULL,
  `status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`uid`, `sid`, `sname`, `batch`, `dept`, `section`, `mentor`, `status`) VALUES
(1, '927623BCS001', 'Aarav', '2023-2027', 'CSE', 'A', 'Dr. Meena', 1),
(2, '927623BCS002', 'Priya', '2023-2027', 'CSE', 'B', 'Dr. Meena', 0),
(3, '927623BCS003', 'Rahul', '2023-2027', 'CSE', 'A', 'Dr. Meena', 0),
(4, '927623BCS004', 'Sneha', '2023-2027', 'CSE', 'B', 'Dr. Meena', 0),
(5, '927623BCS005', 'Karthik', '2023-2027', 'CSE', 'A', 'Dr. Meena', 0),
(6, '927623BIT001', 'Divya Ramesh', '2023-2027', 'IT', 'A', 'Dr. Nirmala', 0),
(7, '927623BIT002', 'Vignesh S', '2023-2027', 'IT', 'B', 'Dr. Nirmala', 0),
(8, '927623BIT003', 'Keerthana Raj', '2023-2027', 'IT', 'A', 'Dr. Nirmala', 0),
(9, '927623BIT004', 'Manoj', '2023-2027', 'IT', 'B', 'Dr. Nirmala', 0),
(10, '927623BIT005', 'Lavanya Devi', '2023-2027', 'IT', 'A', 'Dr. Nirmala', 0),
(11, '927623BAD001', 'Sahana Murthy', '2023-2027', 'AIDS', 'A', 'Dr. Rajesh', 0),
(12, '927623BAD002', 'Kavin Raj', '2023-2027', 'AIDS', 'B', 'Dr. Rajesh', 0),
(13, '927623BAD003', 'Nisha R', '2023-2027', 'AIDS', 'A', 'Dr. Rajesh', 0),
(14, '927623BAD004', 'Rohit Kumar', '2023-2027', 'AIDS', 'B', 'Dr. Rajesh', 0),
(15, '927623BAD005', 'Deepika M', '2023-2027', 'AIDS', 'A', 'Dr. Rajesh', 0),
(16, '927623BAM001', 'Mithun K', '2023-2027', 'AIML', 'A', 'Dr. Latha', 0),
(17, '927623BAM002', 'Preethi S', '2023-2027', 'AIML', 'B', 'Dr. Latha', 0),
(18, '927623BAM003', 'Ravi', '2023-2027', 'AIML', 'A', 'Dr. Latha', 0),
(19, '927623BAM004', 'Ananya G', '2023-2027', 'AIML', 'B', 'Dr. Latha', 0),
(20, '927623BAM005', 'Sujith R', '2023-2027', 'AIML', 'A', 'Dr. Latha', 0),
(21, '927623BME001', 'Arun Prakash', '2023-2027', 'Mechanical', 'A', 'Dr. Venkat', 0),
(22, '927623BME002', 'Harini S', '2023-2027', 'Mechanical', 'B', 'Dr. Venkat', 0),
(23, '927623BME003', 'Suresh', '2023-2027', 'Mechanical', 'A', 'Dr. Venkat', 0),
(24, '927623BME004', 'Meena R', '2023-2027', 'Mechanical', 'B', 'Dr. Venkat', 0),
(25, '927623BME005', 'Ramesh K', '2023-2027', 'Mechanical', 'A', 'Dr. Venkat', 0),
(26, '927623BEC001', 'Gayathri M', '2023-2027', 'ECE', 'A', 'Dr. Karthika', 0),
(27, '927623BEC002', 'Sanjay R', '2023-2027', 'ECE', 'B', 'Dr. Karthika', 0),
(28, '927623BEC003', 'Janani P', '2023-2027', 'ECE', 'C', 'Dr. Karthika', 0),
(29, '927623BEC004', 'Vishnu K', '2023-2027', 'ECE', 'D', 'Dr. Karthika', 0),
(30, '927623BEC005', 'Ishita M', '2023-2027', 'ECE', 'A', 'Dr. Karthika', 0),
(31, '927623BEC006', 'Akash T', '2023-2027', 'ECE', 'B', 'Dr. Karthika', 0),
(32, '927623BEC007', 'Pavithra R', '2023-2027', 'ECE', 'C', 'Dr. Karthika', 0),
(33, '927623BEC008', 'Gokul S', '2023-2027', 'ECE', 'D', 'Dr. Karthika', 0),
(34, '927623BEE001', 'Monika J', '2023-2027', 'EEE', 'A', 'Dr. Kumar', 0),
(35, '927623BEE002', 'Vimal Raj', '2023-2027', 'EEE', 'B', 'Dr. Kumar', 0),
(36, '927623BEE003', 'Lakshmi V', '2023-2027', 'EEE', 'A', 'Dr. Kumar', 0),
(37, '927623BEE004', 'Naveen S', '2023-2027', 'EEE', 'B', 'Dr. Kumar', 0),
(38, '927623BEE005', 'Sandhya R', '2023-2027', 'EEE', 'A', 'Dr. Kumar', 0),
(39, '927623BCE001', 'Ajay K', '2023-2027', 'Civil', 'A', 'Dr. Bala', 0),
(40, '927623BCE002', 'Revathi M', '2023-2027', 'Civil', 'B', 'Dr. Bala', 0),
(41, '927623BCE003', 'Dinesh P', '2023-2027', 'Civil', 'A', 'Dr. Bala', 0),
(42, '927623BCE004', 'Swathi L', '2023-2027', 'Civil', 'B', 'Dr. Bala', 0),
(43, '927623BCE005', 'Vijay R', '2023-2027', 'Civil', 'A', 'Dr. Bala', 0),
(44, '927622BCS001', 'Aditya Menon', '2022-2026', 'CSE', 'A', 'Dr. Meena', 0),
(45, '927622BCS002', 'Shreya Nair', '2022-2026', 'CSE', 'B', 'Dr. Meena', 0),
(46, '927622BCS003', 'Rohan Das', '2022-2026', 'CSE', 'A', 'Dr. Meena', 0),
(47, '927622BIT001', 'Snehal R', '2022-2026', 'IT', 'A', 'Dr. Nirmala', 0),
(48, '927622BIT002', 'Abhishek M', '2022-2026', 'IT', 'B', 'Dr. Nirmala', 0),
(49, '927622BAD001', 'Ishaan P', '2022-2026', 'AIDS', 'A', 'Dr. Rajesh', 0),
(50, '927622BAD002', 'Neha S', '2022-2026', 'AIDS', 'B', 'Dr. Rajesh', 0),
(51, '927622BAM001', 'Pranav K', '2022-2026', 'AIML', 'A', 'Dr. Latha', 0),
(52, '927622BME001', 'Karthika V', '2022-2026', 'Mechanical', 'A', 'Dr. Venkat', 0),
(53, '927622BEC001', 'Arvind R', '2022-2026', 'ECE', 'A', 'Dr. Karthika', 0),
(54, '927624BCS001', 'Meghana D', '2024-2028', 'CSE', 'A', 'Dr. Meena', 0),
(55, '927624BCS002', 'Nitin R', '2024-2028', 'CSE', 'B', 'Dr. Meena', 0),
(56, '927624BCS003', 'Aishwarya S', '2024-2028', 'CSE', 'A', 'Dr. Meena', 0),
(57, '927624BIT001', 'Deepak T', '2024-2028', 'IT', 'A', 'Dr. Nirmala', 0),
(58, '927624BIT002', 'Varsha M', '2024-2028', 'IT', 'B', 'Dr. Nirmala', 0),
(59, '927624BAD001', 'Harish K', '2024-2028', 'AIDS', 'A', 'Dr. Rajesh', 0),
(60, '927624BAD002', 'Keerthi L', '2024-2028', 'AIDS', 'B', 'Dr. Rajesh', 0),
(61, '927624BAM001', 'Sanjana R', '2024-2028', 'AIML', 'A', 'Dr. Latha', 0),
(62, '927624BME001', 'Vivek S', '2024-2028', 'Mechanical', 'A', 'Dr. Venkat', 0),
(63, '927624BEC001', 'Harini P', '2024-2028', 'ECE', 'A', 'Dr. Karthika', 0),
(64, '927622BAM002', 'Harini RK', '2022-2026', 'AIML', 'B', 'Dr.Nithyasri', 0),
(65, '927622BCS011', 'Ahan', '2022-2026', 'CSE', 'A', 'Dr. Meena', 0),
(66, '927622BCS012', 'Liyana', '2022-2026', 'CSE', 'B', 'Dr. Meena', 0),
(67, '927622BCS013', 'Reyhan', '2022-2026', 'CSE', 'A', 'Dr. Meena', 0),
(68, '927622BCS014', 'Mira', '2022-2026', 'CSE', 'B', 'Dr. Meena', 0),
(69, '927622BCS015', 'Darshan', '2022-2026', 'CSE', 'A', 'Dr. Meena', 0),
(70, '927622BIT011', 'Krithi', '2022-2026', 'IT', 'A', 'Dr. Nirmala', 0),
(71, '927622BIT012', 'Eshan', '2022-2026', 'IT', 'B', 'Dr. Nirmala', 0),
(72, '927622BIT013', 'Mohana', '2022-2026', 'IT', 'A', 'Dr. Nirmala', 0),
(73, '927622BIT014', 'Ritvik', '2022-2026', 'IT', 'B', 'Dr. Nirmala', 0),
(74, '927622BIT015', 'Vaidehi', '2022-2026', 'IT', 'A', 'Dr. Nirmala', 0),
(75, '927622BAD011', 'Aariv', '2022-2026', 'AIDS', 'A', 'Dr. Rajesh', 0),
(76, '927622BAD012', 'Sanvi', '2022-2026', 'AIDS', 'B', 'Dr. Rajesh', 0),
(77, '927622BAD013', 'Devansh', '2022-2026', 'AIDS', 'A', 'Dr. Rajesh', 0),
(78, '927622BAD014', 'Iraa', '2022-2026', 'AIDS', 'B', 'Dr. Rajesh', 0),
(79, '927622BAD015', 'Aakesh', '2022-2026', 'AIDS', 'A', 'Dr. Rajesh', 0),
(80, '927622BAM011', 'Zara', '2022-2026', 'AIML', 'A', 'Dr. Latha', 0),
(81, '927622BAM012', 'Vivaan', '2022-2026', 'AIML', 'B', 'Dr. Latha', 0),
(82, '927622BAM013', 'Nairiti', '2022-2026', 'AIML', 'A', 'Dr. Latha', 0),
(83, '927622BAM014', 'Eeshan', '2022-2026', 'AIML', 'B', 'Dr. Latha', 0),
(84, '927622BAM015', 'Larisa', '2022-2026', 'AIML', 'A', 'Dr. Latha', 0),
(85, '927622BME011', 'Harvin', '2022-2026', 'Mechanical', 'A', 'Dr. Venkat', 0),
(86, '927622BME012', 'Niyara', '2022-2026', 'Mechanical', 'B', 'Dr. Venkat', 0),
(87, '927622BME013', 'Pranith', '2022-2026', 'Mechanical', 'A', 'Dr. Venkat', 0),
(88, '927622BME014', 'Ojal', '2022-2026', 'Mechanical', 'B', 'Dr. Venkat', 0),
(89, '927622BME015', 'Ronav', '2022-2026', 'Mechanical', 'A', 'Dr. Venkat', 0),
(90, '927622BEC011', 'Aadhira', '2022-2026', 'ECE', 'A', 'Dr. Karthika', 0),
(91, '927622BEC012', 'Reyansh', '2022-2026', 'ECE', 'B', 'Dr. Karthika', 0),
(92, '927622BEC013', 'Mahika', '2022-2026', 'ECE', 'C', 'Dr. Karthika', 0),
(93, '927622BEC014', 'Viaan', '2022-2026', 'ECE', 'D', 'Dr. Karthika', 0),
(94, '927622BEC015', 'Taara', '2022-2026', 'ECE', 'A', 'Dr. Karthika', 0),
(95, '927622BEC016', 'Abeer', '2022-2026', 'ECE', 'B', 'Dr. Karthika', 0),
(96, '927622BEC017', 'Ilara', '2022-2026', 'ECE', 'C', 'Dr. Karthika', 0),
(97, '927622BEC018', 'Samay', '2022-2026', 'ECE', 'D', 'Dr. Karthika', 0),
(98, '927622BEE011', 'Hridaan', '2022-2026', 'EEE', 'A', 'Dr. Kumar', 0),
(99, '927622BEE012', 'Myra', '2022-2026', 'EEE', 'B', 'Dr. Kumar', 0),
(100, '927622BEE013', 'Sarit', '2022-2026', 'EEE', 'A', 'Dr. Kumar', 0),
(101, '927622BEE014', 'Reeva', '2022-2026', 'EEE', 'B', 'Dr. Kumar', 0),
(102, '927622BEE015', 'Kiaan', '2022-2026', 'EEE', 'A', 'Dr. Kumar', 0),
(103, '927622BCE011', 'Pranay', '2022-2026', 'Civil', 'A', 'Dr. Bala', 0),
(104, '927622BCE012', 'Lahari', '2022-2026', 'Civil', 'B', 'Dr. Bala', 0),
(105, '927622BCE013', 'Ehan', '2022-2026', 'Civil', 'A', 'Dr. Bala', 0),
(106, '927622BCE014', 'Suhani', '2022-2026', 'Civil', 'B', 'Dr. Bala', 0),
(107, '927622BCE015', 'Aarish', '2022-2026', 'Civil', 'A', 'Dr. Bala', 0),
(108, '927623BAM009', 'DEEKSHITA S', '2023-2027', 'AIML', 'A', 'Dr.S.BHARANI NAYAGI', 0);

-- --------------------------------------------------------

--
-- Table structure for table `timing_table`
--

CREATE TABLE `timing_table` (
  `t_id` bigint(20) UNSIGNED NOT NULL,
  `timing_name` varchar(255) NOT NULL,
  `t_status` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timing_table`
--

INSERT INTO `timing_table` (`t_id`, `timing_name`, `t_status`) VALUES
(1, '09:00 AM - 09:20 AM', 1),
(2, '11:05 AM - 11:20 AM', 1),
(3, '02:00 PM - 02:20 PM', 1),
(4, '04:20 PM - 04:40 PM', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assigned_staff`
--
ALTER TABLE `assigned_staff`
  ADD PRIMARY KEY (`d_assign_id`),
  ADD KEY `fk_assigned_staff_staff` (`d_staff_id`);

--
-- Indexes for table `deleted_discipline`
--
ALTER TABLE `deleted_discipline`
  ADD PRIMARY KEY (`deleted_id`);

--
-- Indexes for table `high_alert`
--
ALTER TABLE `high_alert`
  ADD PRIMARY KEY (`h_id`),
  ADD KEY `fk_highalert_regular` (`s_id`);

--
-- Indexes for table `issue_table`
--
ALTER TABLE `issue_table`
  ADD PRIMARY KEY (`i_id`),
  ADD UNIQUE KEY `issue_name` (`issue_name`);

--
-- Indexes for table `regular_discipline`
--
ALTER TABLE `regular_discipline`
  ADD PRIMARY KEY (`s_id`),
  ADD KEY `idx_sreg_no` (`sreg_no`),
  ADD KEY `idx_batch` (`batch`),
  ADD KEY `idx_issue_id` (`issue_id`),
  ADD KEY `idx_occurence` (`occurrence`),
  ADD KEY `idx_mentor` (`mentor`),
  ADD KEY `fk_timing_id` (`t_id`),
  ADD KEY `sem_status_idx` (`sem_status`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`facbefore`),
  ADD UNIQUE KEY `fac_id` (`fac_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`uid`),
  ADD KEY `idx_sid` (`sid`);

--
-- Indexes for table `timing_table`
--
ALTER TABLE `timing_table`
  ADD PRIMARY KEY (`t_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assigned_staff`
--
ALTER TABLE `assigned_staff`
  MODIFY `d_assign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `deleted_discipline`
--
ALTER TABLE `deleted_discipline`
  MODIFY `deleted_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `high_alert`
--
ALTER TABLE `high_alert`
  MODIFY `h_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `issue_table`
--
ALTER TABLE `issue_table`
  MODIFY `i_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `regular_discipline`
--
ALTER TABLE `regular_discipline`
  MODIFY `s_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `facbefore` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `timing_table`
--
ALTER TABLE `timing_table`
  MODIFY `t_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `high_alert`
--
ALTER TABLE `high_alert`
  ADD CONSTRAINT `fk_highalert_regular` FOREIGN KEY (`s_id`) REFERENCES `regular_discipline` (`s_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `regular_discipline`
--
ALTER TABLE `regular_discipline`
  ADD CONSTRAINT `fk_regular_issue` FOREIGN KEY (`issue_id`) REFERENCES `issue_table` (`i_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_timing_id` FOREIGN KEY (`t_id`) REFERENCES `timing_table` (`t_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
