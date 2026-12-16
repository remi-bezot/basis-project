<?php

header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'] . '/core/privates/src/php/includes_generales_prive.php';

use Core\model\modelSendDatasController\classes\Arrays;

$arrays = new Arrays;
$pageStaticTranslation = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_site.txt");

$pluginId = $_POST['plugin_id'];

$countryLanguageAbbreviated = $_POST['langue_pays_abrege'];

$currentPage = 1;

if (!empty($_POST['page_courante'])) {
    $currentPageExplode = explode(',', $_POST['page_courante']);
    $currentPage = $currentPageExplode[0];
}

use \Plugins\website\privates\src\model\classes\Pages;

$pages = new Pages;
$pages->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
$pages->setCurrentPage($currentPage);
$pages->setPageStaticTranslation($pageStaticTranslation);
$pages->setPluginId($pluginId);
$output = $pages->afficherExtraitPagesAdmin();

echo json_encode($output);
