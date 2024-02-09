<?php

declare(strict_types=1);

namespace Core\publics\src\modelManager\classes;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\hybrid\src\model\interfaces\PluginsInterface;
use Core\hybrid\src\model\classes\Plugins;
use Core\hybrid\src\modelManager\classes\PluginsManager;
use Core\hybrid\src\model\interfaces\ManagementUrlTitleInterface;
use Core\hybrid\src\model\classes\ManagementUrlTitle;
use Core\publics\src\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait;

class PluginsIncludeFilesManager extends PluginsManager implements PluginsIncludeFilesManagerInterface
{
    use DataBaseRequestsPDOTrait;
    use CountryLanguageTrait;

    private $ManagementUrlTitle;
    private $Plugins;
    private int $status = 1;
    private int $types_sous_extension = 0;
    private int $plugin = 0;
    public string $langue_pays_abrege = '';
    public int $affichage_multiple = 0;
    private static $plugins_elements_totaux;
    private static $plugins_elements_adapte;

    private function managementUrlTitle(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        $this->ManagementUrlTitle = $ManagementUrlTitle;
        return $this->ManagementUrlTitle;
    }

    protected function managementUrlTitleAssignment()
    {
        return self::managementUrlTitle(new ManagementUrlTitle);
    }

    public function nbTtitle()
    {
        return self::managementUrlTitleAssignment()->nbTitle();
    }

    public function plugins(PluginsInterface $Plugins)
    {
        $this->Plugins = $Plugins;
        return $this->Plugins;
    }

    public function pluginsAssignment()
    {
        return self::plugins(new Plugins);
    }

    public function pluginsId()
    {
        return self::pluginsAssignment()->pluginsId();
    }

    public function pluginsNumber()
    {
        return self::pluginsAssignment()->pluginsNumber();
    }

    private function elementsTotauxPrepare()
    {
        if (empty(self::$plugins_elements_totaux)) {
            self::$plugins_elements_totaux = self::getDbInstance()->prepare('SELECT 
                plugins_elements_id,plugins_elements_decoupage_structurel,plugins_elements_sous_decoupage,
                plugins_elements_chemin,plugins_elements_caracteristique,plugins_elements_types_extension,plugins_elements_ordre,
                plugins_elements_sous_decoupage,plugins_elements_load,plugins_elements_url,
                plugins_id,plugins_type
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_plugin IN (SELECT plugins_id
            FROM plugins_elements LEFT JOIN plugins ON plugins_elements_plugin = plugins_id WHERE plugins_type = 1
            OR plugins_elements_caracteristique = 1)
            AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site = :plugins_elements_site AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC');
        }
        return self::$plugins_elements_totaux;
    }

    public function allElementsManager($sitePart, $structuralDivision, $extensionTypes)
    {
        $plugins_elements_totaux_prepare = self::elementsTotauxPrepare();
        $attributes = array(
            'plugins_elements_decoupage_structurel' => $structuralDivision,
            'plugins_elements_site' => $sitePart,
            'plugins_elements_types_extension' => $extensionTypes,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status
        );
        $plugins_elements_totaux = self::execute($plugins_elements_totaux_prepare, $attributes);
        unset($structuralDivision);
        unset($sitePart);
        unset($extensionTypes);
        return $plugins_elements_totaux;
    }

    private function elementsPluginAdaptePrepare($structuralDivision)
    {
        if (empty(self::$plugins_elements_adapte)) {
            $pluginId = self::pluginsId();
            $numberTitle = self::nbTtitle();
            if ($numberTitle == 1 && $structuralDivision == 15 && $this->types_sous_extension == 1) {
                $pluginId = self::getPluginDefault();
            }
            $nb_total_plugins = self::pluginsNumber();
            if ($nb_total_plugins == 1) {
                $variable_requete = 'plugins_elements_plugin = :plugins_elements_plugin AND';
            } elseif ($nb_total_plugins > 1) {
                $variable_requete = 'plugins_elements_plugin IN (' . $pluginId . ') AND';
            } else {
                $variable_requete = 'plugins_elements_plugin = :plugins_elements_plugin AND';
            }
            self::$plugins_elements_adapte = self::getDbInstance()->prepare('SELECT
                plugins_elements_id,plugins_elements_id,plugins_elements_chemin, plugins_elements_types_extension,
                plugins_elements_decoupage_structurel,plugins_elements_caracteristique,plugins_elements_sous_decoupage,
                plugins_elements_types_extension,plugins_elements_caracteristique,plugins_elements_ordre,
                plugins_elements_sous_decoupage,plugins_elements_load,plugins_elements_url
        FROM plugins_elements
        LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        WHERE ' . $variable_requete . ' plugins_elements_site = :plugins_elements_site AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
        plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC');
        }
        return self::$plugins_elements_adapte;
    }

    public function elementsPluginsManager($sitePart, $structuralDivision, $extensionTypes)
    {
        $plugins_elements_prepare_manager = self::elementsPluginAdaptePrepare($structuralDivision);
        $pluginId = self::pluginsId();
        $nb_total_plugins = self::pluginsNumber();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $attributes['plugins_elements_site'] = $sitePart;
        $attributes['plugins_elements_decoupage_structurel'] = $structuralDivision;
        $attributes['plugins_elements_types_extension'] = $extensionTypes;
        $attributes['pays_langues_abrege'] = $countryLanguageAbbreviated;
        $attributes['plugins_elements_etat'] = $this->status;
        $attributes['plugins_etat'] = $this->status;
        if ($nb_total_plugins == 1 OR $nb_total_plugins == 0 OR (!empty($this->plugin))) {
            $attributes['plugins_elements_plugin'] = $pluginId;
        }
        $plugins_elements = self::execute($plugins_elements_prepare_manager, $attributes);
        unset($pluginId);
        return $plugins_elements;
    }
}