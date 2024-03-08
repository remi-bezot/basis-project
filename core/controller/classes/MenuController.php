<?php

declare(strict_types=1);

namespace Core\controller\classes;

use \Core\model\modelSendDatasController\interfaces\MenuInterface;
use \Core\views\interfaces\MenuViewInterface;

class MenuController
{
    private $MenuView;
    private $Menu;
    //private $loggedUser;
    private $pluginId;
    private $oui = 'oui';

    public function __construct(MenuViewInterface $MenuViewInterface, MenuInterface $MenuInterface, $oui='oui',$non='non')
    {
        $this->MenuView = $MenuViewInterface;
        $this->Menu = $MenuInterface;
    }
/*
    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser = $loggedUser;
    }
*/
    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }
    
    public function test($t)
    {
        echo $t;
    }

    public function menuShow()
    {
        $menu = "";
        $MenuInterfaceSendDatas = $this->Menu->sendDatas();

        foreach ($MenuInterfaceSendDatas as $datas) {
            $menuName = $datas->menu_nom;
            $level = $datas->menu_niveau;
            $pages = $datas->menu_pages;
            $count = $datas->count;
            $group = $datas->menu_groupe;
            $menuRights = $datas->menu_rights;
            $countryLanguage = $datas->pays_langues_abrege;
            $menuUrl = $datas->menu_url;
            $menuPlugin = $datas->menu_plugins;

            $menu .= $this->MenuView->menu($menuName, $this->pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl);
        }

        return $menu;
    }

    public function render()
    {
        return $this->menuShow();
    }
}