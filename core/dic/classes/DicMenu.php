<?php

declare(strict_types=1);

namespace Core\dic\classes;

use \Core\dic\interfaces\ContainerDic;

class DicMenu extends DIC implements ContainerDic
{
    use \Core\model\modelManager\traits\chooseTypeConnexion;

    private $db;

    public function __construct($db = null)
    {
        $this->db = $db;
    }

    private function specificsDependances()
    {
        return [
            'Core\views\interfaces\MenuViewInterface' => '\Core\views\classes\MenuView'
        ];
    }

    public function render()
    {
        $test = parent::resolveDependance('\Core\controller\classes\MenuController');
        return $test->render();
    }
}