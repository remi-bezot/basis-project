<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$tableau = filetotab("../../../../fichier.txt");

$postUrl = $_POST['url_c'];

$LangueSelectionnee=new LangueSelectionnee;
$LangueSelectionnee->setTableau($tableau);
$LangueSelectionnee->setPostUrl($postUrl);
$retour=$LangueSelectionnee->langueSelectionneeFormulaire();

echo json_encode($retour);

?>