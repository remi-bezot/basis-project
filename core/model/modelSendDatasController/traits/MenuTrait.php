<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\traits;

trait MenuTrait
{
    private static $number = 1;
    private static $group = 1;
    private static $level;
    private static $subMenu = 0;

    private function startMenu($navDiv = "menuTest")
    {
        return "<nav id = '$navDiv'><ul>";
    }

    private function endMenu()
    {
        return "</ul></nav>";
    }

    private function clickableMenuLevelOne($menuName,$countryLanguage,$menuUrl, $liClassMenu = "toggleSubMenu5")
    {
        return "<li class='$liClassMenu'><a href = '$countryLanguage/$menuUrl'>$menuName</a></li>";
    }

    private function clickableMenuOtherLevel($menuName,$countryLanguage,$menuUrl)
    {
        return "<li><a href = '$countryLanguage/$menuUrl'>$menuName</a></li>";
    }

    private function nonClickableMenu($menuName, $liClassSubMenu = "toggleSubMenu", $ulClassMenu = "subMenu")
    {
        return "<li class='$liClassSubMenu'><a href = '#'>$menuName</a><ul style='display:block;' class='$ulClassMenu'>";
    }

    private function startMainMenu($menuName)
    {
        return "<li><a href''>$menuName</a></li>";
    }

    private function startMainMenuClic($menuName, $liClassMenu = "toggleSubMenu5")
    {
        return "<li class='$liClassMenu'><span>$menuName</span>";
    }

    private function endMainMenu()
    {
        return "</li>";
    }

    private function startSubMenu()
    {
        return "<ul>";
    }

    private function endSubMenu()
    {
        return "</ul></li>";
    }

    private function subMenu($menuName)
    {
        return "<li><a href''>$menuName</a></li>";
    }

    private function noPage($pages)
    {
        if ($pages === null) {
            return true;
        }
        return false;
    }

    private function menuViewTrue($menuRights)
    {
        if (($menuRights == 0) OR ($menuRights == 1 && self::isUser() == false) OR ($menuRights == 2 && self::isUser()) OR ($menuRights == 2 && self::isAdmin()) OR ($menuRights == 3 && self::isAdmin())) {
            return true;
        } else {
            return false;
        }
    }

    public function createMenu($menuName,$pluginId,$menuPlugin, $level, $pages, $count, $group, $menuRights,$countryLanguage,$menuUrl)
    {
        $menu = "";
        if ((self::$group != $group && self::$number != $count)) {
            if (self::$subMenu == 1) {
                $menu .= self::endSubMenu();
                self::$subMenu = 0;
            }
        }

        if (self::$number == 1) {
            $menu .= self::startMenu();
        }

        //pas clicable donc sous menu
        if (self::noPage($pages) === true) {
            if ((self::menuViewTrue($menuRights) === true && empty($pluginId)) OR ($pluginId == $menuPlugin)) {
                $menu .= self::nonClickableMenu($menuName);
                self::$subMenu = 1;
            }
        }
        //clicable donc pas sous menu
        else {
            if ($level == 1) {
                if ((self::menuViewTrue($menuRights) === true && empty($pluginId)) OR ($pluginId == $menuPlugin)) {
                    $menu .= self::clickableMenuLevelOne($menuName,$countryLanguage,$menuUrl);
                }
            } else {
                if ((self::menuViewTrue($menuRights) === true && empty($pluginId)) OR ($pluginId == $menuPlugin)) {
                    $menu .= self::clickableMenuOtherLevel($menuName,$countryLanguage,$menuUrl);
                }
            }
        }

        if (self::$group != $group) {
            self::$group = $group;
        }

        if (self::$number == $count) {

            if (self::$subMenu == 1) {
                $menu .= self::$group;
                $menu .= self::endSubMenu();
                self::$subMenu = 0;
            }
            $menu .= self::endMenu();
            self::$number = 0;
            self::$group = 1;
        }
        self::$number++;
        return $menu;
    }
}