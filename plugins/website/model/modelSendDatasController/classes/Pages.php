<?php

declare(strict_types=1);

namespace Plugins\website\model\modelSendDatasController\classes;

use Plugins\website\model\modelManager\interfaces\PagesManagerInterface;

class Pages implements \Plugins\website\model\modelSendDatasController\interfaces\PagesInterface
{
    private $ManagementBbCodeInterface;
    private $PagesManager;

    public function __construct(
            PagesManagerInterface $PagesManager,
            \Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface $ManagementBbCodeInterface
    )
    {
        $this->PagesManager = $PagesManager;
        $this->ManagementBbCodeInterface = $ManagementBbCodeInterface;
    }

    public function homePageDatas($countryLanguage)
    {
        $arrays = [];
        $homePageDatas = $this->PagesManager->homePageDatas($countryLanguage);
        foreach ($homePageDatas as $datas) {
            $array = [
                'title' => ucfirst($datas->pages_title),
                'message' => $this->ManagementBbCodeInterface->code($datas->pages_message),
            ];
            $arrays[] = $array;
        }
        return $arrays;
    }

    public function showHomePagesBlog()
    {
        return $affichage_blog_menu = self::setExtraitArticlesAccueil();
    }

    public function pages($url, $countryLanguageAbbreviated)
    {
        $arrays = [];
        $affichage_blog_menu = $this->PagesManager->articlesPagesManager($url, $countryLanguageAbbreviated);
        foreach ($affichage_blog_menu as $datas) {
            $array = [
                'title' => ucfirst($datas->pages_title),
                'message' => $this->ManagementBbCodeInterface->code($datas->pages_message),
            ];
            $arrays[] = $array;
        }
        return $arrays;
    }
}