-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 09 juin 2025 à 22:20
-- Version du serveur :  10.4.16-MariaDB
-- Version de PHP : 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `jihad`
--

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id_produit` int(4) NOT NULL,
  `id_user` varchar(40) NOT NULL,
  `titre` varchar(30) NOT NULL,
  `description` varchar(255) NOT NULL,
  `prix` varchar(10) NOT NULL,
  `image` text NOT NULL,
  `date_modification` date NOT NULL DEFAULT current_timestamp(),
  `categorie` varchar(30) NOT NULL,
  `type_artisan` varchar(65) NOT NULL,
  `matier_prem` varchar(55) NOT NULL,
  `techn_fabr` varchar(60) NOT NULL,
  `util_final` varchar(60) NOT NULL,
  `fonction_style` varchar(60) NOT NULL,
  `finition` varchar(60) NOT NULL,
  `temps_prod` varchar(60) NOT NULL,
  `niveau_tech` varchar(60) NOT NULL,
  `savoir_faire` varchar(60) NOT NULL,
  `orgn_mater` varchar(60) NOT NULL,
  `poids` int(10) NOT NULL,
  `unite_poids` varchar(40) NOT NULL,
  `longueur` int(10) NOT NULL,
  `largeur` int(10) NOT NULL,
  `hauteur` int(10) NOT NULL,
  `unite_dimension` varchar(30) NOT NULL,
  `ville` varchar(40) NOT NULL,
  `quantite` varchar(11) NOT NULL,
  `unite` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id_produit`, `id_user`, `titre`, `description`, `prix`, `image`, `date_modification`, `categorie`, `type_artisan`, `matier_prem`, `techn_fabr`, `util_final`, `fonction_style`, `finition`, `temps_prod`, `niveau_tech`, `savoir_faire`, `orgn_mater`, `poids`, `unite_poids`, `longueur`, `largeur`, `hauteur`, `unite_dimension`, `ville`, `quantite`, `unite`) VALUES
(9, '250311225033', 'bijoux traditionel', 'bijoux traditionnel artisanal', '19 DH', 'uploadImagepr/bijou1.jpg', '2025-02-18', 'artisanat en papier', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(10, '250311224648', 'Pack hammam traditionnel', 'Pack hammam traditionnel', '12 DH', 'uploadImagepr/Pack hammam traditionnel.jpg', '2025-02-18', 'beaute', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'El Hajeb', '0', ''),
(11, '250311224648', 'lèvres berbère', 'Teinture pour les lèvres berbère,', '18 DH', 'uploadImagepr/Teinture pour les lèvres berbère,.jpg', '2025-02-18', 'beaute', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(12, '250311224648', 'black soap', 'Moroccan black soap', '12 DH', 'uploadImagepr/Moroccan black soap.jpg', '2025-02-18', 'beaute', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Al Haouz', '0', ''),
(13, '250311224648', 'Lip Balm,', 'MERLOT, Tinted Lip Balm,', '20 DH', 'uploadImagepr/MERLOT, Tinted Lip Balm,.jpg', '2025-02-18', 'beaute', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(15, '250311224648', 'Bracelet bohème', 'Bracelet bohème de la tradition marocaine', '35 DH', 'uploadImagepr/Bracelet bohème.jpg', '2025-02-18', 'bijoux', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Essaouira', '0', ''),
(16, '250311224648', 'Veste chaude berbère', 'Veste chaude berbère, pour les jours froids.', '18 DH', 'uploadImagepr/Berber Warm Jacket,.jpg', '2025-02-18', 'vetements', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(17, '250311224648', 'Moroccan jellaba', 'Djellaba marocaine rayée par des mains marocaines', '83 DH', 'uploadImagepr/Djellaba marocaine rayée.jpg', '2025-02-18', 'vetements', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(18, '250311224648', 'Plateau marocain', 'Ensemble des plateaux nécessaire pour chaque table marocaine', '18 DH', 'uploadImagepr/ENSEMBLE DE PLATEAUX.jpg', '2025-02-18', 'cuisine', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Boulemane', '0', ''),
(19, '250311224648', 'Paniers ', 'Paniers en osier marocain,', '13 DH', 'uploadImagepr/Paniers en osier marocain,.jpg', '2025-02-18', 'cuisine', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(23, '250311224648', 'Babouche marocaine,', 'Babouche marocaine, traditionnel ', '34 DH', 'uploadImagepr/Babouche marocaine,.jpg', '2025-02-19', 'vetements', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'El Hajeb', '0', ''),
(24, '250311224648', 'Handmade vintage Moroccan', 'Handmade vintage Moroccan', '83 DH', 'uploadImagepr/Handmade vintage Moroccan.jpg', '2025-02-19', 'vetements', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'El Kelaâ des Sraghna', '0', ''),
(25, '250311224648', 'Teinture berbère', 'Teinture pour les lèvres berbère,', '33 DH', 'uploadImagepr/Lot de 5 verres à.jpg', '2025-02-19', 'cuisine', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(27, '250311224648', 'Teinture berbère', 'Moroccan jellaba collection 2024,', '22 DH', 'uploadImagepr/Collier berbère.jpg', '2025-02-19', 'bijoux', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(31, '250311224648', 'MERLOT,', 'Teinture pour les lèvres berbère,', '18 DH', 'uploadImagepr/Collier de nom personnalisé,.jpg', '2025-02-19', 'bijoux', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(32, '250311224648', 'Djellaba', 'Djellaba marocaine rayée par des mains marocaines', '222 DH', 'uploadImagepr/Djellaba marocaine rayée.jpg', '2025-02-19', 'vetements', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Aousserd', '0', ''),
(33, '250311224648', 'mettre en valeur votre cuisine', 'mettre en valeur votre cuisine', '83 DH', 'uploadImagepr/Enhance Your Kitchen.jpg', '2025-02-20', 'cuisine', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(34, '250311224648', 'perles de résine', '25 perles de résine marocaines', '83 DH', 'uploadImagepr/25 perles de résine marocaines.jpg', '2025-02-20', 'bijoux', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Chichaoua', '0', ''),
(35, '250311224648', 'the authentic Moroccan', 'the authentic Moroccan traditionnel', '207 DH', 'uploadImagepr/the authentic Moroccan.jpg', '2025-02-20', 'vetements', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Chichaoua', '7', ''),
(36, '250311225033', 'Moroccan jellaba ', 'Moroccan jellaba collection 2024, nouveau collection', '84 DH', 'uploadImagepr/Moroccan jellaba collection 2024,.jpg', '2025-02-20', 'carrelage', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '0', ''),
(37, '250311225033', 'MERLOT,', 'Pack hammam traditionnel', '11 DH', 'uploadImagepr/Pack hammam traditionnel.jpg', '2025-02-20', 'carrelage', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '', ''),
(45, '250311225033', 'Teinture berbère', 'Moroccan jellaba collection 2024,', '12 DH', 'uploadImagepr/Flag-map_of_Australia.svg', '2025-03-13', 'canne', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Essaouira', '0', ''),
(46, '250311225033', 'MERLOT,', 'Teinture pour les lèvres berbère,', '13 DH', 'uploadImagepr/Tapis en canne - Un style naturel et raffiné pour votre intérieur..jpg', '2025-03-13', 'carrelage', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Driouch', '0', ''),
(47, '250311225033', 'Djellaba', 'Moroccan jellaba collection 2024,', '123 DH', 'uploadImagepr/Teinture textile - Couleurs vibrantes pour personnaliser vos tissus..png', '2025-03-13', 'carrelage', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Driouch', '0', ''),
(57, '250311225033', 'Djellaba', 'Moroccan jellaba collection 2024,', '4 DH', 'uploadImagepr/Céramique artisanale - Pièces élégantes pour une touche authentique..png', '2025-03-14', 'artisanat en papier', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Al Hoceïma', '0', ''),
(58, '250311225033', 'dv', 'j', '133 DH', 'uploadImagepr/Verrerie élégante en cristal - Verres raffinés pour sublimer vos tables..png', '2025-03-15', 'textile', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Al Hoceïma', '6', ''),
(59, '250311224648', 'Boiseries artisanales', 'Boiseries artisanales - Charme et élégance pour vos espaces intérieurs.', '99 DH', 'uploadImagepr/Boiseries artisanales - Charme et élégance pour vos espaces intérieurs..jpg', '2025-03-17', 'sculpture_bois', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Midelt', '99 unité', ''),
(61, '250311224648', 'Céramique artisanale', 'Céramique artisanale - Pièces élégantes pour une touche authentique.', '33 DH', 'uploadImagepr/Céramique artisanale - Pièces élégantes pour une touche authentique..png', '2025-03-17', 'peinture_ceramique', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Chefchaouen', '9', ''),
(62, '250311224648', 'Cuir haut de gamme ', 'Cuir haut de gamme - Accessoires raffinés pour un style intemporel.', '44 DH', 'uploadImagepr/Cuir haut de gamme - Accessoires raffinés pour un style intemporel..jpg', '2025-03-17', 'decoration_cuir', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Fès', '8', ''),
(63, '250311224648', 'Ferronnerie décorative ', 'Ferronnerie décorative - Élégance métallique pour sublimer votre espace.', '88 DH', 'uploadImagepr/Ferronnerie décorative - Élégance métallique pour sublimer votre espace..jpg', '2025-03-17', 'gravure_metal', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Casablanca', '208', 'unité'),
(64, '250311224648', 'Teinture textile ', 'Couleurs vibrantes pour personnaliser vos tissus.', '60 DH', 'uploadImagepr/Teinture textile - Couleurs vibrantes pour personnaliser vos tissus..png', '2025-03-17', 'decoration_cuir', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'El Hajeb', '5', 'metre'),
(65, '250311224648', 'Bol', 'le processus complexe de création d’un bol', '83 DH', 'uploadImagepr/DeWatermark.ai_1741276609517.png', '2025-03-21', 'ebenisterie', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'El Jadida', '5', 'lot');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id_produit`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id_produit` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
