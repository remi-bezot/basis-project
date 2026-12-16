<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\traits;

trait ManagementArrayTrait
{
    public function arraySort($array)
    {
        if (!empty($array)) {
            if (is_array($array)) {
                ksort($array);
            }
        }

        return $array;
    }
}