<?php
declare(strict_types=1);

class MetaDataManagerBis implements MetaDataManagerInterface
{
    private static $meta_data_display;
    private string $var_titre_url;

    public function __construct(DataBaseConnexionInterface $db)
    {
        $this->db=$db;
    }

    private function MetaPrepare()
    {
        $req = $this->db->prepare('SELECT donnees_structure_id,donnees_structure_fichier,donnees_structure_titre_meta,
            donnees_structure_description_meta,donnees_structure_titre_page,donnees_structure_message,donnees_structure_etat,
            canonical_ancien_url,canonical_nouveau_url
            FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            LEFT JOIN canonical ON canonical_ancien_url_id = donnees_structure_id
            WHERE pays_langues_abrege = :pays_langues_abrege AND donnees_structure_groupe = (SELECT donnees_structure_groupe FROM donnees_structure
            LEFT JOIN pays_langues ON pays_langues_id = donnees_structure_langue_pays
            WHERE donnees_structure_url = :donnees_structure_url
            AND pays_langues_abrege = :pays_langues_abrege)');
        return $req;
    }

    public function MetaDataDisplayExecute($var_titre_url,$langue_pays_abrege)
    {
        $req = self::MetaPrepare();

        $attributes = array('donnees_structure_url'=>'equipe','pays_langues_abrege'=>'FR-fr');
        $statement = null;
    
        $meta_data_display=$this->db->execute($statement,$attributes);

        return $meta_data_display;
    }
}