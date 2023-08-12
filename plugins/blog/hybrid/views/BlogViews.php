<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\views ;

use \Plugins\blog\hybrid\src\model\interfaces\BlogInterface ;
use \Plugins\blog\hybrid\src\model\classes\Blog ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class BlogViews
{
    use CountryLanguageTrait;

    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $urlTitle;
    protected $countryLanguageAbbreviated;

    public function __construct()
    {
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog=$traductionStatiqueBlog;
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