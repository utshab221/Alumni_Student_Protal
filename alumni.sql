-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2025 at 11:06 PM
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
-- Database: `alumni`
--

-- --------------------------------------------------------

--
-- Table structure for table `achievement`
--

CREATE TABLE `achievement` (
  `id` int(11) NOT NULL,
  `achievement_id` int(10) DEFAULT NULL,
  `name` varchar(30) DEFAULT NULL,
  `std_id` int(11) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `title` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `achievement_date` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `achievement`
--

INSERT INTO `achievement` (`id`, `achievement_id`, `name`, `std_id`, `department`, `title`, `description`, `achievement_date`, `image`) VALUES
(2, 101011, NULL, NULL, NULL, 'tech fest', 'successfully organised this national event with a great opportunity to with the club members of nsucec', '2025-08-13', 'uploads/Student-Management-System.webp'),
(3, 32327, NULL, NULL, NULL, 'gamewave 2.0', 'volunteer in gamewave 2.0, gathered a great experience', '2025-09-04', 'uploads/book.jpg'),
(4, 123456, NULL, 21322, 'SDF', 'rtyuither123', 'bdufuf shusdu ffieife bgsd  kv vjd gdmdd  hdwydsdnc', '2025-09-11', 'uploads/b1.jpg'),
(5, 123456, NULL, 21322, 'SDF', 'rtyuither123', 'bdufuf shusdu ffieife bgsd  kv vjd gdmdd  hdwydsdnc', '2025-09-11', 'uploads/b1.jpg'),
(6, 3232723, 'abc', 3234568, 'ece', 'abc', 'the is  hue hhd ndu njduf ', '2025-09-04', 'uploads/b1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_board`
--
-- Error reading structure for table alumni.alumni_board: #1932 - Table &#039;alumni.alumni_board&#039; doesn&#039;t exist in engine
-- Error reading data for table alumni.alumni_board: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `alumni`.`alumni_board`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `alumni_board2`
--

CREATE TABLE `alumni_board2` (
  `alumni_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `graduation_year` year(4) NOT NULL,
  `current_workplace` varchar(150) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `hometown` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `social_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni_board2`
--

INSERT INTO `alumni_board2` (`alumni_id`, `name`, `graduation_year`, `current_workplace`, `position`, `hometown`, `image`, `email`, `social_link`) VALUES
('23245690', 'Jahid Malik', '2024', 'pata pata', 'collector', 'Rajshahi', 'uploads/formal5.jpeg', 'jm@jm.com', 'https://www.facebook.com/'),
('25287', 'kamal hussain', '2024', 'abcd international', 'manager', 'dhaka', 'uploads/formal4.jpeg', 'ks@ks.com', 'https://www.facebook.com/'),
('390987', 'jessica jain', '2024', 'netcom', 'management', 'saidpure', 'uploads/formal2.jpeg', 'js@ja.com', 'https://www.facebook.com/'),
('90091', 'julfikar utshab', '2025', 'Google', 'IT Officer', 'Rangpur', 'uploads/IMG_20220117_022810.jpg', 'julfikarutshab@gmail.com', 'https://www.facebook.com/');

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `id` int(11) NOT NULL,
  `announce_id` int(10) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement`
--

INSERT INTO `announcement` (`id`, `announce_id`, `title`, `content`, `created_at`) VALUES
(4, 4321, 'good news everyone', 'we are thrilled to announce that an event is going to be held on upcoming frinday nest ', '2025-09-14 11:50:11'),
(5, 2211111, 'orientation', 'need 10 voluntter for the upcoming orientation programm', '2025-09-14 12:01:32');

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `id` int(11) NOT NULL,
  `donation_id` int(10) DEFAULT NULL,
  `donation_type` enum('Money','food','cloth','Books','Equipment','Other') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`id`, `donation_id`, `donation_type`, `description`, `image`, `created_at`) VALUES
(7, 1212, 'Money', 'need money for a patient', 'uploads/charity-donation-fundraising-flyer-poster-template-design-b4d02a822bf5947e33f441ab553a9724_screen.jpg', '2025-09-15 21:31:16'),
(8, 87654, 'food', 'need food for poor people', 'uploads/fundraising-help-flyer-template-b50e36c0bd09d10dfede2360ac6f5a6f_screen.jpg', '2025-09-15 21:45:04');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id`, `event_id`, `title`, `description`, `event_date`, `location`, `image`) VALUES
(1, NULL, 'Friendly FOOTBALL MATCH', 'this will be a friendly gaming tournament full free of entry fee. just we will have some fun together.', '2025-09-26', 'on campus', 'Untitled.jpeg'),
(7, 12344, 'game', 'pagla game fataw bankhu', '2025-09-17', 'plaza', 'Asian-Cup-Final-2019-Hasan-Al-Haydos-Qatar-Japan-Takumi-Minamino.webp'),
(8, 21212, 'Cricket', 'a Friendly cricket match between alumni and student', '2025-09-18', 'outdoor field', 'cricket-bat-ball-26560801.webp');

-- --------------------------------------------------------

--
-- Table structure for table `job`
--

CREATE TABLE `job` (
  `id` int(11) NOT NULL,
  `job_id` int(11) DEFAULT NULL,
  `job_title` varchar(150) DEFAULT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `job_type` enum('Internship','Full-Time','Part-Time') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `dateline` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job`
--

INSERT INTO `job` (`id`, `job_id`, `job_title`, `company_name`, `job_type`, `description`, `dateline`) VALUES
(2, 111, 'abc', 'ALPHA', '', 'asbu r jabu tor kno kam nai khali hajira din tui', '2025-09-18'),
(3, 3322, 'kamla', 'cec', '', 'khali kamla deya kam r kno kam nai r ace politics nongra politics', '2025-09-17'),
(4, 1010, 'volunteer', 'CEC', '', 'you will have to perform as a volunteer nothing else, zero salary ', '2025-09-17');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `admission_year` year(4) NOT NULL,
  `current_semester` int(11) NOT NULL,
  `division` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `student_id`, `name`, `admission_year`, `current_semester`, `division`) VALUES
(2, '2132698642', 'Julfikar Utshab', '2021', 9, 'RANGPUR'),
(3, '213569842', 'abul hasem', '2023', 6, 'RAJSHAHI');

-- --------------------------------------------------------

--
-- Table structure for table `student_phone_number`
--

CREATE TABLE `student_phone_number` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `phone_number` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_phone_number`
--

INSERT INTO `student_phone_number` (`id`, `student_id`, `phone_number`) VALUES
(1, '2132698642', '01761221031'),
(2, '2132698642', '01878645797'),
(3, '213569842', '01876543211');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `degree` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `graduation_year` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `first_name`, `last_name`, `email`, `degree`, `department`, `graduation_year`) VALUES
(1, 'julfikar', 'utshab', 'julfikarutshab@gmail.com', 'BS in CSE', 'ECE', NULL),
(3, 'abdul', 'bari', 'abdulbari@gmail.com', 'eee', 'ece', NULL),
(5, 'abdul', 'hasem', 'abdul.hasem@gmail.com', 'CSE', 'ECE', NULL),
(6, 'samad', 'majumder', 's.m@gmail.com', 'ECO', 'Economics', '2022'),
(7, 'seam', 'ahmed', 's.a@gmail.com', 'eco', 'economics', '2023');

-- --------------------------------------------------------

--
-- Table structure for table `user_phone_number`
--

CREATE TABLE `user_phone_number` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_phone_number`
--

INSERT INTO `user_phone_number` (`id`, `user_id`, `phone_number`) VALUES
(1, 1, '01761221031'),
(2, 1, '01878645797'),
(3, 3, '01761221931'),
(4, 5, '01761221039'),
(5, 5, '01761221039'),
(6, 6, '01761331031'),
(7, 7, '01790551051');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievement`
--
ALTER TABLE `achievement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni_board2`
--
ALTER TABLE `alumni_board2`
  ADD PRIMARY KEY (`alumni_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job`
--
ALTER TABLE `job`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `unique_auto_id` (`id`);

--
-- Indexes for table `student_phone_number`
--
ALTER TABLE `student_phone_number`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_phone_number`
--
ALTER TABLE `user_phone_number`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `achievement`
--
ALTER TABLE `achievement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `job`
--
ALTER TABLE `job`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student_phone_number`
--
ALTER TABLE `student_phone_number`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_phone_number`
--
ALTER TABLE `user_phone_number`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `student_phone_number`
--
ALTER TABLE `student_phone_number`
  ADD CONSTRAINT `student_phone_number_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
