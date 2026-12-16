<?php

$output = "";
if (!empty($_POST['action'])) {
    include __DIR__ . '/../core/publics/src/php/includes_generales.php';
    $ManagementStructuralsFormate = '\Core\controller\classes\ManagementStructuralsController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    $PluginReactivate = $dic->resolveDependance($ManagementStructuralsFormate);

    $output .= $PluginReactivate->insertInterfacesClasses();
    echo json_encode($output);
}