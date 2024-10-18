<?php

$return = "";
$post = "";

if (!empty($_POST)) {
    $post = $_POST;
}
include $_SERVER['DOCUMENT_ROOT'] . '../core/publics/src/php/includes_generales.php';
$ManagementStructuralsFormate = '\Core\controller\classes\ManagementStructuralsController';
$dicI = new Core\dic\classes\DIC;
$dic = new Core\dic\classes\DIC;
$path = $dicI->createPath($post);
$PluginReactivate = $dic->resolveDependance($ManagementStructuralsFormate);

$return .= $PluginReactivate->managementTypeSlugGroupShow();
echo json_encode($return);