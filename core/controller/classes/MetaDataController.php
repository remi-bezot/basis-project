<?php

namespace Core\controller\classes;

use \Core\views\interfaces\MetaDataViewInterface;
use \Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface;
use \Core\controller\interfaces\MetaDataControllerInterface;

class MetaDataController implements MetaDataControllerInterface
{
    private $MetaDataViewInterface;
    private $MetaDataReceivedInterface;
    private $metaDataTitle;
    private $metaDataDescription;
    private $countryLanguage;
    private $slugName;

    public function __construct(
            MetaDataViewInterface $MetaDataViewInterface,
            MetaDataReceivedInterface $MetaDataReceivedInterface
            )
    {
        $this->MetaDataViewInterface = $MetaDataViewInterface;
        $this->MetaDataReceivedInterface = $MetaDataReceivedInterface;
    }
    
    public function setSlugName($slugName)
    {
        $this->slugName = $slugName;
    }
    
    public function setMetaDataTitle($metaDataTitle)
    {
        $this->metaDataTitle = ucfirst($metaDataTitle);
    }
    
    public function setMetaDataDescription($metaDataDescription)
    {
        $this->metaDataDescription = $metaDataDescription;
    }
    
    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function htmlLang():string
    {
        return $this->MetaDataViewInterface->htmlLang($this->countryLanguage);
    }

    public function metaTitle():string
    {
        return $this->MetaDataViewInterface->metaTitle($this->metaDataTitle);
    }

    public function metaDescription():string
    {
        return $this->MetaDataViewInterface->metaDescription($this->metaDataDescription);
    }

    public function metaBots()
    {
        if ($this->MetaDataReceivedInterface->metaBots($this->slugName,$this->countryLanguage) === true) {
            return $this->MetaDataViewInterface->metaBots();
        }
    }

    public function metaCanonical()
    {
        return $this->MetaDataViewInterface->metaCanonical($this->MetaDataReceivedInterface->metaCanonical($this->slugName,$this->countryLanguage));
    }
}