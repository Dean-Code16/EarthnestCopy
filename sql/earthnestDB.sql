-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 14, 2026 at 12:12 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `earthnest`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `name` varchar(30) NOT NULL,
  `email` varchar(20) NOT NULL,
  `subject` varchar(10) NOT NULL,
  `message` varchar(500) NOT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`name`, `email`, `subject`, `message`) VALUES
('Hannah Cooper', 'hannah.c@yahoo.com', 'Website su', 'The site is easy to navigate, but it would be great to have a filter option for size or colour. Loving the collection so far.'),
('Daniel Reyes', 'dan.rey@gmail.com', ' Quick que', 'Hi, I’m interested in the wooden sculpture collection. Are the materials sustainably sourced? I love the designs and want to make sure they’re eco?friendly.'),
('Sarah Mitchell', 'sarah.mitch@example.', ' Beautiful', 'I saw one of your wall art pieces last week and it looks stunning. The colours are even richer in person. Thank you for the amazing work.'),
('Lucas Train', 'lucas.t@gmail.com', 'Materials ', ' I’m curious about the materials you used for the sculpture series. Are they hand?crafted or digitally modelled?'),
('Noah Wills', 'noah.w@example.com', 'Feedback f', 'Everything looks great, but maybe add a short description under each artwork explaining the inspiration behind it.');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `productID` int NOT NULL AUTO_INCREMENT,
  `decorName` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `category` varchar(20) NOT NULL,
  `photo` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `alt` varchar(50) NOT NULL,
  PRIMARY KEY (`productID`)
) ENGINE=MyISAM AUTO_INCREMENT=68 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`productID`, `decorName`, `category`, `photo`, `alt`) VALUES
(62, 'Marshland landscape', 'wall', 'Images/uploads/1781338010_Marshland.png', 'Marshland serenity in layered textures'),
(63, 'Serene landcsape', 'wall', 'Images/uploads/1781338058_Serene.png', 'Serene canopy under soft skies'),
(56, 'Sculptural harmony', 'sculpture', 'Images/uploads/1781336126_imgsc6.png', 'Sculptural Harmony'),
(55, 'Wood and Stone', 'sculpture', 'Images/uploads/1781336047_imgsc5.png', 'Organic wood and stone sculpture'),
(54, 'Metal Sculpture', 'sculpture', 'Images/uploads/1781335928_imgsc3.png', 'Modern abstract sculpture with natural elements'),
(52, 'sculture test ', 'sculpture', 'Images/uploads/1781335772_imgsc1.png', 'sculture test'),
(53, 'Teardrop Sculpture', 'sculpture', 'Images/uploads/1781335895_imgsc2.png', 'Elegant abstract sculpture with natural elements'),
(61, 'Botanical Sun', 'wall', 'Images/uploads/1781337978_landscape.png', 'Botanical sun and hills'),
(60, 'Plant Painting', 'wall', 'Images/uploads/1781417760_Eco growth and sustainability in design.png', 'a single plan with abstract shapes in the back');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
