<?php
declare(strict_types=1);

namespace Core\privates\src\model\classes ;

use \Core\privates\src\modelManager\interfaces\InclusionFichiersSystemPluginsAdminCssManagerInterface ;
use \Core\privates\src\modelManager\classes\InclusionFichiersSystemePluginsCssAdminManager ;
use \Core\hybrid\src\model\interfaces\PluginsInterface ;
use \Core\hybrid\src\model\classes\Plugins ;

class InclusionFichiersSystemePluginsCssAdmin
{
    private $inclusion_fichiers_systeme_plugins;

    private $partie_site;
    private int $decoupage_structurel;
    private int $types_extension;
    private $countryLangageAbbreviated;
    private $plugins;
    private $plugins_id;

    public function __construct()
    {
    }

    public function setPlugins(PluginsInterface $plugins)
    {
        $this->plugins=$plugins;
        return $this->plugins;
    }
    
    public function setPartieSite($partie_site)
    {
        $partie_site = $partie_site.=",3";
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

    public function setPluginsId($plugins_id)
    {
        $this->plugins_id=$plugins_id;
    }
    
    public function setLanguePaysAbrege($countryLangageAbbreviated)
    {
        $this->countryLangageAbbreviated=$countryLangageAbbreviated;
    }

    public function setInclusionFichiersSystemePlugins(InclusionFichiersSystemPluginsAdminCssManagerInterface $inclusion_fichiers_systeme_plugins)
    {
        $this->inclusion_fichiers_systeme_plugins=$inclusion_fichiers_systeme_plugins;
        return $this->inclusion_fichiers_systeme_plugins;
    }

    public function getInclusionFichiersSystemePlugins()
    {
        return self::setInclusionFichiersSystemePlugins(new InclusionFichiersSystemePluginsCssAdminManager);
    }

    private function setElementsTotauxCss()
    {
       return self::getInclusionFichiersSystemePlugins()->elementsTotauxCssAdminManager($this->partie_site,$this->decoupage_structurel,$this->types_extension);
    }

    private function setElementsCssAdapte()
    {
        $elements = self::getInclusionFichiersSystemePlugins();
        $elements->setLanguePaysAbrege($this->countryLangageAbbreviated);
       return $elements->elementsPluginAdminCssManager($this->partie_site,$this->decoupage_structurel,$this->types_extension,$this->plugins_id);
    }

    public function getPlugins()
    {
        return self::setPlugins(new Plugins);
    }

    public function PluginsId()
    {
        return self::getPlugins()->getPluginsId();
    }

    private function elementsPluginAdminFusion()
    {
        $plugins_elements_totaux_css = self::setElementsTotauxCss();

        $explode_plugin = explode(',',self::PluginsId());

        foreach($plugins_elements_totaux_css as $plugins_elements_totaux_d)
        {
            if(in_array($plugins_elements_totaux_d->plugins_id,$explode_plugin) OR $plugins_elements_totaux_d->plugins_elements_css_caracteristique == 1 OR $plugins_elements_totaux_d->plugins_type == 1)
            {
                $plugins_elements_totaux_fichiers_css[0][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_chemin;
                $plugins_elements_totaux_fichiers_css[1][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->plugins_elements_css_types_extension;
                $plugins_elements_totaux_fichiers_css[2][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->media_nom;
                $plugins_elements_totaux_fichiers_css[3][$plugins_elements_totaux_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_totaux_d->plugins_elements_css_plugin][$plugins_elements_totaux_d->plugins_elements_css_ordre] = $plugins_elements_totaux_d->css_taille_variable;
            }
        }

        $plugins_elements = self::setElementsCssAdapte();

        foreach($plugins_elements as $plugins_elements_d)
        {
            $plugins_elements_totaux_fichiers_css[0][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_chemin;
            $plugins_elements_totaux_fichiers_css[1][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->plugins_elements_css_types_extension;
            $plugins_elements_totaux_fichiers_css[2][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->media_nom;
            $plugins_elements_totaux_fichiers_css[3][$plugins_elements_d->plugins_elements_css_decoupage_structurel][$plugins_elements_totaux_d->plugins_elements_css_site][$plugins_elements_d->plugins_elements_css_plugin][$plugins_elements_d->plugins_elements_css_ordre] = $plugins_elements_d->css_taille_variable;
        }

        return $plugins_elements_totaux_fichiers_css;
    }

    private function elementsPluginCssTrie()
    {
        $plugins_elements_totaux_fichiers_css=self::elementsPluginAdminFusion();

        if(!empty($plugins_elements_totaux_fichiers_css))
        {
            if(is_array($plugins_elements_totaux_fichiers_css))
            {
                ksort($plugins_elements_totaux_fichiers_css);
            }
        }

        return $plugins_elements_totaux_fichiers_css;
    }

    public function elementsPluginCssAdmin()
    {
        $plugins_elements_totaux_fichiers_css = self::elementsPluginCssTrie();

        if(!empty($plugins_elements_totaux_fichiers_css[0][$this->decoupage_structurel]))
        {
            
            foreach($plugins_elements_totaux_fichiers_css[0][$this->decoupage_structurel] as $key=>$valeur)
            {
                
                foreach($valeur as $key2=>$valeur2)
                {

                    foreach($valeur2 as $key3=>$value3)
                    {
                    if($plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2][$key3] != '' && $plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2][$key3] != '')
                    {
                        echo '<link rel="stylesheet" href="'.$value3.'" media="'.$plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2][$key3].' and '.$plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2][$key3].'"/>';
                    }
                    elseif($plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2][$key3] != '' && $plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2][$key3] == '')
                    {
                        echo '<link rel="stylesheet" href="'.$value3.'" media="'.$plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2][$key3].'"/>';
                    }
                    elseif($plugins_elements_totaux_fichiers_css[2][$this->decoupage_structurel][$key][$key2][$key3] == '' && $plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2][$key3] != '')
                    {
                        echo '<link rel="stylesheet" href="'.$value3.'" media="'.$plugins_elements_totaux_fichiers_css[3][$this->decoupage_structurel][$key][$key2][$key3].'"/>';
                    }
                    else
                    {
                        echo '<link rel="stylesheet" href="'.$value3.'"/>';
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