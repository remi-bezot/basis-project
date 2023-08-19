<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\src\model\classes ;

use \Plugins\blog\hybrid\src\model\interfaces\BlogInterface ;
use \Plugins\blog\hybrid\src\modelManager\interfaces\BlogManagerInterface ;
use \Plugins\blog\hybrid\src\modelManager\classes\BlogManager ;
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

class Blog implements BlogInterface
{
    use CountryLanguageTrait,NumberingManagementTrait;

    private $BlogManager;
    private $FilterInterface;
    private $textFormatting;
    private $GestionBbCode;
    private $DateClassInterface;
    private $arrays;

    protected static $GetGestionBbCode;

    protected $numberShow = 2;
    protected $currentLevel = 1;
    protected $numberPages;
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
        //return self::getGestionUrlTitre()->titreUrl();
        return $this->titleUrl;
    }

    public function setLanguageCountryAbbreviated($langageCountryAbbreviated)
    {
        $this->langageCountryAbbreviated=$langageCountryAbbreviated;
    }

    public function getLanguePaysAbrege()
    {
        return $this->countryLanguageAbbreviated;
    }

    private function setBlogManager(BlogManagerInterface $BlogManager)
    {
        $this->BlogManager=$BlogManager;
        return $this->BlogManager;
    }

    private function getBlogManager()
    {
        return self::setBlogManager(new BlogManager);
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
    
    protected function numberPages($numberPages_afficher)
    {
        $previous = self::previous($this->currentPage);
        $next = self::next($this->currentPage);
        for($i=1;$i<=$numberPages_afficher;$i++)
        {
            if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
            {
                $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$previous.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                '.self::submitPrevious().'
                </form>';
            }
            if($i != $this->currentPage)
            {
                $this->return2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$i.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                <input type="submit" value="'.$i.'">
                </form>';
            }
            else
            {
                $this->return2 .= ''.$i.' ';
            }
            if($this->currentPage != $numberPages_afficher && ($this->currentPage != ($i+1)))
            {
                $this->nextLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$next.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                '.self::submitNext().'
                </form>';
            }
            if($i == $numberPages_afficher)
            {
                $this->return .= '<div id = "numeros_de_page">'.$this->previousLink.''.$this->return2.''.$this->nextLink.'</div>';
            }
        }
        return $this->return;
    }
}