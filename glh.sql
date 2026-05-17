-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 02:50 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `glh`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `AccountID` varchar(20) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `LoyaltyPoints` int(11) NOT NULL,
  `AccountType` varchar(8) NOT NULL,
  `ProducerName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `AccountID`, `FirstName`, `LastName`, `Email`, `Password`, `LoyaltyPoints`, `AccountType`, `ProducerName`) VALUES
(3, '25367504337220450034', 'John', 'Doe', 'johndoe@example.com', '$2y$10$Tg.321zzloUujsbv8oNSHOt35dNRYoAB6IyiRxORrRfVRQ1/LGN8e', 3, 'Customer', ''),
(6, '28603343031322417530', '', '', 'redfarm@example.com', '$2y$10$AGvVv5iaAE6FiRGVqHZgqu3VCgsQ4MxCLglnvC9VKx3gEUrckImr6', 0, 'Producer', 'Red Farm'),
(7, '87822729461057685180', '', '', 'greenfarm@example.com', '$2y$10$y.dmhS85abbKoJpoGTI8AuSaCTIvRMRPyX0Tu/uinkKNOU1K8Flb.', 0, 'Producer', 'Green Farm'),
(8, '05122626020715503439', '', '', 'bluefarm@example.com', '$2y$10$o7UavPfgVlmbpx8QqbwXjuzFO5hjZoTnu.cqMu4vPWMrBqai707wu', 0, 'Producer', 'Blue Farm'),
(11, '63731657304194070098', 'admin', 'admin', 'admin@example.com', '$2y$10$V092ajPVjfP9rlZP8JHwKuVrSHF/0kUHrysDQ.7TFoFf9.95Li15e', 0, 'Admin', ''),
(12, '93293847501550125522', 'firstname', 'lastname', 'test@example.test', '$2y$10$JVtJ39ITK6Li1uU9nB2xBe2k2zugUEskOuoHLZsZNy3eDONhCl0/K', 25, 'Customer', '');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `AccountID` varchar(20) NOT NULL,
  `Date` date NOT NULL,
  `OrderType` varchar(10) NOT NULL,
  `Postcode` varchar(8) NOT NULL,
  `AddressLine1` varchar(100) NOT NULL,
  `Discounted` tinyint(1) NOT NULL,
  `Status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `AccountID`, `Date`, `OrderType`, `Postcode`, `AddressLine1`, `Discounted`, `Status`) VALUES
(1, '93293847501550125522', '2026-04-23', 'Collection', '', '', 0, 'Completed'),
(2, '25367504337220450034', '2026-04-23', 'Collection', '', '', 0, 'Cancelled'),
(3, '25367504337220450034', '2026-04-23', 'Delivery', 'LE1 2AB', '1 Party Street', 1, 'In Progress'),
(4, '25367504337220450034', '2026-04-25', 'Collection', '', '', 0, 'In Progress'),
(5, '25367504337220450034', '2026-04-24', 'Collection', '', '', 0, 'In Progress');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `OrderItemID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `NameWhenBought` varchar(50) NOT NULL,
  `PriceWhenBought` decimal(11,2) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `ProducerName` varchar(50) NOT NULL,
  `Status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`OrderItemID`, `OrderID`, `ProductID`, `NameWhenBought`, `PriceWhenBought`, `Quantity`, `ProducerName`, `Status`) VALUES
(1, 1, 9, 'Corn', '1.00', 5, 'Blue Farm', 'Completed'),
(2, 2, 9, 'Corn', '1.00', 12, 'Blue Farm', 'Cancelled'),
(3, 3, 2, 'Semi-skimmed Milk', '2.00', 2, 'Red Farm', 'In Progress'),
(4, 3, 4, 'Tomato', '0.39', 3, 'Red Farm', 'In Progress'),
(5, 4, 1, 'Apple Juice', '1.50', 1, 'Red Farm', 'In Progress'),
(6, 4, 6, 'Brown Bread', '1.50', 2, 'Green Farm', 'In Progress'),
(7, 5, 10, 'Tomato Spread', '3.50', 1, 'Blue Farm', 'In Progress');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Price` decimal(11,2) NOT NULL,
  `StockLevel` int(11) NOT NULL,
  `ProducerName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductID`, `Name`, `Price`, `StockLevel`, `ProducerName`) VALUES
(1, 'Apple Juice', '1.50', 46, 'Red Farm'),
(2, 'Semi-skimmed Milk', '2.00', 35, 'Red Farm'),
(3, 'White Bread', '2.00', 0, 'Red Farm'),
(4, 'Tomato', '0.39', 43, 'Red Farm'),
(5, 'Apple', '0.49', 71, 'Green Farm'),
(6, 'Brown Bread', '1.50', 60, 'Green Farm'),
(7, 'Cabbage', '0.79', 42, 'Green Farm'),
(8, 'Potato', '0.30', 42, 'Green Farm'),
(9, 'Corn', '1.00', 22, 'Blue Farm'),
(10, 'Tomato Spread', '3.50', 21, 'Blue Farm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `AccountID` (`AccountID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `AccountID` (`AccountID`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`OrderItemID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ProductID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `OrderItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`AccountID`) REFERENCES `accounts` (`AccountID`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`),
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
