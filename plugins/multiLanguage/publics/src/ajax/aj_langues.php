<?php
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/public/src/php/includes_generales.php';

use \Core\hybrid\src\model\DataBaseRequestsPDO ;
$db = new DataBaseRequestsPDO;

use \Core\hybrid\src\model\Arrays ;
$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/fichier.txt");

$postUrl = $_POST['url_c'];

use \Plugins\multiLanguage\public\src\model\LangueSelectionneePublic ;

$LangueSelectionnee=new LangueSelectionneePublic;
$LangueSelectionnee->setTableau($array);
$LangueSelectionnee->setPostUrl($postUrl);
$return=$LangueSelectionnee->langueSelectionneeTraductionPublic();

echo json_encode($return);