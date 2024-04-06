<?php

namespace Core\model\modelCheckDatas\classes;

class ControllerValues implements \Core\model\modelCheckDatas\interfaces\ControllerValuesInterface
{
    public function controllerName(&$path)
    {
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("MenuController", "BlogController"=>"BlogControllerInterface", "NoController");
        foreach ($path as $key => $value) {
            //if (in_array($value, $array)) {
            if(!empty($array[$value])){
                unset($path[$key]);
                return $array[$value];
            }
        }
    }
}