<?php

declare(strict_types=1);

namespace Plugins\blog\hybrid\views;

use \Plugins\blog\hybrid\src\model\interfaces\BlogInterface;
use \Plugins\blog\hybrid\src\model\classes\Blog;

class BlogView
{
    private $Blog;
    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $urlTitle;
    protected $countryLanguageAbbreviated;

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = $traductionStatiqueBlog;
    }

    public function setCategory($category)
    {
        $this->category = $category;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    private function blogInterface(BlogInterface $Blog)
    {
        $this->Blog = $Blog;
        return $this->Blog;
    }

    public function blogAssignment()
    {
        return self::blogInterface(new Blog);
    }
}