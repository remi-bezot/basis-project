<?php
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/privates/src/php/includes_generales_prive.php';

use \Core\hybrid\src\model\classes\Arrays ;
$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/admin_traduction.txt");
$postUrl = $_POST['url_c'];
$group = $_POST['group'];

use \Plugins\multiLanguage\privates\src\model\classes\LangueSelectionneeAdmin ;

$LangueSelectionnee=new LangueSelectionneeAdmin;
$LangueSelectionnee->setTableau($array);
$LangueSelectionnee->setPostUrl($postUrl);
$LangueSelectionnee->setGroup($group);
$return=$LangueSelectionnee->CountriesTranslationForm();

echo json_encode($return);