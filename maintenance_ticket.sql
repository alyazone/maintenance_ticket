-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 25, 2025 at 11:58 AM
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
-- Database: `maintenance_ticket`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postcode` varchar(20) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_name`, `email`, `department`, `telephone`, `address`, `city`, `postcode`, `state`) VALUES
(3, 'Petronas', 'petronas@gmail.com', 'HR Department', '1029293', 'titi, Selangor', 'Melawati', '34500', 'Kuala Lumpur'),
(4, 'majlis bandar raya', 'majlis@gmail.com', 'HR Department', '012939493', 'Kesuma, 43949, Malaysia', 'Beranang', '34799', 'Selangor'),
(6, 'Test1', 'test@gmail.com', 'HR DEPARTMENT', '01293839283', 'No. 4, jalan kesjudfsmsms', 'Beranang', '43700', 'Selangor');

-- --------------------------------------------------------

--
-- Table structure for table `csr_requests`
--

CREATE TABLE `csr_requests` (
  `id` int(11) NOT NULL,
  `csr_no` varchar(30) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `company` varchar(100) NOT NULL,
  `date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postcode` varchar(20) DEFAULT NULL,
  `status_of_call` varchar(100) DEFAULT NULL,
  `instruction_from` varchar(100) DEFAULT NULL,
  `service_rendered` text DEFAULT NULL,
  `engineer_remarks` text DEFAULT NULL,
  `completed` enum('Yes','No') DEFAULT 'No',
  `service_completed` varchar(255) DEFAULT NULL,
  `start_service` datetime DEFAULT NULL,
  `end_service` datetime DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `csr_requests`
--

INSERT INTO `csr_requests` (`id`, `csr_no`, `client_id`, `company`, `date`, `address`, `state`, `city`, `postcode`, `status_of_call`, `instruction_from`, `service_rendered`, `engineer_remarks`, `completed`, `service_completed`, `start_service`, `end_service`, `name`, `designation`) VALUES
(5, 'KSL/2025/CSR/00001', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'viviv', 'mrs riri', 'fjjdjdskdsk', 'ckdkdkfdf', 'Yes', 'dkndkdn', '2025-04-25 08:54:00', '2025-04-26 09:54:00', 'alya', 'internship'),
(6, 'K6X/2025/CSR/00001', 3, 'kaysix', '2025-04-24', 'titi, Selangor', 'Kuala Lumpur', 'Melawati', '34500', 'yutriri', 'mrs aminah', 'fjjfdjodf', 'sdifjdfidofr', 'No', 'njfjifofiofri', '2025-04-11 11:55:00', '2025-04-24 13:55:00', 'alya', 'internship'),
(7, 'KSL/2025/CSR/00002', 4, 'kyrol', '2025-04-25', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'toriir', 'mrs didi', 'fdffdjfdnif', 'fndlfnfdp', 'Yes', 'fjedjfedfde', '2025-04-25 11:57:00', '2025-04-26 11:57:00', 'alya', 'internship'),
(8, 'K6X/2025/CSR/00002', 6, 'kaysix', '2025-04-24', 'No. 4, jalan kesjudfsmsms', 'Selangor', 'Beranang', '43700', 'iyurir', 'mr abu', 'djdjdjd', 'jddjdkod', 'Yes', 'titit', '2025-04-24 08:59:00', '2025-04-24 12:59:00', 'alya', 'internship'),
(9, 'KSL/2025/CSR/00003', 6, 'kyrol', '2025-04-24', 'No. 4, jalan kesjudfsmsms', 'Selangor', 'Beranang', '43700', 'test123', 'ms alice', 'test123', 'test123', 'Yes', 'trst112', '2025-04-24 10:20:00', '2025-04-25 09:20:00', 'aliya', 'internship'),
(10, 'KSL/2025/CSR/00004', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'ffjkfk', 'mr ali', 'nrdknfdlfdn', 'dsldsls', 'Yes', 'dmdnd', '2025-04-25 00:24:00', '2025-04-25 14:21:00', 'alya', 'itnership'),
(11, 'K6X/2025/CSR/00003', 3, 'kaysix', '2025-04-26', 'titi, Selangor', 'Kuala Lumpur', 'Melawati', '34500', 'titi', 'mrs al', 'djdjdjo', 'dndklddlfn', 'Yes', 'ddkjdlod', '2025-04-25 12:23:00', '2025-04-25 09:23:00', 'mrs alya', 'internship'),
(12, 'KSL/2025/CSR/00005', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'jvndfkndflk', 'dslfdsnkf', 'dvldsnl', 'dsjvfsnlvk', 'Yes', 'ckn', '2025-04-19 15:36:00', '2025-04-25 15:36:00', 'alya', 'internship'),
(13, 'KSL/2025/CSR/00006', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'cndfln', 'nldsdjl', 'vnlvnlf', 'cmlvdcvl', 'Yes', 'dsjdsvj', '2025-04-23 15:56:00', '2025-04-24 15:56:00', 'alya', 'internship');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `ticket_id` varchar(30) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `requester_name` varchar(100) DEFAULT NULL,
  `requester_email` varchar(100) DEFAULT NULL,
  `requester_phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `category` enum('IT Hardware','Network / Internet / Security','Software / Application') DEFAULT NULL,
  `other_details` text DEFAULT NULL,
  `priority` enum('LOW','MEDIUM','HIGH') DEFAULT NULL,
  `issue_description` text DEFAULT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `company` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `ticket_id`, `client_id`, `requester_name`, `requester_email`, `requester_phone`, `department`, `category`, `other_details`, `priority`, `issue_description`, `request_date`, `company`) VALUES
(19, 'K6X/2025/CMR/00001', 3, 'testr1', 't1@gmail.com', '012939293', 'IT Department', 'Network / Internet / Security', '', 'MEDIUM', 'fmndffnffngkdkd', '2025-04-23 16:46:22', 'kaysix'),
(20, 'KSL/2025/CMR/00001', 3, 'ili', 'ili@gmail.com', '0192839283', 'IT ', 'Network / Internet / Security', '', 'MEDIUM', 'djsjajsjdd', '2025-04-23 16:48:43', 'kyrol'),
(21, 'K6X/2025/CMR/00002', 4, 'yuyu', 'yuyu@gmail.com', '0192389399', 'hr', 'Network / Internet / Security', '', 'LOW', 'hfhdfhdh', '2025-04-23 16:49:28', 'kaysix'),
(22, 'K6X/2025/CMR/00003', 4, 'jfjfjf', 'jgfjg@gmail.com', '10293092', 'it', 'Network / Internet / Security', '', 'LOW', 'jfjffjddkd', '2025-04-23 16:50:41', 'kaysix'),
(23, 'KSL/2025/CMR/00002', 3, 'jiji', 'njijj@fjfj', '38392900', 'ity hdhd', '', 'efjefejf', 'HIGH', 'dsndjdkf', '2025-04-23 16:52:11', 'kyrol'),
(24, 'KSL/2025/CMR/00003', 6, 'riri', 'rir@gmail.com', '0129393943', 'IT Department', 'Network / Internet / Security', '', 'LOW', 'titi yuyu titi tuyu ', '2025-04-24 08:29:46', 'kyrol'),
(25, 'K6X/2025/CMR/00004', 3, 'tityuru', 'tiyu@gmail.com', '01292393', 'HR DEPT', 'Network / Internet / Security', '', 'LOW', 'yuyu turiei', '2025-04-24 08:32:12', 'kaysix'),
(26, 'KSL/2025/CMR/00004', 4, 'mimi', 'mimi@gmail', '0123948232', 'hr dept', 'Software / Application', '', 'HIGH', 'broken', '2025-04-24 08:33:42', 'kyrol'),
(27, 'KSL/2025/CMR/00005', 4, 'hihi', 'hihi@gmail.com', '01292933', 'HR Department', 'Network / Internet / Security', '', 'LOW', 'hfhsjfkdkdsdfs', '2025-04-24 13:02:24', 'kyrol'),
(28, 'KSL/2025/CMR/00006', 4, 'yuyu', 'yyu@gmail.com', '2039393', 'djldlnjo', 'Network / Internet / Security', '', 'LOW', 'svkndfsfnlvl', '2025-04-24 15:37:08', 'kyrol'),
(29, 'KSL/2025/CMR/00007', 4, 'dfjdlfon', 'ali@gmsmf.com', 'nfkldflkn', 'it djeej', 'Network / Internet / Security', '', 'LOW', 'njdfknd', '2025-04-24 15:38:20', 'kyrol'),
(30, 'KSL/2025/CMR/00008', 4, 'dkjodfsldf', 'hihi@gmail.com', '012292', 'it dept', 'Network / Internet / Security', '', 'LOW', 'jndlfdfl', '2025-04-24 16:21:00', 'kyrol');

-- --------------------------------------------------------

--
-- Table structure for table `signature_uploads`
--

CREATE TABLE `signature_uploads` (
  `id` int(11) NOT NULL,
  `csr_id` int(11) NOT NULL,
  `signature_type` varchar(50) NOT NULL,
  `signature_file` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signature_uploads`
--

INSERT INTO `signature_uploads` (`id`, `csr_id`, `signature_type`, `signature_file`, `uploaded_at`) VALUES
(1, 13, 'engineer', 'engineer_signature_13_1745481769.png', '2025-04-24 07:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','employee') DEFAULT 'employee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'alya azuan', 'alya@kyrolsecuritylabs.com', '$2y$10$i7LRdRoNEruVPlqKGjW.5eiDF27ZHqIaF8bKsDjjs0gPbCoYvPIpi', 'employee'),
(2, 'admin', 'admin@gmail.com', '$2y$10$EQWE7hODuLFJVWWqagcGy.TTknrfbiRI994XkCJG/6qwiqhJOQoGu', 'employee');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `csr_requests`
--
ALTER TABLE `csr_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `csr_no` (`csr_no`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_id` (`ticket_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `signature_uploads`
--
ALTER TABLE `signature_uploads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `csr_id` (`csr_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `csr_requests`
--
ALTER TABLE `csr_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `signature_uploads`
--
ALTER TABLE `signature_uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `csr_requests`
--
ALTER TABLE `csr_requests`
  ADD CONSTRAINT `csr_requests_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);

--
-- Constraints for table `signature_uploads`
--
ALTER TABLE `signature_uploads`
  ADD CONSTRAINT `signature_uploads_ibfk_1` FOREIGN KEY (`csr_id`) REFERENCES `csr_requests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
