<?php

declare(strict_types=1);

namespace Core\model\modelCheckDatas\classes;

use Core\model\modelManager\interfaces\MenuManagerInterface;
use Core\model\modelCheckDatas\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $MenuManager;

    public function __construct(MenuManagerInterface $MenuManager)
    {
        $this->MenuManager = $MenuManager;
    }

    private function menuExecute()
    {
        $menuManagerAffectation = $this->MenuManager;
        return $menuManagerAffectation->menuExecute();
    }

    public function menuDatas()
    {
        return $this->menuExecute();
    }
}