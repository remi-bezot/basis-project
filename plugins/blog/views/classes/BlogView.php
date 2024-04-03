<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

use Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface;

class BlogView implements \Plugins\blog\views\interfaces\BlogViewInterface
{
    private $Blog;
    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $urlTitle;
    protected $countryLanguageAbbreviated;
    protected $traduction_statique_blog;
    protected $pluginId;

    public function __construct(
            BlogInterface $Blog
    )
    {
        $this->Blog = $Blog;
    }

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

    public function setPluginId($pluginId)
    {
        $this->pluginId = $pluginId;
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog = $this->Blog;
        $blog->setCountryLanguageAbbreviated($this->countryLanguageAbbreviated);
        $blog->setCurrentPage($this->currentPage);
        $blog->setPluginId($this->pluginId);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog = $this->Blog;
        $blog->setUrlTitle($this->urlTitle);
        $blog->setCategory($this->category);
        $blog->setTraductionStatiqueBlog($this->traduction_statique_blog);
        $blog->setCurrentPage($this->currentPage);
        return $blog->afficherArticlesBlog();
    }

    public function afficherArticlesBlogCommentaires()
    {
        $blog = $this->Blog;
        $blog->setCategory($this->category);
        $blog->setTraductionStatiqueBlog($this->traduction_statique_blog);
        $blog->setUrlTitle($this->urlTitle);
        $blog->setCountryLanguageAbbreviated($this->countryLanguageAbbreviated);
        //$blog->setPageActuelle($this->currentPage);
        return $blog->afficherArticlesBlogCommentaires();
    }

    private function showHomePagesBlog()
    {
        $blog = $this->Blog;
        $blog->setCategory($this->category);
        $blog->setTraductionStatiqueBlog($this->traduction_statique_blog);
        $blog->setUrlTitle($this->urlTitle);
        $blog->setCountryLanguageAbbreviated($this->countryLanguageAbbreviated);
        //$blog->setPageActuelle($this->currentPage);
        return $blog->showHomePagesBlog();
    }

    public function showHomePages()
    {
        $return = '<div id = "corps_page_blog"><article>
        <h2 class = "titre2">Eléments du blog</h2>';
        $return .= self::showHomePagesBlog();
        $return .= '</article></div>';
        return $return;
    }

    public function showHomeBlog()
    {
        $return = '<div id = "corps_page_blog"><article>';

        $return .= self::afficherExtraitArticlesBlog();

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