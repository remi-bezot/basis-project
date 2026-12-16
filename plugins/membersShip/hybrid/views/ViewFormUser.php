<?php

declare(strict_types=1);

namespace Plugins\membersShip\hybrid\views;

class ViewFormUser
{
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
    private $root;

    public function __construct()
    {
        
    }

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

    public function registrationForm()
    {
        if (empty($this->adress1)) {
            $adress1 = 'Adresse';
        } else {
            $adress1 = $this->adress1;
        }
        $form = '<form id="register" class="register" name="register" method="post" action="">
                <fieldset><legend>Etat civil</legend>
                <p><label for="firstName">Prénom * : </label><br>
                <input type="text" name ="firstName" id = "firstName" value="' . $this->firstName . '"></p>
                <p><label for="lastName">Nom de famille * : </label><br>
                <input type="text" name="lastName" id = "lastName" value="' . $this->lastName . '"></p></fieldset>
                <fieldset><legend>Coordonnées</legend>
                <p><label for="email">E-mail * : </label><br>
                <input type="email" name="email" id = "email" value="' . $this->email . '"></p>
                <p id = "adresse1"><label for="adresse1_lab">Adresse 1 *</label><br>
                <input type="text" id="adresse1_lab" name="adresse1" maxlength="50" value="' . $adress1 . '" tabindex="7"></p>
                <p id = "adresse2"><label for="adresse2_lab">Adresse 2 *</label><br>
                <input type="text" id="adresse2_lab" name="adresse2" maxlength="50" value="' . $this->adress2 . '" tabindex="8"></p>
                <p id = "adresse3"><label for="adresse3_lab">Adresse 3 *</label><br>
                <input type="text" id="adresse3_lab" name="adresse3" maxlength="50" value="' . $this->adress3 . '" tabindex="9"></p>
                </fieldset>
                <fieldset><legend>Identifiants de connexion</legend>
                <p><label for="nickname">Pseudo * : </label><br>
                <input type="nickname" name="nickname" id = "nickname" value="' . $this->nickname . '"></p>
                <p><label for="password">Mot de passe * : </label><br>
                <input type="password" name ="password" id = "password" autocomplete="off"></p>
                <p><label for="passwordConfirm">Confirmez le mot de passe * : </label><br>
                <input type="password" name ="passwordConfirm" id = "passwordConfirm" autocomplete="off"></p>
                </fieldset>
                <input type="hidden" name="action" value="inscription_transmission" id ="inscription" class="valeur_action"/>
                <input type="submit" name="registerSubmit" value="Envoyer" class="desactivate" id="registerSubmit"/>
                </form>';

        return $form;
    }

    public function loginForm()
    {
        $form = '<form id="login" class="login" name="login" method="post" action="">
                <fieldset><legend>Identifiants de connexion</legend>
                <p><label for="nickname">Pseudo * : </label><br>
                <input type="nickname" name="nickname" id = "nickname" value="' . $this->nickname . '"></p>
                <p><label for="password">Mot de passe * : </label><br>
                <input type="password" name ="password" id = "password" autocomplete="off"></p>
                </fieldset>
                <p><input type="checkbox" id="memory" name="memory">
                <label for="memory">Se souvenir de moi ?</label></p>
                <input type="hidden" name="action" value="login_transmission" id ="login" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $this->countryLanguageAbbreviated . '" id ="login" class="valeur_action"/>
                <input type="submit" name="loginSubmit" value="Envoyer" class="desactivate" id="loginSubmit"/>
                </form>';

        return $form;
    }
}