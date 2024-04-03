<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface;
use Core\model\modelManager\classes\PluginsManager;
use Core\model\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use \Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class PluginsIncludeFilesCssManager extends PluginsManager implements PluginsIncludeFilesCssManagerInterface
{
    private $db;

    private $ManagementUrlTitle;
    private $Plugins;
    private $CountryLanguageInterface;
    private int $status = 1;
    private int $plugin = 0;
    public int $sitePart;
    public int $typeExtension;
    private static $allElementsCssManagerPrepare;
    private static $pluginsElementsCssManager;

    public function __construct(
            ManagementUrlTitleInterface $ManagementUrlTitle,
            PluginsInterface $Plugins,
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $db
    )
    {
        $this->ManagementUrlTitle = $ManagementUrlTitle;
        $this->Plugins = $Plugins;
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->db = $db;
    }

    public function nbTitle()
    {
        return $this->ManagementUrlTitle->nbTitle();
    }

    public function pluginsId()
    {
        return $this->Plugins->pluginsId();
    }

    public function pluginsNumber()
    {
        return $this->Plugins->pluginsNumber();
    }

    private function allElementsCssManagerPrepare()
    {
        if (empty(self::$allElementsCssManagerPrepare)) {
            self::$allElementsCssManagerPrepare = $this->db->prepare('SELECT plugins_elements_css_id,plugins_elements_css_decoupage_structurel,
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
        $cssTotalElementsPlugins = $this->db->execute($allElementsCssManagerPrepare, $attributes);
        return $cssTotalElementsPlugins;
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

    private function hasNoPluginId()
    {
        if ($this->nbTitle() == 0) {
            return true;
        } else {
            return false;
        }
    }

    private function constructUnderQuery()
    {
        if ($this->hasNoPluginId() === true) {
            return 'OR plugins_elements_css_caracteristique = 1';
        } else {
            return 'AND plugins_elements_css_caracteristique <> 1';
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
            return 'plugins_elements_css_plugin IN (' . $pluginId . ') AND';
        } else {
            return 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
        }
    }

    private function requestPluginId($structuralDivision)
    {
        $pluginId = $this->pluginsId();
        $numberTitle = $this->nbTitle();
        if ($numberTitle == 1 && $structuralDivision == 15) {
            $pluginId = self::getPluginDefault();
        }
        return $pluginId;
    }

    public function elementsPluginsCssPrepareManager($structuralDivision)
    {
        if (empty(self::$pluginsElementsCssManager)) {
            $pluginId = $this->requestPluginId($structuralDivision);
            $queryVariable = $this->constructRequestWithNumberPlugins($pluginId);
            $underQuery = $this->constructUnderQuery();
            self::$pluginsElementsCssManager = $this->db->prepare('SELECT plugins_elements_css_id,plugins_elements_css_chemin,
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
        $attributes['plugins_elements_css_site'] = $sitePart;
        $attributes['plugins_elements_css_decoupage_structurel'] = $structuralCutting;
        $attributes['plugins_elements_css_types_extension'] = $typeExtension;
        $attributes['pays_langues_abrege'] = $this->CountryLanguageInterface->countryLanguageAbbreviated();
        $attributes['plugins_elements_css_etat'] = $this->status;
        $attributes['plugins_etat'] = $this->status;
        if ($this->hasLessTwoPlugins() === true) {
            $attributes['plugins_elements_css_plugin'] = $this->pluginsId();
        }
        $pluginsElements = $this->db->execute($this->elementsPluginsCssPrepareManager($sitePart, $structuralCutting, $typeExtension), $attributes);
        return $pluginsElements;
    }
}