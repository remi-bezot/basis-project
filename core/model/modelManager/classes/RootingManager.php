<?php

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class RootingManager implements \Core\model\modelManager\interfaces\RootingManagerInterface
{
    private $db;
    private static $rootingManagerPrepare;

    public function __construct(
            DataBaseRequestsInterface $db
    )
    {
        $this->db = $db;
    }

    private function rootingManagerPrepare()
    {
        if (empty(self::$rootingManagerPrepare)) {
            /*
              self::$rootingManagerPrepare = $this->db->prepare('SELECT *
              FROM slugs_oo
              LEFT JOIN slugs_groups ON slug_group_id = slug_oo_group
              LEFT JOIN slugs ON slug_id = slug_group
              LEFT JOIN plugins ON plugins_id = slug_oo_plugin
              LEFT JOIN pays_langues ON pays_langues_id = slug_country_language
              LEFT JOIN interfaces_listing ON interfaces_listing_id = slug_oo_interface
              LEFT JOIN interfaces_listing_translation ON interfaces_listing_translation_interface = interfaces_listing_id
              LEFT JOIN interfaces_listing_link_with_classes ON interfaces_listing_link_with_classes_interfaces_id = interfaces_listing_translation_interface
              LEFT JOIN controller_listing ON controller_listing_id = interfaces_listing_link_with_classes_classes_id
              LEFT JOIN method_listing ON method_listing_id = slug_oo_method
              WHERE slug_name = :slug_name AND slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege
              ');
             */
            self::$rootingManagerPrepare = $this->db->prepare('SELECT plugins_path,plugins_dossier,
                controller_listing_path,controller_listing_name,
                method_listing_name
                FROM rooting
                LEFT JOIN slugs_groups ON slug_group_id = rooting_slug_group
                LEFT JOIN interfaces_listing_link_with_classes ON interfaces_listing_link_with_classes_id = rooting_link_controller_interfaces
                LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
                LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
                LEFT JOIN controller_listing ON controller_listing_id = interfaces_listing_link_with_classes_classes_id
                LEFT JOIN method_listing ON method_listing_id = rooting_method
                LEFT JOIN plugins ON plugins_id = controller_listing_plugin
            WHERE slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege
            ');
        }
        return self::$rootingManagerPrepare;
    }

    public function rootingManager($url, $countryLanguage)
    {
        $attributes = [
            "slug_group_name" => $url['groupName'],
            'pays_langues_abrege' => $countryLanguage
        ];
        $rootingManager = $this->db->execute($this->rootingManagerPrepare(), $attributes);
        //var_dump($rootingManager);
        return $rootingManager;
    }
}