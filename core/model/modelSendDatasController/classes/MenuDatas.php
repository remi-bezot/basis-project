<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelManager\interfaces\MenuManagerInterface;
use Core\model\modelManager\classes\MenuManager;
use Core\model\modelSendDatasController\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $MenuManager;

    /*
      public function __construct(MenuManagerInterface $MenuManager)
      {
      $this->MenuManager = $MenuManager;
      }
     */
    private function menuManagerInterface(MenuManagerInterface $MenuManager)
    {
        return $this->MenuManager = $MenuManager;
    }

    private function menuManagerAssignment()
    {
        return $this->menuManagerInterface(new MenuManager);
    }

    private function menuExecute($menuDisposition)
    {
        $menuManagerAffectation = $this->menuManagerAssignment();
        return $menuManagerAffectation->menuExecute($menuDisposition);
    }

    public function menuDatas($menuDisposition)
    {
        return $this->menuExecute($menuDisposition);
    }
}