<?php

namespace Core\routeur;

class Routeur
{
    private static $queryParams;
    private static $explodePath;
    private $path;
    private $RouteurPrepareInterface;
    
    public function __construct(
            \Core\model\modelSendDatasController\interfaces\RouteurPrepareInterface $RouteurPrepareInterface)
    {
        $this->RouteurPrepareInterface = $RouteurPrepareInterface;
    }
    public function manageParams()
    {
        return $this->RouteurPrepareInterface->manageParams();
    }
    
    public function routeur()
    {
        $routeur = $this->manageParams();
        $countryLanguage = $routeur[0];
        //$plugins = $routeur[1];
        //$controller = $routeur[2];
        $action = $routeur[2];
        $slug = $routeur[3];
        //echo $routeur[1];
        $dic = new \Core\dic\classes\DIC();
        
        $resolve = $dic->resolveDependance($routeur[1]);
        $resolve->$action();
    }
}