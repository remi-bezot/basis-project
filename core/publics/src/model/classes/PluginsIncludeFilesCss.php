<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use \Core\publics\src\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
use \Core\publics\src\modelManager\classes\PluginsIncludeFilesCssManager;
use \Core\publics\src\model\classes\PluginsIncludeFiles;

class PluginsIncludeFilesCss extends PluginsIncludeFiles
{
    protected $sitePart;
    private $PluginsIncludeFilesCssManager;

    public function setSitePart($sitePart)
    {
        $this->sitePart = $sitePart;
    }

    private function pluginsIncludeFilesCssManager(PluginsIncludeFilesCssManagerInterface $PluginsIncludeFilesCssManager)
    {
        $this->PluginsIncludeFilesCssManager = $PluginsIncludeFilesCssManager;
        return $this->PluginsIncludeFilesCssManager;
    }

    public function pluginsIncludeFilesCssManagerAssignment()
    {
        return self::pluginsIncludeFilesCssManager(new PluginsIncludeFilesCssManager);
    }

    private function allElementsCssManager()
    {
        return self::pluginsIncludeFilesCssManagerAssignment()->allElementsCssManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function elementsCssManagerAdapted()
    {
        return self::pluginsIncludeFilesCssManagerAssignment()->elementsCssManagerAdapted($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function pluginsMergingElements()
    {
        $plugins_elements_totaux_css = self::allElementsCssManager();
        $explode_plugin = explode(',', self::PluginsId());
        foreach ($plugins_elements_totaux_css as $plugins_elements_totaux_d) {
            if (in_array($plugins_elements_totaux_d->plugins_id, $explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_css_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1) {
                $plugins_elements_totaux_fichiers_css[0][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_chemin;
                $plugins_elements_totaux_fichiers_css[1][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_types_extension;
                $plugins_elements_totaux_fichiers_css[2][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->media_nom;
                $plugins_elements_totaux_fichiers_css[3][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->css_taille_variable;
            }
        }
        $plugins_elements = self::elementsCssManagerAdapted();
        foreach ($plugins_elements as $plugins_elements_d) {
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
        $plugins_elements_totaux_fichiers_css = self::elementsPluginCssTrie();
        if (!empty($plugins_elements_totaux_fichiers_css[0][$this->structuralDivision])) {
            foreach ($plugins_elements_totaux_fichiers_css[0][$this->structuralDivision] as $key => $value) {
                foreach ($value as $key2 => $value2) {
                    if ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] != '') {
                        echo '<link rel="stylesheet" href="' . $value2 . '" media="' . $plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] . ' and ' . $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] . '"/>';
                    } elseif ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] == '') {
                        echo '<link rel="stylesheet" href="' . $value2 . '" media="' . $plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] . '"/>';
                    } elseif ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2] == '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] != '') {
                        echo '<link rel="stylesheet" href="' . $value2 . '" media="' . $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2] . '"/>';
                    } else {
                        echo '<link rel="stylesheet" href="' . $value2 . '"/>';
                    }
                }
            }
        }
        unset($value2);
        unset($key2);
        unset($plugins_elements_totaux_fichiers_css);
        unset($value);
        unset($key);
    }
}