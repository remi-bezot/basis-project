<?php
declare(strict_types=1);
namespace Core\hybrid\src\model ;

class Link implements LinkInterface
{
    public function addressing($address)
    {
        $filterAdress = ''.$_SERVER['DOCUMENT_ROOT'].'/'.$address.'';
        return $filterAdress;
    }
}