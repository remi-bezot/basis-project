<?php

namespace Core\model\modelManager\configSetters\classes;

class MenuManagerSetters
{
    public function setters()
    {
        $arraySetters = [
            '\Core\model\modelManager\classes\MenuManager' =>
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