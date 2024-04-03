<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;
use Core\model\modelSendDatasController\traits\ManagementArrayTrait;
//use Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

class PluginsIncludeFilesCss
{
    use ManagementArrayTrait;

    private $PluginsInterface;
    private $PluginsIncludeFilesCssManager;
    protected $sitePart;
    protected int $structuralDivision = 1;
    protected int $typesExtension = 1;
    private $pluginsId;

    public function __construct(
            PluginsIncludeFilesCssManagerInterface $PluginsIncludeFilesCssManager,
            PluginsInterface $PluginsInterface
    )
    {
        $this->PluginsIncludeFilesCssManager = $PluginsIncludeFilesCssManager;
        $this->PluginsInterface = $PluginsInterface;
    }

    public function setSitePart($sitePart)
    {
        $this->sitePart = $sitePart;
    }

    public function setStructuralDivision($structuralDivision)
    {
        $this->structuralDivision = $structuralDivision;
    }

    public function setTypesExtension($typesExtension)
    {
        $this->typesExtension = $typesExtension;
    }
    
    private function pluginsId()
    {
        $this->pluginsId = $this->PluginsInterface->pluginsId();
    }

    private function allElementsCssManager()
    {
        return $this->PluginsIncludeFilesCssManager->allElementsCssManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function elementsCssManagerAdapted()
    {
        return $this->PluginsIncludeFilesCssManager->elementsCssManagerAdapted($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function pluginsMergingElements()
    {
        $this->pluginsId();
        if (is_array($this->pluginsId)) {
            $explode_plugin = explode(',', $this->pluginsId);
            foreach ($this->allElementsCssManager() as $plugins_elements_totaux_d) {
                if (in_array($plugins_elements_totaux_d->plugins_id, $explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_css_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1) {
                    $plugins_elements_totaux_fichiers_css[0][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_chemin;
                    $plugins_elements_totaux_fichiers_css[1][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_types_extension;
                    $plugins_elements_totaux_fichiers_css[2][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->media_nom;
                    $plugins_elements_totaux_fichiers_css[3][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->css_taille_variable;
                }
            }
        }
        foreach ($this->elementsCssManagerAdapted() as $plugins_elements_d) {
            $plugins_elements_totaux_fichiers_css[0][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_chemin;
            $plugins_elements_totaux_fichiers_css[1][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_types_extension;
            $plugins_elements_totaux_fichiers_css[2][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->media_nom;
            $plugins_elements_totaux_fichiers_css[3][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->css_taille_variable;
        }
        //print_r($plugins_elements_totaux_fichiers_css);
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