<?php
declare(strict_types=1);

namespace Plugins\blog\publics\src\model\classes ;

use \Plugins\blog\publics\src\modelManager\interfaces\CommentsManagerInterface ;
use \Plugins\blog\publics\src\modelManager\classes\CommentsManager ;
use \Core\hybrid\src\model\interfaces\DateClassInterface ;
use \Core\hybrid\src\model\classes\DateClass ;
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;
use \Core\hybrid\src\model\interfaces\GestionBbCodeInterface ;
use \Core\hybrid\src\model\classes\GestionBbCode ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;
use \Plugins\blog\publics\src\model\interfaces\CommentsInterface ;

class Comments implements CommentsInterface
{
    private int $boucle = 1;
    private $precedent_lien = '';
    private $suivant_lien = '';
    private int $nb_afficher_commentaires = 2;
    private $retour_encode='';
    private string $username = '';
    private string $comment = '';
    private string $paysLanguesAbrege;
    private $adress1 = '';
    private $adress2 = '';
    private $adress3 = '';
    protected $traductionStatiqueBlog;
    private $action;
    private string $urlTitle;
    private $currentPage;
    private $numberShow = 2;

    private static $GetGestionBbCode;

    public function __construct()
    {
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    public function setLanguageCountryAbbreviated($paysLanguesAbrege)
    {
        $this->paysLanguesAbrege=$paysLanguesAbrege;
    }

    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }
    
    public function setNumberShow($numberShow)
    {
        $this->numberShow=$numberShow;
    }

    public function setUsername($username)
    {
        $this->username=$username;
    }

    public function setComment($comment)
    {
        $this->comment=$comment;
    }

    public function setAdress1($adress1)
    {
        $this->adress1=$adress1;
    }

    public function setAdress2($adress2)
    {
        $this->adress2=$adress2;
    }

    public function setAdress3($adress3)
    {
        $this->adress3=$adress3;
    }

    public function setPostAction($action)
    {
        $this->action=$action;
    }

    public function commentsManager(CommentsManagerInterface $commentsManager)
    {
        $this->commentsManager=$commentsManager;
        return $this->commentsManager;
    }

    public function commentsManagerAllocation()
    {
        return self::commentsManager(new CommentsManager);
    }

    private function showCommentsManager()
    {
        $commentsManagerAllocation=self::commentsManagerAllocation();
        $commentsManagerAllocation->setUrlTitle($this->urlTitle);
        $commentsManagerAllocation->setCurrentPage($this->currentPage);
        return $commentsManagerAllocation->showCommentsManager();
    }

    private function setInsertCommentsManager()
    {
        return self::commentsManagerAllocation()->insertCommentsManager($this->username,$this->comment,$this->adress1,$this->adress2,$this->adress3,$this->paysLanguesAbrege,$this->titreUrl);
    }

    public function setGestionBbCode(GestionBbCodeInterface $GestionBbCode)
    {
        $this->GestionBbCode=$GestionBbCode;
        return $this->GestionBbCode;
    }

    public function getGestionBbCode()
    {
        if(empty(self::$GetGestionBbCode))
        {
            self::$GetGestionBbCode=$this->setGestionBbCode(new GestionBbCode);
        }
        return self::$GetGestionBbCode;
    }

    public function bbcode($texte)
    {
        return $this->getGestionBbCode()->code($texte);
    }

    public function code_apercu($texte)
    {
        return $this->getGestionBbCode()->code_apercu($texte);
    }
    
    private function setDateClass(DateClassInterface $DateClassInterface)
    {
        $this->DateClassInterface=$DateClassInterface;
        return $this->DateClassInterface;
    }

    private function getDateClass()
    {
        return self::setDateClass(new DateClass);
    }
    
    public function showDate($date)
    {
        return self::getDateClass()->showDate($date);
    }
    
    private function setNumberingManagement(NumberingManagementInterface $NumberingManagement)
    {
        $this->NumberingManagement=$NumberingManagement;
        return $this->NumberingManagement;
    }

    private function numberingManagementAllocation()
    {
        return self::setNumberingManagement(new NumberingManagement);
    }
    
    public function mini()
    {
        return $this->numberingManagementAllocation()->mini($this->currentPage);
    }

    public function maxi()
    {
        return $this->numberingManagementAllocation()->maxi($this->currentPage);
    }
    
    public function valueBegin()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueBegin();
    }
    
    public function valueEnd()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueEnd();
    }

    public function submitPrevious()
    {
        return $this->numberingManagementAllocation()->submitPrevious();
    }
    
    public function submitNext()
    {
        return $this->numberingManagementAllocation()->submitNext();
    }
    
    public function numberShowPages($nb)
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->numberShowPages($nb);
    }
    
    private function arraysInterface(ArraysInterface $arrays)
    {
        $this->arrays=$arrays;
        return $this->arrays;
    }

    private function arrays()
    {
        return self::arraysInterface(new Arrays);
    }
    
    protected function filetotab($array)
    {
        return self::arrays()->filetotab($array);
    }

    public function setTraductionStatiqueBlog($traductionStatiqueBlog)
    {
        $this->traductionStatiqueBlog = self::filetotab($traductionStatiqueBlog);
    }
    
    public function showComments()
    {
        return self::showCommentsManager();
    }
    
    public function nbErrors($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $nbError[]=self::metaTitleErrors($metaTitle);
        $nbError[]=self::metaDescriptionErrors($metaDescription);
        $nbError[]=self::metaUrlErrors($metaUrl);
        $nbError[]=self::pageTitleErrors($pageTitle);
        $nbError[]=self::pageMessageErrors($pageMessage);
        $nbError[]=self::indexationStatusErrors($indexationStatus);
        $nbError[]=self::publicationStatusErrors($publicationStatus);
        $nbErrors = array_sum($nbError);
        return $nbErrors;
    }
    
    public function errorsListing($metaTitle=null,$metaDescription=null,$metaUrl=null,$pageTitle=null,$pageMessage=null,$indexationStatus=null,$publicationStatus=null)
    {
        $errors[]=self::metaTitleShowErrors($metaTitle);
        $errors[]=self::metaDescriptionShowErrors($metaDescription);
        $errors[]= self::metaUrlShowErrors($metaUrl);
        $errors[]= self::pageTitleShowErrors($pageTitle);
        $errors[]= self::pageMessageShowErrors($pageMessage);
        $errors[]= self::indexationStatusShowErrors($indexationStatus);
        $errors[]= self::publicationStatusShowErrors($publicationStatus);
        return $errors;
    }
}