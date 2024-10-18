<?php

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelCheckDatas\interfaces\MetaDataInterface;

class MetaDataReceived implements \Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface
{
    private $MetaDataInterface;

    public function __construct(
            MetaDataInterface $MetaDataInterface
    )
    {
        $this->MetaDataInterface = $MetaDataInterface;
    }

    public function metaTitle()
    {
        return $this->MetaDataInterface->metaTitle();
    }

    public function metaDescription()
    {
        return $this->MetaDataInterface->metaDescription();
    }

    public function metaBots($slugName,$countryLanguage)
    {
        return $this->MetaDataInterface->metaBots($slugName,$countryLanguage);
    }

    public function metaCountryLanguage()
    {
        return $this->MetaDataInterface->metaCountryLanguage();
    }

    public function metaCanonical($slugName,$countryLanguage)
    {
        return $this->MetaDataInterface->metaCanonical($slugName,$countryLanguage);
    }
}