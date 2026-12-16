<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelManager\interfaces\UserRightsManagerInterface;
use Core\model\modelSendDatasController\interfaces\UserRightsInterface;
use \Plugins\membersShip\hybrid\src\model\interfaces\UserDatasInterface;

class UserRights implements UserRightsInterface
{
    private $UserRightsManagerInterface;
    private $UserDatasInterface;
    private static $isUser;
    private static $isAdmin;
    private $loggedUser;

    public function __construct(
            UserRightsManagerInterface $UserRightsManagerInterface,
            UserDatasInterface $UserDatasInterface
            )
    {
        $this->UserRightsManagerInterface = $UserRightsManagerInterface;
        $this->UserDatasInterface = $UserDatasInterface;
    }

    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser = $loggedUser;
    }

    private function userType($loggedUser)
    {
        //return $this->loggedUser->userType($loggedUser);
        return null;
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