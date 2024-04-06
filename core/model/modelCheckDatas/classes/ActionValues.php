<?php

namespace Core\model\modelCheckDatas\classes;

class ActionValues implements \Core\model\modelCheckDatas\interfaces\ActionValuesInterface
{
    public function actionName(&$path)
    {
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("delete", "add", "test");
        foreach ($path as $key => $value) {
            if (in_array($value, $array)) {
                unset($path[$key]);
                return $value;
            }
        }
    }
}