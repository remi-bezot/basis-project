<?php
declare(strict_types=1);
namespace Core\publics\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Core\publics\src\modelManager\interfaces\MenuManagerInterface ;
use \Plugins\multiLanguage\hybrid\src\model\interfaces\LangueSelectionneeInterface ;
use \Plugins\multiLanguage\hybrid\src\model\classes\LangueSelectionnee ;

class MenuManager implements MenuManagerInterface
{
    use DataBaseRequestsPDOTrait;

    private int $status = 1;
    private static $menuPrepare;

    private function langageCountryInterface(LangueSelectionneeInterface $langageCountry)
    {
        $this->langageCountry=$langageCountry;
        //return $this->langueSelectionnee;
    }

    protected function langageCountry()
    {
        return self::langageCountryInterface(new LangueSelectionnee);
    }

    private function menuPrepare()
    {
        if(empty(self::$menuPrepare))
        {
            self::$menuPrepare = self::getDbInstance()->prepare('SELECT menu_id,menu_nom,menu_niveau,menu_pages,
            menu_groupe,menu_url,menu_rights,menu_plugins,
            pays_langues_abrege,(SELECT COUNT(*) FROM menu LEFT JOIN pays_langues ON pays_langues_id = menu_pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege AND menu_disposition = :menu_disposition AND menu_etat = :menu_etat) as count
            FROM menu
            LEFT JOIN pays_langues ON pays_langues_id = menu_pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege AND menu_disposition = :menu_disposition AND menu_etat = :menu_etat
            ORDER BY menu_groupe,menu_parent,menu_ordre');
        }
        return self::$menuPrepare;
    }

    public function menuExecute($langageCountryAbbreviated,$menuDisposition)
    {
        $menuPrepare = self::menuPrepare();

        $attributes = array(
            'pays_langues_abrege'=>$langageCountryAbbreviated,
            'menu_disposition'=>$menuDisposition,
            'menu_etat'=>$this->status
            );
        $menuExecute = self::getDbInstance()->execute($menuPrepare,$attributes);

        return $menuExecute;
    }
}