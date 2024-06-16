<?php
declare(strict_types=1);
namespace Plugins\blog\model\modelManager\classes ;

//use Core\model\modelManager\traits\DataBaseRequestsPDOTrait ;
use Plugins\blog\model\modelManager\interfaces\BlogManagerInterface ;
use Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class BlogManager implements BlogManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    protected $countryLanguageAbbreviated;
    protected $urlTitle;
    public int $menu_disposition;
    private int $etatStructuralDatas = 2;
    private int $status = 1;
    private int $mise_avant = 1;
    private static $extraitArticlesAccueilManagerPrepare;
    private static $extraitArticlesBlogManagerPrepare;
    private static $articlesBlogCommentairesManagerPrepare;
    private static $articlesBlogManagerPrepare;
    private $db;
    private $CountryLanguageInterface;
    
    public function __construct(
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $db
            )
    {
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->db = $db;
    }
    
    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }
/* 
    private function countryLanguageAbbreviated()
    {
        $this->countryLanguageAbbreviated = $this->CountryLanguageInterface->countryLanguageAbbreviated();
    }
*/
    private function extraitArticlesAccueilManagerPrepare()
    {
        if (empty(self::$extraitArticlesAccueilManagerPrepare)) {
            self::$extraitArticlesAccueilManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,
                blog_messages_page_title,blog_messages_message,blog_messages_id,blog_messages_creation,
                blog_messages_mise_jour,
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

    public function extraitArticlesAccueilManager($countryLanguage)
    {
        //$this->countryLanguageAbbreviated();
        $extraitArticlesAccueilManagerPrepare = $this->extraitArticlesAccueilManagerPrepare();

        $attributes = array(
            'blog_messages_mise_avant' => $this->mise_avant,
            'pays_langues_abrege' => $countryLanguage
        );
        $affichageExtraitArticlesAccueilManager = $this->db->execute($extraitArticlesAccueilManagerPrepare, $attributes);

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

            self::$extraitArticlesBlogManagerPrepare = $this->db->prepare('SELECT
            donnees_structure_url,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,blog_messages_page_title,blog_messages_message,
            blog_categories_niveau, blog_categories_nom,
            (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_etat = :donnees_structure_etat AND pays_langues_abrege = :pays_langues_abrege
            ' . $requete . ') AS nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_etat = :donnees_structure_etat AND pays_langues_abrege = :pays_langues_abrege
            ' . $requete . '
            ORDER BY blog_messages_creation DESC,blog_categories_id
            ');
        }
        return self::$extraitArticlesBlogManagerPrepare;
    }

    public function extraitArticlesBlogManager($categorie = null)
    {
        $this->countryLanguageAbbreviated();
        if ($categorie == null) {
            $categorie = 0;
        }
        $extraitArticlesBlogManagerPrepare = $this->extraitArticlesBlogManagerPrepare();

        $attributes = array(
            'donnees_structure_etat' => $this->etatStructuralDatas,
            'blog_categories_etat' => $this->status,
            'pays_langues_abrege' => $this->countryLanguageAbbreviated,
            'blog_categories_id' => $categorie
        );

        $extraitArticlesBlogManager = $this->db->execute($extraitArticlesBlogManagerPrepare, $attributes);

        return $extraitArticlesBlogManager;
    }

    private function articlesBlogCommentairesManagerPrepare()
    {
        if (empty(self::$articlesBlogCommentairesManagerPrepare)) {
            self::$articlesBlogCommentairesManagerPrepare = $$this->db->prepare('SELECT
                donnees_structure_titre_meta,donnees_structure_description_meta,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,blog_messages_page_title,
                blog_messages_message,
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

    public function articlesBlogCommentairesManager()
    {
        $this->countryLanguageAbbreviated();
        $articlesBlogCommentairesManagerPrepare = $this->articlesBlogCommentairesManagerPrepare();

        $attributes = array(
            'blog_messages_url' => $this->urlTitle,
            'pays_langues_abrege' => $this->countryLanguageAbbreviated,
            'blog_messages_commentaires_etat' => $this->status
        );

        $articlesBlogCommentairesManager = $this->db->execute($articlesBlogCommentairesManagerPrepare, $attributes);

        return $articlesBlogCommentairesManager;
    }

    private function articlesBlogManagerPrepare()
    {
        if (empty(self::$articlesBlogManagerPrepare)) {
            self::$articlesBlogManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_description_meta,
                blog_messages_id,blog_messages_creation,blog_messages_mise_jour,blog_messages_page_title,blog_messages_message,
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

    public function articlesBlogManager()
    {
        $this->countryLanguageAbbreviated();
        $articlesBlogManagerPrepare = $this->articlesBlogManagerPrepare();

        $attributes = array(
            'blog_messages_url' => $this->urlTitle,
            'pays_langues_abrege' => $this->countryLanguageAbbreviated
        );
        $articlesBlogCommentairesManager = $this->db->execute($articlesBlogManagerPrepare, $attributes);

        return $articlesBlogCommentairesManager;
    }
}