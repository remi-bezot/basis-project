<?php

declare(strict_types=1);

namespace Core\controller\classes;

use \Core\model\modelSendDatasController\interfaces\MenuInterface;
use \Core\views\interfaces\MenuViewInterface;

class MenuController
{
    private $MenuView;
    private $Menu;
    private $loggedUser;
    private $specificPluginId;
    private $countryLanguage;
    private $menuDisposition;
    private $allPluginsIdArray;

    public function __construct(
            MenuViewInterface $MenuViewInterface,
            MenuInterface $MenuInterface
    )
    {
        $this->MenuView = $MenuViewInterface;
        $this->Menu = $MenuInterface;
    }

    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser = $loggedUser;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function setSpecificPluginId($specificPluginId)
    {
        $this->specificPluginId = $specificPluginId;
    }
    
    public function setAllPluginsIdArray($allPluginsIdArray)
    {
        $this->allPluginsIdArray = $allPluginsIdArray;
    }

    public function setMenuDisposition($menuDisposition)
    {
        $this->menuDisposition = $menuDisposition;
    }

    public function render()
    {
        //$menu = "";
        $MenuInterfaceSendDatas = $this->Menu->sendDatas($this->menuDisposition, $this->countryLanguage);
        if ($MenuInterfaceSendDatas !== null) {
            return $this->MenuView->menu($MenuInterfaceSendDatas,$this->allPluginsIdArray,$this->loggedUser);
            
            /*
            foreach ($MenuInterfaceSendDatas as $datas) {
                $menu .= $this->MenuView->menu(
                        $datas['menuName'],
                        $datas['menuPlugin'],
                        $datas['menuLevel'],
                        $datas['menuPages'],
                        $datas['count'],
                        $datas['menuGroup'],
                        $datas['menuRights'],
                        $datas['menuCountryLanguage'],
                        $datas['menuLink'],
                        $this->allPluginsIdArray,
                        $this->loggedUser
                        );
            }
            */
        }
        //return $menu;
    }
}