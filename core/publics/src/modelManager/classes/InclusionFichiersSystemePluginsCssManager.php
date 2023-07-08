<?php
declare(strict_types=1);
namespace Core\publics\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Core\hybrid\src\model\interfaces\GestionUrlTitreInterface ;
use \Core\hybrid\src\model\classes\GestionUrlTitre ;
use \Core\hybrid\src\modelManager\classes\PluginsManager ;
use Core\publics\src\modelManager\interfaces\InclusionFichiersSystemePluginsCssManagerInterface ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class InclusionFichiersSystemePluginsCssManager extends PluginsManager implements InclusionFichiersSystemePluginsCssManagerInterface
{
    use DataBaseRequestsPDOTrait,CountryLanguageTrait;

    private int $status = 1;
    private int $plugin = 0;
    public int $sitePart;
    public int $typeExtension;
    //public string $langageCountryAbbreviated = '';

    private static $cssTotalElementsPlugins;
    private static $pluginsElementsCssManager;

    public function __construct()
    {
    }

    private function setTitleUrlManagement(GestionUrlTitreInterface $titleUrlManagement)
    {
        $this->titleUrlManagement=$titleUrlManagement;
        return $this->titleUrlManagement;
    }

    protected function getTitleUrlManagement()
    {
        return self::setTitleUrlManagement(new GestionUrlTitre);
    }

    public function getNbTitre()
    {
        return self::getTitleUrlManagement()->nbTitre();
    }

    private function elementsTotauxPrepareCssManager()
    {
        if(empty(self::$cssTotalElementsPlugins))
        {
	    self::$cssTotalElementsPlugins = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_decoupage_structurel,
            plugins_elements_css_sous_decoupage,plugins_elements_css_chemin,plugins_elements_css_caracteristique,
            plugins_elements_css_types_extension,plugins_elements_css_ordre,plugins_elements_css_plugin,
            plugins_id,plugins_type,
            media_nom,
            css_taille_variable
            FROM plugins_elements_css
            LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            LEFT JOIN media ON plugins_elements_css_media = media_id
            LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
            WHERE plugins_elements_css_plugin IN (SELECT plugins_id
            FROM plugins_elements_css LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            WHERE plugins_type = 1 OR plugins_defaut = 1)
            AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel
            AND plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_types_extension = :plugins_elements_css_types_extension
            AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$cssTotalElementsPlugins;
    }

    public function elementsTotauxCssManager($sitePart,$structuralCutting,$typeExtension)
    {
        $cssTotalElementsPlugins_prepare = self::elementsTotauxPrepareCssManager($sitePart,$structuralCutting,$typeExtension);
        
        $attributes = array(
            'plugins_elements_css_decoupage_structurel'=>$structuralCutting,
            'plugins_elements_css_site'=>$sitePart,
            'plugins_elements_css_types_extension'=>$typeExtension,
            'plugins_elements_css_etat'=>$this->status,
            'plugins_etat'=>$this->status
            );

        $cssTotalElementsPlugins=self::getDbInstance()->execute($cssTotalElementsPlugins_prepare,$attributes);

        return $cssTotalElementsPlugins;
    }

    public function elementsPluginsCssPrepareManager($structuralCutting)
    {
        if(empty(self::$pluginsElementsCssManager))
        {
            $numberTitle=self::getNbTitre();
            [$nbTotalPlugins,$pluginId] = self::verificationPluginsManager();

            if($numberTitle == 0 && $structuralCutting==15)
            {
                $pluginId=self::getPluginDefault();
            }
            if($nbTotalPlugins == 1)
            {
                $queryVariable = 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
            }
            elseif($nbTotalPlugins >1)
            {
                $queryVariable = 'plugins_elements_css_plugin IN ('.$pluginId.') AND';
            }
            else
            {
                $queryVariable = 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
            }
            if($numberTitle == 0)
            {
                $underQuery = 'OR plugins_elements_css_caracteristique = 1';
            }
            else
            {
                $underQuery = 'AND plugins_elements_css_caracteristique <> 1';  
            }

        self::$pluginsElementsCssManager = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_chemin,
        plugins_elements_css_types_extension,plugins_elements_css_decoupage_structurel,plugins_elements_css_caracteristique,
        plugins_elements_css_sous_decoupage,plugins_elements_css_types_extension,plugins_elements_css_ordre,media_nom,
        css_taille_variable,plugins_elements_css_plugin
        FROM plugins_elements_css
        LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_css_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        LEFT JOIN media ON plugins_elements_css_media = media_id
        LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
        WHERE '.$queryVariable.' plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel AND
        plugins_elements_css_types_extension = :plugins_elements_css_types_extension AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege '.$underQuery.' ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }

        return self::$pluginsElementsCssManager;
    }

    public function elementsPluginsCssManager($sitePart,$structuralCutting,$typeExtension)
    {
        $pluginsElementsCssPrepareManager = self::elementsPluginsCssPrepareManager($sitePart,$structuralCutting,$typeExtension);
        [$nbTotalPlugins,$pluginId] = self::verificationPluginsManager();
        $this->countryLanguageAbbreviated=self::languageCountryAbbreviated();

        $attributes['plugins_elements_css_site'] = $sitePart;
        $attributes['plugins_elements_css_decoupage_structurel'] = $structuralCutting;
        $attributes['plugins_elements_css_types_extension'] = $typeExtension;
        $attributes['pays_langues_abrege'] = $this->countryLanguageAbbreviated;
        $attributes['plugins_elements_css_etat'] = $this->status;
        $attributes['plugins_etat'] = $this->status;

        unset($sitePart);
        unset($structuralCutting);
        unset($typeExtension);

        if($nbTotalPlugins == 1 OR $nbTotalPlugins == 0 OR (!empty($this->plugin)))
        {
            $attributes['plugins_elements_css_plugin'] = $pluginId;
        }

        unset($nbTotalPlugins);
        unset($pluginId);
        $pluginsElements=self::getDbInstance()->execute($pluginsElementsCssPrepareManager,$attributes);

        return $pluginsElements;
    }
}