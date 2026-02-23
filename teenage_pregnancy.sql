-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 12:53 AM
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
-- Database: `teenage_pregnancy`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `user` varchar(150) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `context` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `barangay`
--

CREATE TABLE `barangay` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `latitude` decimal(9,6) NOT NULL,
  `longitude` decimal(9,6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangay`
--

INSERT INTO `barangay` (`id`, `name`, `latitude`, `longitude`) VALUES
(1, 'Agpangi', 11.585700, 124.402300),
(2, 'Anislagan', 11.533600, 124.436100),
(3, 'Atipolo', 11.570800, 124.396700),
(4, 'Borac', 11.530700, 124.427500),
(5, 'Cabungaan', 11.557300, 124.436300),
(6, 'Calumpang', 11.568800, 124.415600),
(7, 'Capiñahan', 11.585200, 124.471800),
(8, 'Caraycaray', 11.552300, 124.415000),
(9, 'Catmon', 11.522700, 124.428000),
(10, 'Haguikhikan', 11.529400, 124.456600),
(11, 'Imelda', 11.598100, 124.458600),
(12, 'Larrazabal', 11.579100, 124.410100),
(13, 'Libertad', 11.574400, 124.264000),
(14, 'Libtong', 11.542400, 124.470200),
(15, 'Lico', 11.596200, 124.441300),
(16, 'Lucsoon', 11.580200, 124.450500),
(17, 'Mabini', 11.560800, 124.266100),
(18, 'Padre Inocentes Garcia', 11.563900, 124.398900),
(19, 'Padre Sergio Eamiguel', 11.589900, 124.431100),
(20, 'Sabang', 11.595700, 124.401800),
(21, 'San Pablo', 11.543800, 124.423400),
(22, 'Santissimo Rosario Población', 11.560100, 124.393000),
(23, 'Santo Niño', 11.550700, 124.401700),
(24, 'Talustusan', 11.601300, 124.418300),
(25, 'Villa Caneja', 11.550600, 124.451000),
(26, 'Villa Consuelo', 11.573500, 124.484800);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `surname` varchar(150) NOT NULL,
  `birthday` date DEFAULT NULL,
  `barangay_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `previous_pregnancy` int(11) DEFAULT 0,
  `intellectual_disability` varchar(50) DEFAULT NULL,
  `financial_status` varchar(50) DEFAULT NULL,
  `age` int(11) GENERATED ALWAYS AS (timestampdiff(YEAR,`birthday`,curdate())) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `surname`, `birthday`, `barangay_id`, `created_at`, `previous_pregnancy`, `intellectual_disability`, `financial_status`) VALUES
(1, 'Ariana', 'Abalos', '2008-12-09', 3, '2025-01-06 06:22:00', 0, NULL, NULL),
(2, 'Layla', 'Abella', '2007-12-09', 12, '2025-11-30 16:00:00', 0, NULL, NULL),
(3, 'Keisha', 'Abrenica', '2007-12-09', 21, '2025-11-08 16:00:00', 0, NULL, NULL),
(4, 'Fanny', 'Acosta', '2007-12-09', 9, '2025-11-12 16:00:00', 0, NULL, NULL),
(5, 'Sophia', 'Aguilar', '2010-12-09', 8, '2025-02-11 02:34:00', 0, NULL, NULL),
(6, 'Mia', 'Alcantara', '2011-12-09', 19, '2025-03-21 10:55:00', 0, NULL, NULL),
(7, 'Olivia', 'Alejandro', '2009-12-09', 11, '2025-05-08 23:12:00', 0, NULL, NULL),
(8, 'Chloe', 'Alonzo', '2012-12-09', 22, '2025-07-14 01:44:00', 0, NULL, NULL),
(9, 'Hannah', 'Alvarado', '2007-12-09', 4, '2025-04-03 03:03:00', 0, NULL, NULL),
(10, 'Zara', 'Alvarez', '2008-12-09', 25, '2025-08-17 12:55:00', 0, NULL, NULL),
(11, 'Isla', 'Ancheta', '2013-12-09', 6, '2025-03-29 05:21:00', 0, NULL, NULL),
(12, 'Bella', 'Andaya', '2015-12-09', 23, '2025-01-19 08:12:00', 0, NULL, NULL),
(13, 'Lucy', 'Andres', '2006-12-09', 15, '2025-09-24 04:39:00', 0, NULL, NULL),
(14, 'Luna', 'Angeles', '2007-12-09', 5, '2025-04-27 00:05:00', 0, NULL, NULL),
(15, 'Keira', 'Antonio', '2011-12-09', 1, '2025-10-02 11:17:00', 0, NULL, NULL),
(16, 'Ella', 'Apostol', '2009-12-09', 17, '2025-06-18 13:44:00', 0, NULL, NULL),
(17, 'Hazel', 'Aquino', '2010-12-09', 13, '2025-02-24 22:55:00', 0, NULL, NULL),
(18, 'Scarlett', 'Arevalo', '2014-12-09', 10, '2025-05-01 14:45:00', 0, NULL, NULL),
(19, 'Aubrey', 'Asuncion', '2012-12-09', 14, '2025-09-06 21:23:00', 0, NULL, NULL),
(20, 'Naomi', 'Atienza', '2013-12-09', 9, '2025-11-11 06:09:00', 0, NULL, NULL),
(21, 'Jasmine', 'Austria', '2007-12-09', 24, '2025-02-16 09:31:00', 0, NULL, NULL),
(22, 'Ruby', 'Avelino', '2006-12-09', 7, '2025-03-13 03:20:00', 0, NULL, NULL),
(23, 'Kylie', 'Avila', '2008-12-09', 12, '2025-07-22 04:01:00', 0, NULL, NULL),
(24, 'Stella', 'Arcega', '2015-12-09', 3, '2025-09-02 01:55:00', 0, NULL, NULL),
(25, 'Madison', 'Azarcon', '2009-12-09', 26, '2025-10-14 15:19:00', 0, NULL, NULL),
(26, 'Alyssa', 'Bautista', '2007-12-09', 2, '2025-01-27 07:30:00', 0, NULL, NULL),
(27, 'Talia', 'Bernardo', '2010-12-09', 20, '2025-06-10 20:18:00', 0, NULL, NULL),
(28, 'Ivy', 'Briones', '2014-12-09', 16, '2025-03-08 23:55:00', 0, NULL, NULL),
(29, 'Camila', 'Basa', '2012-12-09', 18, '2025-08-19 11:12:00', 0, NULL, NULL),
(30, 'Riley', 'Basilio', '2011-12-09', 8, '2025-04-14 02:37:00', 0, NULL, NULL),
(31, 'Megan', 'Batungbakal', '2006-12-09', 14, '2025-05-30 13:13:00', 0, NULL, NULL),
(32, 'Elise', 'Beltran', '2013-12-09', 6, '2025-06-24 21:49:00', 0, NULL, NULL),
(33, 'Faith', 'Borja', '2015-12-09', 4, '2025-07-02 17:17:00', 0, NULL, NULL),
(34, 'Piper', 'Buenaventura', '2008-12-09', 5, '2025-02-08 05:41:00', 0, NULL, NULL),
(35, 'Alexa', 'Balagtas', '2007-12-09', 11, '2025-03-18 08:18:00', 0, NULL, NULL),
(36, 'Diana', 'Baluyot', '2009-12-09', 9, '2025-07-29 15:10:00', 0, NULL, NULL),
(37, 'Serena', 'Banaag', '2006-12-09', 22, '2025-09-15 19:12:00', 0, NULL, NULL),
(38, 'Tessa', 'Bangoy', '2014-12-09', 3, '2025-10-06 20:55:00', 0, NULL, NULL),
(39, 'Nina', 'Barredo', '2012-12-09', 19, '2025-01-04 00:32:00', 0, NULL, NULL),
(40, 'Jade', 'Barrios', '2013-12-09', 25, '2025-11-20 09:45:00', 0, NULL, NULL),
(41, 'Leah', 'Bartolome', '2011-12-09', 6, '2025-08-28 11:39:00', 0, NULL, NULL),
(42, 'Celine', 'Basa', '2007-12-09', 7, '2025-03-01 03:51:00', 0, NULL, NULL),
(43, 'Phoebe', 'Batacan', '2010-12-09', 21, '2025-05-20 04:44:00', 0, NULL, NULL),
(44, 'Harper', 'Bermejo', '2008-12-09', 23, '2025-02-12 01:30:00', 0, NULL, NULL),
(45, 'Freya', 'Borromeo', '2015-12-09', 1, '2025-03-31 22:07:00', 0, NULL, NULL),
(46, 'Ariel', 'Bulosan', '2014-12-09', 15, '2025-09-09 06:20:00', 0, NULL, NULL),
(47, 'Daphne', 'Baylon', '2006-12-09', 10, '2025-10-31 14:18:00', 0, NULL, NULL),
(48, 'Norah', 'Bernabe', '2009-12-09', 13, '2025-06-04 23:03:00', 0, NULL, NULL),
(49, 'Maya', 'Binuya', '2007-12-09', 17, '2025-07-09 07:28:00', 0, NULL, NULL),
(50, 'Kara', 'Bondoc', '2013-12-09', 24, '2025-02-19 12:07:00', 0, NULL, NULL),
(51, 'Amelia', 'Cabrera', '2008-12-09', 2, '2025-03-11 02:21:00', 0, NULL, NULL),
(52, 'Valerie', 'Calderon', '2010-12-09', 9, '2025-05-16 05:45:00', 0, NULL, NULL),
(53, 'Jenna', 'Camacho', '2011-12-09', 26, '2025-10-08 14:18:00', 0, NULL, NULL),
(54, 'Siena', 'Canlas', '2009-12-09', 1, '2025-07-01 21:29:00', 0, NULL, NULL),
(55, 'Aria', 'Cariño', '2006-12-09', 12, '2025-08-13 08:33:00', 0, NULL, NULL),
(56, 'Noelle', 'Carpio', '2014-12-09', 7, '2025-04-18 17:11:00', 0, NULL, NULL),
(57, 'Clara', 'Castillo', '2007-12-09', 3, '2025-06-29 19:44:00', 0, NULL, NULL),
(58, 'Helen', 'Castro', '2012-12-09', 14, '2025-09-22 06:19:00', 0, NULL, NULL),
(59, 'Tori', 'Catapang', '2013-12-09', 22, '2025-11-14 09:08:00', 0, NULL, NULL),
(60, 'Elena', 'Cayabyab', '2015-12-09', 18, '2025-01-17 00:44:00', 0, NULL, NULL),
(61, 'Liv', 'De Castro', '2008-12-09', 11, '2025-02-03 04:33:00', 0, NULL, NULL),
(62, 'Aimee', 'De Dios', '2011-12-09', 7, '2025-03-14 01:47:00', 0, NULL, NULL),
(63, 'Rowena', 'De Guzman', '2007-12-09', 4, '2025-01-22 10:12:00', 0, NULL, NULL),
(64, 'Kyla', 'De Jesus', '2010-12-09', 2, '2025-05-07 13:03:00', 0, NULL, NULL),
(65, 'Maria', 'De Leon', '2006-12-09', 20, '2025-08-10 23:15:00', 0, NULL, NULL),
(66, 'Rose', 'De Mesa', '2012-12-09', 9, '2025-03-29 00:44:00', 0, NULL, NULL),
(67, 'Tricia', 'De Vera', '2013-12-09', 6, '2025-06-04 09:52:00', 0, NULL, NULL),
(68, 'Anna', 'Dela Cruz', '2007-12-09', 13, '2025-02-18 21:22:00', 0, NULL, NULL),
(69, 'Mara', 'Dela Fuente', '2009-12-09', 24, '2025-04-10 06:19:00', 0, NULL, NULL),
(70, 'Kate', 'Dela Peña', '2008-12-09', 3, '2025-10-23 03:30:00', 0, NULL, NULL),
(71, 'Angel', 'Dela Rosa', '2011-12-09', 19, '2025-05-18 07:09:00', 0, NULL, NULL),
(72, 'Louise', 'Dela Torre', '2010-12-09', 21, '2025-07-13 10:55:00', 0, NULL, NULL),
(73, 'Joy', 'Dela Vega', '2014-12-09', 12, '2025-11-08 20:03:00', 0, NULL, NULL),
(74, 'Rachel', 'Del Mundo', '2015-12-09', 5, '2025-09-06 05:28:00', 0, NULL, NULL),
(75, 'Marie', 'Del Monte', '2007-12-09', 7, '2025-01-02 14:20:00', 0, NULL, NULL),
(76, 'Alexa', 'Del Rosario', '2009-12-09', 14, '2025-06-24 22:17:00', 0, NULL, NULL),
(77, 'Justine', 'Delos Reyes', '2008-12-09', 22, '2025-02-12 07:54:00', 0, NULL, NULL),
(78, 'Hana', 'Diaz', '2012-12-09', 8, '2025-03-08 23:31:00', 0, NULL, NULL),
(79, 'Bianca', 'Dimaculangan', '2006-12-09', 17, '2025-07-27 11:41:00', 0, NULL, NULL),
(80, 'Jamie', 'Domingo', '2007-12-09', 11, '2025-04-02 17:10:00', 0, NULL, NULL),
(81, 'Paula', 'Dorado', '2015-12-09', 3, '2025-05-29 02:05:00', 0, NULL, NULL),
(82, 'Eunice', 'Duque', '2013-12-09', 23, '2025-06-14 09:57:00', 0, NULL, NULL),
(83, 'Shiela', 'Durano', '2012-12-09', 4, '2025-08-21 04:44:00', 0, NULL, NULL),
(84, 'Lorraine', 'Ebarle', '2007-12-09', 16, '2025-07-11 12:13:00', 0, NULL, NULL),
(85, 'Alexis', 'Enriquez', '2006-12-09', 10, '2025-10-05 07:32:00', 0, NULL, NULL),
(86, 'Monique', 'Escalante', '2014-12-09', 18, '2025-03-17 22:28:00', 0, NULL, NULL),
(87, 'Regine', 'Escobar', '2011-12-09', 2, '2025-04-19 14:40:00', 0, NULL, NULL),
(88, 'Clarice', 'Escudero', '2008-12-09', 1, '2025-01-28 01:56:00', 0, NULL, NULL),
(89, 'Felice', 'Espejo', '2013-12-09', 26, '2025-09-03 12:02:00', 0, NULL, NULL),
(90, 'Yvette', 'Espinosa', '2015-12-09', 8, '2025-05-16 00:29:00', 0, NULL, NULL),
(91, 'Pamela', 'Espiritu', '2009-12-09', 9, '2025-02-22 09:48:00', 0, NULL, NULL),
(92, 'Carmela', 'Esteban', '2008-12-09', 15, '2025-03-30 02:41:00', 0, NULL, NULL),
(93, 'Kayla', 'Estrada', '2010-12-09', 3, '2025-06-09 15:25:00', 0, NULL, NULL),
(94, 'Sofia', 'Eugenio', '2007-12-09', 11, '2025-10-23 23:11:00', 0, NULL, NULL),
(95, 'Andrea', 'Evangelista', '2012-12-09', 22, '2025-01-20 06:51:00', 0, NULL, NULL),
(96, 'Rina', 'Fabian', '2013-12-09', 19, '2025-04-13 07:37:00', 0, NULL, NULL),
(97, 'Angela', 'Faeldon', '2011-12-09', 25, '2025-07-05 10:03:00', 0, NULL, NULL),
(98, 'Carla', 'Fajardo', '2008-12-09', 21, '2025-09-17 12:09:00', 0, NULL, NULL),
(99, 'Roxanne', 'Falcon', '2009-12-09', 6, '2025-08-03 01:58:00', 0, NULL, NULL),
(100, 'Ellaine', 'Ferrer', '2007-12-09', 12, '2025-04-30 21:16:00', 0, NULL, NULL),
(101, 'Joyce', 'Flores', '2010-12-09', 18, '2025-02-10 01:39:00', 0, NULL, NULL),
(102, 'Kathleen', 'Floresca', '2015-12-09', 4, '2025-11-12 05:02:00', 0, NULL, NULL),
(103, 'Mae', 'Fonseca', '2012-12-09', 14, '2025-01-07 03:27:00', 0, NULL, NULL),
(104, 'Janelle', 'Francisco', '2006-12-09', 9, '2025-08-20 22:32:00', 0, NULL, NULL),
(105, 'Christy', 'Frias', '2007-12-09', 7, '2025-05-29 14:14:00', 0, NULL, NULL),
(106, 'Veronica', 'Fuerte', '2009-12-09', 1, '2025-03-27 01:01:00', 0, NULL, NULL),
(108, 'Irish', 'Gabriel', '2010-12-09', 10, '2025-06-30 05:44:00', 0, NULL, NULL),
(109, 'Anika', 'Galang', '2008-12-09', 11, '2025-04-03 17:19:00', 0, NULL, NULL),
(110, 'Iris', 'Galangco', '2006-12-09', 16, '2025-10-09 14:07:00', 0, NULL, NULL),
(111, 'Pia', 'Galvez', '2013-12-09', 6, '2025-07-23 21:56:00', 0, NULL, NULL),
(112, 'Georgia', 'Gamboa', '2011-12-09', 23, '2025-02-09 23:21:00', 0, NULL, NULL),
(113, 'Natalie', 'Gamis', '2015-12-09', 17, '2025-05-16 05:09:00', 0, NULL, NULL),
(114, 'Crystal', 'Gamon', '2010-12-09', 22, '2025-09-11 04:32:00', 0, NULL, NULL),
(115, 'Erika', 'Ganzon', '2007-12-09', 5, '2025-03-02 03:03:00', 0, NULL, NULL),
(116, 'Mae', 'García', '2008-12-09', 8, '2025-04-18 06:55:00', 0, NULL, NULL),
(117, 'Tina', 'Garrido', '2012-12-09', 9, '2025-06-06 11:27:00', 0, NULL, NULL),
(118, 'Joyce', 'Gatchalian', '2013-12-09', 15, '2025-10-29 15:12:00', 0, NULL, NULL),
(119, 'Faye', 'Gatdula', '2009-12-09', 3, '2025-01-21 00:02:00', 0, NULL, NULL),
(120, 'Rhianne', 'Gatmaitan', '2007-12-09', 11, '2025-08-10 21:33:00', 0, NULL, NULL),
(121, 'Lyka', 'Gatus', '2006-12-09', 20, '2025-03-12 20:44:00', 0, NULL, NULL),
(122, 'Nerissa', 'Giron', '2013-12-09', 14, '2025-06-02 08:25:00', 0, NULL, NULL),
(123, 'Melissa', 'Go', '2008-12-09', 18, '2025-02-19 03:38:00', 0, NULL, NULL),
(124, 'Kimberly', 'Gomez', '2012-12-09', 7, '2025-08-22 13:46:00', 0, NULL, NULL),
(125, 'Hanna', 'Gonzaga', '2014-12-09', 4, '2025-01-26 07:15:00', 0, NULL, NULL),
(126, 'Mika', 'Gonzales', '2006-12-09', 2, '2025-07-29 22:53:00', 0, NULL, NULL),
(127, 'Zia', 'Gordo', '2011-12-09', 23, '2025-09-19 10:20:00', 0, NULL, NULL),
(128, 'Czarina', 'Gorgonia', '2008-12-09', 21, '2025-05-09 01:40:00', 0, NULL, NULL),
(129, 'Shania', 'Gorospe', '2012-12-09', 6, '2025-03-13 23:12:00', 0, NULL, NULL),
(130, 'Charlene', 'Guevarra', '2015-12-09', 5, '2025-10-18 03:54:00', 0, NULL, NULL),
(131, 'Kelsey', 'Guillen', '2010-12-09', 26, '2025-04-07 14:08:00', 0, NULL, NULL),
(132, 'Angela', 'Guinto', '2009-12-09', 8, '2025-06-12 02:39:00', 0, NULL, NULL),
(133, 'Rhea', 'Gumapos', '2007-12-09', 10, '2025-08-03 13:14:00', 0, NULL, NULL),
(134, 'Lyn', 'Gutierrez', '2008-12-09', 9, '2025-01-10 17:48:00', 0, NULL, NULL),
(135, 'Joanne', 'Hernandez', '2013-12-09', 3, '2025-09-02 09:15:00', 0, NULL, NULL),
(136, 'Roselyn', 'Herrera', '2011-12-09', 15, '2025-04-23 02:09:00', 0, NULL, NULL),
(137, 'Sheena', 'Hidalgo', '2014-12-09', 17, '2025-06-05 23:55:00', 0, NULL, NULL),
(138, 'Amara', 'Hilario', '2006-12-09', 22, '2025-03-20 19:21:00', 0, NULL, NULL),
(140, 'Ashley', 'Ignacio', '2009-12-09', 7, '2025-01-30 11:03:00', 0, NULL, NULL),
(141, 'Nadine', 'Ilagan', '2008-12-09', 4, '2025-03-19 00:14:00', 0, NULL, NULL),
(142, 'Gabrielle', 'Imperial', '2011-12-09', 1, '2025-05-15 09:22:00', 0, NULL, NULL),
(143, 'Faith', 'Inocencio', '2007-12-09', 6, '2025-10-07 18:18:00', 0, NULL, NULL),
(144, 'Danica', 'Intal', '2015-12-09', 13, '2025-04-11 03:42:00', 0, NULL, NULL),
(145, 'Mae', 'Isidro', '2010-12-09', 24, '2025-07-22 12:30:00', 0, NULL, NULL),
(146, 'Jaira', 'Jabson', '2012-12-09', 20, '2025-11-01 01:02:00', 0, NULL, NULL),
(147, 'Carmel', 'Jacinto', '2006-12-09', 12, '2025-08-29 05:33:00', 0, NULL, NULL),
(148, 'Lara', 'Jamias', '2008-12-09', 9, '2025-02-05 10:57:00', 0, NULL, NULL),
(149, 'Heidi', 'Javier', '2011-12-09', 22, '2025-03-14 02:59:00', 0, NULL, NULL),
(150, 'Rowena', 'Javillonar', '2013-12-09', 18, '2025-06-22 19:45:00', 0, NULL, NULL),
(151, 'Bea', 'Jeronimo', '2014-12-09', 5, '2025-10-04 05:23:00', 0, NULL, NULL),
(152, 'Kairi', 'Jimenez', '2006-12-09', 21, '2025-08-09 03:47:00', 0, NULL, NULL),
(154, 'Precious', 'Jorda', '2011-12-09', 3, '2025-01-25 14:14:00', 0, NULL, NULL),
(155, 'Mariella', 'Jorge', '2015-12-09', 14, '2025-04-06 01:12:00', 0, NULL, NULL),
(156, 'Althea', 'Joson', '2013-12-09', 7, '2025-09-16 20:20:00', 0, NULL, NULL),
(157, 'Justine', 'Joven', '2012-12-09', 6, '2025-05-18 04:31:00', 0, NULL, NULL),
(158, 'Rosy', 'Jover', '2010-12-09', 25, '2025-11-09 07:49:00', 0, NULL, NULL),
(159, 'Lia', 'Juan', '2008-12-09', 2, '2025-02-01 08:44:00', 0, NULL, NULL),
(160, 'Angelica', 'Jumaquio', '2009-12-09', 3, '2025-03-12 11:50:00', 0, NULL, NULL),
(161, 'Maries', 'Jusay', '2007-12-09', 22, '2025-06-22 00:28:00', 0, NULL, NULL),
(162, 'Reign', 'Kalinga', '2015-12-09', 1, '2025-09-13 06:18:00', 0, NULL, NULL),
(163, 'Danielle', 'Kasilag', '2010-12-09', 19, '2025-05-19 23:31:00', 0, NULL, NULL),
(164, 'Nina', 'Kasilao', '2012-12-09', 18, '2025-08-02 04:47:00', 0, NULL, NULL),
(165, 'Ashley', 'Kasilang', '2008-12-09', 11, '2025-01-17 22:10:00', 0, NULL, NULL),
(166, 'Lianne', 'Kasilan', '2006-12-09', 14, '2025-10-29 14:56:00', 0, NULL, NULL),
(167, 'Eula', 'Kasilog', '2013-12-09', 5, '2025-03-22 18:22:00', 0, NULL, NULL),
(168, 'Reena', 'Kasilua', '2011-12-09', 7, '2025-06-01 07:09:00', 0, NULL, NULL),
(169, 'Irish', 'Kastillo', '2007-12-09', 9, '2025-07-08 10:14:00', 0, NULL, NULL),
(171, 'Jemima', 'Kee', '2014-12-09', 13, '2025-02-16 02:05:00', 0, NULL, NULL),
(172, 'Grace', 'Kiem', '2010-12-09', 3, '2025-04-01 04:41:00', 0, NULL, NULL),
(173, 'Hanna', 'Kio', '2013-12-09', 4, '2025-05-19 01:58:00', 0, NULL, NULL),
(174, 'Jessa', 'Kirby', '2006-12-09', 14, '2025-07-22 09:41:00', 0, NULL, NULL),
(175, 'Marian', 'Kirov', '2008-12-09', 16, '2025-11-05 03:52:00', 0, NULL, NULL),
(176, 'Tanya', 'Klare', '2012-12-09', 12, '2025-09-25 13:38:00', 0, NULL, NULL),
(177, 'Mary', 'Ko', '2015-12-09', 6, '2025-03-16 20:14:00', 0, NULL, NULL),
(178, 'Amy', 'Kong', '2007-12-09', 8, '2025-05-30 01:44:00', 0, NULL, NULL),
(179, 'Suzie', 'Koshiba', '2011-12-09', 10, '2025-10-12 05:26:00', 0, NULL, NULL),
(180, 'Ashley', 'Labrador', '2009-12-09', 15, '2025-06-07 11:11:00', 0, NULL, NULL),
(181, 'Lyra', 'Lacson', '2012-12-09', 24, '2025-04-28 08:39:00', 0, NULL, NULL),
(182, 'Celine', 'Lacsamana', '2015-12-09', 1, '2025-02-11 04:17:00', 0, NULL, NULL),
(183, 'Jasmine', 'Ladines', '2007-12-09', 22, '2025-07-10 13:52:00', 0, NULL, NULL),
(184, 'Riana', 'Ladores', '2013-12-09', 18, '2025-01-20 15:16:00', 0, NULL, NULL),
(185, 'Nicole', 'Lagos', '2010-12-09', 9, '2025-05-14 00:54:00', 0, NULL, NULL),
(186, 'Mariz', 'Lagrosa', '2006-12-09', 2, '2025-06-27 19:14:00', 0, NULL, NULL),
(187, 'Fritzie', 'Laguardia', '2008-12-09', 25, '2025-03-09 06:11:00', 0, NULL, NULL),
(188, 'Gwyneth', 'Laguerta', '2012-12-09', 6, '2025-08-07 21:45:00', 0, NULL, NULL),
(189, 'Alyssa', 'Lahoz', '2014-12-09', 7, '2025-01-13 12:40:00', 0, NULL, NULL),
(190, 'Jenny', 'Lajara', '2015-12-09', 20, '2025-09-03 17:28:00', 0, NULL, NULL),
(191, 'Rowena', 'Lamadrid', '2007-12-09', 21, '2025-10-03 06:32:00', 0, NULL, NULL),
(192, 'Ysabel', 'Lamosao', '2011-12-09', 15, '2025-03-26 23:26:00', 0, NULL, NULL),
(193, 'Gwen', 'Lana', '2009-12-09', 5, '2025-12-01 10:14:00', 0, NULL, NULL),
(194, 'Cheska', 'Landicho', '2013-12-09', 14, '2025-11-09 07:35:00', 0, NULL, NULL),
(195, 'Mary', 'Langit', '2008-12-09', 11, '2025-01-03 01:07:00', 0, NULL, NULL),
(196, 'Erin', 'Laos', '2010-12-09', 3, '2025-02-18 05:58:00', 0, NULL, NULL),
(197, 'Alona', 'Lao', '2006-12-09', 8, '2025-10-04 22:31:00', 0, NULL, NULL),
(198, 'Cassie', 'Lapuz', '2011-12-09', 19, '2025-07-13 15:04:00', 0, NULL, NULL),
(199, 'Aubrey', 'Laqui', '2012-12-09', 12, '2025-04-15 21:09:00', 0, NULL, NULL),
(200, 'Sam', 'Laquindanum', '2007-12-09', 6, '2025-06-23 23:44:00', 0, NULL, NULL),
(201, 'Jaira', 'Laranang', '2010-12-09', 1, '2025-08-27 10:12:00', 0, NULL, NULL),
(202, 'Mia', 'Larine', '2014-12-09', 26, '2025-03-19 01:54:00', 0, NULL, NULL),
(203, 'Kaylee', 'Laroya', '2008-12-09', 16, '2025-10-01 14:37:00', 0, NULL, NULL),
(204, 'Zyra', 'Lastimosa', '2013-12-09', 10, '2025-02-21 19:11:00', 0, NULL, NULL),
(205, 'Janine', 'Lat', '2011-12-09', 5, '2025-07-30 06:44:00', 0, NULL, NULL),
(206, 'April', 'Latina', '2006-12-09', 13, '2025-03-01 11:29:00', 0, NULL, NULL),
(207, 'Hazel', 'Latonio', '2007-12-09', 24, '2025-06-10 08:21:00', 0, NULL, NULL),
(208, 'Jen', 'Latorre', '2010-12-09', 20, '2025-05-14 23:52:00', 0, NULL, NULL),
(209, 'Paula', 'Laurente', '2008-12-09', 8, '2025-09-09 14:03:00', 0, NULL, NULL),
(210, 'Kaira', 'Lauron', '2013-12-09', 23, '2025-11-29 03:18:00', 0, NULL, NULL),
(211, 'Misha', 'Lavado', '2012-12-09', 14, '2025-01-13 22:59:00', 0, NULL, NULL),
(212, 'Aira', 'Lawas', '2011-12-09', 2, '2025-03-24 09:40:00', 0, NULL, NULL),
(213, 'Claudine', 'Laxamana', '2009-12-09', 18, '2025-08-03 12:33:00', 0, NULL, NULL),
(214, 'Jenny', 'Layug', '2008-12-09', 6, '2025-04-12 02:15:00', 0, NULL, NULL),
(215, 'Mira', 'Lazaro', '2007-12-09', 25, '2025-07-19 15:28:00', 0, NULL, NULL),
(216, 'Lia', 'Legaspi', '2013-12-09', 7, '2025-02-05 00:57:00', 0, NULL, NULL),
(217, 'Nica', 'Legua', '2012-12-09', 4, '2025-04-28 06:25:00', 0, NULL, NULL),
(218, 'Faye', 'Lelis', '2015-12-09', 11, '2025-11-05 19:52:00', 0, NULL, NULL),
(219, 'Rosemarie', 'Lemence', '2011-12-09', 3, '2025-06-21 12:58:00', 0, NULL, NULL),
(220, 'Mae', 'Leonardo', '2008-12-09', 21, '2025-10-24 04:32:00', 0, NULL, NULL),
(221, 'Joana', 'Leones', '2006-12-09', 15, '2025-08-13 23:17:00', 0, NULL, NULL),
(222, 'Ann', 'Leopoldo', '2014-12-09', 16, '2025-01-04 02:20:00', 0, NULL, NULL),
(223, 'Luna', 'Lerma', '2012-12-09', 9, '2025-03-12 17:30:00', 0, NULL, NULL),
(224, 'Jaira', 'Leus', '2013-12-09', 14, '2025-07-02 14:03:00', 0, NULL, NULL),
(225, 'Beatriz', 'Liban', '2009-12-09', 3, '2025-05-16 09:20:00', 0, NULL, NULL),
(226, 'Shiela', 'Librada', '2015-12-09', 7, '2025-09-09 00:40:00', 0, NULL, NULL),
(227, 'Madison', 'Ligaya', '2010-12-09', 25, '2025-02-12 04:11:00', 0, NULL, NULL),
(228, 'Arielle', 'Lihaylihay', '2007-12-09', 2, '2025-04-01 11:44:00', 0, NULL, NULL),
(229, 'Mae', 'Lim', '2011-12-09', 12, '2025-07-18 05:10:00', 0, NULL, NULL),
(230, 'Clarisse', 'Limatoc', '2008-12-09', 6, '2025-06-09 20:28:00', 0, NULL, NULL),
(231, 'Kyla', 'Limbo', '2006-12-09', 10, '2025-01-08 22:43:00', 0, NULL, NULL),
(232, 'Ashley', 'Limos', '2013-12-09', 4, '2025-03-11 15:01:00', 0, NULL, NULL),
(233, 'Rochelle', 'Linao', '2012-12-09', 21, '2025-10-28 09:19:00', 0, NULL, NULL),
(234, 'Shaira', 'Lingad', '2007-12-09', 22, '2025-07-04 01:37:00', 0, NULL, NULL),
(235, 'Janina', 'Lingat', '2010-12-09', 1, '2025-05-05 06:52:00', 0, NULL, NULL),
(236, 'Airyn', 'Lingbanan', '2011-12-09', 19, '2025-08-15 21:03:00', 0, NULL, NULL),
(238, 'Fiona', 'Lingkod', '2015-12-09', 18, '2025-06-03 03:50:00', 0, NULL, NULL),
(239, 'Elena', 'Liwanag', '2009-12-09', 14, '2025-01-12 00:19:00', 0, NULL, NULL),
(240, 'Samantha', 'Llaban', '2008-12-09', 13, '2025-03-23 23:58:00', 0, NULL, NULL),
(241, 'Brianna', 'Llanes', '2006-12-09', 5, '2025-09-06 11:43:00', 0, NULL, NULL),
(242, 'Patricia', 'Llanto', '2007-12-09', 23, '2025-02-15 13:31:00', 0, NULL, NULL),
(243, 'April', 'Llaveras', '2013-12-09', 26, '2025-11-27 10:14:00', 0, NULL, NULL),
(244, 'Sofia', 'Lloria', '2015-12-09', 22, '2025-06-18 12:41:00', 0, NULL, NULL),
(245, 'Kyla', 'Lobaton', '2011-12-09', 8, '2025-10-20 04:22:00', 0, NULL, NULL),
(246, 'Nadine', 'Lobregas', '2012-12-09', 7, '2025-04-13 00:17:00', 0, NULL, NULL),
(247, 'Eunice', 'Lopez', '2014-12-09', 9, '2025-05-19 03:12:00', 0, NULL, NULL),
(248, 'Rose', 'Loquias', '2010-12-09', 17, '2025-03-06 17:41:00', 0, NULL, NULL),
(249, 'Ysabelle', 'Lorenzo', '2009-12-09', 24, '2025-07-08 21:58:00', 0, NULL, NULL),
(250, 'Cindy', 'Lorico', '2007-12-09', 20, '2025-01-20 20:34:00', 0, NULL, NULL),
(251, 'Hannah', 'Lucena', '2006-12-09', 11, '2025-02-22 08:29:00', 0, NULL, NULL),
(252, 'Casey', 'Lucas', '2008-12-09', 15, '2025-09-13 10:04:00', 0, NULL, NULL),
(253, 'Kaylee', 'Luhong', '2015-12-09', 4, '2025-08-24 19:55:00', 0, NULL, NULL),
(254, 'Angel', 'Lulu', '2013-12-09', 7, '2025-03-30 01:44:00', 0, NULL, NULL),
(255, 'Joy', 'Lumanglas', '2012-12-09', 21, '2025-10-14 15:55:00', 0, NULL, NULL),
(256, 'Summer', 'Lumantas', '2010-12-09', 13, '2025-06-25 23:12:00', 0, NULL, NULL),
(257, 'Zara', 'Lumibao', '2007-12-09', 6, '2025-11-04 22:20:00', 0, NULL, NULL),
(258, 'Lisa', 'Lumogdang', '2006-12-09', 3, '2025-02-19 02:38:00', 0, NULL, NULL),
(259, 'Camille', 'Lumongbayan', '2008-12-09', 1, '2025-04-10 18:22:00', 0, NULL, NULL),
(260, 'Renee', 'Lumot', '2013-12-09', 8, '2025-07-21 11:10:00', 0, NULL, NULL),
(261, 'Alessandra', 'Luna', '2008-12-09', 10, '2025-06-12 06:25:00', 0, NULL, NULL),
(262, 'Mariz', 'Lusay', '2010-12-09', 14, '2025-02-17 22:14:00', 0, NULL, NULL),
(263, 'Camilla', 'Lutero', '2007-12-09', 6, '2025-09-21 15:10:00', 0, NULL, NULL),
(264, 'Ella', 'Luyun', '2013-12-09', 22, '2025-03-30 01:58:00', 0, NULL, NULL),
(265, 'Brielle', 'Luya', '2006-12-09', 24, '2025-07-01 21:39:00', 0, NULL, NULL),
(266, 'Johanna', 'Mabait', '2009-12-09', 11, '2025-05-04 09:12:00', 0, NULL, NULL),
(267, 'Jessica', 'Mabasa', '2012-12-09', 17, '2025-06-23 00:44:00', 0, NULL, NULL),
(268, 'Gillian', 'Mabini', '2013-12-09', 9, '2025-08-19 17:20:00', 0, NULL, NULL),
(269, 'Myka', 'Mabutas', '2011-12-09', 2, '2025-10-09 13:41:00', 0, NULL, NULL),
(270, 'Aubrey', 'Macabale', '2008-12-09', 5, '2025-07-14 02:38:00', 0, NULL, NULL),
(271, 'Criselda', 'Macadangdang', '2014-12-09', 15, '2025-04-28 23:02:00', 0, NULL, NULL),
(272, 'Faith', 'Macalino', '2015-12-09', 7, '2025-03-19 14:12:00', 0, NULL, NULL),
(273, 'Angelica', 'Macapagal', '2006-12-09', 13, '2025-01-10 04:25:00', 0, NULL, NULL),
(274, 'Mary', 'Macaraeg', '2007-12-09', 4, '2025-08-05 08:45:00', 0, NULL, NULL),
(275, 'Elyse', 'Macariola', '2008-12-09', 19, '2025-02-12 20:54:00', 0, NULL, NULL),
(276, 'Jane', 'Macasaet', '2011-12-09', 23, '2025-11-23 12:56:00', 0, NULL, NULL),
(277, 'Airess', 'Macatangay', '2009-12-09', 12, '2025-01-14 01:13:00', 0, NULL, NULL),
(278, 'Noemi', 'Macayan', '2012-12-09', 18, '2025-06-18 04:17:00', 0, NULL, NULL),
(279, 'Kirsten', 'Macer', '2015-12-09', 20, '2025-05-21 11:40:00', 0, NULL, NULL),
(280, 'Roselyn', 'Maceren', '2006-12-09', 21, '2025-10-08 15:07:00', 0, NULL, NULL),
(281, 'Louise', 'Machado', '2013-12-09', 1, '2025-03-02 05:46:00', 0, NULL, NULL),
(282, 'Andrea', 'Macomb', '2008-12-09', 3, '2025-09-27 03:44:00', 0, NULL, NULL),
(283, 'Joan', 'Macruz', '2009-12-09', 11, '2025-04-11 10:02:00', 0, NULL, NULL),
(284, 'Lyka', 'Madarang', '2012-12-09', 14, '2025-02-15 08:18:00', 0, NULL, NULL),
(285, 'Ashley', 'Maderazo', '2013-12-09', 25, '2025-06-19 23:19:00', 0, NULL, NULL),
(286, 'Kyla', 'Madlangbayan', '2006-12-09', 15, '2025-07-17 06:54:00', 0, NULL, NULL),
(287, 'Samantha', 'Madrid', '2007-12-09', 8, '2025-01-28 21:31:00', 0, NULL, NULL),
(288, 'Nellie', 'Madrona', '2015-12-09', 10, '2025-03-21 22:57:00', 0, NULL, NULL),
(289, 'Caitlyn', 'Mafaldo', '2014-12-09', 12, '2025-08-02 23:12:00', 0, NULL, NULL),
(290, 'Karen', 'Magsanay', '2012-12-09', 17, '2025-10-15 04:33:00', 0, NULL, NULL),
(291, 'Felicia', 'Magsaysay', '2006-12-09', 5, '2025-11-01 01:20:00', 0, NULL, NULL),
(292, 'Eunice', 'Magsino', '2011-12-09', 22, '2025-01-26 06:58:00', 0, NULL, NULL),
(293, 'Sarah', 'Magundayao', '2007-12-09', 21, '2025-09-17 13:02:00', 0, NULL, NULL),
(294, 'Justine', 'Magunat', '2009-12-09', 7, '2025-04-13 10:27:00', 0, NULL, NULL),
(295, 'Hazel', 'Mahilum', '2014-12-09', 18, '2025-05-20 07:14:00', 0, NULL, NULL),
(296, 'Carmina', 'Maiden', '2015-12-09', 4, '2025-06-01 20:55:00', 0, NULL, NULL),
(297, 'Danica', 'Maidor', '2012-12-09', 24, '2025-07-29 12:01:00', 0, NULL, NULL),
(298, 'Julie', 'Maimpis', '2008-12-09', 1, '2025-10-18 11:21:00', 0, NULL, NULL),
(299, 'Paula', 'Maito', '2013-12-09', 11, '2025-02-06 22:18:00', 0, NULL, NULL),
(301, 'Cecilia', 'Malabanan', '2009-12-09', 13, '2025-03-14 05:42:00', 0, NULL, NULL),
(302, 'Alice', 'Malaga', '2014-12-09', 6, '2025-04-08 02:03:00', 0, NULL, NULL),
(303, 'Savannah', 'Malagueno', '2010-12-09', 9, '2025-08-15 05:35:00', 0, NULL, NULL),
(304, 'Shaira', 'Malala', '2008-12-09', 14, '2025-01-05 23:23:00', 0, NULL, NULL),
(305, 'Janella', 'Malapitan', '2007-12-09', 23, '2025-06-10 20:15:00', 0, NULL, NULL),
(306, 'Rowena', 'Malate', '2015-12-09', 7, '2025-09-03 12:50:00', 0, NULL, NULL),
(307, 'Keisha', 'Malaya', '2013-12-09', 12, '2025-05-01 06:33:00', 0, NULL, NULL),
(308, 'Gabrielle', 'Malbog', '2006-12-09', 15, '2025-02-27 07:54:00', 0, NULL, NULL),
(309, 'Aiza', 'Maldia', '2012-12-09', 20, '2025-03-17 04:41:00', 0, NULL, NULL),
(310, 'Angel', 'Maldonado', '2007-12-09', 11, '2025-09-04 19:55:00', 0, NULL, NULL),
(311, 'Claire', 'Malecdan', '2011-12-09', 24, '2025-07-12 22:38:00', 0, NULL, NULL),
(312, 'Joyce', 'Maleta', '2008-12-09', 4, '2025-10-23 13:22:00', 0, NULL, NULL),
(313, 'Mika', 'Malibiran', '2009-12-09', 1, '2025-06-28 10:13:00', 0, NULL, NULL),
(315, 'Andrea', 'Malicsi', '2015-12-09', 6, '2025-05-21 04:47:00', 0, NULL, NULL),
(316, 'Kim', 'Malijan', '2013-12-09', 18, '2025-08-11 09:54:00', 0, NULL, NULL),
(317, 'Yana', 'Malinao', '2012-12-09', 7, '2025-03-29 00:01:00', 0, NULL, NULL),
(318, 'Hailey', 'Malinis', '2006-12-09', 3, '2025-10-02 08:57:00', 0, NULL, NULL),
(319, 'Lois', 'Malit', '2015-12-09', 22, '2025-07-30 02:41:00', 0, NULL, NULL),
(320, 'Rika', 'Malixi', '2013-12-09', 2, '2025-01-24 23:50:00', 0, NULL, NULL),
(321, 'Mae', 'Mallari', '2007-12-09', 15, '2025-04-20 14:15:00', 0, NULL, NULL),
(322, 'Ruth', 'Mallillin', '2008-12-09', 13, '2025-09-15 10:52:00', 0, NULL, NULL),
(323, 'Beverly', 'Mamaya', '2015-12-09', 10, '2025-02-13 22:05:00', 0, NULL, NULL),
(324, 'Princess', 'Mamon', '2012-12-09', 24, '2025-06-03 13:34:00', 0, NULL, NULL),
(325, 'Cindy', 'Mancera', '2014-12-09', 21, '2025-05-06 04:32:00', 0, NULL, NULL),
(326, 'Aubrey', 'Mancilla', '2006-12-09', 25, '2025-11-27 18:35:00', 0, NULL, NULL),
(327, 'Karen', 'Maniego', '2007-12-09', 8, '2025-03-07 15:41:00', 0, NULL, NULL),
(328, 'Isabel', 'Manila', '2009-12-09', 9, '2025-10-04 06:55:00', 0, NULL, NULL),
(329, 'Mariel', 'Maninang', '2010-12-09', 11, '2025-08-12 02:25:00', 0, NULL, NULL),
(330, 'Lea', 'Manlangit', '2013-12-09', 6, '2025-01-20 21:44:00', 0, NULL, NULL),
(331, 'Sophie', 'Manlapig', '2012-12-09', 2, '2025-04-30 05:08:00', 0, NULL, NULL),
(332, 'Tiffany', 'Manlapuz', '2008-12-09', 3, '2025-06-19 01:40:00', 0, NULL, NULL),
(333, 'Jillian', 'Manlili', '2007-12-09', 12, '2025-11-09 15:05:00', 0, NULL, NULL),
(334, 'Faith', 'Manlimos', '2006-12-09', 14, '2025-03-21 18:55:00', 0, NULL, NULL),
(335, 'Denise', 'Manlunas', '2015-12-09', 20, '2025-01-04 20:28:00', 0, NULL, NULL),
(336, 'Rica', 'Manlutac', '2014-12-09', 5, '2025-07-11 10:59:00', 0, NULL, NULL),
(337, 'Gabriella', 'Manotas', '2010-12-09', 16, '2025-08-28 01:36:00', 0, NULL, NULL),
(338, 'Althea', 'Manresa', '2013-12-09', 23, '2025-02-01 00:27:00', 0, NULL, NULL),
(339, 'Ellaine', 'Manrique', '2007-12-09', 26, '2025-06-13 19:59:00', 0, NULL, NULL),
(340, 'Nicole', 'Mantilla', '2011-12-09', 10, '2025-09-25 23:10:00', 0, NULL, NULL),
(341, 'Rianne', 'Manzano', '2008-12-09', 9, '2025-05-03 09:48:00', 0, NULL, NULL),
(343, 'Aimee', 'Mapoy', '2013-12-09', 25, '2025-03-29 11:21:00', 0, NULL, NULL),
(344, 'Lara', 'Maqui', '2012-12-09', 6, '2025-08-06 19:16:00', 0, NULL, NULL),
(345, 'Greta', 'Maralit', '2008-12-09', 1, '2025-06-02 02:47:00', 0, NULL, NULL),
(346, 'Shanelle', 'Maralit', '2009-12-09', 14, '2025-01-09 17:25:00', 0, NULL, NULL),
(347, 'Alice', 'Marasigan', '2007-12-09', 22, '2025-02-21 07:31:00', 0, NULL, NULL),
(348, 'Julia', 'Maravilla', '2006-12-09', 18, '2025-05-11 01:56:00', 0, NULL, NULL),
(349, 'Andrea', 'Marayag', '2015-12-09', 7, '2025-08-20 10:54:00', 0, NULL, NULL),
(350, 'Lyka', 'Marcelo', '2013-12-09', 11, '2025-04-06 12:24:00', 0, NULL, NULL),
(351, 'Clarisse', 'Marchan', '2010-12-09', 5, '2025-07-16 20:43:00', 0, NULL, NULL),
(352, 'Belle', 'Marcos', '2012-12-09', 12, '2025-01-09 02:27:00', 0, NULL, NULL),
(353, 'Mae', 'Mardicas', '2011-12-09', 21, '2025-10-28 14:57:00', 0, NULL, NULL),
(354, 'Nadine', 'Mariano', '2007-12-09', 16, '2025-03-07 03:42:00', 0, NULL, NULL),
(355, 'Jasmine', 'Maribao', '2009-12-09', 3, '2025-09-21 23:29:00', 0, NULL, NULL),
(356, 'Patricia', 'Marikit', '2008-12-09', 23, '2025-05-19 19:11:00', 0, NULL, NULL),
(357, 'Bernice', 'Mario', '2014-12-09', 8, '2025-11-11 22:43:00', 0, NULL, NULL),
(358, 'Precious', 'Marquez', '2012-12-09', 2, '2025-01-19 04:55:00', 0, NULL, NULL),
(359, 'Jayne', 'Marquezon', '2015-12-09', 9, '2025-06-13 11:01:00', 0, NULL, NULL),
(360, 'Zia', 'Marron', '2013-12-09', 13, '2025-02-28 20:58:00', 0, NULL, NULL),
(361, 'Alexa', 'Martelino', '2007-12-09', 24, '2025-02-25 08:44:00', 0, NULL, NULL),
(362, 'Christine', 'Martija', '2010-12-09', 4, '2025-07-29 22:49:00', 0, NULL, NULL),
(364, 'Kyla', 'Martir', '2012-12-09', 26, '2025-04-14 00:12:00', 0, NULL, NULL),
(365, 'Sahara', 'Martires', '2013-12-09', 2, '2025-06-04 18:43:00', 0, NULL, NULL),
(366, 'Noreen', 'Marudo', '2014-12-09', 10, '2025-01-28 12:38:00', 0, NULL, NULL),
(367, 'Joyce', 'Maryan', '2015-12-09', 6, '2025-05-23 02:40:00', 0, NULL, NULL),
(368, 'Juliet', 'Masangcay', '2010-12-09', 21, '2025-03-12 13:16:00', 0, NULL, NULL),
(369, 'Kate', 'Masangkay', '2008-12-09', 9, '2025-08-04 06:52:00', 0, NULL, NULL),
(370, 'Ella', 'Masin', '2007-12-09', 14, '2025-11-22 21:17:00', 0, NULL, NULL),
(371, 'Monica', 'Masinsin', '2006-12-09', 11, '2025-02-05 19:09:00', 0, NULL, NULL),
(372, 'Danielle', 'Masla', '2015-12-09', 20, '2025-10-07 07:44:00', 0, NULL, NULL),
(373, 'Alya', 'Maslog', '2013-12-09', 24, '2025-07-08 14:05:00', 0, NULL, NULL),
(374, 'Cherry', 'Masongsong', '2008-12-09', 7, '2025-03-28 22:57:00', 0, NULL, NULL),
(375, 'Lyca', 'Masucol', '2014-12-09', 12, '2025-08-14 10:16:00', 0, NULL, NULL),
(376, 'Roselle', 'Masudo', '2009-12-09', 19, '2025-01-05 02:01:00', 0, NULL, NULL),
(377, 'Angel', 'Matabang', '2012-12-09', 5, '2025-04-19 04:55:00', 0, NULL, NULL),
(378, 'Ysabella', 'Matalino', '2007-12-09', 3, '2025-10-12 15:31:00', 0, NULL, NULL),
(379, 'Lizette', 'Matawaran', '2008-12-09', 15, '2025-06-30 13:11:00', 0, NULL, NULL),
(380, 'Faith', 'Matibag', '2009-12-09', 8, '2025-02-27 07:04:00', 0, NULL, NULL),
(381, 'Hailey', 'Matienzo', '2010-12-09', 6, '2025-09-13 09:18:00', 0, NULL, NULL),
(382, 'Jasmine', 'Matias', '2015-12-09', 14, '2025-01-11 01:42:00', 0, NULL, NULL),
(383, 'Keira', 'Matienza', '2013-12-09', 1, '2025-03-20 20:46:00', 0, NULL, NULL),
(384, 'Klea', 'Matillano', '2007-12-09', 24, '2025-07-26 21:13:00', 0, NULL, NULL),
(385, 'Rina', 'Matildo', '2008-12-09', 22, '2025-05-04 06:37:00', 0, NULL, NULL),
(386, 'Blythe', 'Matira', '2012-12-09', 7, '2025-03-16 14:59:00', 0, NULL, NULL),
(388, 'Aria', 'Matulac', '2014-12-09', 11, '2025-06-16 22:41:00', 0, NULL, NULL),
(389, 'Reese', 'Mauhay', '2011-12-09', 16, '2025-02-08 19:33:00', 0, NULL, NULL),
(390, 'Sydney', 'Mawili', '2015-12-09', 26, '2025-05-13 02:28:00', 0, NULL, NULL),
(391, 'Ashley', 'Mayang', '2013-12-09', 10, '2025-08-25 21:56:00', 0, NULL, NULL),
(392, 'Liz', 'Mayer', '2012-12-09', 4, '2025-07-18 03:05:00', 0, NULL, NULL),
(393, 'Jeri', 'Mayo', '2008-12-09', 18, '2025-11-20 13:21:00', 0, NULL, NULL),
(394, 'Chloe', 'Mayuga', '2006-12-09', 14, '2025-03-07 18:40:00', 0, NULL, NULL),
(395, 'Claudia', 'Mazarelos', '2009-12-09', 8, '2025-01-22 00:33:00', 0, NULL, NULL),
(396, 'Andrea', 'Mazo', '2013-12-09', 12, '2025-06-22 18:15:00', 0, NULL, NULL),
(397, 'Julianne', 'Mejica', '2007-12-09', 7, '2025-02-02 05:27:00', 0, NULL, NULL),
(398, 'Faith', 'Mejorada', '2014-12-09', 22, '2025-05-14 10:44:00', 0, NULL, NULL),
(399, 'Renee', 'Melad', '2011-12-09', 13, '2025-09-19 12:58:00', 0, NULL, NULL),
(400, 'Micah', 'Melo', '2008-12-09', 3, '2025-03-31 21:41:00', 0, NULL, NULL),
(401, 'Jamila', 'Memije', '2009-12-09', 21, '2025-08-25 08:07:00', 0, NULL, NULL),
(402, 'Amelia', 'Mempin', '2012-12-09', 11, '2025-03-30 04:53:00', 0, NULL, NULL),
(403, 'Kyle', 'Mendoza', '2013-12-09', 5, '2025-07-10 22:40:00', 0, NULL, NULL),
(404, 'Ysabelle', 'Mendiola', '2006-12-09', 10, '2025-02-22 12:10:00', 0, NULL, NULL),
(405, 'Alyana', 'Mendosa', '2007-12-09', 8, '2025-09-09 15:49:00', 0, NULL, NULL),
(406, 'Bernadette', 'Menguito', '2010-12-09', 3, '2025-05-27 06:50:00', 0, NULL, NULL),
(407, 'Hannah', 'Mentores', '2008-12-09', 15, '2025-11-28 21:42:00', 0, NULL, NULL),
(408, 'Patricia', 'Meneses', '2012-12-09', 6, '2025-01-09 23:19:00', 0, NULL, NULL),
(409, 'Louise', 'Mercado', '2014-12-09', 17, '2025-03-21 14:41:00', 0, NULL, NULL),
(410, 'Kaye', 'Mercader', '2011-12-09', 1, '2025-06-18 02:35:00', 0, NULL, NULL),
(412, 'Ynah', 'Merelos', '2007-12-09', 14, '2025-02-25 00:48:00', 0, NULL, NULL),
(413, 'Aimee', 'Merido', '2013-12-09', 20, '2025-08-10 11:27:00', 0, NULL, NULL),
(414, 'Tina', 'Meruelo', '2009-12-09', 23, '2025-05-19 04:53:00', 0, NULL, NULL),
(415, 'Angela', 'Mesina', '2008-12-09', 6, '2025-09-06 18:38:00', 0, NULL, NULL),
(416, 'Reina', 'Mesiona', '2012-12-09', 9, '2025-02-02 13:57:00', 0, NULL, NULL),
(417, 'Eunice', 'Mesquita', '2006-12-09', 14, '2025-04-25 02:34:00', 0, NULL, NULL),
(418, 'Louisa', 'Mia', '2015-12-09', 22, '2025-07-20 05:29:00', 0, NULL, NULL),
(419, 'Jianna', 'Miclat', '2010-12-09', 16, '2025-09-16 03:58:00', 0, NULL, NULL),
(420, 'Athena', 'Mico', '2011-12-09', 4, '2025-01-21 22:22:00', 0, NULL, NULL),
(421, 'Kathleen', 'Miel', '2014-12-09', 13, '2025-05-07 23:52:00', 0, NULL, NULL),
(422, 'Luna', 'Miemban', '2008-12-09', 24, '2025-10-06 15:18:00', 0, NULL, NULL),
(423, 'Shera', 'Miesto', '2009-12-09', 7, '2025-03-18 19:40:00', 0, NULL, NULL),
(424, 'Joy', 'Mihel', '2013-12-09', 10, '2025-08-21 03:41:00', 0, NULL, NULL),
(425, 'Anne', 'Mila', '2015-12-09', 11, '2025-06-26 08:58:00', 0, NULL, NULL),
(426, 'Rea', 'Milan', '2010-12-09', 12, '2025-03-03 12:14:00', 0, NULL, NULL),
(427, 'Leah', 'Milante', '2007-12-09', 9, '2025-07-12 01:44:00', 0, NULL, NULL),
(428, 'Trixie', 'Milano', '2006-12-09', 2, '2025-09-03 18:17:00', 0, NULL, NULL),
(429, 'Kyla', 'Milap', '2012-12-09', 17, '2025-05-24 13:09:00', 0, NULL, NULL),
(430, 'Reign', 'Milk', '2009-12-09', 5, '2025-01-29 07:42:00', 0, NULL, NULL),
(431, 'Mia', 'Millares', '2011-12-09', 3, '2025-10-11 10:06:00', 0, NULL, NULL),
(432, 'Kat', 'Millena', '2013-12-09', 20, '2025-03-30 08:59:00', 0, NULL, NULL),
(433, 'Alyssa', 'Millon', '2015-12-09', 21, '2025-04-14 22:25:00', 0, NULL, NULL),
(434, 'Francine', 'Mills', '2014-12-09', 23, '2025-11-30 19:51:00', 0, NULL, NULL),
(435, 'Rizza', 'Milosa', '2009-12-09', 26, '2025-06-08 21:32:00', 0, NULL, NULL),
(436, 'Naya', 'Milqui', '2007-12-09', 14, '2025-11-18 06:16:00', 0, NULL, NULL),
(437, 'Irish', 'Mimay', '2012-12-09', 15, '2025-02-27 03:08:00', 0, NULL, NULL),
(438, 'Andrea', 'Minano', '2010-12-09', 8, '2025-01-04 14:00:00', 0, NULL, NULL),
(439, 'Angel', 'Mingo', '2013-12-09', 9, '2025-03-07 05:45:00', 0, NULL, NULL),
(440, 'Grace', 'Miniones', '2007-12-09', 3, '2025-05-25 09:20:00', 0, NULL, NULL),
(441, 'Cath', 'Mintal', '2008-12-09', 11, '2025-10-08 11:53:00', 0, NULL, NULL),
(442, 'Ysai', 'Mira', '2015-12-09', 2, '2025-07-01 23:18:00', 0, NULL, NULL),
(443, 'Rowena', 'Mirabal', '2011-12-09', 10, '2025-05-14 03:44:00', 0, NULL, NULL),
(444, 'Hazel', 'Mirador', '2006-12-09', 1, '2025-03-04 01:38:00', 0, NULL, NULL),
(445, 'Emily', 'Mirando', '2009-12-09', 22, '2025-08-26 11:01:00', 0, NULL, NULL),
(446, 'Rylie', 'Mirap', '2012-12-09', 4, '2025-09-10 07:24:00', 0, NULL, NULL),
(447, 'Asha', 'Mirata', '2013-12-09', 16, '2025-01-19 12:50:00', 0, NULL, NULL),
(448, 'Bea', 'Mirave', '2010-12-09', 24, '2025-06-07 22:21:00', 0, NULL, NULL),
(449, 'Carla', 'Miravite', '2007-12-09', 6, '2025-07-13 09:02:00', 0, NULL, NULL),
(450, 'Nora', 'Mirazol', '2014-12-09', 7, '2025-11-21 15:14:00', 0, NULL, NULL),
(451, 'Tala', 'Mireno', '2008-12-09', 12, '2025-04-30 19:56:00', 0, NULL, NULL),
(452, 'Keira', 'Mirienda', '2011-12-09', 8, '2025-10-27 22:32:00', 0, NULL, NULL),
(453, 'Amore', 'Mirinda', '2015-12-09', 18, '2025-02-02 06:48:00', 0, NULL, NULL),
(454, 'Julie', 'Miron', '2013-12-09', 5, '2025-09-09 00:12:00', 0, NULL, NULL),
(455, 'Gina', 'Mirondo', '2012-12-09', 3, '2025-04-05 20:44:00', 0, NULL, NULL),
(456, 'Faye', 'Mirrado', '2009-12-09', 20, '2025-03-18 01:05:00', 0, NULL, NULL),
(457, 'Reina', 'Mirtal', '2007-12-09', 14, '2025-05-27 04:27:00', 0, NULL, NULL),
(458, 'Ashley', 'Mirto', '2006-12-09', 11, '2025-06-11 07:09:00', 0, NULL, NULL),
(459, 'Lyca', 'Misa', '2008-12-09', 9, '2025-01-25 02:56:00', 0, NULL, NULL),
(460, 'Hannah', 'Mislang', '2013-12-09', 22, '2025-12-01 10:25:00', 0, NULL, NULL),
(461, 'Cheska', 'Mista', '2007-12-09', 3, '2025-10-03 23:19:00', 0, NULL, NULL),
(462, 'Pauline', 'Mistol', '2010-12-09', 7, '2025-02-12 14:58:00', 0, NULL, NULL),
(463, 'Nadine', 'Mitra', '2011-12-09', 13, '2025-05-29 03:10:00', 0, NULL, NULL),
(464, 'Sophia', 'Miura', '2015-12-09', 1, '2025-04-17 22:47:00', 0, NULL, NULL),
(465, 'Andrea', 'Miya', '2012-12-09', 25, '2025-07-03 15:12:00', 0, NULL, NULL),
(466, 'Karla', 'Miyazaki', '2013-12-09', 6, '2025-03-21 02:33:00', 0, NULL, NULL),
(467, 'Danica', 'Moana', '2006-12-09', 19, '2025-11-02 09:52:00', 0, NULL, NULL),
(468, 'Faith', 'Mobilla', '2014-12-09', 10, '2025-06-15 06:05:00', 0, NULL, NULL),
(469, 'Angel', 'Mocorro', '2008-12-09', 16, '2025-01-07 00:14:00', 0, NULL, NULL),
(470, 'Reina', 'Modales', '2007-12-09', 4, '2025-05-13 13:56:00', 0, NULL, NULL),
(471, 'Ella', 'Modina', '2013-12-09', 2, '2025-07-26 23:12:00', 0, NULL, NULL),
(472, 'Jenny', 'Modomo', '2011-12-09', 21, '2025-09-08 19:55:00', 0, NULL, NULL),
(473, 'Lara', 'Modrego', '2015-12-09', 5, '2025-03-30 12:07:00', 0, NULL, NULL),
(474, 'Precious', 'Modular', '2010-12-09', 12, '2025-08-02 14:48:00', 0, NULL, NULL),
(475, 'Alexa', 'Mogol', '2006-12-09', 23, '2025-06-03 21:14:00', 0, NULL, NULL),
(476, 'Harriet', 'Molina', '2012-12-09', 9, '2025-01-14 08:50:00', 0, NULL, NULL),
(477, 'Fatima', 'Molito', '2008-12-09', 14, '2025-04-23 10:01:00', 0, NULL, NULL),
(478, 'Ysabelle', 'Molleno', '2014-12-09', 18, '2025-10-03 01:22:00', 0, NULL, NULL),
(479, 'Jane', 'Monaco', '2013-12-09', 11, '2025-02-01 04:17:00', 0, NULL, NULL),
(480, 'Ria', 'Monasterio', '2015-12-09', 3, '2025-04-29 07:09:00', 0, NULL, NULL),
(481, 'Kyla', 'Montero', '2011-12-09', 7, '2025-06-18 22:00:00', 0, NULL, NULL),
(482, 'Diana', 'Montalla', '2006-12-09', 20, '2025-08-16 09:15:00', 0, NULL, NULL),
(483, 'Beatrice', 'Montano', '2007-12-09', 6, '2025-03-06 20:33:00', 0, NULL, NULL),
(484, 'Alyssa', 'Montealto', '2009-12-09', 22, '2025-09-30 19:44:00', 0, NULL, NULL),
(485, 'Julia', 'Montecillo', '2008-12-09', 24, '2025-09-05 01:55:00', 0, NULL, NULL),
(486, 'Sara', 'Montecino', '2010-12-09', 1, '2025-05-28 10:13:00', 0, NULL, NULL),
(488, 'Michelle', 'Montes', '2013-12-09', 10, '2025-01-17 12:37:00', 0, NULL, NULL),
(489, 'Ivy', 'Montiel', '2014-12-09', 2, '2025-06-13 23:45:00', 0, NULL, NULL),
(490, 'Nicole', 'Montillo', '2007-12-09', 15, '2025-08-06 13:02:00', 0, NULL, NULL),
(491, 'Althea', 'Montinola', '2009-12-09', 17, '2025-03-09 03:58:00', 0, NULL, NULL),
(492, 'Kacey', 'Montoya', '2011-12-09', 8, '2025-04-24 17:44:00', 0, NULL, NULL),
(493, 'Dianne', 'Monzon', '2012-12-09', 9, '2025-02-20 21:27:00', 0, NULL, NULL),
(494, 'Lea', 'Mopera', '2015-12-09', 4, '2025-11-11 05:32:00', 0, NULL, NULL),
(495, 'Carmina', 'Mordeno', '2013-12-09', 14, '2025-07-18 18:50:00', 0, NULL, NULL),
(496, 'Jasmine', 'Morelos', '2010-12-09', 7, '2025-10-23 07:11:00', 0, NULL, NULL),
(497, 'Gwyneth', 'Moreno', '2008-12-09', 13, '2025-05-08 14:18:00', 0, NULL, NULL),
(498, 'Andrea', 'Mori', '2007-12-09', 3, '2025-06-27 08:09:00', 0, NULL, NULL),
(499, 'Alice', 'Moro', '2014-12-09', 6, '2025-04-10 03:55:00', 0, NULL, NULL),
(500, 'Trisha', 'Morones', '2006-12-09', 10, '2025-12-01 11:33:00', 0, NULL, NULL),
(501, 'Mary', 'Mostales', '2010-12-09', 5, '2025-02-14 15:47:00', 0, NULL, NULL),
(502, 'Bini', 'Nana', '2009-12-09', 1, '2025-11-29 16:00:00', 0, NULL, NULL),
(503, 'Nath', 'Pogi', '2010-12-09', 8, '2025-11-10 16:00:00', 0, NULL, NULL),
(504, 'Angel', 'Dalisay', '2010-12-09', 8, '2025-12-03 05:46:44', 0, NULL, NULL),
(505, 'Kirby', 'Dalisay', '2010-12-09', 8, '2025-12-03 07:36:04', 0, NULL, NULL),
(506, 'Paloma', 'Dalisay', '2010-12-09', 8, '2025-12-03 07:39:47', 0, NULL, NULL),
(507, 'Kitty', 'Dalisay', '2010-12-09', 8, '2025-12-02 16:00:00', 0, NULL, NULL),
(508, 'Lara', 'Lara', '2010-12-09', 8, '2025-12-03 07:58:23', 0, NULL, NULL),
(509, 'Lara', 'Croft', '2010-12-09', 8, '2025-12-03 08:03:52', 0, NULL, NULL),
(521, 'Althea', 'Dalisay', '2010-12-09', 8, '2025-12-04 00:19:11', 0, NULL, NULL),
(522, 'Bini', 'Dalisay', '2009-12-09', 8, '2025-12-04 00:26:12', 0, NULL, NULL),
(523, 'Bini', 'Naruto', '2009-12-09', 8, '2025-12-04 00:28:39', 0, NULL, NULL),
(524, 'Lara', 'Sasuke', '2009-12-09', 8, '2025-12-04 00:31:59', 0, NULL, NULL),
(525, 'Wonder', 'Balmond', '2010-12-09', 8, '2025-12-04 00:45:35', 3, NULL, NULL),
(526, 'Bago', 'Anak', '2007-12-09', 8, '2025-12-04 01:06:56', 3, NULL, NULL),
(536, 'Althea', 'Von', '2006-12-09', 8, '2025-12-09 06:27:37', 10, 'Yes', 'Low Income'),
(537, 'Lala', 'Lo', '2006-12-09', 8, '2025-12-09 09:12:49', 0, 'No', 'Middle Income'),
(538, 'Red', 'Queen', '2006-12-09', 8, '2025-12-09 09:45:17', 1, 'No', 'Middle Income'),
(539, 'Althea', 'Queen', '2006-12-09', 8, '2025-12-09 10:06:40', 0, 'No', 'Low Income'),
(540, 'Red', 'Martin', '2006-12-09', 8, '2025-12-09 10:11:33', 1, 'No', 'Low Income'),
(541, 'Red', 'Lo', '2006-12-09', 8, '2025-12-09 10:20:59', 2, 'No', 'Low Income'),
(542, 'Katelyn', 'Santos', '2007-12-09', 8, '2025-12-10 23:14:30', 0, 'No', 'Low Income'),
(543, 'Katelyn', 'Dela Cruz', '2008-12-09', 8, '2025-12-10 23:15:53', 0, 'No', 'Middle Income'),
(544, 'Lala', 'Santos', '2008-12-11', 1, '2025-12-10 23:17:37', 1, 'No', 'Middle Income'),
(545, 'Althea', 'Dela Cruz', '2008-02-12', 8, '2025-12-10 23:33:45', 0, 'No', 'Low Income'),
(546, 'Red', 'Santos', '2008-02-12', 8, '2025-12-10 23:35:08', 0, 'No', 'Low Income'),
(547, 'Althea', 'Dela Cruz', '2008-02-12', 8, '2025-12-10 23:35:14', 0, 'No', 'Low Income'),
(548, 'Grace', 'Dela Cruz', '2008-12-12', 8, '2025-12-10 23:35:49', 0, 'No', 'Low Income'),
(549, 'Red', 'Santos', '2008-02-12', 8, '2025-12-10 23:38:07', 0, 'No', 'Low Income'),
(550, 'Ace', 'Dela Cruz', '2008-12-02', 8, '2025-12-10 23:38:55', 0, 'No', 'Low Income'),
(551, 'Althea', 'Dela Cruz', '2008-11-12', 8, '2025-12-10 23:46:21', 2, 'No', 'Low Income'),
(552, 'Katelyn', 'Dela Cruz', '2008-12-11', 8, '2025-12-10 23:47:10', 4, 'No', 'Middle Income'),
(553, 'Lala', 'Von', '2008-11-12', 9, '2025-12-10 23:48:50', 1, 'No', 'Middle Income'),
(554, 'Katelyn', 'Lo', '2009-12-11', 9, '2025-12-10 23:49:11', 2, 'No', 'Middle Income'),
(555, 'Marielle', 'Santos', '2009-12-11', 9, '2025-12-10 23:50:57', 2, 'No', 'Middle Income');

-- --------------------------------------------------------

--
-- Table structure for table `system_config`
--

CREATE TABLE `system_config` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','lgu','pho','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$Kt1vueaWMqmaa5iVNu6nu.DAA0WL0JcsUrf.rWfrfUFX4lFxyH/X.', 'admin', '2025-11-29 12:21:52'),
(2, 'staff', '$2y$10$PK22o9ko/KhDtyMNmAOIxeenOK0RlggK1k915fvnt69UXDGIZ74Lu', 'staff', '2025-11-29 12:27:54'),
(4, 'lgu', '$2y$10$VobOn4X9KBRKaPf3KR0aRuhKZS4NFnKItNNnbXgRT8o.xsnf0mfc.', 'lgu', '2025-11-29 12:27:54'),
(5, 'pho', '$2y$10$ugpbyArDgoxAhhPKVkiZFOUe6FtYL6d3YHcvHIO34qwXPbdcc3Q1G', 'pho', '2025-11-30 12:35:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barangay`
--
ALTER TABLE `barangay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barangay_id` (`barangay_id`);

--
-- Indexes for table `system_config`
--
ALTER TABLE `system_config`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `barangay`
--
ALTER TABLE `barangay`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=556;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`barangay_id`) REFERENCES `barangay` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
