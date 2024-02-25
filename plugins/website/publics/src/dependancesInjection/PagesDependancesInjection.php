<?php

declare(strict_types=1);

namespace Plugins\website\publics\src\dependancesInjection;

use Plugins\website\publics\src\dependancesInjection\interfaces\PagesDependancesInjectionInterface;

class PagesDependancesInjection implements PagesDependancesInjectionInterface
{
    public function dataBase()
    {
        return new \Core\hybrid\src\modelManager\classes\DataBaseRequestsPDO;
    }
    
    public function urlTitle()
    {
        //return new \Core\hybrid\src\model\classes\ManagementUrlTitle;
        return new \Core\model\modelSendDatasController\classes\ManagementUrlTitle;
    }

    public function manager($urlTitle)
    {
        return new \Plugins\website\model\modelManager\classes\PagesPDOManager($urlTitle);
    }

    public function data($manager)
    {
        return new \Plugins\website\model\modelSendDatasController\classes\Pages($manager);
    }

    public function injectionManagerInData()
    {
        return $this->data($this->manager($this->urlTitle()));
    }

    public function controller($datas)
    {
        $controller = new \Plugins\website\controller\classes\PagesController($datas);

        return $controller;
    }

    public function view($datasController)
    {
        return new \Plugins\website\views\classes\PagesView($datasController);
    }

    public function dataController()
    {
        return $this->controller($this->injectionManagerInData());
    }

    public function viewShow()
    {
        return $this->view($this->dataController());
    }

    public function showPages()
    {
        return $this->viewShow()->showPages();
    }

    public function showHomePages()
    {
        return $this->viewShow()->showHomePages();
    }
}