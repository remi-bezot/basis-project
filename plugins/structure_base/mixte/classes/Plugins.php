<?php
declare(strict_types=1);

class Plugins implements PluginsInterface
{
    protected function setPluginsManager(PluginsManagerInterface $plugins_manager)
    {
        $this->plugins_manager=$plugins_manager;
        return $this->plugins_manager;
    }

    protected function getPluginsManager()
    {
       return self::setPluginsManager(new PluginsManager);
    }

    public function setPluginsIdNb()
    {
        [$nb_total_plugins,$plugin_id] = self::getPluginsManager()->verificationPluginsManager();

        return[$nb_total_plugins,$plugin_id];
    }
    
    public function setPluginsId()
    {
        [$nb_total_plugins,$plugin_id] = self::setPluginsIdNb();

        if(!is_string($plugin_id))
        {
            $plugin_id=strval($plugin_id);
        }

        return $plugin_id;
    }
    
    public function getPluginsId()
    {
        $plugin_id = self::setPluginsId();

        return $plugin_id;
    }

    public function getPluginsNb()
    {
        [$nb_total_plugins,$plugin_id] = self::setPluginsIdNb();

        return $nb_total_plugins;
    }
    /*
    public function transformationPlugins()
    {
        $plugins_id = '';

        return $plugins_id;
    }
    */
}