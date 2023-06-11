<?php
declare(strict_types=1);
namespace Plugins\membersShip\hybrid\src\modelManager ;
 
class UserManager implements UserManagerInterface
{
    private $firstName;
    private $lastName;
    private $email;
    private $password;
    private $userName;

    private static $checkUsernamePasswordPrepare;
    private static $emailManagerPrepare;
    private static $pseudoManagerPrepare;
    private static $valuesLoginPrepare;
    
    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }
    
    private function validatorUser(ValidatorUserInterface $validatorUser)
    {
        $this->validatorUser=$validatorUser;
        return $this->validatorUser;
    }

    protected function validatorUserAffectation()
    {
        return self::ValidatorUser(new ValidatorUser);
    }
    
    private function emailCreateKey()
    {
        return self::validatorUserAffectation()->emailCreateKey();
    }

    //debut setters

    public function setFirstName($firstName)
    {
	$this->firstName=$firstName;
    }

    public function setLastName($lastName)
    {
	$this->lastName=$lastName;
    }
    
    public function setEmail($email)
    {
        $this->email=$email;
    }
    
    public function setPassword($password)
    {
        $this->password=$password;
    }
    
    public function setNickname($nickname)
    {
        $this->nickname=$nickname;
    }
    
    public function setKey($key)
    {
        $this->key=$key;
    }
    
    //fin setters

    private function checkPasswordPrepare()
    {
        if(empty(self::$checkUsernamePasswordPrepare))
        {
        self::$checkUsernamePasswordPrepare = self::getDbInstance()->prepare('SELECT members_username,members_pass FROM members
        WHERE members_username = :members_username');
        }
        return self::$checkUsernamePasswordPrepare;
    }

    public function checkPasswordExecute($username)
    {
        $checkUsernamePasswordPrepare = self::checkPasswordPrepare();

        $attributes = array(
            'members_username'=>$username,
            );
        $emailManager = self::getDbInstance()->execute($checkUsernamePasswordPrepare,$attributes);

        return $emailManager;
    }

    private function emailManagerPrepare()
    {
        if(empty(self::$emailManagerPrepare))
        {
            self::$emailManagerPrepare = self::getDbInstance()->prepare('SELECT
                members_email,COUNT(members_email) AS count
            FROM members
            WHERE members_email = :members_email');
        }
            return self::$emailManagerPrepare;
    }

    public function emailManager($membersEmail)
    {
        $emailManagerPrepare=self::emailManagerPrepare();

        $attributes = array(
            'members_email'=>$membersEmail,
            );
        $emailManager = self::getDbInstance()->execute($emailManagerPrepare,$attributes);

        return $emailManager;
    }
    
    private function pseudoManagerPrepare()
    {
        if(empty(self::$pseudoManagerPrepare))
        {
            self::$pseudoManagerPrepare = self::getDbInstance()->prepare('SELECT COUNT(members_username) as count
            FROM members
            WHERE members_username = :members_username');
        }
            return self::$pseudoManagerPrepare;
    }

    public function pseudoManager($membersPseudo)
    {
        $pseudoManagerPrepare=self::pseudoManagerPrepare();

        $attributes = array(
            'members_username'=>$membersPseudo,
            );
        $pseudoManager = self::getDbInstance()->execute($pseudoManagerPrepare,$attributes);

        return $pseudoManager;
    }
    
    public function newMember()
    {
        
        $passwordCrypt = password_hash($this->password, PASSWORD_DEFAULT);
        $newMember = self::getDbInstance()->prepare('INSERT INTO
        members
        (members_username,members_pass,members_last_name,members_first_name,members_email,members_confirm_key)
        SELECT :members_username,:members_pass,:members_last_name,:members_first_name,:members_email,:members_confirm_key');
	
	$newMember->bindParam(':members_username',$this->nickname,PDO::PARAM_STR);
        $newMember->bindParam(':members_pass',$passwordCrypt,PDO::PARAM_STR);
        $newMember->bindParam(':members_last_name',$this->lastName,PDO::PARAM_STR);
        $newMember->bindParam(':members_first_name',$this->firstName,PDO::PARAM_STR);
        $newMember->bindParam(':members_email',$this->email,PDO::PARAM_STR);
        $newMember->bindParam(':members_confirm_key',$this->key,PDO::PARAM_STR);
	$execute = $newMember->execute();

        return $execute;
    }
    
    private function valuesLoginPrepare()
    {
        if(empty(self::$valuesLoginPrepare))
        {
            self::$valuesLoginPrepare = self::getDbInstance()->prepare('SELECT members_id,members_type
            FROM members
            WHERE members_username = :members_username');
        }
            return self::$valuesLoginPrepare;
    }
    
    public function valuesLogin($membersPseudo)
    {
        $valuesLoginPrepare=self::valuesLoginPrepare();

        $attributes = array(
            'members_username'=>$membersPseudo,
            );
        $valuesLogin = self::getDbInstance()->execute($valuesLoginPrepare,$attributes);

        return $valuesLogin;
    }
}