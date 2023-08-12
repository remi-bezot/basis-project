<?php
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/publics/src/php/includes_generales.php';

use \Core\hybrid\src\model\classes\Arrays ;
$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/fichier.txt");

use \Plugins\multiLanguage\publics\src\model\classes\LangueSelectionneePublic ;

$LangueSelectionnee=new LangueSelectionneePublic;
$LangueSelectionnee->setTableau($array);
$return=$LangueSelectionnee->langueSelectionneeTraductionPublic();

echo json_encode($return);