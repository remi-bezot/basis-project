<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelManager\classes\PluginsManager;
use Core\model\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
use \Core\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class PluginsIncludeFilesManager extends PluginsManager implements PluginsIncludeFilesManagerInterface
{
    private $ManagementUrlTitle;
    private $Plugins;
    private $CountryLanguageInterface;
    private int $status = 1;
    public string $langue_pays_abrege = '';
    public int $affichage_multiple = 0;
    private static $plugins_elements_totaux;
    private static $plugins_elements_adapte;
    private $db;

    public function __construct(
            PluginsInterface $Plugins,
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $db
    )
    {
        $this->Plugins = $Plugins;
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->db = $db;
    }

    public function nbTtitle()
    {
        return $this->ManagementUrlTitle->nbTitle();
    }

    public function pluginsNumber()
    {
        return $this->Plugins->pluginsNumber();
    }

    private function allElementsManagerPrepare($allPlugins,$sitePart)
    {
        if (empty(self::$plugins_elements_totaux)) {
            self::$plugins_elements_totaux = $this->db->prepare('SELECT *
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_plugin IN (SELECT plugins_id FROM plugins WHERE plugins_type = 1 OR plugins_id IN ('.$allPlugins.'))
            AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site IN('.$sitePart.') AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC');
        }
        return self::$plugins_elements_totaux;
    }

    public function allElementsManager($sitePart, $structuralDivision, $extensionTypes,$allPlugins)
    {
        $attributes = array(
            'plugins_elements_decoupage_structurel' => $structuralDivision,
            'plugins_elements_types_extension' => $extensionTypes,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status,
        );
        $plugins_elements_totaux = $this->db->execute($this->allElementsManagerPrepare($allPlugins,$sitePart), $attributes);
        return $plugins_elements_totaux;
    }

    private function elementsPluginAdaptePrepare()
    {
        if (empty(self::$plugins_elements_adapte)) {
            self::$plugins_elements_adapte = $this->db->prepare('SELECT
                plugins_elements_id,plugins_elements_id,plugins_elements_chemin, plugins_elements_types_extension,
                plugins_elements_decoupage_structurel,plugins_elements_caracteristique,plugins_elements_sous_decoupage,
                plugins_elements_types_extension,plugins_elements_caracteristique,plugins_elements_ordre,
                plugins_elements_sous_decoupage,plugins_elements_load,plugins_elements_url
        FROM plugins_elements
        LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        WHERE plugins_elements_plugin IN (:plugins_elements_plugin) AND plugins_elements_site = :plugins_elements_site
        AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
        plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat
        AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege
        ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC');
        }
        return self::$plugins_elements_adapte;
    }

    public function elementsPluginsManager($sitePart, $structuralDivision, $extensionTypes,$countryLanguage)
    {
        $pluginId = null;
        $attributes = array(
            'plugins_elements_site' => $sitePart,
            'plugins_elements_decoupage_structurel' => $structuralDivision,
            'plugins_elements_types_extension' => $extensionTypes,
            'pays_langues_abrege' => $countryLanguage,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status,
            'plugins_elements_plugin' => $pluginId,
        );
        $plugins_elements = $this->db->execute($this->elementsPluginAdaptePrepare(), $attributes);
        unset($pluginId);
        return $plugins_elements;
    }
}