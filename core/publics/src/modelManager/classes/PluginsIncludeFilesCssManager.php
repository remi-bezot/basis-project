<?php

declare(strict_types=1);

namespace Core\publics\src\modelManager\classes;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;
use \Core\hybrid\src\model\interfaces\ManagementUrlTitleInterface;
use \Core\hybrid\src\model\classes\ManagementUrlTitle;
use \Core\hybrid\src\modelManager\classes\PluginsManager;
use Core\publics\src\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait;

class PluginsIncludeFilesCssManager extends PluginsManager implements PluginsIncludeFilesCssManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private $ManagementUrlTitle;
    private int $status = 1;
    private int $plugin = 0;
    public int $sitePart;
    public int $typeExtension;
    private static $allElementsCssManagerPrepare;
    private static $pluginsElementsCssManager;

    public function __construct()
    {
        
    }

    private function managementUrlTitle(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        $this->ManagementUrlTitle = $ManagementUrlTitle;
        return $this->ManagementUrlTitle;
    }

    protected function managementUrlTitleAssignment()
    {
        return self::managementUrlTitle(new ManagementUrlTitle);
    }

    public function nbTitle()
    {
        return self::managementUrlTitleAssignment()->nbTitle();
    }

    private function allElementsCssManagerPrepare()
    {
        if (empty(self::$allElementsCssManagerPrepare)) {
            self::$allElementsCssManagerPrepare = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_decoupage_structurel,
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
        return self::$allElementsCssManagerPrepare;
    }

    public function allElementsCssManager($sitePart, $structuralCutting, $typeExtension)
    {
        $allElementsCssManagerPrepare = self::allElementsCssManagerPrepare($sitePart, $structuralCutting, $typeExtension);
        $attributes = array(
            'plugins_elements_css_decoupage_structurel' => $structuralCutting,
            'plugins_elements_css_site' => $sitePart,
            'plugins_elements_css_types_extension' => $typeExtension,
            'plugins_elements_css_etat' => $this->status,
            'plugins_etat' => $this->status
        );
        $cssTotalElementsPlugins = self::execute($allElementsCssManagerPrepare, $attributes);
        return $cssTotalElementsPlugins;
    }

    public function elementsPluginsCssPrepareManager($structuralCutting)
    {
        if (empty(self::$pluginsElementsCssManager)) {
            $numberTitle = self::nbTitle();
            [$nbTotalPlugins, $pluginId] = self::checkPluginsManager();
            if ($numberTitle == 0 && $structuralCutting == 15) {
                $pluginId = self::getPluginDefault();
            }
            if ($nbTotalPlugins == 1) {
                $queryVariable = 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
            } elseif ($nbTotalPlugins > 1) {
                $queryVariable = 'plugins_elements_css_plugin IN (' . $pluginId . ') AND';
            } else {
                $queryVariable = 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
            }
            if ($numberTitle == 0) {
                $underQuery = 'OR plugins_elements_css_caracteristique = 1';
            } else {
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
        WHERE ' . $queryVariable . ' plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel AND
        plugins_elements_css_types_extension = :plugins_elements_css_types_extension AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege ' . $underQuery . ' ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$pluginsElementsCssManager;
    }

    public function elementsCssManagerAdapted($sitePart, $structuralCutting, $typeExtension)
    {
        $pluginsElementsCssPrepareManager = self::elementsPluginsCssPrepareManager($sitePart, $structuralCutting, $typeExtension);
        [$nbTotalPlugins, $pluginId] = self::checkPluginsManager();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $attributes['plugins_elements_css_site'] = $sitePart;
        $attributes['plugins_elements_css_decoupage_structurel'] = $structuralCutting;
        $attributes['plugins_elements_css_types_extension'] = $typeExtension;
        $attributes['pays_langues_abrege'] = $countryLanguageAbbreviated;
        $attributes['plugins_elements_css_etat'] = $this->status;
        $attributes['plugins_etat'] = $this->status;
        unset($sitePart);
        unset($structuralCutting);
        unset($typeExtension);
        if ($nbTotalPlugins == 1 OR $nbTotalPlugins == 0 OR (!empty($this->plugin))) {
            $attributes['plugins_elements_css_plugin'] = $pluginId;
        }
        unset($nbTotalPlugins);
        unset($pluginId);
        $pluginsElements = self::execute($pluginsElementsCssPrepareManager, $attributes);
        return $pluginsElements;
    }
}