<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \DateTimeImmutable;
use Core\model\modelSendDatasController\interfaces\DateClassInterface;

class DateClass implements DateClassInterface
{
    private $showDate = "";

    public function showDate($date)
    {
        if (is_string($date)) {
            $dateTimeImmutable = new DateTimeImmutable($date);
            $this->showDate = $dateTimeImmutable->format('d-m-Y H:i:s');
        }
        return $this->showDate;
    }
}