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

use Core\model\modelSendDatasController\classes\ManagementUrl;

$urlManagement = new ManagementUrl;
$root = $urlManagement->urlRoot();
$currentUrl = $urlManagement->currentUrl();
$queryParams = $urlManagement->returnQueryParams();

use Core\model\modelSendDatasController\classes\ManagementUrlTitle;

$titleUrlManagement = new ManagementUrlTitle;
$urlTitle = $titleUrlManagement->urlTitle();
$numberTitle = $titleUrlManagement->nbTitle();
$rootTitle = $titleUrlManagement->firstTitle();

use Core\model\modelSendDatasController\classes\FormatingText;

$textFormatting = new FormatingText;

use Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage;

$languageSelected = new CountryLanguage;
$countryLanguageAbbreviated = $languageSelected->countryLanguageAbbreviated();
$countryLanguageId = $languageSelected->countryLanguageId();

use Core\model\modelSendDatasController\classes\UserRights;

$userRights = new UserRights;
$userRights->setLoggedUser($loggedUser);

use Core\model\modelSendDatasController\classes\PluginsIncludeFiles;
use Core\model\modelSendDatasController\classes\Arrays;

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

use Core\model\modelSendDatasController\classes\Plugins;

$plugins = new Plugins;
$pluginId = $plugins->pluginsId();

use Core\controller\classes\MenuController;

/*
$menu = new MenuController();
$menu->setLoggedUser($loggedUser);
$menu->setMenuDisposition(5);
$menu->setPluginId($pluginId);
//echo $menu->menuShow("navDiv4", "liClassSubmenu4", "ulClassMenu4", "liClassMenu4");
echo $menu->menuShow();
unset($menu);
*/
use Core\dic\classes\DicMenu;
$menu = new DicMenu();
            echo $menu->render();
            unset($menu);
if (empty($valeur_index)) {
    if ($titleUrlManagement->nbTitle() == 0) {
        $pluginsIncludeFiles = new PluginsIncludeFiles;
        $pluginsIncludeFiles->setSitePart(1);
        $pluginsIncludeFiles->setStructuralDivision(9);
        $pluginsIncludeFiles->setTypesExtension(3);
        $pluginsIncludeFiles->setUrl($urlTitle);
        if (!empty($_POST['plugin_id'])) {
            $pluginsIncludeFiles->setPluginId($pluginPostId);
        }
        [$finalValue, $typeExtension] = $pluginsIncludeFiles->elementsPlugin();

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
        $pluginsIncludeFiles = new PluginsIncludeFiles;
        $pluginsIncludeFiles->setSitePart(1);
        $pluginsIncludeFiles->setStructuralDivision(4);
        $pluginsIncludeFiles->setTypesExtension(3);
        $pluginsIncludeFiles->setUrl($urlTitle);
        if (!empty($_POST['plugin_id'])) {
            $pluginsIncludeFiles->setPluginId($pluginPostId);
        }
        [$finalValue, $typeExtension] = $pluginsIncludeFiles->elementsPlugin();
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
