<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';

$array = filetotab("../../../../admin_traduction.txt");

$postUrl = $_POST['url_c'];

$LangueSelectionnee=new LangueSelectionnee;
$LangueSelectionnee->setTableau($array);
$LangueSelectionnee->setPostUrl($postUrl);
$return=$LangueSelectionnee->langueSelectionneeTraduction();

echo json_encode($return);