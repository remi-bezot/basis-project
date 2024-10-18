<?php

declare(strict_types=1);

namespace Plugins\blog\controller\classes;

class HomePageController implements \Plugins\blog\controller\interfaces\HomePageControllerInterface
{
    private $HomePageViewInterface;
    private $BlogInterface;
    private $countryLanguage;
    private $ArrayInterface;
    private int $currentPage = 1;
    private $rootForm;

    public function __construct(
            \Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface $BlogInterface,
            \Plugins\blog\views\interfaces\HomePageViewInterface $HomePageViewInterface,
            \Core\model\modelSendDatasController\interfaces\ArraysInterface $ArrayInterface
    )
    {
        $this->BlogInterface = $BlogInterface;
        $this->HomePageViewInterface = $HomePageViewInterface;
        $this->ArrayInterface = $ArrayInterface;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }
    
    public function setRootForm($rootForm)
    {
        $this->rootForm = $rootForm;
    }

    protected function filetotab($array)
    {
        if (is_string($array)) {
            return $this->ArrayInterface->filetotab($array);
        }
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog = null)
    {
        $traductionStatiqueBlog = "plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
        return $this->filetotab($traductionStatiqueBlog);
    }

    public function index()
    {
        $values = $this->BlogInterface->showHomePagesBlog($this->countryLanguage,$this->setTraductionStatiqueBlog($this->countryLanguage),$this->rootForm);
        return $this->HomePageViewInterface->showHomePages($values);
    }
}