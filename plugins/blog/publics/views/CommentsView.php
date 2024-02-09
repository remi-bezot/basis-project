<?php

declare(strict_types=1);

namespace Plugins\blog\publics\views;

use \Plugins\blog\publics\src\model\interfaces\CommentsInterface;
use \Plugins\blog\publics\src\model\classes\Comments;

class CommentsView
{
    private $Comments;
    private $currentPage;
    private $traductionStatiqueBlog;
    private string $urlTitle;

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = $traductionStatiqueBlog;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function setNumberShow($numberShow)
    {
        $this->numberShow = $numberShow;
    }

    public function commentsInterface(CommentsInterface $Comments)
    {
        $this->Comments = $Comments;
        return $this->Comments;
    }

    public function commentsAllocation()
    {
        return self::commentsInterface(new Comments);
    }

    private function setAffichageCommentairesManager()
    {
        $commentsAllocation = self::commentsAllocation();
        $commentsAllocation->setUrlTitle($this->urlTitle);
        $commentsAllocation->setCurrentPage($this->currentPage);
        $commentsAllocation->setTraductionStatiqueBlog($this->traductionStatiqueBlog);
        return $commentsAllocation->showComments();
    }

    public function showComments()
    {
        return self::setAffichageCommentairesManager();
    }
}