<?php
declare(strict_types=1);

interface InclusionFichiersSystemePluginsManagerInterface
{
    //public function langueSelectionneeNb($debut_url);
}

class InclusionFichiersSystemePluginsManager2 extends PluginsManager implements InclusionFichiersSystemePluginsManagerInterface
{
	private int $etat = 1;
    private int $types_sous_extension = 0;
    private int $plugin = 0;
    public string $langue_pays_abrege = '';
    public int $affichage_multiple = 0;

    private static $plugins_elements_totaux;
    private static $plugins_elements_adapte;

    public function __construct()
    {
    }

    private function setDbInstance(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance=$dbInstance;
        return $this->dbInstance;
    }

    protected function getDbInstance()
    {
        return self::setDbInstance(new DataBaseRequestsPDO);
    }

    private function setGestionUrlTitre(GestionUrlTitreInterface $gestion_url_titre)
    {
        $this->gestion_url_titre=$gestion_url_titre;
        return $this->gestion_url_titre;
    }

    protected function getGestionUrlTitre()
    {
        return self::setGestionUrlTitre(new GestionUrlTitre);
    }

    public function setLangueSelectionnee(LangueSelectionneeInterface $langueSelectionnee)
    {
        $this->langueSelectionnee=$langueSelectionnee;
        return $this->langueSelectionnee;
    }

    public function getLangueSelectionnee()
    {
        return self::setLangueSelectionnee(new LangueSelectionnee);
    }

    public function langueAbrege()
    {
        return self::getLangueSelectionnee()->langueSelectionneePaysLanguesAbregeDisplay();
    }

    public function getNbTitre()
    {
        return self::getGestionUrlTitre()->nbTitre();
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

    public function getPluginsId()
    {
        return self::getPlugins()->getPluginsId();
    }

    public function getPluginsNb()
    {
        return self::getPlugins()->getPluginsNb();
    }



    private function elementsTotauxPrepare()
    {
        if(empty(self::$plugins_elements_totaux))
        {
            self::$plugins_elements_totaux = self::getDbInstance()->prepare('SELECT 
                plugins_elements_id,plugins_elements_decoupage_structurel,plugins_elements_sous_decoupage,
                plugins_elements_chemin,plugins_elements_caracteristique,plugins_elements_types_extension,plugins_elements_ordre,
                plugins_elements_sous_decoupage,plugins_elements_load,plugins_elements_url,
                plugins_id,plugins_type
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_plugin IN (SELECT plugins_id
            FROM plugins_elements LEFT JOIN plugins ON plugins_elements_plugin = plugins_id WHERE plugins_type = 1
            OR plugins_elements_caracteristique = 1)
            AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site = :plugins_elements_site AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC');
        }
            return self::$plugins_elements_totaux;
    }

    public function elementsTotaux($partie_site,$decoupage_structurel,$types_extension)
    {   
        $plugins_elements_totaux_prepare=self::elementsTotauxPrepare();

        $attributes = array(
            'plugins_elements_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_site'=>$partie_site,
            'plugins_elements_types_extension'=>$types_extension,
            'plugins_elements_etat'=>$this->etat,
            'plugins_etat'=>$this->etat
            );
        $plugins_elements_totaux = self::getDbInstance()->execute($plugins_elements_totaux_prepare,$attributes);
       
        unset($decoupage_structurel);
        unset($partie_site);
        unset($types_extension);
        return $plugins_elements_totaux;
    }

    private function elementsPluginAdaptePrepare($decoupage_structurel,$types_extension)
    {
        if(empty(self::$plugins_elements_adapte))
        {
            $plugin_id=self::getPluginsId();
            //print_r($plugin_id);
            $nb_titre=self::getNbTitre();

            if($nb_titre == 1 && $decoupage_structurel==15 && $this->types_sous_extension==1)
            {
                $plugin_id=self::getPluginDefault();
            }
            
            //[$nb_total_plugins,$plugin_id] = self::verificationPluginsManager();
            $nb_total_plugins=self::getPluginsNb();

        if($nb_total_plugins == 1)
        {
            $variable_requete = 'plugins_elements_plugin = :plugins_elements_plugin AND';
        }
        elseif($nb_total_plugins >1)
        {
            $variable_requete = 'plugins_elements_plugin IN ('.$plugin_id.') AND';
        }
        else
        {
            $variable_requete = 'plugins_elements_plugin = :plugins_elements_plugin AND';
        }
            self::$plugins_elements_adapte = self::getDbInstance()->prepare('SELECT
                plugins_elements_id,plugins_elements_id,plugins_elements_chemin, plugins_elements_types_extension,
                plugins_elements_decoupage_structurel,plugins_elements_caracteristique,plugins_elements_sous_decoupage,
                plugins_elements_types_extension,plugins_elements_caracteristique,plugins_elements_ordre,
                plugins_elements_sous_decoupage,plugins_elements_load,plugins_elements_url
        FROM plugins_elements
        LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        WHERE '.$variable_requete.' plugins_elements_site = :plugins_elements_site AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
        plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC');
        }
            return self::$plugins_elements_adapte;
    }

    public function elementsPluginsManager($partie_site,$decoupage_structurel,$types_extension)
    {
        $plugins_elements_prepare_manager = self::elementsPluginAdaptePrepare($decoupage_structurel,$types_extension);
        $plugin_id=self::getPluginsId();
        $nb_total_plugins=self::getPluginsNb();
        $langue_pays_abrege=self::langueAbrege();

        $attributes['plugins_elements_site'] = $partie_site;
        $attributes['plugins_elements_decoupage_structurel'] = $decoupage_structurel;
        $attributes['plugins_elements_types_extension'] = $types_extension;
        $attributes['pays_langues_abrege'] = $langue_pays_abrege;
        $attributes['plugins_elements_etat'] = $this->etat;
        $attributes['plugins_etat'] = $this->etat;
        //echo ''.$partie_site.' '.$decoupage_structurel.' '.$types_extension.' '.$langue_pays_abrege.' '.$this->etat.'<br/>';
        if($nb_total_plugins == 1 OR $nb_total_plugins == 0 OR (!empty($this->plugin)))
        {
            $attributes['plugins_elements_plugin'] = $plugin_id;
        }
        
        //echo'<p>deb<br/>';
        $plugins_elements=self::getDbInstance()->execute($plugins_elements_prepare_manager,$attributes);
        //echo'<br/>fin</p>';

        unset($variable_requete);
        unset($plugin_id);

        return $plugins_elements;
    }
}