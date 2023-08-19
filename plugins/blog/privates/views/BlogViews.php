<?php
declare(strict_types=1);
namespace Plugins\blog\privates\views ;

class BlogViews extends \Plugins\blog\hybrid\views\BlogViews
{
    private $Blog;

    protected $traduction_statique_blog;
    protected $category;
    protected $urlTitle;
    protected $countryLanguageAbbreviated;
    protected $pluginId;
    
    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }
    
    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }

    public function blogAdminInterface(\Plugins\blog\privates\src\model\interfaces\BlogInterface $Blog)
    {
        $this->Blog=$Blog;
        return $this->Blog;
    }

    public function blogAdmin()
    {
        return self::blogAdminInterface(new \Plugins\blog\privates\src\model\classes\Blog);
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog=self::blogAdmin();
        $blog->setCountryLanguageAbbreviated($this->countryLanguageAbbreviated);
        $blog->setCurrentPage($this->currentPage);
        $blog->setPluginId($this->pluginId);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog=$this->blogAdmin();
        $blog->setTitreUrl($this->urlTitle);
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traduction_statique_blog);
        $blog->setCurrentPage($this->currentPage);
        return $blog->afficherArticlesBlog();
    }
    
    public function afficherArticlesBlogCommentaires()
    {
        $blog=$this->blogAdmin();
        $blog->setCategorie($this->category);
        $blog->setTraductionStatiqueBlog($this->traduction_statique_blog);
        $blog->setTitreUrl($this->urlTitle);
        $blog->setCountryLanguageAbbreviated($this->countryLanguageAbbreviated);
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