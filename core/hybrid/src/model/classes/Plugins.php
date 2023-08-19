<?php
declare(strict_types=1);
namespace Core\hybrid\src\model\classes ;

use \Core\hybrid\src\modelManager\interfaces\PluginsManagerInterface ;
use \Core\hybrid\src\modelManager\classes\PluginsManager ;
use \Core\hybrid\src\model\interfaces\PluginsInterface ;

class Plugins implements PluginsInterface
{
    private $pluginsManager;

    protected function setPluginsManager(PluginsManagerInterface $pluginsManager)
    {
        $this->pluginsManager=$pluginsManager;
        return $this->pluginsManager;
    }

    protected function getPluginsManager()
    {
       return self::setPluginsManager(new PluginsManager);
    }

    public function setPluginsIdNb()
    {
        [$nb_total_plugins,$pluginId] = self::getPluginsManager()->verificationPluginsManager();
        return[$nb_total_plugins,$pluginId];
    }

    public function setPluginsId()
    {
        [$nb_total_plugins,$pluginId] = self::setPluginsIdNb();

        if(!is_string($pluginId))
        {
            $pluginId=strval($pluginId);
        }
        return $pluginId;
    }
    
    public function getPluginsId()
    {
        $pluginId = self::setPluginsId();
        return $pluginId;
    }

    public function getPluginsNb()
    {
        [$nb_total_plugins,$pluginId] = self::setPluginsIdNb();
        unset($pluginId);
        return $nb_total_plugins;
    }
}