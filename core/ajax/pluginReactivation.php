<?php

$return = "";
if (!empty($_POST['action'])) {
    include $_SERVER['DOCUMENT_ROOT'] . '../core/publics/src/php/includes_generales.php';
    $PluginManagementController = '\Core\controller\classes\PluginsManagementController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    if ($_POST['action'] === 'submitReactivation') {
        $PluginReactivate = $dic->resolveDependance($PluginManagementController);
        $return .= $PluginReactivate->reactivatePlugin();
        echo json_encode($return);
    } elseif ($_POST['action'] === 'submitReactivationConfirm') {
        $PluginReactivate = $dic->resolveDependance($PluginManagementController);
        $array['return'] = $PluginReactivate->reactivatePluginConfirmReturn();
        $array['status'] = $PluginReactivate->reactivatePluginConfirmStatus();
        echo json_encode($array);
    }
    
}