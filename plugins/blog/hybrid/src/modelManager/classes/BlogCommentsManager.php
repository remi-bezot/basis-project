<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Plugins\multiLanguage\hybrid\src\model\interfaces\LangueSelectionneeInterface ;
use \Plugins\multiLanguage\hybrid\src\model\classes\LangueSelectionnee ;
use \Plugins\blog\hybrid\src\modelManager\interfaces\BlogManagerInterface ;

class BlogManager implements BlogManagerInterface
{
    use DataBaseRequestsPDOTrait;

    //public string $langue_pays_abrege;
    public int $menu_disposition;
    private int $etat = 1;
    private int $mise_avant = 1;

    private static $extraitArticlesAccueilManagerPrepare;
    private static $extraitArticlesBlogManagerPrepare;
    private static $articlesBlogCommentairesManagerPrepare;
    private static $articlesBlogManagerPrepare;
    private static $articlesBlogAdminManagerPrepare;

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

    private function extraitArticlesAccueilManagerPrepare()
    {
        if(empty(self::$extraitArticlesAccueilManagerPrepare))
        {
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
        $langue_pays_abrege = self::langueAbrege();
        $extraitArticlesAccueilManagerPrepare=self::extraitArticlesAccueilManagerPrepare();

        $attributes = array(
            'blog_messages_mise_avant'=>$this->mise_avant,
            'pays_langues_abrege'=>$langue_pays_abrege
            );
        $affichageExtraitArticlesAccueilManager = self::getDbInstance()->execute($extraitArticlesAccueilManagerPrepare,$attributes);

        return $affichageExtraitArticlesAccueilManager;
    }

    private function extraitArticlesBlogManagerPrepare($categorie=null)
    {
        if(empty(self::$extraitArticlesBlogManagerPrepare))
        {
            if(!empty($categorie))
            {
                $requete ='AND blog_categories_messages_categ = :blog_categories_id';
            }
            else
            {
                $requete ='AND blog_categories_messages_categ <> :blog_categories_id';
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
            '.$requete.') AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE donnees_structure_etat = :donnees_structure_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
            '.$requete.'
            ORDER BY blog_messages_creation DESC,blog_categories_id');
        }
            return self::$extraitArticlesBlogManagerPrepare;
    }

    public function extraitArticlesBlogManager($categorie,$langue_pays_abrege)
    {
        $extraitArticlesBlogManagerPrepare=self::extraitArticlesBlogManagerPrepare();
        
        $attributes = array(
            'donnees_structure_etat'=>$this->etat,
            'blog_categories_etat'=>$this->etat,
            'pays_langues_abrege'=>$langue_pays_abrege,
            'blog_categories_id'=>$categorie
            );
        $extraitArticlesBlogManager = self::getDbInstance()->execute($extraitArticlesBlogManagerPrepare,$attributes);

        return $extraitArticlesBlogManager;
    }

    private function articlesBlogCommentairesManagerPrepare()
    {
        if(empty(self::$articlesBlogCommentairesManagerPrepare))
        {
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

    public function articlesBlogCommentairesManager($titre_url,$langue_pays_abrege)
    {
        $articlesBlogCommentairesManagerPrepare=self::articlesBlogCommentairesManagerPrepare();

        $attributes = array(
            'blog_messages_url'=>$titre_url,
            'pays_langues_abrege'=>$langue_pays_abrege,
            'blog_messages_commentaires_etat'=>$this->etat
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($articlesBlogCommentairesManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    private function articlesBlogManagerPrepare()
    {
        if(empty(self::$articlesBlogManagerPrepare))
        {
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
        if(empty(self::$articlesBlogAdminManagerPrepare))
        {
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
        $langue_pays_abrege = self::langueAbrege();
        $titre_url = self::getTitreUrl();

        $articlesBlogManagerPrepare=self::articlesBlogManagerPrepare();

        $attributes = array(
            'blog_messages_url'=>$titre_url,
            'pays_langues_abrege'=>$langue_pays_abrege
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($articlesBlogManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    public function articlesBlogAdminManager($langue_pays_abrege)
    {
        $articlesBlogAdminManagerPrepare=self::articlesBlogAdminManagerPrepare();

        $attributes = array(
            'pays_langues_abrege'=>$langue_pays_abrege,
            'blog_messages_commentaires_etat'=>$this->etat
            );
        $articlesBlogCommentairesManager = self::getDbInstance()->execute($articlesBlogAdminManagerPrepare,$attributes);

        return $articlesBlogCommentairesManager;
    }

    public function blogCount($blogCount)
    {
        $nb_total_mess = self::getDbInstance()->rowCount($blogCount);
        return $nb_total_mess;
    }
}