-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 06:11 AM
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
-- Database: `punkemart_inventory_and_orders`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customerID` int(11) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` bigint(11) NOT NULL,
  `shAddress` varchar(100) NOT NULL,
  `shCity` varchar(100) NOT NULL,
  `shState` varchar(20) NOT NULL,
  `shZip` char(5) NOT NULL,
  `biFirstName` varchar(100) NOT NULL,
  `biLastName` varchar(100) NOT NULL,
  `biEmail` varchar(100) NOT NULL,
  `biPhone` bigint(11) NOT NULL,
  `biAddress` varchar(100) NOT NULL,
  `biCity` varchar(100) NOT NULL,
  `biState` varchar(20) NOT NULL,
  `biZip` char(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customerID`, `lastName`, `firstName`, `email`, `phone`, `shAddress`, `shCity`, `shState`, `shZip`, `biFirstName`, `biLastName`, `biEmail`, `biPhone`, `biAddress`, `biCity`, `biState`, `biZip`) VALUES
(1, 'Galar', 'Marnie', 'marnie@teamyell.com', 5555555550, '1654 Morpeko Way', 'Spikemuth', 'NH', '03755', 'Marnie', 'Galar', 'marnie@teamyellcom', 5555555550, '1654 Morpeko Way', 'Spikemuth', 'NH', '03755'),
(2, 'Galar', 'Piers', 'piers@teamyell.com', 5555555551, '1654 Morpeko Way', 'Spikemuth', 'NH', '03755', 'Piers', 'Galar', 'piers@teamyell.com', 5555555551, '1654 Morpeko Way', 'Spikemuth', 'NH', '03755');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `itemID` int(11) NOT NULL,
  `itemName` varchar(100) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stockOnHand` int(100) NOT NULL,
  `reorderStatus` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`itemID`, `itemName`, `description`, `image`, `price`, `stockOnHand`, `reorderStatus`) VALUES
(1, 'Punké Hacky', 'A standard-issue hacky sack for your Punké Pets. Great for playtime, bonding, and pretending you meant to kick it that way. ', 'assets/images/punkehacky.png', 5.00, 10, 0),
(2, 'Great Hacky', 'A high-performance hacky sack for your Punké Pets. Bigger claims, better branding, and absolutely no measurable improvement in hacky-ing.', 'assets/images/greathacky.png', 10.00, 3, 0),
(3, 'Ultra Hacky', 'An ultra-performance hacky sack for your Punké Pets. Engineered for maximum hacky potential, whatever that means. Results may vary depending on how coordinated you and your Punké Pets are.', 'assets/images/ultrahacky.png', 15.00, 15, 0),
(4, 'Vapor', 'A spray-on medicine for minor Punké Pet wounds. Restores 20% of their health, or at least makes them feel like someone is doing something about it.', 'assets/images/vapor.png', 10.00, 2, 1),
(5, 'Super Vapor', 'A super-strength spray-on medicine 50% of your Punké Pet\'s health. Twice the healing, twice the spraying, and still somehow not enough to fix everything.', 'assets/images/supervapor.png', 15.00, 9, 0),
(6, 'Hyper Vapor', 'A hyper-strength spray-on that restores 100% of your Punké Pet\'s health. For when \"take it easy for a few days\" simply isn\'t an option.', 'assets/images/hypervapor.png', 20.00, 5, 0),
(7, 'The Purge', 'A powerful spray-on medicine that removes poison from your Punké Pet\'s system. Because sometimes your pet needs to detox, and sometimes they need to be dramatically sprayed with something.', 'assets/images/thepurge.png', 10.00, 4, 1),
(8, 'The Cure', 'A spray-on medicine that cures your Punké Pet of paralysis. Because sometimes all you need is a little medication, a little patience, and approximately 45 minutes of Robert Smith singing about how sad everything is.', 'assets/images/thecure.png', 15.00, 13, 0),
(9, 'Healing Crystals', 'Well known in the alternative medicine circles, these amethyst-colored healing crystals will wake up any Punké Pets who have fainted and restore their health to 50% (if laid on their chest and the correct mantra is chanted 3 times).', 'assets/images/healingcrystal.png', 25.00, 1, 1),
(10, 'Bailout Belt', 'A universally adjustable, black-and-white studded belt that lets you bail from any situation you no longer wish to participate in. Perfect for caves, dungeons, awkward social gatherings, and being perceived in public. Just buckle up and leave.', 'assets/images/bailoutbelt.png', 25.00, 6, 0);

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

CREATE TABLE `orderitems` (
  `orderitemID` int(11) NOT NULL,
  `orderID` int(255) NOT NULL,
  `itemID` int(255) NOT NULL,
  `quantity` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orderitems`
--

INSERT INTO `orderitems` (`orderitemID`, `orderID`, `itemID`, `quantity`) VALUES
(2, 1, 2, 2),
(3, 1, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderID` int(11) NOT NULL,
  `customerID` int(100) NOT NULL,
  `orderitemID` int(11) DEFAULT NULL,
  `orderTotal` decimal(65,2) NOT NULL,
  `paymentType` varchar(100) NOT NULL,
  `datePlaced` date NOT NULL,
  `trackingID` varchar(100) DEFAULT NULL,
  `carrier` int(100) DEFAULT NULL,
  `dateDelivery` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderID`, `customerID`, `orderitemID`, `orderTotal`, `paymentType`, `datePlaced`, `trackingID`, `carrier`, `dateDelivery`) VALUES
(1, 1, 2, 35.00, 'Paypal', '2026-11-30', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$u6eQtUgCRzLpxUIspXZhHuoJyU0jSF.S7A.7nceqS0/QuuODSL61u', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customerID`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`itemID`);

--
-- Indexes for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD PRIMARY KEY (`orderitemID`),
  ADD KEY `orderID` (`orderID`),
  ADD KEY `itemID` (`itemID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `customerID` (`customerID`),
  ADD KEY `orderitemID` (`orderitemID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `itemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orderitems`
--
ALTER TABLE `orderitems`
  MODIFY `orderitemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD CONSTRAINT `orderitems_ibfk_1` FOREIGN KEY (`orderID`) REFERENCES `orders` (`orderID`) ON UPDATE CASCADE,
  ADD CONSTRAINT `orderitems_ibfk_2` FOREIGN KEY (`itemID`) REFERENCES `items` (`itemID`) ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customerID`) REFERENCES `customers` (`customerID`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
