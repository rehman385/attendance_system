-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2025 at 11:49 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ams_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendancerecords`
--

CREATE TABLE `attendancerecords` (
  `AttendanceID` int(11) NOT NULL,
  `StudentID` int(11) NOT NULL,
  `CourseID` varchar(10) NOT NULL,
  `AttendanceDate` date NOT NULL,
  `Status` enum('Present','Absent','Leave') NOT NULL DEFAULT 'Absent',
  `Remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendancerecords`
--

INSERT INTO `attendancerecords` (`AttendanceID`, `StudentID`, `CourseID`, `AttendanceDate`, `Status`, `Remarks`) VALUES
(1, 1, 'CS-302', '2025-10-25', 'Present', NULL),
(2, 10, 'CS-302', '2025-10-25', 'Present', NULL),
(3, 11, 'CS-302', '2025-10-25', 'Absent', NULL),
(4, 12, 'CS-302', '2025-10-25', 'Absent', NULL),
(5, 13, 'CS-302', '2025-10-25', 'Absent', NULL),
(6, 14, 'CS-302', '2025-10-25', 'Absent', NULL),
(7, 15, 'CS-302', '2025-10-25', 'Absent', NULL),
(8, 16, 'CS-302', '2025-10-25', 'Absent', NULL),
(9, 17, 'CS-302', '2025-10-25', 'Absent', NULL),
(10, 18, 'CS-302', '2025-10-25', 'Absent', NULL),
(11, 19, 'CS-302', '2025-10-25', 'Absent', NULL),
(12, 2, 'CS-302', '2025-10-25', 'Absent', NULL),
(13, 20, 'CS-302', '2025-10-25', 'Absent', NULL),
(14, 21, 'CS-302', '2025-10-25', 'Absent', NULL),
(15, 22, 'CS-302', '2025-10-25', 'Absent', NULL),
(16, 23, 'CS-302', '2025-10-25', 'Absent', NULL),
(17, 24, 'CS-302', '2025-10-25', 'Absent', NULL),
(18, 25, 'CS-302', '2025-10-25', 'Absent', NULL),
(19, 26, 'CS-302', '2025-10-25', 'Absent', NULL),
(20, 27, 'CS-302', '2025-10-25', 'Absent', NULL),
(21, 28, 'CS-302', '2025-10-25', 'Absent', NULL),
(22, 29, 'CS-302', '2025-10-25', 'Absent', NULL),
(23, 3, 'CS-302', '2025-10-25', 'Absent', NULL),
(24, 30, 'CS-302', '2025-10-25', 'Absent', NULL),
(25, 31, 'CS-302', '2025-10-25', 'Absent', NULL),
(26, 32, 'CS-302', '2025-10-25', 'Absent', NULL),
(27, 33, 'CS-302', '2025-10-25', 'Absent', NULL),
(28, 34, 'CS-302', '2025-10-25', 'Absent', NULL),
(29, 35, 'CS-302', '2025-10-25', 'Absent', NULL),
(30, 36, 'CS-302', '2025-10-25', 'Absent', NULL),
(31, 37, 'CS-302', '2025-10-25', 'Absent', NULL),
(32, 38, 'CS-302', '2025-10-25', 'Absent', NULL),
(33, 39, 'CS-302', '2025-10-25', 'Absent', NULL),
(34, 4, 'CS-302', '2025-10-25', 'Absent', NULL),
(35, 40, 'CS-302', '2025-10-25', 'Absent', NULL),
(36, 41, 'CS-302', '2025-10-25', 'Absent', NULL),
(37, 42, 'CS-302', '2025-10-25', 'Absent', NULL),
(38, 43, 'CS-302', '2025-10-25', 'Absent', NULL),
(39, 44, 'CS-302', '2025-10-25', 'Absent', NULL),
(40, 45, 'CS-302', '2025-10-25', 'Absent', NULL),
(41, 46, 'CS-302', '2025-10-25', 'Absent', NULL),
(42, 47, 'CS-302', '2025-10-25', 'Absent', NULL),
(43, 48, 'CS-302', '2025-10-25', 'Absent', NULL),
(44, 49, 'CS-302', '2025-10-25', 'Absent', NULL),
(45, 5, 'CS-302', '2025-10-25', 'Absent', NULL),
(46, 50, 'CS-302', '2025-10-25', 'Absent', NULL),
(47, 51, 'CS-302', '2025-10-25', 'Absent', NULL),
(48, 52, 'CS-302', '2025-10-25', 'Absent', NULL),
(49, 53, 'CS-302', '2025-10-25', 'Absent', NULL),
(50, 54, 'CS-302', '2025-10-25', 'Absent', NULL),
(51, 55, 'CS-302', '2025-10-25', 'Absent', NULL),
(52, 56, 'CS-302', '2025-10-25', 'Absent', NULL),
(53, 57, 'CS-302', '2025-10-25', 'Absent', NULL),
(54, 58, 'CS-302', '2025-10-25', 'Absent', NULL),
(55, 59, 'CS-302', '2025-10-25', 'Absent', NULL),
(56, 6, 'CS-302', '2025-10-25', 'Absent', NULL),
(57, 60, 'CS-302', '2025-10-25', 'Absent', NULL),
(58, 61, 'CS-302', '2025-10-25', 'Absent', NULL),
(59, 62, 'CS-302', '2025-10-25', 'Present', NULL),
(60, 63, 'CS-302', '2025-10-25', 'Absent', NULL),
(61, 64, 'CS-302', '2025-10-25', 'Absent', NULL),
(62, 65, 'CS-302', '2025-10-25', 'Absent', NULL),
(63, 66, 'CS-302', '2025-10-25', 'Absent', NULL),
(64, 67, 'CS-302', '2025-10-25', 'Absent', NULL),
(65, 7, 'CS-302', '2025-10-25', 'Present', NULL),
(66, 8, 'CS-302', '2025-10-25', 'Absent', NULL),
(67, 9, 'CS-302', '2025-10-25', 'Absent', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `CourseID` varchar(10) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `CreditHours` varchar(10) NOT NULL,
  `TeacherID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`CourseID`, `CourseName`, `CreditHours`, `TeacherID`) VALUES
('CS-302', 'Object-oriented Programming', '4 (3+1)', 1),
('CS-304', 'Database System', '4 (3+1)', 2),
('CS-306', 'Digital Logic & Design', '3 (2+1)', 3),
('ENG-302', 'Expository Writing', '3 (3+0)', 5),
('Math-302', 'Multivariable Calculus', '3 (3+0)', 4),
('PS-302', 'Ideology & Constitution of Pakistan', '2 (2+0)', 6);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `StudentID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `RegistrationNo` varchar(20) NOT NULL,
  `FullName` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`StudentID`, `UserID`, `RegistrationNo`, `FullName`) VALUES
(1, 8, '2K24-CS-1', 'Abdul Moeed S/o Abdul Jalil Arain'),
(2, 9, '2K24-CS-2', 'Abdul Haseeb Shaikh S/o Sarfraz Ahmed Shaikh Shaikh'),
(3, 10, '2K24-CS-3', 'Abdul Hanan S/o Zulifqar Ali Chohan'),
(4, 11, '2K24-CS-4', 'Abdul Mateen S/o Muhammad Aslam Khoja'),
(5, 12, '2K24-CS-5', 'Abdul Malik S/o Ali Akber Mahar'),
(6, 13, '2K24-CS-6', 'Abdul Basit S/o M Anwar Kashmiri'),
(7, 14, '2K24-CS-7', 'Abdul Hafeez S/o Muhammad Aslam Dars'),
(8, 15, '2K24-CS-8', 'Hiba Aisha D/o Muhammad Waris Jat'),
(9, 16, '2K24-CS-9', 'Hunain Ali S/o Abdul Hakeem Qureshi'),
(10, 17, '2K24-CS-10', 'Aftab Ali S/o Arbab Khaskheli Khaskheli'),
(11, 18, '2K24-CS-11', 'Ahsaan Ali Darban S/o Hoat Ali Darban Darban'),
(12, 19, '2K24-CS-12', 'Akhtar Hussain S/o Muhammad Suleman Gabole'),
(13, 20, '2K24-CS-13', 'Amrash S/o Thanwar Dass Kolhi'),
(14, 21, '2K24-CS-14', 'Asad Ali Asghar S/o Muhammad Asghar Arain'),
(15, 22, '2K24-CS-15', 'Asbah Aamna D/o Muhammad Aamir Khanzada'),
(16, 23, '2K24-CS-16', 'Irfan S/o Sonomal Oad'),
(17, 24, '2K24-CS-17', 'Khansa Fatima D/o Muhammad Nasir Shaikh'),
(18, 25, '2K24-CS-18', 'Barkat Ali S/o Motia Khan Bangwar'),
(19, 26, '2K24-CS-19', 'Huzaifa S/o Imdad Ali Bhutto'),
(20, 27, '2K24-CS-20', 'Ishfaque Ali S/o Mubarak Soomro'),
(21, 28, '2K24-CS-21', 'Jahanzeb S/o Muhammad Malook Rind'),
(22, 29, '2K24-CS-22', 'Jameel S/o Ghulam Rasool Jamali'),
(23, 30, '2K24-CS-23', 'Jaswant S/o Kapil Dev Maheshwari'),
(24, 31, '2K24-CS-24', 'Jawad Hussain S/o Ghulam Shabir Khuhro'),
(25, 32, '2K24-CS-25', 'Kaleemullah S/o Abdul Ghaffar Shabrani'),
(26, 33, '2K24-CS-26', 'Kashif Ali S/o Wazir Ali Hothipoto'),
(27, 34, '2K24-CS-27', 'Kelash S/o Devsi Bheel'),
(28, 35, '2K24-CS-28', 'Kelash S/o Chetan Meghwar'),
(29, 36, '2K24-CS-29', 'Kiran D/o Shams-Ud-Din Dhiloo'),
(30, 37, '2K24-CS-30', 'Mazhar Ul Haque S/o Abdul Haque Palli'),
(31, 38, '2K24-CS-31', 'Mohammad Yasin S/o Mohammad Aslam Laghari'),
(32, 39, '2K24-CS-32', 'Moiz Ur Rehman S/o Nadeem Ahmed Shaikh'),
(33, 40, '2K24-CS-33', 'Muhammad Asharib S/o Muhammad Arif Bhatti'),
(34, 41, '2K24-CS-34', 'Muhammad Hamza Faisal S/o Muhammad Faisal Sheikh'),
(35, 42, '2K24-CS-35', 'Muhammad Rauf S/o Mansoor Ahmed Rind'),
(36, 43, '2K24-CS-36', 'Muhammad Umar S/o Abdul Fatah Ghanghro'),
(37, 44, '2K24-CS-37', 'Muhammad Tahir Hussain S/o Sajid Ali Memon'),
(38, 45, '2K24-CS-38', 'Muhammad Saleem S/o Muhammad Ismail Junejo'),
(39, 46, '2K24-CS-39', 'Muhammad Kaif S/o Shahid Hussain Qureshi'),
(40, 47, '2K24-CS-40', 'Muhammad Raza S/o Rustam Ali Halepoto'),
(41, 48, '2K24-CS-41', 'Komal D/o Ramchand Meghwar'),
(42, 49, '2K24-CS-42', 'Muhammad Kamran S/o Muhammad Siddique Nihalani'),
(43, 50, '2K24-CS-43', 'Muhammad Abdullah S/o Jawed Ali Lodhi'),
(44, 51, '2K24-CS-44', 'Muhammad Huzaim S/o Abdul Sami Shaikh'),
(45, 52, '2K24-CS-45', 'Muzzafar Ali S/o Mazhar Ali Jamro'),
(46, 53, '2K24-CS-46', 'Nazim Ali S/o Azam Khan Lashari'),
(47, 54, '2K24-CS-47', 'Muhammad Mubeen S/o Ghulam Yaseen Mangi'),
(48, 55, '2K24-CS-48', 'Qais Ul Hassan Shaikh S/o Abdul Waheed Shaikh Shaikh'),
(49, 56, '2K24-CS-49', 'Muhammad Uzair Khan S/o Aurangzaib Khan Kaimkhani'),
(50, 57, '2K24-CS-50', 'Salman Khan S/o Muzafar Ali Laghari'),
(51, 58, '2K24-CS-51', 'Samar Hussain S/o Shoukat Ali Mari'),
(52, 59, '2K24-CS-52', 'Muzamil Hussain S/o Manzoor Hussain Nahiyoon'),
(53, 60, '2K24-CS-53', 'Sanaullah S/o Ghulam Qadir Shaikh'),
(54, 61, '2K24-CS-54', 'Shankar S/o Chetan Kolhi'),
(55, 62, '2K24-CS-55', 'Shoukat Ali S/o Muhammad Suleman Mirani'),
(56, 63, '2K24-CS-56', 'Muhammad Umer S/o Habib Asif Arain'),
(57, 64, '2K24-CS-57', 'Muhammad Ahsan S/o Khushi Muhammad Mughal'),
(58, 65, '2K24-CS-58', 'Ubada Bin Aslam S/o Muhammad Aslam Sial'),
(59, 66, '2K24-CS-59', 'Zuhaib Ali S/o Mushtaque Ali Hisbani'),
(60, 67, '2K24-CS-60', 'Nimra D/o Ghulam Rasool Khokhar'),
(61, 68, '2K24-CS-61', 'Raza Hayat S/o Tarique Hayat Pathan'),
(62, 69, '2K24-CS-62', 'Umair Afzal S/o Muhammad Afzal Kashmiri'),
(63, 70, '2K24-CS-63', 'Aisha D/o Ali Bux Laghari'),
(64, 71, '2K24-CS-64', 'Bilal Ahmed S/o Abdul Rasheed Arain'),
(65, 72, '2K24-CS-65', 'Jetha Nand S/o Pahlaj Rai Hindu'),
(66, 73, '2K24-CS-66', 'Rohit S/o Arjun Kumar Malhi'),
(67, 74, '2K24-CS-67', 'Wafa Zahra D/o Shahid Ali Chandiyo');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `TeacherID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`TeacherID`, `UserID`, `FullName`) VALUES
(1, 2, 'Mr. Tasaduq Hussain.'),
(2, 3, 'Mr. Amir Bangish'),
(3, 4, 'Mr. Ghulam Hussain'),
(4, 5, 'Mr. Veero Mal'),
(5, 6, 'Mr. Jahanzeb Talpur'),
(6, 7, 'Dr. Farkhanda Warsi');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `ScheduleID` int(11) NOT NULL,
  `CourseID` varchar(10) NOT NULL,
  `DayOfWeek` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `StartTime` time NOT NULL,
  `EndTime` time NOT NULL,
  `Location` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`ScheduleID`, `CourseID`, `DayOfWeek`, `StartTime`, `EndTime`, `Location`) VALUES
(1, 'ENG-302', 'Monday', '08:30:00', '09:30:00', 'City Building'),
(2, 'CS-306', 'Monday', '09:30:00', '10:30:00', NULL),
(3, 'Math-302', 'Monday', '10:30:00', '11:30:00', NULL),
(4, 'CS-302', 'Monday', '11:30:00', '12:30:00', NULL),
(5, 'CS-306', 'Monday', '14:30:00', '16:30:00', 'Electronic LAB'),
(6, 'ENG-302', 'Tuesday', '08:30:00', '09:30:00', NULL),
(7, 'CS-306', 'Tuesday', '09:30:00', '10:30:00', NULL),
(8, 'CS-302', 'Tuesday', '10:30:00', '11:30:00', NULL),
(9, 'Math-302', 'Tuesday', '11:30:00', '12:30:00', NULL),
(10, 'PS-302', 'Wednesday', '08:30:00', '09:30:00', NULL),
(11, 'PS-302', 'Wednesday', '09:30:00', '10:30:00', NULL),
(12, 'CS-304', 'Wednesday', '10:30:00', '12:30:00', 'LAB (A B)'),
(13, 'CS-302', 'Wednesday', '14:30:00', '16:30:00', 'Electronic Lab'),
(14, 'CS-304', 'Thursday', '08:30:00', '09:30:00', NULL),
(15, 'ENG-302', 'Thursday', '09:30:00', '10:30:00', NULL),
(16, 'CS-302', 'Thursday', '10:30:00', '11:30:00', NULL),
(17, 'CS-304', 'Thursday', '11:30:00', '12:30:00', NULL),
(18, 'CS-304', 'Friday', '08:33:00', '09:30:00', NULL),
(19, 'Math-302', 'Friday', '09:30:00', '10:30:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL DEFAULT '',
  `Role` enum('Admin','Teacher','Student') NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Email`, `PasswordHash`, `Role`, `CreatedAt`) VALUES
(1, 'admin', 'admin@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Admin', '2025-10-25 16:55:11'),
(2, 'tasaduq.hussain', 'tasaduq.hussain@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Teacher', '2025-10-25 16:55:11'),
(3, 'amir.bangish', 'amir.bangish@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Teacher', '2025-10-25 16:55:11'),
(4, 'ghulam.hussain', 'ghulam.hussain@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Teacher', '2025-10-25 16:55:11'),
(5, 'veero.mal', 'veero.mal@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Teacher', '2025-10-25 16:55:11'),
(6, 'jahanzeb.talpur', 'jahanzeb.talpur@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Teacher', '2025-10-25 16:55:11'),
(7, 'farkhanda.warsi', 'farkhanda.warsi@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Teacher', '2025-10-25 16:55:11'),
(8, '2k24-cs-1', '2k24-cs-1@sau.edu.pk', '$2y$10$bBaiBKEAoWXD1z3/fGphvuCICmdMzD4.QbNXc9m8YEujdrT0cYOkq', 'Student', '2025-10-25 16:55:11'),
(9, '2k24-cs-2', '2k24-cs-2@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(10, '2k24-cs-3', '2k24-cs-3@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(11, '2k24-cs-4', '2k24-cs-4@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(12, '2k24-cs-5', '2k24-cs-5@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(13, '2k24-cs-6', '2k24-cs-6@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(14, '2k24-cs-7', '2k24-cs-7@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(15, '2k24-cs-8', '2k24-cs-8@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(16, '2k24-cs-9', '2k24-cs-9@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(17, '2k24-cs-10', '2k24-cs-10@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(18, '2k24-cs-11', '2k24-cs-11@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(19, '2k24-cs-12', '2k24-cs-12@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(20, '2k24-cs-13', '2k24-cs-13@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(21, '2k24-cs-14', '2k24-cs-14@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(22, '2k24-cs-15', '2k24-cs-15@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(23, '2k24-cs-16', '2k24-cs-16@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(24, '2k24-cs-17', '2k24-cs-17@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(25, '2k24-cs-18', '2k24-cs-18@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(26, '2k24-cs-19', '2k24-cs-19@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(27, '2k24-cs-20', '2k24-cs-20@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(28, '2k24-cs-21', '2k24-cs-21@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(29, '2k24-cs-22', '2k24-cs-22@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(30, '2k24-cs-23', '2k24-cs-23@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(31, '2k24-cs-24', '2k24-cs-24@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(32, '2k24-cs-25', '2k24-cs-25@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(33, '2k24-cs-26', '2k24-cs-26@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(34, '2k24-cs-27', '2k24-cs-27@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(35, '2k24-cs-28', '2k24-cs-28@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(36, '2k24-cs-29', '2k24-cs-29@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:11'),
(37, '2k24-cs-30', '2k24-cs-30@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(38, '2k24-cs-31', '2k24-cs-31@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(39, '2k24-cs-32', '2k24-cs-32@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(40, '2k24-cs-33', '2k24-cs-33@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(41, '2k24-cs-34', '2k24-cs-34@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(42, '2k24-cs-35', '2k24-cs-35@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(43, '2k24-cs-36', '2k24-cs-36@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(44, '2k24-cs-37', '2k24-cs-37@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(45, '2k24-cs-38', '2k24-cs-38@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(46, '2k24-cs-39', '2k24-cs-39@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(47, '2k24-cs-40', '2k24-cs-40@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(48, '2k24-cs-41', '2k24-cs-41@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(49, '2k24-cs-42', '2k24-cs-42@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(50, '2k24-cs-43', '2k24-cs-43@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(51, '2k24-cs-44', '2k24-cs-44@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(52, '2k24-cs-45', '2k24-cs-45@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(53, '2k24-cs-46', '2k24-cs-46@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(54, '2k24-cs-47', '2k24-cs-47@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(55, '2k24-cs-48', '2k24-cs-48@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(56, '2k24-cs-49', '2k24-cs-49@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(57, '2k24-cs-50', '2k24-cs-50@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(58, '2k24-cs-51', '2k24-cs-51@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(59, '2k24-cs-52', '2k24-cs-52@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(60, '2k24-cs-53', '2k24-cs-53@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(61, '2k24-cs-54', '2k24-cs-54@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(62, '2k24-cs-55', '2k24-cs-55@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(63, '2k24-cs-56', '2k24-cs-56@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(64, '2k24-cs-57', '2k24-cs-57@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(65, '2k24-cs-58', '2k24-cs-58@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(66, '2k24-cs-59', '2k24-cs-59@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(67, '2k24-cs-60', '2k24-cs-60@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(68, '2k24-cs-61', '2k24-cs-61@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(69, '2k24-cs-62', '2k24-cs-62@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(70, '2k24-cs-63', '2k24-cs-63@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(71, '2k24-cs-64', '2k24-cs-64@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(72, '2k24-cs-65', '2k24-cs-65@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(73, '2k24-cs-66', '2k24-cs-66@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12'),
(74, '2k24-cs-67', '2k24-cs-67@sau.edu.pk', '$2y$10$NuyfMXcfcEq2ZtOhjgSC3u0EMRYAFJgIiYPyptC.6vhf4UVpwxcTC', 'Student', '2025-10-25 16:55:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendancerecords`
--
ALTER TABLE `attendancerecords`
  ADD PRIMARY KEY (`AttendanceID`),
  ADD UNIQUE KEY `uq_student_course_date` (`StudentID`,`CourseID`,`AttendanceDate`),
  ADD KEY `StudentID` (`StudentID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `TeacherID` (`TeacherID`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`StudentID`),
  ADD UNIQUE KEY `UserID` (`UserID`),
  ADD UNIQUE KEY `RegistrationNo` (`RegistrationNo`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`TeacherID`),
  ADD UNIQUE KEY `UserID` (`UserID`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`ScheduleID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `Role` (`Role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendancerecords`
--
ALTER TABLE `attendancerecords`
  MODIFY `AttendanceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=403;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `StudentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `TeacherID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `ScheduleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendancerecords`
--
ALTER TABLE `attendancerecords`
  ADD CONSTRAINT `fk_att_course` FOREIGN KEY (`CourseID`) REFERENCES `courses` (`CourseID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_att_student` FOREIGN KEY (`StudentID`) REFERENCES `students` (`StudentID`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_course_teacher` FOREIGN KEY (`TeacherID`) REFERENCES `teachers` (`TeacherID`) ON DELETE SET NULL;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_user` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `fk_teacher_user` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `timetable`
--
ALTER TABLE `timetable`
  ADD CONSTRAINT `fk_timetable_course` FOREIGN KEY (`CourseID`) REFERENCES `courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
