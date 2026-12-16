<?php

header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';

use Core\model\modelSendDatasController\classes\Arrays;

$arrays = new Arrays;

$array = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/fichier.txt");

use \Plugins\multiLanguage\publics\src\model\classes\CountryLanguage;

$countryLanguage = new CountryLanguage;
$countryLanguage->setArray($array);
$output = $countryLanguage->langueSelectionneeTraductionPublic();

echo json_encode($output);
