<?php
declare(strict_types=1);
namespace Plugins\membersShip\hybrid\src\model ;

use \Plugins\membersShip\hybrid\src\model\UserDatasInterface ;
use \Plugins\membersShip\hybrid\src\model\UserDatas ;

class UserDatas implements UserDatasInterface
{
    private static $userId;
    private static $userType;

    public function __construct()
    {
    }

    private function userDatas($datas)
    {
        if(empty(self::$userId) && empty(self::$userType))
        {
            if(!empty($datas))
            {
                $arrayDatas = explode(',',$datas);
                $userId = $arrayDatas[0];
                $userType = $arrayDatas[1];
            }
            else
            {
                $userId = null;
                $userType = null;
            }
            self::$userId = $userId;
            self::$userType = $userType;
        }
        return [self::$userId,self::$userType];
    }

    public function userId($loggedUser)
    {
        [$userId,$userType]=self::userDatas($loggedUser);
        unset($userType);
        return $userId;
    }

    public function userType($loggedUser)
    {
        [$userId,$userType]=self::userDatas($loggedUser);
        unset($userId);
        return $userType;
    }
}