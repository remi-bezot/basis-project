<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelManager\classes;

//use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
//use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;
use Plugins\blog\model\modelManager\interfaces\BlogManagerInterface;
use Core\model\modelSendDatasController\traits\NumberingManagementTrait;

class BlogManager implements BlogManagerInterface
{
    //use DataBaseRequestsPDOTrait;
    //use CountryLanguageTrait;
    use NumberingManagementTrait;

    private $ManagementUrlTitle;
    public int $menu_disposition;
    private int $status = 1;
    private int $mise_avant = 1;
    private static $extraitArticlesAccueilManagerPrepare;
    private static $extraitArticlesBlogManagerPrepare;
    private static $articlesBlogCommentairesManagerPrepare;
    private static $articlesBlogManagerPrepare;
    private static $articlesBlogAdminManagerPrepare;
    private static $commentsManagementManagerUpdatePrepare;
    private $titleUrlManagement;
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

    private int $statusStructuralDatas = 2;
    private $numberShow = 2;
    private $username;
    private $urlTitle;
    private static $affichageCommentairesManagePrepare;
    private static $insertCommentsManagerPrepare;

    public function setCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    private function setGestionUrlTitre(GestionUrlTitreInterface $titleUrlManagement)
    {
        return $this->titleUrlManagement = $titleUrlManagement;
    }

    protected function getGestionUrlTitre()
    {
        return self::setGestionUrlTitre(new GestionUrlTitre);
    }

    //setters
    public function setDonneesStructureId($structureDataId)
    {
        $this->structureDataId = $structureDataId;
    }

    public function setBlogMessagesId($blogMessagesId)
    {
        $this->blogMessagesId = $blogMessagesId;
    }

    public function setFichiers($files)
    {
        $this->files = $files;
    }

    public function setMetaUrl($metaUrl)
    {
        $this->metaUrl = $metaUrl;
    }

    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle = $metaTitle;
    }

    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription = $metaDescription;
    }

    public function setPageTitle($pageTitle)
    {
        $this->pageTitle = $pageTitle;
    }

    public function setMessage($message)
    {
        $this->message = $message;
    }

    public function setIndexationStatus($indexationStatus)
    {
        $this->indexationStatus = $indexationStatus;
    }

    public function setOldUrl($oldUrl)
    {
        $this->oldUrl = $oldUrl;
    }

    public function setPublicationStatus($publicationStatus)
    {
        $this->publicationStatus = $publicationStatus;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function setCommentStatus($commentStatus)
    {
        $this->commentStatus = $commentStatus;
    }

    public function setCommentId($commentId)
    {
        $this->commentId = $commentId;
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setNumberShow($numberShow)
    {
        $this->numberShow = $numberShow;
    }

    //fin setters

    private function managementUrlTitle(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        return $this->ManagementUrlTitle = $ManagementUrlTitle;
    }

    protected function managementUrlTitleAssignment()
    {
        return self::managementUrlTitle(new GestionUrlTitre);
    }

    public function getTitreUrl()
    {
        return self::managementUrlTitleAssignment()->titreUrl();
    }

    private function extraitArticlesAccueilManagerPrepare()
    {
        if (empty(self::$extraitArticlesAccueilManagerPrepare)) {
            self::$extraitArticlesAccueilManagerPrepare = self::getDbInstance()->prepare('SELECT
                donnees_structure_url,donnees_structure_titre_page,donnees_structure_message,
            blog_messages_id,blog_messages_creation,blog_messages_mise_jour,
            blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            pays_langues_abrege
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_mise_avant = :blog_messages_mise_avant AND pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$extraitArticlesAccueilManagerPrepare;
    }

    public function extraitArticlesAccueilManager()
    {
        $langue_pays_abrege = self::CountryLanguageAbbreviated();
        $extraitArticlesAccueilManagerPrepare = self::extraitArticlesAccueilManagerPrepare();

        $attributes = array(
            'blog_messages_mise_avant' => $this->mise_avant,
            'pays_langues_abrege' => $langue_pays_abrege
        );
        $affichageExtraitArticlesAccueilManager = self::execute($extraitArticlesAccueilManagerPrepare, $attributes);

        return $affichageExtraitArticlesAccueilManager;
    }

    private function extraitArticlesBlogManagerPrepare($categorie = null)
    {
        if (empty(self::$extraitArticlesBlogManagerPrepare)) {
            if (!empty($categorie)) {
                $requete = 'AND blog_categories_messages_categ = :blog_categories_id';
            } else {
                $requete = 'AND blog_categories_messages_categ <> :blog_categories_id';
            }

            self::$extraitArticlesBlogManagerPrepare = self::getDbInstance()->prepare('SELECT
                donnees_structure_url,donnees_structure_titre_page,donnees_structure_message,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,
            blog_categories_niveau, blog_categories_nom,
            (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            WHERE donnees_structure_etat = :donnees_structure_etat
            AND pays_langues_abrege = :pays_langues_abrege AND blog_categories_etat = :blog_categories_etat
            ' . $requete . ') AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE donnees_structure_etat = :donnees_structure_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
            ' . $requete . '
            ORDER BY blog_messages_creation DESC,blog_categories_id');
        }
        return self::$extraitArticlesBlogManagerPrepare;
    }

    public function extraitArticlesBlogManager($categorie, $langue_pays_abrege)
    {
        $extraitArticlesBlogManagerPrepare = self::extraitArticlesBlogManagerPrepare();

        $attributes = array(
            'donnees_structure_etat' => $this->status,
            'blog_categories_etat' => $this->status,
            'pays_langues_abrege' => $langue_pays_abrege,
            'blog_categories_id' => $categorie
        );
        $extraitArticlesBlogManager = self::execute($extraitArticlesBlogManagerPrepare, $attributes);

        return $extraitArticlesBlogManager;
    }

    private function articlesBlogCommentairesManagerPrepare()
    {
        if (empty(self::$articlesBlogCommentairesManagerPrepare)) {
            self::$articlesBlogCommentairesManagerPrepare = self::getDbInstance()->prepare('SELECT
                donnees_structure_titre_page,donnees_structure_message,donnees_structure_titre_meta,donnees_structure_description_meta,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,
            blog_messages_commentaires_commentaire,blog_messages_commentaires_date,blog_messages_commentaires_id,
            blog_messages_commentaires_pseudo,            
            blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            (SELECT COUNT(DISTINCT blog_messages_commentaires_id) FROM blog_messages_commentaires
            LEFT JOIN blog_messages ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            WHERE blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND pays_langues_abrege = :pays_langues_abrege AND blog_messages_url = :blog_messages_url) AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN blog_messages_commentaires ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_url = :blog_messages_url AND pays_langues_abrege = :pays_langues_abrege
            ORDER BY blog_messages_commentaires_date DESC');
        }
        return self::$articlesBlogCommentairesManagerPrepare;
    }

    public function articlesBlogCommentairesManager($titre_url, $langue_pays_abrege)
    {
        $articlesBlogCommentairesManagerPrepare = self::articlesBlogCommentairesManagerPrepare();

        $attributes = array(
            'blog_messages_url' => $titre_url,
            'pays_langues_abrege' => $langue_pays_abrege,
            'blog_messages_commentaires_etat' => $this->status
        );
        $articlesBlogCommentairesManager = self::execute($articlesBlogCommentairesManagerPrepare, $attributes);

        return $articlesBlogCommentairesManager;
    }

    private function articlesBlogManagerPrepare()
    {
        if (empty(self::$articlesBlogManagerPrepare)) {
            self::$articlesBlogManagerPrepare = self::getDbInstance()->prepare('SELECT
                donnees_structure_titre_page,donnees_structure_message,donnees_structure_description_meta,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,
            blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_url = :blog_messages_url AND pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$articlesBlogManagerPrepare;
    }

    private function articlesBlogAdminManagerPrepare()
    {
        if (empty(self::$articlesBlogAdminManagerPrepare)) {
            self::$articlesBlogAdminManagerPrepare = self::getDbInstance()->prepare('SELECT 
                donnees_structure_titre_page,donnees_structure_message,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,
                blog_messages_commentaires_commentaire,blog_messages_commentaires_date,blog_messages_commentaires_id,
            blog_messages_commentaires_pseudo,
            blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            (SELECT COUNT(DISTINCT blog_messages_commentaires_id)
            FROM blog_messages_commentaires
            LEFT JOIN blog_messages ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            WHERE blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND pays_langues_abrege = :pays_langues_abrege) AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN blog_messages_commentaires ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege
            ORDER BY blog_messages_commentaires_date DESC');
        }
        return self::$articlesBlogAdminManagerPrepare;
    }

    public function articlesBlogManager()
    {
        $langue_pays_abrege = self::CountryLanguageAbbreviated();
        $titre_url = self::getTitreUrl();

        $articlesBlogManagerPrepare = self::articlesBlogManagerPrepare();

        $attributes = array(
            'blog_messages_url' => $titre_url,
            'pays_langues_abrege' => $langue_pays_abrege
        );
        $articlesBlogCommentairesManager = self::execute($articlesBlogManagerPrepare, $attributes);

        return $articlesBlogCommentairesManager;
    }

    public function articlesBlogAdminManager($langue_pays_abrege)
    {
        $articlesBlogAdminManagerPrepare = self::articlesBlogAdminManagerPrepare();

        $attributes = array(
            'pays_langues_abrege' => $langue_pays_abrege,
            'blog_messages_commentaires_etat' => $this->status
        );
        $articlesBlogCommentairesManager = self::execute($articlesBlogAdminManagerPrepare, $attributes);

        return $articlesBlogCommentairesManager;
    }

    private function commentsManagementManagerPrepare($numberShow)
    {
        if (empty(self::$articlesBlogCommentairesManagerPrepare)) {
            $begin = self::valueBegin($numberShow, $this->currentPage);
            $end = self::valueEnd($numberShow, $this->currentPage);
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
        $articlesBlogCommentairesManagerPrepare = self::commentsManagementManagerPrepare($numberShow);

        $attributes = array(
            'blog_messages_commentaires_etat' => $this->commentStatus
        );
        $articlesBlogCommentairesManager = self::execute($articlesBlogCommentairesManagerPrepare, $attributes);

        return $articlesBlogCommentairesManager;
    }

    private function commentsManagementManagerUpdatePrepare()
    {
        if (empty(self::$commentsManagementManagerUpdatePrepare)) {
            self::$commentsManagementManagerUpdatePrepare = self::getDbInstance()->prepare("UPDATE blog_messages_commentaires
                SET blog_messages_commentaires_etat=:blog_messages_commentaires_etat
                WHERE blog_messages_commentaires_id = :blog_messages_commentaires_id
            ");
        }
        return self::$commentsManagementManagerUpdatePrepare;
    }

    public function commentsManagementManagerUpdate()
    {
        $commentsManagementManagerUpdatePrepare = self::commentsManagementManagerUpdatePrepare();

        $attributes = array(
            'blog_messages_commentaires_etat' => $this->commentStatus,
            'blog_messages_commentaires_id' => $this->commentId
        );
        //$commentsManagementManagerUpdate = self::execute($commentsManagementManagerUpdatePrepare,$attributes);
        $count = self::rowCount($commentsManagementManagerUpdatePrepare, $attributes);
        return $count;
    }

    private function affichageCommentairesManagePrepare()
    {
        $begin = self::valueBegin($this->numberShow, $this->currentPage);
        if (empty(self::$affichageCommentairesManagePrepare)) {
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
            ORDER BY blog_messages_commentaires_date LIMIT ' . $begin . ',' . $this->numberShow . '');
        }
        return self::$affichageCommentairesManagePrepare;
    }

    public function showCommentsManager()
    {
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $affichageCommentairesManagerPrepare = self::affichageCommentairesManagePrepare();

        $attributes = array(
            'blog_messages_url' => $this->urlTitle,
            'blog_messages_commentaires_etat' => $this->status,
            'donnees_structure_etat' => $this->statusStructuralDatas,
            'pays_langues_abrege' => $countryLanguageAbbreviated
        );
        $affichageCommentairesManager = self::execute($affichageCommentairesManagerPrepare, $attributes);

        return $affichageCommentairesManager;
    }

    private function insertCommentsManagerPrepare()
    {
        if (empty(self::$insertCommentsManagerPrepare)) {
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
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $insertCommentsManagerPrepare = self::insertCommentsManagerPrepare();
        $attributes = array
            (
            'blog_messages_commentaires_pseudo' => $this->username,
            'blog_messages_commentaires_commentaire' => $this->message,
            'pays_langues_abrege' => $countryLanguageAbbreviated,
            'blog_messages_url' => $this->urlTitle
        );
        self::execute($insertCommentsManagerPrepare, $attributes);

        $count = self::rowCount($insertCommentsManagerPrepare, $attributes);

        return $count;
    }
}