-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 04:36 PM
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
(18, 'Elijah Ellis', 'Colleen Perez', 'xixutyqo@mailinator.com', 'Pariatur Dolor Nam ', '+1 (541) 534-5928', 'Facilis mollitia sin', 'Doloribus labore est', 'Pariatur Rerum elit', 'Negeri Sembilan', 1),
(19, 'JABATAN PERANCANGAN BANDAR DAN DESA NEGERI SELANGOR (PLANMALAYSIA SELANGOR)', 'PN. SITI NORHAYATI BINTI MOKTI', 'testdummy@gmail.com', 'testdummy', '0123937847', 'MENARA PERTUBUHAN PELADANG NEGERI SELANGOR TINGKAT 2-4, 9 MENARA\r\nPPNS PERSIARAN DAMAI, SEKSYEN 11, 40000 SHAH ALAM SELANGOR DARUL\r\nEHSAN, MALAYSIA.', 'SHAH ALAM', '40000', 'Selangor', 0);

-- --------------------------------------------------------

--
-- Table structure for table `csr_attachments`
--

CREATE TABLE `csr_attachments` (
  `id` int(11) NOT NULL,
  `csr_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `csr_attachments`
--

INSERT INTO `csr_attachments` (`id`, `csr_id`, `file_name`, `file_path`, `uploaded_by`, `uploaded_at`) VALUES
(1, 51, 'my signature.jpg', '6843ea080cce3_my signature.jpg', 1, '2025-06-07 07:28:08'),
(2, 52, 'tilemap_packed.png', '6843ebcfcd29a_tilemap_packed.png', 1, '2025-06-07 07:35:43'),
(3, 53, 'tilemap_packed.png', '6843ee3fe95a8_tilemap_packed.png', 2, '2025-06-07 07:46:07'),
(4, 53, 'tilemap_packed.png', '6843ee51944c2_tilemap_packed.png', 2, '2025-06-07 07:46:25'),
(5, 54, 'my signature.jpg', '6843eee4b8ec9_my signature.jpg', 2, '2025-06-07 07:48:52'),
(7, 55, 'wawancara-3.jpg', '687dadde5d041_wawancara-3.jpg', 2, '2025-07-21 03:02:54'),
(9, 56, 'wawancara-4.jpg', '687db6ca368a8_wawancara-4.jpg', 2, '2025-07-21 03:40:58'),
(10, 56, 'wawancara-4.jpg', '687db75035447_wawancara-4.jpg', 2, '2025-07-21 03:43:12'),
(13, 57, 'wawancara-3.jpg', '687dba593b0ad_wawancara-3.jpg', 2, '2025-07-21 03:56:09'),
(14, 58, 'wawancara-4.jpg', '6886fa6d98844_wawancara-4.jpg', 2, '2025-07-28 04:19:57'),
(15, 58, 'wawancara-3.jpg', '6886fa7ad34ee_wawancara-3.jpg', 2, '2025-07-28 04:20:10'),
(19, 58, 'Townhall-Tahfiz.jpg', '6886faa787cb5_Townhall-Tahfiz.jpg', 2, '2025-07-28 04:20:55'),
(20, 58, 'wawancara-3.jpg', '6886fb4014f74_wawancara-3.jpg', 2, '2025-07-28 04:23:28'),
(21, 58, 'wawancara-3.jpg', '6886fd24f08db_wawancara-3.jpg', 2, '2025-07-28 04:31:32'),
(22, 58, 'wawancara-3.jpg', '6886fd2c29220_wawancara-3.jpg', 2, '2025-07-28 04:31:40'),
(23, 58, 'wawancara-3.jpg', '68871305e6cdd_wawancara-3.jpg', 2, '2025-07-28 06:04:53'),
(24, 58, 'wawancara-3.jpg', '68871344792aa_wawancara-3.jpg', 2, '2025-07-28 06:05:56'),
(25, 58, 'wawancara-4.jpg', '688719cfb95ba_wawancara-4.jpg', 2, '2025-07-28 06:33:51'),
(26, 58, 'wawancara-4.jpg', '688719dc2a084_wawancara-4.jpg', 2, '2025-07-28 06:34:04'),
(27, 59, '133993450216123793.jpg', '68a28bf0d5334_133993450216123793.jpg', 2, '2025-08-18 02:12:00'),
(28, 59, 'Screenshot 2025-08-20 142821.png', '68abc15baffa5_Screenshot 2025-08-20 142821.png', 2, '2025-08-25 01:50:19'),
(29, 59, 'Screenshot 2025-08-20 142757.png', '68abc165b44f5_Screenshot 2025-08-20 142757.png', 2, '2025-08-25 01:50:29'),
(30, 59, 'Screenshot 2025-08-20 123043.png', '68abc17295571_Screenshot 2025-08-20 123043.png', 2, '2025-08-25 01:50:42'),
(31, 59, 'Screenshot 2025-08-20 121200.png', '68abc17bc81f1_Screenshot 2025-08-20 121200.png', 2, '2025-08-25 01:50:51'),
(32, 59, 'Screenshot 2025-08-20 092456.png', '68abc18b63180_Screenshot 2025-08-20 092456.png', 2, '2025-08-25 01:51:07'),
(33, 59, 'Screenshot 2025-08-20 092602.png', '68abc1975b271_Screenshot 2025-08-20 092602.png', 2, '2025-08-25 01:51:19'),
(34, 59, 'Screenshot 2025-08-07 153851.png', '68abc1a454041_Screenshot 2025-08-07 153851.png', 2, '2025-08-25 01:51:32'),
(35, 59, 'Screenshot 2025-08-11 161845.png', '68abc1acb78ce_Screenshot 2025-08-11 161845.png', 2, '2025-08-25 01:51:40'),
(36, 59, 'Screenshot 2025-08-19 084649.png', '68abc1bc70ffd_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 01:51:56'),
(37, 59, 'Screenshot 2025-08-19 084649.png', '68abc62db4eb7_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:10:53'),
(38, 59, 'Screenshot 2025-08-19 084649.png', '68abc69f7161f_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:12:47'),
(39, 59, 'Screenshot 2025-08-19 084649.png', '68abc79499d23_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:16:52'),
(40, 59, 'Screenshot 2025-08-19 084649.png', '68abc87120729_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:20:33'),
(41, 59, 'Screenshot 2025-08-19 084649.png', '68abc88dc3706_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:21:01'),
(42, 59, 'Screenshot 2025-08-19 084649.png', '68abc8a18fcf3_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:21:21'),
(43, 59, 'Screenshot 2025-08-19 084649.png', '68abc8b506720_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:21:41'),
(44, 59, 'Screenshot 2025-08-19 084649.png', '68abc8c671a55_Screenshot 2025-08-19 084649.png', 2, '2025-08-25 02:21:58');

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
(47, 'K6X/2025/CSR/00034', 18, 'kaysix', '2020-03-08', 'Facilis mollitia sin', 'Negeri Sembilan', 'Doloribus labore est', 'Pariatur Rerum elit', 'Incidunt aut rem ac', 'In sed obcaecati ips', 'Sapiente ut qui dolo', 'Sit rerum exercitati', 'Yes', 'Officia quis earum q', '1987-03-21 10:24:00', '2002-02-05 06:52:00', 'Quon Frye', 'Aut nostrud ut neque', NULL),
(49, 'KSL/2025/CSR/00094', 4, 'kyrol', '2025-06-07', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'gor,k[grwa', 'epfo[ke[kf[o', 'moerw[mogpwa', 'efowoefamopwea', 'Yes', 'el00fkopkepw', '2025-06-07 15:18:00', '2025-06-24 15:18:00', 'altlwa', 'kefopokfe', '{\"name\":\"alya\",\"position\":\"intern\",\"phone\":\"02104120142\",\"email\":\"alya@gmail.com\"}'),
(51, 'KSL/2025/CSR/00096', 4, 'kyrol', '2025-06-07', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'Bbubu', 'epfo[ke[kf[o', 'lmogs', 'gomrjpjphej', 'Yes', 'gemogem;po', '2025-06-07 15:27:00', '2025-07-01 15:27:00', 'koojofap', 'mohlaogema', NULL),
(52, 'KSL/2025/CSR/00097', 4, 'kyrol', '2025-06-07', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'Bbubu', 'NAquib', 'mpo;lv dsmvm', 'mporavimrjpiverano[', 'Yes', 'baplpbabpla', '2025-06-07 15:34:00', '2025-06-28 15:34:00', 'kak a kpow', 'bkao[kopkfe', '{\"name\":\"tam tam\",\"position\":\"blabkafkk\",\"phone\":\"0124940921412\",\"email\":\"tam@gmail.com\"}'),
(53, 'KSL/2025/CSR/00098', 4, 'kyrol', '2025-06-07', 'Kesuma, 43949, Malaysia', 'Selangor', 'Beranang', '34799', 'bla bla', 'blabbla', 'mfomop', 'mo', 'Yes', 'mompw', '2025-06-07 15:44:00', '2025-07-01 15:44:00', 'k[okpge', 'ko[kega[okgea', '{\"name\":\"amir azhar\",\"position\":\"PM\",\"phone\":\"0142142429\",\"email\":\"amirazhar@gmail.com\"}'),
(54, 'K6X/2025/CSR/00035', 17, 'kaysix', '2025-06-07', 'Et labore itaque qui', 'Perak', 'Sunt aut aliquid lab', 'Sunt maiores ex dol', 'ojjpojp', 'nonoi', 'phetijpoidb', 'mfwapofempo', 'Yes', 'kegpogomgepi', '2025-06-07 15:47:00', '2025-07-23 15:47:00', 'gogpoem', 'kfw[oako[gesb', '{\"name\":\"mdo maip\",\"position\":\"fkwoapfkpowa\",\"phone\":\"5o32053295320\",\"email\":\"nfrwioanfi@gmail.com\"}'),
(55, 'K6X/2025/CSR/00036', 17, 'kaysix', '2022-12-29', 'Et labore itaque qui', 'Perak', 'Sunt aut aliquid lab', 'Sunt maiores ex dol', 'Est quo iusto ullam', 'Consequatur eius qu', 'Sit laudantium labo', 'Dolor molestiae irur', 'Yes', 'Laudantium quae sin', '1973-07-05 03:09:00', '2014-07-12 18:59:00', 'Vernon Reynolds', 'Ratione ut quis quis', NULL),
(56, 'KSL/2025/CSR/00099', 4, 'kyrol', '2003-06-03', 'Kesuma, 43949, Malaysia', 'Kelantan', 'Beranang', '34799', 'Ut id perspiciatis ', 'Labore alias nisi te', 'Officia impedit neq', 'Aut beatae quam odit', 'Yes', 'Non vel possimus au', '2014-07-28 14:21:00', '2024-10-09 04:21:00', 'Phoebe Kim', 'Ipsam reprehenderit', NULL),
(57, 'KSL/2025/CSR/00100', 17, 'kyrol', '1988-04-01', 'Et labore itaque qui', 'Perlis', 'Sunt aut aliquid lab', 'Sunt maiores ex dol', 'Occaecat laboris qui', 'Repudiandae in adipi', 'Doloremque amet mag', 'Aut explicabo Et ve', 'Yes', 'Id sed anim est ver', '2016-04-07 08:55:00', '2020-07-28 17:54:00', 'Leonard Vance', 'Impedit obcaecati q', NULL),
(58, 'KSL/2025/CSR/00101', 17, 'kyrol', '2025-07-28', 'KM22, JALAN TANJONG KIDURONG, 97012, 97000 BINTULU,\r\nSARAWAK', 'Perak', 'Sunt aut aliquid lab', '9701', 'PREVENTIVE MAINTENANCE JULY 2025', 'MR. DOMINIC', 'Preventive Maintenance on the IT Asset and Infrastructure consist of the end-user desktop and laptop and Firewall and AD Server.', 'There was a network cable issue originating from the Active Directory (AD) server, along with several other factors contributing to slow system performance. Additionally, we observed that three laptops are still running the Windows 10 operating system. As part of the remediation, we also resolved the internet connectivity issue on the desktop unit PSTB-PC-01 by installing a Wi-Fi receiver dongle.', 'Yes', 'Service completed: The maintenance work was successfully completed, and all issues encountered during the process were effectively resolved.', '2025-07-23 11:52:00', '2025-07-25 11:52:00', 'Iskhandar Shsh', 'System Engineer', '{\"name\":\"\",\"position\":\"\",\"phone\":\"\",\"email\":\"\"}'),
(59, 'K6X/2025/CSR/00037', 19, 'kaysix', '2025-08-18', 'MENARA PERTUBUHAN PELADANG NEGERI SELANGOR TINGKAT 2-4, 9 MENARA\r\nPPNS PERSIARAN DAMAI, SEKSYEN 11, 40000 SHAH ALAM SELANGOR DARUL\r\nEHSAN, MALAYSIA.', 'Selangor', 'SHAH ALAM', '40000', 'FORTIGATE FIREWALL RENEWAL', 'PN. SITI NORHAYATI BINTI MOKTI', 'Fortigate license renewal for\r\n- Serial Number : FG200ETK19919553\r\n- Model : FG200E\r\n', 'No issues during renewal process. The license is valid until 21/8/2026', 'No', 'For device serial number FG200ETK19919553 is valid until 21/8/2026.', '2025-08-18 08:48:00', '2025-08-18 08:48:00', 'TESTDUMMY', 'TESTDUMMY', '{\"name\":\"alya\",\"position\":\"system\",\"phone\":\"0123937847\",\"email\":\"alya@gmail.com\"}');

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
(5, 46, 'engineer', 'engineer_signature_46_1745913195.jpg', '2025-04-29 07:53:15'),
(8, 49, 'engineer', 'engineer_signature_49_1749280713.jpg', '2025-06-07 07:18:33'),
(9, 49, 'customer', 'customer_signature_49_1749280723.jpg', '2025-06-07 07:18:43'),
(12, 51, 'engineer', 'engineer_signature_51_1749281270.jpg', '2025-06-07 07:27:50'),
(13, 51, 'customer', 'customer_signature_51_1749281279.jpg', '2025-06-07 07:27:59'),
(14, 52, 'engineer', 'engineer_signature_52_1749281711.jpg', '2025-06-07 07:35:11'),
(15, 52, 'customer', 'customer_signature_52_1749281718.jpg', '2025-06-07 07:35:18'),
(16, 53, 'engineer', 'engineer_signature_53_1749282305.jpg', '2025-06-07 07:45:05'),
(17, 53, 'customer', 'customer_signature_53_1749282313.jpg', '2025-06-07 07:45:13'),
(18, 54, 'engineer', 'engineer_signature_54_1749282492.jpg', '2025-06-07 07:48:12'),
(19, 54, 'customer', 'customer_signature_54_1749282502.jpg', '2025-06-07 07:48:22'),
(20, 58, 'engineer', 'engineer_signature_58_1753674792.png', '2025-07-28 03:53:12'),
(21, 58, 'customer', 'customer_signature_58_1753676379.png', '2025-07-28 04:19:39'),
(22, 59, 'engineer', 'engineer_signature_59_1755483063.jpg', '2025-08-18 02:11:04'),
(23, 59, 'customer', 'customer_signature_59_1755483085.jpg', '2025-08-18 02:11:25');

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
-- Indexes for table `csr_attachments`
--
ALTER TABLE `csr_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `csr_id` (`csr_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `csr_attachments`
--
ALTER TABLE `csr_attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `csr_requests`
--
ALTER TABLE `csr_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `signature_uploads`
--
ALTER TABLE `signature_uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `csr_attachments`
--
ALTER TABLE `csr_attachments`
  ADD CONSTRAINT `csr_attachments_ibfk_1` FOREIGN KEY (`csr_id`) REFERENCES `csr_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `csr_attachments_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
