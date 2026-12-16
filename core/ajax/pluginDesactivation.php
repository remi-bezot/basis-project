<?php

$output = "";
if (!empty($_POST['action'])) {
    include __DIR__ . '/../core/publics/src/php/includes_generales.php';
    $PluginManagementController = '\Core\controller\classes\PluginsManagementController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    if ($_POST['action'] === 'submitDesactivation') {
        $PluginDesactivate = $dic->resolveDependance($PluginManagementController);
        $output .= $PluginDesactivate->desactivatePlugin();
        echo json_encode($output);
    } elseif ($_POST['action'] === 'submitDesactivationConfirm') {
        $PluginDesactivate = $dic->resolveDependance($PluginManagementController);
        $array['return'] = $PluginDesactivate->desactivatePluginConfirmReturn();
        $array['status'] = $PluginDesactivate->desactivatePluginConfirmStatus();
        echo json_encode($array);
    }
    
}