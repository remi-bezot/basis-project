<?php
declare(strict_types=1);

interface InclusionFichiersSystemePluginsManagerInterface
{
    //public function langueSelectionneeNb($debut_url);
}

class InclusionFichiersSystemePluginsManager extends PluginsManager implements InclusionFichiersSystemePluginsManagerInterface
{
	private int $etat = 1;
    private int $defaut = 1;
    private int $plugin_id2 = 0;
    private int $types_sous_extension = 0;
    private int $plugin = 0;
    private int $partie_site;
    //private int $decoupage_structurel;
    private int $types_extension;
    public string $langue_pays_abrege = '';
    public int $affichage_multiple = 0;

    private static $plugins_elements_totaux;

    public function __construct(DataBaseRequestsInterface $db)
    {
        $this->db=$db;
    }
    /*
    private function elementsTotauxPrepare()
    {
        if(empty(self::$plugins_elements_totaux))
        {
            //$db = PDO2::getInstance();

	        self::$plugins_elements_totaux = $this->db->prepare('SELECT plugins_elements_id,plugins_elements_decoupage_structurel,plugins_elements_sous_decoupage,plugins_elements_chemin,plugins_elements_caracteristique,
            plugins_elements_types_extension,plugins_elements_ordre,plugins_elements_sous_decoupage,plugins_id,plugins_type
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_plugin IN (SELECT plugins_id
            FROM plugins_elements LEFT JOIN plugins ON plugins_elements_plugin = plugins_id WHERE plugins_type = 1 OR plugins_elements_caracteristique = 1)
            AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site = :plugins_elements_site AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC',);
        }
            return self::$plugins_elements_totaux;
    }
    */

	public function elementsTotaux($plugin_id,$decoupage_structurel,$partie_site,$types_extension)
    {
        $attributes = '';

        if(empty(self::$plugins_elements_totaux))
        {
            //$db = PDO2::getInstance();

	        //self::$plugins_elements_totaux = $this->db->prepare();
            $plugins_elements_totaux = self::$plugins_elements_totaux;
        }
        else
        {
            $plugins_elements_totaux = self::$plugins_elements_totaux;
        }

        $attributes[] = array(':plugins_elements_decoupage_structurel',$decoupage_structurel,PDO::PARAM_INT);
        $attributes[] = array(':plugins_elements_site',$partie_site,PDO::PARAM_INT);
        $attributes[] = array(':plugins_elements_types_extension',$types_extension,PDO::PARAM_INT);
        $attributes[] = array(':plugins_elements_etat',$this->etat,PDO::PARAM_INT);
        $attributes[] = array(':plugins_etat',$this->etat,PDO::PARAM_INT);
    
        $this->db->execute('SELECT plugins_elements_id,plugins_elements_decoupage_structurel,plugins_elements_sous_decoupage,plugins_elements_chemin,plugins_elements_caracteristique,
            plugins_elements_types_extension,plugins_elements_ordre,plugins_elements_sous_decoupage,plugins_id,plugins_type
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_plugin IN (SELECT plugins_id
            FROM plugins_elements LEFT JOIN plugins ON plugins_elements_plugin = plugins_id WHERE plugins_type = 1 OR plugins_elements_caracteristique = 1)
            AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site = :plugins_elements_site AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC',$attributes);

        unset($decoupage_structurel);
        unset($partie_site);
        unset($types_extension);

        $explode_plugin = explode(',',$plugin_id);
        unset($plugin_id);

        while($plugins_elements_totaux_d = $plugins_elements_totaux->fetch(PDO::FETCH_ASSOC))
        {
            if(in_array($plugins_elements_totaux_d['plugins_id'],$explode_plugin) OR $plugins_elements_totaux_d['plugins_elements_caracteristique'] == 1 OR $plugins_elements_totaux_d['plugins_type'] == 1)
            {
                $plugins_elements_totaux_fichiers[0][$plugins_elements_totaux_d['plugins_elements_decoupage_structurel']][$plugins_elements_totaux_d['plugins_elements_sous_decoupage']][$plugins_elements_totaux_d['plugins_elements_ordre']] = $plugins_elements_totaux_d['plugins_elements_chemin'];
                $plugins_elements_totaux_fichiers[1][$plugins_elements_totaux_d['plugins_elements_decoupage_structurel']][$plugins_elements_totaux_d['plugins_elements_sous_decoupage']][$plugins_elements_totaux_d['plugins_elements_ordre']] = $plugins_elements_totaux_d['plugins_elements_types_extension'];
            }
        }
        $plugins_elements_totaux->closeCursor();
        unset($explode_plugin);

        if(empty($plugins_elements_totaux_fichiers))
        {
            $plugins_elements_totaux_fichiers = null;
        }

        return $plugins_elements_totaux_fichiers;
    }

    public function elementsPluginExecute($nb_titre,$titre_explode,$decoupage_structurel,$partie_site,$types_extension)
    {
        //var_dump(parent::setLangueSelectionnee(new LangueSelectionnee()));

        [$nb_total_plugins,$plugin_id] = self::verificationPlugins($nb_titre,$titre_explode,$this->langue_pays_abrege);

        $plugins_elements_totaux_fichiers = self::elementsTotaux($plugin_id,$decoupage_structurel,$partie_site,$types_extension);

        if($nb_titre == 1 && $decoupage_structurel==15 && $this->types_sous_extension==1)
        {
            $plugin_id=self::pluginParDefaut();
        }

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
        //$db = PDO2::getInstance();

        
        $attributes[] = array(':plugins_elements_site',$partie_site,PDO::PARAM_INT);
        $attributes[] = array(':plugins_elements_decoupage_structurel',$decoupage_structurel,PDO::PARAM_INT);
        $attributes[] = array(':plugins_elements_types_extension',$types_extension,PDO::PARAM_INT);
        $attributes[] = array(':pays_langues_abrege',$this->langue_pays_abrege,PDO::PARAM_STR);
        $attributes[] = array(':plugins_elements_etat',$this->etat,PDO::PARAM_INT);
        $attributes[] = array(':plugins_etat',$this->etat,PDO::PARAM_INT);
        
        if($nb_total_plugins == 1 OR $nb_total_plugins == 0 OR (!empty($this->plugin)))
        {
            $attributes[] = array(':plugins_elements_plugin',$plugin_id,PDO::PARAM_INT);
        }

        //$plugins_elements = $db->prepare();
        
        $plugins_elements->execute('SELECT plugins_elements_id,plugins_elements_id,plugins_elements_chemin, plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
		plugins_elements_sous_decoupage,plugins_elements_types_extension,plugins_elements_caracteristique,plugins_elements_ordre,plugins_elements_sous_decoupage
        FROM plugins_elements
        LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        WHERE '.$variable_requete.' plugins_elements_site = :plugins_elements_site AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
        plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_ordre ASC,plugins_elements_sous_decoupage ASC',$attributes);
        unset($variable_requete);
        unset($plugin_id);

        return [$plugins_elements,$plugins_elements_totaux_fichiers];
    }
}