<?php

namespace Core\library\traits;

trait CheckValuesTraits
{
    public function isIterable($value)
    {
        if (is_iterable($value)) {
            return true;
        }
        return false;
    }

    public function checkDatas($datas)
    {
        if (!empty($datas)) {
            if (is_string($datas)) {
                $datas = self::filterDatas($datas);
            }
        } else {
            $datas = null;
        }
        return $datas;
    }

    public function isArray($value)
    {
        if (is_array($value)) {
            return true;
        }
        return false;
    }

    public function isString($value)
    {
        if (is_string($value)) {
            return true;
        }
        return false;
    }
}