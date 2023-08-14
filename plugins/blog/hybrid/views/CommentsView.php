<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\views ;

use \Plugins\blog\hybrid\src\model\interfaces\BlogInterface ;
use \Plugins\blog\hybrid\src\model\classes\Blog ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;

class CommentsView
{
    use CountryLanguageTrait;

    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $countryLanguageAbbreviated;
    protected int $numberShow = 2;
    
    private static $gestionBbCodeAllocation;

    public function __construct()
    {
    }
    
    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = $traductionStatiqueBlog;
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