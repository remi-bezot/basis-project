<?php

declare(strict_types=1);

namespace Core\dic\classes;

use Core\dic\interfaces\DicMetaDataInterface;

class DicMetaData implements DicMetaDataInterface
{
    use \Core\model\modelManager\traits\chooseTypeConnexion;

    private $db;
    //private $services = [];

    public function __construct($db = null)
    {
        $this->db = $db;
    }
/*
    public function getService(string $name): object
    {
        if (!isset($this->services[$name])) {
            // getService('Database') appelle createDatabase()
            $method = 'create' . $name;
            $this->services[$name] = $this->$method();
        }
        return $this->services[$name];
    }
    
    public function createView() : MetaDataViewInterface
    {
        return new \Core\views\classes\MetaDataView();
    }
*/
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

    private function managementUrlTitle()
    {
        return new \Core\model\modelSendDatasController\classes\ManagementUrlTitle();
    }

    private function db()
    {
        return $this->dbReturn($this->db);
    }

    private function datasManager()
    {
        return new \Core\model\modelManager\classes\MetaDataManager($this->db(), $this->countryLanguageAbbreviated(),
                $this->managementUrlTitle());
    }

    private function datas()
    {
        return new \Core\model\modelCheckDatas\classes\metaData($this->datasManager(), $this->managementUrl());
    }

    private function metaDataReceived($metaData)
    {
        $controlDatasEnter = new \Core\model\modelSendDatasController\classes\metaDataReceived($metaData);
        return $controlDatasEnter;
    }

    private function view()
    {
        return new \Core\views\classes\MetaDataView();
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
        $contratDatas = new \Core\controller\classes\metaDataController($metaDataView, $metaDataReceived);
        return $contratDatas;
    }

    private function controlDatasFormate()
    {
        return $this->controlDatas($this->view(), $this->metaDataReceivedFormate());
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