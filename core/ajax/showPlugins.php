<?php

$output = "";
if (!empty($_POST['action'])) {
    include __DIR__ . '/../core/publics/src/php/includes_generales.php';
    $PluginManagementController = '\Core\controller\classes\PluginsManagementController';
    $dicCreatePath = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicCreatePath->createPath($_POST);
    $PluginReactivate = $dic->resolveDependance($PluginManagementController);
    $output .= $PluginReactivate->managementPluginsSelected();
    echo json_encode($output);
}