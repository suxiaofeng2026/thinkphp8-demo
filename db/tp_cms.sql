-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： 127.0.0.1
-- 生成日期： 2025-04-11 09:33:51
-- 服务器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `tp_cms`
--

-- --------------------------------------------------------

--
-- 表的结构 `tp_admin`
--

CREATE TABLE `tp_admin` (
  `id` int(4) NOT NULL COMMENT '自增id',
  `admin` varchar(255) NOT NULL COMMENT '用户名',
  `passwords` varchar(255) NOT NULL COMMENT '密码',
  `userright` int(4) NOT NULL,
  `registername` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `loadnumber` int(4) NOT NULL DEFAULT 0,
  `loadtime` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_swedish_ci;

--
-- 转存表中的数据 `tp_admin`
--

INSERT INTO `tp_admin` (`id`, `admin`, `passwords`, `userright`, `registername`, `email`, `loadnumber`, `loadtime`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 2, 'admin', 'zzmlove2006@sina.com', 266, '2022-01-23 17:09:01');

-- --------------------------------------------------------

--
-- 表的结构 `tp_admincount`
--

CREATE TABLE `tp_admincount` (
  `id` int(4) NOT NULL,
  `name` varchar(255) NOT NULL,
  `loadtime` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_swedish_ci;

--
-- 转存表中的数据 `tp_admincount`
--

INSERT INTO `tp_admincount` (`id`, `name`, `loadtime`, `ip`) VALUES
(175, 'admin', '2022-01-13 18:58:07', '192.168.43.31'),
(176, 'admin', '2022-01-23 17:09:11', '::1');

-- --------------------------------------------------------

--
-- 表的结构 `tp_news`
--

CREATE TABLE `tp_news` (
  `id` int(4) NOT NULL COMMENT '自增id',
  `title` varchar(255) NOT NULL COMMENT '标题',
  `summary` varchar(255) NOT NULL COMMENT '简介',
  `releasetime` timestamp(4) NOT NULL DEFAULT current_timestamp(4),
  `content` text NOT NULL COMMENT '正文',
  `img` varchar(255) NOT NULL COMMENT '引导图',
  `fatherid` int(4) NOT NULL DEFAULT 0 COMMENT '信息所属'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_swedish_ci;

-- --------------------------------------------------------

--
-- 表的结构 `tp_newsclass`
--

CREATE TABLE `tp_newsclass` (
  `id` int(4) NOT NULL,
  `classname` varchar(200) NOT NULL,
  `fatherid` int(4) NOT NULL DEFAULT -1,
  `level` int(4) NOT NULL DEFAULT 50
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_swedish_ci;

--
-- 转储表的索引
--

--
-- 表的索引 `tp_admin`
--
ALTER TABLE `tp_admin`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `tp_admincount`
--
ALTER TABLE `tp_admincount`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `tp_news`
--
ALTER TABLE `tp_news`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `tp_newsclass`
--
ALTER TABLE `tp_newsclass`
  ADD PRIMARY KEY (`id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `tp_admin`
--
ALTER TABLE `tp_admin`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT COMMENT '自增id', AUTO_INCREMENT=2;

--
-- 使用表AUTO_INCREMENT `tp_admincount`
--
ALTER TABLE `tp_admincount`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- 使用表AUTO_INCREMENT `tp_news`
--
ALTER TABLE `tp_news`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT COMMENT '自增id';

--
-- 使用表AUTO_INCREMENT `tp_newsclass`
--
ALTER TABLE `tp_newsclass`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
