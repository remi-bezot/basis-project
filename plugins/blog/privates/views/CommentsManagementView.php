<?php
declare(strict_types=1);
namespace Plugins\blog\privates\views ;

use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class CommentsManagementView
{
    use CountryLanguageTrait;

    private $CommentsManagement;
    
    protected $traductionStatiqueBlog;
    protected $category;
    protected $currentPage;
    protected $countryLanguageAbbreviated;
    protected int $numberShow = 2;
    private $commentsStatus;

    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = $traductionStatiqueBlog;
    }
    
    public function setCommentsStatus($commentsStatus)
    {
        $this->commentsStatus = $commentsStatus;
    }

    private function commentsManagement(\Plugins\blog\privates\src\model\interfaces\CommentsManagementInterface $CommentsManagement)
    {
        $this->CommentsManagement=$CommentsManagement;
        return $this->CommentsManagement;
    }

    private function commentsManagementAllocation()
    {
        return self::commentsManagement(new \Plugins\blog\privates\src\model\classes\CommentsManagement);
    }
    
    private function commentsManagementDatas()
    {
        $commentsManagementAllocation=self::commentsManagementAllocation();
        $commentsManagementAllocation->setCurrentPage($this->currentPage);
        return $commentsManagementAllocation->commentsManagementDatas($this->commentsStatus);
    }
    
    public function showCommentsManagement()
    {
        $commentsManagementDatas=self::commentsManagementDatas();

            return $commentsManagementDatas;
        
    }
}