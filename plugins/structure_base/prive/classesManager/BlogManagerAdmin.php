<?php
declare(strict_types=1);

class BlogManagerAdmin implements BlogManagerAdminInterface
{
    public int $menu_disposition;

    //debut variables setters getters
    private int $pluginId;
    private $files;
    private $url;
    private $structureDataId;
    private $blogMessagesId;
    private $metaTitle;
    private $metaDescription;
    private $pageTitle;
    private $message;
    private $indexationStatus;
    private $oldUrl;
    private $publicationStatus;
    private $countryLangageAbbreviated;
    //fin variables setters getters

    private static $articlesBlogCommentairesManagerPrepare;
    private static $articlesBlogManagerPrepare;
    private static $articlesBlogAdminManagerPrepare;
    private static $gestionArticlesBlogAdminManagerPrepare;
    private static $gestionArticlesTraductionBlogAdminManagerPrepare;

    private int $canonical = 1;

    public function __construct()
    {
    }

    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }

    public function setLangueSelectionnee(LangueSelectionneeInterface $langageSelected)
    {
        $this->langageSelected=$langageSelected;

        return $this->langageSelected;
    }

    public function getLangueSelectionnee()
    {
        
        return self::setLangueSelectionnee(new LangueSelectionnee);
    }

    public function langueAbrege()
    {
        return self::getLangueSelectionnee()->langueSelectionneePaysLanguesAbregeDisplay();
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
    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }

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

    public function setUrl($url)
    {
        $this->url=$url;
    }

    public function setMetaTitle($metaTitle)
    {
        $this->metaTitle=$metaTitle;
    }

    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription=$metaDescription;
    }

    public function setTitrePage($pageTitle)
    {
        $this->pageTitle=$pageTitle;
    }

    public function setMessage($message)
    {
        $this->message=$message;
    }

    public function setEtatIndexation($indexationStatus)
    {
        $this->indexationStatus=$indexationStatus;
    }

    public function setOldUrl($oldUrl)
    {
        $this->oldUrl=$oldUrl;
    }

    public function setEtatPublication($publicationStatus)
    {
        $this->publicationStatus=$publicationStatus;
    }

    public function setPaysLanguesAbrege($countryLangageAbbreviated)
    {
        $this->countryLangageAbbreviated=$countryLangageAbbreviated;
    }
    //fin setters

    private function articlesBlogCommentairesManagerPrepare()
    {
        if(empty(self::$articlesBlogCommentairesManagerPrepare))
        {
            self::$articlesBlogCommentairesManagerPrepare = self::getDbInstance()->prepare('SELECT
            blog_messages_titre_page, blog_messages_message1_page, blog_messages_creation,
            blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ, blog_messages_id, blog_messages_mise_jour,
            blog_messages_commentaires_commentaire,blog_messages_commentaires_date,blog_messages_commentaires_id,
            blog_messages_commentaires_pseudo,(SELECT COUNT(DISTINCT blog_messages_commentaires_id) FROM blog_messages_commentaires
            LEFT JOIN blog_messages ON blog_messages_commentaires_blog_messages = blog_messages_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_commentaires_langue_pays
            WHERE blog_messages_commentaires_etat = :blog_messages_commentaires_etat
            AND countryLangageAbbreviated = :countryLangageAbbreviated AND blog_messages_url = :blog_messages_url) AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN blog_messages_commentaires ON blog_messages_commentaires_blog_messages = blog_messages_id
            WHERE blog_messages_url = :blog_messages_url AND countryLangageAbbreviated = :countryLangageAbbreviated
            ORDER BY blog_messages_commentaires_date DESC');
        }
            return self::$articlesBlogCommentairesManagerPrepare;
    }

    public function articlesBlogCommentairesManager($titleUrl,$countryLangageAbbreviated)
    {
        $articlesBlogCommentairesManagerPrepare=self::articlesBlogCommentairesManagerPrepare();

        $attributes = array(
            'blog_messages_url'=>$titleUrl,
            'countryLangageAbbreviated'=>$countryLangageAbbreviated,
            'blog_messages_commentaires_etat'=>$this->etat
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($articlesBlogCommentairesManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function articlesBlogManagerPrepare()
    {
        if(empty(self::$articlesBlogManagerPrepare))
        {
            self::$articlesBlogManagerPrepare = self::getDbInstance()->prepare('SELECT blog_messages_titre_meta,
            blog_messages_description_meta, blog_messages_titre_page, blog_messages_message1_page, blog_messages_creation,
            blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ, blog_messages_id, blog_messages_mise_jour
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            WHERE blog_messages_url = :blog_messages_url AND countryLangageAbbreviated = :countryLangageAbbreviated');
        }
        return self::$articlesBlogManagerPrepare;
    }

    public function articlesBlogManager()
    {
        $countryLangageAbbreviated = self::langueAbrege();
        $titleUrl = self::getTitreUrl();

        $articlesBlogManagerPrepare=self::articlesBlogManagerPrepare();

        $attributes = array(
            'blog_messages_url'=>$titleUrl,
            'countryLangageAbbreviated'=>$countryLangageAbbreviated
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($articlesBlogManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function articlesBlogAdminManagerPrepare()
    {
        if(empty(self::$articlesBlogAdminManagerPrepare))
        {
            self::$articlesBlogAdminManagerPrepare = self::getDbInstance()->prepare('SELECT blog_messages_titre_meta,
            blog_messages_description_meta, blog_messages_titre_page, blog_messages_message1_page, blog_messages_creation,
            blog_messages_id, blog_messages_mise_jour,
            donnees_structure_groupe,donnees_structure_langue_pays,countryLangageAbbreviated,donnees_structure_url,donnees_structure_etat
            FROM blog_messages
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_langue_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE countryLangageAbbreviated = :countryLangageAbbreviated AND donnees_structure_etat IN(2,3)
            ORDER BY blog_messages_creation DESC');
        }
        return self::$articlesBlogAdminManagerPrepare;
    }

    public function articlesBlogAdminManager($countryLangageAbbreviated)
    {
        $articlesBlogAdminManagerPrepare=self::articlesBlogAdminManagerPrepare();

        $attributes = array(
            'countryLangageAbbreviated'=>$countryLangageAbbreviated
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($articlesBlogAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function gestionArticlesBlogAdminManagerPrepare()
    {
        if(empty(self::$gestionArticlesBlogAdminManagerPrepare))
        {
            self::$gestionArticlesBlogAdminManagerPrepare = self::getDbInstance()->prepare('SELECT blog_messages_creation,
            blog_messages_id, blog_messages_mise_jour, blog_messages_url,blog_messages_titre_page,blog_messages_etat,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_fichier,
            donnees_structure_url,blog_messages_message1_page,donnees_structure_id,donnees_structure_etat,
            donnees_structure_etat_indexation,donnees_structure_id,donnees_structure_home,
            countryLangageAbbreviated
            FROM blog_messages
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_langue_pays
            LEFT JOIN donnees_structure ON donnees_structure_url = blog_messages_url
            WHERE blog_messages_id = :blog_messages_id
            ORDER BY blog_messages_creation DESC');
        }
        return self::$gestionArticlesBlogAdminManagerPrepare;
    }

    public function gestionArticlesBlogAdminManager($blogId)
    {
        $gestionArticlesBlogAdminManagerPrepare=self::gestionArticlesBlogAdminManagerPrepare();

        $attributes = array(
            'blog_messages_id'=>$blogId
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($gestionArticlesBlogAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function gestionArticlesTraductionBlogAdminManagerPrepare()
    {
        if(empty(self::$gestionArticlesTraductionBlogAdminManagerPrepare))
        {
            self::$gestionArticlesTraductionBlogAdminManagerPrepare = self::getDbInstance()->prepare('SELECT blog_messages_creation,
            blog_messages_id, blog_messages_mise_jour, blog_messages_url,blog_messages_titre_page,blog_messages_etat,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_fichier,
            donnees_structure_url,blog_messages_message1_page,donnees_structure_id,donnees_structure_etat,
            donnees_structure_etat_indexation,donnees_structure_id,donnees_structure_home,
            countryLangageAbbreviated
            FROM blog_messages
            LEFT JOIN pays_langues ON pays_langues_id = blog_messages_langue_pays
            LEFT JOIN donnees_structure ON donnees_structure_url = blog_messages_url
            WHERE blog_messages_id = :blog_messages_id
            ORDER BY blog_messages_creation DESC');
        }
        return self::$gestionArticlesTraductionBlogAdminManagerPrepare;
    }

    public function gestionArticlesTraductionBlogAdminManager($blogId)
    {
        $gestionArticlesTraductionBlogAdminManagerPrepare=self::gestionArticlesTraductionBlogAdminManagerPrepare();

        $attributes = array(
            'blog_messages_id'=>$blogId
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($gestionArticlesTraductionBlogAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }
    
    private function checkHomePageManagerPrepare()
    {
        if(empty(self::$checkHomePageManagerPrepare))
        {
            self::$checkHomePageManagerPrepare = self::getDbInstance()->prepare('SELECT donnees_structure_home
            FROM donnees_structure
            WHERE donnees_structure_id = :countryLangageAbbreviated AND blog_categories_messages_mess = :blog_categories_messages_mess
            ORDER BY blog_messages_commentaires_date DESC');
        }
        return self::$checkHomePageManagerPrepare;
    }

    public function checkHomePageManager()
    {
        $checkHomePageManagerPrepare=self::checkHomePageManagerPrepare();

        $attributes = array(
            'donnees_structure_id'=>$this->donneesStructureId
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($checkHomePageManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    public function blogCount($blogCount)
    {
        $nb_total_mess = self::getDbInstance()->rowCount($blogCount);
        return $nb_total_mess;
    }

    public function blogUpdateSimple()
    {
        $blogModification = self::getDbInstance()->prepare('UPDATE blog_messages,donnees_structure
	SET donnees_structure_fichier=:donnees_structure_fichier,donnees_structure_url=:donnees_structure_url,
        donnees_structure_titre_meta=:donnees_structure_titre_meta,donnees_structure_description_meta=:donnees_structure_description_meta,
        blog_messages_titre_page=:blog_messages_titre_page,blog_messages_message1_page=:blog_messages_message1_page,
        blog_messages_mise_jour=NOW(),donnees_structure_etat_indexation=:donnees_structure_etat_indexation,
        blog_messages_etat : :etat,donnees_structure_etat=:etat
        WHERE blog_messages_id=:blog_messages_id AND donnees_structure_id=:donnees_structure_id');
		
        $blogModification->bindParam(':donnees_structure_fichier',$this->files,PDO::PARAM_STR);
	$blogModification->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $blogModification->bindParam(':donnees_structure_id',$this->structureDataId,PDO::PARAM_INT);
        $blogModification->bindParam(':blog_messages_id',$this->blogMessagesId,PDO::PARAM_STR);
        $blogModification->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $blogModification->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $blogModification->bindParam(':blog_messages_titre_page',$this->pageTitle,PDO::PARAM_STR);
        $blogModification->bindParam(':blog_messages_message1_page',$this->message,PDO::PARAM_STR);
        $blogModification->bindParam(':donnees_structure_etat_indexation',$this->indexationStatus,PDO::PARAM_STR);
        $blogModification->bindParam(':etat',$this->publicationStatus,PDO::PARAM_STR);
	//$blogModification->execute();
        
    }

    public function blogUpdateUrl()
    {
        //$canonical = 1;

        $blogInsertDonneesStructure = self::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue,donnees_structure_pays,donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT donnees_structure_groupe FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old),
        (SELECT donnees_structure_langue FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old),
        (SELECT donnees_structure_pays FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old),
        (SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old)');

        $blogInsertDonneesStructure->bindParam(':donnees_structure_fichier',$this->files,PDO::PARAM_STR);
	$blogInsertDonneesStructure->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $blogInsertDonneesStructure->bindParam(':donnees_structure_canonical',$this->canonical,PDO::PARAM_INT);
        $blogInsertDonneesStructure->bindParam(':donnees_structure_etat',$this->publicationStatus,PDO::PARAM_STR);
        $blogInsertDonneesStructure->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $blogInsertDonneesStructure->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $blogInsertDonneesStructure->bindParam(':donnees_structure_etat_indexation',$this->indexationStatus,PDO::PARAM_STR);
        $blogInsertDonneesStructure->bindParam(':donnees_structure_url_old',$this->oldUrl,PDO::PARAM_STR);
	//$blogInsertDonneesStructure->execute();

        //$lastInsertId = self::getDbInstance()->lastInsertId();

        $blogInsertBlogMessages = self::getDbInstance()->prepare('INSERT INTO
        blog_messages
        (blog_messages_titre_page,blog_messages_message1_page,blog_messages_url,blog_messages_etat,
        blog_messages_mise_jour,blog_messages_donnees_structure,blog_messages_creation,blog_messages_langue_pays)
        SELECT :blog_messages_titre_page,:blog_messages_message1_page,:blog_messages_url,:blog_messages_etat,
        NOW(),
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :blog_messages_url),
        (SELECT blog_messages_creation FROM blog_messages WHERE blog_messages_url = :blog_messages_url_old),
        (SELECT blog_messages_langue_pays FROM blog_messages WHERE blog_messages_url = :blog_messages_url_old)');

	$blogInsertBlogMessages->bindParam(':blog_messages_url',$this->url,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_titre_page',$this->pageTitle,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_message1_page',$this->message,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_etat',$this->publicationStatus,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_url_old',$this->oldUrl,PDO::PARAM_STR);
	//$blogInsertBlogMessages->execute();

        $indexationState = 2;
        $state = 1;
        $canonicalState = '';

        $blogModificationOldUrl = self::getDbInstance()->prepare('UPDATE blog_messages
        LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
	SET donnees_structure_etat_indexation=:etat_indexation,blog_messages_etat=:etat,donnees_structure_etat=:etat_indexation,
        donnees_structure_canonical=:canonical
        WHERE blog_messages_url=:blog_messages_url_old');

        $blogModificationOldUrl->bindParam(':blog_messages_url_old',$this->oldUrl,PDO::PARAM_STR);
        $blogModificationOldUrl->bindParam(':etat_indexation',$indexationState,PDO::PARAM_INT);
        $blogModificationOldUrl->bindParam(':etat',$state,PDO::PARAM_INT);
        $blogModificationOldUrl->bindParam(':canonical',$canonicalState,PDO::PARAM_STR);
	//$blogModificationOldUrl->execute();
    }

    public function blogAjout()
    {
        $blogAjout = self::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT MAX(donnees_structure_groupe)+1 FROM donnees_structure),
        (SELECT pays_langues_id FROM pays_langues WHERE countryLangageAbbreviated = :countryLangageAbbreviated)');

        $blogAjout->bindParam(':donnees_structure_fichier',$this->files,PDO::PARAM_STR);
	$blogAjout->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $blogAjout->bindParam(':donnees_structure_canonical',$this->canonical,PDO::PARAM_INT);
        $blogAjout->bindParam(':donnees_structure_etat',$this->publicationStatus,PDO::PARAM_STR);
        $blogAjout->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $blogAjout->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $blogAjout->bindParam(':donnees_structure_etat_indexation',$this->indexationStatus,PDO::PARAM_STR);
        $blogAjout->bindParam(':countryLangageAbbreviated',$this->countryLangageAbbreviated,PDO::PARAM_STR);

        //$blogAjout->execute();

        $blogInsertBlogMessages = self::getDbInstance()->prepare('INSERT INTO
        blog_messages
        (blog_messages_titre_page,blog_messages_message1_page,blog_messages_url,blog_messages_etat,
        blog_messages_creation,blog_messages_donnees_structure,blog_messages_creation,blog_messages_langue_pays)
        SELECT :blog_messages_titre_page,:blog_messages_message1_page,:blog_messages_url,:blog_messages_etat,
        NOW(),
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :blog_messages_url),
        (SELECT pays_langues_id FROM pays_langues WHERE countryLangageAbbreviated = :countryLangageAbbreviated)');

	$blogInsertBlogMessages->bindParam(':blog_messages_url',$this->url,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_titre_page',$this->pageTitle,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_message1_page',$this->message,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':blog_messages_etat',$this->publicationStatus,PDO::PARAM_STR);
        $blogInsertBlogMessages->bindParam(':countryLangageAbbreviated',$this->countryLangageAbbreviated,PDO::PARAM_STR);
	//$blogInsertBlogMessages->execute();
    }

    public function deleteArticle()
    {
        $deleteArticle = self::getDbInstance()->prepare('DELETE FROM blog_messages
        WHERE blog_messages_url = :blog_messages_url');

	$deleteArticle->bindParam(':blog_messages_url',$this->url,PDO::PARAM_STR);

	//$deleteArticle->execute();

        //supprimé
        $status = 4;
        $indexationStatus = 2;
        $canonicalState = '';

        $deleteArticle2 = self::getDbInstance()->prepare('UPDATE donnees_structure
	SET donnees_structure_etat_indexation=:etat_indexation,donnees_structure_etat=:etat,
        donnees_structure_canonical=:canonical
        WHERE donnees_structure_url=:donnees_structure_url');

        $deleteArticle2->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $deleteArticle2->bindParam(':etat',$status,PDO::PARAM_INT);
        $deleteArticle2->bindParam(':etat_indexation', $indexationStatus,PDO::PARAM_INT);
        $deleteArticle2->bindParam(':canonical',$canonicalState,PDO::PARAM_STR);
	//$deleteArticle2->execute();
    }

    public function desactivateArticle()
    {
        $desactivation = 2;

        $blogDesactivate = self::getDbInstance()->prepare('UPDATE blog_messages,donnees_structure
        LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
	SET donnees_structure_etat_indexation=:etat,blog_messages_etat=:etat,donnees_structure_etat=:etat
        WHERE blog_messages_url=:blog_messages_url AND donnees_structure_url=:donnees_structure_url');

        $blogDesactivate->bindParam(':blog_messages_url',$this->url,PDO::PARAM_STR);
        $blogDesactivate->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $blogDesactivate->bindParam(':etat',$desactivation,PDO::PARAM_INT);
	//$blogDesactivate->execute();
    }

    public function traductionArticle()
    {
        $traductionArticle1 = self::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT donnees_structure_groupe FROM donnees_structure LEFT JOIN blog_messages ON blog_messages_donnees_structure = donnees_structure_id
        WHERE blog_messages_id = :blog_messages_id),
        (SELECT pays_langues_id FROM pays_langues WHERE countryLangageAbbreviated = :countryLangageAbbreviated)');

        $traductionArticle1->bindParam(':donnees_structure_fichier',$this->files,PDO::PARAM_STR);
	$traductionArticle1->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $traductionArticle1->bindParam(':donnees_structure_canonical',$this->canonical,PDO::PARAM_INT);
        $traductionArticle1->bindParam(':donnees_structure_etat',$this->publicationStatus,PDO::PARAM_STR);
        $traductionArticle1->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $traductionArticle1->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $traductionArticle1->bindParam(':donnees_structure_etat_indexation',$this->indexationStatus,PDO::PARAM_STR);
        $traductionArticle1->bindParam(':countryLangageAbbreviated',$this->countryLangageAbbreviated,PDO::PARAM_STR);
        $traductionArticle1->bindParam(':blog_messages_id',$this->blogMessagesId,PDO::PARAM_STR);
        //$traductionArticle1->execute();

        $traductionArticle2 = self::getDbInstance()->prepare('INSERT INTO
        blog_messages
        (blog_messages_titre_page,blog_messages_message1_page,blog_messages_url,blog_messages_etat,
        blog_messages_creation,blog_messages_donnees_structure,blog_messages_creation,blog_messages_langue_pays)
        SELECT :blog_messages_titre_page,:blog_messages_message1_page,:blog_messages_url,:blog_messages_etat,
        NOW(),
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :blog_messages_url),
        (SELECT pays_langues_id FROM pays_langues WHERE countryLangageAbbreviated = :countryLangageAbbreviated)');

	$traductionArticle2->bindParam(':blog_messages_url',$this->url,PDO::PARAM_STR);
        $traductionArticle2->bindParam(':blog_messages_titre_page',$this->pageTitle,PDO::PARAM_STR);
        $traductionArticle2->bindParam(':blog_messages_message1_page',$this->message,PDO::PARAM_STR);
        $traductionArticle2->bindParam(':blog_messages_etat',$this->publicationStatus,PDO::PARAM_STR);
	//$traductionArticle2->execute();
    }
}