-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2025. Máj 18. 23:45
-- Kiszolgáló verziója: 10.4.32-MariaDB
-- PHP verzió: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `lumière`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(1000) NOT NULL,
  `password` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`) VALUES
(1, 'asd', '$2y$10$CPgl0fyP4yFLgLrgHdK05uwdDB/IKHfzvqL8hP6IdujU74qLgWY.K', 'szarkaerik19@gmail.com'),
(2, 'erik', '$2y$10$RWJBL9WQAyQNiBSkQrQeauOl7e3iC7zEhku5M3Baees.WTjmQxHSm', 'szarkaerik19@gmail.com'),
(3, 'erikd', '$2y$10$PQCgLNuSEaeYYoZNse0vmunuj0bsW65Vv4sXy6VvgxYv5CgdN9G.q', 'erikszarka31@gmail.com'),
(4, 'alma', '$2y$10$ymvpfGuqb5SfMKwD5gFbveZOlc9pmI19W1U1Fokz.cXeAPJJn.U6y', 'szarkaerik@gmail.com'),
(5, 'qwe123', '$2y$10$UWyF.l.sM7L.wbB2QVO.LuIygyInVj9zA8nnWFZs4JTYY3y3FbWEq', 'szarkaerik19@gmail.com'),
(6, 'eper', '$2y$10$YO5fQO8iQhahp9Jb/AU5FOI7PdzTD/EX1Az4LNnWT2vfEunJJXy4.', 'szarkaerik19@gmail.com'),
(7, '123', '$2y$10$D7DLmXIjcxp1QMu9ztYesuTSQZz/9RJpql.bnaTX0UQO8/cWZp2oa', 'szarkaerik19@gmail.com'),
(8, 'admin', '$2y$10$JNvb.m0R8zxrA30MK4lPI.W7W1vsBJ82hpep87Lm.4Vb49LmsTDO.', 'admin@gmail.com');

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
