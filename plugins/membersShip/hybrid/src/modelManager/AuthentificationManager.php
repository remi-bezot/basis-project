<?php
declare(strict_types=1);
namespace Plugins\membersShip\hybrid\src\modelManager ;

class AuthentificationManager implements AuthentificationManagerInterface
{
    private $nickname;

    private static $confirmEmailPrepare;
    private static $checkLoginPrepare;

    public function __construct()
    {
    }

    public function setNickname($nickname)
    {
        $this->nickname=$nickname;
    }
    
    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }
    
    private function confirmEmailPrepare()
    {
        if(empty(self::$confirmEmailPrepare))
        {
            self::$confirmEmailPrepare = self::getDbInstance()->prepare('SELECT members_username,members_confirm_key,
            members_state_email,COUNT(*) as count
            FROM members
            WHERE members_username = :members_username AND members_confirm_key = :members_confirm_key');
        }
        return self::$confirmEmailPrepare;
    }

    public function confirmEmailExecute($nickname,$key)
    {
        $confirmEmailPrepare = self::confirmEmailPrepare();

        $attributes = array(
            'members_username'=>$nickname,
            'members_confirm_key'=>$key
            );
        $emailManager = self::getDbInstance()->execute($confirmEmailPrepare,$attributes);

        return $emailManager;
    }
    
    public function updateEmailAccount($nickname)
    {
        $empty = '';
        $stateAccount = 2;
        $stateEmail = 2;

        $updateEmailAccount = self::getDbInstance()->prepare('UPDATE members
	SET members_confirm_key=:members_confirm_key,members_state_member=:members_state_member,
        members_state_email=:members_state_email
        WHERE members_username=:members_username');
		
        $updateEmailAccount->bindParam(':members_confirm_key',$empty,PDO::PARAM_STR);
	$updateEmailAccount->bindParam(':members_state_member',$stateAccount,PDO::PARAM_STR);
        $updateEmailAccount->bindParam(':members_state_email',$stateEmail,PDO::PARAM_INT);
        $updateEmailAccount->bindParam(':members_username',$nickname,PDO::PARAM_STR);

	$execute = $updateEmailAccount->execute();

        return $execute;
    }
    
    private function checkLoginPrepare()
    {
        if(empty(self::$checkLoginPrepare))
        {
            self::$checkLoginPrepare = self::getDbInstance()->prepare('SELECT members_username,members_pass,COUNT(*) as count
            FROM members
            WHERE members_username = :members_username');
        }
        return self::$checkLoginPrepare;
    }

    public function checkLoginExecute($nickname)
    {
        $checkLoginPrepare = self::checkLoginPrepare();

        $attributes = array(
            'members_username'=>$nickname
            );
        $checkLogin = self::getDbInstance()->execute($checkLoginPrepare,$attributes);

        return $checkLogin;
    }
    
    public function loginUpdate($nickname)
    {
        $loginUpdate = self::getDbInstance()->prepare('UPDATE members
	SET members_last_connexion=NOW()
        WHERE members_username=:members_username');

        $loginUpdate->bindParam(':members_username',$nickname,PDO::PARAM_STR);

	$execute = $loginUpdate->execute();

        return $execute;
    }
}