-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 25 sep. 2025 à 17:35
-- Version du serveur : 8.3.0
-- Version de PHP : 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mon_projet`
--

-- --------------------------------------------------------

--
-- Structure de la table `files`
--

DROP TABLE IF EXISTS `files`;
CREATE TABLE IF NOT EXISTS `files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `filename` varchar(255) NOT NULL,
  `filepath` varchar(255) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `files`
--

INSERT INTO `files` (`id`, `user_id`, `filename`, `filepath`, `uploaded_at`) VALUES
(1, 4, 'programmation', '../uploads/fc2b822883d319f4326d1a803c78a6d1.pdf', '2025-09-25 12:41:19'),
(2, 5, 'MODULES_RESUME.pdf', '../uploads/MODULES_RESUME.pdf', '2025-09-25 14:43:03'),
(3, 5, 'contrat didactique dès la rentrée scolaire.pdf', '../uploads/contrat didactique dès la rentrée scolaire.pdf', '2025-09-25 14:46:38'),
(5, 6, 'cryptolocker.jpg', '../uploads/cryptolocker.jpg', '2025-09-25 15:12:06');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'Victoire', 'vic@gmail.com', '$2y$10$lKX4YrEitT6GGzNjqHqG8.h75thZKOUi7E.Aa8xQp8rGL5NdQerce', '2025-09-25 12:04:50'),
(2, 'duke', 'nawaafbahtraore@gmail.com', '$2y$10$enB.X5LxSkY86BNaQnNoXe67J2vgLve7caTet2mXsslGd9SAPnnZe', '2025-09-25 12:07:51'),
(3, 'naf', 'duke@gmail.com', '$2y$10$L1SnO6rBScoAaURa8F9zdusWGfQSzqb0O/hpaot0mmlbGDGN4JEy6', '2025-09-25 12:36:45'),
(4, 'bro', 'bro@gmail.com', '$2y$10$AW/AtBt38rccu/ouQuhd2uKn6n8E8uVbtEDtIih/xORAQ6.4V0aS6', '2025-09-25 12:37:48'),
(5, 'Nawaaf BAH-TRAORE', 'naf@gmail.com', '$2y$10$iAMo492VaDFcjgmbxCcAsu9pTtRKIHvsFXCg5FN5PoGpKsJU.JrzG', '2025-09-25 14:12:25'),
(6, 'william EGBOHOU', 'william@gmail.com', '$2y$10$pXnPLBGs4qcTmbXWLOwXuOMuO6YoXAi6Hc496R.lsg6T.nMBuwWwe', '2025-09-25 15:11:01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
