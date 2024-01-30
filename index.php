<?php

session_start();
include 'core/publics/src/php/includes_generales.php';
if (!empty($_COOKIE['LOGGED_USER'])) {
    $loggedUser = $_COOKIE['LOGGED_USER'];
} elseif (!empty($_SESSION['LOGGED_USER'])) {
    $loggedUser = $_SESSION['LOGGED_USER'];
} else {
    $loggedUser = null;
}

use \Core\hybrid\src\model\classes\Filter;

$filter = new Filter;

use \Core\hybrid\src\modelManager\classes\DataBaseConnexion;

$dataBaseConnexion = new DataBaseConnexion;

use \Core\hybrid\src\modelManager\classes\DataBaseRequestsPDO;

$dataBaseRequestsPdo = new DataBaseRequestsPDO($dataBaseConnexion);

use \Core\hybrid\src\model\classes\ManagementUrl;

$urlManagement = new ManagementUrl;
$root = $urlManagement->urlRoot();
$currentUrl = $urlManagement->currentUrl();
$queryParams = $urlManagement->decompositionUrlServerConcatenation();

use \Core\hybrid\src\model\classes\ManagementUrlTitle;

$titleUrlManagement = new ManagementUrlTitle;
$urlTitle = $titleUrlManagement->urlTitle();
$numberTitle = $titleUrlManagement->nbTitle();
$rootTitle = $titleUrlManagement->explodeTitleRoot();

use \Core\publics\src\model\classes\FormatingText;

$textFormatting = new FormatingText;

use \Core\hybrid\src\model\classes\ManagementBbCode;

$bbcodeManagement = new ManagementBbCode;

use \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage;

$languageSelected = new CountryLanguage;
$countryLanguageAbbreviated = $languageSelected->countryLanguageAbbreviated();
$countryLanguageId = $languageSelected->countryLanguageId();

use \Core\hybrid\src\model\classes\UserRights;

$userRights = new UserRights;
$userRights->setLoggedUser($loggedUser);

use \Core\publics\views\MenuView;

$menuView = new MenuView;
$menuView->setLoggedUser($loggedUser);

use \Core\publics\src\model\classes\PluginsIncludeFiles;
use \Core\hybrid\src\model\classes\Arrays;

$arrays = new Arrays;
$array = $arrays->filetotab("fichier.txt");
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
if (isset($_SESSION['sauvegarde'])) {
    $_POST = $_SESSION['sauvegarde'];
    $_FILES = $_SESSION['sauvegardeFILES'];

    unset($_SESSION['sauvegarde'], $_SESSION['sauvegardeFILES']);
}
ob_start();
if (!empty($_GET['module'])) {
    $module = dirname(__FILE__) . '/modules/' . $_GET['module'] . '/';
    $action = (!empty($_GET['action'])) ? $_GET['action'] . '.php' : 'index.php';
    if (is_file($module . $action)) {
        include $module . $action;
    }
}
$content = ob_get_clean();
include 'core/publics/src/includes/head.php';
include 'core/publics/src/includes/header.php';
echo"<div id = 'center'>";

use Core\hybrid\src\model\classes\Plugins;

$plugins = new Plugins;
$pluginId = $plugins->pluginsId();
$menuView->setMenuDisposition(5);
$menuView->setPluginId($pluginId);
echo $menuView->menuShow("navDiv4", "liClassSubmenu4", "ulClassMenu4", "liClassMenu4");
if (empty($valeur_index)) {
    if ($titleUrlManagement->nbTitle() == 0) {
        $includeFilesSystemPlugins = new PluginsIncludeFiles;
        $includeFilesSystemPlugins->setSitePart(1);
        $includeFilesSystemPlugins->setStructuralDivision(9);
        $includeFilesSystemPlugins->setTypesExtension(3);
        $includeFilesSystemPlugins->setUrl($urlTitle);
        if (!empty($_POST['plugin_id'])) {
            $includeFilesSystemPlugins->setPluginId($pluginPostId);
        }
        [$finalValue, $typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

        if (!empty($finalValue)) {
            foreach ($finalValue as $key => $value) {
                if ($typeExtension[$key] == 3) {
                    if (!empty($includes) && $includes == $value) {
                        include'' . ($includes) . '';
                    } else {
                        include'' . ($value) . '';
                    }
                }
            }
            unset($value);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        } elseif (!empty($includes)) {
            include'' . ($includes) . '';
        }
    } else {
        $includeFilesSystemPlugins = new PluginsIncludeFiles;
        $includeFilesSystemPlugins->setSitePart(1);
        $includeFilesSystemPlugins->setStructuralDivision(4);
        $includeFilesSystemPlugins->setTypesExtension(3);
        $includeFilesSystemPlugins->setUrl($urlTitle);
        if (!empty($_POST['plugin_id'])) {
            $includeFilesSystemPlugins->setPluginId($pluginPostId);
        }
        [$finalValue, $typeExtension] = $includeFilesSystemPlugins->elementsPlugin();
        if (!empty($finalValue)) {
            foreach ($finalValue as $key => $value) {
                if ($typeExtension[$key] == 3) {
                    if (!empty($includes) && $includes == $value) {
                        include'' . ($includes) . '';
                    } else {
                        include'' . ($value) . '';
                    }
                }
            }
            unset($value);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        } elseif (!empty($includes)) {
            include'' . ($includes) . '';
        }
    }
} else {
    echo $content;
}
echo"</div>";
include 'core/publics/src/includes/footer.php';
include 'core/publics/src/includes/foot.php';
