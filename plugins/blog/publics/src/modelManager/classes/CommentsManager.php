<?php
declare(strict_types=1);

namespace Plugins\blog\publics\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Plugins\blog\publics\src\modelManager\interfaces\CommentsManagerInterface ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Core\hybrid\src\model\classes\NumberingManagement ;
use \Core\hybrid\src\model\interfaces\NumberingManagementInterface ;

class CommentsManager implements CommentsManagerInterface
{
    use DataBaseRequestsPDOTrait,CountryLanguageTrait;

    private int $status = 1;
    private int $statusStructuralDatas = 2;
    private $numberShow = 2;
    private $username;
    private $message;
    private $urlTitle;

    private static $affichageCommentairesManagePrepare;
    private static $insertCommentsManagerPrepare;

    public function __construct()
    {
    }
    
    public function setUsername($username)
    {
	$this->username=$username;
    }
    
    public function setMessage($message)
    {
        $this->message=$message;
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }
    
    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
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
    
    public function valueBegin()
    {
        $numberingManagementAllocation=self::numberingManagementAllocation();
        $numberingManagementAllocation->setCurrentPage($this->currentPage);
        $numberingManagementAllocation->setNumberShow($this->numberShow);
        return $numberingManagementAllocation->valueBegin();
    }

    private function affichageCommentairesManagePrepare()
    {
        $begin = self::valueBegin();
        if(empty(self::$affichageCommentairesManagePrepare))
        {
            self::$affichageCommentairesManagePrepare = self::getDbInstance()->prepare('SELECT blog_messages_commentaires_pseudo,blog_messages_commentaires_date,
            blog_messages_commentaires_commentaire,blog_messages_commentaires_id,blog_messages_url,
            (SELECT COUNT(DISTINCT blog_messages_commentaires_id) FROM blog_messages_commentaires
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            LEFT JOIN blog_messages ON blog_messages_id = blog_messages_commentaires_blog_messages
             LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND pays_langues_abrege = :pays_langues_abrege AND blog_messages_commentaires_blog_messages = 1) AS nb_ct
            FROM blog_messages_commentaires
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            LEFT JOIN blog_messages ON blog_messages_id = blog_messages_commentaires_blog_messages
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_commentaires_blog_messages = (SELECT blog_messages_id
            FROM blog_messages
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE blog_messages_url = :blog_messages_url AND donnees_structure_etat = :donnees_structure_etat
            AND pays_langues_abrege = :pays_langues_abrege) AND blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND pays_langues_abrege = :pays_langues_abrege
            ORDER BY blog_messages_commentaires_date LIMIT '.$begin.','.$this->numberShow.'');
        }
            return self::$affichageCommentairesManagePrepare;
    }

    public function showCommentsManager()
    {
        $languageCountryAbbreviated = self::languageCountryAbbreviated();
        $affichageCommentairesManagerPrepare=self::affichageCommentairesManagePrepare();

        $attributes = array(
            'blog_messages_url'=>$this->urlTitle,
            'blog_messages_commentaires_etat'=>$this->status,
            'donnees_structure_etat'=>$this->statusStructuralDatas,
            'pays_langues_abrege'=>$languageCountryAbbreviated
            );
        $affichageCommentairesManager = self::execute($affichageCommentairesManagerPrepare,$attributes);

        return $affichageCommentairesManager;
    }

    private function insertCommentsManagerPrepare()
    {
        if(empty(self::$insertCommentsManagerPrepare))
        {
            self::$insertCommentsManagerPrepare = self::getDbInstance()->prepare('INSERT INTO blog_messages_commentaires
            (blog_messages_commentaires_pseudo, blog_messages_commentaires_commentaire,blog_messages_commentaires_langue_pays,
            blog_messages_commentaires_blog_messages)
            VALUES(:blog_messages_commentaires_pseudo, :blog_messages_commentaires_commentaire,
            (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege),
            (SELECT blog_messages_id FROM blog_messages WHERE blog_messages_url = :blog_messages_url))');
        }
        return self::$insertCommentsManagerPrepare;
    }

    public function insertCommentsManager()
    {
        $languageCountryAbbreviated = self::languageCountryAbbreviated();
        $insertCommentsManagerPrepare=self::insertCommentsManagerPrepare();
//$this->urlTitle = 'mod';
        $attributes =
        array
            (
                'blog_messages_commentaires_pseudo'=>$this->username,
                'blog_messages_commentaires_commentaire'=>$this->message,
                'pays_langues_abrege'=>$languageCountryAbbreviated,
                'blog_messages_url'=>$this->urlTitle
            );
            self::execute($insertCommentsManagerPrepare,$attributes);

        $count=self::rowCount($insertCommentsManagerPrepare,$attributes);

        return $count;
    }
}