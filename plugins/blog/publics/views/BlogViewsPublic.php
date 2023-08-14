<?php
declare(strict_types=1);
namespace Plugins\blog\publics\views ;

use \Plugins\blog\hybrid\views\BlogViews ;

use \Plugins\blog\publics\src\model\interfaces\BlogPublicInterface ;
use \Plugins\blog\publics\src\model\classes\BlogPublic ;

class BlogViewsPublic extends BlogViews
{
    public function blogPublicInterface(BlogPublicInterface $blogPublic)
    {
        $this->blogPublic=$blogPublic;
        return $this->blogPublic;
    }

    public function blogPublic()
    {
        return self::blogPublicInterface(new BlogPublic);
    }

    public function showHomePagesBlog()
    {
        $blog=self::blogPublic();
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $blog->showHomePagesBlog();
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog=self::blogPublic();
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setCurrentPage($this->currentPage);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog=self::blogPublic();
        $blog->setUrlTitle($this->urlTitle);
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setCurrentPage($this->currentPage);
        return $blog->afficherArticlesBlog();
    }
    
    public function afficherArticlesBlogCommentaires()
    {
        $blog=self::blogPublic();
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setUrlTitle($this->urlTitle);
        //$blog->setCurrentPage($this->currentPage);
        return $blog->afficherArticlesBlogCommentaires();
    }

    public function showHomePages()
    {
        $return ='<div id = "corps_page_blog"><article>
        <h2 class = "titre2">Eléments du blog</h2>';
        $return.=self::showHomePagesBlog();
        $return .='</article></div>';
        return $return;
    }

    public function showHomeBlog()
    {
        $return='<div id = "corps_page_blog"><article>';

        $return.=self::afficherExtraitArticlesBlog();
        
        return $return;
    }

    public function showBlogArticles()
    {
        return self::afficherArticlesBlog();
    }

    public function showBlogArticlesComments()
    {echo'oui';
        return self::afficherArticlesBlogCommentaires();
    }
    
}