<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use \Core\model\modelManager\interfaces\DataBaseRequestsInterface;
use \Core\model\modelManager\interfaces\MetaDataManagerInterface;

class MetaDataManager implements MetaDataManagerInterface
{
    private $db;
    private static $metaDataPrepare;
    private static $metaDataExecute;

    public function __construct(DataBaseRequestsInterface $db
            )
    {
        $this->db = $db;
    }

    private function metaDisplayPrepare()
    {
        if (empty(self::$metaDataPrepare)) {
            self::$metaDataPrepare = $this->db->prepare('SELECT
                donnees_structure_id,donnees_structure_fichier,donnees_structure_url,donnees_structure_titre_meta,
                donnees_structure_description_meta,pays_langues_abrege,
                donnees_structure_etat,donnees_structure_etat_indexation
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_groupe = (SELECT donnees_structure_groupe FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url AND pays_langues_abrege = :pays_langues_abrege)');
        }
        return self::$metaDataPrepare;
    }

    public function metaDataExecute($slugName,$countryLanguage)
    {
        if (empty(self::$metaDataExecute)) {
            $attributes = array(
                'donnees_structure_url' => $slugName,
                'pays_langues_abrege' => $countryLanguage
            );
            self::$metaDataExecute = $this->db->execute($this->metaDisplayPrepare(), $attributes);
        }
        return self::$metaDataExecute;
    }
}