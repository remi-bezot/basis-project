<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\traits;

trait FilterTrait
{
    public function checkValue($data)
    {
        if (empty($data)) {
            $data = NULL;
        }
        return $data;
    }
}