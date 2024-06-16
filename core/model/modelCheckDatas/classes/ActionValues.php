<?php

namespace Core\model\modelCheckDatas\classes;

class ActionValues implements \Core\model\modelCheckDatas\interfaces\ActionValuesInterface
{
    private $MethodManagerInterfaces;

    public function __construct(
            \Core\model\modelManager\interfaces\MethodManagerInterfaces $MethodManagerInterfaces
    )
    {
        $this->MethodManagerInterfaces = $MethodManagerInterfaces;
    }
    
    private function pathString($path)
    {
        if (is_array($path)) {
            return implode("", $path);
        }
        return $path;
    }

    public function actionName($path,$countryLanguage)
    {
        $path = $this->pathString($path);
        return $this->MethodManagerInterfaces->methodManager($path,$countryLanguage);
        
        return "render";
    }
}