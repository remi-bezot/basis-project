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
    
    private function newDependences()
    {
        return [
            'Core\views\interfaces\MenuViewInterface' => '\Core\views\classes\MenuView'
        ];
    }

    public function render()
    {
        
        $key = '\Core\controller\classes\MenuController';
        $dic = new DIC();
        $dic->setNewArrayInjection($this->newDependences());
        $test = $dic->getInstance($key);
        
        return $test->render();
    }
}