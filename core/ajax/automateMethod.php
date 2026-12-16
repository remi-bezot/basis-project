<?php

$output = "";

if (!empty($_POST['status'])) {
    include __DIR__ . '/../core/publics/src/php/includes_generales.php';
    $ManagementStructuralsFormate = '\Core\controller\classes\ManagementStructuralsController';
    $dicI = new Core\dic\classes\DIC;
    $dic = new Core\dic\classes\DIC;
    $path = $dicI->createPath($_POST);
    $PluginReactivate = $dic->resolveDependance($ManagementStructuralsFormate);
    if ($_POST['status'] === "1") {
        $output .= $PluginReactivate->automateMethodHidde();
    } elseif ($_POST['status'] === "2") {
        $output .= $PluginReactivate->automateMethodShow();
    }
    echo json_encode($output);
}