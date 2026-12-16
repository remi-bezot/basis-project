<?php

namespace Core\model\modelManager\interfaces;

interface MenuManagerInterface
{
    public function menuExecute($menuDisposition, $countryLanguage);
}