<?php

namespace Core\model\modelFormate\classes;

class MenuFormate implements \Core\model\modelFormate\interfaces\MenuFormateInterface
{
    private $MenuManagerInterface;

    public function __construct(
            \Core\model\modelManager\interfaces\MenuManagerInterface $MenuManagerInterface
    )
    {
        $this->MenuManagerInterface = $MenuManagerInterface;
    }
    
    private function menuNameFirstCharacterCapitalized($text): string
    {
        if (is_string($text)) {
            return ucfirst($text);
        } else {
            return "";
        }
    }

    private function checkMenuLevel($menuLevel)
    {
        if ($menuLevel > 0) {
            return $menuLevel;
        }
    }

    public function menuDatas($menuDisposition, $countryLanguage)
    {
        $MenuManagerInterface = $this->MenuManagerInterface->menuExecute($menuDisposition, $countryLanguage);
        if($MenuManagerInterface !== null)
        {
        foreach($MenuManagerInterface as $datas)
        {
            //menuLink review link to add groupPage and slug to create url
            $array[] = [
                'menuName' =>$this->menuNameFirstCharacterCapitalized($datas->menu_nom),
                'menuPlugin' => $datas->menu_plugins,
                'menuLevel' => $this->checkMenuLevel($datas->menu_niveau),
                'menuPages' => $datas->menu_pages,
                'count' => $datas->count,
                'menuGroup' => $datas->menu_groupe,
                'menuRights' => $datas->menu_rights,
                'menuCountryLanguage' => $datas->pays_langues_abrege,
                'menuLink' => "$datas->pays_langues_abrege/$datas->slug_name"
            ];
        }
        
        return $array;
        }
    }
}