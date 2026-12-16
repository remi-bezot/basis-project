<?php

declare(strict_types=1);

namespace Core\privates\src\modelManager\classes;

use \Core\privates\src\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
//use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;

class PluginsIncludeFilesCssManager implements PluginsIncludeFilesCssManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    private int $status = 1;
    public int $types_sous_extension = 0;
    public int $sitePart;
    public int $types_extension;
    public string $countryLanguageAbbreviated = '';
    public int $affichage_multiple = 0;
    private static $plugins_elements_totaux_css;
    private static $plugins_elements_css_manager;

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        if (!is_string($countryLanguageAbbreviated)) {
            $countryLanguageAbbreviated = '';
        }
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    private function elementsTotauxPrepareCssAdminManager($sitePart)
    {
        if (empty(self::$plugins_elements_totaux_css)) {
            self::$plugins_elements_totaux_css = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,
            plugins_elements_css_decoupage_structurel,plugins_elements_css_site,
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
            AND plugins_elements_css_site IN(' . $sitePart . ') AND plugins_elements_css_types_extension = :plugins_elements_css_types_extension
            AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat AND plugins_type = :plugins_type
            ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$plugins_elements_totaux_css;
    }

    public function elementsTotauxCssAdminManager($sitePart, $decoupage_structurel, $types_extension)
    {
        $sitePart = $sitePart .= ",3";
        $plugins_elements_totaux_css_prepare = self::elementsTotauxPrepareCssAdminManager($sitePart);
        $attributes = array(
            'plugins_elements_css_decoupage_structurel' => $decoupage_structurel,
            'plugins_elements_css_types_extension' => $types_extension,
            'plugins_elements_css_etat' => $this->status,
            'plugins_etat' => $this->status,
            'plugins_type' => $this->status
        );

        $plugins_elements_totaux_css = self::execute($plugins_elements_totaux_css_prepare, $attributes);

        return $plugins_elements_totaux_css;
    }

    public function elementsPluginsAdminCssPrepareManager($sitePart)
    {
        if (empty(self::$plugins_elements_css_manager)) {
            self::$plugins_elements_css_manager = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,
            plugins_elements_css_chemin,plugins_elements_css_site,
            plugins_elements_css_types_extension,plugins_elements_css_decoupage_structurel,plugins_elements_css_caracteristique,
            plugins_elements_css_sous_decoupage,plugins_elements_css_types_extension,plugins_elements_css_ordre,media_nom,
            css_taille_variable,plugins_elements_css_plugin
            FROM plugins_elements_css
            LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_css_plugin
            LEFT JOIN media ON plugins_elements_css_media = media_id
            LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
            WHERE plugins_elements_css_site IN (' . $sitePart . ') AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel AND
            plugins_elements_css_types_extension = :plugins_elements_css_types_extension AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
            AND plugins_id = :plugins_id ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$plugins_elements_css_manager;
    }

    public function elementsPluginAdminCssManager($sitePart, $decoupage_structurel, $types_extension, $pluginsId)
    {
        $plugins_elements_css_prepare_manager = self::elementsPluginsAdminCssPrepareManager($sitePart);
        $attributes = array
                    (
                    'plugins_elements_css_decoupage_structurel' => $decoupage_structurel,
                    'plugins_elements_css_types_extension' => $types_extension,
                    'plugins_elements_css_etat' => $this->status,
                    'plugins_etat' => $this->status,
                    'plugins_id' => $pluginsId
        );

        $plugins_elements = self::execute($plugins_elements_css_prepare_manager, $attributes);

        return $plugins_elements;
    }
}