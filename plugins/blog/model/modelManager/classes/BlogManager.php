<?php

declare(strict_types=1);

namespace Plugins\blog\model\modelManager\classes;

use Plugins\blog\model\modelManager\interfaces\BlogManagerInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class BlogManager implements BlogManagerInterface
{
    private $db;
    private int $front = 1;
    private static $extraitArticlesAccueilManagerPrepare;
    private static $articlesBlogCommentairesManagerPrepare;
    private static $homeManagerPrepare;
    static $homeCategoryManagerPrepare = "";

    public function __construct(
            DataBaseRequestsInterface $db
    )
    {
        $this->db = $db;
    }

    private function extraitArticlesAccueilManagerPrepare()
    {
        if (empty(self::$extraitArticlesAccueilManagerPrepare)) {
            self::$extraitArticlesAccueilManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,
                blog_messages_page_title,blog_messages_message,blog_messages_id,blog_messages_creation,
                blog_messages_mise_jour,
            blog_categories_id,blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            pays_langues_abrege,
            (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat = 2) as nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_mise_avant = :blog_messages_mise_avant AND pays_langues_abrege = :pays_langues_abrege
            AND donnees_structure_etat = 2');
        }
        return self::$extraitArticlesAccueilManagerPrepare;
    }

    /* HomePageController index */
    public function extraitArticlesAccueilManager($countryLanguage)
    {
        $extraitArticlesAccueilManagerPrepare = $this->extraitArticlesAccueilManagerPrepare();
        $attributes = array(
            'blog_messages_mise_avant' => $this->front,
            'pays_langues_abrege' => $countryLanguage
        );
        $affichageExtraitArticlesAccueilManager = $this->db->execute($extraitArticlesAccueilManagerPrepare, $attributes);
        return $affichageExtraitArticlesAccueilManager;
    }

    private function homeManagerPrepare()
    {
        if (empty(self::$homeManagerPrepare)) {
            self::$homeManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,
                blog_messages_page_title,blog_messages_message,blog_messages_id,blog_messages_creation,
                blog_messages_mise_jour,
            blog_categories_id,blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            pays_langues_abrege,
            (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat = 2) as nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat = 2
            ORDER BY blog_messages_id');
        }
        return self::$homeManagerPrepare;
    }

    /* BlogController index */
    public function homeManager($countryLanguage)
    {
        $homeManagerPrepare = $this->homeManagerPrepare();
        $attributes = array(
            'pays_langues_abrege' => $countryLanguage
        );
        $homeManager = $this->db->execute($homeManagerPrepare, $attributes);
        return $homeManager;
    }

    private function homeCategoryManagerPrepare()
    {
        if (empty(self::$homeCategoryManagerPrepare)) {
            self::$homeCategoryManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,
                blog_messages_page_title,blog_messages_message,blog_messages_id,blog_messages_creation,
                blog_messages_mise_jour,
            blog_categories_id,blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            pays_langues_abrege,
            (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat = 2 AND blog_messages_id IN (SELECT blog_categories_messages_mess FROM blog_categories_messages WHERE blog_categories_messages_categ = :blog_categories_messages_categ)) as nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat = 2
            AND blog_messages_id IN (SELECT blog_categories_messages_mess FROM blog_categories_messages WHERE blog_categories_messages_categ = :blog_categories_messages_categ)
            ORDER BY blog_messages_id');
        }
        return self::$homeCategoryManagerPrepare;
    }

    /* BlogController index */
    public function homeCategoryManager($countryLanguage, $categoryId)
    {
        $homeCategoryManagerPrepare = $this->homeCategoryManagerPrepare();
        $attributes = array(
            'pays_langues_abrege' => $countryLanguage,
            'blog_categories_messages_categ' => $categoryId
        );
        $homeManager = $this->db->execute($homeCategoryManagerPrepare, $attributes);
        return $homeManager;
    }

    private function articlesBlogCommentairesManagerPrepare()
    {
        if (empty(self::$articlesBlogCommentairesManagerPrepare)) {
            self::$articlesBlogCommentairesManagerPrepare = $this->db->prepare('SELECT
                donnees_structure_url,
                blog_messages_page_title,blog_messages_message,blog_messages_id,blog_messages_creation,
                blog_messages_mise_jour,
            blog_categories_id,blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ,
            pays_langues_abrege,
            (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_etat = 2) as nb_ct
            FROM blog_categories_messages
            LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
            LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
            LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
            LEFT JOIN donnees_structure ON donnees_structure_id = blog_messages_donnees_structure
            WHERE blog_messages_url = :blog_messages_url AND pays_langues_abrege = :pays_langues_abrege
            ORDER BY blog_messages_id');
        }
        return self::$articlesBlogCommentairesManagerPrepare;
    }

    /* BlogController.php showPage */
    public function articlesBlogCommentairesManager($countryLanguage, $urlTitle)
    {
        $articlesBlogCommentairesManagerPrepare = $this->articlesBlogCommentairesManagerPrepare();

        $attributes = array(
            'blog_messages_url' => $urlTitle,
            'pays_langues_abrege' => $countryLanguage
        );
        unset($urlTitle);
        unset($countryLanguage);
        $articlesBlogCommentairesManager = $this->db->execute($articlesBlogCommentairesManagerPrepare, $attributes);
        return $articlesBlogCommentairesManager;
    }
}