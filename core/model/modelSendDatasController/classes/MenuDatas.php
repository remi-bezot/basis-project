<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelCheckDatas\interfaces\MenuInterface as MenuCheckDatasInterface;
use Core\model\modelSendDatasController\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $MenuCheckDatasInterface;

    public function __construct(MenuCheckDatasInterface $MenuCheckDatasInterface)
    {
        $this->MenuCheckDatasInterface = $MenuCheckDatasInterface;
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

    private function menuDatas()
    {
        $menuDatas = $this->MenuCheckDatasInterface->menuDatas();
        if ($menuDatas !== null) {
            foreach ($menuDatas as $datas) {
                $datas->menu_nom = $this->menuNameFirstCharacterCapitalized($datas->menu_nom);
                $datas->menu_niveau = $this->checkMenuLevel($datas->menu_niveau);
            }
            return $this->MenuCheckDatasInterface->menuDatas();
        }
    }

    public function sendDatas()
    {
        return $this->menuDatas();
    }
}