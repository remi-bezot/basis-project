<?php

declare(strict_types=1);

namespace Plugins\membersShip\hybrid\src\model\classes;

use \Plugins\membersShip\hybrid\src\model\interfaces\UserManagerInterface;
use \Plugins\membersShip\hybrid\src\model\classes\UserManager;

class User
{
    private $firstName;
    private $lastName;
    private $email;
    private $password;
    private $nickname;
    private static $membersId;
    private static $membersType;

    //debut setters

    public function setFirstName($firstName)
    {
        $this->firstName = $firstName;
    }

    public function setLastName($lastName)
    {
        $this->lastName = $lastName;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function setNickname($nickname)
    {
        $this->nickname = $nickname;
    }

    public function setMemory($memory)
    {
        $this->memory = $memory;
    }

    //fin setters

    private function userManager(UserManagerInterface $userManager)
    {
        $this->userManager = $userManager;
        return $this->userManager;
    }

    protected function userManagerAffectation()
    {
        return self::userManager(new UserManager);
    }

    private function valuesLogin()
    {
        return self::userManagerAffectation()->valuesLogin($this->nickname);
    }

    private function valuesLoginIdType()
    {
        if (empty(self::$membersId) && empty(self::$membersType)) {
            $datas = self::valuesLogin();

            foreach ($datas as $values) {
                self::$membersId = $values->members_id;
                self::$membersType = $values->members_type;
            }
        }
        return [self::$membersId, self::$membersType];
    }

    private function valuesLoginId()
    {
        [$membersId, $membersType] = self::valuesLoginIdType();
        unset($membersType);
        return $membersId;
    }

    private function valuesLoginType()
    {
        [$membersId, $membersType] = self::valuesLoginIdType();
        unset($membersId);
        return $membersType;
    }

    private function loginCookie()
    {
        $id = self::valuesLoginId();
        $type = self::valuesLoginType();
        $name = 'LOGGED_USER';
        $value = "$id,$type";
        $expires_or_options = time() + 365 * 24 * 3600;
        setcookie($name, $value, $expires_or_options, $path = "/", $domain = "", $secure = false, $httponly = false);
    }

    private function loginSession()
    {
        $id = self::valuesLoginId();
        $type = self::valuesLoginType();
        $name = 'LOGGED_USER';
        $value = "$id,$type";
        session_start(); // Création de la session
        $_SESSION[$name] = $value;
    }

    public function login()
    {
        if (!empty($this->memory)) {
            self::loginCookie();
        } else {
            self::loginSession();
        }
    }

    private function destroySession()
    {
        unset($_SESSION['LOGGED_USER']);
    }

    private function destroyCookie()
    {
        //setcookie('LOGGED_USER');
        $value = "";
        $expires_or_options = "";
        setcookie('LOGGED_USER', $value, $expires_or_options, $path = "/", $domain = "", $secure = false, $httponly = false);
        unset($_COOKIE['LOGGED_USER']);
    }

    public function logout()
    {
        session_start();

        if (!empty($_SESSION['LOGGED_USER']) OR !empty($_COOKIE['LOGGED_USER'])) {
            if (!empty($_SESSION['LOGGED_USER'])) {
                self::destroySession();
            } elseif (!empty($_COOKIE['LOGGED_USER'])) {
                self::destroyCookie();
            }
            return true;
        } else {
            return false;
        }
    }
}