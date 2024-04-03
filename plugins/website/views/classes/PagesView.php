<?php

declare(strict_types=1);

namespace Plugins\website\views\classes;

class PagesView
{
    use \Core\model\modelSendDatasController\traits\ManagementBbCodeTrait;

    private $controller;

    public function __construct(\Plugins\website\controller\interfaces\PagesControllerInterface $controller)
    {
        $this->controller = $controller;
    }

    public function showHomePages()
    {
        $title = $this->controller->pagesTitleHome();
        $message_page_formate = self::code($this->controller->pagesMessageHome());
        $return = '<div id = "corps_page"><article>';
        $return .= "<h2 class = 'titre2'>$title</h2>";
        $return .= "<div class='texte'>$message_page_formate</div>";
        //$return .= $this->controller->showHomePagesPages();
        $return .= '</article></div>';
        return $return;
    }

    public function showPages()
    {
        $title = $this->controller->pagesTitle();
        $message_page_formate = self::code($this->controller->pagesMessage());
        $return = '<div id = "corps_page"><article>';
        $return .= "<h2 class = 'titre2'>$title</h2>";
        $return .= "<div class='texte'>$message_page_formate</div>";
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