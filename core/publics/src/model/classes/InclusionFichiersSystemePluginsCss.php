<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

use \Core\publics\src\modelManager\interfaces\InclusionFichiersSystemePluginsCssManagerInterface ;
use \Core\publics\src\modelManager\classes\InclusionFichiersSystemePluginsCssManager ;
use \Core\hybrid\src\model\interfaces\PluginsInterface ;
use \Core\hybrid\src\model\classes\Plugins ;

class InclusionFichiersSystemePluginsCss
{
    private $plugins;
    private $inclusion_fichiers_systeme_plugins;

    private int $sitePart;
    private int $structuralCutting;
    private int $typesExtension;

    public function __construct()
    {
    }

    public function pluginsInterface(PluginsInterface $plugins)
    {
        $this->plugins=$plugins;
        return $this->plugins;
    }

    public function setInclusionFichiersSystemePlugins(InclusionFichiersSystemePluginsCssManagerInterface $inclusion_fichiers_systeme_plugins)
    {
        $this->inclusion_fichiers_systeme_plugins=$inclusion_fichiers_systeme_plugins;
        return $this->inclusion_fichiers_systeme_plugins;
    }

    public function getInclusionFichiersSystemePlugins()
    {
        return self::setInclusionFichiersSystemePlugins(new InclusionFichiersSystemePluginsCssManager);
    }

    public function setPartieSite($sitePart)
    {
        $this->sitePart=$sitePart;
    }

    public function setDecoupageStructurel($structuralCutting)
    {
        $this->structuralCutting=$structuralCutting;
    }

    public function setTypesExtension($typesExtension)
    {
        $this->typesExtension=$typesExtension;
    }

    private function setElementsTotauxCss()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsTotauxCssManager($this->sitePart,$this->structuralCutting,$this->typesExtension);
    }

    private function setElementsCssAdapte()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsPluginsCssManager($this->sitePart,$this->structuralCutting,$this->typesExtension);
    }

    public function plugins()
    {
        return self::pluginsInterface(new Plugins);
    }

    public function PluginsId()
    {
        return self::plugins()->getPluginsId();
    }

    private function elementsPluginFusion()
    {
        $plugins_elements_totaux_css = self::setElementsTotauxCss();

        $explode_plugin = explode(',',self::PluginsId());

        foreach($plugins_elements_totaux_css as $plugins_elements_totaux_d)
        {
            if(in_array($plugins_elements_totaux_d->plugins_id,$explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_css_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1)
            {
                $plugins_elements_totaux_fichiers_css[0][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_chemin;
                $plugins_elements_totaux_fichiers_css[1][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_types_extension;
                $plugins_elements_totaux_fichiers_css[2][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->media_nom;
                $plugins_elements_totaux_fichiers_css[3][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->css_taille_variable;
            }
        }

        $plugins_elements = self::setElementsCssAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers_css[0][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_chemin;
            $plugins_elements_totaux_fichiers_css[1][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_types_extension;
            $plugins_elements_totaux_fichiers_css[2][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->media_nom;
            $plugins_elements_totaux_fichiers_css[3][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->css_taille_variable;
        }
        if(empty($plugins_elements_totaux_fichiers_css))
        {
            $plugins_elements_totaux_fichiers_css = '';
        }
        
        return $plugins_elements_totaux_fichiers_css;
    }

    private function elementsPluginCssTrie()
    {
        $plugins_elements_totaux_fichiers_css=self::elementsPluginFusion();

        if(!empty($plugins_elements_totaux_fichiers_css))
        {
            if(is_array($plugins_elements_totaux_fichiers_css))
            {
                ksort($plugins_elements_totaux_fichiers_css);
            }
        }

        return $plugins_elements_totaux_fichiers_css;
    }

    public function elementsPluginCss()
    {
        $plugins_elements_totaux_fichiers_css = self::elementsPluginCssTrie();
        

        if(!empty($plugins_elements_totaux_fichiers_css[0][$this->structuralCutting]))
        {
            foreach($plugins_elements_totaux_fichiers_css[0][$this->structuralCutting] as $key=>$value)
            {
                foreach($value as $key2=>$value2)
                {
                    if($plugins_elements_totaux_fichiers_css[2][$this->structuralCutting][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralCutting][$key][$key2] != '')
                    {
                        echo '<link rel="stylesheet" href="'.$value2.'" media="'.$plugins_elements_totaux_fichiers_css[2][$this->structuralCutting][$key][$key2].' and '.$plugins_elements_totaux_fichiers_css[3][$this->structuralCutting][$key][$key2].'"/>';
                    }
                    elseif($plugins_elements_totaux_fichiers_css[2][$this->structuralCutting][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralCutting][$key][$key2] == '')
                    {
                        echo '<link rel="stylesheet" href="'.$value2.'" media="'.$plugins_elements_totaux_fichiers_css[2][$this->structuralCutting][$key][$key2].'"/>';
                    }
                    elseif($plugins_elements_totaux_fichiers_css[2][$this->structuralCutting][$key][$key2] == '' && $plugins_elements_totaux_fichiers_css[3][$this->structuralCutting][$key][$key2] != '')
                    {
                        echo '<link rel="stylesheet" href="'.$value2.'" media="'.$plugins_elements_totaux_fichiers_css[3][$this->structuralCutting][$key][$key2].'"/>';
                    }
                    else
                    {
                        echo '<link rel="stylesheet" href="'.$value2.'"/>';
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