<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\interfaces\FormatingTextInterface;
use Core\model\modelSendDatasController\classes\ManagementBbCode;
use Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface;

class FormatingText implements FormatingTextInterface
{
    private $ManagementBbCode;

    private function managementBbCodeInterface(ManagementBbCodeInterface $ManagementBbCode)
    {
        return $this->ManagementBbCode = $ManagementBbCode;
    }

    protected function managementBbCodeAssignment()
    {
        return self::managementBbCodeInterface(new ManagementBbCode);
    }

    public function traitementAjoutCode($text)
    {
        return self::managementBbCodeAssignment()->code($text);
    }
}