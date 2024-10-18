<?php

$return = "";
if (!empty($_POST['action'])) {
    include $_SERVER['DOCUMENT_ROOT'] . '../core/publics/src/php/includes_generales.php';
    $PluginManagementController = '\Core\controller\classes\PluginsManagementController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    $PluginReactivate = $dic->resolveDependance($PluginManagementController);
    $return .= $PluginReactivate->managementPluginsSelected();
    echo json_encode($return);
}