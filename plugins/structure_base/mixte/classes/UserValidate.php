<?php
declare(strict_types=1);

class User2
{
    private string $username;
    private string $password;

    public function __construct()
    {
    }
    
    public function setUsername($username)
    {
        $this->username=$username;
        return $this;
    }
    
    public function isUsername()
    {
        $value = 0;

        if(is_string($this->username))
        {
            //return true;
            $value++;
        }
        $nb_characters = strlen($this->username);
        if($nb_characters > 5 && $nb_characters <20)
        {
            $value++;
        }
        if($value == 2)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function isPassword()
    {
        $value = 0;

        if(is_string($this->username))
        {
            $value++;
        }
        $nb_characters = strlen($this->username);
        if($nb_characters > 8  && $nb_characters <32)
        {
            $value++;
        }
        if($value == 2)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function register($email)
    {
        $value = 0;
        $email = str_replace(' ','',$email);
        $username = str_replace(' ','',$this->username);
        $masques = new Masques;
        
        if($masques->isEmail($email))
        {
            $value++;
        }
        if(self::isUsername($username))
        {
            $value++;
        }
        if($value == 2)
        {
            echo'ok';
        }
        else
        {
            echo 'erreur lors de l\'inscription';
        }
    }

    public function login($password)
    {
        $value = 0;
        $username = str_replace(' ','',$this->username);
        $password = str_replace(' ','',$password);
        if(self::isUsername($username))
        {
            $value++;
        }
        if(self::isPassword($password))
        {
            $value++;
        }
        if($value==2)
        {
        $value = 0;

        $check_username_pass_d = $this->verification_password;
        $verification_password_nb = $this->verification_password_nb;

        if($verification_password_nb==1)
        {
        if($check_username_pass_d['members_pass'] !== NULL)
        {
        if(password_verify($password, $check_username_pass_d['members_pass']))
        {
        echo 'Connexion OK';
        }
        else
        {
        $value++;
        }
        }
        else
        {
        $value++;
        }
        }
        else
        {
        $value++;
        }
        }
        else
        {
            $value++;
        }
        if($value >= 1)
        {
            echo 'Nom d\'utilisateur ou mot de passe erroné';
        }
    }
    
    //register
    //login
    //logout
    //update account
}