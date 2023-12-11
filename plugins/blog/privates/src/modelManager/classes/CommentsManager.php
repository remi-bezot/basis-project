<?php
declare(strict_types=1);

namespace Plugins\blog\privates\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Core\hybrid\src\model\traits\NumberingManagementTrait ;

class CommentsManager implements \Plugins\blog\privates\src\modelManager\interfaces\CommentsManagerInterface
{
    use DataBaseRequestsPDOTrait,NumberingManagementTrait;

    private $titleUrlManagement;

    public int $menu_disposition;

    //debut variables setters getters
    private $files;
    private $metaUrl;
    private $structureDataId;
    private $blogMessagesId;
    private $metaTitle;
    private $metaDescription;
    private $pageTitle;
    private $message;
    private $indexationStatus;
    private $oldUrl;
    private $publicationStatus;
    private $countryLanguageAbbreviated;
    private $currentPage;
    private $commentStatus;
    private $commentId;
    //fin variables setters getters

    private static $articlesBlogCommentairesManagerPrepare;
    private static $commentsManagementManagerUpdatePrepare;
    private static $articlesBlogAdminManagerPrepare;
    private static $gestionArticlesBlogAdminManagerPrepare;
    private static $gestionArticlesTraductionBlogAdminManagerPrepare;

    private int $canonical = 1;
    
    public function setCurrentPage($currentPage)
    {
        $this->currentPage=$currentPage;
    }

    private function setGestionUrlTitre(GestionUrlTitreInterface $titleUrlManagement)
    {
        $this->titleUrlManagement=$titleUrlManagement;
        return $this->titleUrlManagement;
    }

    protected function getGestionUrlTitre()
    {
        return self::setGestionUrlTitre(new GestionUrlTitre);
    }

    public function getTitreUrl()
    {
        return self::getGestionUrlTitre()->titreUrl();
    }

    //setters
    public function setDonneesStructureId($structureDataId)
    {
        $this->structureDataId=$structureDataId;
    }

    public function setBlogMessagesId($blogMessagesId)
    {
        $this->blogMessagesId=$blogMessagesId;
    }

    public function setFichiers($files)
    {
        $this->files=$files;
    }

    public function setMetaUrl($metaUrl)
    {
        $this->metaUrl=$metaUrl;
    }

    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle=$metaTitle;
    }

    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription=$metaDescription;
    }

    public function setPageTitle($pageTitle)
    {
        $this->pageTitle=$pageTitle;
    }

    public function setMessage($message)
    {
        $this->message=$message;
    }

    public function setIndexationStatus($indexationStatus)
    {
        $this->indexationStatus=$indexationStatus;
    }

    public function setOldUrl($oldUrl)
    {
        $this->oldUrl=$oldUrl;
    }

    public function setPublicationStatus($publicationStatus)
    {
        $this->publicationStatus=$publicationStatus;
    }
    
    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }
    
    public function setCommentStatus($commentStatus)
    {
        $this->commentStatus=$commentStatus;
    }
    
    public function setCommentId($commentId)
    {
        $this->commentId=$commentId;
    }
    //fin setters

    private function commentsManagementManagerPrepare($numberShow)
    {
        if(empty(self::$articlesBlogCommentairesManagerPrepare))
        {
            $begin=self::valueBegin($numberShow,$this->currentPage);
            $end=self::valueEnd($numberShow,$this->currentPage);
            self::$articlesBlogCommentairesManagerPrepare = self::getDbInstance()->prepare("SELECT
            blog_messages_commentaires_commentaire,blog_messages_commentaires_id,blog_messages_commentaires_pseudo,
            (SELECT COUNT(DISTINCT blog_messages_commentaires_id) FROM blog_messages_commentaires
            LEFT JOIN blog_messages ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            WHERE blog_messages_commentaires_etat = :blog_messages_commentaires_etat) AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN blog_messages_commentaires ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_commentaires_etat=:blog_messages_commentaires_etat
            ORDER BY blog_messages_commentaires_date DESC LIMIT $begin,$end");
        }
            return self::$articlesBlogCommentairesManagerPrepare;
    }

    public function commentsManagementManager($numberShow)
    {
        $articlesBlogCommentairesManagerPrepare=self::commentsManagementManagerPrepare($numberShow);

        $attributes = array(
            'blog_messages_commentaires_etat'=>$this->commentStatus
            );
        $articlesBlogCommentairesManager = self::execute($articlesBlogCommentairesManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }
    
    private function commentsManagementManagerUpdatePrepare()
    {
        if(empty(self::$commentsManagementManagerUpdatePrepare))
        {
            self::$commentsManagementManagerUpdatePrepare = self::getDbInstance()->prepare("UPDATE blog_messages_commentaires
                SET blog_messages_commentaires_etat=:blog_messages_commentaires_etat
                WHERE blog_messages_commentaires_id = :blog_messages_commentaires_id
            ");
        }
            return self::$commentsManagementManagerUpdatePrepare;
    }

    public function commentsManagementManagerUpdate()
    {
        $commentsManagementManagerUpdatePrepare=self::commentsManagementManagerUpdatePrepare();

        $attributes = array(
            'blog_messages_commentaires_etat'=>$this->commentStatus,
            'blog_messages_commentaires_id'=>$this->commentId
            );
        //$commentsManagementManagerUpdate = self::execute($commentsManagementManagerUpdatePrepare,$attributes);
        $count=self::rowCount($commentsManagementManagerUpdatePrepare,$attributes);
        return $count;
    }
}