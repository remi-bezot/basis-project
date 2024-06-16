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

    public function __construct(MenuViewInterface $MenuViewInterface, MenuInterface $MenuInterface)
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

    public function menuShow()
    {
        $menu = "";
        $MenuInterfaceSendDatas = $this->Menu->sendDatas();
        if ($MenuInterfaceSendDatas !== null) {
            foreach ($MenuInterfaceSendDatas as $datas) {
                $menuName = $datas->menu_nom;
                $pluginId = $this->pluginId;
                $level = $datas->menu_niveau;
                $pages = $datas->menu_pages;
                $count = $datas->count;
                $group = $datas->menu_groupe;
                $menuRights = $datas->menu_rights;
                $countryLanguage = $datas->pays_langues_abrege;
                $menuUrl = $datas->menu_url;
                $menuPlugin = $datas->menu_plugins;

                $menu .= $this->MenuView->menu($menuName, $pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl);
            }
        }
        return $menu;
    }

    public function render()
    {
        return $this->menuShow();
    }
}