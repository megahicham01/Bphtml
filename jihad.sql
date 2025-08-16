-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 16 juin 2025 à 00:43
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
-- Structure de la table `admin_tables`
--

CREATE TABLE `admin_tables` (
  `id` int(2) NOT NULL,
  `nav` varchar(30) NOT NULL,
  `refer` varchar(30) NOT NULL,
  `id_div` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `admin_tables`
--

INSERT INTO `admin_tables` (`id`, `nav`, `refer`, `id_div`) VALUES
(1, 'users encours', 'register/encour.php', 'users_encours'),
(3, 'users actives', 'register/users.php', 'users'),
(4, 'Produits', 'products_globale/index.php', 'products'),
(5, 'Slides', 'slide/index.php', 'slides'),
(9, 'admin', 'admin.php', ''),
(11, 'icons', 'icons/index.php', '');

-- --------------------------------------------------------

--
-- Structure de la table `icons`
--

CREATE TABLE `icons` (
  `id` int(4) NOT NULL,
  `date_modification` varchar(10) NOT NULL DEFAULT current_timestamp(),
  `secteur` varchar(100) NOT NULL,
  `href` varchar(255) NOT NULL,
  `image` varchar(140) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `icons`
--

INSERT INTO `icons` (`id`, `date_modification`, `secteur`, `href`, `image`) VALUES
(2, '2025-06-07', 'vêtement ', '', 'uploadImage/Berber Warm Jacket,.jpg'),
(3, '2025-06-07', 'beauté', '', 'uploadImage/Pack hammam traditionnel.jpg'),
(4, '2025-06-07', 'bijoux', '', 'uploadImage/Bracelet bohème.jpg'),
(5, '2025-06-07', 'cuisin', '', 'uploadImage/Lot de 5 verres à.jpg');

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
  `matiere_premiere` varchar(55) NOT NULL,
  `techniques_de_fabrication` varchar(60) NOT NULL,
  `utilisation_finale` varchar(60) NOT NULL,
  `fonction_Motifs_et_styles` varchar(60) NOT NULL,
  `finitions_fonction_decorative_ou_pratique` varchar(60) NOT NULL,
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

INSERT INTO `produit` (`id_produit`, `id_user`, `titre`, `description`, `prix`, `image`, `date_modification`, `categorie`, `type_artisan`, `matiere_premiere`, `techniques_de_fabrication`, `utilisation_finale`, `fonction_Motifs_et_styles`, `finitions_fonction_decorative_ou_pratique`, `temps_prod`, `niveau_tech`, `savoir_faire`, `orgn_mater`, `poids`, `unite_poids`, `longueur`, `largeur`, `hauteur`, `unite_dimension`, `ville`, `quantite`, `unite`) VALUES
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
(65, '250311224648', 'Bol', 'le processus complexe de création d’un bol', '83 DH', 'uploadImagepr/DeWatermark.ai_1741276609517.png', '2025-03-21', 'ebenisterie', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'El Jadida', '5', 'lot'),
(66, '250311225033', 'Paniers en osier marocain,', 'Paniers en osier marocain,', '12 DH', '../products_globale/uploadImagepr/Lot de 5 verres à.jpg', '2025-06-10', '', '', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Chefchaouen', '20', 'lot'),
(67, '250311225033', 'Choisissez un groupe d’artisan', 'Choisissez un groupe d’artisanat', '13 DH', '../products_globale/uploadImagepr/ENSEMBLE DE PLATEAUX.jpg', '2025-06-10', '', 'Tissage de soie de ver à soie', '', '', '', '', '', '', '', '', '', 0, '', 0, 0, 0, '', 'Berrechid', '20', 'lot'),
(68, '250311224648', 'sssss', 'ssss', '83', '684a21d2349ef_Enhance Your Kitchen.jpg', '2025-06-12', '', '', '', '', '', '', '', '', '', '', '', 7, 'gramme', 2, 3, 4, 'cm', 'Chichaoua', '20', 'piece'),
(69, '250311224648', 'afg', 'af', '13', '684a233a98ac5_Enhance Your Kitchen.jpg', '2025-06-12', '', '', '', '', '', '', '', '', '', '', '', 7, 'kg', 2, 3, 4, 'cm', 'Chtouka-Aït Baha', '20', 'piece'),
(70, '250311224648', 'e', 'we', '2', '../products_globale/uploadImagepr/Fast & Free.jpg', '2025-06-12', 'Textile & Tissage', '', '', '', '', '', '', '', '', '', '', 2, 'kg', 2, 2, 2, 'cm', 'Berkane', '2', 'piece'),
(71, '250311224648', 'hh', 'gg', '13', '../products_globale/uploadImagepr/ENSEMBLE DE PLATEAUX.jpg', '2025-06-12', 'Bois et Sculpture', '', '', '', '', '', '', '', '', '', '', 7, 'gramme', 2, 2, 4, 'm', 'Driouch', '20', 'unite'),
(72, '250311224648', 'dd', 'dd', '13', 'uploadImagepr/ENSEMBLE DE PLATEAUX.jpg', '2025-06-12', 'décoration & art visuel', '', '', '', '', '', '', '', '', '', '', 7, '', 0, 0, 0, '', '', '7', ''),
(73, '250311225033', 'test1', 'test1', '1', 'uploadImagepr/nophoto.png', '2025-06-13', '', '', '', '', '', '', '', '', '', '', '', 1, 'gramme', 1, 1, 1, 'cm', 'Errachidia', '1', 'unite'),
(74, '250311225033', 'test2', 'test2', '2', 'uploadImagepr/Jewelrypng.png', '2025-06-13', 'Terre, Céramique & Verre', '', '', '', '', '', '', '', '', '', '', 2, 'gramme', 2, 2, 2, 'm', 'Errachidia', '2', 'unite'),
(75, '250311225033', 'test3', 'test3', '3', 'uploadImagepr/fait-main.png', '2025-06-13', 'Bois et Sculpture', '', '', '', '', '', '', '', '', '', '', 3, 'litre', 3, 3, 3, 'cm', 'El Hajeb', '3', 'unite'),
(76, '250311225033', 'd', 'd', 'd', 'uploadImagepr/clothespng.png', '2025-06-13', 'artisanat du cuir', '', '', '', '', '', '', '', '', '', '', 5, '', 0, 0, 0, '', 'Choisir ville', 'd', ''),
(77, '250311225033', 'test4', 'test4', '4', 'uploadImagepr/beautypng.png', '2025-06-13', 'Metal_&_Forgerie', 'Bijouterie', '', '', '', '', '', '', '', '', '', 4, 'litre', 4, 4, 4, 'm', 'El Jadida', '4', 'litre'),
(78, '250311225033', 'test5', 'test5', '5', 'uploadImagepr/nophoto.png', '2025-06-13', 'textile_&_tissage', 'tissage_de_laine', '', '', '', '', '', '', '', '', '', 5, 'kg', 5, 5, 5, 'cm', 'El Jadida', '5', 'litre'),
(79, '250311225033', 'test6', 'test6', '6', 'uploadImagepr/nophoto.png', '2025-06-13', 'decoration_et_art_visuel', 'Sculpture_sur_pierre_et_plâtre', '', '', '', '', '', '', '', '', '', 6, 'litre', 6, 6, 6, 'cm', 'Chefchaouen', '6', 'piece'),
(80, '250311225033', 'test7', 'test7', '7', 'uploadImagepr/kitchenpng.png', '2025-06-13', 'matieres_animales_et_ornement', 'Tannerie_preparee', '', '', '', '', '', '', '', '', '', 7, 'kg', 7, 7, 7, 'cm', 'El Hajeb', '7', 'piece'),
(81, '250311225033', 'test8', 'test8', '8', 'uploadImagepr/nophoto.png', '2025-06-13', 'matieres_animales_et_ornement', '', '', '', '', '', '', '', '', '', '', 8, 'kg', 8, 8, 8, 'm', 'El Hajeb', '8', 'piece'),
(82, '250311225033', 'r', 'r', '3', 'uploadImagepr/nophoto.png', '2025-06-13', 'bois_et_Sculpture', '', '', '', '', '', '', '', '', '', '', 3, '', 0, 0, 0, '', 'Choisir ville', '20', ''),
(83, '250311225033', '4', '4', '4', 'uploadImagepr/nophoto.png', '2025-06-13', 'bois_et_Sculpture', 'Sculpture_sur_bois', '', '', '', '', '', '', '', '', '', 4, '', 0, 0, 0, '', 'Choisir ville', '4', ''),
(84, '250311225033', '4', '4', '4', 'uploadImagepr/kitchenpng.png', '2025-06-13', 'cosmetiques_et_parfumerie', 'Fabrication_de_parfums', '', '', '', '', '', '', '', '', '', 4, '', 0, 4, 4, 'm', 'Choisir ville', '4', ''),
(85, '250311224648', 'test8', 'test8', '8', 'uploadImagepr/9.png', '2025-06-15', 'matieres_animales_et_ornement', 'Artisanat_de_plumes', '', '', '', '', '', '', '', '', '', 8, 'm²', 8, 8, 8, 'cm', 'Driouch', '88', 'piece'),
(86, '250311224648', 'test10', 'test10', '10', 'uploadImagepr/7.png', '2025-06-15', 'matieres_animales_et_ornement', 'Artisanat_de_plumes', 'plumes', 'tannage_traditionnel', 'accessoires', 'isolante', 'gravures', '', '', '', '', 10, 'kg', 10, 10, 10, 'cm', 'Casablanca', '10', ''),
(87, '250311224648', 'test11', 'test11', '11', 'uploadImagepr/HICHAM USA.jpg', '2025-06-15', 'artisanat_du_cuir', '', '', '', '', '', '', '', '', '', '', 11, '', 11, 11, 11, 'm', 'Fès', '11', 'metre'),
(88, '250311224648', 'test12', '12', '12', 'uploadImagepr/usa3.jpg', '2025-06-15', 'decoration_et_art_visuel', '', '', '', '', '', '', '', '', '', '', 12, 'm²', 12, 12, 12, 'm', 'Fès', '12', ''),
(89, '250311224648', 'test13', '13', '13', 'uploadImagepr/HICHAM USA.jpg', '2025-06-15', 'cosmetiques_et_parfumerie', '', '', '', '', '', '', '', '', '', '', 13, 'm²', 13, 13, 13, 'm', 'Fès', '13', 'metre'),
(90, '250311224648', '14', '14', '14', 'uploadImagepr/HICHAM USA.jpg', '2025-06-15', 'textile_et_tissage', 'tissage_de_soie_de_ver_a_soie', 'soie_de_ver_a_soie', 'broderie_a_la_main', 'decoration_interieure, objets_rituels', 'floraux', 'pratique', '', '', '', '', 14, 'kg', 14, 14, 14, 'cm', 'El Hajeb', '14', 'unite'),
(91, '250311224648', '15', '15', '15', 'uploadImagepr/unnamed.png', '2025-06-15', 'decoration et art visuel', '', 'papier mâche, tissus decoratifs', 'peinture, decoration manuelle', 'decoration interieure, paniers, cordes, objets decoratifs', 'decoratif, rituel', 'motifs floraux, geometriques, abstraits, traditionnels', '', '', '', '', 15, 'litre', 15, 15, 15, 'cm', 'Al Haouz', '15', 'lot'),
(92, '250311224648', '1', '1', '1', 'uploadImagepr/unnamed.png', '2025-06-15', 'terre Ceramique et Verre', '', 'mosaique', '', '', '', '', '', '', '', '', 1, '', 0, 0, 0, '', 'Choisir ville', '1', ''),
(93, '250311224648', '2', '2', '2', 'uploadImagepr/unnamed.png', '2025-06-15', 'textile_et_tissage', '', 'textiles_recycles', '', '', '', '', '', '', '', '', 2, '', 0, 0, 0, '', 'Choisir ville', '2', ''),
(94, '250311224648', 'd', 'd', '3', 'uploadImagepr/5.png', '2025-06-15', 'terre_Ceramique_et_Verre', 'Mosaique_et_Zellige', 'porcelaine', '', '', '', '', '', '', '', '', 3, '', 0, 0, 0, '', 'Choisir ville', '3', ''),
(95, '250311224648', '3', '3', '3', 'uploadImagepr/SoukMellah.png', '2025-06-15', 'terre_Ceramique_et_Verre', '', 'mosaique', 'moulage', 'gravure', 'vaisselle', '', '', '', '', '', 3, '', 0, 3, 0, '', 'Choisir ville', '3', ''),
(96, '250311224648', '111', '1', '1', 'uploadImagepr/AdobeStock_517706605_Preview.jpeg', '2025-06-15', 'decoration_et_art_visuel', '', 'cire, verre', 'modelage', 'objets_rituels', 'rituel', '', '', '', '', '', 1, '', 0, 0, 0, '', 'Choisir ville', '1', ''),
(97, '250311224648', '2', '2', '2', 'uploadImagepr/artisanat-fes.jpg', '2025-06-15', 'matieres_animales_et_ornement', '', 'fourrure', '', '', '', '', '', '', '', '', 2, '', 0, 0, 0, '', 'Choisir ville', '2', ''),
(98, '250311224648', '2', '2', '2', 'uploadImagepr/artisanat-fes.jpg', '2025-06-15', 'matieres_animales_et_ornement', '', 'fourrure', '', '', '', '', '', '', '', '', 2, '', 0, 0, 0, '', 'Choisir ville', '2', ''),
(99, '250311224648', '2', '2', '2', 'uploadImagepr/artisanat-fes.jpg', '2025-06-15', 'Tannerie_preparee', '', 'peaux_brutes', '', '', '', '', '', '', '', '', 2, '', 0, 0, 0, '', 'Choisir ville', '2', ''),
(100, '250311224648', '1', '1', '1', 'uploadImagepr/AdobeStock_517706605_Preview.jpeg', '2025-06-15', 'Metal_et_Forgerie', '', 'laiton', '', '', '', '', '', '', '', '', 1, '', 1, 1, 1, '', 'Choisir ville', '1', ''),
(101, '250311224648', '1', '1', '1', 'uploadImagepr/bptttoolsBR.jpg', '2025-06-15', 'bois_et_Sculpture', 'Sculpture_sur_bois', 'Chêne', '', '', '', 'ciree, vernissee, peinte, gravee', '', '', '', '', 1, '', 0, 11, 0, '', 'Choisir ville', '1', ''),
(102, '250311224648', '1', '1', '1', 'uploadImagepr/AdobeStock_517706605_Preview.jpeg', '2025-06-15', 'terre_Ceramique_et_Verre', 'Poterie_et_ceramique', 'mosaique', '', '', '', 'calligraphie', '', '', '', '', 1, '', 1, 1, 0, '', 'Choisir ville', '1', ''),
(103, '250311224648', '2', '2', '2', 'uploadImagepr/SoukMellah.png', '2025-06-15', 'artisanat du cuir', 'Fabrication de ceintures en cuir', 'cuir de mouton, cuir de vache, cuir verni, cuir suede, ', 'couture machine', 'vêtements, accessoires, objets decoratifs, elements rituels', 'gravure, embossage, peinture sur cuir, incrustation, perfora', 'vêtements en cuir, chaussures en cuir, sacs en cuir, ceintur', '', '', '', '', 2, '', 2, 2, 2, '', 'Choisir ville', '2', '');

-- --------------------------------------------------------

--
-- Structure de la table `register`
--

CREATE TABLE `register` (
  `id` int(5) NOT NULL,
  `id_user` varchar(30) NOT NULL,
  `name` varchar(30) NOT NULL,
  `tele` int(10) NOT NULL,
  `email` varchar(40) NOT NULL,
  `pass` varchar(40) NOT NULL,
  `metier` varchar(50) NOT NULL,
  `date_inscription` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `register`
--

INSERT INTO `register` (`id`, `id_user`, `name`, `tele`, `email`, `pass`, `metier`, `date_inscription`) VALUES
(28, '250417223751', 'mohamed zghoudi', 708039910, 'm@m', 'm', 'laine', '2025-04-17');

-- --------------------------------------------------------

--
-- Structure de la table `slide`
--

CREATE TABLE `slide` (
  `id` int(4) NOT NULL,
  `date_modification` varchar(10) NOT NULL DEFAULT current_timestamp(),
  `ordre` int(2) NOT NULL,
  `titre` varchar(30) NOT NULL,
  `description` varchar(140) NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `slide`
--

INSERT INTO `slide` (`id`, `date_modification`, `ordre`, `titre`, `description`, `image`) VALUES
(6, '2025-02-18', 2, 'Tasseaux de laine', 'vue de dessus de s’engager dans des métiers artisanaux tels que la laine', 'uploadImage/vue de dessus de s’engager dans des métiers artisanaux tels que la laine.jpg'),
(7, '2025-02-18', 3, 'bol', 'le processus complexe de création d’un bol', 'uploadImage/le processus complexe de création d’un bol.jpg'),
(8, '2025-02-18', 4, 'Textile traditionnel', 'mains tissant des fils bleus sur un métier à tisser en textile traditionnel', 'uploadImage/mains tissant des fils bleus sur un métier à tisser en textile traditionnel.jpeg'),
(9, '2025-02-20', 1, 'Bijoux ornés', 'Artisan expert applique les touches finales à des bijoux ornés', 'uploadImage/artisan expert applique les touches finales à des bijoux ornés.jpeg');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `id_user` varchar(40) NOT NULL,
  `name` varchar(100) NOT NULL,
  `tele` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `metier` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `ville` varchar(40) NOT NULL,
  `maitre` varchar(59) NOT NULL,
  `description` varchar(255) NOT NULL,
  `video` varchar(255) NOT NULL,
  `date_login` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `id_user`, `name`, `tele`, `email`, `pass`, `metier`, `image`, `adresse`, `ville`, `maitre`, `description`, `video`, `date_login`) VALUES
(1, '', 'admin', '07', 'admin@admin', '3', '', '', '', '', '', '', '0', '2025-02-23 14:21:37'),
(16, '250311224346', 'hicham zghoudi', '708039910', 'b@b', 'm', 'maçonnerie', '', '', '', '', '', '0', '2025-03-11 22:43:46'),
(17, '250311224622', 'hicham hicham', '0708039910', 'megahicham01@gmail.com', 'm', 'textile', 'uploadImageuser/Tapis en canne - Un style naturel et raffiné pour votre intérieur..jpg', 'n 5 hay smara jerada', 'Chichaoua', 'hicham zghoudi', 'jhj', 'uploadVideo/تلاوة خاشعة و عطرة للشيخ سعود الشريم 😌💙🤍 - من خشي الرحمان بالغيب و جاء بقلب منيب.mkv', '2025-03-11 22:46:22'),
(18, '250311224648', 'maha zghoudi', '708039910', 'top-hihi@hotmail.com', 'm', 'sculpture_bois', 'uploadImageuser/Cuir haut de gamme - Accessoires raffinés pour un style intemporel..jpg', '', 'Chefchaouen', 'hicham zghoudi', 'hhh', 'uploadVideo/Ajouter un titre.mp4', '2025-03-11 22:46:48'),
(19, '250311224915', 'hicham zghoudi', '708039910', 'hicham1996zghoui@gmail.com', 'm', 'maçonnerie', '', '', '', '', '', '0', '2025-03-11 22:49:15'),
(20, '250311225033', 'hicham', '0708039910', 'a@a', 'm', 'ferronnerie', 'uploadImageuser/01.JPG', 'n 5 hay smara jerada', 'El Hajeb', 'hicham zghoudi', '', 'uploadVideo/6007517_Mental Health Treatment Therapy Therapist_By_AnnaStills_Artlist_HD.mp4', '2025-03-11 22:50:33'),
(21, '250417222757', 'hicham zghoudip', '708039910', 'hichamzghoui@gmail.com', 'm', 'artisanat en papier', '', '', '', '', '', '', '2025-04-17 22:27:57');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin_tables`
--
ALTER TABLE `admin_tables`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `icons`
--
ALTER TABLE `icons`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id_produit`);

--
-- Index pour la table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `slide`
--
ALTER TABLE `slide`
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
-- AUTO_INCREMENT pour la table `admin_tables`
--
ALTER TABLE `admin_tables`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `icons`
--
ALTER TABLE `icons`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id_produit` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT pour la table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `slide`
--
ALTER TABLE `slide`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
