<?php
//interface translation
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/private/src/php/includes_generales_prive.php';

use \Core\hybrid\src\model\Arrays ;
$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/admin_traduction.txt");

$postCountryLangage = $_POST['url_c'];

use \Plugins\multiLanguage\private\src\model\LangueSelectionneeAdmin ;

$LangueSelectionnee=new LangueSelectionneeAdmin;
$LangueSelectionnee->setTableau($array);
$LangueSelectionnee->setPostUrl($postCountryLangage);
$return=$LangueSelectionnee->langueSelectionneeTraductionAdmin();

echo json_encode($return);