<?php

namespace Core\model\modelManager\interfaces;

interface RootingManagerInterface
{
    public function homeManager($group, $param1, $type);
    public function rootingManager($url, $countryLanguage);
}