-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2016 at 07:15 PM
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
-- Table structure for table `parentinfo`
--

CREATE TABLE `parentinfo` (
  `id` int(11) NOT NULL,
  `regNo` text,
  `parImage` text NOT NULL,
  `fatherName` text,
  `gurdianName` text,
  `gender` text,
  `occup` text,
  `desig` text,
  `organization` text,
  `nic` text,
  `school` text,
  `class` text,
  `section` text,
  `stuName` text,
  `stuRegNo` text,
  `phone` text,
  `mobNo` text,
  `email` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `parentinfo`
--

INSERT INTO `parentinfo` (`id`, `regNo`, `parImage`, `fatherName`, `gurdianName`, `gender`, `occup`, `desig`, `organization`, `nic`, `school`, `class`, `section`, `stuName`, `stuRegNo`, `phone`, `mobNo`, `email`) VALUES
(1, 'pr-asdf', '338043904-img_20160628_004000.jpg', 'sfhas dklf', 'sldkf asjkdfh', 'Male', 'sdf asdd', 'sdf asdf', 'sdfg asd', '3452346', 'A-levels', 'A2', 's5', 'kashifkk', '123kk', '021-34477997=>021-77446662', '0367-7479956', 'faizan@gmail.com'),
(2, 'asdf2345', '1121268921-13312900_247345008963139_5838755993032486669_n.jpg', 'asadfa', 'sdfasdf', 'Male', 'asdfasdf', 'asdfasdf', 'asdfasd', 'f234asdf', 'A-levels', 'A2', 's5', 'kashifkk', '123kk', '021-31144779', '0355-4477999', 'kashif@gmail.com'),
(3, 'pr-asdf', '', 'sfhas dklf', 'sldkf asjkdfh', 'Male', 'sdf asd', 'sdf asdf', 'sdfg asd', '3452346', 'A-levels', 'A2', 's5', 'kashifkk', '123kk', '021-34477997=>021-7744666', '0367-7479956', 'faizan@gmail.com'),
(4, 'pt-567', '', 'f asdjkfh', 'klsdfjgasdkl', 'Male', 'dsah dl', 'lsdkfj asklj', 'dflkjg asdkl', '4565', 'Pre-Junior', '2', 'N', 'danish''s', '1237', '021-33379874', '0314-7777444', 'kksdfgasdf@yahoo.com');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `title` text,
  `message` text,
  `post_date` text,
  `post_time` text,
  `post_status` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`id`, `title`, `message`, `post_date`, `post_time`, `post_status`) VALUES
(5, 'latest post', '<p>hi,&nbsp;</p>\r\n\r\n<p>This is latest post for mu own</p>\r\n\r\n<p>asdf</p>\r\n', '21-07-2016', '06:07:55 pm', 'Publish'),
(7, 'This is new POST', '<p>sdf</p><p>Â asd</p><p>f a</p><p>sdf</p><p>asd</p><p>fas</p><p>Â df</p><p>as d</p><p>fas</p><p>df</p>', '21-07-2016', '10:34:40 pm', 'Draft'),
(8, 'Current', '<p>This is aslkf aslfhÂ </p><p>asdf lasdhf</p>', '21-07-2016', '06:08:02 pm', 'Publish');

-- --------------------------------------------------------

--
-- Table structure for table `stuattendance`
--

CREATE TABLE `stuattendance` (
  `id` int(11) NOT NULL,
  `stuRegNo` text,
  `status` text,
  `stuRefId` text,
  `attDate` text,
  `attTime` text,
  `stuClass` text NOT NULL,
  `stuSection` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stuattendance`
--

INSERT INTO `stuattendance` (`id`, `stuRegNo`, `status`, `stuRefId`, `attDate`, `attTime`, `stuClass`, `stuSection`) VALUES
(12, '1237', 'Present', '3', '22-08-2016', '09:49:52 pm', '2', 'N'),
(13, '123kk', 'Absent', '8', '22-08-2016', '09:50:18 pm', 'A2', 's5');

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
(3, '556146314-logo_cuadrado.png', '1237', 'danish''s', 'fazal', 'Male', '2', 'N', 'asdfasdf', 'Pre-Junior', 'kashif=>asd fasdf=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-1133457=>1111-1111111=>'),
(5, '', '112233', 'Kashifss', 'Fazal', 'Female', 'A2', 'c4', 'no sib', 'Pre-Senior', 'Danish=>Siddiq=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-2048416=>0133-7478897=>'),
(6, '1251648753-ionic.png', '123456789', 'kk', 'ff', 'Male', '2', 'W', 'afsasd', 'Prep', 'Danish=>Iqbal=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-2048416=>'),
(7, '497019576-cordova.png', '123', 'asdf asdf', 'f asdfdas', 'Female', '3', 'N', 'asd fasd', 'Junior', 'as dfasdf=>', 'kashif@gmail.com=>', '0315-1133457=>'),
(8, '261286649-php.png', '123kk', 'kashifkk', 'fazalkk', 'Female', 'A2', 's5', 'nonekk', 'A-levels', 'kashifkk=>', 'kashif@gmail.com=>danish@gmail.com=>asdf@yahoo.com=>', '0315-1133411=>0316-1122311=>1111-1111111=>'),
(9, '1406281297-wordpress-logo.png', '123', 'Naila', 'Baber', 'Female', '8', 'O', 'none', 'Prep', 'kashif=>Danish=>', 'kashif@gmail.com=>danish@gmail.com=>', '0315-1133457=>0315-2048416=>'),
(10, '', '234', 'asdf asdf', 'asd fasd', 'Male', '7', 'E', 'asd fasdf', 'Prep', 'kashif=>', 'danish@gmail.com=>', '0315-2048416=>'),
(11, '', 'sf asd', 'asdf asdf', 'asdf', 'Female', 'A2', 'c2', 'sa f', 'A-levels', '=>', 'kashif@gmail.com=>', '0315-1133457=>'),
(12, '', 'sdf as', 'asdf as', '234', 'Female', '10', 'E', '', 'Senior', '=>', 'danish@gmail.com=>', '0315-1133457=>'),
(13, '', 'asdf', 'sdf s', 'sdf sa', 'Female', '10', 'E', 'as df', 'Senior', '=>', 'danish@gmail.com=>', '0315-1133457=>'),
(14, '', 'asdf a', 'asdf', 'asdf', 'Female', '4', 'N', 'asf a', 'Junior', '=>', 'kashif@gmail.com=>', '0315-2048416=>'),
(15, '', 'afasd', 'asd f', 'asd fa', 'Female', '4', 'E', 'asdf', 'Junior', '=>', 'kashif@gmail.com=>', '0315-2048416=>'),
(16, '', 'asdf', 'asdfas', 'asdfasd', 'Male', '7', 'N', 'asdf', 'Prep', 'kashif=>', 'kashif@gmail.com=>', '0315-1133457=>');

-- --------------------------------------------------------

--
-- Table structure for table `teacheratten`
--

CREATE TABLE `teacheratten` (
  `id` int(11) NOT NULL,
  `teaRegNo` text,
  `status` text,
  `teaRefId` text,
  `attDate` text,
  `attTime` text,
  `teaSchool` text,
  `teaInTime` text,
  `teaOutTime` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacheratten`
--

INSERT INTO `teacheratten` (`id`, `teaRegNo`, `status`, `teaRefId`, `attDate`, `attTime`, `teaSchool`, `teaInTime`, `teaOutTime`) VALUES
(13, '123456', 'Present', '10', '08-08-2016', '12:51:33 am', 'A-levels', '03:12', '19:06'),
(14, 's123456', 'Present', '11', '08-08-2016', '12:51:33 am', 'A-levels', '06:07', '20:09'),
(15, 'sadf', 'Present', '14', '08-08-2016', '12:51:33 am', 'A-levels', '08:07', '12:09'),
(16, 'asdf', 'Present', '13', '21-08-2016', '10:32:34 pm', 'Junior', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `teacherinfo`
--

CREATE TABLE `teacherinfo` (
  `id` int(11) NOT NULL,
  `teaImage` text,
  `empNo` text,
  `tname` text,
  `tfname` text,
  `role` text,
  `nic` text,
  `dateOfBirth` text NOT NULL,
  `school` text,
  `class` text,
  `section` text,
  `subject` text,
  `perAddress` text,
  `curAddress` text,
  `emails` text,
  `phoneNos` text,
  `mobNos` text,
  `lastDegLevel` text,
  `lastDegTitle` text,
  `majorSub` text,
  `endIns` text,
  `year` text,
  `resultIn` text,
  `gpaOutIn` text,
  `gpa_4` text,
  `gpa_5` text,
  `grade` text,
  `percent` text,
  `empName` text,
  `design` text,
  `joinDate` text,
  `leavDate` text,
  `reasontoLeave` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `teacherinfo`
--

INSERT INTO `teacherinfo` (`id`, `teaImage`, `empNo`, `tname`, `tfname`, `role`, `nic`, `dateOfBirth`, `school`, `class`, `section`, `subject`, `perAddress`, `curAddress`, `emails`, `phoneNos`, `mobNos`, `lastDegLevel`, `lastDegTitle`, `majorSub`, `endIns`, `year`, `resultIn`, `gpaOutIn`, `gpa_4`, `gpa_5`, `grade`, `percent`, `empName`, `design`, `joinDate`, `leavDate`, `reasontoLeave`) VALUES
(10, '962422253-13312900_247345008963139_5838755993032486669_n.jpg', '123456', 'Kashif', 'Fazal', 'Subject Head + Class Teacher', '42313-4754536-1', '12-11-2017', ' => A-levels => A-levels', ' => A2 => A1', ' => ["c1","c3","c4","s2"] => ["c1","c3","c2","c4"]', ' => A2-Englsih => A1-Science', 'Moosalane Karachi', 'Kharadar, Karachi', ' => kashif@gmail.com => danish@gmail.com', ' => 021-44779872 => 021-44779833', ' => 0315-1133457 => 0315-2048416', ' => Bachelors (4 -year college) => High-School (Matric, A-Levels, GCSE)', ' => DIT => B-Com', ' => Programming => Accounts', ' => KMAIIT => Excellence', ' => 1993 => 2016', ' => GPA => Percentage', ' => 5 => ', ' =>  => ', ' => 1.2 => ', ' =>  => ', ' =>  => 99', ' => Saleem => Rizwan', ' => Announc => GST', ' => 12-07-2016 => 25-10-2016', ' => 05-07-2016 => 15-12-2016', ' => Pata ni => i don''t know'),
(11, '291387533-bootstrap.png', 's123456', 'kashif', 'fazal', 'Subject Head', '47879-7799754-1', '18-07-2016', ' => Prep => A-levels => Prep', ' => 8 => A2 => 8', ' => ["C","O"] => ["c1"] => ["E","N"]', ' => Urdu => A2-Englsih => Mathematics', 'moosalane', 'karachi', ' => kashif@gmail.com => danish@gmail.com', ' => 021-44779872 => 021-37799888', ' => 0315-1133457 => 0315-2048416', ' => Masters (Post Graduate)', ' => DIT', ' => Programming', ' => KMAIIT', ' => 1978', ' => Percentage', ' => ', ' => ', ' => ', ' => ', ' => 42', ' => Saleem--ee', ' => Announc', ' => 27-07-2016', ' => 27-09-2016', ' => asklfj asjklf df sdf f'),
(12, '1276761491-java.png', '123456789', 'danish', 'fazal', 'Subject Teacher', '12345-4456977-2', '18-07-2016', ' => Prep', ' => 8', ' => ["E","O"]', ' => Urdu', 'as fasd', 'f asdf', ' => yaseen@gmail.com', ' => 021-37799888', ' => 0311-4477897', ' => Bachelors (4 -year college)', ' => sd ff', ' => as df', ' => as df', ' => 1979', ' => Grade', ' => ', ' => ', ' => ', ' => B+', ' => ', ' => s dfsd', ' => asdf', ' => 11-07-2016', ' => 17-07-2016', ' => s adf'),
(13, '', 'asdf', 'asdf', 'asdf', 'Class Teacher', '234234234344343', '08-08-2016', ' => Junior', ' => 5', ' => ["E","O"]', ' => Arts', 'asdf asd', 'fasdf', ' => kashif@gmail.com', ' => 021-44779872', ' => 0315-2048416', ' => Intermediate ( 2-year college)', ' => asdf', ' => asdf', ' => asdf', ' => 1977', ' => Grade', ' => ', ' => ', ' => ', ' => A', ' => ', ' => asdf as', ' => dfas df', ' => 09-08-2016', ' => 16-08-2016', ' => as dfasdf'),
(14, '', 'sadf', 'asdfa', 'asdfasdf', 'Subject Head + Class Teacher', '42313-4754536-1', '30-08-2016', ' => A-levels', ' => A1', ' => ["c4","c3"]', ' => A1-Englsih', 'asdf asdf', ' asdf asdf', ' => danish@gmail.com', ' => 021-44779872', ' => 0315-2048416', ' => Intermediate ( 2-year college)', ' => sfd asdf', ' => as dfasdf', ' => as dfasd', ' => 1980', ' => Grade', ' => ', ' => ', ' => ', ' => B', ' => ', ' => asdf asd', ' => as dfasdf ', ' => 09-08-2016', ' => 17-08-2016', ' => as fasdf asdf asd');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstName` text,
  `latName` text,
  `username` text,
  `password` text,
  `registerDate` text,
  `role` text,
  `user_img` text NOT NULL,
  `varcode` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `latName`, `username`, `password`, `registerDate`, `role`, `user_img`, `varcode`) VALUES
(1, 'Kashif-e', 'Fazal-e', 'kashif@gmail.com', '123456', '21-07-2016', 'Administrator', '1392563894-13312900_247345008963139_5838755993032486669_n.jpg', 'efda51bbb22405682c5c060bcf77bd63'),
(3, 'faizan', 'fazal', 'faiza@gmail.com', '123456', '20-07-2016', 'Student', '', NULL),
(6, 'harris', 'hassan', 'haris@gmail.com', '123456', '20-07-2016', 'Student', '', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `parentinfo`
--
ALTER TABLE `parentinfo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stuattendance`
--
ALTER TABLE `stuattendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentinfo`
--
ALTER TABLE `studentinfo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacheratten`
--
ALTER TABLE `teacheratten`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacherinfo`
--
ALTER TABLE `teacherinfo`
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
-- AUTO_INCREMENT for table `parentinfo`
--
ALTER TABLE `parentinfo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `stuattendance`
--
ALTER TABLE `stuattendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
--
-- AUTO_INCREMENT for table `studentinfo`
--
ALTER TABLE `studentinfo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `teacheratten`
--
ALTER TABLE `teacheratten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `teacherinfo`
--
ALTER TABLE `teacherinfo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
