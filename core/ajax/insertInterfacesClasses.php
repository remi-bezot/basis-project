<?php

$return = "";
if (!empty($_POST['action'])) {
    include $_SERVER['DOCUMENT_ROOT'] . '../core/publics/src/php/includes_generales.php';
    $ManagementStructuralsFormate = '\Core\controller\classes\ManagementStructuralsController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    $PluginReactivate = $dic->resolveDependance($ManagementStructuralsFormate);

    $return .= $PluginReactivate->insertInterfacesClasses();
    echo json_encode($return);
}