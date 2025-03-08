-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : sam. 08 mars 2025 à 13:48
-- Version du serveur : 8.0.41-0ubuntu0.22.04.1
-- Version de PHP : 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `voyage`
--

-- --------------------------------------------------------

--
-- Structure de la table `cities`
--

CREATE TABLE `cities` (
  `id` int NOT NULL,
  `name` char(70) NOT NULL,
  `country` char(50) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `cities`
--

INSERT INTO `cities` (`id`, `name`, `country`, `created`, `modified`) VALUES
(1, 'Paris', 'France', '2025-03-06 17:21:55', '2025-03-06 17:21:55'),
(6, 'Quimper', 'France', '2025-03-06 17:36:24', '2025-03-06 17:36:24'),
(7, 'Bordeaux', 'France', '2025-03-06 17:36:32', '2025-03-06 17:36:32'),
(8, 'New York', 'USA', '2025-03-06 17:36:41', '2025-03-06 17:36:41'),
(11, 'Miami', 'USA', '2025-03-07 08:16:45', '2025-03-07 08:16:45');

-- --------------------------------------------------------

--
-- Structure de la table `phinxlog`
--

CREATE TABLE `phinxlog` (
  `version` bigint NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `phinxlog`
--

INSERT INTO `phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20250306151848, 'CreateUsers', '2025-03-06 15:22:19', '2025-03-06 15:22:19', 0),
(20250306151941, 'CreateCities', '2025-03-06 15:22:19', '2025-03-06 15:22:19', 0),
(20250306152026, 'CreateTrips', '2025-03-06 15:22:19', '2025-03-06 15:22:19', 0),
(20250306152047, 'CreateTripsCities', '2025-03-06 15:22:19', '2025-03-06 15:22:19', 0),
(20250306175505, 'AddDurationToTrips', '2025-03-06 17:55:45', '2025-03-06 17:55:45', 0);

-- --------------------------------------------------------

--
-- Structure de la table `trips`
--

CREATE TABLE `trips` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` char(100) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  `duration` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `trips`
--

INSERT INTO `trips` (`id`, `user_id`, `title`, `created`, `modified`, `duration`) VALUES
(1, 1, 'Voyage aux USA', '2025-03-06 17:37:14', '2025-03-08 13:25:31', NULL),
(3, 2, 'Voyage en France', '2025-03-08 12:19:50', '2025-03-08 12:19:50', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `trips_cities`
--

CREATE TABLE `trips_cities` (
  `id` int NOT NULL,
  `city_id` int NOT NULL,
  `trip_id` int NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `trips_cities`
--

INSERT INTO `trips_cities` (`id`, `city_id`, `trip_id`, `created`, `modified`) VALUES
(1, 8, 1, '2025-03-06 17:37:14', '2025-03-06 17:37:14'),
(6, 1, 3, '2025-03-08 12:19:50', '2025-03-08 12:19:50'),
(7, 6, 3, '2025-03-08 12:19:50', '2025-03-08 12:19:50');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` char(50) NOT NULL,
  `password` char(128) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created`, `modified`) VALUES
(1, 'M@rie', '$2y$10$ZTg5DN/jnvC5NgeA6loTbOX/cySF2qTPxbuPFrpipaxrB7nZWB7ZW', '2025-03-06 15:43:39', '2025-03-06 15:43:39'),
(2, 'Toto', '$2y$10$Y6zEqFaFS7xno7kNIWgl4eMGZzUW.4yK9Gq6cF00G5hC/azP8DQyC', '2025-03-08 11:10:26', '2025-03-08 11:10:26');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

--
-- Index pour la table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `trips_cities`
--
ALTER TABLE `trips_cities`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `trips_cities`
--
ALTER TABLE `trips_cities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
