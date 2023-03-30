<?php
declare(strict_types=1);

class InclusionFichiersSystemePluginsCss
{
    private int $partie_site;
    private int $decoupage_structurel;
    private int $types_extension;

    public function __construct()
    {
        //echo $this->partie_site;
    }

    public function setPlugins(PluginsInterface $plugins)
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

    public function setPartieSite($partie_site)
    {
        $this->partie_site=$partie_site;
    }

    public function setDecoupageStructurel($decoupage_structurel)
    {
        $this->decoupage_structurel=$decoupage_structurel;
    }

    public function setTypesExtension($types_extension)
    {
        $this->types_extension=$types_extension;
    }

    private function setElementsTotauxCss()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsTotauxCssManager($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }

    private function setElementsCssAdapte()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsPluginsCssManager($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }

    public function getPlugins()
    {
        return self::setPlugins(new Plugins);
    }

    public function PluginsId()
    {
        return self::getPlugins()->getPluginsId();
    }
    /*
    public function getElementsTotauxCss()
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
        if(empty($plugins_elements_totaux_fichiers_css))
        {
            $plugins_elements_totaux_fichiers_css=NULL;
        }
        
        return $plugins_elements_totaux_fichiers_css;
    }
    */
    /*
    public function elementsPluginCssAdapte()
    {
        //[$plugins_elements,$plugins_elements_totaux_fichiers_css]=$this->inclusion_fichiers_systeme_plugins->elementsPluginCssExecuteManager($this->nb_titre,$this->explode_titre,$this->decoupage_structurel,$this->partie_site,$this->types_extension);
        $plugins_elements = self::setElementsCssAdapte();
        
        if(!empty($plugins_elements))
        {
            //print_r($plugins_elements);

        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers_css[0][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_chemin;
            $plugins_elements_totaux_fichiers_css[1][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_types_extension;
            $plugins_elements_totaux_fichiers_css[2][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->media_nom;
            $plugins_elements_totaux_fichiers_css[3][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->css_taille_variable;
        }

    }
        else
        {
            $plugins_elements_totaux_fichiers_css = null;
        
        }
        return $plugins_elements_totaux_fichiers_css;
    }
    */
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
        

        if(!empty($plugins_elements_totaux_fichiers_css[0][$this->decoupage_structurel]))
        {
            foreach($plugins_elements_totaux_fichiers_css[0][$this->decoupage_structurel] as $key=>$valeur)
            {
                foreach($valeur as $key2=>$valeur2)
                {
                    if($plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2] != '')
                    {
                        echo '<link rel="stylesheet" href="'.$valeur2.'" media="'.$plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2].' and '.$plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2].'"/>';
                    }
                    elseif($plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2] != '' && $plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2] == '')
                    {
                        echo '<link rel="stylesheet" href="'.$valeur2.'" media="'.$plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2].'"/>';
                    }
                    elseif($plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2] == '' && $plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2] != '')
                    {
                        echo '<link rel="stylesheet" href="'.$valeur2.'" media="'.$plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2].'"/>';
                    }
                    else
                    {
                        echo '<link rel="stylesheet" href="'.$valeur2.'"/>';
                    }
                }
            }
        }

        unset($valeur2);
        unset($key2);
        unset($plugins_elements_totaux_fichiers_css);
        unset($valeur);
        unset($key);
    }
}