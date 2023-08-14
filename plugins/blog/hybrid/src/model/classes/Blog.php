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
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;
use \Core\hybrid\src\model\interfaces\DateClassInterface ;
use \Core\hybrid\src\model\classes\DateClass ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;

class Blog implements BlogInterface
{
    use CountryLanguageTrait;

    protected static $GetGestionBbCode;

    protected $returnDatas = '';
    protected $begin;
    protected int $loop = 1;
    protected $updateDate_ok='';
    protected $numberShow = 2;
    protected $currentLevel = 1;
    protected $numberPages;
    protected $end;
    protected $nextLink='';
    protected $previousLink='';
    protected $returnPages='';
    protected $titleUrl;
    protected $countryLanguageAbbreviated;
    protected $setCountryLanguageAbbreviated;
    protected $NumberingManagement;
    protected int $numberEntries = 0;
    protected int $numberEntries2 = 1;
    protected int $numberEntries3 = 1;
    protected int $numberEntriesok = 1;
    protected $mini;
    protected $maxi;
    protected $currentPage;
    protected $return2='';
    protected $categoryOk='';
    protected $currentPageCategory='';
    protected $traductionStatiqueBlog;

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

    public function setSuivantLien($nextLink)
    {
        $this->nextLink=$nextLink;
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

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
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

    private function numberingManagement(NumberingManagementInterface $NumberingManagement)
    {
        $this->NumberingManagement=$NumberingManagement;
        return $this->NumberingManagement;
    }

    private function numberingManagementAllocation()
    {
        return self::numberingManagement(new NumberingManagement);
    }
    
    public function mini()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        return $numberingManagementAllocation->mini();
    }

    public function maxi()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        return $numberingManagementAllocation->maxi();
    }

    public function previous()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        return $numberingManagementAllocation->previous();
    }

    public function next()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        return $numberingManagementAllocation->next();
    }

    public function submitPrevious()
    {
        return self::numberingManagementAllocation()->submitPrevious();
    }
    
    public function submitNext()
    {
        return self::numberingManagementAllocation()->submitNext();
    }
    
    public function numberShowPages($nb)
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->numberShowPages($nb);
    }

    public function valueBegin()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueBegin();
    }

    public function valueEnd()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueEnd();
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
        $return = '';

        $valeur_precedent = self::previous();
        $valeur_next = self::next();
        for($i=1;$i<=$numberPages_afficher;$i++)
        {
            if((($this->currentPage-1) != 0) && ($this->currentPage != ($i-1)))
            {
                $this->previousLink = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_precedent.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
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
                <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$valeur_next.','.$this->currentLevel.''.$this->categoryOk.''.$this->currentPageCategory.'">
                '.self::submitNext().'
                </form>';
            }
            if($i == $numberPages_afficher)
            {
                $return .= '<div id = "numeros_de_page">'.$this->previousLink.''.$this->return2.''.$this->nextLink.'</div>';
            }
        }
        return $return;
    }
}