<?php

declare(strict_types=1);

namespace Core\model\modelCheckDatas\classes;

use Core\model\modelManager\interfaces\MenuManagerInterface;
use Core\model\modelCheckDatas\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $MenuManagerInterface;

    public function __construct(MenuManagerInterface $MenuManagerInterface)
    {
        $this->MenuManagerInterface = $MenuManagerInterface;
    }

    private function menuExecute()
    {
        return $this->MenuManagerInterface->menuExecute();
    }

    public function menuDatas()
    {
        return $this->menuExecute();
    }
}