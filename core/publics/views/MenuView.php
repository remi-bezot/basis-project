<?php

declare(strict_types=1);

namespace Core\publics\views;

use \Core\hybrid\src\model\interfaces\UserRightsInterface;
use \Core\hybrid\src\model\classes\UserRights;
use Core\hybrid\src\model\traits\Link;
use \Core\hybrid\src\model\traits\MenuTrait;

class MenuView implements \Core\publics\views\interfaces\MenuViewInterface
{
    use Link;
    use MenuTrait;

    private $userRights;
    private $loggedUser;
    public static $i;
    public static $ii;

    private function userRights(UserRightsInterface $userRights)
    {
        $this->userRights = $userRights;
        return $this->userRights;
    }

    private function userRightsAssignment()
    {
        return self::userRights(new UserRights);
    }

    private function isUser()
    {
        return self::userRightsAssignment()->isUser($this->loggedUser);
    }

    private function isAdmin()
    {
        return self::userRightsAssignment()->isAdmin($this->loggedUser);
    }

    public function menu($menuName, $pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl)
    {
        return self::createMenu($menuName, $pluginId, $menuPlugin, $level, $pages, $count, $group, $menuRights, $countryLanguage, $menuUrl);
    }
}