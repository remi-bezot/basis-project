<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales_prive.php';

$pageStaticTranslation = filetotab("../../../../traduction_statique_site.txt");

$pluginId=$_POST['plugin_id'];

$langageCountryAbbreviated=$_POST['langue_pays_abrege'];

$currentPage = 1;

if(!empty($_POST['page_courante']))
{
    $currentPageExplode = explode(',',$_POST['page_courante']);
    $currentPage = $currentPageExplode[0];
}

    $gestionPages=new PagesAdmin;
    $gestionPages->setLanguePaysAbrege($langageCountryAbbreviated);
    $gestionPages->setPageActuelle($currentPage);
    $gestionPages->setTraductionStatiquePages($pageStaticTranslation);
    $gestionPages->setPluginId($pluginId);
    $return =$gestionPages->afficherExtraitPagesAdmin();

echo json_encode($return);