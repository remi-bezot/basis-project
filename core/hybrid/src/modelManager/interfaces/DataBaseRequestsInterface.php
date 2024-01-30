<?php

namespace Core\hybrid\src\modelManager\interfaces;

interface DataBaseRequestsInterface
{

    public function query($sql);

    public function prepare($sql);
}