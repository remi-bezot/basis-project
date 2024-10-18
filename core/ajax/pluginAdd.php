<?php

$return = "";
if (!empty($_POST['action'])) {
    //var_dump($_POST);
    include $_SERVER['DOCUMENT_ROOT'] . '../core/publics/src/php/includes_generales.php';
    $PluginManagementController = '\Core\controller\classes\PluginsManagementController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    if ($_POST['action'] === 'submitAddPlugin') {
        $PluginDesactivate = $dic->resolveDependance($PluginManagementController);
        $return .= $PluginDesactivate->addNewPluginSubmit();
        echo json_encode($return);
    } elseif ($_POST['action'] === 'returnAddPlugin') {
        $PluginDesactivate = $dic->resolveDependance($PluginManagementController);
        $return = $PluginDesactivate->addNewPlugins();
        echo json_encode($return);
    }
}