<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
use Core\model\modelManager\classes\PluginsIncludeFilesManager;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelSendDatasController\classes\Plugins;
use Core\model\modelSendDatasController\traits\ManagementArrayTrait;

class PluginsIncludeFiles
{
    use ManagementArrayTrait;

    private $PluginsIncludeFilesManager;
    private $Plugins;
    protected $sitePart;
    protected int $structuralDivision;
    protected int $typesExtension;
    private string $url;
    private $multipleShow;
    private $finalValueArray = [];
    private $typesExtensionArray = [];
    private $loadArray = NULL;
  /*  
    public function __construct(PluginsIncludeFilesManagerInterface $PluginsIncludeFilesManager)
    {
        $this->PluginsIncludeFilesManager = $PluginsIncludeFilesManager;
    }
*/
    public function setUrl($url)
    {
        $this->url = $url;
    }

    public function setSitePart($sitePart)
    {
        $this->sitePart = $sitePart . ',3';
    }

    public function setStructuralDivision($structuralDivision)
    {
        $this->structuralDivision = $structuralDivision;
    }

    public function setTypesExtension($typesExtension)
    {
        $this->typesExtension = $typesExtension;
    }

    public function setMultipleShow($multipleShow)
    {
        $this->multipleShow = $multipleShow;
    }

    public function pluginsIncludeFilesManagerInterface(PluginsIncludeFilesManagerInterface $PluginsIncludeFilesManager)
    {
        return $this->PluginsIncludeFilesManager = $PluginsIncludeFilesManager;
    }

    public function pluginsIncludeFilesManagerAssignment()
    {
        return self::pluginsIncludeFilesManagerInterface(new PluginsIncludeFilesManager);
    }

    public function pluginsInterface(PluginsInterface $Plugins)
    {
        return $this->Plugins = $Plugins;
    }

    public function pluginsAssignment()
    {
        return $this->pluginsInterface(new Plugins);
    }

    public function pluginsId()
    {
        return $this->pluginsAssignment()->pluginsId();
    }

    private function allElementsManager()
    {
        return $this->pluginsIncludeFilesManagerAssignment()->allElementsManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function elementsAdapted()
    {
        return $this->pluginsIncludeFilesManagerAssignment()->elementsPluginsManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    public function pluginsAllElements()
    {
        $pluginId = $this->PluginsId();
        $explodePlugin = explode(',', $pluginId);
        unset($pluginId);
        foreach ($this->allElementsManager() as $totalElementsPluginsDatas) {
            if (in_array($totalElementsPluginsDatas->plugins_id, $explodePlugin) OR $totalElementsPluginsDatas->plugins_elements_caracteristique == 1 OR $totalElementsPluginsDatas->plugins_type == 1) {
                if ($totalElementsPluginsDatas->plugins_elements_decoupage_structurel != '' && $totalElementsPluginsDatas->plugins_elements_decoupage_structurel == $this->url) {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                } elseif ($totalElementsPluginsDatas->plugins_elements_decoupage_structurel == '') {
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

    public function pluginsElementsAdapted()
    {
        foreach ($this->elementsAdapted() as $plugins_elements_d) {
            if ($plugins_elements_d->plugins_elements_decoupage_structurel != '' && $plugins_elements_d->plugins_elements_decoupage_structurel == $this->url) {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            } elseif ($plugins_elements_d->plugins_elements_decoupage_structurel == '') {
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

    private function elementsPluginFusionDb()
    {
        $pluginId = self::pluginsId();
        $explodePlugin = explode(',', $pluginId);
        unset($pluginId);
        foreach ($this->allElementsManager() as $totalElementsPluginsDatas) {
            if (in_array($totalElementsPluginsDatas->plugins_id, $explodePlugin) OR $totalElementsPluginsDatas->plugins_elements_caracteristique == 1 OR $totalElementsPluginsDatas->plugins_type == 1) {
                if ($totalElementsPluginsDatas->plugins_elements_url != '' && $totalElementsPluginsDatas->plugins_elements_url == $this->url) {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                } elseif ($totalElementsPluginsDatas->plugins_elements_url == '') {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                }
            }
        }
        unset($explodePlugin, $totalElementsPluginsDatas);
        foreach ($this->elementsAdapted() as $plugins_elements_d) {
            if ($plugins_elements_d->plugins_elements_url != '' && $plugins_elements_d->plugins_elements_url == $this->url) {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            } elseif ($plugins_elements_d->plugins_elements_url == '') {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
        }

        unset($plugins_elements_d);

        if (empty($pluginsTotalElementsFiles)) {
            $pluginsTotalElementsFiles = null;
        }

        return $pluginsTotalElementsFiles;
    }

    private function elementsPluginFusion($arrayIncludes = false)
    {
        $plugins_elements_totaux_fichiers = $this->elementsPluginFusionDb();
        if (is_array($arrayIncludes)) {
            return $this->pluginsElementsSpecifics($arrayIncludes, $plugins_elements_totaux_fichiers);
        } else {
            return $plugins_elements_totaux_fichiers;
        }
    }

    private function elementsPluginTrie()
    {
        return self::arraySort($this->elementsPluginFusion());
    }

    public function elementsPlugin()
    {
        $pluginsTotalElementsFiles = $this->elementsPluginTrie();

        if (!empty($pluginsTotalElementsFiles[0][$this->structuralDivision])) {
            foreach ($pluginsTotalElementsFiles[0][$this->structuralDivision] as $key => $value) {
                foreach ($value as $key2 => $value2) {
                    if ($pluginsTotalElementsFiles[1][$this->structuralDivision][$key][$key2] == 2 && $this->typesExtension == 2) {
                        $this->finalValueArray[] = $value2;
                        $this->typesExtensionArray[] = $this->typesExtension;
                        $this->loadArray[] = $pluginsTotalElementsFiles[2][$this->structuralDivision][$key][$key2];
                    } elseif ($pluginsTotalElementsFiles[1][$this->structuralDivision][$key][$key2] == 3 && $this->typesExtension == 3) {
                        $this->finalValueArray[] = $value2;
                        $this->typesExtensionArray[] = $this->typesExtension;
                    }
                }
            }

            unset($pluginsTotalElementsFiles, $value2, $key, $key2, $value);
        }

        return [$this->finalValueArray, $this->typesExtensionArray, $this->loadArray];
    }
}