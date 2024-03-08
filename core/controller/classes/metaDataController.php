<?php

namespace Core\controller\classes;

use \Core\views\interfaces\MetaDataViewInterface;
use \Core\model\modelSendDatasController\interfaces\metaDataReceivedInterface;

class metaDataController implements \Core\controller\interfaces\metaDataControllerInterface
{
    private $metaDataView;
    private $metaDataReceived;

    public function __construct(MetaDataViewInterface $metaDataView, metaDataReceivedInterface $metaDataReceived)
    {
        $this->metaDataView = $metaDataView;
        $this->metaDataReceived = $metaDataReceived;
    }

    public function htmlLang()
    {
        return $this->metaDataView->htmlLang($this->metaDataReceived->metaCountryLanguage());
    }

    public function metaTitle()
    {
        return $this->metaDataView->metaTitle($this->metaDataReceived->metaTitle());
    }

    public function metaDescription()
    {
        return $this->metaDataView->metaDescription($this->metaDataReceived->metaDescription());
    }

    public function metaBots()
    {
        if ($this->metaDataReceived->metaBots() === true) {
            return $this->metaDataView->metaBots();
        }
    }

    public function metaCanonical()
    {
        return $this->metaDataView->metaCanonical($this->metaDataReceived->metaCanonical());
    }
}