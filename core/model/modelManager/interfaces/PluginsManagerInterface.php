<?php

namespace Core\model\modelManager\interfaces;

interface PluginsManagerInterface
{
    public function plugindefaultManager();
    public function pluginEverywhereManager();
    public function findPluginIdWithUrlExecute($explodeTitle);
    public function findPluginIdHomePageManager();
}