<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\interfaces\LinkInterface;

class Linking implements LinkInterface
{
    public function addressing($address)
    {
        return $filterAdress = '' . $_SERVER['DOCUMENT_ROOT'] . '/' . $address . '';
    }
}