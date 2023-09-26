<?php
declare(strict_types=1);
namespace Core\publics\src\model\classes ;

use \Core\publics\src\modelManager\interfaces\InclusionFichiersSystemePluginsManagerInterface ;
use \Core\publics\src\modelManager\classes\InclusionFichiersSystemePluginsManager ;
use \Core\hybrid\src\model\interfaces\PluginsInterface ;
use \Core\hybrid\src\model\classes\Plugins ;

class InclusionFichiersSystemePlugins
{
    private $inclusion_fichiers_systeme_plugins;
    private $plugins;

    private $sitePart;
    private int $structuralCutting;
    private int $typesExtension;
    private $url;
    private $affichage_multiple;

    public function __construct()
    {
    }
    
    //debut getters
    public function setUrl($url)
    {
	$this->url=$url;
    }
    
    public function setPartieSite($sitePart)
    {
        $sitePart = $sitePart.=",3";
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
    
    public function setMultipleShow($affichage_multiple)
    {
        $this->affichage_multiple=$affichage_multiple;
    }
    //fin getters

    public function setInclusionFichiersSystemePlugins(InclusionFichiersSystemePluginsManagerInterface $inclusion_fichiers_systeme_plugins)
    {
        $this->inclusion_fichiers_systeme_plugins=$inclusion_fichiers_systeme_plugins;
        return $this->inclusion_fichiers_systeme_plugins;
    }

    public function getInclusionFichiersSystemePlugins()
    {
        return self::setInclusionFichiersSystemePlugins(new InclusionFichiersSystemePluginsManager);
    }

    public function pluginsInterface(PluginsInterface $plugins)
    {
        $this->plugins=$plugins;
        return $this->plugins;
    }

    public function plugins()
    {
        return self::pluginsInterface(new Plugins);
    }

    public function PluginsId()
    {
        return self::plugins()->getPluginsId();
    }

    private function setElementsTotaux()
    {
        return $this->getInclusionFichiersSystemePlugins()->elementsTotaux($this->sitePart,$this->structuralCutting,$this->typesExtension);
    }

    private function setElementsAdapte()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsPluginsManager($this->sitePart,$this->structuralCutting,$this->typesExtension);
    }

    public function getElementsTotaux()
    {
        $pluginId = self::PluginsId();
        $explodePlugin = explode(',',$pluginId);
        unset($pluginId);

        $totalElementsPlugins = self::setElementsTotaux();

        foreach($totalElementsPlugins as $totalElementsPluginsDatas)
        {
            if(in_array($totalElementsPluginsDatas->plugins_id,$explodePlugin) OR $totalElementsPluginsDatas->plugins_elements_caracteristique == 1 OR $totalElementsPluginsDatas->plugins_type == 1)
            {
                if($totalElementsPluginsDatas->plugins_elements_decoupage_structurel != '' && $totalElementsPluginsDatas->plugins_elements_decoupage_structurel == $this->url)
                {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                }
                elseif($totalElementsPluginsDatas->plugins_elements_decoupage_structurel == '')
                {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                }
            }
        }

        unset($explodePlugin);

        if(empty($pluginsTotalElementsFiles))
        {
            $pluginsTotalElementsFiles = null;
        }

        return $pluginsTotalElementsFiles;
    }

    public function elementsPluginAdapte()
    {
        $plugins_elements = self::setElementsAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            if($plugins_elements_d->plugins_elements_decoupage_structurel != '' && $plugins_elements_d->plugins_elements_decoupage_structurel == $this->url)
            {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
            elseif($plugins_elements_d->plugins_elements_decoupage_structurel == '')
            {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
        }
        if(empty($pluginsTotalElementsFiles))
        {
            $pluginsTotalElementsFiles=null;
        }
        return $pluginsTotalElementsFiles;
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
        $pluginId = self::PluginsId();
        $explodePlugin = explode(',',$pluginId);
        unset($pluginId);

        $totalElementsPlugins = self::setElementsTotaux();

        foreach($totalElementsPlugins as $totalElementsPluginsDatas)
        {
            if(in_array($totalElementsPluginsDatas->plugins_id,$explodePlugin) OR $totalElementsPluginsDatas->plugins_elements_caracteristique == 1 OR $totalElementsPluginsDatas->plugins_type == 1)
            {
                if($totalElementsPluginsDatas->plugins_elements_url != '' && $totalElementsPluginsDatas->plugins_elements_url == $this->url)
                {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                }
                elseif($totalElementsPluginsDatas->plugins_elements_url == '')
                {
                    $pluginsTotalElementsFiles[0][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_chemin;
                    $pluginsTotalElementsFiles[1][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_types_extension;
                    $pluginsTotalElementsFiles[2][$totalElementsPluginsDatas->plugins_elements_decoupage_structurel][$totalElementsPluginsDatas->plugins_elements_sous_decoupage][$totalElementsPluginsDatas->plugins_elements_ordre] = $totalElementsPluginsDatas->plugins_elements_load;
                }
            }

        }
        unset($explodePlugin);
        $plugins_elements = self::setElementsAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            if($plugins_elements_d->plugins_elements_url != '' && $plugins_elements_d->plugins_elements_url == $this->url)
            {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
            elseif($plugins_elements_d->plugins_elements_url == '')
            {
                $pluginsTotalElementsFiles[0][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_chemin;
                $pluginsTotalElementsFiles[1][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_types_extension;
                $pluginsTotalElementsFiles[2][$plugins_elements_d->plugins_elements_decoupage_structurel][$plugins_elements_d->plugins_elements_sous_decoupage][$plugins_elements_d->plugins_elements_ordre] = $plugins_elements_d->plugins_elements_load;
            }
        }

        if(empty($pluginsTotalElementsFiles))
        {
            $pluginsTotalElementsFiles = null;
        }

        return $pluginsTotalElementsFiles;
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

    private function elementsPluginTrie()
    {
        $pluginsTotalElementsFiles = self::elementsPluginFusion();

        if(!empty($pluginsTotalElementsFiles))
        {
            if(is_array($pluginsTotalElementsFiles))
            {
                ksort($pluginsTotalElementsFiles);
            }
        }
        return $pluginsTotalElementsFiles;
    }
    public function elementsPlugin()
    {
        $pluginsTotalElementsFiles=self::elementsPluginTrie();

        if(!empty($pluginsTotalElementsFiles[0][$this->structuralCutting]))
        {
            foreach($pluginsTotalElementsFiles[0][$this->structuralCutting] as $key=>$value)
            {
                foreach($value as $key2=>$value2)
                {
                    if($pluginsTotalElementsFiles[1][$this->structuralCutting][$key][$key2] == 2 && $this->typesExtension == 2)
                    {
                        $valeur_finale[] = $value2;
                        $typesExtension[] = $this->typesExtension;
                        $load[] = $pluginsTotalElementsFiles[2][$this->structuralCutting][$key][$key2];
                    }
                    elseif($pluginsTotalElementsFiles[1][$this->structuralCutting][$key][$key2] == 3 && $this->typesExtension == 3)
                    {
                        $valeur_finale[] = $value2;
                        $typesExtension[] = $this->typesExtension;
                    }
                }
            }

            unset($pluginsTotalElementsFiles);
            unset($value2);
            unset($key);
            unset($key2);
            unset($value);
        }
        if(empty($valeur_finale))
        {
            $valeur_finale = NULL;
        }
        if(empty($typesExtension))
        {
            $typesExtension = NULL;
        }
        if(empty($load))
        {
            $load = NULL;
        }

        return [$valeur_finale,$typesExtension,$load];
    }
}