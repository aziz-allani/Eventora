-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 10 mai 2022 à 20:10
-- Version du serveur : 10.4.22-MariaDB
-- Version de PHP : 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `equipement`
--

-- --------------------------------------------------------

--
-- Structure de la table `locationtab`
--

CREATE TABLE `locationtab` (
  `numlocation` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `start` date NOT NULL,
  `end` varchar(40) NOT NULL,
  `descrp` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `locationtab`
--

INSERT INTO `locationtab` (`numlocation`, `title`, `start`, `end`, `descrp`) VALUES
(1, 'sdfg', '2022-05-01', '2022-05-01', 'zedrft'),
(2, 'edrhjk', '2022-05-01', '2022-05-01', 'qsdrgyu');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `locationtab`
--
ALTER TABLE `locationtab`
  ADD PRIMARY KEY (`numlocation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `locationtab`
--
ALTER TABLE `locationtab`
  MODIFY `numlocation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
