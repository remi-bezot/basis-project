<?php
//interface translation
header('content-type: text/html; charset=utf-8');
include $_SERVER['DOCUMENT_ROOT'].'/core/privates/src/php/includes_generales_prive.php';

use \Core\hybrid\src\model\classes\Arrays ;
$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/admin_traduction.txt");

//$postUrl = $_POST['url_c'];

$countryLanguage=new \Plugins\multiLanguage\privates\src\model\classes\CountryLanguage();
$countryLanguage->setArray($array);
//$LangueSelectionnee->setPostUrl($postUrl);
$output=$countryLanguage->countriesTranslationInterface();

echo json_encode($output);