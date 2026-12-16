<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelSendDatasController\traits\ManagementArrayTrait;
use Core\model\modelSendDatasController\interfaces\PluginsIncludesFilesInterface;

class PluginsIncludeFiles implements PluginsIncludesFilesInterface
{
    use ManagementArrayTrait;

    private $PluginsIncludeFilesManagerInterface;
    private $PluginsInterface;
    private $ManagementUrlTitleInterface;
    protected $sitePart;
    protected int $structuralDivision = 1;
    protected int $typesExtension;
    private $finalValueArray = [];
    private $typesExtensionArray = [];
    private $loadArray = NULL;
    private $urlTitle;
    private $pluginsId;

    public function __construct(
            PluginsIncludeFilesManagerInterface $PluginsIncludeFilesManagerInterface,
            PluginsInterface $PluginsInterface
    )
    {
        $this->PluginsIncludeFilesManagerInterface = $PluginsIncludeFilesManagerInterface;
        $this->PluginsInterface = $PluginsInterface;
    }

    private function pluginsId()
    {
        $this->pluginsId = $this->PluginsInterface->pluginsId();
    }

    private function urlTitle()
    {
        $this->urlTitle = $this->ManagementUrlTitleInterface->urlTitle();
    }

    private function allElementsManager($sitePart, $tstructuralDivision, $typesExtension,$allPluginsId)
    {
        return $this->PluginsIncludeFilesManagerInterface->allElementsManager($sitePart, $tstructuralDivision, $typesExtension,$allPluginsId);
    }

    private function elementsAdapted($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage)
    {
        return $this->PluginsIncludeFilesManagerInterface->elementsPluginsManager($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage);
    }

    private function hasIncludes($pluginsElementsUrl, $url)
    {
        if (($pluginsElementsUrl != '' && $pluginsElementsUrl == $url) OR ($pluginsElementsUrl == '')) {
            return true;
        }
        return false;
    }

    private function isEverytime($pluginsType)
    {
        if ($pluginsType == 1) {
            return true;
        }
        return false;
    }

    private function isElementHomePage($pluginsElementsCaracteristique)
    {
        if ($pluginsElementsCaracteristique == 1) {
            return true;
        }
        return false;
    }

    private function pluginsAllElements($sitePart, $tstructuralDivision, $typesExtension,$allPluginsId)
    {
        $this->urlTitle();
        $pluginId = $this->pluginsId();

        if (is_array($pluginId)) {
            $explodePlugin = explode(',', $pluginId);
            unset($pluginId);
            foreach ($this->allElementsManager($sitePart, $tstructuralDivision, $typesExtension,$allPluginsId) as $totalElementsPluginsDatas) {
                if (in_array($totalElementsPluginsDatas->plugins_id, $explodePlugin) OR $this->isElementHomePage($totalElementsPluginsDatas->plugins_elements_caracteristique) === true OR $this->isEverytime($totalElementsPluginsDatas->plugins_type) === true) {
                    if ($this->hasIncludes($totalElementsPluginsDatas->plugins_elements_url, $this->urlTitle) === true) {
                        $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                        $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                        $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                    }
                }
            }
            unset($explodePlugin);
            if (empty($pluginsTotalElementsFiles)) {
                $pluginsTotalElementsFiles = null;
            }
            return $pluginsTotalElementsFiles;
        }
    }

    private function pluginsElementsAdapted($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage)
    {
        $this->urlTitle();
        foreach ($this->elementsAdapted($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage) as $plugins_elements_d) {
            if ($this->hasIncludes($plugins_elements_d->plugins_elements_url, $this->urlTitle) === true) {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
        }
        if (empty($pluginsTotalElementsFiles)) {
            $pluginsTotalElementsFiles = null;
        }
        return $pluginsTotalElementsFiles;
    }

    private function pluginsElementsSpecifics($arrayIncludes, $plugins_elements_totaux_fichiers)
    {
        foreach ($arrayIncludes as $arrayIncludes2) {
            if (!empty($order[$this->decoupage_structurel][2][$arrayIncludes2[2]])) {
                $order[$this->decoupage_structurel][2][$arrayIncludes2[2]] = $order[$this->decoupage_structurel][2][$arrayIncludes2[2]] + 1;
            } elseif (!empty($plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][2][$arrayIncludes2[2]])) {
                $order[$this->decoupage_structurel][2][$arrayIncludes2[2]] = max($plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][2][$arrayIncludes2[2]]) + 1;
            } else {
                $order[$this->decoupage_structurel][2][$arrayIncludes2[2]] = 1;
            }
            //lien
            $plugins_elements_totaux_fichiers[0][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]] = $arrayIncludes2[1];
            //type extension
            $plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]] = $arrayIncludes2[0];

            //plugin
            $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]] = $arrayIncludes2[2];

            //sous decoupage
            //$pluginsSpecificsFiles2[3][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]]=$arrayIncludes2[0];
            //ordre
            $plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]] = $order[$this->decoupage_structurel][2][$arrayIncludes2[2]];
        }
        if (!empty($plugins_elements_totaux_fichiers)) {
            return $plugins_elements_totaux_fichiers;
        }
    }

    private function elementsPluginFusionDb($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId)
    {
        if (is_string($allPluginsId)) {
            $explodePlugin = explode(',', $allPluginsId);
            $allElementsManager = $this->PluginsIncludeFilesManagerInterface->allElementsManager($sitePart, $tstructuralDivision, $typesExtension,$allPluginsId);
            if ($allElementsManager !== null) {
                foreach ($allElementsManager as $totalElementsPluginsDatas) {
                    if (in_array($totalElementsPluginsDatas->plugins_id, $explodePlugin) OR $this->isElementHomePage($totalElementsPluginsDatas->plugins_elements_caracteristique) === true OR $this->isEverytime($totalElementsPluginsDatas->plugins_type) === true) {
                        if ($this->hasIncludes($totalElementsPluginsDatas->plugins_elements_url, $this->urlTitle) === true) {
                            $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                            $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                            $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                        }
                    }
                }
            }
            unset($explodePlugin, $totalElementsPluginsDatas);
        }

        $elementsAdapted = $this->elementsAdapted($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage);
        if ($elementsAdapted !== null) {
            foreach ($elementsAdapted as $plugins_elements_d) {
                if ($this->hasIncludes($plugins_elements_d->plugins_elements_url, $this->urlTitle) === true) {
                    $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
                }
            }
        }
        unset($plugins_elements_d);

        if (empty($pluginsTotalElementsFiles)) {
            $pluginsTotalElementsFiles = null;
        }

        return $pluginsTotalElementsFiles;
    }

    private function elementsPluginFusion($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId, $arrayIncludes = false)
    {
        $plugins_elements_totaux_fichiers = $this->elementsPluginFusionDb($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId);
        if (is_array($arrayIncludes)) {
            return $this->pluginsElementsSpecifics($arrayIncludes, $plugins_elements_totaux_fichiers);
        } else {
            return $plugins_elements_totaux_fichiers;
        }
    }

    private function elementsPluginTrie($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId)
    {
        return self::arraySort($this->elementsPluginFusion($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId));
    }

    public function elementsPlugin($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId)
    {
        $pluginsTotalElementsFiles = $this->elementsPluginTrie($sitePart, $tstructuralDivision, $typesExtension,$countryLanguage,$allPluginsId);
        if (!empty($pluginsTotalElementsFiles[0][$tstructuralDivision])) {
            foreach ($pluginsTotalElementsFiles[0][$tstructuralDivision] as $key => $value) {
                foreach ($value as $key2 => $value2) {
                    if ($pluginsTotalElementsFiles[1][$tstructuralDivision][$key][$key2] == 2 && $typesExtension == 2) {
                        $this->finalValueArray[] = $value2;
                        $this->typesExtensionArray[] = $typesExtension;
                        $this->loadArray[] = $pluginsTotalElementsFiles[2][$tstructuralDivision][$key][$key2];
                    } elseif ($pluginsTotalElementsFiles[1][$tstructuralDivision][$key][$key2] == 3 && $typesExtension == 3) {
                        $this->finalValueArray[] = $value2;
                        $this->typesExtensionArray[] = $typesExtension;
                    }
                }
            }

            unset($pluginsTotalElementsFiles, $value2, $key, $key2, $value);
        }

        return [$this->finalValueArray, $this->typesExtensionArray, $this->loadArray];
    }
}