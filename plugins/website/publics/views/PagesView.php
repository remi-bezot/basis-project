<?php

declare(strict_types=1);

namespace Plugins\website\publics\views;

use \Plugins\website\publics\src\model\interfaces\PagesInterface;
use \Plugins\website\publics\src\model\classes\Pages;

class PagesView
{
    private $PagesInterface;

    public function PagesInterface(PagesInterface $PagesInterface)
    {
        $this->PagesInterface = $PagesInterface;
        return $this->PagesInterface;
    }

    public function PagesAssignment()
    {
        return self::PagesInterface(new Pages);
    }

    public function showHomePagesPages()
    {
        $blog = self::PagesAssignment();
        //$blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $blog->showHomePagesBlog();
    }

    public function pages()
    {
        $blog = self::PagesAssignment();
        //$blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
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