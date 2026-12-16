<?php

namespace Core\library\classes;

class checkValues
{
    public function isIterable($data)
    {
        if (is_iterable($data)) {
            return true;
        } else {
            return false;
        }
    }
}