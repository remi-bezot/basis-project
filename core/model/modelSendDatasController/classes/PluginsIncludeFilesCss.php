<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
use Core\model\modelManager\classes\PluginsIncludeFilesCssManager;
use Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

class PluginsIncludeFilesCss extends PluginsIncludeFiles
{
    protected $sitePart;
    private $PluginsIncludeFilesCssManager;
    
    /*  
    public function __construct(PluginsIncludeFilesCssManagerInterface $PluginsIncludeFilesCssManager)
    {
        $this->$PluginsIncludeFilesCssManager = $PluginsIncludeFilesCssManager;
    }
*/

    public function setSitePart($sitePart)
    {
        $this->sitePart = $sitePart;
    }

    private function pluginsIncludeFilesCssManager(PluginsIncludeFilesCssManagerInterface $PluginsIncludeFilesCssManager)
    {
        return $this->PluginsIncludeFilesCssManager = $PluginsIncludeFilesCssManager;
    }

    public function pluginsIncludeFilesCssManagerAssignment()
    {
        return $this->pluginsIncludeFilesCssManager(new PluginsIncludeFilesCssManager);
    }

    private function allElementsCssManager()
    {
        return $this->pluginsIncludeFilesCssManagerAssignment()->allElementsCssManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function elementsCssManagerAdapted()
    {
        return $this->pluginsIncludeFilesCssManagerAssignment()->elementsCssManagerAdapted($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function pluginsMergingElements()
    {
        $explode_plugin = explode(',', self::PluginsId());
        foreach ($this->allElementsCssManager() as $plugins_elements_totaux_d) {
            if (in_array($plugins_elements_totaux_d->plugins_id, $explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_css_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1) {
                $plugins_elements_totaux_fichiers_css[0][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_chemin;
                $plugins_elements_totaux_fichiers_css[1][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_types_extension;
                $plugins_elements_totaux_fichiers_css[2][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->media_nom;
                $plugins_elements_totaux_fichiers_css[3][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->css_taille_variable;
            }
        }
        foreach ($this->elementsCssManagerAdapted() as $plugins_elements_d) {
            $plugins_elements_totaux_fichiers_css[0][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_chemin;
            $plugins_elements_totaux_fichiers_css[1][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_types_extension;
            $plugins_elements_totaux_fichiers_css[2][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->media_nom;
            $plugins_elements_totaux_fichiers_css[3][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->css_taille_variable;
        }
        if (empty($plugins_elements_totaux_fichiers_css)) {
            $plugins_elements_totaux_fichiers_css = '';
        }
        return $plugins_elements_totaux_fichiers_css;
    }

    private function elementsPluginCssTrie()
    {
        return self::arraySort(self::pluginsMergingElements());
    }

    public function elementsPluginCss()
    {
        $plugins_elements_totaux_fichiers_css = $this->elementsPluginCssTrie();
        if (!empty($plugins_elements_totaux_fichiers_css[0][$this->structuralDivision])) {
            foreach ($plugins_elements_totaux_fichiers_css[0][$this->structuralDivision] as $key => $value) {
                foreach ($value as $key2 => $value2) {
                    if ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] != '') {
                        echo '<link rel="stylesheet" href="' . $value2 . '" media="' . $plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] . ' and ' . $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] . '">';
                    } elseif ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] == '') {
                        echo '<link rel="stylesheet" href="' . $value2 . '" media="' . $plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] . '">';
                    } elseif ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] == '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] != '') {
                        echo '<link rel="stylesheet" href="' . $value2 . '" media="' . $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] . '">';
                    } else {
                        echo '<link rel="stylesheet" href="' . $value2 . '">';
                    }
                }
            }
        }
    }
}