<?php

declare(strict_types=1);

namespace Core\dic\classes;

use \Core\dic\interfaces\ContainerDic;

class DicMenu implements ContainerDic
{
    use \Core\model\modelManager\traits\chooseTypeConnexion;

    private $db;
    private $container;
    private static $numberCall = 0;

    public function __construct($db = null)
    {
        $this->db = $db;
        $this->container = new Container();
    }

    public function __destruct()
    {
        self::$numberCall++;
    }
    
    private function tt()
    {
        
    }

    private function settersManager()
    {
        return [
            ['setMenuDisposition' => 1],
            ['setMenuDisposition' => 3],
            ['setMenuDisposition' => 4],
            ['setMenuDisposition' => 5],
            ['setMenuDisposition' => 8],
            ['setMenuDisposition' => 9]
        ];
    }
    
    private function settersAll()
    {
        $array = ['MenuController'=>
            ['setMenuDisposition'=>1],
            ['setMenuDisposition' => 3],
            ['setMenuDisposition' => 4],
            ['setMenuDisposition' => 5],
            ['setMenuDisposition' => 8],
            ['setMenuDisposition' => 9]
            ];
        
        $produits = [
                'MenuController' =>[
                    ['setMenuDisposition' => 1],
                    ['setMenuDisposition' => 3],
                    ['setMenuDisposition' => 4]],
                'UserRights' => [
                    ['setLoggedUser' => 10],
                    ['quantite' => 100],
                    ['prix' => 1.5]]
            ];
        return $produits;
    }

    private function countryLanguage()
    {
        return new \Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage;
    }

    private function countryLanguageAbbreviated()
    {
        return $this->countryLanguage()->countryLanguageAbbreviated();
    }

    private function managementUrl()
    {
        return new \Core\model\modelSendDatasController\classes\ManagementUrl();
    }

    private function userRights()
    {
        return new \Core\model\modelSendDatasController\classes\UserRights;
    }

    private function db()
    {
        return $this->dbReturn($this->db);
    }

    private function datasManager()
    {
        $menuManager = new \Core\model\modelManager\classes\MenuManager($this->db());
        foreach ($this->settersManager()[self::$numberCall] as $key => $datas) {
            $menuManager->$key($datas);
        }
        return $menuManager;
    }

    private function datas()
    {
        return new \Core\model\modelCheckDatas\classes\MenuDatas($this->datasManager(), $this->managementUrl());
    }

    private function metaDataReceived($metaData)
    {
        $controlDatasEnter = new \Core\model\modelSendDatasController\classes\MenuDatas($metaData);
        return $controlDatasEnter;
    }

    private function view()
    {
        return new \Core\views\classes\MenuView($this->userRights());
    }

    private function datasFormate()
    {
        return $this->datas($this->datasManager());
    }

    private function metaDataReceivedFormate()
    {
        return $this->metaDataReceived($this->datasFormate());
    }

    private function controlDatas($metaDataView, $metaDataReceived)
    {
        //$loggedUser = null;
        $menu = new \Core\controller\classes\MenuController($metaDataView, $metaDataReceived);
        //$menu->setLoggedUser($loggedUser);
        //$menu->setMenuDisposition(1);
        return $menu;
    }

    private function controlDatasFormate()
    {
        return $this->controlDatas($this->view(), $this->metaDataReceivedFormate());
    }
    
    private function menuController()
    {
        return '\Core\views\interfaces\MenuViewInterface';
    }
 /*   
    private function resolve($key){
        $reflected_class = new \ReflectionClass($key); // On récupère la class depuis la chaine de caractère
        if($reflected_class->isInstantiable()){ // On a bien une class instanciable (et pas une interface)
            $constructor = $reflected_class->getConstructor(); // On récupère le constructeur
            if($constructor){ 
                // Si le constructeur existe alors on va analyser ses paramètres
                $parameters = $constructor->getParameters();
                $constructor_parameters = [];
                foreach($parameters as $parameter){
                    if( $parameter->getType() ){
                        $constructor_parameters[] = $this->get($parameter->getType()->getName());
                    } else {
                        $constructor_parameters[] = $parameter->getDefaultValue();
                    }
                }
                return $reflected_class->newInstanceArgs($constructor_parameters);
            } else {
                // sinon on peut directement instancier notre objet à vide.
                return $reflected_class->newInstance();
            }
        } else {
            throw new \Exception($key . " is not an instanciable Class");
        }
    }
*/
    public function render()
    {
        /*
        $test = new DefaultInjection();
        $constructor = $test->default();
        
        $this->resolve('\Core\controller\classes\MenuController');

        if(!empty($constructor[$this->menuController()]))
        {
            print_r(new $constructor[$this->menuController()]);
        }
        */
        //echo addslashes("/Core/views/interfaces/MenuViewInterface");
        /*
        echo'<pre>';
        print_r($this->settersAll());
        echo'</pre>';
        */
        $key = '\Core\controller\classes\MenuController';
        $dic = new DIC();
        //$dic->setInstance('\Core\views\classes\MenuView');

        //$dic->set($key,call_user_func(callable 'setPluginId',1));
        $test = $dic->getInstanceTest($key);

        return $test->render();

        return $this->controlDatasFormate()->render();
    }
}