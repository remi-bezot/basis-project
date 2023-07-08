<?php
declare(strict_types=1);
namespace Core\hybrid\src\model\classes ;

use \DateTimeImmutable ;

class DateClass implements DateClassInterface
{
    function showDate($date)
    {
        if(is_string($date))
        {
            $dateTimeImmutable = new DateTimeImmutable($date);
            $showDate = $dateTimeImmutable->format('d-m-Y H:i:s');
        }
        else
        {
            $showDate = '';
        }

        return $showDate;
    }
}