<?php
declare(strict_types=1);

class MenuManager implements MenuManagerInterface
{
    private int $status = 1;
    private static $menuPrepare;

    public function __construct()
    {
    }

    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }

    private function menuPrepare()
    {
        if(empty(self::$menuPrepare))
        {
            //$db = PDO2::getInstance();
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