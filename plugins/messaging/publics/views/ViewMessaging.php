<?php

declare(strict_types=1);

namespace Plugins\messaging\publics\views;

use \Core\hybrid\src\model\interfaces\DateClassInterface;
use \Core\hybrid\src\model\classes\DateClass;
use \Plugins\messaging\publics\src\model\interfaces\MessagingInterface;
use \Plugins\messaging\publics\src\model\classes\Messaging;

class ViewMessaging
{
    public function __construct()
    {
        
    }

    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser = $loggedUser;
    }

    public function setMenu($menu)
    {
        $this->menu = $menu;
    }

    private function messaging(MessagingInterface $messaging)
    {
        $this->messaging = $messaging;
        return $this->messaging;
    }

    private function messagingAffectation()
    {
        return self::messaging(new Messaging);
    }

    private function foldersUser()
    {
        return self::messagingAffectation()->foldersUser($this->loggedUser);
    }

    private function foldersTranslation()
    {
        return self::messagingAffectation()->foldersTranslation($this->menu);
    }

    private function listingEmail()
    {
        return self::messagingAffectation()->listingEmail($this->loggedUser);
    }

    private function dateClass(DateClassInterface $date)
    {
        $this->date = $date;
        return $this->date;
    }

    private function dateAffectation()
    {
        return self::dateClass(new DateClass);
    }

    private function showDate($date)
    {
        return self::dateAffectation()->showDate($date);
    }

    public function emailStatic()
    {
        $menuShow = "";

        foreach ($this->menu as $menu) {
            $menuShow .= "<span>$menu</span>";
        }
        //$menuShow .= "</ul>";

        return $menuShow;
    }

    public function emailFolders()
    {
        $menuShow = "";

        foreach (self::foldersTranslation() as $menu) {
            $menuShow .= "<span>$menu</span>";
        }
        foreach (self::foldersUser() as $folders) {
            $menuShow .= "<div class> > $folders</div>";
        }
        //$menuShow .= "</ul>";

        return $menuShow;
    }

    public function showEmail()
    {
        $emails = "<form method='POST' action='' name='formAdd' class='formAdd'>
                <input type='submit' name='newMessage' class='newMessage' value='Nouveau'>
                <input type='hidden' name='action' value='actionNewMessage'>
                </form>
                <form method='POST' action'' name='formShowEmail' class='formShowEmail'>
                <input type='submit' name='delete' value='Supprimer' class='delete'>";

        foreach (self::listingEmail() as $datas) {
            $date = self::showDate($datas->email_content_date);
            $emails .= "<div class='linstingEmail'><input type='checkbox' name='checkboxShowEmail[]' value='$datas->email_id'/><div class='emailUsername'>$datas->members_username</div><div class='emailObject'>$datas->email_content_object</div><div class='emailDate'>$date</div></div>";
        }
        $emails .= "<input type='hidden' name='action' value='delete'/></form>";
        return $emails;
    }

    public function newMessageErrorSend()
    {
        $showError = 'Un des champs n\'est pas remplit';
        return $showError;
    }

    public function newMessageSend()
    {
        $return = "message envoyé avec succès";
        return $return;
    }
}