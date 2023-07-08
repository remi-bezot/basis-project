<?php
declare(strict_types=1);
namespace Core\publics\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Core\publics\src\modelManager\interfaces\MetaDataManagerInterface ;

class MetaDataManager implements MetaDataManagerInterface
{
    use DataBaseRequestsPDOTrait;

    private $countryLangageAbbreviated;
    private $urlTitle;

    private static $metaDataPrepare;

    public function setLanguePaysAbrege($countryLangageAbbreviated)
    {
        $this->countryLangageAbbreviated=$countryLangageAbbreviated;
    }

    public function setTitreUrl($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }

    private function metaDisplayPrepare()
    {
        if(empty(self::$metaDataPrepare))
        {
            self::$metaDataPrepare = self::getDbInstance()->prepare('SELECT
                donnees_structure_id,donnees_structure_fichier,donnees_structure_titre_meta,
                donnees_structure_description_meta,donnees_structure_titre_page,donnees_structure_message,
                donnees_structure_etat
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_groupe = (SELECT donnees_structure_groupe FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url
            AND pays_langues_abrege = :pays_langues_abrege)');
        }
        return self::$metaDataPrepare;
    }

    public function MetaDataDisplayExecute()
    {
        $metaDataPrepare=self::metaDisplayPrepare();

        $attributes = array(
            'donnees_structure_url'=>$this->urlTitle,
            'pays_langues_abrege'=>$this->countryLangageAbbreviated
            );
        $metaDataDisplay = self::getDbInstance()->execute($metaDataPrepare,$attributes);

        return $metaDataDisplay;
    }
}