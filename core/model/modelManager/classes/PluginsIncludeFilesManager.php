<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelSendDatasController\classes\Plugins;
use Core\model\modelManager\classes\PluginsManager;
use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;
use Core\model\modelSendDatasController\classes\ManagementUrlTitle;
use Core\model\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
use Plugins\multiLanguage\model\modelSendDatasController\traits\CountryLanguageTrait;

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

    /*
      public function __construct(ManagementUrlTitleInterface $ManagementUrlTitle, PluginsInterface $Plugins)
      {
      $this->ManagementUrlTitle = $ManagementUrlTitle;
      $this->Plugins = $Plugins;
      }
     */
    private function managementUrlTitle(ManagementUrlTitleInterface $ManagementUrlTitle)
    {
        return $this->ManagementUrlTitle = $ManagementUrlTitle;
    }

    protected function managementUrlTitleAssignment()
    {
        return $this->managementUrlTitle(new ManagementUrlTitle);
    }

    public function nbTtitle()
    {
        return $this->managementUrlTitleAssignment()->nbTitle();
    }

    public function plugins(PluginsInterface $Plugins)
    {
        return $this->Plugins = $Plugins;
    }

    public function pluginsAssignment()
    {
        return $this->plugins(new Plugins);
    }

    public function pluginsId()
    {
        return $this->pluginsAssignment()->pluginsId();
    }

    public function pluginsNumber()
    {
        return $this->pluginsAssignment()->pluginsNumber();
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
        $attributes = array(
            'plugins_elements_decoupage_structurel' => $structuralDivision,
            'plugins_elements_site' => $sitePart,
            'plugins_elements_types_extension' => $extensionTypes,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status
        );
        $plugins_elements_totaux = self::execute($this->elementsTotauxPrepare(), $attributes);
        unset($structuralDivision);
        unset($sitePart);
        unset($extensionTypes);
        return $plugins_elements_totaux;
    }

    private function requestPluginId($structuralDivision)
    {
        $pluginId = $this->pluginsId();
        $numberTitle = $this->nbTtitle();
        if ($numberTitle == 1 && $structuralDivision == 15 && $this->types_sous_extension == 1) {
            $pluginId = self::getPluginDefault();
        }
        return $pluginId;
    }

    private function isMoreThanOnePlugins()
    {
        $nb_total_plugins = $this->pluginsNumber();
        if ($nb_total_plugins > 1) {
            return true;
        } else {
            return false;
        }
    }

    private function hasLessTwoPlugins()
    {
        $nb_total_plugins = $this->pluginsNumber();
        if ($nb_total_plugins == 1 OR $nb_total_plugins == 0 OR (!empty($this->plugin))) {
            return true;
        } else {
            return false;
        }
    }

    private function constructRequestWithNumberPlugins($pluginId)
    {
        if ($this->isMoreThanOnePlugins() === true) {
            return 'plugins_elements_plugin IN (' . $pluginId . ') AND';
        } else {
            return 'plugins_elements_plugin = :plugins_elements_plugin AND';
        }
    }

    private function elementsPluginAdaptePrepare($structuralDivision)
    {
        if (empty(self::$plugins_elements_adapte)) {
            $pluginId = $this->requestPluginId($structuralDivision);
            $variable_requete = $this->constructRequestWithNumberPlugins($pluginId);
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
        $pluginId = self::pluginsId();
        $countryLanguageAbbreviated = self::countryLanguageAbbreviated();
        $attributes['plugins_elements_site'] = $sitePart;
        $attributes['plugins_elements_decoupage_structurel'] = $structuralDivision;
        $attributes['plugins_elements_types_extension'] = $extensionTypes;
        $attributes['pays_langues_abrege'] = $countryLanguageAbbreviated;
        $attributes['plugins_elements_etat'] = $this->status;
        $attributes['plugins_etat'] = $this->status;
        if ($this->hasLessTwoPlugins() === true) {
            $attributes['plugins_elements_plugin'] = $pluginId;
        }
        $plugins_elements = self::execute($this->elementsPluginAdaptePrepare($structuralDivision), $attributes);
        unset($pluginId);
        return $plugins_elements;
    }
}