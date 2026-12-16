<?php

declare(strict_types=1);

namespace Core\privates\src\model\classes;

class GestionPlugins
{
    public int $status = 0;
    private $pluginId;

    public function __construct()
    {
        
    }

    public function setPluginId($pluginId)
    {
        if (is_int($pluginId)) {
            $this->pluginId = $pluginId;
        }
    }

    public function gestionPluginsAdministration($langue_pays_abrege)
    {
        $db = PDO2::getInstance();
        $retour = '';
        $requeteok = $db->prepare('SELECT plugins_id,plugins_traduction_mot
        FROM plugins
        LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_id
        LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
        WHERE plugins_etat = :plugins_etat AND pays_langues_abrege = :pays_langues_abrege');

        $requeteok->bindParam(':plugins_etat', $this->status, PDO::PARAM_INT);
        $requeteok->bindParam(':pays_langues_abrege', $langue_pays_abrege, PDO::PARAM_STR);

        $requeteok->execute();

        while ($donneeok = $requeteok->fetch(PDO::FETCH_ASSOC)) {
            if (empty($tableau_fichiers[$donneeok['plugins_id']])) {
                $retour .= '<form method="post" action="" name="formulaire_modules">
                <input type="hidden" name="action" value="gestion_pages" />
                <input type="hidden" name="type" value="' . $donneeok['plugins_id'] . '" />
                <input type="hidden" name="type_gestion_module" value="1" />
                <input type="submit" name="gestion_pages" value="' . $donneeok['plugins_traduction_mot'] . '" />
                </form>';
                $tableau_fichiers[$donneeok['plugins_id']] = 1;
            }
        }
        $requeteok->closeCursor();
        echo $retour;
    }

    private function pluginsObligatoires($pluginId)
    {
        return array_unique($pluginId);
    }

    public function pluginsObligatoiresCourant($pluginId, $pluginIdCourant)
    {
        $plugins = self::pluginsObligatoires($pluginId);
        echo $pluginIdCourant;
    }
}