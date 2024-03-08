<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelManager\interfaces\PluginsManagerInterface;
use \Core\model\modelManager\classes\PluginsManager;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;
use Core\model\modelSendDatasController\classes\ManagementUrlTitle;

class Plugins implements PluginsInterface
{
    private $PluginsManager;
    private $ManagementUrlTitle;

    /*
      public function __construct(PluginsManagerInterface $PluginsManager,ManagementUrlTitleInterface $ManagementUrlTitle)
      {
      $this->PluginsManager = $PluginsManager;
     $this->ManagementUrlTitle = $ManagementUrlTitle;
      }
     */
    protected function managementUrlTitleInterface(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        return $this->ManagementUrlTitle = $ManagementUrlTitle;
    }

    protected function managementUrlTitleAssignment()
    {
        return self::managementUrlTitleInterface(new ManagementUrlTitle());
    }

    private function isHomePage()
    {
        return $this->managementUrlTitleAssignment()->isHomePage();
    }

    public function explodeTitle()
    {
        return $this->managementurlTitleAssignment()->explodeTitle2();
    }

    protected function pluginsManagerInterface(PluginsManagerInterface $PluginsManager)
    {
        return $this->PluginsManager = $PluginsManager;
    }

    protected function pluginsManagerAssignment()
    {
        return self::pluginsManagerInterface(new PluginsManager());
    }

    private function pluginsIdNumber()
    {
        [$nb_total_plugins, $pluginId] = self::pluginsManagerAssignment()->checkPluginsManager();
        return[$nb_total_plugins, $pluginId];
    }

    private function pluginEverywhereManager()
    {
        $pluginsId = $this->pluginsManagerAssignment()->pluginEverywhereManager();
        return $pluginsId;
    }

    public function plugindefaultManager()
    {
        foreach ($this->pluginsManagerAssignment()->plugindefaultManager() as $datas) {
            return $datas->plugins_id;
        }
    }

    private function findPluginIdWithUrlExecute()
    {
        foreach ($this->explodeTitle() as $datas) {
            //$findPluginIdWithUrlExecute[] = $this->pluginsManagerAssignment()->findPluginIdWithUrlExecute($datas);
            $datas = $this->pluginsManagerAssignment()->findPluginIdWithUrlExecute($datas);
            foreach ($datas as $return) {
                $pluginsId[] = $return->plugins_id;
            }
        }
        if (!empty($pluginsId)) {
            return $pluginsId;
        }
    }

    private function findPluginIdHomePageManager()
    {
        $pluginsId = $this->pluginsManagerAssignment()->findPluginIdHomePageManager();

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
        //print_r($newArray);

        return $newArray;
    }

    private function pluginsIdNotHomePage()
    {
        return implode(",", $this->pluginsIdNotHomePageArray());
    }

    public function pluginIdArray() :array
    {
        if ($this->isHomePage() === true) {
            return $this->pluginsIdHomePageArray();
        } else {
            return $this->pluginsIdNotHomePageArray();
        }
    }

    public function pluginsId() :string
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