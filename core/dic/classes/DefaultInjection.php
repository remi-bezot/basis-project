<?php

namespace Core\dic\classes;

class DefaultInjection
{
    public function default()
    {
        $array = [
            'Core\views\interfaces\MenuViewInterface' => '\Core\views\classes\MenuView',
            'Core\controller\interfaces\MenuControllerInterface' => '\Core\controller\classes\MenuController',
            'Core\model\modelSendDatasController\interfaces\MenuInterface' => '\Core\model\modelSendDatasController\classes\MenuDatas',
            'Core\model\modelSendDatasController\interfaces\UserRightsInterface' => '\Core\model\modelSendDatasController\classes\UserRights',
            'Core\model\modelCheckDatas\interfaces\MenuInterface' => '\Core\model\modelCheckDatas\classes\MenuDatas',
            'Core\model\modelManager\interfaces\MenuManagerInterface'=>'\Core\model\modelManager\classes\MenuManager'
                ]
        ;
        return $array;
    }
}