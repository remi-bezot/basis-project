<?php

namespace Core\model\modelSendDatasController\classes;

class PluginsValues
{
    public function plugins()
    {
        $plugin = array();
        $array = array("website", "blog", "membership");
        foreach ($this->path as $key => $value) {
            if (in_array($value, $array)) {
                $plugin[] = $value;
                unset($this->path[$key]);
            }
        }
        return $plugin;
    }
}