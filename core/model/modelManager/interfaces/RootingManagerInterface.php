<?php

namespace Core\model\modelManager\interfaces;

interface RootingManagerInterface
{
    public function createSlugGroupPagesSearchManager(string $groupPages, string $countryLanguage, string $last);
    public function slugGroupManager($param0, $param1, $countryLanguage, $type);
    public function groupPagesSearchManager($param0, $countryLanguage,$type);
    public function slugGroupSearchManager($param0, $countryLanguage, $type);
    public function homeManager($group, $param1, $type);
    public function rootingManager($url, $countryLanguage);
}