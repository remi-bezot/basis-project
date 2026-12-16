<?php

declare(strict_types=1);

namespace Plugins\messaging\publics\src\modelManager\classes;

use \Plugins\messaging\publics\src\modelManager\interfaces\InterfaceManagerMessaging;
//use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;

class ManagerMessaging implements InterfaceManagerMessaging
{
    //use DataBaseRequestsPDOTrait;

    private static $foldersUsersPrepare;
    private static $listingEmailPrepare;
    private static $autocompleteNicknameCheckPrepare;
    private static $autocompleteNicknamePrepare;

    private function userDatas(UserDatasInterface $userDatas)
    {
        $this->userDatas = $userDatas;
        return $this->userDatas;
    }

    protected function userDatasAffectation()
    {
        return self::userDatas(new UserDatas);
    }

    protected function userId($loggedUser)
    {
        return self::userDatasAffectation()->userId($loggedUser);
    }

    private function foldersUsersPrepare()
    {
        if (empty(self::$foldersUsersPrepare)) {
            self::$foldersUsersPrepare = self::getDbInstance()->prepare('SELECT email_folder_user_name
                   FROM email_folder_user WHERE email_folder_user_member = :email_folder_user_member');
        }
        return self::$foldersUsersPrepare;
    }

    public function foldersUsersExecute($loggedUser)
    {
        $foldersUsersPrepare = self::foldersUsersPrepare();
        $id = self::userId($loggedUser);

        $attributes = array(
            'email_folder_user_member' => $id
        );
        $foldersUsers = self::execute($foldersUsersPrepare, $attributes);

        return $foldersUsers;
    }

    private function listingEmailPrepare()
    {
        if (empty(self::$listingEmailPrepare)) {
            self::$listingEmailPrepare = self::getDbInstance()->prepare('SELECT
                email_id,email_content_object,email_content_date,
                memb1.members_username,memb2.members_username
                FROM email
                LEFT JOIN email_reciepient ON email_recipient_id = email_reciepient
                LEFT JOIN email_sender ON email_sender_id = email_sender
                LEFT JOIN members as memb1 ON memb1.members_id = email_sender_user
                LEFT JOIN members as memb2 ON memb2.members_id = email_recipient_user
                LEFT JOIN email_content ON email_content_id = email_email_content
                WHERE (email_recipient_user = :email_user OR email_sender_user=:email_user)
                AND (email_reciepient_folder = :email_folder OR email_sender_folder = :email_folder)');
        }
        return self::$listingEmailPrepare;
    }

    public function listingEmailExecute($loggedUser)
    {
        $listingEmailPrepare = self::listingEmailPrepare();

        $id = self::userId($loggedUser);

        $attributes = array(
            'email_user' => $id,
            'email_folder' => 1
        );
        $listingEmail = self::execute($listingEmailPrepare, $attributes);

        return $listingEmail;
    }

    private function autocompleteNicknameCheckPrepare()
    {
        if (empty(self::$autocompleteNicknameCheckPrepare)) {
            self::$autocompleteNicknameCheckPrepare = self::getDbInstance()->prepare('SELECT members_id FROM members
            WHERE members_username = :members_username');
        }
        return self::$autocompleteNicknameCheckPrepare;
    }

    public function autocompleteNicknameCheckExecute($newTab)
    {
        $autocompleteNicknameCheckPrepare = self::autocompleteNicknameCheckPrepare();

        foreach ($newTab as $explodeDatas) {
            $attributes = array(
                'members_username' => $explodeDatas
            );
            $autocompleteNicknameCheck[] = self::execute($autocompleteNicknameCheckPrepare, $attributes, 1);
        }
        unset($newTab);
        return $autocompleteNicknameCheck;
    }

    private function autocompleteNicknamePrepare($arrayId)
    {
        if (empty(self::$autocompleteNicknamePrepare)) {
            self::$autocompleteNicknamePrepare = self::getDbInstance()->prepare('SELECT members_username FROM members
            WHERE members_username LIKE :members_username AND members_id NOT IN(' . $arrayId . ')');
        }
        return self::$autocompleteNicknamePrepare;
    }

    public function autocompleteNicknameExecute($arrayId, $pattern)
    {
        $autocompleteNicknamePrepare = self::autocompleteNicknamePrepare($arrayId, $pattern);

        $attributes = array(
            'members_username' => $pattern
        );
        $autocompleteNickname = self::execute($autocompleteNicknamePrepare, $attributes);

        return $autocompleteNickname;
    }

    private function newMessageParams($reciepient, $lastInsert, $default, $insertEmailReciepient)
    {
        if (!empty($reciepient)) {
            $reciepientTab = explode($reciepient);
            foreach ($reciepientTab as $user) {
                $attributes = array
                            (
                            'email_reciepient_user' => $user,
                            'email_reciepient_email' => $lastInsert,
                            'email_folder_default_recipe' => $default
                );
                $insertEmailReciepient = self::execute($insertEmailReciepient, $attributes);
            }
            unset($user);
        }
    }

    public function newMessageExecute($to = null, $cc = null, $bcc = null, $object = null, $message, $idSender)
    {
        $default = 1;

        $insertEmailContentPrepare = self::getDbInstance()->prepare('INSERT INTO
        email_content
        (email_content_object,email_content_to,email_content_cc,email_content_bcc,
        email_content_message,email_content_date)
        SELECT :email_content_object,:email_content_to,:email_content_cc,:email_content_bcc,
        email_content_message,NOW()');

        $attributes = array
                    (
                    'email_content_object' => $object,
                    'email_content_to' => $to,
                    'email_content_cc' => $cc,
                    'email_content_bcc' => $bcc,
                    'email_content_message' => $message
        );
        //self::execute($insertEmailContentPrepare,$attributes);

        $lastInsert = self::getDbInstance()->lastInsertId();

        $insertEmailSenderPrepare = self::getDbInstance()->prepare('INSERT INTO
        email_sender
        (email_sender_user,email_sender_email,email_sender_folder)
        SELECT :email_sender_user,:email_sender_email,
        (SELECT email_folder_default_id FROM email_folder_default WHERE email_folder_default_sender = :email_folder_default_sender)');

        $attributes = array
                    (
                    'email_sender_user' => $idSender,
                    'email_sender_email' => $lastInsert,
                    'email_folder_default_sender' => $default
        );
        //self::execute($insertEmailSenderPrepare,$attributes);

        $insertEmailReciepient = self::getDbInstance()->prepare('INSERT INTO
        email_reciepient
        (email_reciepient_user,email_reciepient_email,email_reciepient_folder)
        SELECT :email_reciepient_user,:email_reciepient_email,
        (SELECT email_folder_default_id FROM email_folder_default WHERE email_folder_default_recipe = :email_folder_default_recipe)');

        self::newMessageParams($to, $lastInsert, $default, $insertEmailReciepient);
        self::newMessageParams($cc, $lastInsert, $default, $insertEmailReciepient);
        self::newMessageParams($bcc, $lastInsert, $default, $insertEmailReciepient);
    }

    private function deleteParams($array, $lastInsert, $default, $insertEmailReciepient)
    {
        //delete email_id when user_id
        if (!empty($array)) {
            //$reciepientTab = explode($reciepient);
            foreach ($array as $arrayDatas) {
                $attributes = array
                            (
                            'email_reciepient_user' => $user,
                            'email_reciepient_email' => $lastInsert,
                            'email_folder_default_recipe' => $default
                );
                //self::execute($insertEmailReciepient,$attributes);
            }
            unset($user);
        }
    }

    public function delete()
    {
        $delete = self::getDbInstance()->prepare('DELETE FROM blog_messages
        WHERE blog_messages_url = :blog_messages_url
        ');
        $attributes = array
                    (
                    'blog_messages_url' => $this->url
        );
        //self::execute($delete,$attributes);
    }

    private function emptyTrashParams($reciepient, $lastInsert, $default, $insertEmailReciepient)
    {
        if (!empty($reciepient)) {
            $reciepientTab = explode($reciepient);
            foreach ($reciepientTab as $user) {
                $attributes = array
                            (
                            'email_reciepient_user' => $user,
                            'email_reciepient_email' => $lastInsert,
                            'email_folder_default_recipe' => $default
                );
                //self::execute($insertEmailReciepient,$attributes);
            }
            unset($user);
        }
    }

    public function emptyTrash()
    {
        $delete = self::getDbInstance()->prepare('DELETE FROM blog_messages
        WHERE blog_messages_url = :blog_messages_url
        ');

        $attributes = array
                    (
                    'blog_messages_url' => $this->url
        );
        //self::execute($delete,$attributes);
    }
}