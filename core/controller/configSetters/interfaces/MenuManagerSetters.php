<?php

namespace Core\controller\configSetters\classes;

class MenuControllerSetters
{
    public function setters()
    {
        $arraySetters = [
            '\Core\controller\classes\MenuController' =>
                ['setMenuDisposition' => [100, 150],
                 'setPost' => ['un', 'deux']
                ],
            'moin' =>
                ['setGroupy' =>[100, 150],
                 'setPost' => ['un', 'deux']
                ]
        ];
        return $arraySetters;
    }
}