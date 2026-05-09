-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : sam. 09 mai 2026 à 12:46
-- Version du serveur : 10.4.24-MariaDB
-- Version de PHP : 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `utbm_parking_v2`
--

-- --------------------------------------------------------

--
-- Structure de la table `parking`
--

CREATE TABLE `parking` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `localisation` varchar(255) NOT NULL,
  `capacite` int(11) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `parking`
--

INSERT INTO `parking` (`id`, `nom`, `localisation`, `capacite`, `date_creation`) VALUES
(1, 'Parking Belfort', 'Campus Belfort', 120, '2026-05-04 09:58:11'),
(2, 'Parking Sevenans', 'Campus Sevenans', 180, '2026-05-04 09:58:11'),
(3, 'Parking Montbeliard', 'Campus Montbeliard', 90, '2026-05-04 09:58:11');

-- --------------------------------------------------------

--
-- Structure de la table `place`
--

CREATE TABLE `place` (
  `id` int(11) NOT NULL,
  `numero_place` varchar(50) NOT NULL,
  `type_place` enum('standard','personnel','visiteur','pmr','moto','electrique') NOT NULL DEFAULT 'standard',
  `etat_place` enum('libre','occupee','reservee','indisponible') NOT NULL DEFAULT 'libre',
  `parking_id` int(11) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `place`
--

INSERT INTO `place` (`id`, `numero_place`, `type_place`, `etat_place`, `parking_id`, `date_creation`) VALUES
(1, 'B001', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(2, 'B002', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(3, 'B003', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(4, 'B004', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(5, 'B005', 'visiteur', 'libre', 1, '2026-05-04 10:07:25'),
(6, 'B006', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(7, 'B007', 'visiteur', 'libre', 1, '2026-05-04 10:07:25'),
(8, 'B008', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(9, 'B009', 'standard', 'reservee', 1, '2026-05-04 10:07:25'),
(10, 'B010', 'personnel', 'libre', 1, '2026-05-04 10:07:25'),
(11, 'B011', 'standard', 'reservee', 1, '2026-05-04 10:07:25'),
(12, 'B012', 'electrique', 'libre', 1, '2026-05-04 10:07:25'),
(13, 'B013', 'moto', 'libre', 1, '2026-05-04 10:07:25'),
(14, 'B014', 'visiteur', 'libre', 1, '2026-05-04 10:07:25'),
(15, 'B015', 'pmr', 'indisponible', 1, '2026-05-04 10:07:25'),
(16, 'B016', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(17, 'B017', 'standard', 'indisponible', 1, '2026-05-04 10:07:25'),
(18, 'B018', 'electrique', 'occupee', 1, '2026-05-04 10:07:25'),
(19, 'B019', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(20, 'B020', 'personnel', 'reservee', 1, '2026-05-04 10:07:25'),
(21, 'B021', 'visiteur', 'libre', 1, '2026-05-04 10:07:25'),
(22, 'B022', 'standard', 'occupee', 1, '2026-05-04 10:07:25'),
(23, 'B023', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(24, 'B024', 'electrique', 'reservee', 1, '2026-05-04 10:07:25'),
(25, 'B025', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(26, 'B026', 'moto', 'libre', 1, '2026-05-04 10:07:25'),
(27, 'B027', 'visiteur', 'occupee', 1, '2026-05-04 10:07:25'),
(28, 'B028', 'standard', 'libre', 1, '2026-05-04 10:07:25'),
(29, 'B029', 'standard', 'reservee', 1, '2026-05-04 10:07:25'),
(30, 'B030', 'personnel', 'libre', 1, '2026-05-04 10:07:25'),
(31, 'B031', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(32, 'B032', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(33, 'B033', 'visiteur', 'occupee', 1, '2026-05-04 10:07:55'),
(34, 'B034', 'electrique', 'libre', 1, '2026-05-04 10:07:55'),
(35, 'B035', 'moto', 'libre', 1, '2026-05-04 10:07:55'),
(36, 'B036', 'pmr', 'reservee', 1, '2026-05-04 10:07:55'),
(37, 'B037', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(38, 'B038', 'standard', 'occupee', 1, '2026-05-04 10:07:55'),
(39, 'B039', 'visiteur', 'libre', 1, '2026-05-04 10:07:55'),
(40, 'B040', 'personnel', 'reservee', 1, '2026-05-04 10:07:55'),
(41, 'B041', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(42, 'B042', 'electrique', 'libre', 1, '2026-05-04 10:07:55'),
(43, 'B043', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(44, 'B044', 'visiteur', 'occupee', 1, '2026-05-04 10:07:55'),
(45, 'B045', 'pmr', 'indisponible', 1, '2026-05-04 10:07:55'),
(46, 'B046', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(47, 'B047', 'moto', 'libre', 1, '2026-05-04 10:07:55'),
(48, 'B048', 'electrique', 'reservee', 1, '2026-05-04 10:07:55'),
(49, 'B049', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(50, 'B050', 'personnel', 'occupee', 1, '2026-05-04 10:07:55'),
(51, 'B051', 'visiteur', 'libre', 1, '2026-05-04 10:07:55'),
(52, 'B052', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(53, 'B053', 'standard', 'reservee', 1, '2026-05-04 10:07:55'),
(54, 'B054', 'electrique', 'occupee', 1, '2026-05-04 10:07:55'),
(55, 'B055', 'moto', 'libre', 1, '2026-05-04 10:07:55'),
(56, 'B056', 'visiteur', 'libre', 1, '2026-05-04 10:07:55'),
(57, 'B057', 'standard', 'libre', 1, '2026-05-04 10:07:55'),
(58, 'B058', 'standard', 'reservee', 1, '2026-05-04 10:07:55'),
(59, 'B059', 'standard', 'occupee', 1, '2026-05-04 10:07:55'),
(60, 'B060', 'personnel', 'indisponible', 1, '2026-05-04 10:07:55'),
(61, 'M001', 'standard', 'libre', 3, '2026-05-04 10:08:27'),
(62, 'M002', 'standard', 'libre', 3, '2026-05-04 10:08:27'),
(63, 'M003', 'visiteur', 'occupee', 3, '2026-05-04 10:08:27'),
(64, 'M004', 'electrique', 'libre', 3, '2026-05-04 10:08:27'),
(65, 'M005', 'personnel', 'reservee', 3, '2026-05-04 10:08:27'),
(66, 'M006', 'pmr', 'libre', 3, '2026-05-04 10:08:27'),
(67, 'M007', 'standard', 'occupee', 3, '2026-05-04 10:08:27'),
(68, 'M008', 'visiteur', 'libre', 3, '2026-05-04 10:08:27'),
(69, 'M009', 'standard', 'reservee', 3, '2026-05-04 10:08:27'),
(70, 'M010', 'personnel', 'libre', 3, '2026-05-04 10:08:27'),
(71, 'M011', 'standard', 'libre', 3, '2026-05-04 10:08:27'),
(72, 'M012', 'electrique', 'occupee', 3, '2026-05-04 10:08:27'),
(73, 'M013', 'moto', 'libre', 3, '2026-05-04 10:08:27'),
(74, 'M014', 'visiteur', 'reservee', 3, '2026-05-04 10:08:27'),
(75, 'M015', 'pmr', 'indisponible', 3, '2026-05-04 10:08:27'),
(76, 'M016', 'standard', 'libre', 3, '2026-05-04 10:08:27'),
(77, 'M017', 'standard', 'occupee', 3, '2026-05-04 10:08:27'),
(78, 'M018', 'personnel', 'libre', 3, '2026-05-04 10:08:27'),
(79, 'M019', 'electrique', 'indisponible', 3, '2026-05-04 10:08:27'),
(80, 'M020', 'visiteur', 'reservee', 3, '2026-05-04 10:08:27'),
(81, 'M021', 'standard', 'libre', 3, '2026-05-04 10:08:27'),
(82, 'M022', 'standard', 'occupee', 3, '2026-05-04 10:08:27'),
(83, 'M023', 'moto', 'libre', 3, '2026-05-04 10:08:27'),
(84, 'M024', 'visiteur', 'libre', 3, '2026-05-04 10:08:27'),
(85, 'M025', 'pmr', 'reservee', 3, '2026-05-04 10:08:27'),
(86, 'M026', 'standard', 'libre', 3, '2026-05-04 10:08:27'),
(87, 'M027', 'personnel', 'occupee', 3, '2026-05-04 10:08:27'),
(88, 'M028', 'electrique', 'libre', 3, '2026-05-04 10:08:27'),
(89, 'M029', 'visiteur', 'reservee', 3, '2026-05-04 10:08:27'),
(90, 'M030', 'standard', 'indisponible', 3, '2026-05-04 10:08:27'),
(91, 'S001', 'standard', 'libre', 2, '2026-05-04 10:08:54'),
(92, 'S002', 'standard', 'libre', 2, '2026-05-04 10:08:54'),
(93, 'S003', 'visiteur', 'occupee', 2, '2026-05-04 10:08:54'),
(94, 'S004', 'electrique', 'libre', 2, '2026-05-04 10:08:54'),
(95, 'S005', 'personnel', 'reservee', 2, '2026-05-04 10:08:54'),
(96, 'S006', 'pmr', 'libre', 2, '2026-05-04 10:08:54'),
(97, 'S007', 'standard', 'occupee', 2, '2026-05-04 10:08:54'),
(98, 'S008', 'visiteur', 'libre', 2, '2026-05-04 10:08:54'),
(99, 'S009', 'standard', 'reservee', 2, '2026-05-04 10:08:54'),
(100, 'S010', 'personnel', 'libre', 2, '2026-05-04 10:08:54'),
(101, 'S011', 'standard', 'libre', 2, '2026-05-04 10:08:54'),
(102, 'S012', 'electrique', 'occupee', 2, '2026-05-04 10:08:54'),
(103, 'S013', 'moto', 'libre', 2, '2026-05-04 10:08:54'),
(104, 'S014', 'visiteur', 'reservee', 2, '2026-05-04 10:08:54'),
(105, 'S015', 'pmr', 'indisponible', 2, '2026-05-04 10:08:54'),
(106, 'S016', 'standard', 'libre', 2, '2026-05-04 10:08:54'),
(107, 'S017', 'standard', 'occupee', 2, '2026-05-04 10:08:54'),
(108, 'S018', 'personnel', 'libre', 2, '2026-05-04 10:08:54'),
(109, 'S019', 'electrique', 'indisponible', 2, '2026-05-04 10:08:54'),
(110, 'S020', 'visiteur', 'reservee', 2, '2026-05-04 10:08:54'),
(111, 'S021', 'standard', 'libre', 2, '2026-05-04 10:08:54'),
(112, 'S022', 'standard', 'occupee', 2, '2026-05-04 10:08:54'),
(113, 'S023', 'moto', 'libre', 2, '2026-05-04 10:08:54'),
(114, 'S024', 'visiteur', 'libre', 2, '2026-05-04 10:08:54'),
(115, 'S025', 'pmr', 'reservee', 2, '2026-05-04 10:08:54'),
(116, 'S026', 'standard', 'libre', 2, '2026-05-04 10:08:54'),
(117, 'S027', 'personnel', 'occupee', 2, '2026-05-04 10:08:54'),
(118, 'S028', 'electrique', 'libre', 2, '2026-05-04 10:08:54'),
(119, 'S029', 'visiteur', 'reservee', 2, '2026-05-04 10:08:54'),
(120, 'S030', 'standard', 'indisponible', 2, '2026-05-04 10:08:54');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `place_id` int(11) NOT NULL,
  `date_reservation` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `statut` enum('en_attente','validee','refusee','annulee','terminee') NOT NULL DEFAULT 'en_attente',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id`, `utilisateur_id`, `place_id`, `date_reservation`, `heure_debut`, `heure_fin`, `statut`, `date_creation`) VALUES
(1, 3, 9, '2026-05-06', '08:00:00', '19:00:00', 'validee', '2026-05-05 21:34:13');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','etudiant','enseignant','personnel','visiteur') NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`, `date_creation`) VALUES
(1, 'Root', 'UTBM', 'superadmin@utbm.fr', '$2y$10$JeYQs/xWHSg0cRJjGu//9eIZ.epq8ue0oIgH3.oGH6mtC9E1h2sWi', 'super_admin', '2026-05-04 09:51:43'),
(2, 'Johnson', 'Amissamba', 'amissamba.johnson@utbm.fr', '$2y$10$FHwKBUwMcXtugINXKWoK8ePAsAqRV5PlwW3aLLRdrR8.r2swKdPBS', 'admin', '2026-05-04 09:53:39'),
(3, 'Chabibe', 'BONFOH', 'chabibe.bonfoh@utbm.fr', '$2y$10$QBYGE4xaiUoc.yGKHSWGTOyXy.XnsnWKU.dUWtb/hlXBQwEYl98Fa', 'etudiant', '2026-05-05 21:32:43');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `parking`
--
ALTER TABLE `parking`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `place`
--
ALTER TABLE `place`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_place_numero` (`parking_id`,`numero_place`),
  ADD KEY `idx_place_parking_id` (`parking_id`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reservation_utilisateur_id` (`utilisateur_id`),
  ADD KEY `idx_reservation_place_id` (`place_id`),
  ADD KEY `idx_reservation_date` (`date_reservation`),
  ADD KEY `idx_reservation_statut` (`statut`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_utilisateur_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `parking`
--
ALTER TABLE `parking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `place`
--
ALTER TABLE `place`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `place`
--
ALTER TABLE `place`
  ADD CONSTRAINT `fk_place_parking` FOREIGN KEY (`parking_id`) REFERENCES `parking` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `fk_reservation_place` FOREIGN KEY (`place_id`) REFERENCES `place` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservation_utilisateur` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
