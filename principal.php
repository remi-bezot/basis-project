<?php
include 'includes_generales_prive.php';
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
$db = PDO2::getInstance();
$dataBaseConnexion = new DataBaseConnexion;
$dataBaseRequestspdo = new DataBaseRequestsPDO($dataBaseConnexion);
$userRights=new UserRights;
$userRights->setLoggedUser($loggedUser);

$GestionUrl = new GestionUrl;
$GestionUrlTitre = new GestionUrlTitre;
$LangueSelectionnee = new LangueSelectionnee();
$gestionbbcode = new GestionBbCode;

$var_titre_url=$GestionUrlTitre->titreUrl();

$explode_titre=$GestionUrlTitre->explodeTitre2($var_titre_url);
$nb_titre=$GestionUrlTitre->nbTitre($explode_titre);
$racine=$GestionUrl->urlRacine();
$racine_titre=$GestionUrlTitre->explodeTitreRacine($var_titre_url);

$url_en_cours=$GestionUrl->urlEnCours();

$query_params=$GestionUrl->decompositionUrlServerConcatenation();

$langueSelectionnee = new LangueSelectionnee;
$langue_pays_abrege = $langueSelectionnee->langueSelectionneePaysLanguesAbregeDisplay();
$langue_pays_id = $langueSelectionnee->langueSelectionneePaysLanguesIdDisplay();

$inclusionfichierssystemeplugins = new InclusionFichiersSystemePlugins;

$tableau = filetotab("fichier.txt");
$tableau_config = filetotab("fichier1.txt");
$tableau_pays_langue = filetotab("langues_pays.txt");
$admin_traduction = filetotab("admin_traduction.txt");

ob_start();

// Si un module est specifié, on regarde s'il existe
if(!empty($_GET['module']))
{
    $module = dirname(__FILE__).'/modules/'.$_GET['module'].'/';
    // Si l'action est specifiée, on l'utilise, sinon, on tente une action par défaut
    $action = (!empty($_GET['action'])) ? $_GET['action'].'.php' : 'principal.php';
    // Si l'action existe, on l'exécute
    if (is_file($module.$action))
    {
        include $module.$action;
	// Sinon, on affiche la page d'accueil !
    }
    else
    {
        include 'plugins/structure_base/prive/php/principal_general.php';
    }
    // Module non specifié ou invalide ? On affiche la page d'accueil !
}
else
{
    include 'plugins/structure_base/prive/php/principal_general.php';
}
// Fin de la tamporisation de sortie
$contenu = ob_get_clean();
include 'plugins/structure_base/prive/includes/haut_principal.php';
echo $contenu;
?>
</body>
</html>