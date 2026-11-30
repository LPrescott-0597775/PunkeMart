-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 06:35 PM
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
  `shZip` int(7) NOT NULL,
  `biAddress` varchar(100) NOT NULL,
  `biCity` varchar(100) NOT NULL,
  `biState` varchar(20) NOT NULL,
  `biZip` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customerID`, `lastName`, `firstName`, `email`, `phone`, `shAddress`, `shCity`, `shState`, `shZip`, `biAddress`, `biCity`, `biState`, `biZip`) VALUES
(1, 'Galar', 'Marnie', 'marnie@teamyellcom', 5555555550, '1654 Morpeko Way', 'Spikemuth', 'NH', 3755, '1654 Morpeko Way', 'Spikemuth', 'NH', 3755),
(2, 'Galar', 'Piers', 'piers@teamyell.com', 5555555551, '1654 Morpeko Way', 'Spikemuth', 'NH', 3755, '1654 Morpeko Way', 'Spikemuth', 'NH', 3755);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `itemID` int(11) NOT NULL,
  `itemName` varchar(100) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stockOnHand` int(100) NOT NULL,
  `reorderStatus` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`itemID`, `itemName`, `description`, `price`, `stockOnHand`, `reorderStatus`) VALUES
(1, 'Punké Hacky', 'A standard-issue hacky sack for your Punké Pets. Great for playtime, bonding, and pretending you meant to kick it that way. ', 5.00, 10, 0),
(2, 'Great Hacky', 'A high-performance hacky sack for your Punké Pets. Bigger claims, better branding, and absolutely no measurable improvement in hacky-ing.', 10.00, 5, 0),
(3, 'Ultra Hacky', 'An ultra-performance hacky sack for your Punké Pets. Engineered for maximum hacky potential, whatever that means. Results may vary depending on how coordinated you and your Punké Pets are.', 15.00, 15, 0),
(4, 'Vapor', 'A spray-on medicine for minor Punké Pet wounds. Restores 20% of their health, or at least makes them feel like someone is doing something about it.', 10.00, 2, 1),
(5, 'Super Vapor', 'A super-strength spray-on medicine 50% of your Punké Pet\'s health. Twice the healing, twice the spraying, and still somehow not enough to fix everything.', 15.00, 10, 0),
(6, 'Hyper Vapor', 'A hyper-strength spray-on that restores 100% of your Punké Pet\'s health. For when \"take it easy for a few days\" simply isn\'t an option.', 20.00, 5, 0),
(7, 'The Purge', 'A powerful spray-on medicine that removes poison from your Punké Pet\'s system. Because sometimes your pet needs to detox, and sometimes they need to be dramatically sprayed with something.', 10.00, 4, 1),
(8, 'The Cure', 'A spray-on medicine that cures your Punké Pet of paralysis. Because sometimes all you need is a little medication, a little patience, and approximately 45 minutes of Robert Smith singing about how sad everything is.', 15.00, 13, 0),
(9, 'Healing Crystals', 'Well known in the alternative medicine circles, these amethyst-colored healing crystals will wake up any Punké Pets who have fainted and restore their health to 50% (if laid on their chest and the correct mantra is chanted 3 times).', 25.00, 1, 1),
(10, 'Bailout Belt', 'A universally adjustable, black-and-white studded belt that lets you bail from any situation you no longer wish to participate in. Perfect for caves, dungeons, awkward social gatherings, and being perceived in public. Just buckle up and leave.', 25.00, 6, 0),
(11, 'HairDie', 'Green hair dye that provides enough personal space for up to 100 steps. Just one application is scientifically proven to make strangers think, \"Can I really just walk up to them?\" ', 12.50, 12, 0),
(12, 'Super HairDie', 'Periwinkle hair dye with extra-repelling power. Perfect for Punké Pets who prefer a little more personal space and aren\'t afraid to make it everyone\'s problem. Now with twice the \"I\'m probably not approachable\" energy.', 16.99, 19, 0),
(13, 'Max HairDie', 'Maximum-strength golden-orange hair dye for Punké Pets who have achieved a level of unnatural hair color that commands respect, fear, and occasionally a compliment from a stranger in a grocery store.', 17.90, 1, 1);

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
  MODIFY `itemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orderitems`
--
ALTER TABLE `orderitems`
  MODIFY `orderitemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT;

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
