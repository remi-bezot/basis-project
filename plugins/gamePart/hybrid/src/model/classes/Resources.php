<?php
declare(strict_types=1);
namespace Plugins\gamePart\hybrid\src\model\classes ;

use \Core\hybrid\src\model\interfaces\FilterInterface ;
use \Core\hybrid\src\model\classes\Filter ;
use \Core\publics\src\model\interfaces\FormatageTextesInterface ;
use \Core\publics\src\model\classes\FormatageTextes ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;
use \Core\hybrid\src\model\interfaces\DateClassInterface ;
use \Core\hybrid\src\model\classes\DateClass ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;
use \Core\hybrid\src\model\traits\NumberingManagementTrait ;

class Resources implements \Plugins\gamePart\hybrid\src\model\interfaces\ResourcesInterface
{
    use CountryLanguageTrait,NumberingManagementTrait;

    private $ResourcesManager;
    private $FilterInterface;
    private $textFormatting;
    private $GestionBbCode;
    private $DateClassInterface;
    private $arrays;

    protected static $GetGestionBbCode;

    protected $numberShow = 2;
    protected $currentLevel = 1;
    protected $nextLink='';
    protected $previousLink='';
    protected $langageCountryAbbreviated;
    protected $NumberingManagement;
    protected $return="";
    protected $return2='';
    protected $categoryOk='';
    protected $currentPageCategory='';
    protected $traductionStatiqueBlog;
    protected $currentPage;
    protected $urlTitle;
    protected $category;
    protected $memberId;

    public function __construct()
    {
    }
    public function setCategorie($category)
    {
        $this->category=$category;
    }
    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }
    public function getTitreUrl()
    {
        return $this->titleUrl;
    }
    public function setLanguageCountryAbbreviated($langageCountryAbbreviated)
    {
        $this->langageCountryAbbreviated=$langageCountryAbbreviated;
    }
    public function setMemberId($memberId)
    {
        $this->memberId=$memberId;
    }
    public function getLanguePaysAbrege()
    {
        return $this->countryLanguageAbbreviated;
    }
    private function resourcesManager(\Plugins\gamePart\hybrid\src\modelManager\interfaces\ResourcesManagerInterface $ResourcesManager)
    {
        $this->ResourcesManager=$ResourcesManager;
        return $this->ResourcesManager;
    }
    private function resourcesManagerAllocation()
    {
        return self::resourcesManager(new \Plugins\gamePart\hybrid\src\modelManager\classes\ResourcesManager);
    }
    private function setFilter(FilterInterface $FilterInterface)
    {
        $this->FilterInterface=$FilterInterface;
        return $this->FilterInterface;
    }
    private function getFilter()
    {
        return self::setFilter(new Filter);
    }
    protected function mb_substr($string,$start,$lenght,$encode)
    {
        return $this->getFilter()->mb_substr($string,$start,$lenght,$encode);
    }
    private function setFormatageTextes(FormatageTextesInterface $textFormatting)
    {
        $this->textFormatting=$textFormatting;
        return $this->textFormatting;
    }
    private function getFormatageTextes()
    {
        return $this->setFormatageTextes(new FormatageTextes);
    }
    protected function ajoutCode($texte)
    {
        return $this->getFormatageTextes()->traitementAjoutCode($texte);
    }
    private function setGestionBbCode(GestionBbCodeInterface $GestionBbCode)
    {
        $this->GestionBbCode=$GestionBbCode;
        return $this->GestionBbCode;
    }
    private function getGestionBbCode()
    {
        if(empty(self::$GetGestionBbCode))
        {
            self::$GetGestionBbCode=$this->setGestionBbCode(new GestionBbCode);
        }
        return self::$GetGestionBbCode;
    }
    protected function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }
    private function setDateClass(DateClassInterface $DateClassInterface)
    {
        $this->DateClassInterface=$DateClassInterface;
        return $this->DateClassInterface;
    }
    private function getDateClass()
    {
        return self::setDateClass(new DateClass);
    }
    protected function showDate($date)
    {
        return self::getDateClass()->showDate($date);
    }
    private function arraysInterface(ArraysInterface $arrays)
    {
        $this->arrays=$arrays;
        return $this->arrays;
    }
    private function arrays()
    {
        return self::arraysInterface(new Arrays);
    }
    protected function filetotab($array)
    {
        return self::arrays()->filetotab($array);
    }
    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = self::filetotab($traductionStatiqueBlog);
    }
}