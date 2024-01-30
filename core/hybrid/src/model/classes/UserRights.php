<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

use \Core\hybrid\src\modelManager\interfaces\UserRightsManagerInterface;
use \Core\hybrid\src\modelManager\classes\UserRightsManager;
use \Core\hybrid\src\model\interfaces\UserRightsInterface;
use \Plugins\membersShip\hybrid\src\model\interfaces\UserDatasInterface;
use \Plugins\membersShip\hybrid\src\model\classes\UserDatas;

class UserRights implements UserRightsInterface
{
    private $UserRightsManager;
    private $UserDatas;
    private static $isUser;
    private static $isAdmin;
    private $loggedUser;

    public function __construct()
    {
        
    }

    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser = $loggedUser;
    }

    private function userRightsManager(UserRightsManagerInterface $UserRightsManager)
    {
        $this->UserRightsManager = $UserRightsManager;
        return $this->UserRightsManager;
    }

    protected function userRightsManagerAssignment()
    {
        return self::userRightsManager(new UserRightsManager);
    }

    private function userDatas(UserDatasInterface $UserDatas)
    {
        $this->UserDatas = $UserDatas;
        return $this->UserDatas;
    }

    protected function userDatasAssignment()
    {
        return self::userDatas(new UserDatas);
    }

    /*
      private function userId()
      {
      return self::userDatasAffectation()->userId($this->loggedUser);
      }
     */

    private function userType($loggedUser)
    {
        return self::userDatasAssignment()->userType($loggedUser);
    }

    public function isAdmin($loggedUser = null)
    {
        if (empty(self::$isAdmin)) {
            if (!empty($this->loggedUser)) {
                $loggedUser = $this->loggedUser;
            } elseif (!empty($loggedUser)) {
                $loggedUser = $loggedUser;
            } else {
                $loggedUser = null;
            }
            if (self::userType($loggedUser) == 1) {
                self::$isAdmin = true;
            } else {
                self::$isAdmin = false;
            }
        }
        return self::$isAdmin;
    }

    public function isUser($loggedUser = null)
    {
        if (empty(self::$isUser)) {
            if (!empty($this->loggedUser)) {
                $loggedUser = $this->loggedUser;
            } elseif (!empty($loggedUser)) {
                $loggedUser = $loggedUser;
            } else {
                $loggedUser = null;
            }
            if (!empty($loggedUser)) {
                self::$isUser = true;
            } else {
                self::$isUser = false;
            }
        }
        return self::$isUser;
    }
}