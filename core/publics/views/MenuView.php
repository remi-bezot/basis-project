<?php
declare(strict_types=1);
namespace Core\publics\views ;

use \Core\publics\src\modelManager\interfaces\MenuManagerInterface ;
use \Core\publics\src\modelManager\classes\MenuManager ;
use \Core\hybrid\src\model\interfaces\UserRightsInterface ;
use \Core\hybrid\src\model\classes\UserRights ;

class MenuView
{
    //public string $langue_pays_abrege;
    private $menuDisposition;
    private $countryLanguageAbbreviated;
    private $loggedUser;

    public function __construct()
    {
    }
    
    public function setMenuDisposition($menuDisposition)
    {
	$this->menuDisposition=$menuDisposition;
    }
    
    public function setLanguePaysAbrege($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }
    
    public function setLoggedUser($loggedUser)
    {
	$this->loggedUser=$loggedUser;
    }
    
    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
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
        return self::menuManagerAffectation()->menuExecute($this->countryLanguageAbbreviated,$this->menuDisposition);
    }
    
    private function userRights(UserRightsInterface $userRights)
    {
        $this->userRights=$userRights;
        return $this->userRights;
    }

    private function userRightsAffectation()
    {
        return self::userRights(new UserRights);
    }
    
    private function isUser()
    {
        return self::userRightsAffectation()->isUser($this->loggedUser);
    }
    
    private function isAdmin()
    {
        return self::userRightsAffectation()->isAdmin($this->loggedUser);
    }

    public function affichageMenu2()
    {
       $viewMenu = self::menuExecute();
       $i=0;
       $ii = 1;
       $menu = '';
       
       foreach($viewMenu as $datas)
       {
           if($datas->count != 0)
           {
               if($ii==1)
               {
                   $menuBegin = '<nav id = "menuTest"><ul>';
               }

                $menuName = ucwords($datas->menu_nom);
                //si niveau 1
                if($datas->menu_niveau == 1)
                {
                    if(!empty($tab2[$i-1]))
                    {
                        $menu .= '</ul></li>';
                    }
                    //si niveau 1 et contient sous menu
                    if($datas->menu_niveau == 1 && (empty($datas->menu_pages)))
                    {
                        $menu .= "<li class='toggleSubMenu'><span>$menuName</span>
                        <ul style='display:block;' class='subMenu'>";
                        $tab[$datas->menu_groupe] = 1;
                        $tab2[$i] = $datas->menu_id;
                    }
                    //si niveau 1 et pas de sous menu
                    elseif($datas->menu_niveau == 1 && (!empty($datas->menu_pages)))
                    {
                        $menu .= "<li class='toggleSubMenu5'><a href='$datas->pays_langues_abrege/$datas->menu_url'>$menuName</a></li>";
                    }
                    $i++;
                }
                //si niveau n'est pas 1
                else
                {
                    $menu .= "<li><a href='$datas->pays_langues_abrege/$datas->menu_url'>$menuName</a></li>";
                }

                if($datas->count == $ii && (!empty($tab[$datas->menu_groupe])))
                {
                    $menu .= '</ul></li>';
                }

               if($datas->count == $ii)
               {
                   $menuEnd = '</ul></nav>';
               }

                $ii++;
        }
       }
        $return = $menuBegin .= $menu .= $menuEnd;
        //unset($count);
        unset($ii);
        unset($tab);
        unset($tab2);
        unset($i);
        unset($menuName);
        return $return;
    }
    
    private function menuViewTrue ($menuRights)
    {
        if(($menuRights == 0) OR ($menuRights == 1 && self::isUser()==false) OR ($menuRights == 2 && self::isUser()) OR ($menuRights == 2 && self::isAdmin()) OR ($menuRights == 3 && self::isAdmin()))
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    
    public function affichageMenu($navDiv = "menuTest",$liClassSubMenu = "toggleSubMenu",$ulClassMenu = "subMenu",$liClassMenu = "toggleSubMenu5")
    {
       $viewMenu = self::menuExecute();
       $i=0;
       $ii = 1;
       $menu = '';
       $menuBegin='';
       $menuEnd='';
       //$return='';
       
       
       foreach($viewMenu as $datas)
       {
           if($datas->count != 0)
           {
               if($ii==1)
               {
                   $menuBegin = "<nav id = '$navDiv'><ul>";
               }

                $menuName = ucwords($datas->menu_nom);
                //si niveau 1
                if($datas->menu_niveau == 1)
                {
                    if(!empty($tab2[$i-1]))
                    {
                        $menu .= '</ul></li>';
                    }
                    //si niveau 1 et contient sous menu
                    if($datas->menu_niveau == 1 && (empty($datas->menu_pages)) && (empty($this->pluginId) OR $this->pluginId == $datas->menu_plugins))
                    {
                        if(self::menuViewTrue($datas->menu_rights) == true)
                        {
                        $menu .= "<li class='$liClassSubMenu'><span>$menuName</span>
                        <ul style='display:block;' class='$ulClassMenu'>";
                        $tab[$datas->menu_groupe] = 1;
                        $tab2[$i] = $datas->menu_id;
                        }
                    }
                    //si niveau 1 et pas de sous menu
                    elseif($datas->menu_niveau == 1 && (!empty($datas->menu_pages)) && (empty($this->pluginId) OR $this->pluginId == $datas->menu_plugins))
                    {
                        if(self::menuViewTrue($datas->menu_rights) == true)
                        {
                            $menu .= "<li class='$liClassMenu'><a href='$datas->pays_langues_abrege/$datas->menu_url'>$menuName</a></li>";
                        }
                    }
                    $i++;
                }
                //si niveau n'est pas 1
                else
                {
                    if(self::menuViewTrue($datas->menu_rights) == true && (empty($this->pluginId) OR $this->pluginId == $datas->menu_plugins))
                    {
                        $menu .= "<li><a href='$datas->pays_langues_abrege/$datas->menu_url'>$menuName</a></li>";
                    }
                }

                if($datas->count == $ii && (!empty($tab[$datas->menu_groupe])))
                {
                    $menu .= '</ul></li>';
                }

               if($datas->count == $ii)
               {
                   $menuEnd = '</ul></nav>';
               }

                $ii++;
        }
       }
        $return = $menuBegin .= $menu .= $menuEnd;

        unset($ii);
        unset($tab);
        unset($tab2);
        unset($i);
        unset($menuName);
        return $return;
    }
}