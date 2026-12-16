<?php

declare(strict_types=1);

namespace Plugins\membersShip\hybrid\src\modelManager\classes;

//use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;

class AuthentificationManager implements \Plugins\membersShip\hybrid\src\modelManager\interfaces\AuthentificationManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    private $nickname;
    private static $confirmEmailPrepare;
    private static $checkLoginPrepare;

    public function setNickname($nickname)
    {
        $this->nickname = $nickname;
    }

    private function confirmEmailPrepare()
    {
        if (empty(self::$confirmEmailPrepare)) {
            self::$confirmEmailPrepare = self::getDbInstance()->prepare('SELECT members_username,members_confirm_key,
            members_state_email,COUNT(*) as count
            FROM members
            WHERE members_username = :members_username AND members_confirm_key = :members_confirm_key');
        }
        return self::$confirmEmailPrepare;
    }

    public function confirmEmailExecute($nickname, $key)
    {
        $confirmEmailPrepare = self::confirmEmailPrepare();

        $attributes = array(
            'members_username' => $nickname,
            'members_confirm_key' => $key
        );
        $emailManager = self::execute($confirmEmailPrepare, $attributes);

        return $emailManager;
    }

    public function updateEmailAccount($nickname)
    {
        $empty = '';
        $stateAccount = 2;
        $stateEmail = 2;

        $updateEmailAccountPrepare = self::getDbInstance()->prepare('UPDATE members
	SET members_confirm_key=:members_confirm_key,members_state_member=:members_state_member,
        members_state_email=:members_state_email
        WHERE members_username=:members_username');

        $attributes = array(
            'members_confirm_key' => $empty,
            'members_state_member' => $stateAccount,
            'members_state_email' => $stateEmail,
            'members_username' => $nickname
        );
        //return self::execute($updateEmailAccountPrepare,$attributes);
    }

    private function checkLoginPrepare()
    {
        if (empty(self::$checkLoginPrepare)) {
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
            'members_username' => $nickname
        );
        $checkLogin = self::execute($checkLoginPrepare, $attributes);

        return $checkLogin;
    }

    public function loginUpdate($nickname)
    {
        $loginUpdatePrepare = self::getDbInstance()->prepare('UPDATE members
	SET members_last_connexion=NOW()
        WHERE members_username=:members_username');

        $attributes = array(
            'members_username' => $nickname
        );
        //return self::execute($loginUpdatePrepare,$attributes);
    }
}