<?php

namespace Core\model\modelManager\configSetters\classes;

class MenuManagerSetters implements \Core\model\modelManager\configSetters\interfaces\settersInterface
{
    public function setters()
    {
        $arraySetters = [
            '\Core\model\modelManager\classes\MenuManager' =>
                ['setMenuDisposition' => [1, 3, 4, 5, 8, 9]
                ]
        ];
        return $arraySetters;
    }
}