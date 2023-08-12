<?php
declare(strict_types=1);
namespace Plugins\website\publics\src\model\classes ;

use \Plugins\website\hybrid\src\model\classes\Pages ;
use \Plugins\website\publics\src\modelManager\interfaces\PagesManagerInterface ;
use \Plugins\website\publics\src\modelManager\classes\PagesPublicManager ;
use \Plugins\website\publics\src\model\interfaces\PagesInterface ;

class PagesPublic extends Pages implements PagesInterface
{
    protected $countryLanguageAbbreviated;

    public function __construct()
    {
        $this->countryLanguageAbbreviated=self::languageCountryAbbreviated();
    }
    private function pagesPublicManagerInterface(PagesManagerInterface $pagesPublicManager)
    {
        $this->pagesPublicManager=$pagesPublicManager;
        return $this->pagesPublicManager;
    }

    private function pagesPublicManager()
    {
        return self::pagesPublicManagerInterface(new PagesPublicManager);
    }

    private function setExtraitArticlesAccueil()
    {
        $blog=self::pagesPublicManager();
        return $blog->extraitArticlesAccueilManager();
    }

    private function setExtraitArticlesBlog()
    {
        $blog=self::pagesPublicManager();
        //$blog->setCategorie($this->category);
        return $blog->extraitArticlesBlogManager();
    }

    private function setArticlesBlogCommentaires()
    {
        $blog=self::pagesPublicManager();
        $blog->setTitreUrl($this->urlTitle);
        return $blog->articlesBlogCommentairesManager();
    }

    private function articlesPagesManager()
    {
        $blog=self::pagesPublicManager();
        return $blog->articlesPagesManager();
    }

    public function showHomePagesBlog()
    {
        $affichage_blog_menu=self::setExtraitArticlesAccueil();
        //$countryLangageAbbreviated=self::langueAbrege();

        $return = '';

        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $message_page_formate = parent::ajoutCode($affichage_blog_menu_d->pages_message);

            $return .= "<h2 class = 'titre2'>$affichage_blog_menu_d->pages_title</h2>";
            $return .= "<div class='texte'>$message_page_formate</div>";
        }
        return $return;
    }
    
    public function pages()
    {
        parent::valueBegin();
        $affichage_blog_menu=self::articlesPagesManager();
        //$countryLangageAbbreviated=self::langueAbrege();

        $return = '';

        foreach($affichage_blog_menu as $affichage_blog_menu_d)
        {
            $message_page_formate = parent::ajoutCode($affichage_blog_menu_d->pages_message);

            $return .= "<h2 class = 'titre2'>$affichage_blog_menu_d->pages_title</h2>";
            $return .= "<div class='texte'>$message_page_formate</div>";
        }
        return $return;
    }
}