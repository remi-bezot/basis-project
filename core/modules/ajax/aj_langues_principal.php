<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';

$admin_traduction = filetotab("../../../../admin_traduction.txt");

$postUrl = $_POST['url_c'];

$countryLanguage = new LangueSelectionnee;
$countryLanguage->setArray($array);
$countryLanguage->setPostUrl($postUrl);
$retour = $countryLanguage->langueSelectionneeTraduction();

echo json_encode($retour); // il n'y a plus qu'à convertir en JSON