<?php
declare(strict_types=1);
namespace Plugins\blog\public\views ;

use \Plugins\blog\hybrid\views\BlogViews ;

use \Plugins\blog\public\src\model\BlogPublicInterface ;
use \Plugins\blog\public\src\model\BlogPublic ;

class BlogViewsPublic extends BlogViews
{
    public function __construct()
    {
    }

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
        $blog->setLanguePaysAbrege($this->_countryLangageAbbreviated);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        return $blog->showHomePagesBlog();
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog=$this->blogPublic();
        $blog->setCategorie($this->_category);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        $blog->setPageActuelle($this->_currentPage);
        $blog->setLanguePaysAbrege($this->_countryLangageAbbreviated);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog=$this->blogPublic();
        $blog->setTitreUrl($this->_urlTitle);
        $blog->setCategorie($this->_category);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        $blog->setPageActuelle($this->_currentPage);
        return $blog->afficherArticlesBlog();
    }
    
    public function afficherArticlesBlogCommentaires()
    {
        $blog=$this->blogPublic();
        $blog->setCategorie($this->_category);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        $blog->setTitreUrl($this->_urlTitle);
        $blog->setLanguePaysAbrege($this->_countryLangageAbbreviated);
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