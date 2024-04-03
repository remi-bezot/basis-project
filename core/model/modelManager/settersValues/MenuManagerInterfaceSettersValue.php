<?php

namespace Core\model\modelManager\settersValues;

use \Core\model\modelManager\settersValuesInterfaces\MenuManagerInterfaceSettersValueInterfaces;

class MenuManagerInterfaceSettersValue implements MenuManagerInterfaceSettersValueInterfaces
{
    use \Core\libs\CreateArraysSetters;

    public function returnSettersValues(): array
    {
        $donnees[] = $this->valuesArray('setMenuDisposition', [1, 3, 4, 5, 8, 9]);
        $donnees[] = $this->createArraySetterValuesString('setMenuDisposition2','yyyy',1);
        //print_r($donnees);
        return $donnees;
    }
}