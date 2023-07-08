<?php
declare(strict_types=1);

namespace Core\privates\src\modelManager\classes ;

use \Core\privates\src\modelManager\interfaces\InclusionFichiersSystemPluginsAdminCssManagerInterface ;
use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;

class InclusionFichiersSystemePluginsCssAdminManager implements InclusionFichiersSystemPluginsAdminCssManagerInterface
{
    use DataBaseRequestsPDOTrait;

    private int $etat = 1;
    public int $types_sous_extension = 0;
    public int $partie_site;
    public int $types_extension;
    public string $countryLangageAbbreviated = '';
    public int $affichage_multiple = 0;

    private static $plugins_elements_totaux_css;
    private static $plugins_elements_css_manager;
    
    public function setLanguePaysAbrege($countryLangageAbbreviated)
    {
        if(!is_string($countryLangageAbbreviated))
        {
            $countryLangageAbbreviated = '';
        }
        $this->countryLangageAbbreviated=$countryLangageAbbreviated;
    }

    private function elementsTotauxPrepareCssAdminManager()
    {
        if(empty(self::$plugins_elements_totaux_css))
        {
	        self::$plugins_elements_totaux_css = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_decoupage_structurel,
            plugins_elements_css_sous_decoupage,plugins_elements_css_chemin,plugins_elements_css_caracteristique,
            plugins_elements_css_types_extension,plugins_elements_css_ordre,plugins_id,plugins_type,
            media_nom,css_taille_variable,plugins_elements_css_plugin
            FROM plugins_elements_css
            LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            LEFT JOIN media ON plugins_elements_css_media = media_id
            LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
            WHERE plugins_elements_css_plugin IN (SELECT plugins_id
            FROM plugins_elements_css LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            WHERE plugins_type = 1)
            AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel
            AND plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_types_extension = :plugins_elements_css_types_extension
            AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat AND plugins_type = :plugins_type
            ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$plugins_elements_totaux_css;
    }

    public function elementsTotauxCssAdminManager($partie_site,$decoupage_structurel,$types_extension)
    {
        $plugins_elements_totaux_css_prepare = self::elementsTotauxPrepareCssAdminManager($partie_site,$decoupage_structurel,$types_extension);

        $attributes = array(
            'plugins_elements_css_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_css_site'=>$partie_site,
            'plugins_elements_css_types_extension'=>$types_extension,
            'plugins_elements_css_etat'=>$this->etat,
            'plugins_etat'=>$this->etat,
            'plugins_type'=>$this->etat
            );

        $plugins_elements_totaux_css=self::getDbInstance()->execute($plugins_elements_totaux_css_prepare,$attributes);

        return $plugins_elements_totaux_css;
    }

    public function elementsPluginsAdminCssPrepareManager($decoupage_structurel,$partie_site,$types_extension)
    {
        if(empty(self::$plugins_elements_css_manager))
        {
            self::$plugins_elements_css_manager = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_chemin,
            plugins_elements_css_types_extension,plugins_elements_css_decoupage_structurel,plugins_elements_css_caracteristique,
            plugins_elements_css_sous_decoupage,plugins_elements_css_types_extension,plugins_elements_css_ordre,media_nom,
            css_taille_variable,plugins_elements_css_plugin
            FROM plugins_elements_css
            LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_css_plugin
            LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
            LEFT JOIN media ON plugins_elements_css_media = media_id
            LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
            WHERE plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel AND
            plugins_elements_css_types_extension = :plugins_elements_css_types_extension AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
            AND pays_langues_abrege = :pays_langues_abrege AND plugins_id = :plugins_id ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$plugins_elements_css_manager;
    }

    public function elementsPluginAdminCssManager($partie_site,$decoupage_structurel,$types_extension,$plugins_id)
    {
        $plugins_elements_css_prepare_manager = self::elementsPluginsAdminCssPrepareManager($partie_site,$decoupage_structurel,$types_extension);

            $attributes =
            array
            (
            'plugins_elements_css_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_css_site'=>$partie_site,
            'plugins_elements_css_types_extension'=>$types_extension,
            'pays_langues_abrege'=>$this->countryLangageAbbreviated,
            'plugins_elements_css_etat'=>$this->etat,
            'plugins_etat'=>$this->etat,
            'plugins_id'=>$plugins_id
            );

        $plugins_elements=self::getDbInstance()->execute($plugins_elements_css_prepare_manager,$attributes);

        return $plugins_elements;
    }
}