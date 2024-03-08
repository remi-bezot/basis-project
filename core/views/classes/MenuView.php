<?php

declare(strict_types=1);

namespace Core\views\classes;

use Core\model\modelSendDatasController\interfaces\UserRightsInterface;
use Core\model\modelSendDatasController\traits\Link;
use Core\model\modelSendDatasController\traits\MenuTrait;

class MenuView implements \Core\views\interfaces\MenuViewInterface
{
    use Link;
    use MenuTrait;

    private $UserRightsInterface;
    private $loggedUser;
    public static $i;
    public static $ii;

    public function __construct(UserRightsInterface $UserRightsInterface)
    {
        $this->UserRightsInterface = $UserRightsInterface;
    }

    private function isUser()
    {
        return $this->UserRightsInterface->isUser($this->loggedUser);
    }

    private function isAdmin()
    {
        return $this->UserRightsInterface->isAdmin($this->loggedUser);
    }

    public function menu($menuName, $pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl)
    {
        return self::createMenu($menuName, $pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl);
    }
}