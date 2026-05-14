-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 26 juin 2025 à 03:15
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
-- Base de données : `ensa_emplois_stages`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `email`, `mot_de_passe`) VALUES
(3, 'admin@gmail.com', '$2y$10$2WyUaE8pL4UBSZvb84buI.0syIbEhpeeMP8bvGUAqs7moSvYuMttu');

-- --------------------------------------------------------

--
-- Structure de la table `forum_posts`
--

CREATE TABLE `forum_posts` (
  `id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `contenu` text NOT NULL,
  `auteur_id` int(11) NOT NULL,
  `categorie` enum('Stages','Emplois','Conseils','Divers') NOT NULL,
  `valide` tinyint(1) DEFAULT 0,
  `date_post` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `forum_posts`
--

INSERT INTO `forum_posts` (`id`, `titre`, `contenu`, `auteur_id`, `categorie`, `valide`, `date_post`) VALUES
(1, 'Test', 'text text text text text text text text text text text text text text text text text text text text text text text text text text text text text', 1, 'Stages', 0, '2025-04-18 01:24:40'),
(2, 'Conseils pour trouver un stage', 'Partagez vos astuces pour décrocher un bon stage.', 1, 'Conseils', 1, '2025-04-18 02:07:12'),
(3, 'Postulez à cette offre !', 'Je recommande vivement cette entreprise.', 3, 'Emplois', 1, '2025-04-18 02:07:12'),
(4, 'Problème avec l inscription', 'Quelqu un a-t-il eu un souci avec l inscription ?', 4, 'Divers', 0, '2025-04-18 02:07:12');

-- --------------------------------------------------------

--
-- Structure de la table `forum_reponses`
--

CREATE TABLE `forum_reponses` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `auteur_id` int(11) NOT NULL,
  `valide` tinyint(1) DEFAULT 0,
  `date_post` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `forum_reponses`
--

INSERT INTO `forum_reponses` (`id`, `post_id`, `contenu`, `auteur_id`, `valide`, `date_post`) VALUES
(1, 1, 'Moi j utilise LinkedIn pour les stages, ça aide beaucoup !', 4, 1, '2025-04-18 02:08:10'),
(2, 1, 'Essayez aussi les groupes Facebook, parfois on trouve de bons plans.', 3, 1, '2025-04-18 02:08:10'),
(3, 3, 'J ai eu le même souci, essaie de vider le cache du navigateur.', 1, 0, '2025-04-18 02:08:10');

-- --------------------------------------------------------

--
-- Structure de la table `offres`
--

CREATE TABLE `offres` (
  `id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `type_offre` enum('stage','emploi') NOT NULL,
  `auteur_id` int(11) NOT NULL,
  `valide` tinyint(1) DEFAULT 0,
  `date_post` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `offres`
--

INSERT INTO `offres` (`id`, `titre`, `description`, `type_offre`, `auteur_id`, `valide`, `date_post`) VALUES
(1, 'OCP', 'azerty', 'stage', 1, 1, '2025-04-17 20:55:21'),
(8, 'Stage en développement web', 'Stage de 3 mois pour un projet en PHP/JS.', 'stage', 1, 1, '2025-04-18 02:06:17'),
(9, 'Offre d emploi Java', 'Entreprise cherche un développeur Java expérimenté.', 'emploi', 3, 1, '2025-04-18 02:06:17'),
(10, 'Stage en data science', 'Stage de 6 mois dans l’analyse de données.', 'stage', 4, 0, '2025-04-18 02:06:17');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `type` enum('etudiant','laureat') NOT NULL,
  `justificatif` varchar(255) NOT NULL,
  `valide` tinyint(1) DEFAULT 0,
  `date_inscription` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `type`, `justificatif`, `valide`, `date_inscription`) VALUES
(1, 'Tadlaoui', 'Mohamed Soufiane', 'mohamedsoufiane.tadlaoui@usmba.ac.ma', '$2y$10$OYjAAu7wqMF7mTazBfTETOje3qjrJCGFMo.LLrGbvEd.pYG8KJ9uG', 'etudiant', 'justif_680119deb1368.png', 1, '2025-04-17 16:10:22'),
(3, 'Bennani', 'Sara', 'sara.bennani@example.com', 'hashedpassword1', 'etudiant', 'justificatif1.pdf', 1, '2025-04-18 02:03:21'),
(4, 'El Amrani', 'Youssef', 'youssef.elamrani@example.com', 'hashedpassword2', 'laureat', 'justificatif2.pdf', 1, '2025-04-18 02:03:21'),
(5, 'Tazi', 'Rania', 'rania.tazi@example.com', 'hashedpassword3', 'etudiant', 'justificatif3.pdf', 0, '2025-04-18 02:03:21'),
(6, 'Tadlaoui', 'Aymane', 'aymane@gmail.com', '$2y$10$lh4hZ73QywAxxh.8uRQft.Cn8Bh5CYZPh7lWI1RNgo7fVWCN/Gjn2', 'etudiant', 'justif_68042c78a914d.png', 1, '2025-04-20 00:06:32');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auteur_id` (`auteur_id`);

--
-- Index pour la table `forum_reponses`
--
ALTER TABLE `forum_reponses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `auteur_id` (`auteur_id`);

--
-- Index pour la table `offres`
--
ALTER TABLE `offres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auteur_id` (`auteur_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `forum_posts`
--
ALTER TABLE `forum_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `forum_reponses`
--
ALTER TABLE `forum_reponses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `offres`
--
ALTER TABLE `offres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD CONSTRAINT `forum_posts_ibfk_1` FOREIGN KEY (`auteur_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `forum_reponses`
--
ALTER TABLE `forum_reponses`
  ADD CONSTRAINT `forum_reponses_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `forum_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_reponses_ibfk_2` FOREIGN KEY (`auteur_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `offres`
--
ALTER TABLE `offres`
  ADD CONSTRAINT `offres_ibfk_1` FOREIGN KEY (`auteur_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
