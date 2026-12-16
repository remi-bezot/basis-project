<?php

declare(strict_types=1);

namespace Plugins\blog\views\classes;

use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;

class CommentsManagementView
{
    use CountryLanguageTrait;

    private $CommentsManagement;
    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $countryLanguageAbbreviated;
    protected int $numberShow = 2;
    private $commentStatus;
    private $commentId;

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = $traductionStatiqueBlog;
    }

    public function setCommentStatus($commentStatus)
    {
        $this->commentStatus = $commentStatus;
    }

    public function setCommentId($commentId)
    {
        $this->commentId = $commentId;
    }

    private function commentsManagement(\Plugins\blog\model\modelSendDatasController\interfaces\CommentsManagementInterface $CommentsManagement)
    {
        return $this->CommentsManagement = $CommentsManagement;
    }

    private function commentsManagementAllocation()
    {
        return self::commentsManagement(new \Plugins\blog\model\modelSendDatasController\classes\CommentsManagement);
    }

    private function commentsManagementDatas()
    {
        $commentsManagementAllocation = self::commentsManagementAllocation();
        $commentsManagementAllocation->setCurrentPage($this->currentPage);
        $commentsManagementAllocation->setCommentStatus($this->commentStatus);
        return $commentsManagementAllocation->commentsManagementDatas();
    }

    public function showCommentsManagement()
    {
        $commentsManagementDatas = self::commentsManagementDatas();

        return $commentsManagementDatas;
    }

    private function commentsManagementUpdate()
    {
        $commentsManagementAllocation = self::commentsManagementAllocation();
        $commentsManagementAllocation->setCommentId($this->commentId);
        $commentsManagementAllocation->setCommentStatus($this->commentStatus);
        return $commentsManagementAllocation->commentsManagementUpdate();
    }

    public function showCommentsManagementUpdate()
    {
        $count = self::commentsManagementUpdate();
        if ($count >= 1) {
            $return = "Mise à jour effectuée avec succès";
        } else {
            $return = "Echec de la mise à jour";
        }
        return $return;
    }
}