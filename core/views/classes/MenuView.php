<?php

declare(strict_types=1);

namespace Core\views\classes;

use Core\model\modelSendDatasController\interfaces\UserRightsInterface;
use Core\model\modelSendDatasController\traits\Link;

class MenuView implements \Core\views\interfaces\MenuViewInterface
{
    use Link;

    private $UserRightsInterface;
    //private $loggedUser;
    public static $i;
    public static $ii;
    private static $loopValue = 1;
    private static $group = 1;
    private static $subMenu = 0;

    public function __construct(
            UserRightsInterface $UserRightsInterface
    )
    {
        $this->UserRightsInterface = $UserRightsInterface;
    }

    private function isUser($loggedUser)
    {
        return $this->UserRightsInterface->isUser($loggedUser);
    }

    private function isAdmin($loggedUser)
    {
        return $this->UserRightsInterface->isAdmin($loggedUser);
    }

    private function noPage($pages)
    {
        if ($pages === null) {
            return true;
        }
        return false;
    }

    private function menuViewTrue($menuRights, $loggedUser, $menuPlugin, $pluginsIdArray)
    {
        $isLogged = self::isUser($loggedUser);
        $isAdmin = self::isAdmin($loggedUser);
        $isAdmin = false;
        $isLogged = true;
        if (
                ($menuRights === 0) OR
                ($menuRights === 1 && (in_array($menuPlugin, $pluginsIdArray)) && $isLogged === false) OR
                (($menuRights === 2 && $isLogged === true) OR ($isAdmin === true)) OR
                ($menuRights === 3 && $isAdmin === true)
        ) {
            return true;
        }
        return false;
    }

    private function hasSubMenu()
    {
        if (self::$subMenu === 1) {
            return true;
        }
        return false;
    }

    private function isEndMenu($count)
    {
        if (self::$loopValue === $count) {
            return true;
        }
        return false;
    }

    private function isFirstLevel($menuLevel)
    {
        if ($menuLevel === 1) {
            return true;
        }
        return false;
    }

    public function menu($MenuInterfaceSendDatas, $pluginsIdArray, $loggedUser)
    {
        $menu = "<nav id = 'menuTest'><ul>";

        foreach ($MenuInterfaceSendDatas as $datas) {
            $group = $datas['menuGroup'];
            $numberTotalMenu = $datas['count'];
            $pages = $datas['menuPages'];
            $menuLevel = $datas['menuLevel'];
            $menuRights = $datas['menuRights'];
            $menuPlugin = $datas['menuPlugin'];
            $menuName = $datas['menuName'];
            $countryLanguage = $datas['menuCountryLanguage'];
            $menuUrl = $datas['menuLink'];
            if ((self::$group !== $group && self::$loopValue !== $numberTotalMenu)) {
                if ($this->hasSubMenu()) {
                    $menu .= "</ul></li>";
                    self::$subMenu = 0;
                }
            }

            //pas clicable donc sous menu
            if ($this->noPage($pages) === true) {
                if (($this->menuViewTrue($menuRights, $loggedUser, $menuPlugin, $pluginsIdArray) === true)) {
                    $menu .= "<li class='toggleSubMenu'><a href = '#'>$menuName</a><ul style='display:block;' class='subMenu'>";
                    self::$subMenu = 1;
                }
            }
            //clicable donc pas sous menu
            else {
                if ($this->isFirstLevel($menuLevel) === true) {
                    if (($this->menuViewTrue($menuRights, $loggedUser, $menuPlugin, $pluginsIdArray) === true)) {
                        $menu .= "<li class='toggleSubMenu5'><a href = '$menuUrl'>$menuName</a></li>";
                    }
                } else {
                    if (($this->menuViewTrue($menuRights, $loggedUser, $menuPlugin, $pluginsIdArray) === true)) {
                        $menu .= "<li><a href = '$menuUrl'>$menuName</a></li>";
                    }
                }
            }
            if (self::$group !== $group) {
                self::$group = $group;
            }
            if ($this->isEndMenu($numberTotalMenu)) {
                if ($this->hasSubMenu()) {
                    $menu .= self::$group;
                    $menu .= "</ul></li>";
                    self::$subMenu = 0;
                }
                $menu .= "</ul></nav>";
                self::$loopValue = 0;
                self::$group = 1;
            }
            self::$loopValue++;
        }
        $menu .= "</ul></nav>";
        return $menu;
    }
}