-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 30, 2022 at 02:46 PM
-- Server version: 5.7.36
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

DROP TABLE IF EXISTS `book`;
CREATE TABLE IF NOT EXISTS `book` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `image`, `name`, `author`, `price`, `quantity`, `userID`) VALUES
(3, 'law.jpg', 'Principles of Criminal Law,', 'J.Burchell', 1050, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `communic`
--

DROP TABLE IF EXISTS `communic`;
CREATE TABLE IF NOT EXISTS `communic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `message` varchar(250) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `placedOn` varchar(25) NOT NULL,
  `totalPrice` int(11) NOT NULL,
  `totalBooks` varchar(255) NOT NULL,
  `userID` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `placedOn`, `totalPrice`, `totalBooks`, `userID`) VALUES
(1, 'Thato', '30-Jun-2022', 4300, ',Accounting (6) ,Logistics and supply chain management (1) ,Principles of Criminal Law, (1) ,Computer Networking (2) ', 2),
(2, 'Thato', '30-Jun-2022', 200, ',Accounting (1) ', 2);

-- --------------------------------------------------------

--
-- Table structure for table `sellingtextbooks`
--

DROP TABLE IF EXISTS `sellingtextbooks`;
CREATE TABLE IF NOT EXISTS `sellingtextbooks` (
  `bookID` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `publishedYear` varchar(255) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `bookCondition` varchar(255) NOT NULL,
  `bookDescription` varchar(255) NOT NULL,
  `bookImage` varchar(255) NOT NULL,
  PRIMARY KEY (`bookID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sellingtextbooks`
--

INSERT INTO `sellingtextbooks` (`bookID`, `title`, `author`, `publishedYear`, `price`, `bookCondition`, `bookDescription`, `bookImage`) VALUES
(5, 'Accounting', 'Man', '2005', '200', 'good', 'noice', 'accounting.jpg'),
(6, 'Principles of Criminal Law,', 'J.Burchell', '2017', '1050', 'poor', 'noice', 'law.jpg'),
(7, 'Logistics and supply chain management', 'S,Mbindi', '2020', '550', 'good', 'noice', 'logistics.jpg'),
(8, 'Computer Networking', 'J,F,Kurose', '2014', '750', 'decent', 'noice', 'networking.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(8) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `userID` varchar(10) NOT NULL,
  `password` varchar(500) NOT NULL,
  `userType` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `userID`, `password`, `userType`) VALUES
(1, 'Mmanchidi', '1010', '202cb962ac59075b964b07152d234b70', 'user'),
(2, 'Thato', 'St10130554', 'caf1a3dfb505ffed0d024130f58c5cfa', 'user'),
(3, 'Lawn', 'ad12345', '202cb962ac59075b964b07152d234b70', 'user'),
(4, '', 'AD123', '202cb962ac59075b964b07152d234b70', 'user'),
(5, 'pali', '54321', '01cfcd4f6b8770febfb40cb906715822', 'admin');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
