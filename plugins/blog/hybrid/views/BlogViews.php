<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\views ;

use \Plugins\blog\hybrid\src\model\BlogInterface ;
use \Plugins\blog\hybrid\src\model\Blog ;

class BlogViews
{
    protected $_traduction_statique_blog;
    protected $_category;
    protected $currentPage;
    protected $_urlTitle;
    protected $countryLanguageAbbreviated;

    public function __construct()
    {
    }

    public function setTraductionStatiqueBlog($_traduction_statique_blog)
    {
        $this->_traduction_statique_blog=$_traduction_statique_blog;
    }
    
    public function setCategorie($_category)
    {
        $this->_category=$_category;
    }
    
    public function setPageActuelle($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    
    public function setTitreUrl($_urlTitle)
    {
        $this->_urlTitle=$_urlTitle;
    }

    public function getTitreUrl()
    {
        return $this->_urlTitle;
    }
    
    public function setLanguePaysAbrege($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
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

    public function showHomePagesBlog()
    {
        $blog=$this->getBlog();
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        return $blog->showHomePagesBlog();
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog=$this->getBlog();
        $blog->setCategorie($this->_category);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        $blog->setPageActuelle($this->currentPage);
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog=$this->getBlog();
        $blog->setTitreUrl($this->_urlTitle);
        $blog->setCategorie($this->_category);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        $blog->setPageActuelle($this->currentPage);
        return $blog->afficherArticlesBlog();
    }
    
    public function afficherArticlesBlogCommentaires()
    {
        $blog=$this->getBlog();
        $blog->setCategorie($this->_category);
        $blog->setTraductionStatiqueBlog($this->_traduction_statique_blog);
        $blog->setTitreUrl($this->_urlTitle);
        $blog->setLanguePaysAbrege($this->countryLanguageAbbreviated);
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