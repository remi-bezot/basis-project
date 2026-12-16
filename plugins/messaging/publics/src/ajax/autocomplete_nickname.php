<?php

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';

use \Core\hybrid\src\model\classes\Filter;

$filter = new Filter;

use \Plugins\messaging\publics\src\model\classes\Messaging;

$messaging = new Messaging;
//si search pas vide
if (!empty($filter->filterDatas($_POST['search']))) {
    $explode = explode(',', $filter->filterDatas($_POST['search']));
    $countExplode = count($explode);

    if ($countExplode > 1) {
        $last = array_pop($explode);
        $countNewExplode = count($explode);
        $nbLast = strlen($last);
        $newArray[] = $explode;
    } else {
        $last = $explode[0];
        $nbLast = strlen($last);
        $countNewExplode = 1;
        unset($explode);
    }
} else {
    $explode = null;
    $countExplode = null;
    $nbLast = 0;
}

if ($nbLast >= 1) {
    $messaging->setArray($filter->checkDatas($_POST['search1']));
    if ($messaging->constructArray() !== null) {
        $newArray[] = $messaging->constructArray();
    }

    $messaging->setArray($filter->checkDatas($_POST['search2']));
    if ($messaging->constructArray() !== null) {
        $newArray[] = $messaging->constructArray();
    }

    if (!empty($newArray)) {
        $newTab = $filter->filterArrayMerge($newArray);
    }
    if (empty($newTab)) {
        $newTab = null;
    }
    $nbr = $nbLast + 1;
    $pattern = '%' . $last . '%';

    $messaging->setNewTab($newTab);
    $messaging->setPattern($pattern);
    $array = $messaging->autocompleteNicknameReturn();

    echo json_encode($array); // il n'y a plus qu'à convertir en JSON
}