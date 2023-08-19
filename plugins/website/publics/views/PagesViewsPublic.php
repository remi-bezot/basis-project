<?php
declare(strict_types=1);
namespace Plugins\website\publics\views ;

use \Plugins\website\hybrid\views\PagesViews ;

use \Plugins\website\publics\src\model\interfaces\PagesInterface ;
use \Plugins\website\publics\src\model\classes\PagesPublic ;

class PagesViewsPublic extends PagesViews
{
    private $pagesPublic;

    public function PagesPublicInterface(PagesInterface $pagesPublic)
    {
        $this->pagesPublic=$pagesPublic;
        return $this->pagesPublic;
    }

    public function PagesPublic()
    {
        return self::PagesPublicInterface(new PagesPublic);
    }

    public function showHomePagesPages()
    {
        $blog=self::PagesPublic();
        //$blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $blog->showHomePagesBlog();
    }
    
    public function pages()
    {
        $blog=self::PagesPublic();
        //$blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $blog->pages();
    }

    public function showHomePages()
    {
        $return ='<div id = "corps_page"><article>';
        $return.=self::showHomePagesPages();
        $return .='</article></div>';
        return $return;
    }
    
    public function showPages()
    {
        $return ='<div id = "corps_page"><article>';
        $return.=self::pages();
        $return .='</article></div>';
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