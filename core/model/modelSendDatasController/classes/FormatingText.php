<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\interfaces\FormatingTextInterface;
use Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface;

class FormatingText implements FormatingTextInterface
{
    private $ManagementBbCodeInterface;

    public function __construct(
            ManagementBbCodeInterface $ManagementBbCodeInterface
            )
    {
        $this->ManagementBbCodeInterface = $ManagementBbCodeInterface;
    }

    public function traitementAjoutCode($text)
    {
        return $this->ManagementBbCodeInterface->code($text);
    }
}