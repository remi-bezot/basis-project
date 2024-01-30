<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

use Core\hybrid\src\model\interfaces\LinkInterface;

class Link implements LinkInterface
{
    public function addressing($address)
    {
        $filterAdress = '' . $_SERVER['DOCUMENT_ROOT'] . '/' . $address . '';
        return $filterAdress;
    }
}