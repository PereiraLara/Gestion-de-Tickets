-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 14, 2026 at 08:05 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pereilar`
--

-- --------------------------------------------------------

--
-- Table structure for table `fonctions`
--

DROP TABLE IF EXISTS `fonctions`;
CREATE TABLE IF NOT EXISTS `fonctions` (
  `Pk` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Descr` varchar(100) NOT NULL,
  `Niveau` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`Pk`),
  UNIQUE KEY `Pk` (`Pk`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fonctions`
--

INSERT INTO `fonctions` (`Pk`, `Descr`, `Niveau`) VALUES
(1, 'Réseau', 1),
(2, 'Hardware', 2),
(3, 'Développement', 3),
(4, 'Support utilisateur', 1),
(5, 'Administration BD', 4);

-- --------------------------------------------------------

--
-- Table structure for table `job`
--

DROP TABLE IF EXISTS `job`;
CREATE TABLE IF NOT EXISTS `job` (
  `Pk` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Fk_Projet` bigint UNSIGNED NOT NULL,
  `Parent` bigint UNSIGNED DEFAULT NULL,
  `Titre` varchar(100) NOT NULL,
  `Descr` varchar(255) DEFAULT NULL,
  `Statut` varchar(30) NOT NULL DEFAULT 'ouvert',
  `Prior` int NOT NULL DEFAULT '1',
  `Dstart` date NOT NULL,
  `Dech` date NOT NULL,
  `DClot` date DEFAULT NULL,
  PRIMARY KEY (`Pk`),
  UNIQUE KEY `Pk` (`Pk`),
  KEY `fk_job_projet` (`Fk_Projet`),
  KEY `fk_job_parent` (`Parent`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `job`
--

INSERT INTO `job` (`Pk`, `Fk_Projet`, `Parent`, `Titre`, `Descr`, `Statut`, `Prior`, `Dstart`, `Dech`, `DClot`) VALUES
(1, 1, NULL, 'Analyse besoins', 'Recueil des besoins fonctionnels', 'resolu', 2, '2026-01-15', '2026-01-30', '2026-01-28'),
(2, 1, 1, 'Maquettes UI', 'Création des maquettes graphiques', 'resolu', 2, '2026-02-01', '2026-02-20', '2026-02-18'),
(3, 1, 1, 'Développement back-office', 'Mise en place de la partie admin', 'ouvert', 3, '2026-02-21', '2026-04-30', NULL),
(4, 2, NULL, 'Audit réseau', 'Audit de l existant', 'resolu', 1, '2026-03-01', '2026-03-15', '2026-03-14'),
(5, 2, 4, 'Remplacement switchs', 'Remplacement des switchs étage 1', 'ouvert', 3, '2026-03-16', '2026-05-31', NULL),
(6, 3, NULL, 'Inventaire postes', 'Inventaire du matériel existant', 'ouvert', 1, '2026-02-01', '2026-03-01', NULL),
(7, 3, NULL, 'Remplacement écrans', 'Remplacement écrans service compta', 'en_attente', 2, '2026-04-01', '2026-05-15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projet`
--

DROP TABLE IF EXISTS `projet`;
CREATE TABLE IF NOT EXISTS `projet` (
  `Pk` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Ident` varchar(50) NOT NULL,
  `Descr` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Dstart` date NOT NULL,
  `DClotEst` date NOT NULL,
  `Budget` decimal(10,2) NOT NULL,
  PRIMARY KEY (`Pk`),
  UNIQUE KEY `Pk` (`Pk`),
  UNIQUE KEY `Ident` (`Ident`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `projet`
--

INSERT INTO `projet` (`Pk`, `Ident`, `Descr`, `Dstart`, `DClotEst`, `Budget`) VALUES
(1, 'Refonte site', 'Refonte du site institutionnel', '2026-01-15', '2026-12-31', 25000.00),
(2, 'Migration réseau', 'Migration de l infrastructure réseau', '2026-03-01', '2026-09-30', 18000.50),
(3, 'Parc informatique', 'Renouvellement du parc informatique', '2026-02-01', '2026-06-30', 9500.00);

-- --------------------------------------------------------

--
-- Table structure for table `tech`
--

DROP TABLE IF EXISTS `tech`;
CREATE TABLE IF NOT EXISTS `tech` (
  `Pk` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Nom` varchar(50) NOT NULL,
  `Pren` varchar(50) NOT NULL,
  `Email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Actif` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`Pk`),
  UNIQUE KEY `Pk` (`Pk`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tech`
--

INSERT INTO `tech` (`Pk`, `Nom`, `Pren`, `Email`, `Actif`) VALUES
(1, 'Martin', 'Sophie', 'sophie.martin@pereilar.be', 1),
(2, 'Bernard', 'Lucas', 'lucas.bernard@pereilar.be', 1),
(3, 'Lefevre', 'Camille', 'camille.lefevre@pereilar.be', 1),
(4, 'Moreau', 'Antoine', 'antoine.moreau@pereilar.be', 1),
(5, 'Dubois', 'Julie', 'julie.dubois@pereilar.be', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tech_fonctions`
--

DROP TABLE IF EXISTS `tech_fonctions`;
CREATE TABLE IF NOT EXISTS `tech_fonctions` (
  `Fk_Tech` bigint UNSIGNED NOT NULL,
  `Fk_Fonction` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`Fk_Tech`,`Fk_Fonction`),
  KEY `fk_tf_fonction` (`Fk_Fonction`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tech_fonctions`
--

INSERT INTO `tech_fonctions` (`Fk_Tech`, `Fk_Fonction`) VALUES
(1, 1),
(1, 4),
(2, 1),
(2, 2),
(3, 3),
(3, 5),
(5, 3),
(5, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tech_job`
--

DROP TABLE IF EXISTS `tech_job`;
CREATE TABLE IF NOT EXISTS `tech_job` (
  `Fk_Tech` bigint UNSIGNED NOT NULL,
  `Fk_Job` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`Fk_Tech`,`Fk_Job`),
  KEY `fk_tj_job` (`Fk_Job`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tech_job`
--

INSERT INTO `tech_job` (`Fk_Tech`, `Fk_Job`) VALUES
(1, 4),
(1, 5),
(2, 5),
(2, 6),
(2, 7),
(3, 1),
(3, 2),
(3, 3),
(4, 6),
(5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `Pk` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Login` varchar(50) NOT NULL,
  `Pswd` varbinary(255) NOT NULL,
  `Statut` varchar(20) NOT NULL DEFAULT 'admin',
  `Actif` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`Pk`),
  UNIQUE KEY `Pk` (`Pk`),
  UNIQUE KEY `Login` (`Login`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`Pk`, `Login`, `Pswd`, `Statut`, `Actif`) VALUES
(1, 'admin', 0x3072c3d82a6225b54722e2f74e6d74bf, 'admin', 1),
(2, 'jdupont', 0x1734766462b6adc9306a46daa531bc4b, 'user', 1),
(3, 'mleblanc', 0x1734766462b6adc9306a46daa531bc4b, 'user', 1),
(4, 'inactive', 0x1734766462b6adc9306a46daa531bc4b, 'user', 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
