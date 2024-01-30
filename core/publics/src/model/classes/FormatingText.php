<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use Core\publics\src\model\interfaces\FormatingTextInterface;
use \Core\hybrid\src\model\classes\ManagementBbCode;
use \Core\hybrid\src\model\interfaces\ManagementBbCodeInterface;

class FormatingText implements FormatingTextInterface
{
    private $ManagementBbCode;

    private function managementBbCodeInterface(ManagementBbCodeInterface $ManagementBbCode)
    {
        $this->ManagementBbCode = $ManagementBbCode;
        return $this->ManagementBbCode;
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