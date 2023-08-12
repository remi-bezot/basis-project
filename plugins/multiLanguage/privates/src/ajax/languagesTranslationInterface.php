<?php
//interface translation
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/privates/src/php/includes_generales_prive.php';

use \Core\hybrid\src\model\classes\Arrays ;
$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/admin_traduction.txt");

//$postCountryLangage = $_POST['url_c'];

use \Plugins\multiLanguage\privates\src\model\classes\LangueSelectionneeAdmin ;

$LangueSelectionnee=new LangueSelectionneeAdmin;
$LangueSelectionnee->setTableau($array);
//$LangueSelectionnee->setPostUrl($postCountryLangage);
$return=$LangueSelectionnee->languagesTranslationInterface();

echo json_encode($return);