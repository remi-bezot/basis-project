<?php

namespace Core\model\modelSendDatasController\classes;

class PluginsValues
{
    public function plugins()
    {
        $plugin = array();
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("website", "blog", "membership");
        //$array = $this->PluginsInterface->allPlugins();
        foreach ($this->path as $key => $value) {
            if (in_array($value, $array)) {
                $plugin[] = $value;
                unset($this->path[$key]);
            }
        }
        return $plugin;
    }
}