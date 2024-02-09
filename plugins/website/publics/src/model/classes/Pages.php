<?php

declare(strict_types=1);

namespace Plugins\website\publics\src\model\classes;

use Core\hybrid\src\model\interfaces\ManagementBbCodeInterface;
use Core\hybrid\src\model\classes\ManagementBbCode;

class Pages implements \Plugins\website\publics\src\model\interfaces\PagesInterface
{
    private $PagesManager;
    private $ManagementBbCode;
    private static $GetGestionBbCode;

    private function pagesManagerInterface(\Plugins\website\publics\src\modelManager\interfaces\PagesManagerInterface $PagesManager)
    {
        $this->PagesManager = $PagesManager;
        return $this->PagesManager;
    }

    private function pagesManagerAssignment()
    {
        return self::pagesManagerInterface(new \Plugins\website\publics\src\modelManager\classes\PagesManager);
    }

    private function setExtraitArticlesAccueil()
    {
        $blog = self::pagesManagerAssignment();
        return $blog->extraitArticlesAccueilManager();
    }

    private function articlesPagesManager()
    {
        $blog = self::pagesManagerAssignment();
        return $blog->articlesPagesManager();
    }

    public function managementBbCodeInterface(ManagementBbCodeInterface $ManagementBbCode)
    {
        $this->ManagementBbCode = $ManagementBbCode;
        return $this->ManagementBbCode;
    }

    public function managementBbCodeAssignment()
    {
        if (empty(self::$GetGestionBbCode)) {
            self::$GetGestionBbCode = $this->managementBbCodeInterface(new ManagementBbCode);
        }
        return self::$GetGestionBbCode;
    }

    protected function bbcode($texte)
    {
        return $this->managementBbCodeAssignment()->code($texte);
    }

    public function showHomePagesBlog()
    {
        $affichage_blog_menu = self::setExtraitArticlesAccueil();
        $return = '';
        foreach ($affichage_blog_menu as $affichage_blog_menu_d) {
            $message_page_formate = self::bbcode($affichage_blog_menu_d->pages_message);
            $return .= "<h2 class = 'titre2'>$affichage_blog_menu_d->pages_title</h2>";
            $return .= "<div class='texte'>$message_page_formate</div>";
        }
        unset($message_page_formate);
        return $return;
    }

    public function pages()
    {
        $affichage_blog_menu = self::articlesPagesManager();
        $return = '';
        foreach ($affichage_blog_menu as $affichage_blog_menu_d) {
            $message_page_formate = self::bbcode($affichage_blog_menu_d->pages_message);
            $return .= "<h2 class = 'titre2'>$affichage_blog_menu_d->pages_title</h2>";
            $return .= "<div class='texte'>$message_page_formate</div>";
        }
        unset($message_page_formate);
        return $return;
    }
}