-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2026 at 03:50 PM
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
-- Database: `carcomp2026`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `idn` bigint(20) UNSIGNED NOT NULL,
  `year` int(11) DEFAULT NULL,
  `make` varchar(70) DEFAULT NULL,
  `model` varchar(70) DEFAULT NULL,
  `colour` varchar(20) NOT NULL DEFAULT 'unknown',
  `vehicletype` varchar(25) NOT NULL DEFAULT 'N/A',
  `price` double UNSIGNED NOT NULL DEFAULT 0,
  `boughtby_fk` bigint(20) UNSIGNED DEFAULT NULL,
  `datebought` date DEFAULT NULL,
  `dateofentry` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`idn`, `year`, `make`, `model`, `colour`, `vehicletype`, `price`, `boughtby_fk`, `datebought`, `dateofentry`) VALUES
(1, 2020, 'Toyota', 'Corolla', 'White', 'sedan', 18500, 3, '2020-03-15', '2026-10-24 23:23:41'),
(2, 2020, 'Toyota', 'RAV4', 'Blue', 'suv', 26500, 5, '2020-06-20', '2026-10-24 23:23:41'),
(3, 2020, 'Honda', 'Civic', 'Silver', 'sedan', 19500, 1, '2020-04-10', '2026-10-24 23:23:41'),
(4, 2020, 'Honda', 'CR-V', 'Black', 'suv', 28500, 7, '2020-08-02', '2026-10-24 23:23:41'),
(5, 2020, 'Mazda', 'CX-5', 'Red', 'suv', 25900, 5, '2020-09-09', '2026-10-24 23:23:41'),
(6, 2021, 'Nissan', 'Sentra', 'Grey', 'sedan', 20500, 2, '2021-03-18', '2026-10-24 23:23:41'),
(7, 2021, 'Nissan', 'Rogue', 'Red', 'suv', 27500, 4, '2021-05-22', '2026-10-24 23:23:41'),
(8, 2021, 'Hyundai', 'Tucson', 'White', 'suv', 26800, NULL, NULL, '2026-10-24 23:23:41'),
(9, 2021, 'Hyundai', 'Elantra', 'Blue', 'sedan', 19850, 6, '2021-07-11', '2026-10-24 23:23:41'),
(10, 2021, 'Kia', 'Soul', 'Green', 'compact', 18200, NULL, NULL, '2026-10-24 23:23:41'),
(11, 2021, 'Kia', 'Sorento', 'Silver', 'suv', 29200, 8, '2021-09-05', '2026-10-24 23:23:41'),
(12, 2021, 'Subaru', 'Outback', 'Green', 'suv', 29800, 6, '2021-10-03', '2026-10-24 23:23:41'),
(13, 2022, 'Toyota', 'Camry', 'Black', 'sedan', 25500, 9, '2022-02-14', '2026-10-24 23:23:41'),
(14, 2022, 'Toyota', 'Highlander', 'White', 'suv', 36500, 10, '2022-04-03', '2026-10-24 23:23:41'),
(15, 2022, 'Honda', 'Accord', 'Grey', 'sedan', 28700, 5, '2024-08-16', '2026-10-24 23:23:41'),
(16, 2022, 'Honda', 'Pilot', 'Blue', 'suv', 38200, 11, '2022-06-19', '2026-10-24 23:23:41'),
(17, 2022, 'Tesla', 'Model 3', 'White', 'electric', 39999, 12, '2022-07-21', '2026-10-24 23:23:41'),
(18, 2022, 'Tesla', 'Model Y', 'Black', 'electric', 48999, NULL, NULL, '2026-10-24 23:23:41'),
(19, 2022, 'BMW', '3 Series', 'Blue', 'luxury', 44950, 13, '2022-08-30', '2026-10-24 23:23:41'),
(20, 2022, 'Mercedes-Benz', 'C-Class', 'Silver', 'luxury', 46950, NULL, NULL, '2026-10-24 23:23:41'),
(21, 2022, 'Audi', 'Q5', 'White', 'luxury', 50900, 14, '2022-10-12', '2026-10-24 23:23:41'),
(22, 2022, 'Ford', 'F-150', 'Red', 'suv', 37900, 15, '2022-11-01', '2026-10-24 23:23:41'),
(23, 2023, 'Ford', 'Explorer', 'Black', 'suv', 41800, NULL, NULL, '2026-10-24 23:23:41'),
(24, 2023, 'Ford', 'Escape', 'Blue', 'suv', 28950, NULL, NULL, '2026-10-24 23:23:41'),
(25, 2023, 'Chevrolet', 'Tahoe', 'White', 'suv', 55900, 17, '2023-04-17', '2026-10-24 23:23:41'),
(26, 2023, 'Chevrolet', 'Malibu', 'Silver', 'sedan', 24800, NULL, NULL, '2026-10-24 23:23:41'),
(27, 2023, 'Hyundai', 'Ioniq 5', 'Grey', 'electric', 42900, 18, '2023-05-29', '2026-10-24 23:23:41'),
(28, 2023, 'Hyundai', 'Santa Fe', 'White', 'suv', 31400, 19, '2023-06-07', '2026-10-24 23:23:41'),
(29, 2023, 'Kia', 'EV6', 'Red', 'electric', 45200, NULL, NULL, '2026-10-24 23:23:41'),
(30, 2023, 'Kia', 'Carnival', 'Silver', 'minivan', 33900, 20, '2023-07-15', '2026-10-24 23:23:41'),
(31, 2023, 'Chrysler', 'Pacifica', 'Blue', 'minivan', 36950, NULL, NULL, '2026-10-24 23:23:41'),
(32, 2023, 'Toyota', 'Sienna', 'White', 'minivan', 38400, 21, '2023-08-22', '2026-10-24 23:23:41'),
(33, 2023, 'Honda', 'Odyssey', 'Grey', 'minivan', 37850, 22, '2023-09-10', '2026-10-24 23:23:41'),
(34, 2023, 'Toyota', 'Yaris', 'Blue', 'compact', 17900, NULL, NULL, '2026-10-24 23:23:41'),
(35, 2023, 'Honda', 'Fit', 'Yellow', 'compact', 18500, NULL, NULL, '2026-10-24 23:23:41'),
(36, 2024, 'Toyota', 'Prius', 'Silver', 'electric', 31200, NULL, NULL, '2026-10-24 23:23:41'),
(37, 2024, 'Tesla', 'Model X', 'White', 'electric', 89999, 24, '2024-02-05', '2026-10-24 23:23:41'),
(38, 2024, 'BMW', 'X5', 'Black', 'luxury', 74950, NULL, NULL, '2026-10-24 23:23:41'),
(39, 2024, 'Mercedes-Benz', 'GLE', 'Grey', 'luxury', 76950, 25, '2024-03-19', '2026-10-24 23:23:41'),
(40, 2024, 'Audi', 'A4', 'Blue', 'luxury', 42950, NULL, NULL, '2026-10-24 23:23:41'),
(41, 2024, 'Nissan', 'Leaf', 'White', 'electric', 31900, 26, '2024-04-11', '2026-10-24 23:23:41'),
(42, 2024, 'Mini', 'Cooper', 'Red', 'compact', 28900, NULL, NULL, '2026-10-24 23:23:41'),
(43, 2024, 'Volkswagen', 'ID.4', 'Silver', 'electric', 36900, NULL, NULL, '2026-10-24 23:23:41');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `idn` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(120) NOT NULL DEFAULT 'no name',
  `middlename` varchar(250) DEFAULT NULL,
  `lastname` varchar(120) NOT NULL DEFAULT 'no name',
  `parish` varchar(30) DEFAULT NULL,
  `email` varchar(200) NOT NULL DEFAULT 'unknown',
  `dateofbirth` date DEFAULT NULL,
  `datejoined` date DEFAULT NULL,
  `contactnumber` varchar(20) NOT NULL DEFAULT 'unknown',
  `dateofentry` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`idn`, `firstname`, `middlename`, `lastname`, `parish`, `email`, `dateofbirth`, `datejoined`, `contactnumber`, `dateofentry`) VALUES
(1, 'John', 'Michael', 'Anderson', 'Kingston', 'john.anderson@example.com', '1985-03-12', '2023-01-15', '876-555-0101', '2026-10-24 23:09:14'),
(2, 'Sarah', 'Louise', 'Brown', 'St. Andrew', 'sarah.brown@example.com', '1990-07-24', '2023-02-10', '876-555-0102', '2026-10-24 23:09:14'),
(3, 'David', 'Anthony', 'Campbell', 'St. Catherine', 'david.campbell@example.com', '1978-11-05', '2023-03-01', '876-555-0103', '2026-10-24 23:09:14'),
(4, 'Emily', 'Rose', 'Dawson', 'Clarendon', 'emily.dawson@example.com', '1995-02-18', '2023-03-20', '876-555-0104', '2026-10-24 23:09:14'),
(5, 'Kevin', 'James', 'Edwards', 'Manchester', 'kevin.edwards@example.com', '1982-09-09', '2023-04-03', '876-555-0105', '2026-10-24 23:09:14'),
(6, 'Natalie', 'Grace', 'Foster', 'St. James', 'natalie.foster@example.com', '1988-12-01', '2023-04-19', '876-555-0106', '2026-10-24 23:09:14'),
(7, 'Richard', 'Paul', 'Gordon', 'Hanover', 'richard.gordon@example.com', '1975-05-27', '2023-05-05', '876-555-0107', '2026-10-24 23:09:14'),
(8, 'Olivia', 'Marie', 'Harris', 'Westmoreland', 'olivia.harris@example.com', '1993-08-14', '2023-05-21', '876-555-0108', '2026-10-24 23:09:14'),
(9, 'Thomas', 'Lee', 'Ingram', 'Trelawny', 'thomas.ingram@example.com', '1987-04-30', '2023-06-02', '876-555-0109', '2026-10-24 23:09:14'),
(10, 'Jessica', 'Ann', 'Johnson', 'St. Ann', 'jessica.johnson@example.com', '1991-01-19', '2023-06-18', '876-555-0110', '2026-10-24 23:09:14'),
(11, 'Mark', 'Daniel', 'Kelly', 'St. Mary', 'mark.kelly@example.com', '1979-06-07', '2023-07-01', '876-555-0111', '2026-10-24 23:09:14'),
(12, 'Amanda', 'Jane', 'Lewis', 'Portland', 'amanda.lewis@example.com', '1986-10-23', '2023-07-15', '876-555-0112', '2026-10-24 23:09:14'),
(13, 'Brandon', 'Scott', 'Mitchell', 'St. Thomas', 'brandon.mitchell@example.com', '1994-02-09', '2023-07-30', '876-555-0113', '2026-10-24 23:09:14'),
(14, 'Chanel', 'Renee', 'Nelson', 'Kingston', 'chanel.nelson@example.com', '1992-03-21', '2023-08-08', '876-555-0114', '2026-10-24 23:09:14'),
(15, 'Dwayne', 'Andre', 'Owens', 'St. Andrew', 'dwayne.owens@example.com', '1983-09-15', '2023-08-20', '876-555-0115', '2026-10-24 23:09:14'),
(16, 'Fiona', 'Claire', 'Parker', 'St. Catherine', 'fiona.parker@example.com', '1989-12-29', '2023-09-01', '876-555-0116', '2026-10-24 23:09:14'),
(17, 'George', 'Allan', 'Quinn', 'Clarendon', 'george.quinn@example.com', '1976-07-03', '2023-09-12', '876-555-0117', '2026-10-24 23:09:14'),
(18, 'Hannah', 'Nicole', 'Reid', 'Manchester', 'hannah.reid@example.com', '1996-11-11', '2023-09-25', '876-555-0118', '2026-10-24 23:09:14'),
(19, 'Ian', 'Patrick', 'Smith', 'St. James', 'ian.smith@example.com', '1981-05-01', '2023-10-03', '876-555-0119', '2026-10-24 23:09:14'),
(20, 'Jasmine', 'Elise', 'Taylor', 'Hanover', 'jasmine.taylor@example.com', '1990-09-28', '2023-10-15', '876-555-0120', '2026-10-24 23:09:14'),
(21, 'Karl', 'Victor', 'Upton', 'Westmoreland', 'karl.upton@example.com', '1984-01-08', '2023-10-28', '876-555-0121', '2026-10-24 23:09:14'),
(22, 'Leah', 'Simone', 'Vaughn', 'Trelawny', 'leah.vaughn@example.com', '1993-04-16', '2023-11-05', '876-555-0122', '2026-10-24 23:09:14'),
(23, 'Marcus', 'Devon', 'Williams', 'St. Ann', 'marcus.williams@example.com', '1987-02-02', '2023-11-18', '876-555-0123', '2026-10-24 23:09:14'),
(24, 'Nicole', 'Therese', 'Xavier', 'St. Mary', 'nicole.xavier@example.com', '1992-08-20', '2023-11-30', '876-555-0124', '2026-10-24 23:09:14'),
(25, 'Omar', 'Jamal', 'Young', 'Portland', 'omar.young@example.com', '1985-10-10', '2023-12-10', '876-555-0125', '2026-10-24 23:09:14'),
(26, 'Paula', 'Denise', 'Zimmerman', 'St. Thomas', 'paula.zimmerman@example.com', '1979-03-05', '2023-12-20', '876-555-0126', '2026-10-24 23:09:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`idn`),
  ADD KEY `idx_cards_dateofentry` (`dateofentry`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`idn`),
  ADD UNIQUE KEY `unq_customers_email` (`email`),
  ADD KEY `idx_customers_firstname` (`firstname`),
  ADD KEY `idx_customers_middlename` (`middlename`),
  ADD KEY `isx_customers_lastname` (`lastname`),
  ADD KEY `idx_customers_parish` (`parish`),
  ADD KEY `idx_customers_dob` (`dateofbirth`),
  ADD KEY `idx_customers_datejoined` (`datejoined`),
  ADD KEY `idx_customers_dateofentry` (`dateofentry`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `idn` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `idn` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
