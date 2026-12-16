<?php

declare(strict_types=1);

namespace Plugins\website\controller\classes;

class PagesController2
{
    private $PagesInterface;
    
    public function __construct($PagesInterface)
    {
       $this->PagesInterface = $PagesInterface;
    }

    public function showHomePagesPages()
    {
        $blog = $this->PagesInterface;
        return $blog->showHomePagesBlog();
    }

    public function pages()
    {
        $blog = $this->PagesInterface;
        return $blog->pages();
    }

    public function showHomePages()
    {
        $return = '<div id = "corps_page"><article>';
        $return .= self::showHomePagesPages();
        $return .= '</article></div>';
        return $return;
    }

    public function showPages()
    {
        $return = '<div id = "corps_page"><article>';
        $return .= self::pages();
        $return .= '</article></div>';
        return $return;
    }

    public function showBlogArticles()
    {
        return self::afficherArticlesBlog();
    }

    public function showBlogArticlesComments()
    {
        return self::afficherArticlesBlogCommentaires();
    }
}