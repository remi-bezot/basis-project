<?php

declare(strict_types=1);

namespace Plugins\website\model\modelSendDatasController\classes;

use Plugins\website\model\modelManager\interfaces\PagesManagerInterface;

class Pages implements \Plugins\website\model\modelSendDatasController\interfaces\PagesInterface
{
    private $PagesManager;

    public function __construct(PagesManagerInterface $PagesManager)
    {
        $this->PagesManager = $PagesManager;
    }

    private function setExtraitArticlesAccueil()
    {
        return $this->PagesManager->extraitArticlesAccueilManager();
    }

    private function articlesPagesManager()
    {
        return $this->PagesManager->articlesPagesManager();
    }

    public function showHomePagesBlog()
    {
        return $affichage_blog_menu = self::setExtraitArticlesAccueil();
    }

    public function pages()
    {
        return $affichage_blog_menu = self::articlesPagesManager();
    }
}