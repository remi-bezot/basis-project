<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\model\modelManager\interfaces\MenuManagerInterface;
use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;

class MenuManager implements MenuManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private int $status = 1;
    private static $menuPrepare;
    private int $menuDisposition;
    private static $i = 0;
    private $attributes;

    public function __construct()
    {
        $menu = new \Core\model\modelManager\settersValues\MenuManagerInterfaceSettersValue();

        //$this->setMenuDisposition($menu->returnArray());
        $this->attributes = $menu->returnArray();
    }
    
    public function hydrate(array $donnees) {
  foreach ($donnees as $key => $value) {
    // On récupère le nom du setter correspondant à l'attribut
    $method = 'set'.ucfirst($key);
        
    // Si le setter correspondant existe.
    if (method_exists($this, $method)) {
      // On appelle le setter
      $this->$method($value);
    }
  }
}
    
    private function metod($string)
    {
        $t = new \ReflectionClass($this);
        print_r($t->getMethod($string));
        return get_class_methods($this);
    }
    
    private function method()
    {
        $string = 'setMenuDisposition';
        return $this->metod($string);
        foreach($this->metod() as $data)
        {
            if(!empty($this->attributes[$data]))
            {
            //echo $data;
                return $this->attributes[$data];
            }
            else
            {
                return "error";
            }
        }
    }

    public function __destruct()
    {
        self::$i++;
    }

    public function setMenuDisposition() :int
    {
        $tt = new \ReflectionClass($this);
        var_dump($tt->getMethod());
        return $this->method()[self::$i];
        
        //return $this->attributes['setMenuDisposition'][self::$i];
    }
    
    public function setMenuDisposition2()
    {
        return $this->method()[self::$i];
    }

    private function menuPrepare()
    {
        if (empty(self::$menuPrepare)) {
            self::$menuPrepare = self::getDbInstance()->prepare('SELECT menu_id,menu_nom,menu_niveau,menu_pages,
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
        $this->setMenuDisposition2();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();

        $menuPrepare = $this->menuPrepare();
        $attributes = array(
            'pays_langues_abrege' => $countryLanguageAbbreviated,
            'menu_disposition' => $this->setMenuDisposition(),
            'menu_etat' => $this->status
        );
        return $this->execute($menuPrepare, $attributes);
    }
}