<?php
declare(strict_types=1);

class InclusionFichiersSystemePluginsAdmin
{
    private int $etat = 1;
    private int $defaut = 1;
    private int $plugin_id2 = 0;
    private int $types_sous_extension = 0;
    private int $plugin = 0;
    private int $partie_site;
    private int $decoupage_structurel;
    private int $types_extension;
    private $post;
    private $pluginId;
    
    public string $langue_pays_abrege = '';
    public int $affichage_multiple = 0;
    public $plugin_id = '';

    private static $plugins_defaut;
    private static $plugins_verif;
    private static $plugins_elements_totaux;
    private static $plugins_elements_totaux_css;

    public function __construct()
    {
    }

    public function setInclusionFichiersSystemePlugins(InclusionFichiersSystemPluginsAdminManagerInterface $inclusionFichiersSystemPluginsAdminManager)
    {
        $this->inclusionFichiersSystemPluginsAdminManager=$inclusionFichiersSystemPluginsAdminManager;
        return $this->inclusionFichiersSystemPluginsAdminManager;
    }

    public function getInclusionFichiersSystemePlugins()
    {
        return self::setInclusionFichiersSystemePlugins(new InclusionFichiersSystemePluginsAdminManager);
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
    
    public function setPost($post)
    {
        $this->post=$post;
    }
    
    public function setPluginId($pluginId)
    {
        $this->pluginId=$pluginId;
    }

    private function setElementsTotaux2()
    {
        return $this->getInclusionFichiersSystemePlugins()->elementsPluginAdminManager($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }
    
    private function setElementsTotauxPlugin()
    {
        return $this->getInclusionFichiersSystemePlugins()->elementsPluginAdminPluginManager($this->partie_site,$this->decoupage_structurel,$this->types_extension,$this->pluginId);
    }
    
    private function setElementsTotaux()
    {
        return $this->getInclusionFichiersSystemePlugins()->elementsTotauxAdmin($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }

    private function setElementsAdapte()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsPluginsAdminManager($this->partie_site,$this->decoupage_structurel,$this->types_extension,$this->pluginId);
    }

    public function getElementsTotaux()
    {
        if(!empty($this->pluginId))
        {
        $plugins_elements_totaux = self::setElementsTotaux();
        }
        else
        {
            $plugins_elements_totaux = self::setElementsTotaux2();
        }

        foreach($plugins_elements_totaux as $plugins_elements_totaux_d)
        {
                $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
                $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
                $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_plugin;
        }

        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers = null;
        }

        return $plugins_elements_totaux_fichiers;
    }
/*
    private function elementsPluginAdapte()
    {
        $plugins_elements = self::setElementsAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
            $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
            $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_plugin;
        }
        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers=null;
        }
        
        return $plugins_elements_totaux_fichiers;
    }
*/   
    private function elementsPluginSpecifics($arrayIncludes,$plugins_elements_totaux_fichiers)
    {
        foreach($arrayIncludes as $arrayIncludesForeach)
        {
            if(!empty($plugins_elements_totaux_fichiers[3]))
            {
                if(empty($tabOrder[$arrayIncludesForeach[0]]))
                {
                    if(!empty($tabOrder))
                    {
                        unset($tabOrder[$arrayIncludesForeach[0]]);
                    }
                    $order = $plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][$arrayIncludesForeach[0]] + 1;
                    $tabOrder[$arrayIncludesForeach[0]] = $order;
                }
                else
                {
                    $order = $tabOrder[$arrayIncludesForeach[0]] + 1;
                    $tabOrder[$arrayIncludesForeach[0]] = $order;
                }
            }
            else
            {
                if(empty($tabOrder[$arrayIncludesForeach[0]]))
                {
                    if(!empty($tabOrder))
                    {
                        unset($tabOrder[$arrayIncludesForeach[0]]);
                    }
                    $order = 1;
                    $tabOrder[$arrayIncludesForeach[0]] = $order;
                }
                else
                {
                    $order = $tabOrder[$arrayIncludesForeach[0]] + 1;
                    $tabOrder[$arrayIncludesForeach[0]] = $order;
                }
            }
            
            //chemin
            $pluginsSpecificsFiles[0][$this->decoupage_structurel][$arrayIncludesForeach[0]][$order]=$arrayIncludesForeach[2];
            //type extension
            $pluginsSpecificsFiles[1][$this->decoupage_structurel][$arrayIncludesForeach[0]][$order]=$arrayIncludesForeach[1];
            //plugin
            $pluginsSpecificsFiles[2][$this->decoupage_structurel][$arrayIncludesForeach[0]][$order]=$arrayIncludesForeach[3];
            //sous decoupage
            $pluginsSpecificsFiles[3][$this->decoupage_structurel][$arrayIncludesForeach[0]][$order]=$arrayIncludesForeach[0];
            //ordre
            $pluginsSpecificsFiles[4][$this->decoupage_structurel][$arrayIncludesForeach[0]][$order]=$order;
            
        }

if(!empty($pluginsSpecificsFiles))
{
        return $pluginsSpecificsFiles;
}
         
    }

    private function elementsPluginFusionBdd()
    {
        $plugins_elements_totaux = self::setElementsTotaux();

        foreach($plugins_elements_totaux as $plugins_elements_totaux_d)
        {
            $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
            $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
            $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_plugin;
            $plugins_elements_totaux_fichiers[3][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_sous_decoupage] = $plugins_elements_totaux_d->plugins_elements_ordre;
        }

        $plugins_elements = self::setElementsAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
            $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
            $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_plugin;
            $plugins_elements_totaux_fichiers[3][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage] = $plugins_elements_d->plugins_elements_ordre;
        }
        
        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers=null;
        }
         
        return $plugins_elements_totaux_fichiers;
    }
    
    private function elementsPluginFusion($arrayIncludes=false)
    {
        $plugins_elements_totaux_fichiers = self::elementsPluginFusionBdd();

        if(is_array($arrayIncludes))
        {
            $elementsPluginSpecifics = self::elementsPluginSpecifics($arrayIncludes,$plugins_elements_totaux_fichiers);
         
            if(is_array($elementsPluginSpecifics))
            {
                foreach($elementsPluginSpecifics[4][$this->decoupage_structurel] as $sousDecoupage=>$elementsPluginSpecificsForeach2)
                {
                    foreach($elementsPluginSpecificsForeach2 as $ordre)
                    {
                        $plugins_elements_totaux_fichiers[0][$this->decoupage_structurel][$sousDecoupage][$ordre]=$elementsPluginSpecifics[0][$this->decoupage_structurel][$sousDecoupage][$ordre];
                        $plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$sousDecoupage][$ordre]=$elementsPluginSpecifics[1][$this->decoupage_structurel][$sousDecoupage][$ordre];
                        $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$sousDecoupage][$ordre]=$elementsPluginSpecifics[2][$this->decoupage_structurel][$sousDecoupage][$ordre];
                    }
                    
                }

            }
        }
        return $plugins_elements_totaux_fichiers;
    }

    private function elementsPluginTrie($arrayIncludes=false)
    {
        $plugins_elements_totaux_fichiers = self::elementsPluginFusion($arrayIncludes);

        if(!empty($plugins_elements_totaux_fichiers))
        {
            if(is_array($plugins_elements_totaux_fichiers))
            {
                ksort($plugins_elements_totaux_fichiers);
            }
        }
        return $plugins_elements_totaux_fichiers;
    }
    public function elementsPlugin($arrayIncludes=false)
    {
        if(!empty($this->pluginId))
        {
            $plugins_elements_totaux_fichiers=self::elementsPluginTrie($arrayIncludes);
        }
        else
        {
            $plugins_elements_totaux_fichiers=self::getElementsTotaux();
        }
        /*
        echo'<pre>';
print_r($plugins_elements_totaux_fichiers);
echo'</pre>';
*/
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
                        $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2];
                    }
                    elseif($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2] == 3 && $this->types_extension == 3)
                    {
                        $valeur_finale[] = $valeur2;
                        $types_extension[] = $this->types_extension;
                        $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2];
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
		if(empty($plugin_id))
		{
			$plugin_id = NULL;
		}
        return [$valeur_finale,$types_extension,$plugin_id];
    }

    private function elementsPluginAdmTab()
    {
        if(empty($this->post))
        {  
            $plugins_elements=self::setElementsTotaux();
        }
        else
        {
            $plugins_elements=self::setElementsTotauxPlugin();
        }

        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
            $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
            $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_plugin;
        }

        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers = NULL;
        }
        return $plugins_elements_totaux_fichiers;
    }

    public function elementsPluginAdm()
    {
        $plugins_elements_totaux_fichiers = self::elementsPluginAdmTab();
        /*
        echo'<pre>';
        print_r($plugins_elements_totaux_fichiers);
        echo'</pre>';
        */
        if(!empty($plugins_elements_totaux_fichiers[0][$this->decoupage_structurel]))
        {
            foreach($plugins_elements_totaux_fichiers[0][$this->decoupage_structurel] as $key=>$valeur)
            {
                foreach($valeur as $key2=>$valeur2)
                {
                    if($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2] == 1 && $this->types_extension == 1)
                    {
                        $valeur_finale[] = $valeur2;
                        $types_extension[] = $this->types_extension;
                        $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2];
                    }
                    elseif($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2] == 2 && $this->types_extension == 2)
                    {
                        $valeur_finale[] = $valeur2;
                        $types_extension[] = $this->types_extension;
                        $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2];
                    }
                    elseif($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2] == 3 && $this->types_extension == 3)
                    {
                        $valeur_finale[] = $valeur2;
                        $types_extension[] = $this->types_extension;
                        $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2];
                    }
                }
            }
        }
        
        if(empty($valeur_finale))
        {
            $valeur_finale = NULL;
        }
        if(empty($types_extension))
        {
            $types_extension = NULL;
        }
		if(empty($plugin_id))
		{
			$plugin_id = NULL;
		}
        
        return [$valeur_finale,$types_extension,$plugin_id];
    }
}