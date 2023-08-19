<?php
declare(strict_types=1);
namespace Plugins\blog\publics\views ;

//use \Plugins\blog\hybrid\views\CommentsViews ;

use \Plugins\blog\publics\src\model\interfaces\CommentsInterface ;
use \Plugins\blog\publics\src\model\classes\Comments ;

class CommentsView extends \Plugins\blog\hybrid\views\CommentsView
{
    private $comments;

    private string $urlTitle;
    private int $nb_afficher_commentaires = 2;
    private $languageCountryAbbreviated;

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function setLanguageCountryAbbreviated($languageCountryAbbreviated)
    {
        $this->languageCountryAbbreviated=$languageCountryAbbreviated;
    }
    
    public function setNumberShow($numberShow)
    {
        $this->numberShow=$numberShow;
    }

    public function commentsInterface(CommentsInterface $comments)
    {
        $this->comments=$comments;
        return $this->comments;
    }

    public function commentsAllocation()
    {
        return self::commentsInterface(new Comments);
    }
    
    private function setAffichageCommentairesManager()
    {
        $commentsAllocation=self::commentsAllocation();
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