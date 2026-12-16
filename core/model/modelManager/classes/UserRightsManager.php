<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

//use \Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\model\modelManager\interfaces\UserRightsManagerInterface;

class UserRightsManager implements UserRightsManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    private static $checkAdminManagerPrepare;
    private static $emailManagerPrepare;
    private static $usernameManagerPrepare;

    private function checkAdminManagerPrepare()
    {
        if (empty(self::$checkAdminManagerPrepare)) {
            self::$checkAdminManagerPrepare = self::getDbInstance()->prepare('SELECT members_username,members_type
                FROM members
            WHERE members_id = :members_id');
        }
        return self::$checkAdminManagerPrepare;
    }

    public function checkPasswordManager($username)
    {
        $checkAdminManagerPrepare = self::checkAdminManagerPrepare();
        $attributes = array(
            'members_id' => $username
        );
        $emailManager = self::execute($checkAdminManagerPrepare, $attributes);
        return $emailManager;
    }

    private function emailManagerPrepare()
    {
        if (empty(self::$emailManagerPrepare)) {
            self::$emailManagerPrepare = self::getDbInstance()->prepare('SELECT
                members_email,COUNT(members_email) AS count
            FROM members
            WHERE members_email = :members_email');
        }
        return self::$emailManagerPrepare;
    }

    public function emailManager($membersEmail)
    {
        $emailManagerPrepare = self::emailManagerPrepare();
        $attributes = array(
            'members_email' => $membersEmail
        );
        $emailManager = self::execute($emailManagerPrepare, $attributes);
        return $emailManager;
    }

    private function usernameManagerPrepare()
    {
        if (empty(self::$usernameManagerPrepare)) {
            self::$usernameManagerPrepare = self::getDbInstance()->prepare('SELECT COUNT(members_username) as count
            FROM members
            WHERE members_username = :members_username');
        }
        return self::$usernameManagerPrepare;
    }

    public function nicknameManager($username)
    {
        $usernameManagerPrepare = self::usernameManagerPrepare();
        $attributes = array(
            'members_username' => $username
        );
        $pseudoManager = self::execute($usernameManagerPrepare, $attributes);
        return $pseudoManager;
    }

    public function newMember($lastName, $firstName, $email, $username, $password, $key)
    {
        $passwordCrypt = password_hash($password, PASSWORD_DEFAULT);
        $newMemberPrepare = self::getDbInstance()->prepare('INSERT INTO
        members
        (members_username,members_pass,members_last_name,members_first_name,members_email,members_confirm_key)
        SELECT :members_username,:members_pass,:members_last_name,:members_first_name,:members_email,:members_confirm_key');

        $attributes = array(
            'members_username' => $username,
            'members_pass' => $passwordCrypt,
            'members_last_name' => $lastName,
            'members_first_name' => $firstName,
            'members_email' => $email,
            'members_confirm_key' => $key
        );
        $execute = self::execute($newMemberPrepare, $attributes);

        return $execute;
    }
}