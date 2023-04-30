<?php
declare(strict_types=1);

class MenuViewEmail
{
    public function __construct()
    {
    }

    public function setMenu($menu)
    {
        $this->menu=$menu;
    }
    
    public function emailStatic()
    {
        $menuShow = "<ul>";

        foreach($this->menu as $menu)
        {
            $menuShow .= "<li>$menu</li>";
        }
        $menuShow .= "</ul>";
        
        return $menuShow;
    }
    
    public function emailFolders()
    {
        $menuShow = "<ul>";

        foreach($this->menu as $menu)
        {
            $menuShow .= "<li>$menu</li>";
        }
        $menuShow .= "</ul>";
        
        return $menuShow;
    }
}