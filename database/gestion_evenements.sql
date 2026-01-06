-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3317
-- Généré le : lun. 07 juil. 2025 à 10:34
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_evenements`
--

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `lieu` varchar(100) NOT NULL,
  `date_event` date NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `nom`, `lieu`, `date_event`, `description`, `image`) VALUES
(1, 'CASA ART', 'CASABLANCA', '2026-01-12', 'Concert d\'ART à Casablanca', 'https://tse3.mm.bing.net/th/id/OIP.3VMJmdWtdgCaGVR_2_FIFgHaHa?cb=thvnext&rs=1&pid=ImgDetMain&o=7&rm=3'),
(2, 'MAWAZINE', 'RABAT', '2028-01-01', 'RABAT MAWAZINE', 'https://tse4.mm.bing.net/th/id/OIP.kDCmsdmujuewguYVYbeiOwHaDw?cb=thvnext&rs=1&pid=ImgDetMain&o=7&rm=3');

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions`
--

CREATE TABLE `inscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscriptions`
--

INSERT INTO `inscriptions` (`id`, `user_id`, `event_id`) VALUES
(5, 1, 2),
(3, 2, 2),
(1, 3, 1),
(2, 3, 2),
(4, 4, 1);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom_complet` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom_complet`, `email`, `username`, `mot_de_passe`, `photo`, `role`) VALUES
(1, 'adnane', 'adnane@gmail.com', 'adnane123', '$2y$10$NOjBwQ0hN7bwr4h6bDTBm.v2mAtS8tmFF21MOQMQrBGnV4L1jwx.S', 'https://ui-avatars.com/api/?name=adnane', 'user'),
(2, 'achraf', 'achraf@gmail.com', 'achraf123', '$2y$10$v.WIJ/1e/WbsfPNnKo3gsOzP6fPR8oZCMCYVFnQsfOOqO/cvnHIo6', 'https://ui-avatars.com/api/?name=achraf', 'user'),
(3, 'admin', 'admin@gmail.com', 'admin', '$2y$10$CSxKnBDjuq73AHxvNN8AH.Bc7ps/KPGAGRNH2tauBi.dd92BLIddW', 'https://ui-avatars.com/api/?name=admin', 'admin'),
(4, 'mariam', 'mariam@gmail.com', 'mariam123', '$2y$10$9TLky37T.i9zQQX1sc/vqejycIk/mz4vliFBl63DaFB1Wp261Vrqy', 'https://ui-avatars.com/api/?name=mariam', 'user');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`event_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom_complet` (`nom_complet`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD CONSTRAINT `inscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscriptions_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
