<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';

$array = filetotab("../../../../fichier.txt");
$postUrl = $_POST['url_c'];

$LangueSelectionnee=new LangueSelectionnee;
$LangueSelectionnee->setTableau($array);
$LangueSelectionnee->setPostUrl($postUrl);
$return=$LangueSelectionnee->paysSelectionneeFormulaire();

echo json_encode($return);