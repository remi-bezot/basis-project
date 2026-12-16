<?php

declare(strict_types=1);

namespace Plugins\website\views\classes;

class PagesView implements \Plugins\website\views\interfaces\PagesViewsInterface
{
    use \Core\model\modelSendDatasController\traits\ManagementBbCodeTrait;

    public function __construct()
    {
    }

    public function showPages($values)
    {
        $return = '<div id = "corps_page"><article>';
        foreach ($values as $datas) {
            $return .= "<h2 class = 'titre2'>$datas[title]</h2>";
            $return .= "<div class='texte'>$datas[message]</div>";
        }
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