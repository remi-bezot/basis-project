<?php

namespace Core\model\modelManager\classes;

class settersValuesManager implements \Core\model\modelManager\interfaces\settersValuesManagerInterface
{
    private $db;
    private static $settersValuesManagerPrepare;
    static $settersValuesPageManagerPrepare = "";

    public function __construct(
            \Core\model\modelManager\interfaces\DataBaseRequestsInterface $db
    )
    {
        $this->db = $db;
    }
    private function settersValuesHomePageManagerPrepare()
    {
        if (empty(self::$settersValuesManagerPrepare)) {
            self::$settersValuesManagerPrepare = $this->db->prepare('SELECT *
                FROM structural_datas
                LEFT JOIN slugs_groups ON slug_group_id = structural_datas_slug_group
                LEFT JOIN slugs ON slug_id = structural_datas_slug
                LEFT JOIN meta_datas ON meta_datas_id = structural_datas_meta_datas
                LEFT JOIN pays_langues ON pays_langues_id = structural_datas_country_language
            WHERE slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege
            AND slug_name = :slug_name
            ');
        }
        return self::$settersValuesManagerPrepare;
    }

    public function settersValuesHomePageManager($countryLanguage)
    {
        $attributes = [
            "slug_group_name" => "",
            "pays_langues_abrege" => $countryLanguage,
            "slug_name" => ""
        ];
        $settersValuesManager = $this->db->execute($this->settersValuesHomePageManagerPrepare(), $attributes);
        return $settersValuesManager;
    }
    
    private function settersValuesPageManagerPrepare()
    {
        if (empty(self::$settersValuesPageManagerPrepare)) {
            self::$settersValuesPageManagerPrepare = $this->db->prepare('SELECT *
                FROM structural_datas
                LEFT JOIN slugs_groups ON slug_group_id = structural_datas_slug_group
                LEFT JOIN slugs ON slug_id = structural_datas_slug
                LEFT JOIN meta_datas ON meta_datas_id = structural_datas_meta_datas
                LEFT JOIN pays_langues ON pays_langues_id = structural_datas_country_language
            WHERE slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege
            AND slug_name = :slug_name AND slug_group_type = :slug_group_type
            ');
        }
        return self::$settersValuesPageManagerPrepare;
    }

    public function settersValuesPageManager($slugGroup,$slug,$countryLanguage,$type)
    {
        $attributes = [
            "slug_group_name" => $slugGroup,
            "pays_langues_abrege" => $countryLanguage,
            "slug_name" => $slug,
            "slug_group_type" => $type
        ];
        //var_dump($attributes);
        $settersValuesPageManager = $this->db->execute($this->settersValuesPageManagerPrepare(), $attributes);
        return $settersValuesPageManager;
    }
}