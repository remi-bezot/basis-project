<?php

namespace Core\controller\classes;

use \Core\views\interfaces\MetaDataViewInterface;
use \Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface;
use \Core\controller\interfaces\MetaDataControllerInterface;

class MetaDataController implements MetaDataControllerInterface
{
    private $MetaDataViewInterface;
    private $MetaDataReceivedInterface;

    public function __construct(
            MetaDataViewInterface $MetaDataViewInterface,
            MetaDataReceivedInterface $MetaDataReceivedInterface
            )
    {
        $this->MetaDataViewInterface = $MetaDataViewInterface;
        $this->MetaDataReceivedInterface = $MetaDataReceivedInterface;
    }

    public function htmlLang():string
    {
        return $this->MetaDataViewInterface->htmlLang($this->MetaDataReceivedInterface->metaCountryLanguage());
    }

    public function metaTitle():string
    {
        return $this->MetaDataViewInterface->metaTitle($this->MetaDataReceivedInterface->metaTitle());
    }

    public function metaDescription():string
    {
        return $this->MetaDataViewInterface->metaDescription($this->MetaDataReceivedInterface->metaDescription());
    }

    public function metaBots()
    {
        if ($this->MetaDataReceivedInterface->metaBots() === true) {
            return $this->MetaDataViewInterface->metaBots();
        }
    }

    public function metaCanonical()
    {
        return $this->MetaDataViewInterface->metaCanonical($this->MetaDataReceivedInterface->metaCanonical());
    }
}