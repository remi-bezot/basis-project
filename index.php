<?php

session_start();
include __DIR__ . '/core/publics/src/php/includes_generales.php';

$dicI = new Core\dic\classes\DIC;
$path = $dicI->createPath();
if (!empty($_COOKIE['LOGGED_USER'])) {
    $loggedUser = $_COOKIE['LOGGED_USER'];
} elseif (!empty($_SESSION['LOGGED_USER'])) {
    $loggedUser = $_SESSION['LOGGED_USER'];
} else {
    $loggedUser = null;
}
$PluginsIncludeFilesController = 'Core\controller\classes\PluginsIncludeFilesController';
$dic = new Core\dic\classes\DIC;
$urlManagement = $dic->resolveDependance("Core\model\modelSendDatasController\classes\ManagementUrl");
$root = $urlManagement->urlRoot();
//$home = $urlManagement->isHomePage();
//$urlTitle = $urlManagement->groupPagePart();

$key = '\Core\model\modelSendDatasController\classes\CountryLanguage';

//$dic = new \Core\dic\classes\DIC();
$languageSelected = $dic->getInstance($key);
$countryLanguageAbbreviated = $languageSelected->countryLanguageAbbreviated();
$countryLanguageId = $languageSelected->countryLanguageId();
/*
  use Core\model\modelSendDatasController\classes\UserRights;

  $userRights = new UserRights;
  $userRights->setLoggedUser($loggedUser);
 */

use Core\model\modelSendDatasController\classes\Arrays;

$arrays = new Arrays;
$array = $arrays->filetotab("fichier.txt");
/*
  if (!empty($_POST) OR !empty($_FILES)) {
  $_SESSION['sauvegarde'] = $_POST;
  $_SESSION['sauvegardeFILES'] = $_FILES;
  $fichierActuel = $_SERVER['PHP_SELF'];
  if (!empty($_SERVER['QUERY_STRING'])) {
  $fichierActuel .= '?' . $_SERVER['QUERY_STRING'];
  }
  header('Location: ' . $fichierActuel);
  exit;
  }
 */
if (isset($_SESSION['sauvegarde'])) {
    $_POST = $_SESSION['sauvegarde'];
    $_FILES = $_SESSION['sauvegardeFILES'];

    unset($_SESSION['sauvegarde'], $_SESSION['sauvegardeFILES']);
}

ob_start();
if (!empty($_GET['controleur'])) {
    $module = dirname(__FILE__) . '/modules/' . $_GET['controleur'] . '/';
    $action = (!empty($_GET['action'])) ? $_GET['action'] . '.php' : 'index.php';
    if (is_file($module . $action)) {
        include $module . $action;
    }
}
$content = ob_get_clean();
ob_start();
include 'core/publics/src/includes/head.php';
include 'core/publics/src/includes/header.php';
echo"<div id = 'center'>";

$menu->setMenuDisposition(5);
echo $menu->render();

$routeur = $dic->resolveDependance('\Core\routeur\Routeur');
$rout = $routeur->routeur();

$Plugins = 'Core\model\modelSendDatasController\classes\Plugins';

$plugins = $dic->resolveDependance($Plugins);
//$pluginId = $plugins->pluginsId();

    echo $content;

echo"</div>";
include 'core/publics/src/includes/footer.php';
include 'core/publics/src/includes/foot.php';
$content2 = ob_get_clean();
echo $content2;