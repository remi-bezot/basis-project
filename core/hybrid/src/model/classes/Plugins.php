<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

use \Core\hybrid\src\modelManager\interfaces\PluginsManagerInterface;
use \Core\hybrid\src\modelManager\classes\PluginsManager;
use \Core\hybrid\src\model\interfaces\PluginsInterface;

class Plugins implements PluginsInterface
{
    private $PluginsManager;

    protected function pluginsManagerInterface(PluginsManagerInterface $PluginsManager)
    {
        $this->PluginsManager = $PluginsManager;
        return $this->PluginsManager;
    }

    protected function pluginsManagerAssignment()
    {
        return self::pluginsManagerInterface(new PluginsManager);
    }

    public function pluginsIdNumber()
    {
        [$nb_total_plugins, $pluginId] = self::pluginsManagerAssignment()->checkPluginsManager();
        return[$nb_total_plugins, $pluginId];
    }

    public function pluginsId()
    {
        [$nb_total_plugins, $pluginId] = self::pluginsIdNumber();
        unset($nb_total_plugins);
        if (!is_string($pluginId)) {
            $pluginId = strval($pluginId);
        }
        return $pluginId;
    }

    public function pluginsNumber()
    {
        [$nb_total_plugins, $pluginId] = self::pluginsIdNumber();
        unset($pluginId);
        return $nb_total_plugins;
    }
}