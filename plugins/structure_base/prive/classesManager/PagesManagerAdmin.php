<?php
declare(strict_types=1);

class PagesManagerAdmin implements PagesManagerAdminInterface
{
    public int $menu_disposition;
    private int $etat = 2;

    //debut variables setters getters
    private int $pluginId;
    private $fichiers;
    private $url;
    private $donneesStructureId;
    private $blogMessagesId;
    private $metaTitle;
    private $metaDescription;
    private $titrePage;
    private $message;
    private $etatIndexation;
    private $oldUrl;
    private $etatPublication;
    private $pays_langues_abrege;
    //fin variables setters getters

    private static $pagesManagerAdminPrepare;
    private static $pagesAdminManagerPrepare;
    private static $gestionPagesAdminManagerPrepare;
    private static $gestionTraductionPagesAdminManagerPrepare;
    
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

    public function setLangueSelectionnee(LangueSelectionneeInterface $langueSelectionnee)
    {
        $this->langueSelectionnee=$langueSelectionnee;

        return $this->langueSelectionnee;
    }

    public function getLangueSelectionnee()
    {
        
        return self::setLangueSelectionnee(new LangueSelectionnee);
    }

    public function langueAbrege()
    {
        return self::getLangueSelectionnee()->langueSelectionneePaysLanguesAbregeDisplay();
    }

    private function setGestionUrlTitre(GestionUrlTitreInterface $gestion_url_titre)
    {
        $this->gestion_url_titre=$gestion_url_titre;
        return $this->gestion_url_titre;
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

    public function setDonneesStructureId($donneesStructureId)
    {
        $this->donneesStructureId=$donneesStructureId;
    }

    public function setPagesId($pagesId)
    {
        $this->pagesId=$pagesId;
    }

    public function setFichiers($fichiers)
    {
        $this->fichiers=$fichiers;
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

    public function setTitrePage($titrePage)
    {
        $this->titrePage=$titrePage;
    }

    public function setMessage($message)
    {
        $this->message=$message;
    }

    public function setEtatIndexation($etatIndexation)
    {
        $this->etatIndexation=$etatIndexation;
    }
    
    public function setOldUrl($oldUrl)
    {
        $this->oldUrl=$oldUrl;
    }
    
    public function setEtatPublication($etatPublication)
    {
        $this->etatPublication=$etatPublication;
    }
    
    public function setPaysLanguesAbrege($pays_langues_abrege)
    {
        $this->pays_langues_abrege=$pays_langues_abrege;
    }
    //fin setters

    private function pagesManagerAdminPrepare()
    {
        if(empty(self::$pagesManagerAdminPrepare))
        {
            self::$pagesManagerAdminPrepare = self::getDbInstance()->prepare('SELECT
            pages_id,pages_titre_page, pages_message,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_langue_pays,
            donnees_structure_url,donnees_structure_etat,donnees_structure_groupe,
            pays_langues_abrege,(SELECT DISTINCT COUNT(donnees_structure_id) FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            WHERE donnees_structure_plugin_id = :donnees_structure_plugin_id AND pays_langues_abrege = :pays_langues_abrege) AS ct
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            WHERE donnees_structure_plugin_id = :donnees_structure_plugin_id AND pays_langues_abrege = :pays_langues_abrege
            AND donnees_structure_etat IN(2,3)
            ORDER BY pages_id DESC');
        }
        return self::$pagesManagerAdminPrepare;
    }

    public function pagesManagerAdmin($langue_pays_abrege,$pluginId)
    {
        $pagesManagerAdminPrepare=self::pagesManagerAdminPrepare();

        $attributes = array(
            'donnees_structure_plugin_id'=> $pluginId,
            'pays_langues_abrege'=>$langue_pays_abrege
            );
        $pagesAdminManager = self::getDbInstance()->execute($pagesManagerAdminPrepare,$attributes);

        return $pagesAdminManager;
    }

    private function pagesAdminManagerPrepare()
    {
        if(empty(self::$pagesAdminManagerPrepare))
        {
            self::$pagesAdminManagerPrepare = self::getDbInstance()->prepare('SELECT pages_titre_meta,
            pages_description_meta,pages_titre_page,pages_message,pages_id,
            donnees_structure_groupe,donnees_structure_langue_pays,donnees_structure_url,donnees_structure_etat,
            pays_langues_abrege
            FROM pages
            LEFT JOIN pays_langues ON pays_langues_id = pages_langue_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = pages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat IN(2,3)
            ORDER BY pages_id DESC');
        }
        return self::$pagesAdminManagerPrepare;
    }

    public function pagesAdminManager($langue_pays_abrege)
    {
        $pagesAdminManagerPrepare=self::pagesAdminManagerPrepare();

        $attributes = array(
            'pays_langues_abrege'=>$langue_pays_abrege
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($pagesAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function gestionPagesAdminManagerPrepare()
    {
        if(empty(self::$gestionPagesAdminManagerPrepare))
        {
            self::$gestionPagesAdminManagerPrepare = self::getDbInstance()->prepare('SELECT pages_id,
            pages_url,pages_titre_page,pages_etat,pages_message,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_fichier,
            donnees_structure_url,donnees_structure_id,donnees_structure_etat,
            donnees_structure_etat_indexation,donnees_structure_id,donnees_structure_home,
            pays_langues_abrege
            FROM pages
            LEFT JOIN pays_langues ON pays_langues_id = pages_langue_pays
            LEFT JOIN donnees_structure ON donnees_structure_url = pages_url
            WHERE pages_id = :pages_id
            ORDER BY pages_id DESC');
        }
        return self::$gestionPagesAdminManagerPrepare;
    }

    public function gestionPagesAdminManager($pagesId)
    {
        $gestionPagesAdminManagerPrepare=self::gestionPagesAdminManagerPrepare();

        $attributes = array(
            'pages_id'=>$pagesId
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($gestionPagesAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }
    
    private function gestionTraductionPagesAdminManagerPrepare()
    {
        if(empty(self::$gestionTraductionPagesAdminManagerPrepare))
        {
            self::$gestionTraductionPagesAdminManagerPrepare = self::getDbInstance()->prepare('SELECT
            pages_id,pages_url,pages_titre_page,pages_etat,pages_message,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_fichier,
            donnees_structure_url,donnees_structure_id,donnees_structure_etat,
            donnees_structure_etat_indexation,donnees_structure_id,donnees_structure_home,
            pays_langues_abrege
            FROM pages
            LEFT JOIN pays_langues ON pays_langues_id = pages_langue_pays
            LEFT JOIN donnees_structure ON donnees_structure_url = pages_url
            WHERE pages_id = :pages_id
            ORDER BY pages_id DESC');
        }
        return self::$gestionTraductionPagesAdminManagerPrepare;
    }

    public function gestionTraductionPagesAdminManager($pagesId)
    {
        $gestionTraductionPagesAdminManagerPrepare=self::gestionTraductionPagesAdminManagerPrepare();

        $attributes = array(
            'pages_id'=>$pagesId
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($gestionTraductionPagesAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }
    
    private function checkHomePageManagerPrepare()
    {
        if(empty(self::$checkHomePageManagerPrepare))
        {
            self::$checkHomePageManagerPrepare = self::getDbInstance()->prepare('SELECT donnees_structure_home
            FROM donnees_structure
            WHERE donnees_structure_id = :donnees_structure_id');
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

    public function pagesCount($count)
    {
        $nb_total = self::getDbInstance()->rowCount($count);
        return $nb_total;
    }

    public function pagesUpdateSimple()
    {
        $pagesModification = self::getDbInstance()->prepare('UPDATE pages,donnees_structure
	SET donnees_structure_fichier=:donnees_structure_fichier,donnees_structure_url=:donnees_structure_url,
        donnees_structure_titre_meta=:donnees_structure_titre_meta,donnees_structure_description_meta=:donnees_structure_description_meta,
        donnees_structure_etat_indexation=:donnees_structure_etat_indexation,
        pages_titre_page=:pages_titre_page,pages_message=:pages_message,
        pages_etat=:etat,donnees_structure_etat=:etat
        WHERE pages_id=:pages_id AND donnees_structure_id = :donnees_structure_id');
		
        $pagesModification->bindParam(':donnees_structure_fichier',$this->fichiers,PDO::PARAM_STR);
	$pagesModification->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $pagesModification->bindParam(':donnees_structure_id',$this->donneesStructureId,PDO::PARAM_INT);
        $pagesModification->bindParam(':pages_id',$this->pagesId,PDO::PARAM_STR);
        $pagesModification->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $pagesModification->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $pagesModification->bindParam(':pages_titre_page',$this->titrePage,PDO::PARAM_STR);
        $pagesModification->bindParam(':pages_message',$this->message,PDO::PARAM_STR);
        $pagesModification->bindParam(':donnees_structure_etat_indexation',$this->etatIndexation,PDO::PARAM_STR);
        $pagesModification->bindParam(':etat',$this->etatPublication,PDO::PARAM_STR);

	$pagesModification->execute();
        
    }
    
    public function pagesUpdateUrl()
    {
        $insertDonneesStructure = self::getDbInstance()->prepare('INSERT INTO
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

        $insertDonneesStructure->bindParam(':donnees_structure_fichier',$this->fichiers,PDO::PARAM_STR);
	$insertDonneesStructure->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_canonical',$this->canonical,PDO::PARAM_INT);
        $insertDonneesStructure->bindParam(':donnees_structure_etat',$this->etatPublication,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_etat_indexation',$this->etatIndexation,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_url_old',$this->oldUrl,PDO::PARAM_STR);

	$insertDonneesStructure->execute();
        
        $insertPages = self::getDbInstance()->prepare('INSERT INTO
        pages
        (pages_titre_page,pages_message,pages_url,pages_etat,
        pages_donnees_structure,pages_langue_pays)
        SELECT :pages_titre_page,:pages_message,:pages_url,:pages_etat,
        NOW(),
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :pages_url),
        (SELECT pages_langue_pays FROM pages WHERE pages_url = :pages_url_old)');
		
	$insertPages->bindParam(':pages_url',$this->url,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_titre_page',$this->titrePage,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_message',$this->message,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_etat',$this->etatPublication,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_url_old',$this->oldUrl,PDO::PARAM_STR);

	$insertPages->execute();
        
        $indexationState = 2;
        $state = 1;
        $canonicalState = '';
        
        $updateOldUrl = self::getDbInstance()->prepare('UPDATE pages
        LEFT JOIN donnees_structure ON donnees_structure_id = pages_donnees_structure
	SET donnees_structure_etat_indexation=:etat_indexation,pages_etat=:etat,donnees_structure_etat=:etat_indexation,
        donnees_structure_canonical=:canonical
        WHERE pages_url=:pages_url_old');

        $updateOldUrl->bindParam(':pages_url_old',$this->oldUrl,PDO::PARAM_STR);
        $updateOldUrl->bindParam(':etat_indexation',$indexationState,PDO::PARAM_INT);
        $updateOldUrl->bindParam(':etat',$state,PDO::PARAM_INT);
        $updateOldUrl->bindParam(':canonical',$canonicalState,PDO::PARAM_STR);

	$updateOldUrl->execute();
        
    }

    public function pagesAjout()
    {
        $insertDonneesStructure = self::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT MAX(donnees_structure_groupe)+1 FROM donnees_structure),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');

        $insertDonneesStructure->bindParam(':donnees_structure_fichier',$this->fichiers,PDO::PARAM_STR);
	$insertDonneesStructure->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_canonical',$this->canonical,PDO::PARAM_INT);
        $insertDonneesStructure->bindParam(':donnees_structure_etat',$this->etatPublication,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':donnees_structure_etat_indexation',$this->etatIndexation,PDO::PARAM_STR);
        $insertDonneesStructure->bindParam(':pays_langues_abrege',$this->pays_langues_abrege,PDO::PARAM_STR);
        
        $insertDonneesStructure->execute();
        
        $insertPages = self::getDbInstance()->prepare('INSERT INTO
        pages
        (pages_titre_page,pages_message,pages_url,pages_etat,
        pages_donnees_structure,pages_langue_pays)
        SELECT :pages_titre_page,:pages_message,:pages_url,:pages_etat,
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :pages_url),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');
		
	$insertPages->bindParam(':pages_url',$this->url,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_titre_page',$this->titrePage,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_message',$this->message,PDO::PARAM_STR);
        $insertPages->bindParam(':pages_etat',$this->etatPublication,PDO::PARAM_STR);
        $insertPages->bindParam(':pays_langues_abrege',$this->pays_langues_abrege,PDO::PARAM_STR);
	$insertPages->execute();
    }
    
    public function deletePages()
    {
        $deletePages = self::getDbInstance()->prepare('DELETE FROM pages
        WHERE pages_url = :pages_url
        ');
		
	$deletePages->bindParam(':pages_url',$this->url,PDO::PARAM_STR);

	$deletePages->execute();

        //supprimé
        $etat = 4;
        $etatIndexation = 2;
        $canonicalState = '';
        
        $deleteDonneesStructure = self::getDbInstance()->prepare('UPDATE donnees_structure
	SET donnees_structure_etat_indexation=:etat_indexation,donnees_structure_etat=:etat,
        donnees_structure_canonical=:canonical
        WHERE donnees_structure_url=:donnees_structure_url');

        $deleteDonneesStructure->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $deleteDonneesStructure->bindParam(':etat',$etat,PDO::PARAM_INT);
        $deleteDonneesStructure->bindParam(':etat_indexation', $etatIndexation,PDO::PARAM_INT);
        $deleteDonneesStructure->bindParam(':canonical',$canonicalState,PDO::PARAM_STR);

	$deleteDonneesStructure->execute();
    }
    
    public function desactivatePages()
    {
        $desactivation = 2;
        
        $desactivatePages = self::getDbInstance()->prepare('UPDATE pages
        LEFT JOIN donnees_structure ON donnees_structure_id = pages_donnees_structure
	SET donnees_structure_etat_indexation=:etat,pages_etat=:etat,donnees_structure_etat=:etat
        WHERE pages_url=:pages_url');

        $desactivatePages->bindParam(':pages_url',$this->url,PDO::PARAM_STR);
        $desactivatePages->bindParam(':etat',$desactivation,PDO::PARAM_INT);

	$desactivatePages->execute();
    }
    
    public function traductionPages()
    {
        $traductionDonneesStructure = self::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT donnees_structure_groupe FROM donnees_structure LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
        WHERE pages_id = :pages_id),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');

        $traductionDonneesStructure->bindParam(':donnees_structure_fichier',$this->fichiers,PDO::PARAM_STR);
	$traductionDonneesStructure->bindParam(':donnees_structure_url',$this->url,PDO::PARAM_STR);
        $traductionDonneesStructure->bindParam(':donnees_structure_canonical',$this->canonical,PDO::PARAM_INT);
        $traductionDonneesStructure->bindParam(':donnees_structure_etat',$this->etatPublication,PDO::PARAM_STR);
        $traductionDonneesStructure->bindParam(':donnees_structure_titre_meta',$this->metaTitle,PDO::PARAM_STR);
        $traductionDonneesStructure->bindParam(':donnees_structure_description_meta',$this->metaDescription,PDO::PARAM_STR);
        $traductionDonneesStructure->bindParam(':donnees_structure_etat_indexation',$this->etatIndexation,PDO::PARAM_STR);
        $traductionDonneesStructure->bindParam(':pays_langues_abrege',$this->pays_langues_abrege,PDO::PARAM_STR);
        $traductionDonneesStructure->bindParam(':pages_id',$this->blogMessagesId,PDO::PARAM_STR);
        
        $traductionDonneesStructure->execute();
        
        $traductionPages = self::getDbInstance()->prepare('INSERT INTO
        pages
        (pages_titre_page,pages_message,pages_url,pages_etat,pages_donnees_structure,pages_langue_pays)
        SELECT :pages_titre_page,:pages_message,:pages_url,:pages_etat,
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :pages_url),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');
		
	$traductionPages->bindParam(':pages_url',$this->url,PDO::PARAM_STR);
        $traductionPages->bindParam(':pages_titre_page',$this->titrePage,PDO::PARAM_STR);
        $traductionPages->bindParam(':pages_message',$this->message,PDO::PARAM_STR);
        $traductionPages->bindParam(':pages_etat',$this->etatPublication,PDO::PARAM_STR);
	$traductionPages->execute();
    }
    
}