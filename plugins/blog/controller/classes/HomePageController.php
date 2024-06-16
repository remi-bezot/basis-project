<?php

declare(strict_types=1);

namespace Plugins\blog\controller\classes;

class HomePageController implements \Plugins\blog\controller\interfaces\HomePageControllerInterface
{
    private $HomePageViewInterface;
    private $BlogInterface;
    private $countryLanguage;

    public function __construct(
            \Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface $BlogInterface,
            \Plugins\blog\views\interfaces\HomePageViewInterface $HomePageViewInterface
    )
    {
        $this->BlogInterface = $BlogInterface;
        $this->HomePageViewInterface = $HomePageViewInterface;
    }
    
    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function index()
    {
        $values = $this->BlogInterface->showHomePagesBlog($this->countryLanguage);
        return $this->HomePageViewInterface->showHomePages($values);
    }
}