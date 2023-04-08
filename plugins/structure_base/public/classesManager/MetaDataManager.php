<?php
declare(strict_types=1);

class MetaDataManager implements MetaDataManagerInterface
{
    private static $metaDataPrepare;

    public function __construct(DataBaseRequestsInterface $dbInstance)
    {
        $this->dbInstance = $dbInstance;
    }

    private function metaDisplayPrepare()
    {
        if(empty(self::$metaDataPrepare))
        {
            self::$metaDataPrepare = $this->dbInstance->prepare('SELECT donnees_structure_id,donnees_structure_fichier,
                donnees_structure_titre_meta,donnees_structure_description_meta,donnees_structure_titre_page,
                donnees_structure_message,donnees_structure_etat
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_groupe = (SELECT donnees_structure_groupe FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url
            AND pays_langues_abrege = :pays_langues_abrege)');
        }
        return self::$metaDataPrepare;
    }

    public function MetaDataDisplayExecute($urlTitle,$langageCountryAbbreviated)
    {
        $metaDataPrepare=self::metaDisplayPrepare();

        $attributes = array(
            'donnees_structure_url'=>$urlTitle,
            'pays_langues_abrege'=>$langageCountryAbbreviated
            );
        $metaDataDisplay = $this->dbInstance->execute($metaDataPrepare,$attributes);
        unset($urlTitle);
        unset($langageCountryAbbreviated);
        return $metaDataDisplay;
    }
}