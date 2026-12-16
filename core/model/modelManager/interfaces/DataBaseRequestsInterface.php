<?php

namespace Core\model\modelManager\interfaces;

interface DataBaseRequestsInterface
{
    public function query($sql);
    public function prepare($sql);
}