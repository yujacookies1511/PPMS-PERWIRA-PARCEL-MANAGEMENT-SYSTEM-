-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2025 at 09:07 AM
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
-- Database: `ppms_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `courier`
--

CREATE TABLE `courier` (
  `CourierID` varchar(50) NOT NULL,
  `courier_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courier`
--

INSERT INTO `courier` (`CourierID`, `courier_name`) VALUES
('CR001', 'Pos Laju'),
('CR002', 'J&T Express'),
('CR003', 'Shopee Xpress'),
('CR004', 'Ninja Van'),
('CR005', 'DHL Express'),
('CR006', 'FedEx'),
('CR007', 'Skynet'),
('CR008', 'GDex'),
('CR009', 'City-Link Express'),
('CR010', 'ABX Express'),
('CR011', 'Flash Express'),
('CR012', 'Lalamove'),
('CR013', 'Pgeon'),
('CR014', 'CJ Century'),
('CR015', 'Aramex'),
('CR016', 'UPS'),
('CR017', 'SF Express'),
('CR018', 'Kerry Express'),
('CR019', 'Qxpress'),
('CR020', 'MatDespatch'),
('CR021', 'Line Clear Express'),
('CR022', 'EasyParcel'),
('CR023', 'ZeptoExpress'),
('CR024', 'Teleport (AirAsia)'),
('CR025', 'Parcel365'),
('CR026', 'Pickupp'),
('CR027', 'Janio'),
('CR028', 'GoGet'),
('CR029', 'TheLorry'),
('CR030', 'AsiaXpress'),
('CR031', 'Ninja Packs'),
('CR032', 'DHL eCommerce');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `FeedbackID` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`FeedbackID`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'rahmah', 'rahmah5khirudin1511@gmail.com', 'your system is amazing', '2025-06-19 07:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `logparcelregister`
--

CREATE TABLE `logparcelregister` (
  `logID` varchar(50) NOT NULL,
  `TrackingNumber` varchar(50) DEFAULT NULL,
  `StaffID` varchar(50) DEFAULT NULL,
  `Timestamp_log` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logparcelregister`
--

INSERT INTO `logparcelregister` (`logID`, `TrackingNumber`, `StaffID`, `Timestamp_log`) VALUES
('LOG6853a4de77a1b', 'SPXMY055487618166', 'S001', '2025-06-19 05:49:18'),
('LOG6853a56684a6f', 'SPXMY057312321014', 'S001', '2025-06-19 05:51:34'),
('LOG6853a5b50b44a', 'SPXMY059957504955', 'S001', '2025-06-19 05:52:53'),
('LOG6853a5eca9302', 'SPXMY052566099464', 'S001', '2025-06-19 05:53:48'),
('LOG6853a653408a6', '680094621303907', 'S001', '2025-06-19 05:55:31'),
('LOG6853a76f572e1', 'M01011YMBDPAC', 'S001', '2025-06-19 06:00:15'),
('LOG6853a86608c63', '680085618442301', 'S001', '2025-06-19 06:04:22'),
('LOG6853a8ebd0e6c', '680018510972408', 'S001', '2025-06-19 06:06:35'),
('LOG6853a9875fac3', '680046542312507', 'S001', '2025-06-19 06:09:11'),
('LOG6853a9fc01bbd', '680023389292907', 'S001', '2025-06-19 06:11:08');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `OrderID` varchar(50) NOT NULL,
  `Timestamp_order` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `order_status` varchar(50) DEFAULT NULL,
  `Matric_number` varchar(50) DEFAULT NULL,
  `TrackingNumber` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`OrderID`, `Timestamp_order`, `order_status`, `Matric_number`, `TrackingNumber`) VALUES
('ORD4350', '2025-06-17 15:03:27', 'Delivered', 'CI230132', 'JNT-C001-0001'),
('ORD4834', '2025-06-17 16:07:50', 'Delivered', 'CI230009', 'GDX-C002-0003'),
('ORD8724', '2025-06-19 00:42:26', 'pending', 'DI230055', 'SPXMY057312321014'),
('ORD9064', '2025-06-17 15:43:24', 'Delivered', 'CI230109', 'JNT-C001-0002');

-- --------------------------------------------------------

--
-- Table structure for table `parcel`
--

CREATE TABLE `parcel` (
  `TrackingNumber` varchar(50) NOT NULL,
  `ItemNumber` int(11) NOT NULL,
  `parcel_colour` varchar(50) DEFAULT NULL,
  `Date_received` date DEFAULT NULL,
  `Date_handed` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `name_on_parcel` varchar(100) DEFAULT NULL,
  `CourierID` varchar(50) DEFAULT NULL,
  `Matric_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parcel`
--

INSERT INTO `parcel` (`TrackingNumber`, `ItemNumber`, `parcel_colour`, `Date_received`, `Date_handed`, `status`, `name_on_parcel`, `CourierID`, `Matric_number`) VALUES
('680018510972408', 21, 'Black', '2025-04-12', NULL, 'Overdue', 'hajidah', 'CR002', NULL),
('680023389292907', 23, 'Black', '2025-05-23', NULL, 'Missing', 'zaira', 'CR002', NULL),
('680043274452200', 13, 'White', '2025-06-17', '2025-06-19', 'Delivered', 'SABREENA HANY BINTI SARIMAN', 'CR002', NULL),
('680046542312507', 22, 'Red', '2025-05-02', NULL, 'Overdue', 'aisyah', 'CR002', NULL),
('680085618442301', 20, 'Yellow', '2025-04-11', NULL, 'Overdue', 'aisyah', 'CR002', NULL),
('680094621303907', 18, 'Blue', '2025-06-09', NULL, 'Ready for Pickup', 'sabreena', 'CR002', NULL),
('GDX-C002-0001', 5, 'Yellow', '2025-06-07', '2025-06-18', 'Delivered', 'Tan Mei Ling', 'CR002', 'AD230180'),
('GDX-C002-0003', 7, 'White', '2025-06-07', '2025-06-18', 'Delivered', 'Lim Siew Lee', 'CR002', 'CI230009'),
('JD361591383742', 12, 'Red', '2025-06-09', '2025-06-17', 'Delivered', 'nur', 'CR002', 'ci230130'),
('JD361591383747071', 1, 'Red', '2025-06-07', '2025-06-18', 'Delivered', 'rahmah', 'CR002', 'ci230130'),
('JNT-C001-0001', 2, 'Red', '2025-06-07', '2025-06-17', 'Delivered', 'Ali Bin Ahmad', 'CR001', 'CI230132'),
('JNT-C001-0002', 3, 'Blue', '2025-06-07', '2025-06-17', 'Delivered', 'Nur Aisyah', 'CR001', 'CI230109'),
('JNT-C001-0003', 4, 'Green', '2025-06-07', '2025-06-18', 'Delivered', 'Zulkifli Rahman', 'CR001', 'CI230130'),
('M01011YMBDPAC', 19, 'Black', '2025-06-07', NULL, 'Ready for Pickup', 'rahmah', 'CR011', NULL),
('POS-C003-0001', 8, 'Blue', '2025-06-07', '2025-06-18', 'Delivered', 'James Wong', 'CR003', 'AD240140'),
('POS-C003-0002', 9, 'Red', '2025-06-07', '2025-06-19', 'Delivered', 'Fatimah Zain', 'CR003', NULL),
('POS-C003-0003', 10, 'Green', '2025-06-07', '2025-06-07', 'Ready for Pickup', 'Azman Hakim', 'CR003', NULL),
('POS-C003-0004', 11, 'Others', '2025-06-07', '2025-06-19', 'Delivered', 'Sharifah Nur', 'CR003', NULL),
('SPXMY052566099464', 17, 'White', '2025-06-05', NULL, 'In store', 'zaira', 'CR003', NULL),
('SPXMY055487618166', 14, 'White', '2025-06-10', NULL, 'Pending', 'SITI NABILA SYAZWIN AZMI', 'CR003', NULL),
('SPXMY057312321014', 15, 'Black', '2025-06-05', NULL, 'Ready for Pickup', 'aqeela', 'CR003', NULL),
('SPXMY059957504955', 16, 'Green', '2025-06-05', NULL, 'Ready for Pickup', 'mazlina', 'CR003', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `paymentID` varchar(50) NOT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `Timestamp_payment` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `TrackingNumber` varchar(50) DEFAULT NULL,
  `proof_filename` varchar(255) DEFAULT NULL,
  `Matric_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`paymentID`, `payment_status`, `total_amount`, `Timestamp_payment`, `TrackingNumber`, `proof_filename`, `Matric_number`) VALUES
('PAY6852662cf2de1', 'Paid', 1.00, '2025-06-18 01:09:32', 'JD361591383747071', 'bananatoast.jpg', 'ci230130'),
('PAY685267b349f76', 'Paid', 1.00, '2025-06-18 01:16:03', 'JNT-C001-0003', 'macncheese.jpeg.jpg', 'CI230130'),
('PAY68526a7502bbd', 'Paid', 1.00, '2025-06-18 01:27:49', 'GDX-C002-0001', 'eggmuffin.jpg', 'AD230180'),
('PAY68526bd36b882', 'Paid', 1.00, '2025-06-18 01:33:39', 'POS-C003-0001', 'chickenwrap.jpeg.jpg', 'AD240140');

-- --------------------------------------------------------

--
-- Table structure for table `runner`
--

CREATE TABLE `runner` (
  `RunnerID` varchar(50) NOT NULL,
  `runner_name` varchar(100) DEFAULT NULL,
  `runner_phone` varchar(20) DEFAULT NULL,
  `runner_email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `runner`
--

INSERT INTO `runner` (`RunnerID`, `runner_name`, `runner_phone`, `runner_email`) VALUES
('R001', 'Ali Bin Abu', '0123456789', 'ali01@student.uthm.edu.my'),
('R002', 'Nur Najwa Balqis Binti Mohd Farooq', '019-2779097', 'najwabalqis@gmail.com'),
('R003', 'Zulaikha Binti Harun', '011-1110920', 'harunzulaikha@gmail.com'),
('R004', 'Muhammad Ariff Aiman Bin Mohd Radzi', '012-8666251', 'aimanariff@gmail.com'),
('R005', 'Terrence Lau Ghee Hou', '019-6289732', 'terrancelau@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `runnerjob`
--

CREATE TABLE `runnerjob` (
  `JobID` int(11) NOT NULL,
  `RunnerID` varchar(50) DEFAULT NULL,
  `OrderID` varchar(50) DEFAULT NULL,
  `Timestamp_accepted` datetime DEFAULT NULL,
  `Timestamp_delivered` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `runnerjob`
--

INSERT INTO `runnerjob` (`JobID`, `RunnerID`, `OrderID`, `Timestamp_accepted`, `Timestamp_delivered`) VALUES
(1, 'R001', 'ORD4834', '2025-06-17 18:07:44', '2025-06-17 18:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `schedulestaff`
--

CREATE TABLE `schedulestaff` (
  `ScheduleID` varchar(50) NOT NULL,
  `year` int(11) DEFAULT NULL,
  `month` int(11) DEFAULT NULL,
  `week` int(11) DEFAULT NULL,
  `day` varchar(10) DEFAULT NULL,
  `workhours` int(11) DEFAULT NULL,
  `StartTime` time DEFAULT NULL,
  `jobScope` varchar(100) DEFAULT NULL,
  `StaffID` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedulestaff`
--

INSERT INTO `schedulestaff` (`ScheduleID`, `year`, `month`, `week`, `day`, `workhours`, `StartTime`, `jobScope`, `StaffID`) VALUES
('69469d7a-4309-11f0-aace-bc542f1d2841', 2025, 6, 1, 'Saturday', 4, '17:00:00', 'Scanner', 'test02');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` varchar(50) NOT NULL,
  `StaffName` varchar(100) DEFAULT NULL,
  `password` varchar(300) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `S_phone` varchar(20) DEFAULT NULL,
  `S_email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `StaffName`, `password`, `role`, `S_phone`, `S_email`) VALUES
('Admin01', 'Muhammad Syahrizal Bin Abu Bakar', '$2y$10$3ZBSp69SqoDUbbzhP9Huf.fgsk6ajvQrBXs7TQKMldaWlScfjRtny', 'admin', '013-73043069', 'syahrizal@gmail.com'),
('Admin02', 'PPC Customer Support', '$2y$10$C7sFYULyW3sr/v2xMxFslOuf5plU3M1x.LaoYmDJmKBjDygXZtMy6', 'staff', '011-17744115', 'ppccs@gmail.com'),
('Admintest', 'NUR RAHMAH BINTI MHD.KHIRUDIN', '$2y$10$UDjxybxahhlNss7qlQJjJ.luOVE1K/Ssz2Ah88w7YS2rwQoFzgs6i', 'admin', '0149471815', 'rahmah2khirudin1511@gmail.com'),
('S001', 'Ashira Najwa Binti Zamri', '$2y$10$0XROoSNH4mgAnGmHiPvP2eN71nDDNsOXeC81sslKeD723K7UGhZs6', 'staff', '011-27648446', 'ashira@gmail.com'),
('S002', 'Aisyah', '$2y$10$JG3wGH9VesMCt93vnfI6buqZxGhAer.08zyQC5Q2shvpEpCRZNaKa', 'staff', '014-2188676', 'aisyah@gmail.com'),
('S003', 'Nurul Afiqah Binti Eje', '$2y$10$rru7Rv6li29KYHbRwNSHIONDbpLaKpgHjTlyqL8yiyC4kkrntE6V.', 'staff', '011-53575733', 'nurulafiqah11@gmail.com'),
('S004', 'Nurma Binti Salihi', '$2y$10$ORbeB0gmiIWvgHp.ZqUy2u2cLxNgtkYgfjph4fvq3jjc9sfKyq4ki', 'staff', '019-8655249', 'nurma@gmail.com'),
('S005', 'Muhammad Ashabulyamin Bin Samsudin', '$2y$10$RZKmcXf9cj71zqsCetLpWON5gImJvQl34x/D/BSUQXYu4ci57Oite', 'staff', '019-8965529', 'ashaanulyamin@gmail.com'),
('S006', 'Rubashini Kannappen', '$2y$10$/0rjKx7aHEGPKLOenNEuseRvVBQgx.q7stoNCt5tJ2.fiJHus34LS', 'staff', '014-9579874', 'rubashini@gmail.com'),
('S007', 'Jannah Sufiah Binti Nor Rhymee', '$2y$10$Kg6gQG1u09PpeEMXzwwQEuXEia2Ob6hUbMQWShj/vdP8MewFvVhEG', 'staff', '014-9579874', 'jannahsufiah@gmail.com'),
('S008', 'Nur Alif Farisha Binti Yusri Zaidi', '$2y$10$ttASB08j2hWSY7JABxvovOqlapWN4A.PUGmLu5X6ardqv7UY1NKpa', 'staff', '011-55599764', 'aliffarisha@gmail.com'),
('S009', 'Nur Zulaikha Anissa', '$2y$10$KBVud5Vrdt7e.qoCHe.CNO8r/Zy/ab6FOkQO0/gguNsJQ0yZKysWS', 'staff', '', 'nurzulaikha@gmail.com'),
('S010', 'Wan Mizan Qistina Binti Wan Hamzah', '$2y$10$U3LWa7AigVVr13mnd8PAJu7A9KhNkH6IBP616fNHioJc4.BIIbLFq', 'staff', '019-9580876', 'wanmizan@gmail.com'),
('S011', 'Tuan Noorizzah Binti Tuan Roslan', '$2y$10$Tdu15VkYBHxjdBY2VuF6Heiu9Sk2K6LX.CMBzulwwzB2IQsMkeg1S', 'staff', '019-9580876', 'noorizzah@gmail.com'),
('S012', 'Hidayatul Husna Binti Mohd Mohid', '$2y$10$qIh0JzE.Ei.AjhEw97TVSOjbQrAd0CFM2zaiby4v.Ir6CSQZfnZyq', 'staff', '010-8793884', 'hidayatulhusna@gmail.com'),
('test01', 'test', '$2y$10$3HU0NJ2Pqb6XV9ON4elv3.XT5QwjlM6jaka2IfapbtEeGi0B4JJJe', 'staff', '0149471815', 'rahmah3@gmail.com'),
('test02', 'NUR RAHMAH BINTI MHD.KHIRUDIN', '$2y$10$t.QhN0u8Ut9GtTq9HyXfAOZH9P01SuxY5TrvBxd9q00sM7v.GQWQC', 'staff', '0149471815', 'rahmah2@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `Matric_number` varchar(50) NOT NULL,
  `STU_name` varchar(100) DEFAULT NULL,
  `STU_email` varchar(100) DEFAULT NULL,
  `STU_phone` varchar(20) DEFAULT NULL,
  `STU_Block` varchar(50) DEFAULT NULL,
  `STU_housenumber` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`Matric_number`, `STU_name`, `STU_email`, `STU_phone`, `STU_Block`, `STU_housenumber`) VALUES
('AD230180', 'Tan Mei Ling', 'ad230180@gmail.com', '01298653566', 'K', 'K402'),
('AD240140', 'James', 'james@gmail.com', '01234567894', 'B', 'B204'),
('CI230009', 'LIM SIEW LEE', 'limsiewlee@gmail.com', '0186433567', 'B', 'B04'),
('CI230109', 'AISYAH', 'aisyah@gmail.com', '0124567890', 'N', 'N04'),
('ci230130', 'Zulkifli', 'zul@gmail.com', '019865242363', 'A', 'A06'),
('CI230132', 'Ali Bin Ahmad', 'ali@gmail.com', '0123456789', 'A', 'A04'),
('DI230055', 'NUR AQEELA HUSNA BINTI MANSOR', 'qeela@gmail.com', '017-3663197', 'L', 'L303');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courier`
--
ALTER TABLE `courier`
  ADD PRIMARY KEY (`CourierID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`FeedbackID`);

--
-- Indexes for table `logparcelregister`
--
ALTER TABLE `logparcelregister`
  ADD PRIMARY KEY (`logID`),
  ADD KEY `TrackingNumber` (`TrackingNumber`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `Matric_number` (`Matric_number`),
  ADD KEY `fk_order_tracking` (`TrackingNumber`);

--
-- Indexes for table `parcel`
--
ALTER TABLE `parcel`
  ADD PRIMARY KEY (`TrackingNumber`),
  ADD UNIQUE KEY `ItemNumber` (`ItemNumber`),
  ADD KEY `CourierID` (`CourierID`),
  ADD KEY `FK_Parcel_Student` (`Matric_number`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`paymentID`),
  ADD KEY `TrackingNumber` (`TrackingNumber`),
  ADD KEY `fk_payment_student` (`Matric_number`);

--
-- Indexes for table `runner`
--
ALTER TABLE `runner`
  ADD PRIMARY KEY (`RunnerID`);

--
-- Indexes for table `runnerjob`
--
ALTER TABLE `runnerjob`
  ADD PRIMARY KEY (`JobID`),
  ADD KEY `RunnerID` (`RunnerID`),
  ADD KEY `OrderID` (`OrderID`);

--
-- Indexes for table `schedulestaff`
--
ALTER TABLE `schedulestaff`
  ADD PRIMARY KEY (`ScheduleID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`Matric_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `FeedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parcel`
--
ALTER TABLE `parcel`
  MODIFY `ItemNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `runnerjob`
--
ALTER TABLE `runnerjob`
  MODIFY `JobID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logparcelregister`
--
ALTER TABLE `logparcelregister`
  ADD CONSTRAINT `logparcelregister_ibfk_1` FOREIGN KEY (`TrackingNumber`) REFERENCES `parcel` (`TrackingNumber`),
  ADD CONSTRAINT `logparcelregister_ibfk_2` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`);

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `fk_order_tracking` FOREIGN KEY (`TrackingNumber`) REFERENCES `parcel` (`TrackingNumber`),
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`Matric_number`) REFERENCES `student` (`Matric_number`);

--
-- Constraints for table `parcel`
--
ALTER TABLE `parcel`
  ADD CONSTRAINT `FK_Parcel_Student` FOREIGN KEY (`Matric_number`) REFERENCES `student` (`Matric_number`),
  ADD CONSTRAINT `parcel_ibfk_1` FOREIGN KEY (`CourierID`) REFERENCES `courier` (`CourierID`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_student` FOREIGN KEY (`Matric_number`) REFERENCES `student` (`Matric_number`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`TrackingNumber`) REFERENCES `parcel` (`TrackingNumber`);

--
-- Constraints for table `runnerjob`
--
ALTER TABLE `runnerjob`
  ADD CONSTRAINT `runnerjob_ibfk_1` FOREIGN KEY (`RunnerID`) REFERENCES `runner` (`RunnerID`),
  ADD CONSTRAINT `runnerjob_ibfk_2` FOREIGN KEY (`OrderID`) REFERENCES `order` (`OrderID`);

--
-- Constraints for table `schedulestaff`
--
ALTER TABLE `schedulestaff`
  ADD CONSTRAINT `schedulestaff_ibfk_1` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
