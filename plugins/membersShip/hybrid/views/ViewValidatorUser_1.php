<?php
declare(strict_types=1);

namespace plugins\membersShip\hybrid\views ;

use \Plugins\membersShip\hybrid\src\model\ValidatorUserInterface ;
use \Plugins\membersShip\hybrid\src\model\ValidatorUser ;

class ViewValidatorUser
{
    private $langue_pays_abrege;
    private $group;
    private $firstName;
    private $lastName;
    private $email;
    private $nickname;
    private $adress1;
    private $adress2;
    private $adress3;
    private $key;


    public function __construct($datas)
    {
        $this->datas = $datas;
    }

    //debut setters

    public function setCountryLangage()
    {
        $countryLangage=$this->datas['langue_pays_abrege'];
        $this->countryLangage=$countryLangage;
    }

    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }

    public function setAction($action)
    {
        $this->action=$action;
    }

    public function setSousAction($sousAction)
    {
        $this->sousAction=$sousAction;
    }

    public function setPost($post)
    {
        $this->post=$post;
    }

    public function setRacine($racine)
    {
        $this->racine=$racine;
    }
    
    public function setGroup($group)
    {
        $this->group=$group;
    }
    
    public function setFirstName()
    {
        $firstName=$this->datas['firstName'];
	$this->firstName=$firstName;
    }
    
    public function setLastName()
    {
        $lastName=$this->datas['lastName'];
	$this->lastName=$lastName;
    }
    
    public function setEmail()
    {
        $email=$this->datas['email'];
        $this->email=$email;
    }
    
    public function setNickname()
    {
        $nickname=$this->datas['nickname'];
        $this->nickname=$nickname;
    }
    
    public function setPassword()
    {
        $password=$this->datas['password'];
        $this->password=$password;
    }

    public function setPasswordConfirm()
    {
        $passwordConfirm=$this->datas['passwordConfirm'];
        $this->passwordConfirm=$passwordConfirm;
    }
    
    public function setAdress1()
    {
        $adress1=$this->datas['adress1'];
        $this->adress1=$adress1;
    }

    public function setAdress2()
    {
        $adress2=$this->datas['adress2'];
        $this->adress2=$adress2;
    }

    public function setAdress3()
    {
        $adress3=$this->datas['adress3'];
        $this->adress3=$adress3;
    }

    public function setKey()
    {
        $key=$this->datas['key'];
        $this->key=$key;
    }

    //fin setters

    private function userManager(UserManagerInterface $userManager)
    {
        $this->userManager=$userManager;
        return $this->userManager;
    }

    protected function userManagerAffectation()
    {
        return self::userManager(new UserManager);
    }
    
    private function userManagerNewMember($key)
    {
        return self::userManagerAffectation()->newMember($this->firstName,$this->lastName,$this->email,$this->nickname,$this->password,$key);
    }
    
    private function validatorUser(ValidatorUserInterface $validatorUser)
    {
        $this->validatorUser=$validatorUser;
        return $this->validatorUser;
    }

    private function validatorUserAffectation()
    {
        return self::validatorUser(new ValidatorUser($this->datas));
    }
    
    private function mailConfirm()
    {
        return self::validatorUserAffectation()->mailConfirm($this->email,$this->key,$this->nickname,$this->langue_pays_abrege);
    }
    
    private function nbErrorsValidationEmail()
    {
        return self::validatorUserAffectation()->nbErrorsValidationEmail($this->nickname,$this->key);
    }
    
    private function errorsListingValidationEmail()
    {
        return self::validatorUserAffectation()->errorsListingValidationEmail($this->nickname,$this->key);
    }
    
    private function nbErrorsPseudoLogin()
    {
        return $this->validatorUserAffectation()->nbErrorsPseudoLogin($this->nickname,$this->password);
    }

    private function errorsListingPseudoLogin()
    {
        return $this->validatorUserAffectation()->showErrorsListingPseudoLogin($this->nickname,$this->password);
    }
    
    private function nbErrors()
    {
        return $this->validatorUserAffectation()->nbErrors($this->firstName,$this->lastName,$this->email,$this->nickname,$this->password,$this->passwordConfirm,$this->adress1,$this->adress2,$this->adress3);
    }

    private function errorsListing()
    {
        return $this->validatorUserAffectation()->errorsListing($this->firstName,$this->lastName,$this->email,$this->nickname,$this->password,$this->passwordConfirm,$this->adress1,$this->adress2,$this->adress3);
    }
    
    private function authentificationManager(AuthentificationManagerInterface $authentificationManager)
    {
        $this->authentificationManager=$authentificationManager;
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
    /*
    public function 

    public function registerMailConfirm()
    {
        
	                     }
        if(self::userManagerNewMember($key) == true)
        {
            $return = 'Inscription réalisée avec succès<br/>
            <a href="'.$this->langue_pays_abrege.'/espace-membres/authentification/connexion">connexion</a>';
            
            if(self::mailConfirm() == true)
            {
                $return .= 'Vous devez confirmer votre adresse email pour utiliser votre compte';
                return $return;
            }
        }

        return $return;
    }
    */
    public function mailConfirmTrue()
    {
        $return = '<p>Votre adresse email a bien été validée, merci</p>';

        return $return;
    }
    
    private function showErrors($nbErrors,$errorsListing)
    {
        $return = '<p>Il existe '.$nbErrors.' erreurs';
        
        foreach($errorsListing as $errorsEcho)
        {
            $return .= "<p>$errorsEcho</p>";
        }
        return $return;
    }
    
    public function showErrorsRegister()
    {
        return self::showErrors(self::nbErrors(),self::errorsListing());
    }
    
    public function showErrorsPseudoLogin()
    {
        return self::showErrors(self::nbErrorsPseudoLogin(),self::errorsListingPseudoLogin());
    }
    
    public function showErrorsmailConfirm()
    {
        return self::showErrors(self::nbErrorsValidationEmail(),self::errorsListingValidationEmail());
    }
    
    public function loginTrue()
    {
            $return = 'Connexion réalisée avec succès, accéder à
                <a href="'.$this->langue_pays_abrege.'/espace-membres">l\'espace membre</a>';

        return $return;
    }
}