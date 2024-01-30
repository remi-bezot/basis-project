<?php

use \Core\hybrid\src\model\classes\Arrays;

$arrays = new Arrays;
$arrayConfiguration = $arrays->filetotab("pages_config.txt");
if (!empty($arrayConfiguration['titre_general'][$countryLanguageAbbreviated])) {
    $tableauconfig_lptg = $arrayConfiguration['titre_general'][$countryLanguageAbbreviated];
    echo"<h1 class='titre_general'>$tableauconfig_lptg</h1></div>";
}