<?php
header('content-type: text/html; charset=utf-8');
include '../../../../includes_generales.php';
$tableau = filetotab("../../../../admin_traduction.txt");

$postUrl = $_POST['url_c'];

$LangueSelectionnee=new LangueSelectionnee;
$LangueSelectionnee->setTableau($tableau);
$LangueSelectionnee->setPostUrl($postUrl);
$retour=$LangueSelectionnee->paysSelectionneeTraduction();

echo json_encode($retour);

?>