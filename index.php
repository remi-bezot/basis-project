<?php
include 'includes_generales.php';
session_start();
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
$dataBaseRequests = new DataBaseRequests($db);
$dataBaseRequestspdo = new DataBaseRequestsPDO($dataBaseConnexion);

$userRights = new UserRights;
$userRights->setLoggedUser($loggedUser);
$GestionUrl = new GestionUrl;
$GestionUrlTitre = new GestionUrlTitre;
$LangueSelectionnee = new LangueSelectionnee();
$FormatageTextes = new FormatageTextes;

$gestionbbcode = new GestionBbCode;

$var_titre_url=$GestionUrlTitre->titreUrl();

$explode_titre=$GestionUrlTitre->explodeTitre2($var_titre_url);
$nb_titre=$GestionUrlTitre->nbTitre($explode_titre);
$racine=$GestionUrl->urlRacine();
$racine_titre=$GestionUrlTitre->explodeTitreRacine($var_titre_url);

$url_en_cours=$GestionUrl->urlEnCours();

$query_params=$GestionUrl->decompositionUrlServerConcatenation();

$langue_pays_abrege = $LangueSelectionnee->langueSelectionneePaysLanguesAbregeDisplay();
$langue_pays_id = $LangueSelectionnee->langueSelectionneePaysLanguesIdDisplay();
$menuView = new MenuView;
$menuView->setLanguePaysAbrege($langue_pays_abrege);
$menuView->setLoggedUser($loggedUser);

$tableau = filetotab("fichier.txt");
$tableau_config = filetotab("pages_config.txt");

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

	if (is_file($module.$action))
    {
		include $module.$action;
	}
}

$contenu = ob_get_clean();
include 'plugins/structure_base/public/includes/head.php';
include 'plugins/structure_base/public/includes/header.php';

echo"<div id = 'center'>";
$plugins=new Plugins;
$pluginId = $plugins->getPluginsId();

$menuView->setMenuDisposition(4);
$menuView->setPluginId($pluginId);
echo $menuView->affichageMenu("navDiv4","liClassSubmenu4","ulClassMenu4","liClassMenu4");
if(empty($valeur_index))
{
    if($nb_titre == 0)
    {
        $inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins();
        $inclusionfichierssystemeplugins->setPartieSite(1);
		$inclusionfichierssystemeplugins->setDecoupageStructurel(9);
		$inclusionfichierssystemeplugins->setTypesExtension(3);
                $inclusionfichierssystemeplugins->setUrl($var_titre_url);
                if(!empty($_POST['plugin_id']))
                {
                    $inclusionfichierssystemeplugins->setPluginId($plugin_id_post);
                }

        [$valeur_finale,$types_extension] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($valeur_finale))
        {
            
            foreach($valeur_finale as $key=>$valeur)
            {
                if($types_extension[$key] == 3)
                {
                    if(!empty($includes) && $includes == $valeur)
                    {
                        include''.($includes).'';
                    }
                    else
                    {
                        include''.($valeur).'';
                    }
                }
            }
            
            unset($valeur);
            unset($valeur_finale);
            unset($types_extension);
            unset($key);
        }
        elseif(!empty($includes))
        {
            include''.($includes).'';
        }
    }
    else
    {
        $inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins();
        $inclusionfichierssystemeplugins->setPartieSite(1);
	$inclusionfichierssystemeplugins->setDecoupageStructurel(4);
	$inclusionfichierssystemeplugins->setTypesExtension(3);
        $inclusionfichierssystemeplugins->setUrl($var_titre_url);
        if(!empty($_POST['plugin_id']))
        {
            $inclusionfichierssystemeplugins->setPluginId($plugin_id_post);
        }

        [$valeur_finale,$types_extension] = $inclusionfichierssystemeplugins->elementsPlugin();

        if(!empty($valeur_finale))
        {
            foreach($valeur_finale as $key=>$valeur)
            {
                if($types_extension[$key] == 3)
                {
                    if(!empty($includes) && $includes == $valeur)
                    {
                        include''.($includes).'';
                    }
                    else
                    {
                        include''.($valeur).'';
                    }
                }
            }
            unset($valeur);
            unset($valeur_finale);
            unset($types_extension);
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
    echo $contenu;
}
echo"</div>";
include 'plugins/structure_base/public/includes/footer.php';
include 'plugins/structure_base/public/includes/foot.php';