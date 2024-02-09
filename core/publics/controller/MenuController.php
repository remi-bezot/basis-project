<?php

declare(strict_types=1);

namespace Core\publics\controller;

class MenuController
{
    private $Menu;
    private $MenuView;
    private $menuDisposition;
    private $loggedUser;
    private $pluginId;

    public function setMenuDisposition($menuDisposition)
    {
        $this->menuDisposition = $menuDisposition;
    }

    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser = $loggedUser;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }

    private function menuInterface(\Core\publics\src\model\interfaces\MenuInterface $Menu)
    {
        $this->Menu = $Menu;
        return $this->Menu;
    }

    private function menuAssignment()
    {
        return self::menuInterface(new \Core\publics\src\model\classes\MenuDatas());
    }

    private function menuDatas()
    {
        $menuAllocation = self::menuAssignment();
        return $menuAllocation->menuDatas($this->menuDisposition);
    }

    private function menuViewInterface(\Core\publics\views\interfaces\MenuViewInterface $MenuView)
    {
        $this->MenuView = $MenuView;
        return $this->MenuView;
    }

    private function menuViewAssignment()
    {
        return self::menuViewInterface(new \Core\publics\views\MenuView());
    }

    private function menu($menuName, $menuDisposition, $pluginId, $level, $pages)
    {
        return self::menu($menuName, $menuDisposition, $pluginId, $level, $pages);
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

    public function menuShow()
    {
        $menu = "";
        $viewMenu = self::menuDatas();

        foreach ($viewMenu as $datas) {
            $menuName = self::menuNameFirstCharacterCapitalized($datas->menu_nom);
            $level = self::checkMenuLevel($datas->menu_niveau);
            $pages = $datas->menu_pages;
            $count = $datas->count;
            $group = $datas->menu_groupe;
            $menuRights = $datas->menu_rights;
            $countryLanguage = $datas->pays_langues_abrege;
            $menuUrl = $datas->menu_url;
            $menuPlugin = $datas->menu_plugins;

            $menu .= self::menuViewAssignment()->menu($menuName, $this->pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl);
        }

        return $menu;
    }
}