-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2026 at 07:29 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clearance_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `section` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_username`, `full_name`, `section`, `password`) VALUES
(0, 'marion', 'MARION NDAMBUKI', 'C.R.E', '1234'),
(1, 'agnesadhiambo', 'AGNES ADHIAMBO', 'Computer Studies', '1234'),
(2, 'kitonga', 'MR KITONGA', 'Mathematics', '1234'),
(3, 'jemimah', 'JEMIMAH MBITHI', 'English', '1234'),
(4, 'katumo', 'MAGDALINE KATUMO', 'Chemistry', '1234'),
(5, 'eliza', 'ELIZABETH MUTINDA', 'Biology', '1234'),
(10, 'catherine', 'CATHERINE MUTINDA', 'Physics', '1234'),
(11, 'mbolo', 'MICHAEL MBOLO', 'Business Studies', '1234'),
(12, 'ann', 'ANNAH KARUFIU', 'Agriculture', '1234'),
(13, 'nicholas', 'NICHOLAS MWANZIA', 'Kiswahili', '1234'),
(14, 'cynthia', 'CYNTHIA MWIKALI', 'Accounts', '1234'),
(15, 'allan', 'ALLAN KIPLIMO', 'Library', '1234'),
(16, 'joan', 'JOAN MWARE', 'History', '1234'),
(17, 'guto', 'DAMARIS GUTO', 'Geography', '1234'),
(18, 'munywoki', 'SERAH MUNYWOKI', 'Boarding', '1234'),
(23, 'emmy', 'EMMY WAMBUI', 'Home Science', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `kcse_year` year(4) NOT NULL,
  `password` varchar(100) NOT NULL,
  `requested` enum('no','yes') DEFAULT 'no',
  `mathematics_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `mathematics_remark` varchar(255) DEFAULT NULL,
  `english_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `english_remark` varchar(255) DEFAULT NULL,
  `kiswahili_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `kiswahili_remark` varchar(255) DEFAULT NULL,
  `chemistry_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `chemistry_remark` varchar(255) DEFAULT NULL,
  `biology_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `biology_remark` varchar(255) DEFAULT NULL,
  `physics_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `physics_remark` varchar(255) DEFAULT NULL,
  `agriculture_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `agriculture_remark` varchar(255) DEFAULT NULL,
  `business_studies_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `business_studies_remark` varchar(255) DEFAULT NULL,
  `home_science_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `home_science_remark` varchar(255) DEFAULT NULL,
  `computer_studies_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `computer_studies_remark` varchar(255) DEFAULT NULL,
  `geography_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `geography_remark` varchar(255) DEFAULT NULL,
  `history_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `history_remark` varchar(255) DEFAULT NULL,
  `cre_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `cre_remark` varchar(255) DEFAULT NULL,
  `library_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `library_remark` varchar(255) DEFAULT NULL,
  `accounts_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `accounts_remark` varchar(255) DEFAULT NULL,
  `boarding_status` enum('pending','cleared','rejected') DEFAULT 'pending',
  `boarding_remark` varchar(255) DEFAULT NULL,
  `final_status` enum('pending','cleared') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `admission_no`, `full_name`, `kcse_year`, `password`, `requested`, `mathematics_status`, `mathematics_remark`, `english_status`, `english_remark`, `kiswahili_status`, `kiswahili_remark`, `chemistry_status`, `chemistry_remark`, `biology_status`, `biology_remark`, `physics_status`, `physics_remark`, `agriculture_status`, `agriculture_remark`, `business_studies_status`, `business_studies_remark`, `home_science_status`, `home_science_remark`, `computer_studies_status`, `computer_studies_remark`, `geography_status`, `geography_remark`, `history_status`, `history_remark`, `cre_status`, `cre_remark`, `library_status`, `library_remark`, `accounts_status`, `accounts_remark`, `boarding_status`, `boarding_remark`, `final_status`) VALUES
(1, '3000', 'ABIGAEL NJOKI', '2025', '1234', 'yes', 'cleared', NULL, 'cleared', '', 'cleared', '', 'cleared', '', 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared', '', 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared', NULL, 'cleared'),
(2, '3448', 'BEATRICE KATUMBI', '2025', '1234', 'yes', 'cleared', '', 'pending', '', 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'cleared', '', 'pending', NULL, 'cleared', '', 'pending', NULL, 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending'),
(3, '3388', 'ROSE MUTHEU', '2025', '1234', 'yes', 'cleared', '', 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'cleared', '', 'pending', NULL, 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending'),
(4, '3429', 'LYNE ACHIENG', '2025', '1234', 'yes', 'cleared', '', 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'cleared', '', 'pending', NULL, 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending'),
(5, '3375', 'MITCHEL', '2025', '1234', 'yes', 'cleared', '', 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'pending', NULL, 'cleared', '', 'pending', NULL, 'cleared', '', 'pending', NULL, 'pending', NULL, 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `staff_username` (`staff_username`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `admission_no` (`admission_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
