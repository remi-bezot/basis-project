<?php
declare(strict_types=1);

namespace Plugins\messaging\publics\src\model\classes ;

use \Plugins\messaging\publics\src\model\interfaces\MessagingInterface ;

class Messaging implements MessagingInterface
{
    public function __construct()
    {
    }
    
    public function setNewTab($newTab)
    {
        $this->newTab=$newTab;
    }
    
    public function setPattern($pattern)
    {
        $this->pattern=$pattern;
    }
    
    public function setArray($array)
    {
        $this->array=$array;
    }
    
    public function setPost($post)
    {
        $this->post=$post;
    }
    
    public function setLoggedUser($loggedUser)
    {
        $this->loggedUser=$loggedUser;
    }

    private function managerMessaging(InterfaceManagerMessaging $managerMessaging)
    {
        $this->managerMessaging=$managerMessaging;
        return $this->managerMessaging;
    }

    private function managerMessagingAffectation()
    {
        return self::managerMessaging(new ManagerMessaging);
    }
    
    private function foldersUsersExecute($loggedUser)
    {
        return self::managerMessagingAffectation()->foldersUsersExecute($loggedUser);
    }
    
    private function listingEmailExecute($loggedUser)
    {
        return self::managerMessagingAffectation()->listingEmailExecute($loggedUser);
    }

    private function autocompleteNicknameCheckExecute()
    {
        return self::managerMessagingAffectation()->autocompleteNicknameCheckExecute($this->newTab);
    }
    
    private function autocompleteNicknameExecute($arrayId)
    {
        return self::managerMessagingAffectation()->autocompleteNicknameExecute($arrayId,$this->pattern);
    }
    
    private function newMessageSendExecute($arrayId)
    {
        return self::managerMessagingAffectation()->newMessageSendExecute($arrayId,$this->pattern);
    }
    
    private function userDatas(InterfaceUserDatas $userDatas)
    {
        $this->userDatas=$userDatas;
        return $this->userDatas;
    }

    private function userDatasAffectation()
    {
        return self::userDatas(new UserDatas);
    }
    
    private function userId()
    {
        return self::userDatasAffectation()->userId($this->loggedUser);
    }
    
    public function foldersUser($loggedUser)
    {
        foreach(self::foldersUsersExecute($loggedUser) as $foldersUserDatas)
        {
            $foldersUser[] = $foldersUserDatas->email_folder_user_name;
        }
        return $foldersUser;
    }
    
    public function foldersTranslation($menu)
    {
        return $menu;
    }
    
    public function listingEmail($loggedUser)
    {
        return self::listingEmailExecute($loggedUser);
    }
    
    public function autocompleteNicknameCheck()
    {
        $i = 1;
        $arrayId = null;
        $autocompleteNickname=self::autocompleteNicknameCheckExecute();
        $countNewExplode = count($this->newTab);
        foreach($autocompleteNickname as $membersCheckDatas)
        {
        if($countNewExplode == $i)
        {
            $arrayId .= "$membersCheckDatas->members_id"; // et on ajoute celles-ci à notre tableau
        }
        else
        {
            $arrayId .= "$membersCheckDatas->members_id,"; // et on ajoute celles-ci à notre tableau
        }
        $i++;
        }
        if($arrayId === null)
        {
            $arrayId = 0;
        }
        return $arrayId;
    }
    
    public function autocompleteNickname($arrayId)
    {
        $array = array();
        $autocompleteNickname = self::autocompleteNicknameExecute($arrayId);
        foreach($autocompleteNickname as $autocompleteNicknameDatas)
        {
//$array[$admin_pays_langues_d['members_username']] = $admin_pays_langues_d['members_username'];
            array_push($array, $autocompleteNicknameDatas->members_username); // et on ajoute celles-ci à notre tableau
        }
        return $array;
    }
    
    public function autocompleteNicknameReturn()
    {
        if(is_array($this->newTab))
        {
        $arrayId=self::autocompleteNicknameCheck();
        }
        else
        {
            $arrayId = 0;
        }
        return self::autocompleteNickname($arrayId);
    }
    
    public function constructArray()
    {
        if(!empty($this->array))
            {
                $array = explode(',',$this->array);
                $countArray = count($array);
    
                if($countArray>1)
                {
                    array_pop($array);
                }
                else
                {
                    array_pop($array);
                }
                if(empty($array))
                {
                    $array = null;
                }
            }
            else
            {
                $array = null;
            }
            return $array;
    }
    
    public function checkReciepient()
    {
        $to = $this->post['to'];
        $cc = $this->post['cc'];
        $bcc = $this->post['bcc'];
        //$object = $this->post['object'];
        $message = $this->post['message'];

        if(($to=='' && $cc=='' && $bcc=='') OR ($message == ''))
        {
            return false;
        }
        else
        {
            return true;
        }
    }
    
    public function newMessageSend()
    {
        $to = $this->post['to'];
        $cc = $this->post['cc'];
        $bcc = $this->post['bcc'];
        $object = $this->post['object'];
        $message = $this->post['message'];
        $idSender = self::userId();
        self::newMessageSendExecute($to,$cc,$bcc,$object,$message,$idSender);
    }

}