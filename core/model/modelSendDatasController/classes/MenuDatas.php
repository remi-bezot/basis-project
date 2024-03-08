<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelCheckDatas\interfaces\MenuInterface as MenuCheckDatas;
use Core\model\modelSendDatasController\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $Menu;

    public function __construct(MenuCheckDatas $Menu)
    {
        $this->Menu = $Menu;
    }

    private function menuNameFirstCharacterCapitalized($text): string
    {
        if (is_string($text)) {
            return ucfirst($text);
        } else {
            return "";
        }
    }

    private function checkMenuLevel($menuLevel)
    {
        if ($menuLevel > 0) {
            return $menuLevel;
        }
    }

    public function menuDatas()
    {
        foreach ($this->Menu->menuDatas() as $datas) {
            $datas->menu_nom = $this->menuNameFirstCharacterCapitalized($datas->menu_nom);
            $datas->menu_niveau = $this->checkMenuLevel($datas->menu_niveau);
        }
        return $this->Menu->menuDatas();
    }

    public function sendDatas()
    {
        return $this->menuDatas();
    }
}