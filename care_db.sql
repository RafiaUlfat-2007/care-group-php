-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2026 at 01:27 PM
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
-- Database: `care_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `email`, `password`, `is_active`, `created_at`) VALUES
(1, 'Adaam', 'adam.admin@caregroup.pk', '$2y$10$Gp./8sp/PTy1Rje5v6W6DuQm4kipg7.g0S3B4GQxAZu9tLwi4g/6u', 1, '2026-06-24 03:46:15');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(10) UNSIGNED NOT NULL,
  `patient_id` int(10) UNSIGNED DEFAULT NULL,
  `doctor_id` int(10) UNSIGNED NOT NULL,
  `patient_name` varchar(150) NOT NULL,
  `patient_contact` varchar(30) DEFAULT NULL,
  `patient_email` varchar(150) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason_for_visit` text DEFAULT NULL,
  `status` enum('Pending','Confirmed','Accepted','Completed','Cancelled','Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `patient_name`, `patient_contact`, `patient_email`, `appointment_date`, `appointment_time`, `reason_for_visit`, `status`, `created_at`) VALUES
(3, 1, 1, 'Hifza Khan', '03000000001', 'hifza@caregroup.pk', '2026-06-30', '03:00:00', 'NOT WELL', 'Pending', '2026-06-26 02:12:06'),
(4, 1, 2, 'Hifza Khan', '03000000001', 'hifza@caregroup.pk', '2026-07-01', '16:00:00', 'CHECK UP', 'Pending', '2026-06-26 02:13:06'),
(5, 2, 5, 'Malaika Alvi', '+923322007914', 'malaika@caregroup.pk', '2026-06-29', '06:40:00', 'reports checkup', 'Pending', '2026-06-26 02:16:20'),
(6, 2, 6, 'Malaika Alvi', '+923322007914', 'malaika@caregroup.pk', '2026-07-03', '19:25:00', 'feeling low', 'Pending', '2026-06-26 02:17:18'),
(7, 3, 3, 'Rehman', '+923322007987', 'rehman@caregroup.pk', '2026-06-27', '19:30:00', 'acne', 'Pending', '2026-06-26 02:18:34'),
(8, 3, 1, 'Rehman', '+923322007987', 'rehman@caregroup.pk', '2026-08-11', '03:00:00', 'not well', 'Confirmed', '2026-06-26 02:21:32'),
(9, 4, 2, 'Haris Sheikh', '+923324007987', 'haris@caregroup.pk', '2026-07-24', '10:00:00', 'heart attack', 'Pending', '2026-06-26 02:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `city_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`city_id`, `name`, `is_active`, `created_at`) VALUES
(1, 'Karachi', 1, '2026-06-20 13:17:16'),
(2, 'Lahore', 1, '2026-06-20 13:17:16'),
(3, 'Islamabad', 0, '2026-06-20 13:17:16'),
(4, 'Multan', 0, '2026-06-20 13:17:16'),
(5, 'Rawalpindi', 1, '2026-06-20 13:17:16'),
(6, 'Faisalabad', 1, '2026-06-20 13:17:16'),
(7, 'Peshawar', 1, '2026-06-20 13:17:16'),
(8, 'Quetta', 1, '2026-06-20 13:17:16'),
(9, 'Kashmir', 1, '2026-06-20 13:34:07'),
(11, 'swat', 1, '2026-06-26 02:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`) VALUES
(1, 'Bushra Touheed', 'bushratouheed280@gmail.com', '+923330241724', 'General Inquiry', 'where is your hospital ?', '2026-06-26 02:25:56');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL DEFAULT 'Male',
  `age` tinyint(3) UNSIGNED DEFAULT NULL,
  `city` varchar(80) NOT NULL,
  `specialization` varchar(120) NOT NULL,
  `qualification` varchar(200) DEFAULT NULL,
  `license_no` varchar(100) DEFAULT NULL,
  `experience_years` int(10) UNSIGNED DEFAULT 0,
  `clinic_name` varchar(200) DEFAULT NULL,
  `clinic_address` text DEFAULT NULL,
  `fee` decimal(10,2) DEFAULT NULL,
  `available_days` varchar(255) DEFAULT NULL,
  `available_time` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `full_name`, `email`, `password`, `phone`, `address`, `gender`, `age`, `city`, `specialization`, `qualification`, `license_no`, `experience_years`, `clinic_name`, `clinic_address`, `fee`, `available_days`, `available_time`, `bio`, `profile_photo`, `created_at`) VALUES
(1, 'Dr. Bilal Ahmed', 'bilalahmed@caregroup.pk', '$2y$10$TZ9Q7EWe762xW82RvPnpf.QyncSV8e7BAFwWWYxz3gMRZzGLXMBpq', '+92 300 1110002', 'Gulberg, Lahore', 'Male', 31, 'Lahore', 'Pediatrics', 'MBBS, DCH', '34565', 8, 'Little Angels Pediatric Clinic', 'Clinic #27, Satellite Town, Lahore', 1500.00, NULL, NULL, 'Providing comprehensive healthcare services for infants, children, and adolescents.', 'doctor_6a3bb788168de.jpg', '2026-06-24 03:55:04'),
(2, 'Dr. Hanzala', 'hanzala@caregroup.pk', '$2y$10$FFWh8barEY4Q4A6ca/zfyeK7H7lKxpaZeJAva007rN5dSbOWuH3ZC', '+923322007914', 'House #67, F-10 Markaz, Islamabad', 'Male', 42, 'Kashmir', 'Cardiology', 'FCPS', '34565', 17, 'HeartCare Cardiology Clinic', 'Clinic #5, Shahrah-e-Faisal, Kashmir', 2000.00, NULL, NULL, 'Expert in heart diseases and cardiovascular care.', 'dr_6a3bb8fe2e32d.jpg', '2026-06-24 04:01:18'),
(3, 'Dr. Hira Iqbal', 'hira.iqbal@caregroup.pk', '$2y$10$YeA1j69Pm1RmFs1tyQfwLOmY4GLN9YdDXW8BuqMXdjYiomlR9AG5m', '+923333007914', 'Office #304, F-8 Markaz, Islamabad', 'Female', 35, 'Karachi', 'Dermatology', 'MBBS, MD (Dermatology)', '34569', 7, 'SkinGlow Dermatology Center', 'Clinic #22, Blue Area, Karachi', 2000.00, NULL, NULL, 'Specialized in skin, hair, and nail treatments.', 'dr_6a3bbb2468b25.jpg', '2026-06-24 04:10:28'),
(4, 'Dr. Omar Ali', 'omar.ali@caregroup.pk', '$2y$10$mULX3.D5OiEYxzoyIsOF6eDLxSkhJG7nk8Z9DuEwm5SMytOdYfBLK', '+923533007914', 'House #67, F-10 Markaz, Islamabad', 'Male', 39, 'Lahore', 'Dermatology', 'MBBS, MD (Dermatology)', '34564', 12, 'SkinGlow Dermatology Clinic', 'Clinic #50, Blue Area, Lahore', 1500.00, NULL, NULL, 'Specialized in skin, hair, and nail treatments.', 'dr_6a3bbd8f757b2.jpg', '2026-06-24 04:20:47'),
(5, 'Dr. Sara Malik', 'sara.malik@caregroup.pk', '$2y$10$5.nUKvONhM0jArrJuaPonOXKe8WR9YvGa1oOuhxrnh5dAC7Kq0Lve', '03355007914', 'House #34, F-11/2, Islamabad, Pakistan', 'Male', 50, 'Islamabad', 'Gynecology', 'MBBS, FCPS (Gynecology)', '34565', 35, 'Women\'s Health Center', 'Clinic #8, Shahrah-e-Faisal, Islamabad, Pakistan', 2500.00, NULL, NULL, 'Specialized in women\'s reproductive health, pregnancy care, and gynecological treatments.', 'dr_6a3bbf9fedee2.jpg', '2026-06-24 04:29:36'),
(6, 'Dr. Usama', 'usama@caregroup.pk', '$2y$10$lrP45DlaVj9hgcavUzNMJuQTzmplhde3/F0VBMDXp/v43qyb.r4T6', '03322007954', 'House #62, Bahria Town Phase 7, Rawalpindi, Pakistan', 'Male', 32, 'Rawalpindi', 'Orthopedics', 'MBBS, FCPS (Orthopedics)', '34565', 12, 'Bone & Joint Care Clinic', 'Office #205, Medical Plaza, Gulberg III, Rawalpindi, Pakistan', 2000.00, NULL, NULL, 'Treatment of bones, joints, and musculoskeletal conditions.', 'dr_6a3bc0cc34c24.jpg', '2026-06-24 04:34:36');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedules`
--

CREATE TABLE `doctor_schedules` (
  `schedule_id` int(10) UNSIGNED NOT NULL,
  `doctor_id` int(10) UNSIGNED NOT NULL,
  `day_of_week` enum('Mon','Tue','Wed','Thu','Fri','Sat','Sun') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_duration_minutes` smallint(5) UNSIGNED NOT NULL DEFAULT 30,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_schedules`
--

INSERT INTO `doctor_schedules` (`schedule_id`, `doctor_id`, `day_of_week`, `start_time`, `end_time`, `slot_duration_minutes`, `is_active`, `created_at`) VALUES
(22, 1, 'Tue', '02:00:00', '06:00:00', 30, 1, '2026-06-26 01:59:04'),
(23, 1, 'Mon', '14:00:00', '18:00:00', 30, 1, '2026-06-26 02:00:07'),
(24, 2, 'Wed', '15:00:00', '17:00:00', 20, 1, '2026-06-26 02:02:57'),
(25, 2, 'Fri', '09:00:00', '11:00:00', 20, 1, '2026-06-26 02:03:47'),
(26, 3, 'Sat', '18:00:00', '20:00:00', 15, 1, '2026-06-26 02:04:54'),
(27, 3, 'Sun', '16:00:00', '18:00:00', 15, 1, '2026-06-26 02:05:35'),
(28, 4, 'Thu', '17:10:00', '19:10:00', 20, 1, '2026-06-26 02:06:35'),
(29, 5, 'Mon', '06:10:00', '07:10:00', 15, 1, '2026-06-26 02:09:13'),
(30, 5, 'Thu', '08:10:00', '13:10:00', 15, 1, '2026-06-26 02:09:51'),
(31, 6, 'Fri', '19:10:00', '20:10:00', 15, 1, '2026-06-26 02:10:46');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `full_name`, `username`, `email`, `phone`, `address`, `gender`, `date_of_birth`, `profile_photo`, `password`, `created_at`) VALUES
(1, 'Hifza Khan', 'hifza', 'hifza@caregroup.pk', '03000000001', 'House #67, F-10 Markaz, Islamabad', 'Female', '1995-06-21', 'pt_6a3bb182d717e.jpg', '$2y$10$dqxBrpeZ0YjVPCSuPWXT4OiF.McLpkfvg1MM9frBpCrOeiHQIGkha', '2026-06-24 03:29:22'),
(2, 'Malaika Alvi', 'malaika', 'malaika@caregroup.pk', '+923322007914', 'House #88, DHA Phase 2, Lahore', 'Female', '2002-01-07', 'pt_6a3bb21d99a34.jpg', '$2y$10$WTbWdvItUyUsZIy8WOdXku8F8TBTgAjH46DTQbZ9iuEZn96DzJq/O', '2026-06-24 03:31:57'),
(3, 'Rehman', 'rehman', 'rehman@caregroup.pk', '+923322007987', 'House #41, Satellite Town, Quetta', 'Male', '2005-04-03', 'pt_6a3bb2ec9a3b6.jpg', '$2y$10$MBC89O9FByT4smDQJ/tvA.o166iRxJEjQUfk0bfdSwMdGX46FH926', '2026-06-24 03:35:24'),
(4, 'Haris Sheikh', 'haris', 'haris@caregroup.pk', '+923324007987', 'House #12, Block A, Gulshan-e-Iqbal, Karachi', 'Male', '2003-06-06', 'pt_6a3bb366410ce.jpg', '$2y$10$EFKz95vs8IW/Iu3WB4NzCeAVn1f5Yh3e6zJJvMGdRKdxTsc5ucE1G', '2026-06-24 03:37:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `uq_admins_username` (`username`),
  ADD UNIQUE KEY `uq_admins_email` (`email`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `idx_appt_patient` (`patient_id`),
  ADD KEY `idx_appt_doctor` (`doctor_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`city_id`),
  ADD UNIQUE KEY `uq_cities_name` (`name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `idx_contact_messages_email` (`email`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `uq_doctors_email` (`email`);

--
-- Indexes for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `idx_sched_doctor` (`doctor_id`),
  ADD KEY `idx_sched_doctor_day` (`doctor_id`,`day_of_week`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `uq_patients_username` (`username`),
  ADD UNIQUE KEY `uq_patients_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `city_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  MODIFY `schedule_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appt_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appt_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE SET NULL;

--
-- Constraints for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD CONSTRAINT `fk_sched_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
