<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

use \Core\publics\src\modelManager\interfaces\MenuManagerInterface ;
use \Core\publics\src\modelManager\classes\MenuManager ;
use \Core\publics\src\model\interfaces\MenuInterface ;

class Menu implements MenuInterface
{
    //public string $langue_pays_abrege;
    public $menuDisposition;

    public function __construct()
    {
    }
    
    public function setMenuDisposition($menuDisposition)
    {
	$this->menuDisposition=$menuDisposition;
    }
    
    private function menuManager(MenuManagerInterface $menuManager)
    {
        $this->menuManager=$menuManager;
        return $this->menuManager;
    }

    private function menuManagerAffectation()
    {
        return self::menuManager(new MenuManager);
    }
    
    private function menuExecute()
    {
        $menuManagerAffectation=self::menuManagerAffectation();
        $menuManagerAffectation->setMenuDisposition($this->menuDisposition);
        return $menuManagerAffectation->menuExecute();
    }
    
    public function menuDatas()
    {
        return self::menuExecute();
    }
}