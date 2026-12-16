<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelFormate\interfaces\MenuFormateInterface;
use Core\model\modelSendDatasController\interfaces\MenuInterface;

class MenuDatas implements MenuInterface
{
    private $MenuCheckDatasInterface;

    public function __construct(
            MenuFormateInterface $MenuCheckDatasInterface
    )
    {
        $this->MenuCheckDatasInterface = $MenuCheckDatasInterface;
    }

    public function sendDatas($menuDisposition, $countryLanguage)
    {
        return $this->MenuCheckDatasInterface->menuDatas($menuDisposition, $countryLanguage);
    }
}