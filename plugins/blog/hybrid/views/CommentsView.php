<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\views ;

use \Plugins\blog\hybrid\src\model\interfaces\BlogInterface ;
use \Plugins\blog\hybrid\src\model\classes\Blog ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class CommentsView
{
    use CountryLanguageTrait;

    private $Blog;
    
    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $countryLanguageAbbreviated;
    protected int $numberShow = 2;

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

    public function blogInterface(BlogInterface $Blog)
    {
        $this->Blog=$Blog;
        return $this->Blog;
    }

    public function blogAssignment()
    {
        return self::blogInterface(new Blog);
    }
}