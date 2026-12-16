<?php
include 'core/privates/src/php/includes_generales_prive.php';
session_start();
if (!empty($_COOKIE['LOGGED_USER'])) {
    $loggedUser = $_COOKIE['LOGGED_USER'];
} elseif (!empty($_SESSION['LOGGED_USER'])) {
    $loggedUser = $_SESSION['LOGGED_USER'];
} else {
    $loggedUser = null;
}

use Core\model\modelManager\classes\DataBaseConnexion;

$dataBaseConnexion = new DataBaseConnexion;

use Core\model\modelManager\classes\DataBaseRequestsPDO;

$dataBaseRequestspdo = new DataBaseRequestsPDO($dataBaseConnexion);

use Core\model\modelSendDatasController\classes\UserRights;

$userRights = new UserRights;
$userRights->setLoggedUser($loggedUser);

use Core\model\modelSendDatasController\classes\ManagementUrl;

$urlManagement = new ManagementUrl;
$root = $urlManagement->urlRoot();
$currentUrl = $urlManagement->currentUrl();
$queryParams = $urlManagement->returnQueryParams();
/*
use Core\model\modelSendDatasController\classes\ManagementUrlTitle;

$titleUrlManagement = new ManagementUrlTitle;
$urlTitle = $titleUrlManagement->titleUrl();
//$explodeTitle=$GestionUrlTitre->explodeTitre2($urlTitle);
$numberTitle = $titleUrlManagement->nbTitle();
$rootTitle = $titleUrlManagement->firstTitle();
*/
use Core\model\modelSendDatasController\classes\ManagementBbCode;

$managementBbCode = new ManagementBbCode;

use Core\model\modelSendDatasController\classes\CountryLanguage;

$langageSelected = new CountryLanguage;
$countryLanguageAbbreviated = $langageSelected->countryLanguageAbbreviated();
$countryLanguageId = $langageSelected->countryLanguageId();

use Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

$pluginsIncludeFiles = new PluginsIncludeFiles;

use Core\model\modelSendDatasController\classes\Arrays;

$arrays = new Arrays;
$array = $arrays->filetotab("fichier.txt");
$tableau_config = $arrays->filetotab("fichier1.txt");
$tableau_pays_langue = $arrays->filetotab("langues_pays.txt");
$admin_traduction = $arrays->filetotab("admin_traduction.txt");
ob_start();
// Si un module est specifié, on regarde s'il existe
if (!empty($_GET['module'])) {
    $module = dirname(__FILE__) . '/modules/' . $_GET['module'] . '/';
    // Si l'action est specifiée, on l'utilise, sinon, on tente une action par défaut
    $action = (!empty($_GET['action'])) ? $_GET['action'] . '.php' : 'principal.php';
    // Si l'action existe, on l'exécute
    if (is_file($module . $action)) {
        include $module . $action;
        // Sinon, on affiche la page d'accueil !
    } else {
        include 'core/privates/src/php/principal_general.php';
    }
    // Module non specifié ou invalide ? On affiche la page d'accueil !
} else {
    include 'core/privates/src/php/principal_general.php';
}
// Fin de la tamporisation de sortie
$contenu = ob_get_clean();
include 'core/privates/src/includes/haut_principal.php';
echo $contenu;
?>
</body>
</html>