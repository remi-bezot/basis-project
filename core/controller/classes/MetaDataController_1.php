<?php


namespace Core\controller\classes;

use \Core\views\interfaces\MetaDataViewInterface;
use \Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface;

class MetaDataController implements \Core\controller\interfaces\MetaDataControllerInterface
{
    private $metaDataView;
    private $metaDataReceived;

    public function __construct(MetaDataViewInterface $metaDataView, MetaDataReceivedInterface $metaDataReceived)
    {
        $this->metaDataView = $metaDataView;
        $this->metaDataReceived = $metaDataReceived;
    }

    public function htmlLang():string
    {
        return $this->metaDataView->htmlLang($this->metaDataReceived->metaCountryLanguage());
    }

    public function metaTitle():string
    {
        return $this->metaDataView->metaTitle($this->metaDataReceived->metaTitle());
    }

    public function metaDescription():string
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