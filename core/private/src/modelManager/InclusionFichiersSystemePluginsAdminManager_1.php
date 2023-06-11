<?php
declare(strict_types=1);
namespace Core\private\src\modelManager ;

use \Core\private\src\modelManager\InclusionFichiersSystemPluginsAdminManagerInterface ;
use \Core\hybrid\src\model\DataBaseRequestsInterface ;
use \Core\hybrid\src\model\DataBaseRequestsPDO ;

class InclusionFichiersSystemePluginsAdminManager implements InclusionFichiersSystemPluginsAdminManagerInterface
{
    private int $etat = 1;

    private static $plugins_elements_totaux_prepare;
    private static $elementsPluginAdminPluginManagerPrepare;
    private static $elementsTotauxAdminPrepare;
    private static $elementsPluginAdapteAdminPrepare;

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

    private function elementsPluginAdminManagerPrepare()
    {
        if(empty(self::$plugins_elements_totaux_prepare))
        {
            self::$plugins_elements_totaux_prepare = self::getDbInstance()->prepare('SELECT DISTINCT plugins_elements_id,
            plugins_elements_chemin, plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
            plugins_elements_sous_decoupage,plugins_elements_ordre,plugins_elements_plugin
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
            LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
            WHERE plugins_elements_site = :plugins_elements_site AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
            plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND
            plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC');
        }
            return self::$plugins_elements_totaux_prepare;
    }

    public function elementsPluginAdminManager($partie_site,$decoupage_structurel,$types_extension)
    {
        $plugins_elements_totaux_prepare=self::elementsPluginAdminManagerPrepare();

        $attributes = array(
            'plugins_elements_site'=>$partie_site,
            'plugins_elements_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_types_extension'=>$types_extension,
            'plugins_elements_etat'=>$this->etat,
            'plugins_etat'=>$this->etat
            );
        $plugins_elements_totaux = self::getDbInstance()->execute($plugins_elements_totaux_prepare,$attributes);

        return $plugins_elements_totaux;
    }

    private function elementsPluginAdminPluginManagerPrepare()
    {
        if(empty(self::$elementsPluginAdminPluginManagerPrepare))
        {
            self::$elementsPluginAdminPluginManagerPrepare = self::getDbInstance()->prepare('SELECT DISTINCT plugins_elements_id,
            plugins_elements_chemin, plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
            plugins_elements_sous_decoupage,plugins_elements_ordre,plugins_elements_plugin
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
            LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
            WHERE plugins_elements_site = :plugins_elements_site AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
            plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND
            plugins_etat = :plugins_etat AND plugins_id = :plugins_id
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC');
        }
            return self::$elementsPluginAdminPluginManagerPrepare;
    }

    public function elementsPluginAdminPluginManager($partie_site,$decoupage_structurel,$types_extension,$pluginId)
    {
        $elementsPluginAdminPluginManagerPrepare=self::elementsPluginAdminPluginManagerPrepare();

        $attributes = array(
            'plugins_elements_site'=>$partie_site,
            'plugins_elements_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_types_extension'=>$types_extension,
            'plugins_elements_etat'=>$this->etat,
            'plugins_etat'=>$this->etat,
            'plugins_id'=>$pluginId
            );
        $plugins_elements_totaux = self::getDbInstance()->execute($elementsPluginAdminPluginManagerPrepare,$attributes);

        return $plugins_elements_totaux;
    }

    private function elementsTotauxAdminPrepare()
    {
        if(empty(self::$elementsTotauxAdminPrepare))
        {
            self::$elementsTotauxAdminPrepare = self::getDbInstance()->prepare('SELECT plugins_elements_id,
            plugins_elements_decoupage_structurel,plugins_elements_sous_decoupage,plugins_elements_chemin,plugins_elements_caracteristique,
            plugins_elements_types_extension,plugins_elements_ordre,plugins_elements_sous_decoupage,plugins_id,plugins_type,plugins_elements_plugin
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site = :plugins_elements_site AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat AND plugins_type = :plugins_type
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC');
        }
            return self::$elementsTotauxAdminPrepare;
    }

    public function elementsTotauxAdmin($partie_site,$decoupage_structurel,$types_extension)
    {   
        $elementsTotauxAdminPrepare=self::elementsTotauxAdminPrepare();
        $type = 1;
        $attributes = array(
            'plugins_elements_decoupage_structurel'=>$decoupage_structurel,
            'plugins_elements_site'=>$partie_site,
            'plugins_elements_types_extension'=>$types_extension,
            'plugins_elements_etat'=>$this->etat,
            'plugins_etat'=>$this->etat,
            'plugins_type'=>$type
            );
        $plugins_elements_totaux = self::getDbInstance()->execute($elementsTotauxAdminPrepare,$attributes);

        unset($decoupage_structurel);
        unset($partie_site);
        unset($types_extension);
        return $plugins_elements_totaux;
    }

    private function elementsPluginAdapteAdminPrepare()
    {
        if(empty(self::$elementsPluginAdapteAdminPrepare))
        {
            self::$elementsPluginAdapteAdminPrepare = self::getDbInstance()->prepare('SELECT plugins_elements_id,plugins_elements_id,plugins_elements_chemin, plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
            plugins_elements_sous_decoupage,plugins_elements_types_extension,plugins_elements_caracteristique,plugins_elements_ordre,plugins_elements_sous_decoupage,plugins_elements_plugin
        FROM plugins_elements
        LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        WHERE plugins_elements_plugin = :plugins_elements_plugin AND plugins_elements_site = :plugins_elements_site AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
        plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
        ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC');
        }
            return self::$elementsPluginAdapteAdminPrepare;
    }

    public function elementsPluginsAdminManager($partie_site,$decoupage_structurel,$types_extension,$plugin_id)
    {
        $elementsPluginAdapteAdminPrepare = self::elementsPluginAdapteAdminPrepare($decoupage_structurel,$types_extension);

        $attributes['plugins_elements_site'] = $partie_site;
        $attributes['plugins_elements_decoupage_structurel'] = $decoupage_structurel;
        $attributes['plugins_elements_types_extension'] = $types_extension;
        $attributes['plugins_elements_etat'] = $this->etat;
        $attributes['plugins_etat'] = $this->etat;
        $attributes['plugins_elements_plugin'] = $plugin_id;

        $plugins_elements=self::getDbInstance()->execute($elementsPluginAdapteAdminPrepare,$attributes);

        return $plugins_elements;
    }
}