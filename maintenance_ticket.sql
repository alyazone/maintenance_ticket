-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2025 at 10:35 AM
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
  `pic_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postcode` varchar(20) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_name`, `pic_name`, `email`, `department`, `telephone`, `address`, `city`, `postcode`, `state`, `is_deleted`) VALUES
(4, 'majlis bandar raya', 'ali', 'majlis@gmail.com', 'HR Department', '012939493', 'Kesuma, 43949, Malaysia', 'Beranang', '34799', 'Selangor', 0),
(12, 'Jaquelyn Garza', 'Salvador Church', 'dytolinugo@mailinator.com', 'Voluptas eius placea', '+1 (742) 372-5934', '252 South New Freeway', 'Ipsum dolorum at ea ', 'Et dolore dolor et e', 'Selangor', 1),
(14, 'Tarik Humphrey', 'Zelenia Buck', 'loridemete@mailinator.com', 'Aut qui omnis nulla ', '+1 (692) 956-7772', 'Quibusdam fuga Do s', 'Ut non natus odit do', 'Omnis eum distinctio', 'Kelantan', 1),
(16, 'Germane Robertson', 'Conan Craig', 'nabenycuze@mailinator.com', 'Aut architecto autem', '+1 (151) 463-2461', 'Ipsa aliquam laboru', 'Voluptate laborum N', 'Vitae similique mini', 'Johor', 1),
(17, 'Emmanuel Rasmussen', 'Joel Murray', 'tizibosyhi@mailinator.com', 'Voluptatum nostrud e', '+1 (417) 541-2285', 'Et labore itaque qui', 'Sunt aut aliquid lab', 'Sunt maiores ex dol', 'Perak', 0),
(18, 'Elijah Ellis', 'Colleen Perez', 'xixutyqo@mailinator.com', 'Pariatur Dolor Nam ', '+1 (541) 534-5928', 'Facilis mollitia sin', 'Doloribus labore est', 'Pariatur Rerum elit', 'Negeri Sembilan', 1);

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
  `designation` varchar(100) DEFAULT NULL,
  `customer_feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `csr_requests`
--

INSERT INTO `csr_requests` (`id`, `csr_no`, `client_id`, `company`, `date`, `address`, `state`, `city`, `postcode`, `status_of_call`, `instruction_from`, `service_rendered`, `engineer_remarks`, `completed`, `service_completed`, `start_service`, `end_service`, `name`, `designation`, `customer_feedback`) VALUES
(38, 'KSL/2025/CSR/00089', 4, 'kyrol', '1984-02-08', 'Kesuma, 43949, Malaysia', 'Perak', 'Beranang', '34799', 'Numquam eos ad veli', 'Consequatur ipsum ', 'Eiusmod odit sint e', 'In aut laudantium a', 'Yes', 'Consequatur qui eni', '1991-10-01 14:14:00', '1981-09-20 23:31:00', 'Heather Camacho', 'In voluptas est ab t', NULL),
(39, 'K6X/2025/CSR/00030', 4, 'kaysix', '1985-08-25', 'Kesuma, 43949, Malaysia', 'Melaka', 'Beranang', '34799', 'Libero facere ullam ', 'Culpa corrupti vol', 'Omnis quia id explic', 'Iure aute ut aliqua', 'Yes', 'Ratione occaecat eos', '1992-01-26 12:48:00', '1973-11-27 06:05:00', 'Wyatt Bowers', 'Ipsum est quis ist', NULL),
(40, 'KSL/2025/CSR/00090', 4, 'kyrol', '1989-07-04', 'Kesuma, 43949, Malaysia', 'Pahang', 'Beranang', '34799', 'Magni tempor rem rei', 'Aut qui modi facere ', 'Soluta voluptas reru', 'Aut sed dolore vel q', 'No', 'Et quis repudiandae ', '1993-01-04 18:55:00', '2008-07-25 06:39:00', 'Aline Hull', 'Ad sit quis maxime r', NULL),
(41, 'KSL/2025/CSR/00091', 4, 'kyrol', '1994-07-28', 'Kesuma, 43949, Malaysia', 'Sabah', 'Beranang', '34799', 'Vel quia et magni ve', 'Laboris officia face', 'Et et pariatur Dolo', 'Corrupti qui ab con', 'Yes', 'Eveniet velit quam ', '1976-10-04 23:08:00', '1975-12-18 16:23:00', 'Evangeline Carr', 'Est labore sint et ', NULL),
(42, 'K6X/2025/CSR/00031', 4, 'kaysix', '2014-09-09', 'Kesuma, 43949, Malaysia', 'Terengganu', 'Beranang', '34799', 'Dolor aliquip conseq', 'Voluptatem Eos err', 'Dolorem eius placeat', 'Accusantium doloremq', 'Yes', 'Est dolores irure h', '1986-07-06 10:12:00', '2013-02-01 23:20:00', 'Jana Barnett', 'Sunt veniam vitae ', NULL),
(43, 'K6X/2025/CSR/00032', 4, 'kaysix', '1985-01-22', 'Kesuma, 43949, Malaysia', 'Negeri Sembilan', 'Beranang', '34799', 'Qui cillum exercitat', 'Quo est deserunt non', 'Nihil sunt molestia', 'Voluptatibus esse pr', 'Yes', 'Aut nobis vero elige', '2011-05-06 15:06:00', '2000-12-23 22:49:00', 'Anastasia Rhodes', 'Sint omnis omnis sed', NULL),
(44, 'KSL/2025/CSR/00092', 17, 'kyrol', '2011-12-20', 'Et labore itaque qui', 'Perak', 'Sunt aut aliquid lab', 'Sunt maiores ex dol', 'Nihil dolore consequ', 'Nihil porro dignissi', 'Ea aliquid vitae nis', 'Obcaecati ut sed con', 'Yes', 'Eum proident non co', '2000-01-11 16:15:00', '1984-03-22 03:04:00', 'Neville Mcconnell', 'Officia incididunt q', NULL),
(46, 'K6X/2025/CSR/00033', 17, 'kaysix', '2004-11-28', 'Et labore itaque qui', 'Pahang', 'Sunt aut aliquid lab', 'Sunt maiores ex dol', 'Sed voluptate omnis ', 'Enim minima aut natu', 'Quo hic quos magnam ', 'Velit quod rerum vol', 'Yes', 'Dolor nisi ut eligen', '2018-11-12 08:26:00', '1976-05-04 22:59:00', 'Steel House', 'Iure veritatis quisq', NULL),
(47, 'K6X/2025/CSR/00034', 18, 'kaysix', '2020-03-08', 'Facilis mollitia sin', 'Negeri Sembilan', 'Doloribus labore est', 'Pariatur Rerum elit', 'Incidunt aut rem ac', 'In sed obcaecati ips', 'Sapiente ut qui dolo', 'Sit rerum exercitati', 'Yes', 'Officia quis earum q', '1987-03-21 10:24:00', '2002-02-05 06:52:00', 'Quon Frye', 'Aut nostrud ut neque', NULL);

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
(35, 'KSL/2025/CMR/00001', 4, 'Otto Gomez', 'zytysedowi@mailinator.com', '+1 (448) 586-3069', 'In deserunt autem es', 'IT Hardware', 'Hardware: Enim ipsum non aute', 'MEDIUM', 'Numquam ullamco sit', '2025-04-29 15:36:25', 'kyrol'),
(36, 'K6X/2025/CMR/00001', 4, 'Rajah Salazar', 'wecuvumo@mailinator.com', '+1 (423) 493-7204', 'Nihil tempor asperio', '', 'Anim repudiandae rep', 'HIGH', 'Occaecat et sunt qu', '2025-04-29 15:36:55', 'kaysix'),
(37, 'KSL/2025/CMR/00002', 17, 'Astra Nixon', 'zyti@mailinator.com', '+1 (295) 645-3861', 'Et amet consectetur', '', 'Rem obcaecati explic', 'LOW', 'Id et hic consectet', '2025-04-29 15:54:01', 'kyrol');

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
(5, 46, 'engineer', 'engineer_signature_46_1745913195.jpg', '2025-04-29 07:53:15');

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
(1, 'alya azuan', 'alya@kyrolsecuritylabs.com', '$2y$10$MQk3QE/R3ZBbHPzTD3SUtuB4.7BRyiwQfcA/3Gp.nQj4I3BBXJlJK', 'employee'),
(2, 'admin', 'admin@gmail.com', '$2y$10$p09TpPkfC1hV0mKRuz0ZseXl.KB6dKf0ywVfF5nEOOJdgkvSJtUFS', 'admin');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `csr_requests`
--
ALTER TABLE `csr_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `signature_uploads`
--
ALTER TABLE `signature_uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
