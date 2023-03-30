<?php
declare(strict_types=1);

class DateClass implements InterfaceDateClass
{
    function showDate($date)
    {
        $showDate = new DateTimeImmutable($date);
        //$newDate = $date->setDate($date);
        return $showDate->format('d-m-Y H:i:s');
    }
}