<?php

declare(strict_types=1);

namespace Plugins\website\controller\classes;

class PagesController implements \Plugins\website\controller\interfaces\PagesControllerInterface
{
    private $PagesInterface;
    private static $pagesTitle;
    private static $pagesMessage;

    public function __construct(\Plugins\website\model\modelSendDatasController\interfaces\PagesInterface $PagesInterface)
    {
        $this->PagesInterface = $PagesInterface;
    }

    public function showHomePagesPages()
    {
        foreach ($this->PagesInterface->showHomePagesBlog() as $affichage_blog_menu_d) {
            $pagesTitle = $affichage_blog_menu_d->pages_title;
            $pagesMessage = $affichage_blog_menu_d->pages_message;
        }
        return [$pagesTitle, $pagesMessage];
    }
    
    public function pagesTitleHome()
    {
        [$pagesTitle, $pagesMessage] = $this->showHomePagesPages();
        return $pagesTitle;
    }

    public function pagesMessageHome()
    {
        [$pagesTitle, $pagesMessage] = $this->showHomePagesPages();
        return $pagesMessage;
    }

    public function pages()
    {
        if (empty(self::$pagesTitle) && empty(self::$pagesMessage)) {
            foreach ($this->PagesInterface->pages() as $affichage_blog_menu_d) {
                self::$pagesTitle = $affichage_blog_menu_d->pages_title;
                self::$pagesMessage = $affichage_blog_menu_d->pages_message;
            }
        }
        return [self::$pagesTitle, self::$pagesMessage];
    }

    public function pagesTitle()
    {
        [$pagesTitle, $pagesMessage] = $this->pages();
        return $pagesTitle;
    }

    public function pagesMessage()
    {
        [$pagesTitle, $pagesMessage] = $this->pages();
        return $pagesMessage;
    }
}