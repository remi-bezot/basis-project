<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

class Masques
{
    public function explodeAuto($separator,$string)
    {
        if(!empty($string))
        {
            $explode = explode($separator,$string);
            unset($string);
        }
        else
        {
            $explode = '';
        }
        unset($separator);
        return $explode;
    }

    public function isEmail($email)
    {
        $value = 0;
        if(strlen($email) > 5)
        {
            $value++;
        }
        if(filter_var($email,FILTER_VALIDATE_EMAIL))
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
}