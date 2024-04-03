<?php

declare(strict_types=1);

namespace Core\dic\classes;

class DicMetaData implements \Core\dic\interfaces\ContainerDic
{
    use \Core\model\modelManager\traits\chooseTypeConnexion;

    private $db;
    private $container;
    private static $numberCall = 0;

    //private $services = [];

    public function __construct($db = null)
    {
        $this->db = $db;
        $this->container = new Container();
    }

    public function __destruct()
    {
        self::$numberCall++;
    }

    public function render()
    {
        $key = '\Core\controller\classes\metaDataController';
        $dic = new DIC();
        //$dic->setNewArrayInjection();
        //return $dic->getInstance($key);
        return $dic->resolveDependance($key);
    }

    private function controlDatasFormate()
    {
        return $this->render();
    }

    public function htmlLang()
    {
        return $this->controlDatasFormate()->htmlLang();
    }

    public function metaTitle()
    {
        return $this->controlDatasFormate()->metaTitle();
    }

    public function metaDescription()
    {
        return $this->controlDatasFormate()->metaDescription();
    }

    public function metaBots()
    {
        return $this->controlDatasFormate()->metaBots();
    }

    public function metaCanonical()
    {
        return $this->controlDatasFormate()->metaCanonical();
    }
}