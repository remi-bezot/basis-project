<?php

namespace Core\model\modelCheckDatas\classes;

class SlugValues implements \Core\model\modelCheckDatas\interfaces\SlugValuesInterface
{
    public function slugName(&$path)
    {
        $array = array("les-mouvements", "les-petits", "view");
        foreach ($path as $key => $value) {
            if (in_array($value, $array)) {
                unset($path[$key]);
                return $value;
            }
        }
    }
}