<?php
declare(strict_types=1);

namespace Plugins\website\privates\src\modelManager\classes ;

use \Plugins\website\privates\src\modelManager\interfaces\PagesManagerAdminInterface ;
use \Plugins\website\hybrid\src\modelManager\classes\PagesManager ;

class PagesManagerAdmin extends PagesManager implements PagesManagerAdminInterface
{
    private $structuralDatasId;
    private $pagesId;
    private $files;
    private $url;
    private $metaTitle;
    private $metaDescription;
    private $pageTitle;
    private $message;
    private $indexationStatus;
    private $oldUrl;
    private $publicationStatus;

    private static $pagesManagerAdminPrepare;
    private static $pagesAdminManagerPrepare;
    private static $gestionPagesAdminManagerPrepare;
    private static $gestionTraductionPagesAdminManagerPrepare;
    private static $pagesUpdateSimplePrepare;

    private int $canonical = 1;
    
    public function setDonneesStructureId($structuralDatasId)
    {
        $this->structuralDatasId=$structuralDatasId;
    }
    
    public function setPagesId($pagesId)
    {
        $this->pagesId=$pagesId;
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

    private function pagesManagerAdminPrepare()
    {
        if(empty(self::$pagesManagerAdminPrepare))
        {
            self::$pagesManagerAdminPrepare = parent::getDbInstance()->prepare("SELECT
            pages_id,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_titre_page,
            donnees_structure_message,donnees_structure_langue_pays,donnees_structure_url,donnees_structure_etat,
            donnees_structure_groupe,
            pays_langues_abrege,(SELECT DISTINCT COUNT(donnees_structure_id) FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            WHERE donnees_structure_plugin_id = :donnees_structure_plugin_id AND pays_langues_abrege = :pays_langues_abrege) AS ct
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
            WHERE donnees_structure_plugin_id = :donnees_structure_plugin_id AND pays_langues_abrege = :pays_langues_abrege
            AND donnees_structure_etat IN(2,3)
            ORDER BY pages_id DESC");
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
        $pagesAdminManager = parent::getDbInstance()->execute($pagesManagerAdminPrepare,$attributes);

        return $pagesAdminManager;
    }

    private function pagesAdminManagerPrepare()
    {
        if(empty(self::$pagesAdminManagerPrepare))
        {
            self::$pagesAdminManagerPrepare = parent::getDbInstance()->prepare('SELECT pages_id,
                donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_titre_page,
                donnees_structure_message,donnees_structure_groupe,donnees_structure_langue_pays,
                donnees_structure_url,donnees_structure_etat,
            pays_langues_abrege
            FROM pages
            LEFT JOIN donnees_structure ON donnees_structure_id = pages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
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
        $articlesBlogCommentairesManager = parent::getDbInstance()->execute($pagesAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function gestionPagesAdminManagerPrepare()
    {
        if(empty(self::$gestionPagesAdminManagerPrepare))
        {
            self::$gestionPagesAdminManagerPrepare = parent::getDbInstance()->prepare('SELECT pages_id,pages_url,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_titre_page,
            donnees_structure_message,donnees_structure_fichier,donnees_structure_url,donnees_structure_id,donnees_structure_etat,
            donnees_structure_etat_indexation,donnees_structure_id,donnees_structure_home,
            pays_langues_abrege
            FROM pages
            LEFT JOIN donnees_structure ON donnees_structure_id = pages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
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
        $articlesBlogCommentairesManager = parent::getDbInstance()->execute($gestionPagesAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function gestionTraductionPagesAdminManagerPrepare()
    {
        if(empty(self::$gestionTraductionPagesAdminManagerPrepare))
        {
            self::$gestionTraductionPagesAdminManagerPrepare = parent::getDbInstance()->prepare('SELECT
            pages_id,pages_url,
            donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_titre_page,donnees_structure_message,
            donnees_structure_fichier,donnees_structure_url,donnees_structure_id,donnees_structure_etat,
            donnees_structure_etat_indexation,donnees_structure_id,donnees_structure_home,
            pays_langues_abrege
            FROM pages
            LEFT JOIN donnees_structure ON donnees_structure_id = pages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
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
        $articlesBlogCommentairesManager = parent::getDbInstance()->execute($gestionTraductionPagesAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function checkHomePageManagerPrepare()
    {
        if(empty(self::$checkHomePageManagerPrepare))
        {
            self::$checkHomePageManagerPrepare = parent::getDbInstance()->prepare('SELECT donnees_structure_home
            FROM donnees_structure
            WHERE donnees_structure_id = :donnees_structure_id');
        }
        return self::$checkHomePageManagerPrepare;
    }

    public function checkHomePageManager()
    {
        $checkHomePageManagerPrepare=self::checkHomePageManagerPrepare();

        $attributes = array(
            'donnees_structure_id'=>$this->structuralDatasId
            );
        $articlesBlogCommentairesManager = parent::getDbInstance()->execute($checkHomePageManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    public function pagesCount($count)
    {
        $nb_total = parent::getDbInstance()->rowCount($count);
        return $nb_total;
    }
    
    private function pagesUpdateSimplePrepare()
    {
        if(empty(self::$pagesUpdateSimplePrepare))
        {
            $pagesUpdateSimplePrepare = parent::getDbInstance()->prepare('UPDATE pages,donnees_structure
            SET donnees_structure_fichier=:donnees_structure_fichier,donnees_structure_url=:donnees_structure_url,
            donnees_structure_titre_meta=:donnees_structure_titre_meta,donnees_structure_description_meta=:donnees_structure_description_meta,
            donnees_structure_titre_page=:donnees_structure_titre_page,donnees_structure_message=:donnees_structure_message,
            donnees_structure_etat_indexation=:donnees_structure_etat_indexation,pages_etat=:etat,donnees_structure_etat=:etat
            WHERE pages_id=:pages_id AND donnees_structure_id = :donnees_structure_id');
        }
        return self::$pagesUpdateSimplePrepare;
    }

    public function pagesUpdateSimple()
    {
        
        $pagesUpdateSimplePrepare = self::pagesUpdateSimplePrepare();

        $attributes = array(
            'donnees_structure_fichier'=>$this->files,
            'donnees_structure_url'=>$this->url,
            'donnees_structure_id'=>$this->structuralDatasId,
            'pages_id'=>$this->pagesId,
            'donnees_structure_titre_meta'=>$this->metaTitle,
            'donnees_structure_description_meta'=>$this->metaDescription,
            'donnees_structure_titre_page'=>$this->pageTitle,
            'donnees_structure_message'=>$this->message,
            'donnees_structure_etat_indexation'=>$this->indexationStatus,
            'etat'=>$this->publicationStatus
            );
        //parent::getDbInstance()->execute($pagesUpdateSimplePrepare,$attributes);
    }

    public function pagesUpdateUrl()
    {
        $insertStructuralDatas = parent::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_titre_page,donnees_structure_message,donnees_structure_etat_indexation,donnees_structure_canonical,
        donnees_structure_etat,
        donnees_structure_groupe,donnees_structure_langue,donnees_structure_pays,donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_titre_page,:donnees_structure_message,:donnees_structure_etat_indexation,:donnees_structure_canonical,
        :donnees_structure_etat,
        (SELECT donnees_structure_groupe FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old),
        (SELECT donnees_structure_langue FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old),
        (SELECT donnees_structure_pays FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old),
        (SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_url = :donnees_structure_url_old)');

        $attributes = array(
            'donnees_structure_fichier'=>$this->files,
            'donnees_structure_url'=>$this->url,
            'donnees_structure_canonical'=>$this->canonical,
            'donnees_structure_etat'=>$this->publicationStatus,
            'donnees_structure_titre_meta'=>$this->metaTitle,
            'donnees_structure_description_meta'=>$this->metaDescription,
            'donnees_structure_titre_page'=>$this->pageTitle,
            'donnees_structure_message'=>$this->message,
            'donnees_structure_url_old'=>$this->oldUrl
            );
        //parent::getDbInstance()->execute($insertStructuralDatas,$attributes);

        unset($attributes);
        unset($insertStructuralDatas);

        $insertPages = parent::getDbInstance()->prepare('INSERT INTO
        pages
        (pages_url,pages_donnees_structure)
        SELECT :pages_url,
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :pages_url),
        ');
        
        $attributes = array(
            'pages_url'=>$this->url
            );
        //parent::getDbInstance()->execute($insertPages,$attributes);

        unset($attributes);
        unset($insertPages);

        $indexationState = 2;
        $state = 1;
        $canonicalState = '';

        $updateOldUrl = parent::getDbInstance()->prepare('UPDATE donnees_structure
	SET donnees_structure_etat_indexation=:etat_indexation,donnees_structure_etat=:etat,
        donnees_structure_canonical=:canonical
        WHERE donnees_structure_url=:donnees_structure_url');
        
        $attributes = array(
            'donnees_structure_url'=>$this->oldUrl,
            'etat_indexation'=>$indexationState,
            'etat'=>$state,
            'canonical'=>$canonicalState
            );
        //parent::getDbInstance()->execute($updateOldUrl,$attributes);

        unset($attributes);
        unset($updateOldUrl);
    }

    public function pagesAjout()
    {
        $insertStructuralDatas = parent::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_titre_page,donnees_structure_message,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_titre_page,:donnees_structure_message,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT MAX(donnees_structure_groupe)+1 FROM donnees_structure),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');
        
        $attributes = array(
            'donnees_structure_fichier'=>$this->files,
            'donnees_structure_url'=>$this->url,
            'donnees_structure_canonical'=>$this->canonical,
            'donnees_structure_etat'=>$this->publicationStatus,
            'donnees_structure_titre_meta'=>$this->metaTitle,
            'donnees_structure_description_meta'=>$this->metaDescription,
            'donnees_structure_titre_page'=>$this->pageTitle,
            'donnees_structure_message'=>$this->message,
            'pays_langues_abrege'=>$this->countryLanguageAbbreviated
            );
        //parent::getDbInstance()->execute($insertStructuralDatas,$attributes);

        unset($attributes);
        unset($insertStructuralDatas);

        $insertPages = parent::getDbInstance()->prepare('INSERT INTO
        pages
        (pages_url,pages_donnees_structure)
        SELECT :pages_url,
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :pages_url),
        ');
        
        $attributes = array(
            'pages_url'=>$this->url
            );
        //parent::getDbInstance()->execute($insertPages,$attributes);

        unset($attributes);
        unset($insertPages);
    }

    public function deletePages()
    {
        $deletePages = parent::getDbInstance()->prepare('DELETE FROM pages
        WHERE pages_url = :pages_url
        ');
        
        $attributes = array(
            'pages_url'=>$this->url
            );
        //parent::getDbInstance()->execute($deletePages,$attributes);

        unset($attributes);
        unset($deletePages);

        //supprimé
        $etat = 4;
        $etatIndexation = 2;
        $canonicalState = '';

        $updateDonneesStructure = parent::getDbInstance()->prepare('UPDATE donnees_structure
	SET donnees_structure_etat_indexation=:etat_indexation,donnees_structure_etat=:etat,
        donnees_structure_canonical=:canonical
        WHERE donnees_structure_url=:donnees_structure_url');
        
        $attributes = array(
            'donnees_structure_url'=>$this->url,
            'etat'=>$etat,
            'etat_indexation'=>$etatIndexation,
            'canonical'=>$canonicalState
            );
        //parent::getDbInstance()->execute($updateDonneesStructure,$attributes);

        unset($attributes);
        unset($updateDonneesStructure);
    }

    public function desactivatePages()
    {
        $desactivation = 2;
        $statusIndexation = 3;

        $desactivatePages = parent::getDbInstance()->prepare('UPDATE pages,donnees_structure
	SET donnees_structure_etat_indexation=:statusIndexation,donnees_structure_etat=:etat
        WHERE pages_url=:pages_url');
        
        $attributes = array(
            'pages_url'=>$this->url,
            'statusIndexation'=>$statusIndexation,
            'etat'=>$desactivation
            );
        //parent::getDbInstance()->execute($desactivatePages,$attributes);

        unset($attributes);
        unset($desactivatePages);
    }

    public function traductionPages()
    {
        $insertStructuralDatas = parent::getDbInstance()->prepare('INSERT INTO
        donnees_structure
        (donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,donnees_structure_description_meta,
        donnees_structure_titre_page,donnees_structure_message,
        donnees_structure_etat_indexation,donnees_structure_canonical,donnees_structure_etat,donnees_structure_groupe,
        donnees_structure_langue_pays)
        SELECT :donnees_structure_fichier,:donnees_structure_url,:donnees_structure_titre_meta,:donnees_structure_description_meta,
        :donnees_structure_titre_page,:donnees_structure_message,
        :donnees_structure_etat_indexation,:donnees_structure_canonical,:donnees_structure_etat,
        (SELECT donnees_structure_groupe FROM donnees_structure LEFT JOIN pages ON pages_donnees_structure = donnees_structure_id
        WHERE pages_id = :pages_id),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');
        
        $attributes = array(
            'donnees_structure_fichier'=>$this->files,
            'donnees_structure_url'=>$this->url,
            'donnees_structure_canonical'=>$this->canonical,
            'donnees_structure_etat'=>$this->publicationStatus,
            'donnees_structure_titre_meta'=>$this->metaTitle,
            'donnees_structure_description_meta'=>$this->metaDescription,
            'donnees_structure_titre_page'=>$this->pageTitle,
            'donnees_structure_message'=>$this->message,
            'donnees_structure_etat_indexation'=>$this->indexationStatus,
            'pays_langues_abrege'=>$this->countryLanguageAbbreviated,
            'pages_id'=>$this->pagesId
            );
        //parent::getDbInstance()->execute($insertStructuralDatas,$attributes);

        unset($attributes);
        unset($insertStructuralDatas);

        $insertPages = parent::getDbInstance()->prepare('INSERT INTO
        pages
        (pages_url,pages_donnees_structure,pages_langue_pays)
        SELECT :pages_url,
        (SELECT donnees_structure_id FROM donnees_structure WHERE donnees_structure_url = :pages_url),
        (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_abrege = :pays_langues_abrege)');
        
        $attributes = array(
            'pages_url'=>$this->url,
            'pays_langues_abrege'=>$this->countryLanguageAbbreviated
            );
        //parent::getDbInstance()->execute($insertPages,$attributes);

        unset($attributes);
        unset($insertPages);
    }
}