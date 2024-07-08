<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelManager\interfaces\PluginsManagerInterface;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;

class Plugins implements PluginsInterface
{
    private $PluginsManagerInterface;
    private $ManagementUrlTitleInterface;

    public function __construct(
            PluginsManagerInterface $PluginsManagerInterface,
            ManagementUrlTitleInterface $ManagementUrlTitleInterface)
    {
        $this->PluginsManagerInterface = $PluginsManagerInterface;
        $this->ManagementUrlTitleInterface = $ManagementUrlTitleInterface;
    }

    private function isHomePage()
    {
        return $this->ManagementUrlTitleInterface->isHomePage();
    }

    public function explodeTitle()
    {
        return $this->ManagementUrlTitleInterface->explodeTitle2();
    }
    
    private function allPluginsManager()
    {
        [$nb_total_plugins, $pluginId] = $this->PluginsManagerInterface->allPluginsManager();

        return[$nb_total_plugins, $pluginId];
    }

    private function pluginsIdNumber()
    {
        [$nb_total_plugins, $pluginId] = $this->PluginsManagerInterface->checkPluginsManager();

        return[$nb_total_plugins, $pluginId];
    }

    private function pluginEverywhereManager()
    {
        $pluginsId = $this->PluginsManagerInterface->pluginEverywhereManager();
        return $pluginsId;
    }

    private function plugindefaultManager()
    {
        foreach ($this->PluginsManagerInterface->plugindefaultManager() as $datas) {
            return $datas->plugins_id;
        }
    }

    private function findPluginIdWithUrlExecute()
    {
        /*
        foreach ($this->explodeTitle() as $datas) {
            $datas = $this->PluginsManagerInterface->findPluginIdWithUrlExecute($datas);
            foreach ($datas as $return) {
                $pluginsId[] = $return->plugins_id;
            }
        }
        if (!empty($pluginsId)) {
            return $pluginsId;
        }
        */
    }

    private function findPluginIdHomePageManager()
    {
        $pluginsId = $this->PluginsManagerInterface->findPluginIdHomePageManager();

        return $pluginsId;
    }

    private function pluginsIdHomePageArray()
    {
        foreach ($this->pluginEverywhereManager() as $return) {
            $newArray[] = $return->plugins_id;
        }

        foreach ($this->findPluginIdHomePageManager() as $return) {
            $newArray[] = $return->plugins_id;
        }
        
        return $newArray;
    }

    private function pluginsIdHomePage()
    {
        return implode(",", $this->pluginsIdHomePageArray());
    }

    private function pluginsIdNotHomePageArray()
    {
        foreach ($this->pluginEverywhereManager() as $return) {
            $newArray[] = $return->plugins_id;
        }

        if (is_array($this->findPluginIdWithUrlExecute())) {
            $newArray = $this->findPluginIdWithUrlExecute();
        } else {
            $newArray[] = $this->plugindefaultManager();
        }

        return $newArray;
    }

    private function pluginsIdNotHomePage()
    {
        return implode(",", $this->pluginsIdNotHomePageArray());
    }
    
    public function allPlugins()
    {
        $array = array();

        foreach($this->allPluginsManager() as $pluginsName)
        {
            $array[] = $pluginsName;
        }
        return $array;
    }

    public function pluginIdArray(): array
    {
        if ($this->isHomePage() === true) {
            return $this->pluginsIdHomePageArray();
        } else {
            return $this->pluginsIdNotHomePageArray();
        }
    }

    public function pluginsId(): string
    {
        if ($this->isHomePage() === true) {
            return $this->pluginsIdHomePage();
        } else {
            return $this->pluginsIdNotHomePage();
        }
    }

    public function pluginsNumber()
    {
        $nb_total_plugins = $this->pluginsIdNumber()[0];
        return $nb_total_plugins;
    }
}