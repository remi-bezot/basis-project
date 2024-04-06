<?php

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelCheckDatas\classes\MetaData;

class metaDataReceived1 implements \Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface
{
    use \Core\libs\AutomationValues;

    private $metaData;

    public function __construct(MetaData $metaData)
    {
        $this->metaData = $metaData;
    }

    public function metaTitle()
    {
        return $this->metaData->metaTitle();
    }

    public function metaDescription()
    {
        return $this->metaData->metaDescription();
    }

    public function metaBots()
    {
        return $this->metaData->metaBots();
    }

    public function metaCountryLanguage()
    {
        return $this->metaData->metaCountryLanguage();
    }

    public function metaCanonical()
    {
        return $this->metaData->metaCanonical();
    }
    
    
}