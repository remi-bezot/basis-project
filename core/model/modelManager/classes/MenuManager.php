<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\MenuManagerInterface;
//use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;
use Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class MenuManager implements MenuManagerInterface
{
    private $DataBaseRequestsInterface;

    private $CountryLanguageInterface;
    private int $status = 1;
    private static $menuPrepare;
    private int $menuDisposition;

    public function __construct(
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $DataBaseRequestsInterface
            )
    {
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->DataBaseRequestsInterface = $DataBaseRequestsInterface;
    }

    public function setMenuDisposition($menuDisposition)
    {
        $this->menuDisposition = $menuDisposition;
    }

    private function menuPrepare()
    {
        if (empty(self::$menuPrepare)) {
            self::$menuPrepare = $this->DataBaseRequestsInterface->prepare('SELECT menu_id,menu_nom,menu_niveau,menu_pages,
            menu_groupe,menu_url,menu_rights,menu_plugins,
            pays_langues_abrege,(SELECT COUNT(*) FROM menu LEFT JOIN pays_langues ON pays_langues_id = menu_pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege AND menu_disposition = :menu_disposition AND menu_etat = :menu_etat) as count
            FROM menu
            LEFT JOIN pays_langues ON pays_langues_id = menu_pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege AND menu_disposition = :menu_disposition AND menu_etat = :menu_etat
            ORDER BY menu_groupe,menu_niveau,menu_ordre');
        }
        return self::$menuPrepare;
    }

    public function menuExecute()
    {
        //$countryLanguageAbbreviated = self::countryLanguageAbbreviated();

        $menuPrepare = $this->menuPrepare();
        $attributes = ['pays_langues_abrege' => $this->CountryLanguageInterface->countryLanguageAbbreviated(),
            'menu_disposition' => $this->menuDisposition,
            'menu_etat' => $this->status
            ];
        return $this->DataBaseRequestsInterface->execute($menuPrepare, $attributes);
    }
}