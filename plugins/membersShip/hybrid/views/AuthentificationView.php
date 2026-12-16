<?php

declare(strict_types=1);

namespace Plugins\membersShip\hybrid\views;

use \Plugins\membersShip\hybrid\src\modelManager\AuthentificationManagerInterface;
use \Plugins\membersShip\hybrid\src\modelManager\AuthentificationManager;
use \Plugins\membersShip\hybrid\src\model\ValidatorUserInterface;
use \Plugins\membersShip\hybrid\src\model\ValidatorUser;

class AuthentificationView
{
    private $userManager;
    private $authentification;
    private $authentificationManager;
    private $countryLanguageAbbreviated;
    private $group;
    private $firstName;
    private $lastName;
    private $email;
    private $nickname;
    private $adress1;
    private $adress2;
    private $adress3;
    private $key;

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

    public function setRacine($racine)
    {
        $this->racine = $racine;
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

    public function setKey($key)
    {
        $this->key = $key;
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

    private function userManagerNewMember($key)
    {
        return self::userManagerAffectation()->newMember($this->firstName, $this->lastName, $this->email, $this->nickname, $this->password, $key);
    }

    private function authentification(ValidatorUserInterface $authentification)
    {
        $this->authentification = $authentification;
        return $this->authentification;
    }

    private function authentificationAffectation()
    {
        return self::authentification(new ValidatorUser);
    }

    private function mailConfirm()
    {
        return self::authentificationAffectation()->mailConfirm($this->email, $this->key, $this->nickname, $this->countryLanguageAbbreviated);
    }

    private function nbErrorsValidationEmail()
    {
        return self::authentificationAffectation()->nbErrorsValidationEmail($this->nickname, $this->key);
    }

    private function errorsListingValidationEmail()
    {
        return self::authentificationAffectation()->errorsListingValidationEmail($this->nickname, $this->key);
    }

    private function authentificationManager(AuthentificationManagerInterface $authentificationManager)
    {
        $this->authentificationManager = $authentificationManager;
        return $this->authentificationManager;
    }

    private function authentificationManagerAffectation()
    {
        return self::authentificationManager(new AuthentificationManager);
    }

    private function updateEmailAccount()
    {
        return self::authentificationManagerAffectation()->updateEmailAccount($this->nickname);
    }

    private function loginUpdate()
    {
        return self::authentificationManagerAffectation()->loginUpdate($this->nickname);
    }

    public function registerMailConfirm()
    {
        $longueurKey = 15;
        $key = "";
        for ($i = 1; $i < $longueurKey; $i++) {
            $key .= mt_rand(0, 9);
        }
        if (self::userManagerNewMember($key) == true) {
            $return = 'Inscription réalisée avec succès<br>
            <a href="' . $this->countryLanguageAbbreviated . '/espace-membres/authentification/connexion">connexion</a>';

            if (self::mailConfirm() == true) {
                $return .= 'Vous devez confirmer votre adresse email pour utiliser votre compte';
                return $return;
            }
        } else {
            $return = 'Erreur lors de l\'inscription';
        }
        return $return;
    }

    public function mailConfirmTrue()
    {
        if (self::updateEmailAccount() == true) {
            $return = '<p>Votre adresse email a bien été validée, merci</p>';
        } else {
            $return = '<p>Une erreur est survenue</p>';
        }
        return $return;
    }

    public function showErrorsmailConfirm()
    {
        $return = '<p>Il existe ' . self::nbErrorsValidationEmail() . ' erreurs';

        foreach (self::errorsListingValidationEmail() as $errorsEcho) {
            $return .= "<p>$errorsEcho</p>";
        }
        return $return;
    }

    public function loginTrue()
    {
        if (self::loginUpdate() == true) {
            $return = 'Connexion réalisée avec succès, accéder à
                <a href="' . $this->countryLanguageAbbreviated . '/espace-membres">l\'espace membre</a>';
        } else {
            $return = 'Une erreur s\'est produite';
        }

        return $return;
    }
}