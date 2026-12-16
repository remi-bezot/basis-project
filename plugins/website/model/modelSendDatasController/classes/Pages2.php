<?php

declare(strict_types=1);

namespace Plugins\website\publics\src\model\classes;

use Core\hybrid\src\model\interfaces\ManagementBbCodeInterface;
use Core\hybrid\src\model\classes\ManagementBbCode;

class Pages2 implements \Plugins\website\publics\src\model\interfaces\PagesInterface
{
    private $PagesManager;
    private $ManagementBbCode;
    private static $GetGestionBbCode;
    
    public function __construct($PagesManager)
    {
        $this->PagesManager = $PagesManager;
    }

    private function setExtraitArticlesAccueil()
    {
        return $this->PagesManager->homePageDatas();
    }

    private function articlesPagesManager()
    {
        return $this->PagesManager->articlesPagesManager();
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