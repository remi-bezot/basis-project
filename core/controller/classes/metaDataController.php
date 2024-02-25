<?php

namespace Core\controller\classes;

class metaDataController implements \Core\controller\interfaces\metaDataControllerInterface
{
    private $metaDataView;
    private $metaDataReceived;

    public function __construct(\Core\views\interfaces\MetaDataViewInterface $metaDataView, \Core\model\modelSendDatasController\interfaces\metaDataReceivedInterface $metaDataReceived)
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