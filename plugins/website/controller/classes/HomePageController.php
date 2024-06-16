<?php

declare(strict_types=1);

namespace Plugins\website\controller\classes;

class HomePageController implements \Plugins\website\controller\interfaces\HomePageControllerInterface
{
    private $PagesInterface;
    private $HomePageViewInterface;
    private $url;
    private $countryLanguage;

    public function __construct(
            \Plugins\website\model\modelSendDatasController\interfaces\PagesInterface $PagesInterface,
            \Plugins\website\views\interfaces\HomePageViewInterface $HomePageViewInterface
    )
    {
        $this->PagesInterface = $PagesInterface;
        $this->HomePageViewInterface = $HomePageViewInterface;
    }
    
    public function setUrl($url)
    {
        $this->url = $url;
    }
    
    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function index()
    {
        $values = $this->PagesInterface->homePageDatas($this->url, $this->countryLanguage);
        return $this->HomePageViewInterface->showHomePages($values);
    }
}