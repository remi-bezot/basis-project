<?php

namespace Core\model\modelCheckDatas\classes;

class PathManagement
{
    private function urlUsed()
    {
        
    }

    private function formatNameSpace($datas)
    {
        return str_replace("/", "\\", $datas);
    }
    
    public function constructNameSpaceInterfaces()
    {
        $nameSpaceInterfaces = "$plugins_path/$plugins_name/$interfaces_listing_path";
        return $nameSpaceInterfaces;
    }
    
    public function interfacesName()
    {
        $interfaceName = $interfaces_listing_name;
        return $interfaceName;
    }
    
    public function interfacesCompletePath()
    {
        $nameSpaceInterfaces = $this->constructNameSpaceInterfaces();
        $interfaceName = $this->interfacesName();
        $completePath =  "$nameSpaceInterfaces/$interfaceName";
        return $this->formatNameSpace($completePath);
    }
    
    public function resolveInterfaces()
    {
        $DefaultInjection = new \Core\dic\classes\DefaultInjection;
        $arrayInterfacesAndClasses = $DefaultInjection->defaultDependancesInjection();
        $classes = $arrayInterfacesAndClasses[$this->interfacesCompletePath()];
        //$classes = $this->realDependance($arrayInterfacesAndClasses);
        
    }

    public function functionName($param)
    {
        $countryLanguage = array("fr-FR");
        $plugins = array("memberShip","blog");
        $controller = array("BlogController");
    }
}