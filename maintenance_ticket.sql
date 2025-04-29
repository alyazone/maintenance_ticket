-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2025 at 05:14 AM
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
  `state` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `client_name`, `pic_name`, `email`, `department`, `telephone`, `address`, `city`, `postcode`, `state`) VALUES
(4, 'majlis bandar raya', 'ali', 'majlis@gmail.com', 'HR Department', '012939493', 'Kesuma, 43949, Malaysia', 'Beranang', '34799', 'Selangor'),
(11, 'Sacha Fletcher', 'Charde White', 'mujixuz@mailinator.com', 'Sint commodi velit', '+1 (213) 222-4704', '25 New Avenue', 'Enim totam officiis ', 'Eius ipsa officiis ', 'Perak'),
(12, 'Jaquelyn Garza', 'Salvador Church', 'dytolinugo@mailinator.com', 'Voluptas eius placea', '+1 (742) 372-5934', '252 South New Freeway', 'Ipsum dolorum at ea ', 'Et dolore dolor et e', 'Selangor'),
(14, 'Tarik Humphrey', 'Zelenia Buck', 'loridemete@mailinator.com', 'Aut qui omnis nulla ', '+1 (692) 956-7772', 'Quibusdam fuga Do s', 'Ut non natus odit do', 'Omnis eum distinctio', 'Kelantan');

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
(7, 'KSL/2025/CSR/00002', 4, 'kyrol', '2025-04-25', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'toriir', 'mrs didi', 'fdffdjfdnif', 'fndlfnfdp', 'Yes', 'fjedjfedfde', '2025-04-25 11:57:00', '2025-04-26 11:57:00', 'amin', 'internship'),
(10, 'KSL/2025/CSR/00004', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'ffjkfk', 'mr ali', 'nrdknfdlfdn', 'dsldsls', 'Yes', 'dmdnd', '2025-04-25 00:24:00', '2025-04-25 14:21:00', 'alya', 'itnership'),
(12, 'KSL/2025/CSR/00005', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'jvndfkndflk', 'dslfdsnkf', 'dvldsnl', 'dsjvfsnlvk', 'Yes', 'ckn', '2025-04-19 15:36:00', '2025-04-25 15:36:00', 'alya', 'internship'),
(13, 'KSL/2025/CSR/00006', 4, 'kyrol', '2025-04-24', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'cndfln', 'nldsdjl', 'vnlvnlf', 'cmlvdcvl', 'Yes', 'dsjdsvj', '2025-04-23 15:56:00', '2025-04-24 15:56:00', 'alya', 'internship'),
(19, 'KSL/2025/CSR/00008', NULL, 'kyrol', '1980-03-05', 'Cillum culpa et aut', 'Sarawak', 'Duis enim velit eum ', 'Necessitatibus eu ex', 'Nisi sint perspiciat', 'Sequi voluptatem con', 'Omnis in iusto conse', 'Doloremque repudiand', 'Yes', 'Delectus voluptatem', '2011-10-10 23:48:00', '2003-01-21 00:22:00', 'Dennis Stephenson', 'Voluptatem Est duci'),
(21, 'KSL/2025/CSR/00009', NULL, 'kyrol', '1997-03-06', 'Elit id sed unde i', 'Terengganu', 'Dolore omnis iusto e', 'Qui corporis ut reru', 'Anim rem quo sint se', 'Saepe ipsa minima u', 'Minim pariatur Magn', 'Aute nobis quo ad vi', 'Yes', 'Quisquam ut sapiente', '1970-03-28 02:59:00', '1998-05-16 02:31:00', 'Edward Barr', 'Irure ut sed sint r'),
(23, 'K6X/2025/CSR/00001', NULL, 'kaysix', '1976-02-02', 'Elit id sed unde i', 'Terengganu', 'Dolore omnis iusto e', 'Qui corporis ut reru', 'Earum voluptatibus t', 'Tenetur laborum exer', 'Nulla ipsum qui rer', 'Magnam aut ratione v', 'Yes', 'A temporibus quod il', '2017-07-10 19:34:00', '2006-07-13 04:57:00', 'Damon Hawkins', 'Quam voluptate quia '),
(24, 'KSL/2025/CSR/00010', 11, 'kyrol', '2004-01-31', 'Rerum non vitae irur', 'Melaka', 'Est et duis nihil e', 'Enim mollitia aperia', 'Ut corporis dolor an', 'In deserunt magni na', 'Et quae repudiandae ', 'Ex animi officia qu', 'Yes', 'Laudantium id quis', '2003-11-24 06:06:00', '2001-07-26 09:40:00', 'Melanie Snow', 'Distinctio Sit vol'),
(25, 'K6X/2025/CSR/00002', 11, 'kaysix', '1989-08-21', 'Rerum non vitae irur', 'Melaka', 'Est et duis nihil e', 'Enim mollitia aperia', 'Dolore quis non volu', 'Proident repudianda', 'Accusamus minim id s', 'Porro quo et eu offi', 'Yes', 'Id cumque distincti', '2005-12-09 08:20:00', '1972-05-14 04:37:00', 'Trevor Rodgers', 'Cupiditate reprehend'),
(26, 'K6X/2025/CSR/00003', 11, 'kaysix', '2011-01-16', 'Rerum non vitae irur', 'Selangor', 'Est et duis nihil e', 'Enim mollitia aperia', 'Voluptatibus expedit', 'Sed natus autem eum ', 'Vitae impedit elige', 'Quis nostrum aut max', 'Yes', 'Nihil quasi maiores ', '1981-06-09 06:08:00', '2004-06-14 07:28:00', 'Scarlett Fletcher', 'Dolorem fuga Magnam'),
(27, 'KSL/2025/CSR/00011', NULL, 'kyrol', '1985-06-04', 'Aut quos culpa solu', 'Selangor', 'Nostrum sit cillum ', 'Cillum laborum Dele', 'Id in earum assumen', 'Soluta voluptate arc', 'Libero ut quam ea is', 'Culpa optio a qui e', 'Yes', 'Nulla quidem sed et ', '2008-02-16 09:34:00', '2005-11-19 18:00:00', 'Linus Nolan', 'Commodo nemo officii'),
(31, 'KSL/2025/CSR/00089', 11, 'kyrol', '1990-09-23', 'Rerum non vitae irur', 'Melaka', 'Est et duis nihil e', 'Enim mollitia aperia', 'Minim magna a expedi', 'Elit dolore irure v', 'Sint qui tempore ab', 'Magnam optio assume', 'Yes', 'Sunt itaque consect', '1981-07-22 07:53:00', '1974-06-14 14:05:00', 'Elijah Cole', 'Labore aut quam culp'),
(32, 'KSL/2025/CSR/00090', 12, 'kyrol', '1987-07-20', 'Omnis quia ratione s', 'Kedah', 'Aliquip dolores et u', 'Quo assumenda non es', 'Ea ad esse et repell', 'Mollit ratione sed c', 'Deserunt commodi atq', 'Iure adipisicing nis', 'Yes', 'Sed delectus aute t', '1977-02-04 09:59:00', '1981-04-16 19:41:00', 'Conan Hendrix', 'Quia dolore natus qu'),
(33, 'K6X/2025/CSR/00030', 12, 'kaysix', '1998-09-26', 'Omnis quia ratione s', 'Kelantan', 'Aliquip dolores et u', 'Quo assumenda non es', 'Eum quod facilis dol', 'Veritatis nulla sit', 'Nemo inventore amet', 'Voluptatem qui quam', 'Yes', 'Et aut eu animi obc', '2014-01-12 10:04:00', '2017-02-28 03:39:00', 'Britanni Patterson', 'Magna ut deserunt ex'),
(34, 'K6X/2025/CSR/00031', 12, 'kaysix', '1986-01-01', 'Omnis quia ratione s', 'Sabah', 'Aliquip dolores et u', 'Quo assumenda non es', 'Nulla nulla minus vo', 'Amet nulla in conse', 'Veniam et obcaecati', 'Dolor id laborum do', 'Yes', 'Necessitatibus aliqu', '1979-02-09 08:41:00', '1977-09-14 14:25:00', 'Tana Moody', 'In maxime quia dolor'),
(35, 'K6X/2025/CSR/00032', 14, 'kaysix', '2020-06-14', 'Quibusdam fuga Do s', 'Perlis', 'Ut non natus odit do', 'Omnis eum distinctio', 'Excepturi aliquam of', 'Voluptatem ratione e', 'Dolor dicta ut culpa', 'Et aut quas consequa', 'Yes', 'Dolore esse facilis', '1994-04-28 01:58:00', '2014-07-17 20:45:00', 'Tyler Marquez', 'Reiciendis enim quas');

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
(26, 'KSL/2025/CMR/00004', 4, 'mimi', 'mimi@gmail', '0123948232', 'hr dept', 'Software / Application', '', 'HIGH', 'broken', '2025-04-24 08:33:42', 'kyrol'),
(27, 'KSL/2025/CMR/00005', 4, 'hihi', 'hihi@gmail.com', '01292933', 'HR Department', 'Network / Internet / Security', '', 'LOW', 'hfhsjfkdkdsdfs', '2025-04-24 13:02:24', 'kyrol'),
(28, 'KSL/2025/CMR/00006', 4, 'yuyu', 'yyu@gmail.com', '2039393', 'djldlnjo', 'Network / Internet / Security', '', 'LOW', 'svkndfsfnlvl', '2025-04-24 15:37:08', 'kyrol'),
(29, 'KSL/2025/CMR/00007', 4, 'dfjdlfon', 'ali@gmsmf.com', 'nfkldflkn', 'it djeej', 'Network / Internet / Security', '', 'LOW', 'njdfknd', '2025-04-24 15:38:20', 'kyrol'),
(30, 'KSL/2025/CMR/00008', 4, 'dkjodfsldf', 'hihi@gmail.com', '012292', 'it dept', 'Network / Internet / Security', '', 'LOW', 'jndlfdfl', '2025-04-24 16:21:00', 'kyrol'),
(33, 'K6X/2025/CMR/00002', 12, 'Baker Livingston', 'finylaka@mailinator.com', '+1 (745) 688-1811', 'Officia et ut alias ', 'Network / Internet / Security', '', 'MEDIUM', 'Aliquam irure quia iaaaaaaaaaaaaaaa', '2025-04-28 14:41:42', 'KYROL Security Labs (KSL)');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `csr_requests`
--
ALTER TABLE `csr_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `signature_uploads`
--
ALTER TABLE `signature_uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
