<?php
session_start();
use Plugins\StructureBase\Public\Classes ;
require 'vendor/autoload.php';
include 'includes_generales.php';

if(!empty($_COOKIE['LOGGED_USER']))
{
   $loggedUser = $_COOKIE['LOGGED_USER'];
}
elseif(!empty($_SESSION['LOGGED_USER']))
{
    $loggedUser = $_SESSION['LOGGED_USER'];
}
else
{
    $loggedUser = null;
}

$filter=new Filter;
$db = PDO2::getInstance();
$dataBaseConnexion = new DataBaseConnexion;
//$dataBaseRequests = new StructureBase\public\classes\DataBaseRequests($db);
$dataBaseRequestsPdo = new StructureBase\mixte\classes\DataBaseRequestsPDO($dataBaseConnexion);

$userRights = new UserRights;
$userRights->setLoggedUser($loggedUser);

$urlManagement = new GestionUrl;
$root=$urlManagement->urlRacine();
$currentUrl=$urlManagement->urlEnCours();
$queryParams=$urlManagement->decompositionUrlServerConcatenation();

$titleUrlManagement = new GestionUrlTitre;
$urlTitle=$titleUrlManagement->titreUrl();
$explodeTitle=$titleUrlManagement->explodeTitre2($urlTitle);
$numberTitle=$titleUrlManagement->nbTitre($explodeTitle);
$rootTitle=$titleUrlManagement->explodeTitreRacine($urlTitle);

$langageSelected = new LangueSelectionnee();
$langageCountryAbbreviated = $langageSelected->langueSelectionneePaysLanguesAbregeDisplay();
$langageCountryId = $langageSelected->langueSelectionneePaysLanguesIdDisplay();

$textFormatting = new FormatageTextes;

$bbcodeManagement = new GestionBbCode;

$menuView = new MenuView;
$menuView->setLanguePaysAbrege($langageCountryAbbreviated);
$menuView->setLoggedUser($loggedUser);

$array = filetotab("fichier.txt");
$arrayConfiguration = filetotab("pages_config.txt");

if(!empty($_POST) OR !empty($_FILES))
{
    $_SESSION['sauvegarde'] = $_POST ;
    $_SESSION['sauvegardeFILES'] = $_FILES ;

    $fichierActuel = $_SERVER['PHP_SELF'] ;

    if(!empty($_SERVER['QUERY_STRING']))
    {
        $fichierActuel .= '?' . $_SERVER['QUERY_STRING'] ;
    }

    header('Location: ' . $fichierActuel);
    exit;
}

if(isset($_SESSION['sauvegarde']))
{
    $_POST = $_SESSION['sauvegarde'] ;
    $_FILES = $_SESSION['sauvegardeFILES'] ;

    unset($_SESSION['sauvegarde'], $_SESSION['sauvegardeFILES']);
}

ob_start();

if (!empty($_GET['module']))
{
    $module = dirname(__FILE__).'/modules/'.$_GET['module'].'/';
    $action = (!empty($_GET['action'])) ? $_GET['action'].'.php' : 'index.php';

    if(is_file($module.$action))
    {
        include $module.$action;
    }
}

$content = ob_get_clean();
include 'plugins/structure_base/public/includes/head.php';
include 'plugins/structure_base/public/includes/header.php';

echo"<div id = 'center'>";
$plugins=new Plugins;
$pluginId = $plugins->getPluginsId();

$menuView->setMenuDisposition(5);
$menuView->setPluginId($pluginId);
echo $menuView->affichageMenu("navDiv4","liClassSubmenu4","ulClassMenu4","liClassMenu4");
if(empty($valeur_index))
{
    if($numberTitle == 0)
    {
        $includeFilesSystemPlugins = new InclusionFichiersSystemePlugins();
        $includeFilesSystemPlugins->setPartieSite(1);
	$includeFilesSystemPlugins->setDecoupageStructurel(9);
	$includeFilesSystemPlugins->setTypesExtension(3);
        $includeFilesSystemPlugins->setUrl($urlTitle);
        if(!empty($_POST['plugin_id']))
        {
            $includeFilesSystemPlugins->setPluginId($pluginPostId);
        }

        [$finalValue,$typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$value)
            {
                if($typeExtension[$key] == 3)
                {
                    if(!empty($includes) && $includes == $value)
                    {
                        include''.($includes).'';
                    }
                    else
                    {
                        include''.($value).'';
                    }
                }
            }

            unset($value);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        }
        elseif(!empty($includes))
        {
            include''.($includes).'';
        }
    }
    else
    {
        $includeFilesSystemPlugins = new InclusionFichiersSystemePlugins();
        $includeFilesSystemPlugins->setPartieSite(1);
	$includeFilesSystemPlugins->setDecoupageStructurel(4);
	$includeFilesSystemPlugins->setTypesExtension(3);
        $includeFilesSystemPlugins->setUrl($urlTitle);
        if(!empty($_POST['plugin_id']))
        {
            $includeFilesSystemPlugins->setPluginId($pluginPostId);
        }

        [$finalValue,$typeExtension] = $includeFilesSystemPlugins->elementsPlugin();

        if(!empty($finalValue))
        {
            foreach($finalValue as $key=>$value)
            {
                if($typeExtension[$key] == 3)
                {
                    if(!empty($includes) && $includes == $value)
                    {
                        include''.($includes).'';
                    }
                    else
                    {
                        include''.($value).'';
                    }
                }
            }
            unset($value);
            unset($finalValue);
            unset($typeExtension);
            unset($key);
        }
        elseif(!empty($includes))
        {
            include''.($includes).'';
        }
    }
}
else
{
    echo $content;
}
echo"</div>";
include 'plugins/structure_base/public/includes/footer.php';
include 'plugins/structure_base/public/includes/foot.php';