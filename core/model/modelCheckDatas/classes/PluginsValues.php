<?php

namespace Core\model\modelCheckDatas\classes;

class PluginsValues implements \Core\model\modelCheckDatas\interfaces\PluginsValuesInterface
{
    public function pluginsName($path)
    {
        $plugin = array();
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("website", "blog", "membership");
        //$array = $this->PluginsInterface->allPlugins();
        foreach ($path as $key => $value) {
            if (in_array($value, $array)) {
                $plugin[] = $value;
                unset($path[$key]);
            }
        }
        return $plugin;
    }
    
    public function pluginsPath(&$path)
    {
        $array = $this->pluginsName($path);
        $arrayPath = array('blog'=>'Plugins\blog\controller\interfaces');
        if($array !== null)
        {
            return $arrayPath[end($array)];
        }
    }
}