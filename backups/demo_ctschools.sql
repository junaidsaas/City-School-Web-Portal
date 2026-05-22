-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2016 at 03:30 AM
-- Server version: 10.1.9-MariaDB
-- PHP Version: 5.6.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ctschools`
--

-- --------------------------------------------------------

--
-- Table structure for table `studentinfo`
--

CREATE TABLE `studentinfo` (
  `id` int(11) NOT NULL,
  `stuImage` text,
  `regNo` text,
  `name` text,
  `fname` text,
  `gender` text,
  `class` text,
  `section` text,
  `classSecSib` text,
  `school` text,
  `nameOfSibPAF` text,
  `emails` text,
  `mobileNos` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `studentinfo`
--

INSERT INTO `studentinfo` (`id`, `stuImage`, `regNo`, `name`, `fname`, `gender`, `class`, `section`, `classSecSib`, `school`, `nameOfSibPAF`, `emails`, `mobileNos`) VALUES
(3, '1214624665-img_20160628_003910.jpg', '1237', 'danish''s', 'fazal', 'Male', '2', 'N', 'asdfasdf', 'Pre Junior', 'kashif=>asd fasdf=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-1133457=>1111-1111111=>'),
(5, '', '112233', 'Kashifss', 'Fazal', 'Female', '4', 'W', 'no sib', 'Junior', 'Danish=>Siddiq=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-2048416=>0133-7478897=>'),
(6, '', 'Fazal', '', '', '', '', '', '', '', 'Danish=>Siddiq=>Iqbal=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-2048416=>'),
(7, '', 'sadf', 'asdf asdf', 'f asdfdas', 'Female', '3', 'N', 'asd fasd', 'Junior', 'as dfasdf=>=>', 'kashif@gmail.com=>', '0315-1133457=>');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` text,
  `password` text,
  `registerDate` text,
  `varcode` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `registerDate`, `varcode`) VALUES
(1, 'kashif@gmail.com', '123456', '10-07-2015', '618559d29d6d7f4cdf7f6fd6c1aced8b'),
(2, 'danish', 'danishfazal99', '15-07-2016', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `studentinfo`
--
ALTER TABLE `studentinfo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `studentinfo`
--
ALTER TABLE `studentinfo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
