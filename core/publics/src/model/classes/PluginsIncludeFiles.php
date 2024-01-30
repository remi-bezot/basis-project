<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use \Core\publics\src\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
use \Core\publics\src\modelManager\classes\PluginsIncludeFilesManager;
use \Core\hybrid\src\model\interfaces\PluginsInterface;
use \Core\hybrid\src\model\classes\Plugins;
use \Core\hybrid\src\model\traits\ManagementArrayTrait;
use \Core\hybrid\src\model\traits\FilterTrait;

class PluginsIncludeFiles
{
    use ManagementArrayTrait;
    use FilterTrait;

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

    public function __construct()
    {
        
    }

    public function setUrl($url)
    {
        $this->url = $url;
    }

    public function setSitePart($sitePart)
    {

        $this->sitePart = $sitePart.',3';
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
        $this->PluginsIncludeFilesManager = $PluginsIncludeFilesManager;
        return $this->PluginsIncludeFilesManager;
    }

    public function pluginsIncludeFilesManagerAssignment()
    {
        return self::pluginsIncludeFilesManagerInterface(new PluginsIncludeFilesManager);
    }

    public function pluginsInterface(PluginsInterface $Plugins)
    {
        $this->Plugins = $Plugins;
        return $this->Plugins;
    }

    public function pluginsAssignment()
    {
        return self::pluginsInterface(new Plugins);
    }

    public function pluginsId()
    {
        return self::pluginsAssignment()->pluginsId();
    }

    private function allElementsManager()
    {
        return $this->pluginsIncludeFilesManagerAssignment()->allElementsManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function elementsAdapted()
    {
        return self::pluginsIncludeFilesManagerAssignment()->elementsPluginsManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    public function PluginsAllElements()
    {
        $pluginId = self::PluginsId();
        $explodePlugin = explode(',', $pluginId);
        unset($pluginId);

        $totalElementsPlugins = self::allElementsManager();

        foreach ($totalElementsPlugins as $totalElementsPluginsDatas) {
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

    public function PluginsElementsAdapted()
    {
        $plugins_elements = self::elementsAdapted();

        foreach ($plugins_elements as $plugins_elements_d) {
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

    private function PluginsElementsSpecifics($arrayIncludes, $plugins_elements_totaux_fichiers)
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
        $pluginId = self::PluginsId();
        $explodePlugin = explode(',', $pluginId);
        unset($pluginId);

        $totalElementsPlugins = self::allElementsManager();

        foreach ($totalElementsPlugins as $totalElementsPluginsDatas) {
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
        unset($explodePlugin, $totalElementsPlugins, $totalElementsPluginsDatas);
        $plugins_elements = self::elementsAdapted();

        foreach ($plugins_elements as $plugins_elements_d) {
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

        unset($plugins_elements, $plugins_elements_d);

        if (empty($pluginsTotalElementsFiles)) {
            $pluginsTotalElementsFiles = null;
        }

        return $pluginsTotalElementsFiles;
    }

    private function elementsPluginFusion($arrayIncludes = false)
    {
        $plugins_elements_totaux_fichiers = self::elementsPluginFusionDb();
        if (is_array($arrayIncludes)) {
            return self::PluginsElementsSpecifics($arrayIncludes, $plugins_elements_totaux_fichiers);
        } else {
            return $plugins_elements_totaux_fichiers;
        }
    }

    private function elementsPluginTrie()
    {
        return self::arraySort(self::elementsPluginFusion());
    }

    public function elementsPlugin()
    {
        $pluginsTotalElementsFiles = self::elementsPluginTrie();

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