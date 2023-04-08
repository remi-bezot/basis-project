<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';

$array = filetotab("../../../../fichier.txt");
$postUrl = $_POST['url_c'];
$group = $_POST['group'];

$LangueSelectionnee=new LangueSelectionnee;
$LangueSelectionnee->setTableau($array);
$LangueSelectionnee->setPostUrl($postUrl);
$LangueSelectionnee->setGroup($group);
$return=$LangueSelectionnee->paysSelectionneeFormulaireTraduction();

echo json_encode($return);