<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

class BlogView implements \Plugins\blog\views\interfaces\BlogViewInterface
{
    use \Core\model\modelSendDatasController\traits\NumberingManagementTrait;

    private $return = "";

    private function sentenceUpdateDate(string $translationUpdate, $updateDate)
    {
        return '' . $translationUpdate . ' : ' . $updateDate . '<br>';
    }

    private function sentenceCreateDate(string $translationCreation, $creationDate)
    {
        return '' . $translationCreation . ' : ' . $creationDate . '<br>';
    }

    private function sentenceUpdateCreateDate($translationUpdate, $updateDate, $translationCreation, $creationDate)
    {
        if (!empty($translationUpdate)) {
            $sentenceUpdateDate = $this->sentenceUpdateDate($translationUpdate, $updateDate);
        }
        $sentenceUpdateCreateDate = $this->sentenceCreateDate($translationCreation, $creationDate);
        return " $sentenceUpdateDate $sentenceUpdateCreateDate";
    }

    private function linkTitle($link, $title)
    {
        return '<a href="' . $link . '">' . $title . '</a>';
    }

    private function sentenceLinkTitle($link, $title)
    {
        return '<h2 class="blog_h2">' . $this->linkTitle($link, $title) . '</h2>';
    }

    private function sentenceMessage($message)
    {
        return '<p>' . $message . '</p>';
    }

    private function sentenceArticleOnly($translationUpdate, $updateDate, $translationCreation, $creationDate, $category, $link, $title, $message)
    {
        $sentenceUpdateCreateDate = $this->sentenceUpdateCreateDate($translationUpdate, $updateDate, $translationCreation, $creationDate);
        $sentenceLinkTitle = $this->sentenceLinkTitle($link, $title);
        $sentenceMessage = $this->sentenceMessage($message);
        return "<section class = blog_section>$sentenceUpdateCreateDate $category $sentenceLinkTitle $sentenceMessage </section>";
    }

    public function showArticles($blog)
    {
        if ($blog !== null) {
            foreach ($blog as $blogDatas) {
                $this->return .= $this->sentenceArticleOnly($blogDatas["translation_update"], $blogDatas["update_date"], $blogDatas["translation_creation"], $blogDatas["creation_date"], $blogDatas["linkCategory"], $blogDatas['link'], $blogDatas["title"], $blogDatas["message"]);
            }
            if (!empty($blogDatas['numberingPages'])) {
                $this->return .= $blogDatas['numberingPages'];
            }
            unset($blog);
            unset($blogDatas);
            return $this->return;
        }
        return "Article inconnu";
    }

    /* BlogController index + showPage */
    public function showBlogArticles($blog)
    {
        $return = '<div id = "corps_page_blog"><article>';
        $return .= $this->showArticles($blog);
        $return .= "</article>";
        return $return;
    }
}