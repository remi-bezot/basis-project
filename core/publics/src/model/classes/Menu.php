<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use \Core\publics\src\modelManager\interfaces\MenuManagerInterface;
use \Core\publics\src\modelManager\classes\MenuManager;
use \Core\publics\src\model\interfaces\MenuInterface;

class Menu implements MenuInterface
{
    private $MenuManager;
    private $menuDisposition;

    public function __construct()
    {
        
    }

    public function setMenuDisposition($menuDisposition)
    {
        $this->menuDisposition = $menuDisposition;
    }

    private function menuManagerInterface(MenuManagerInterface $MenuManager)
    {
        $this->MenuManager = $MenuManager;
        return $this->MenuManager;
    }

    private function menuManagerAssignment()
    {
        return self::menuManagerInterface(new MenuManager);
    }

    private function menuExecute()
    {
        $menuManagerAffectation = self::menuManagerAssignment();
        $menuManagerAffectation->setMenuDisposition($this->menuDisposition);
        return $menuManagerAffectation->menuExecute();
    }

    public function menuDatas()
    {
        return self::menuExecute();
    }
}