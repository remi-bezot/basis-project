<?php

namespace Core\model\modelCheckDatas\classes;

class SlugValues implements \Core\model\modelCheckDatas\interfaces\SlugValuesInterface
{
    public function slugName($path)
    {
        if (!empty($path[4])) {
            return $path[4];
        }
        return null;
    }
}