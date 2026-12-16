<?php

namespace Core\controller\configSetters\classes;

class MenuControllerSetters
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