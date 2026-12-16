<?php

declare(strict_types=1);

namespace Plugins\website\controller\classes;

class PagesController implements \Plugins\website\controller\interfaces\PagesControllerInterface
{
    private $PagesViewsInterface;
    private $PagesInterface;
    private $url;
    private $countryLanguage;

    public function __construct(
            \Plugins\website\model\modelSendDatasController\interfaces\PagesInterface $PagesInterface,
            \Plugins\website\views\interfaces\PagesViewsInterface $PagesViewsInterface
            )
    {
        $this->PagesInterface = $PagesInterface;
        $this->PagesViewsInterface = $PagesViewsInterface;
    }
    
    public function setSlugName($url)
    {
        $this->url = $url;
    }
    
    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function showPage()
    {
        $pages = $this->PagesInterface->pages($this->url,$this->countryLanguage);
        return $this->PagesViewsInterface->showPages($pages);
    }
}