<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales_prive.php';
$db = PDO2::getInstance();

$traduction_statique_pages = filetotab("../../../../traduction_statique_site.txt");

$plugin_id=$_POST['plugin_id'];

$retour = '';

$langue_pays_abrege=$_POST['langue_pays_abrege'];

$page_actuelle = 1;

if(!empty($_POST['page_courante']))
{
    $page_courante = explode(',',$_POST['page_courante']);
    $page_actuelle = $page_courante[0];
}

    $gestionPages=new PagesAdmin;
    $gestionPages->setLanguePaysAbrege($langue_pays_abrege);
    $gestionPages->setPageActuelle($page_actuelle);
    $gestionPages->setTraductionStatiquePages($traduction_statique_pages);
    $gestionPages->setPluginId($plugin_id);
    $retour_d =$gestionPages->afficherExtraitPagesAdmin();

echo json_encode($retour_d); // il n'y a plus qu'à convertir en JSON