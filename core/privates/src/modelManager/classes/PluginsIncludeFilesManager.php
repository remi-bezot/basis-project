<?php

declare(strict_types=1);

namespace Core\privates\src\modelManager\classes;

use \Core\privates\src\modelManager\interfaces\PluginsIncludeFilesManagerInterface;
//use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;

class PluginsIncludeFilesManager implements PluginsIncludeFilesManagerInterface
{
    //use DataBaseRequestsPDOTrait;

    private int $status = 1;
    private static $plugins_elements_totaux_prepare;
    private static $elementsPluginAdminPluginManagerPrepare;
    private static $elementsTotauxAdminPrepare;
    private static $elementsPluginAdapteAdminPrepare;

    private function elementsPluginAdminManagerPrepare($sitePart)
    {
        if (empty(self::$plugins_elements_totaux_prepare)) {
            self::$plugins_elements_totaux_prepare = self::getDbInstance()->prepare("SELECT DISTINCT plugins_elements_id,
            plugins_elements_chemin, plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
            plugins_elements_sous_decoupage,plugins_elements_ordre,plugins_elements_plugin,plugins_elements_site
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
            LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
            WHERE plugins_elements_site IN($sitePart) AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
            plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND
            plugins_etat = :plugins_etat
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC");
        }
        return self::$plugins_elements_totaux_prepare;
    }

    public function elementsPluginAdminManager($sitePart, $decoupage_structurel, $types_extension)
    {
        $plugins_elements_totaux_prepare = self::elementsPluginAdminManagerPrepare($sitePart);

        $attributes = array(
            'plugins_elements_decoupage_structurel' => $decoupage_structurel,
            'plugins_elements_types_extension' => $types_extension,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status
        );
        $plugins_elements_totaux = self::execute($plugins_elements_totaux_prepare, $attributes);

        return $plugins_elements_totaux;
    }

    private function elementsPluginAdminPluginManagerPrepare($sitePart)
    {
        if (empty(self::$elementsPluginAdminPluginManagerPrepare)) {
            self::$elementsPluginAdminPluginManagerPrepare = self::getDbInstance()->prepare("SELECT DISTINCT plugins_elements_id,
            plugins_elements_chemin, plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
            plugins_elements_sous_decoupage,plugins_elements_ordre,plugins_elements_plugin,plugins_elements_site
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
            LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
            WHERE plugins_elements_site IN($sitePart) AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
            plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND
            plugins_etat = :plugins_etat AND plugins_id = :plugins_id
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC");
        }
        return self::$elementsPluginAdminPluginManagerPrepare;
    }

    public function elementsPluginAdminPluginManager($sitePart, $decoupage_structurel, $types_extension, $pluginId)
    {
        $elementsPluginAdminPluginManagerPrepare = self::elementsPluginAdminPluginManagerPrepare($sitePart);

        $attributes = array(
            'plugins_elements_decoupage_structurel' => $decoupage_structurel,
            'plugins_elements_types_extension' => $types_extension,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status,
            'plugins_id' => $pluginId
        );
        $plugins_elements_totaux = self::execute($elementsPluginAdminPluginManagerPrepare, $attributes);

        return $plugins_elements_totaux;
    }

    private function elementsTotauxAdminPrepare($sitePart)
    {
        if (empty(self::$elementsTotauxAdminPrepare)) {
            self::$elementsTotauxAdminPrepare = self::getDbInstance()->prepare("SELECT plugins_elements_id,
            plugins_elements_decoupage_structurel,plugins_elements_sous_decoupage,plugins_elements_chemin,plugins_elements_caracteristique,
            plugins_elements_types_extension,plugins_elements_ordre,plugins_elements_sous_decoupage,plugins_id,plugins_type,plugins_elements_plugin,plugins_elements_site
            FROM plugins_elements
            LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
            WHERE plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel
            AND plugins_elements_site IN($sitePart) AND plugins_elements_types_extension = :plugins_elements_types_extension
            AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat AND plugins_type = :plugins_type
            ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC");
        }
        return self::$elementsTotauxAdminPrepare;
    }

    public function elementsTotauxAdmin($sitePart, $decoupage_structurel, $types_extension)
    {
        $elementsTotauxAdminPrepare = self::elementsTotauxAdminPrepare($sitePart);
        $type = 1;
        $attributes = array(
            'plugins_elements_decoupage_structurel' => $decoupage_structurel,
            'plugins_elements_types_extension' => $types_extension,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status,
            'plugins_type' => $type
        );
        $plugins_elements_totaux = self::execute($elementsTotauxAdminPrepare, $attributes);

        unset($decoupage_structurel);
        unset($sitePart);
        unset($types_extension);
        return $plugins_elements_totaux;
    }

    private function elementsPluginAdapteAdminPrepare($sitePart)
    {
        if (empty(self::$elementsPluginAdapteAdminPrepare)) {
            self::$elementsPluginAdapteAdminPrepare = self::getDbInstance()->prepare("SELECT plugins_elements_id,plugins_elements_id,plugins_elements_chemin,
                plugins_elements_types_extension,plugins_elements_decoupage_structurel,plugins_elements_caracteristique,
            plugins_elements_sous_decoupage,plugins_elements_types_extension,plugins_elements_caracteristique,plugins_elements_ordre,plugins_elements_sous_decoupage,
            plugins_elements_plugin,plugins_elements_site
        FROM plugins_elements
        LEFT JOIN plugins ON plugins_elements_plugin = plugins_id
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_elements_plugin
        LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
        WHERE plugins_elements_plugin = :plugins_elements_plugin AND plugins_elements_site IN($sitePart) AND plugins_elements_decoupage_structurel = :plugins_elements_decoupage_structurel AND
        plugins_elements_types_extension = :plugins_elements_types_extension AND plugins_elements_etat = :plugins_elements_etat AND plugins_etat = :plugins_etat
        ORDER BY plugins_elements_decoupage_structurel ASC,plugins_elements_sous_decoupage ASC,plugins_elements_ordre ASC");
        }
        return self::$elementsPluginAdapteAdminPrepare;
    }

    public function elementsPluginsAdminManager($sitePart, $decoupage_structurel, $types_extension, $pluginId)
    {
        $elementsPluginAdapteAdminPrepare = self::elementsPluginAdapteAdminPrepare($sitePart);

        $attributes = array(
            'plugins_elements_decoupage_structurel' => $decoupage_structurel,
            'plugins_elements_types_extension' => $types_extension,
            'plugins_elements_etat' => $this->status,
            'plugins_etat' => $this->status,
            'plugins_elements_plugin' => $pluginId
        );

        $plugins_elements = self::execute($elementsPluginAdapteAdminPrepare, $attributes);

        return $plugins_elements;
    }
}