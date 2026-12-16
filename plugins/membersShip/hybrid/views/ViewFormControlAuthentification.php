<?php

declare(strict_types=1);

namespace Plugins\membersShip\hybrid\views;

use \Plugins\membersShip\hybrid\src\model\AuthentificationInterface;
use \Plugins\membersShip\hybrid\src\model\Authentification;

class ViewFormControlAuthentification
{
    private $authentification;
    private $countryLanguageAbbreviated;
    private $group;
    private $firstName;
    private $lastName;
    private $email;
    private $nickname;
    private $password;
    private $adress1;
    private $adress2;
    private $adress3;
    private $root;

    //debut setters

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }

    public function setAction($action)
    {
        $this->action = $action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction = $sousAction;
    }

    public function setPost($post)
    {
        $this->post = $post;
    }

    public function setRacine($root)
    {
        $this->root = $root;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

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

    public function setNickname($nickname)
    {
        $this->nickname = $nickname;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function setPasswordConfirm($passwordConfirm)
    {
        $this->passwordConfirm = $passwordConfirm;
    }

    public function setAdress1($adress1)
    {
        $this->adress1 = $adress1;
    }

    public function setAdress2($adress2)
    {
        $this->adress2 = $adress2;
    }

    public function setAdress3($adress3)
    {
        $this->adress3 = $adress3;
    }

    //fin setters

    protected function authentification(AuthentificationInterface $authentification)
    {
        $this->authentification = $authentification;
        return $this->authentification;
    }

    protected function authentificationAffectation()
    {
        return self::authentification(new Authentification);
    }
}