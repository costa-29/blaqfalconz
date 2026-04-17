-- THE BLAQ FALCONZ FULL DATABASE
-- Includes Admin management and Song Catalogue with release dates

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+03:00";

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
-- (Password: admin123)
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$7rLSvRlYzZDeGfFpX0.Xf.Z0s.YIuK1Xm7W/I/mG3uO9pQfH.iK4y');

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--
CREATE TABLE `songs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `artist_name` varchar(100) DEFAULT 'The Blaq Falconz',
  `price` int(11) NOT NULL,
  `audio_file` varchar(255) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `release_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
