<?php
declare(strict_types=1);

interface InclusionFichiersSystemePluginsCssManagerInterface
{
    //public function langueSelectionneeNb($debut_url);
}

class InclusionFichiersSystemePluginsCssManager extends PluginsManager implements InclusionFichiersSystemePluginsCssManagerInterface
{
	private int $etat = 1;
    private int $defaut = 1;
    private int $plugin_id2 = 0;
    public int $types_sous_extension = 0;
    private int $plugin = 0;
    public int $partie_site;
    //private int $decoupage_structurel;
    public int $types_extension;
    public string $langue_pays_abrege = '';
    public int $affichage_multiple = 0;

    private static $plugins_defaut;
    private static $plugins_verif;
    private static $plugins_elements_totaux;
    private static $plugins_elements_totaux_css;
    private static $plugins_elements_css_manager;

    public function __construct()
    {
        parent::setLangueSelectionnee(new LangueSelectionnee);

        $this->langue_pays_abrege=$this->langue_selectionnee->langueSelectionneePaysLanguesAbregeDisplay();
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

    public function getNbTitre()
    {
        return self::getGestionUrlTitre()->nbTitre();
    }

    private function elementsTotauxPrepareCssManager()
    {
        if(empty(self::$plugins_elements_totaux_css))
        {
	        self::$plugins_elements_totaux_css = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_decoupage_structurel,
            plugins_elements_css_sous_decoupage,plugins_elements_css_chemin,plugins_elements_css_caracteristique,
            plugins_elements_css_types_extension,plugins_elements_css_ordre,plugins_id,plugins_type,
            media_nom,css_taille_variable,plugins_elements_css_plugin
            FROM plugins_elements_css
            LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            LEFT JOIN media ON plugins_elements_css_media = media_id
            LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
            WHERE plugins_elements_css_plugin IN (SELECT plugins_id
            FROM plugins_elements_css LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
            WHERE plugins_type = 1 OR plugins_defaut = 1)
            AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel
            AND plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_types_extension = :plugins_elements_css_types_extension
            AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
            ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$plugins_elements_totaux_css;
    }

	public function elementsTotauxCssManager($partie_site,$decoupage_structurel,$types_extension)
    {
        $plugins_elements_totaux_css_prepare = self::elementsTotauxPrepareCssManager($partie_site,$decoupage_structurel,$types_extension);
        
        $attributes = array(
            'plugins_elements_css_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_css_site'=>$partie_site,
            'plugins_elements_css_types_extension'=>$types_extension,
            'plugins_elements_css_etat'=>$this->etat,
            'plugins_etat'=>$this->etat
            );
    
        $plugins_elements_totaux_css=self::getDbInstance()->execute($plugins_elements_totaux_css_prepare,$attributes);

        return $plugins_elements_totaux_css;
    }

    public function elementsPluginsCssPrepareManager($decoupage_structurel,$partie_site,$types_extension)
    {
        if(empty(self::$plugins_elements_css_manager))
        {
            $nb_titre=self::getNbTitre();
        [$nb_total_plugins,$plugin_id] = self::verificationPluginsManager();

        if($nb_titre == 0 && $decoupage_structurel==15)
        {
            $plugin_id=self::getPluginDefault();
        }

        if($nb_total_plugins == 1)
        {
            $variable_requete = 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
        }
        elseif($nb_total_plugins >1)
        {
            $variable_requete = 'plugins_elements_css_plugin IN ('.$plugin_id.') AND';
        }
        else
        {
            $variable_requete = 'plugins_elements_css_plugin = :plugins_elements_css_plugin AND';
        }

        if($nb_titre == 0)
        {
            $sous_requete = 'OR plugins_elements_css_caracteristique = 1';
        }
        else
        {
            $sous_requete = 'AND plugins_elements_css_caracteristique <> 1';  
        }

        self::$plugins_elements_css_manager = self::getDbInstance()->prepare('SELECT plugins_elements_css_id,plugins_elements_css_chemin,
        plugins_elements_css_types_extension,plugins_elements_css_decoupage_structurel,plugins_elements_css_caracteristique,
        plugins_elements_css_sous_decoupage,plugins_elements_css_types_extension,plugins_elements_css_ordre,media_nom,
        css_taille_variable,plugins_elements_css_plugin
        FROM plugins_elements_css
        LEFT JOIN plugins ON plugins_elements_css_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_css_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        LEFT JOIN media ON plugins_elements_css_media = media_id
        LEFT JOIN css_taille ON plugins_elements_css_css_taille = css_taille_id
        WHERE '.$variable_requete.' plugins_elements_css_site = :plugins_elements_css_site AND plugins_elements_css_decoupage_structurel = :plugins_elements_css_decoupage_structurel AND
        plugins_elements_css_types_extension = :plugins_elements_css_types_extension AND plugins_elements_css_etat = :plugins_elements_css_etat AND plugins_etat = :plugins_etat
        AND pays_langues_abrege = :pays_langues_abrege '.$sous_requete.' ORDER BY plugins_elements_css_decoupage_structurel ASC,plugins_elements_css_ordre ASC,plugins_elements_css_sous_decoupage ASC');
        }
        return self::$plugins_elements_css_manager;
    }

    public function elementsPluginsCssManager($partie_site,$decoupage_structurel,$types_extension)
    {
        $plugins_elements_css_prepare_manager = self::elementsPluginsCssPrepareManager($partie_site,$decoupage_structurel,$types_extension);
        [$nb_total_plugins,$plugin_id] = self::verificationPluginsManager();

        $attributes['plugins_elements_css_site'] = $partie_site;
        $attributes['plugins_elements_css_decoupage_structurel'] = $decoupage_structurel;
        $attributes['plugins_elements_css_types_extension'] = $types_extension;
        $attributes['pays_langues_abrege'] = $this->langue_pays_abrege;
        $attributes['plugins_elements_css_etat'] = $this->etat;
        $attributes['plugins_etat'] = $this->etat;

        if($nb_total_plugins == 1 OR $nb_total_plugins == 0 OR (!empty($this->plugin)))
        {
            $attributes['plugins_elements_css_plugin'] = $plugin_id;
        }

        $plugins_elements=self::getDbInstance()->execute($plugins_elements_css_prepare_manager,$attributes);
        /*
        echo'<pre>';
        print_r($plugins_elements);
        echo'</pre>';
        */
        return $plugins_elements;
    }
    /*
    public function elementsPluginCssExecuteManager($nb_titre,$titre_explode,$decoupage_structurel,$partie_site,$types_extension)
    {
        return [$plugins_elements,$plugins_elements_totaux_fichiers_css];

    }
    */
}