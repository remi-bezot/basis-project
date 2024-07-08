<?php

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelCheckDatas\interfaces\MetaDataInterface;

class MetaDataReceived implements \Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface
{
    use \Core\libs\AutomationValues;

    private $MetaDataInterface;

    public function __construct(MetaDataInterface $MetaDataInterface)
    {
        $this->MetaDataInterface = $MetaDataInterface;
    }

    public function metaTitle()
    {
        var_dump($this->MetaDataInterface->metaTitle());
        return $this->MetaDataInterface->metaTitle();
    }

    public function metaDescription()
    {
        return $this->MetaDataInterface->metaDescription();
    }

    public function metaBots()
    {
        return $this->MetaDataInterface->metaBots();
    }

    public function metaCountryLanguage()
    {
        return $this->MetaDataInterface->metaCountryLanguage();
    }

    public function metaCanonical()
    {
        return $this->MetaDataInterface->metaCanonical();
    }
    
    
}