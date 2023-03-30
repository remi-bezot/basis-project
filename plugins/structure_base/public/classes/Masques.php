<?php
declare(strict_types=1);

class Masques
{
    public function explodeAuto($var1,$var2)
    {
        $explosion = explode($var1,$var2);

        return $explosion;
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
            //echo'ok';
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