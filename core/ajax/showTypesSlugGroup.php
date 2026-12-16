<?php

$output = "";
$post = "";

if (!empty($_POST)) {
    $post = $_POST;
}
include __DIR__ . '/../core/publics/src/php/includes_generales.php';
$ManagementStructuralsFormate = '\Core\controller\classes\ManagementStructuralsController';
$dicI = new Core\dic\classes\DIC;
$dic = new Core\dic\classes\DIC;
$path = $dicI->createPath($post);
$PluginReactivate = $dic->resolveDependance($ManagementStructuralsFormate);

$output .= $PluginReactivate->managementTypeSlugGroupShow();
echo json_encode($output);