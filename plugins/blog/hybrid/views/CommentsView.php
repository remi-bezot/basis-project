<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\views ;

use \Plugins\blog\hybrid\src\model\interfaces\BlogInterface ;
use \Plugins\blog\hybrid\src\model\classes\Blog ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;
use \Core\hybrid\src\model\interfaces\DateClassInterface ;
use \Core\hybrid\src\model\classes\DateClass ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;

class CommentsView
{
    use CountryLanguageTrait;

    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $urlTitle;
    protected $countryLanguageAbbreviated;
    
    private static $gestionBbCodeAllocation;

    public function __construct()
    {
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
    
    public function setCategorie($category)
    {
        $this->category=$category;
    }
    
    public function setPageActuelle($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    
    public function setTitreUrl($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function getTitreUrl()
    {
        return $this->urlTitle;
    }
    
    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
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
    
    public function showDate($date)
    {
        return self::getDateClass()->showDate($date);
    }
    
    public function gestionBbCode(GestionBbCodeInterface $gestionBbCode)
    {
        $this->gestionBbCode=$gestionBbCode;
        return $this->gestionBbCode;
    }

    public function gestionBbCodeAllocation()
    {
        if(empty(self::$gestionBbCodeAllocation))
        {
            self::$gestionBbCodeAllocation=self::gestionBbCode(new GestionBbCode);
        }
        return self::$gestionBbCodeAllocation;
    }

    public function bbcode($texte)
    {
        return $this->gestionBbCodeAllocation()->code($texte);
    }

    public function code_apercu($texte)
    {
        return $this->gestionBbCodeAllocation()->code_apercu($texte);
    }

    public function setBlog(BlogInterface $Blog)
    {
        $this->Blog=$Blog;
        return $this->Blog;
    }

    public function getBlog()
    {
        return self::setBlog(new Blog);
    }
}