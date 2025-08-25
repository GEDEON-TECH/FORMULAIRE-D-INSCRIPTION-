-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Client :  127.0.0.1
-- Généré le :  Lun 25 Août 2025 à 16:23
-- Version du serveur :  5.6.17
-- Version de PHP :  5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données :  `base`
--

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE IF NOT EXISTS `utilisateur` (
  `Id` int(255) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(50) NOT NULL,
  `Prenom` varchar(50) NOT NULL,
  `Anne_naissance` date NOT NULL,
  `Lieu_naissance` varchar(50) NOT NULL,
  `Contact` varchar(8) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=25 ;

--
-- Contenu de la table `utilisateur`
--

INSERT INTO `utilisateur` (`Id`, `Nom`, `Prenom`, `Anne_naissance`, `Lieu_naissance`, `Contact`) VALUES
(14, 'GEDEON', 'fvrfvrf', '2025-08-16', 'bobo', '67980962'),
(15, 'GEDEON', 'test', '2025-08-16', 'bobo', '67980962'),
(16, 'Ouédraogo', 'gedeon', '2003-10-27', 'bobo', '55316683'),
(17, 'Ouédraogo', 'gedeon', '2003-10-27', 'bobo', '55316683'),
(18, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962'),
(19, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962'),
(20, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962'),
(21, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962'),
(22, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962'),
(23, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962'),
(24, 'rabo', 'rachide', '2003-10-27', 'dedougou', '67980962');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
