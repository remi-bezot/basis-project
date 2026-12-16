<?php

declare(strict_types=1);

namespace Core\privates\src\model\classes;

use \Core\privates\src\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface;
use \Core\privates\src\modelManager\classes\PluginsIncludeFilesCssManager;
use \Core\hybrid\src\model\interfaces\PluginsInterface;
use \Core\hybrid\src\model\classes\Plugins;

class PluginsIncludeFilesCss
{
    private $sitePart;
    private int $structuralDivision;
    private int $typesExtension;
    private $pluginsId;
    private $countryLanguageAbbreviated;
    private $Plugins;
    private $PluginsIncludeFilesCssManager;

    public function __construct()
    {
        
    }

    public function setSitePart($sitePart)
    {
        $sitePart = $sitePart .= ",3";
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

    public function setPluginsId($pluginsId)
    {
        $this->pluginsId = $pluginsId;
    }

    public function setCountryLanguageAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated = $countryLanguageAbbreviated;
    }

    public function pluginsIncludeFilesCssManagerInterface(PluginsIncludeFilesCssManagerInterface $PluginsIncludeFilesCssManager)
    {
        $this->PluginsIncludeFilesCssManager = $PluginsIncludeFilesCssManager;
        return $this->PluginsIncludeFilesCssManager;
    }

    public function pluginsIncludeFilesCssManagerAllocation()
    {
        return self::pluginsIncludeFilesCssManagerInterface(new PluginsIncludeFilesCssManager);
    }

    private function setElementsTotauxCss()
    {
        return self::pluginsIncludeFilesCssManagerAllocation()->elementsTotauxCssAdminManager($this->sitePart, $this->structuralDivision, $this->typesExtension);
    }

    private function setElementsCssAdapte()
    {
        $elements = self::pluginsIncludeFilesCssManagerAllocation();
        $elements->setCountryLanguageAbbreviated($this->countryLanguageAbbreviated);
        return $elements->elementsPluginAdminCssManager($this->sitePart, $this->structuralDivision, $this->typesExtension, $this->pluginsId);
    }

    public function pluginsInterface(PluginsInterface $Plugins)
    {
        $this->Plugins = $Plugins;
        return $this->Plugins;
    }

    public function pluginsAllocation()
    {
        return self::pluginsInterface(new Plugins);
    }

    public function PluginsId()
    {
        return self::pluginsAllocation()->getPluginsId();
    }

    private function elementsPluginAdminFusion()
    {
        $plugins_elements_totaux_css = self::setElementsTotauxCss();

        $explode_plugin = explode(',', self::PluginsId());

        foreach ($plugins_elements_totaux_css as $plugins_elements_totaux_d) {
            if (in_array($plugins_elements_totaux_d->pluginsId, $explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_css_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1) {
                $plugins_elements_totaux_fichiers_css[0][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_chemin;
                $plugins_elements_totaux_fichiers_css[1][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_types_extension;
                $plugins_elements_totaux_fichiers_css[2][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->media_nom;
                $plugins_elements_totaux_fichiers_css[3][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->css_taille_variable;
            }
        }

        $plugins_elements = self::setElementsCssAdapte();

        foreach ($plugins_elements as $plugins_elements_d) {
            $plugins_elements_totaux_fichiers_css[0][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_chemin;
            $plugins_elements_totaux_fichiers_css[1][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_types_extension;
            $plugins_elements_totaux_fichiers_css[2][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->media_nom;
            $plugins_elements_totaux_fichiers_css[3][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->css_taille_variable;
        }

        return $plugins_elements_totaux_fichiers_css;
    }

    private function elementsPluginCssTrie()
    {
        $plugins_elements_totaux_fichiers_css = self::elementsPluginAdminFusion();

        if (!empty($plugins_elements_totaux_fichiers_css)) {
            if (is_array($plugins_elements_totaux_fichiers_css)) {
                ksort($plugins_elements_totaux_fichiers_css);
            }
        }

        return $plugins_elements_totaux_fichiers_css;
    }

    public function elementsPluginCssAdmin()
    {
        $plugins_elements_totaux_fichiers_css = self::elementsPluginCssTrie();

        if (!empty($plugins_elements_totaux_fichiers_css[0][$this->structuralDivision])) {

            foreach ($plugins_elements_totaux_fichiers_css[0][$this->structuralDivision] as $key => $valeur) {

                foreach ($valeur as $key2 => $valeur2) {

                    foreach ($valeur2 as $key3 => $value3) {
                        if ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2][$key3] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2][$key3] != '') {
                            echo '<link rel="stylesheet" href="' . $value3 . '" media="' . $plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2][$key3] . ' and ' . $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2][$key3] . '"/>';
                        } elseif ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2][$key3] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2][$key3] == '') {
                            echo '<link rel="stylesheet" href="' . $value3 . '" media="' . $plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2][$key3] . '"/>';
                        } elseif ($plugins_elements_totaux_fichiers_css[2][$this->structuralDivision][$key][$key2][$key3] == '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2][$key3] != '') {
                            echo '<link rel="stylesheet" href="' . $value3 . '" media="' . $plugins_elements_totaux_fichiers_css[3][$this->structuralDivision][$key][$key2][$key3] . '"/>';
                        } else {
                            echo '<link rel="stylesheet" href="' . $value3 . '"/>';
                        }
                    }
                }
            }
        }

        unset($value3);
        unset($key2);
        unset($plugins_elements_totaux_fichiers_css);
        unset($valeur);
        unset($key);
    }
}