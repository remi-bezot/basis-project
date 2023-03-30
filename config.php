<?php

// Identifiants pour la base de données. Nécessaires a PDO2.
define('SQL_DSN',      'mysql:dbname=amacvpasas;host=localhost');
define('SQL_USERNAME', 'root');
define('SQL_PASSWORD', '');

// Chemins à utiliser pour accéder aux vues/modeles/librairies
$module = empty($module) ? !empty($_GET['module']) ? $_GET['module'] : 'index' : $module;
$modulemembres = empty($modulemembres) ? !empty($_GET['modulemembres']) ? $_GET['modulemembres'] : 'accueil_membres' : $modulemembres;
define('CHEMIN_VUE',    'modules/'.$module.'/vues/');
define('CHEMIN_MODELE', 'modeles/');
define('CHEMIN_MODULE_MEMBRE', 'modules/membres/');
define('CHEMIN_LIB',    'libs/');
define('CHEMIN_VUE_GLOBALE', 'vues_globales/');
define('CHEMIN_MENU_VUES', 'modules/menu/vues/');
define('CHEMIN_MODULE_INCLUDES', 'modules/includes/');