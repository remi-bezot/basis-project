<?php

$output = "";
if (!empty($_POST['action'])) {
    //var_dump($_POST);
    include __DIR__ . '/../core/publics/src/php/includes_generales.php';
    $PluginManagementController = '\Core\controller\classes\PluginsManagementController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    if ($_POST['action'] === 'submitAddPlugin') {
        $PluginDesactivate = $dic->resolveDependance($PluginManagementController);
        $output .= $PluginDesactivate->addNewPluginSubmit();
        echo json_encode($output);
    } elseif ($_POST['action'] === 'returnAddPlugin') {
        $PluginDesactivate = $dic->resolveDependance($PluginManagementController);
        $output = $PluginDesactivate->addNewPlugins();
        echo json_encode($output);
    }
}