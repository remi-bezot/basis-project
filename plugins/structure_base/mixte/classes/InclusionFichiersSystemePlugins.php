<?php
declare(strict_types=1);

class InclusionFichiersSystemePlugins
{
    private int $partie_site;
    private int $decoupage_structurel;
    private int $types_extension;

    public function __construct()
    {
    }
    
    //debut getters
    
    public function setUrl($url)
    {
	$this->url=$url;
    }
    
    //fin getters

    public function setInclusionFichiersSystemePlugins(InclusionFichiersSystemePluginsManagerInterface $inclusion_fichiers_systeme_plugins)
    {
        $this->inclusion_fichiers_systeme_plugins=$inclusion_fichiers_systeme_plugins;
        return $this->inclusion_fichiers_systeme_plugins;
    }

    public function getInclusionFichiersSystemePlugins()
    {
        return self::setInclusionFichiersSystemePlugins(new InclusionFichiersSystemePluginsManager2);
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

    public function setPlugins(PluginsInterface $plugins)
    {
        $this->plugins=$plugins;
        return $this->plugins;
    }

    public function getPlugins()
    {
        return self::setPlugins(new Plugins);
    }

    public function PluginsId()
    {
        return self::getPlugins()->getPluginsId();
    }

    private function setElementsTotaux()
    {
        return $this->getInclusionFichiersSystemePlugins()->elementsTotaux($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }

    private function setElementsAdapte()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsPluginsManager($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }

    public function getElementsTotaux()
    {
        $plugin_id = self::PluginsId();
        $explode_plugin = explode(',',$plugin_id);
        unset($plugin_id);

        $plugins_elements_totaux = self::setElementsTotaux();

        foreach($plugins_elements_totaux as $plugins_elements_totaux_d)
        {
            if(in_array($plugins_elements_totaux_d->plugins_id,$explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1)
            {
                if($plugins_elements_totaux_d->plugins_elements_decoupage_structurel != '' && $plugins_elements_totaux_d->plugins_elements_decoupage_structurel == $this->url)
                {
                    $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
                    $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
                    $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_load;
                }
                elseif($plugins_elements_totaux_d->plugins_elements_decoupage_structurel == '')
                {
                    $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
                    $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
                    $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_load;
                }
            }

        }

        unset($explode_plugin);

        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers = null;
        }

        return $plugins_elements_totaux_fichiers;
    }

    public function elementsPluginAdapte()
    {
        $plugins_elements = self::setElementsAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            if($plugins_elements_d->plugins_elements_decoupage_structurel != '' && $plugins_elements_d->plugins_elements_decoupage_structurel == $this->url)
            {
                $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
            elseif($plugins_elements_d->plugins_elements_decoupage_structurel == '')
            {
                $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
        }
        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers=null;
        }
        return $plugins_elements_totaux_fichiers;
    }

    private function elementsPluginFusion()
    {
        $plugin_id = self::PluginsId();
        $explode_plugin = explode(',',$plugin_id);
        unset($plugin_id);

        $plugins_elements_totaux = self::setElementsTotaux();

        foreach($plugins_elements_totaux as $plugins_elements_totaux_d)
        {
            if(in_array($plugins_elements_totaux_d->plugins_id,$explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1)
            {
                if($plugins_elements_totaux_d->plugins_elements_url != '' && $plugins_elements_totaux_d->plugins_elements_url == $this->url)
                {
                    $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
                    $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
                    $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_load;
                }
                elseif($plugins_elements_totaux_d->plugins_elements_url == '')
                {
                    $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
                    $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
                    $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_load;
                }
            }

        }
        unset($explode_plugin);
        $plugins_elements = self::setElementsAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            if($plugins_elements_d->plugins_elements_url != '' && $plugins_elements_d->plugins_elements_url == $this->url)
            {
                $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
            elseif($plugins_elements_d->plugins_elements_url == '')
            {
                $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
        }
        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers=null;
        }

        

        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers = null;
        }

        return $plugins_elements_totaux_fichiers;
    }

    private function elementsPluginTrie()
    {
        $plugins_elements_totaux_fichiers = self::elementsPluginFusion();

        if(!empty($plugins_elements_totaux_fichiers))
        {
            if(is_array($plugins_elements_totaux_fichiers))
            {
                ksort($plugins_elements_totaux_fichiers);
            }
        }
        return $plugins_elements_totaux_fichiers;
    }
    public function elementsPlugin()
    {
        $plugins_elements_totaux_fichiers=self::elementsPluginTrie();

        if(!empty($plugins_elements_totaux_fichiers[0][$this->decoupage_structurel]))
        {
            foreach($plugins_elements_totaux_fichiers[0][$this->decoupage_structurel] as $key=>$valeur)
            {
                foreach($valeur as $key2=>$valeur2)
                {
                    if($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2] == 2 && $this->types_extension == 2)
                    {
                        $valeur_finale[] = $valeur2;
                        //print_r($valeur_finale);
                        $types_extension[] = $this->types_extension;
                        $load[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2];
                    }
                    elseif($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2] == 3 && $this->types_extension == 3)
                    {
                        $valeur_finale[] = $valeur2;
                        $types_extension[] = $this->types_extension;
                    }
                }
            }
            
            unset($plugins_elements_totaux_fichiers);
            unset($valeur2);
            unset($key);
            unset($key2);
            unset($valeur);
        }
        if(empty($valeur_finale))
        {
            $valeur_finale = NULL;
        }
        if(empty($types_extension))
        {
            $types_extension = NULL;
        }
        if(empty($load))
        {
            $load = NULL;
        }
        return [$valeur_finale,$types_extension,$load];
    }
    
    function hookPrivate()
    {
        
    }
}