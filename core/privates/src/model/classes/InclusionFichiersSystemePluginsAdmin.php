<?php
declare(strict_types=1);

namespace Core\privates\src\model\classes ;

use Core\privates\src\modelManager\interfaces\InclusionFichiersSystemPluginsAdminManagerInterface ;
use Core\privates\src\modelManager\classes\InclusionFichiersSystemePluginsAdminManager ;

class InclusionFichiersSystemePluginsAdmin
{
    private $inclusionFichiersSystemPluginsAdminManager;

    private $partie_site;
    private int $decoupage_structurel;
    private int $types_extension;
    private $post;
    private $pluginId;
    private $countryLangageAbbreviated;

    public int $affichage_multiple = 0;
    public $plugin_id = '';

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

    public function setPartieSite($sitePart)
    {
        $sitePart = $sitePart.=",3";
        $this->partie_site=$sitePart;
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
    
    public function setLanguePaysAbrege($countryLangageAbbreviated)
    {
        $this->countryLangageAbbreviated=$countryLangageAbbreviated;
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

    private function getElementsTotaux()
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
                $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
                $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
                $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_plugin;
        }

        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers = null;
        }

        return $plugins_elements_totaux_fichiers;
    }
    
    private function elementsPluginSpecifics($arrayIncludes,$plugins_elements_totaux_fichiers)
    {
        foreach($arrayIncludes as $arrayIncludes2)
        {
            if(!empty($order[$this->decoupage_structurel][2][$arrayIncludes2[2]]))
            {
                $order[$this->decoupage_structurel][2][$arrayIncludes2[2]] = $order[$this->decoupage_structurel][2][$arrayIncludes2[2]]+1;
            }
            elseif(!empty($plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][2][$arrayIncludes2[2]]))
            {
                $order[$this->decoupage_structurel][2][$arrayIncludes2[2]] = max($plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][2][$arrayIncludes2[2]])+1;
            }
            else
            {
                $order[$this->decoupage_structurel][2][$arrayIncludes2[2]]=1;
            }
            //lien
            $plugins_elements_totaux_fichiers[0][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]] = $arrayIncludes2[1];
            //type extension
            $plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]]=$arrayIncludes2[0];
            
            //plugin
            $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]]=$arrayIncludes2[2];
            
            //sous decoupage
            //$pluginsSpecificsFiles2[3][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]]=$arrayIncludes2[0];
            
            //ordre
            $plugins_elements_totaux_fichiers[3][$this->decoupage_structurel][2][$arrayIncludes2[2]][$order[$this->decoupage_structurel][2][$arrayIncludes2[2]]]=$order[$this->decoupage_structurel][2][$arrayIncludes2[2]];
        }
        if(!empty($plugins_elements_totaux_fichiers))
        {
            return $plugins_elements_totaux_fichiers;
        }
    }

    private function elementsPluginFusionDb()
    {
        $plugins_elements_totaux = self::setElementsTotaux();
        foreach($plugins_elements_totaux as $plugins_elements_totaux_d)
        {
            $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_chemin;
            $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_types_extension;
            $plugins_elements_totaux_fichiers[2][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin][$plugins_elements_totaux_d->plugins_elements_ordre] = $plugins_elements_totaux_d->plugins_elements_plugin;
            $plugins_elements_totaux_fichiers[3][$plugins_elements_totaux_d->plugins_elements_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_site][$plugins_elements_totaux_d->plugins_elements_plugin] = $plugins_elements_totaux_d->plugins_elements_ordre;
        }

        $plugins_elements = self::setElementsAdapte();
        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_site][$plugins_elements_d->plugins_elements_plugin][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
            $plugins_elements_totaux_fichiers[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_site][$plugins_elements_d->plugins_elements_plugin][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
            $plugins_elements_totaux_fichiers[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_site][$plugins_elements_d->plugins_elements_plugin][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_plugin;
            $plugins_elements_totaux_fichiers[3][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_site][$plugins_elements_d->plugins_elements_plugin] = $plugins_elements_d->plugins_elements_ordre;
        }
        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers=null;
        }
        return $plugins_elements_totaux_fichiers;
    }
    
    private function elementsPluginFusion($arrayIncludes=false)
    {
        $plugins_elements_totaux_fichiers = self::elementsPluginFusionDb();
        if(is_array($arrayIncludes))
        {
            $return = self::elementsPluginSpecifics($arrayIncludes,$plugins_elements_totaux_fichiers);
        }
        else
        {
            $return = $plugins_elements_totaux_fichiers;
        }
        return $return;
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
        if(!empty($plugins_elements_totaux_fichiers[0][$this->decoupage_structurel]))
        {
            foreach($plugins_elements_totaux_fichiers[0][$this->decoupage_structurel] as $key=>$valeur)
            {
                foreach($valeur as $key2=>$valeur2)
                {
                    foreach($valeur2 as $key3=>$value3)
                    {
                        if($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2][$key3] == 2 && $this->types_extension == 2)
                        {
                            $valeur_finale[] = $value3;
                            $types_extension[] = $this->types_extension;
                            $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2][$key3];
                        }
                        elseif($plugins_elements_totaux_fichiers[1][$this->decoupage_structurel][$key][$key2][$key3] == 3 && $this->types_extension == 3)
                        {
                            $valeur_finale[] = $value3;
                            $types_extension[] = $this->types_extension;
                            $plugin_id[] = $plugins_elements_totaux_fichiers[2][$this->decoupage_structurel][$key][$key2][$key3];
                        }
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
}