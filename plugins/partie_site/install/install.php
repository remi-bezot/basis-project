<?php
$prefix = PREFIX;

//si page uniquement

$query = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'pages`
    (
    `pages_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `pages_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `pages_page_title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `pages_message` longtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `pages_country_langage` int NOT NULL,
    `pages_structural_data` int NOT NULL,
    PRIMARY KEY (`pages_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

$query = $db->query("INSERT INTO `".$prefix."pages` (`pages_url`,`pages_page_title`,`pages_message`,`pages_country_langage`) VALUES
    ('','Site officiel de l'entreprise','Vous êtes bien sur le site d'[b]AMACVPA[/b]','1')");

$query = $db->query('CREATE TABLE IF NOT EXISTS `".$prefix."langues`
    (
    `langues_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `langues_nom` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `langues_abrege` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `langues_etat` int NOT NULL,
    PRIMARY KEY (`langues_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

$query = $db->query("INSERT INTO `" . $prefix . "langues` (`langues_nom`, `langues_abrege`, `langues_etat`) VALUES
    ('français', 'fr', '1')");

$query = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'pays_langues`
    (
    `pays_langues_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `pays_langues_langue` int NOT NULL,
    `pays_langues_pays` int NOT NULL,
    `pays_langues_abrege` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `pays_langues_etat` int NOT NULL,
    `pays_langues_defaut` int NOT NULL,
    PRIMARY KEY (`pays_langues_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

$query = $db->query("INSERT INTO `" . $prefix . "pays_langues` (`pays_langues_langue`, `pays_langues_pays`, `pays_langues_abrege`, `pays_langues_etat`) VALUES
    ('1', '1', 'FR-fr','1','1')");

$query = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'plugins`
    (
    `plugins_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_folder` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_status` int NOT NULL,
    `plugins_default` int NOT NULL,
    `plugins_type` int NOT NULL,
    PRIMARY KEY (`plugins_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

$query = $db->query("INSERT INTO `" . $prefix . "plugins` (`plugins_name`, `plugins_folder`, `plugins_path`, `plugins_status`, `plugins_type`) VALUES
    ('Structure de base', 'basic_structure', 'plugins','1','1')");

$query = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'plugins_translation`
    (
    `plugins_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_translation_plugin` int NOT NULL,
    `plugins_translation_country_langage` int NOT NULL,
    `plugins_translation_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`plugins_translation_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

$query = $db->query("INSERT INTO `" . $prefix . "plugins_translation` (`plugins_translation_plugin`, `plugins_translation_country_langage`, `plugins_translation_url`) VALUES
    ('1', '1', '')");
