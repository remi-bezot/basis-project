<?php

declare(strict_types=1);

namespace Plugins\blog\publics\views;

class BlogView extends \Plugins\blog\hybrid\views\BlogView
{
    private $Blog;

    private function blogInterface(\Plugins\blog\publics\src\model\interfaces\BlogInterface $Blog)
    {
        $this->Blog = $Blog;
        return $this->Blog;
    }

    public function blogAssignment()
    {
        return self::blogInterface(new \Plugins\blog\publics\src\model\classes\Blog);
    }

    public function showHomePagesBlog()
    {
        $blog = self::blogAssignment();
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $blog->showHomePagesBlog();
    }

    public function afficherExtraitArticlesBlog()
    {
        $blog = self::blogAssignment();
        $blog->setCategory($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setCurrentPage($this->currentPage);
        return $blog->afficherExtraitArticlesBlog();
    }

    public function afficherArticlesBlog()
    {
        $blog = self::blogAssignment();
        $blog->setUrlTitle($this->urlTitle);
        $blog->setCategory($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setCurrentPage($this->currentPage);
        return $blog->afficherArticlesBlog();
    }

    public function afficherArticlesBlogCommentaires()
    {
        $blog = self::blogAssignment();
        $blog->setCategory($this->category);
        $blog->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        $blog->setUrlTitle($this->urlTitle);
        //$blog->setCurrentPage($this->currentPage);
        return $blog->afficherArticlesBlogCommentaires();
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