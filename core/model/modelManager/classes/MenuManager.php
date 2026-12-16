<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\MenuManagerInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class MenuManager implements MenuManagerInterface
{
    private $DataBaseRequestsInterface;
    private int $status = 1;
    private static $menuPrepare;

    public function __construct(
            DataBaseRequestsInterface $DataBaseRequestsInterface
    )
    {
        $this->DataBaseRequestsInterface = $DataBaseRequestsInterface;
    }

    private function menuPrepare()
    {
        //add groupPage and slug with structural_datas add it in menu db
        if (empty(self::$menuPrepare)) {
            self::$menuPrepare = $this->DataBaseRequestsInterface->prepare('SELECT DISTINCT menu_id,menu_nom,menu_niveau,menu_pages,
            menu_groupe,menu_url,menu_rights,menu_plugins,
            slug_name,
            slug_group_name,
            pays_langues_abrege,(SELECT COUNT(*) FROM menu LEFT JOIN pays_langues ON pays_langues_id = menu_pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege AND menu_disposition = :menu_disposition AND menu_etat = :menu_etat) as count
            FROM menu
            LEFT JOIN pays_langues ON pays_langues_id = menu_pays_langues
            LEFT JOIN structural_datas ON structural_datas_id = menu_pages
            LEFT JOIN slugs ON slug_id = structural_datas_slug
            LEFT JOIN slugs_groups ON slug_group = structural_datas_slug_group
            WHERE pays_langues_abrege = :pays_langues_abrege AND menu_disposition = :menu_disposition AND menu_etat = :menu_etat
            GROUP BY menu_id
            ORDER BY menu_groupe,menu_niveau,menu_ordre');
        }
        return self::$menuPrepare;
    }

    public function menuExecute($menuDisposition, $countryLanguage)
    {
        $menuPrepare = $this->menuPrepare();
        $attributes = [
            'pays_langues_abrege' => $countryLanguage,
            'menu_disposition' => $menuDisposition,
            'menu_etat' => $this->status
        ];
        return $this->DataBaseRequestsInterface->execute($menuPrepare, $attributes);
    }
}