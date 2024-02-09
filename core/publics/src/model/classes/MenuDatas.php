<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use \Core\publics\src\modelManager\interfaces\MenuManagerInterface;
use \Core\publics\src\modelManager\classes\MenuManager;
use \Core\publics\src\model\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $MenuManager;

    private function menuManagerInterface(MenuManagerInterface $MenuManager)
    {
        $this->MenuManager = $MenuManager;
        return $this->MenuManager;
    }

    private function menuManagerAssignment()
    {
        return self::menuManagerInterface(new MenuManager);
    }

    private function menuExecute($menuDisposition)
    {
        $menuManagerAffectation = self::menuManagerAssignment();
        return $menuManagerAffectation->menuExecute($menuDisposition);
    }

    public function menuDatas($menuDisposition)
    {
        return self::menuExecute($menuDisposition);
    }
}