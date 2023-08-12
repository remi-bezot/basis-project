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
        $blog=$this->blogPublic();
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $blog->showHomePagesBlog();
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog=$this->blogPublic();
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setPageActuelle($this->currentPage);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog=$this->blogPublic();
        $blog->setTitreUrl($this->urlTitle);
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setPageActuelle($this->currentPage);
        return $blog->afficherArticlesBlog();
    }
    
    public function afficherArticlesBlogCommentaires()
    {
        $blog=$this->blogPublic();
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setTitreUrl($this->urlTitle);
        //$blog->setPageActuelle($this->currentPage);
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
    {
        return self::afficherArticlesBlogCommentaires();
    }
    
}