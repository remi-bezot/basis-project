<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \DateTimeImmutable;
use Core\model\modelSendDatasController\interfaces\DateClassInterface;

class DateClass implements DateClassInterface
{
    function showDate($date)
    {
        if (is_string($date)) {
            $dateTimeImmutable = new DateTimeImmutable($date);
            $showDate = $dateTimeImmutable->format('d-m-Y H:i:s');
        } else {
            $showDate = '';
        }
        return $showDate;
    }
}