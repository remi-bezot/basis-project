<?php
declare(strict_types=1);
namespace StructureBase\mixte\classesManager ;
 
class UserRightsManager implements UserRightsManagerInterface
{
    private static $checkAdminPrepare;
    private static $emailManagerPrepare;
    private static $pseudoManagerPrepare;
    
    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }

    private function checkAdminPrepare()
    {
        if(empty(self::$checkAdminPrepare))
        {
        self::$checkAdminPrepare = self::getDbInstance()->prepare('SELECT members_username,members_type FROM members
        WHERE members_id = :members_id');
        }
        return self::$checkAdminPrepare;
    }

    public function checkPasswordExecute($username)
    {
        $checkAdminPrepare = self::checkAdminPrepare();

        $attributes = array(
            'members_id'=>$username,
            );
        $emailManager = self::getDbInstance()->execute($checkAdminPrepare,$attributes);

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
    
    public function newMember($lastName,$firstName,$email,$userName,$password,$key)
    {
        $passwordCrypt = password_hash($password, PASSWORD_DEFAULT);
        $newMember = self::getDbInstance()->prepare('INSERT INTO
        members
        (members_username,members_pass,members_last_name,members_first_name,members_email,members_confirm_key)
        SELECT :members_username,:members_pass,:members_last_name,:members_first_name,:members_email,:members_confirm_key');
	
	$newMember->bindParam(':members_username',$userName,PDO::PARAM_STR);
        $newMember->bindParam(':members_pass',$passwordCrypt,PDO::PARAM_STR);
        $newMember->bindParam(':members_last_name',$lastName,PDO::PARAM_STR);
        $newMember->bindParam(':members_first_name',$firstName,PDO::PARAM_STR);
        $newMember->bindParam(':members_email',$email,PDO::PARAM_STR);
        $newMember->bindParam(':members_confirm_key',$key,PDO::PARAM_STR);
	$execute = $newMember->execute();

        return $execute;
    }
}