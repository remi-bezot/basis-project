<?php
declare(strict_types=1);

class Menu
{
    //public string $langue_pays_abrege;
    public int $menu_disposition;
    private int $etat = 1;
    private static $affichage_menu;

    public function __construct()
    {
    }
    
    

    public function affichageMenu2($langue_pays_abrege)
    {
        $count = $affichage_menu->rowCount();
        if($count != 0)
        {
            $i=0;
            $ii = 1;
            echo'<nav id = "menuTest"><ul>';
            while($affichage_menu_d = $affichage_menu->fetch(PDO::FETCH_ASSOC))
            {
                $menu_nom = ucwords($affichage_menu_d['menu_nom']);
                if($affichage_menu_d['menu_niveau'] == 1)
                {
                    if(!empty($tab2[$i-1]))
                    {
                        echo'</ul></li>';
                    }
                    if($affichage_menu_d['menu_niveau'] == 1 && (empty($affichage_menu_d['menu_pages'])))
                    {
                        echo"<li class='toggleSubMenu'><span>$menu_nom</span>
                        <ul style='display:block;' class='subMenu'>";
                        $tab[$affichage_menu_d['menu_groupe']] = 1;
                        $tab2[$i] = $affichage_menu_d['menu_id'];
                    }
                    elseif($affichage_menu_d['menu_niveau'] == 1 && (!empty($affichage_menu_d['menu_pages'])))
                    {
                        echo"<li class='toggleSubMenu5'><a href='$affichage_menu_d[pays_langues_abrege]/$affichage_menu_d[menu_url]'>$menu_nom</a></li>";
                    }
                    $i++;
                }
                else
                {
                    echo"<li><a href='$affichage_menu_d[pays_langues_abrege]/$affichage_menu_d[menu_url]'>$menu_nom</a></li>";
                }
                if($count == $ii && (!empty($tab[$affichage_menu_d['menu_groupe']])))
                {
                    echo'</ul></li>';
                }
                $ii++;
            }
                echo'</ul></nav>';
        }
        unset($count);
        unset($ii);
        unset($tab);
        unset($tab2);
        unset($i);
        unset($menu_nom);
    }
}