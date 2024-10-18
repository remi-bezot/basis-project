<?php

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class RootingManager implements \Core\model\modelManager\interfaces\RootingManagerInterface
{
    private $db;
    private static $rootingManagerPrepare;
    private static $homeManagerPrepare;
    private static $slugGroupManagerPrepare;
    private static $slugGroupSearchManagerPrepare;
    private static $groupPagesSearchManagerPrepare;
    private static $slugGroupPagesSearchManagerPrepare;
    private static $createSlugGroupPagesSearchManagerPrepare = "";
    static $homeManagerRootFormPrepare = "";

    public function __construct(
            DataBaseRequestsInterface $db
    )
    {
        $this->db = $db;
    }

    private function rootingManagerPrepare()
    {
        if (empty(self::$rootingManagerPrepare)) {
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
        return $rootingManager;
    }

    private function slugGroupManagerPrepare()
    {
        if (empty(self::$slugGroupManagerPrepare)) {
            self::$slugGroupManagerPrepare = $this->db->prepare('SELECT plugins_path,plugins_dossier,plugins_id,
                slug_id,slug_name,
                controller_listing_path,controller_listing_name,
                method_listing_name,
                slug_group_name
                FROM rooting
                LEFT JOIN slugs_groups ON slug_group_id = rooting_slug_group
                LEFT JOIN slugs ON slug_group = slug_group_id
                LEFT JOIN interfaces_listing_link_with_classes ON interfaces_listing_link_with_classes_id = rooting_link_controller_interfaces
                LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
                LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
                LEFT JOIN controller_listing ON controller_listing_id = interfaces_listing_link_with_classes_classes_id
                LEFT JOIN method_listing ON method_listing_id = rooting_method
                LEFT JOIN plugins ON plugins_id = controller_listing_plugin
            WHERE slug_group = (SELECT slug_group_id FROM slugs_groups
            LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
            WHERE slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege AND slug_group_type = :slug_group_type)
            AND slug_name = :slug_name AND pays_langues_abrege = :pays_langues_abrege
            ');
        }
        return self::$slugGroupManagerPrepare;
    }

    public function slugGroupManager($group, $slug, $countryLanguage, $type)
    {
        $attributes = [
            "slug_group_name" => $group,
            'pays_langues_abrege' => $countryLanguage,
            'slug_name' => $slug,
            "slug_group_type" => $type
        ];
        $rootingManager = $this->db->execute($this->slugGroupManagerPrepare(), $attributes);
        return $rootingManager;
    }

    private function slugGroupSearchManagerPrepare()
    {
        if (empty(self::$slugGroupSearchManagerPrepare)) {
            self::$slugGroupSearchManagerPrepare = $this->db->prepare('SELECT plugins_id,plugins_path,plugins_dossier,
                slug_id,slug_name,
                slug_group_name,
                controller_listing_path,controller_listing_name,
                method_listing_name
                FROM rooting
                LEFT JOIN slugs_groups ON slug_group_id = rooting_slug_group
                LEFT JOIN slugs ON slug_group = slug_group_id
                LEFT JOIN interfaces_listing_link_with_classes ON interfaces_listing_link_with_classes_id = rooting_link_controller_interfaces
                LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
                LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
                LEFT JOIN controller_listing ON controller_listing_id = interfaces_listing_link_with_classes_classes_id
                LEFT JOIN method_listing ON method_listing_id = rooting_method
                LEFT JOIN plugins ON plugins_id = controller_listing_plugin
            WHERE (slug_group = (SELECT slug_group_id FROM slugs_groups
            LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
            WHERE slug_group_name = :slug_group_name AND slug_name = :slug_name AND pays_langues_abrege = :pays_langues_abrege AND slug_group_type = :slug_group_type)
            )
            ');
        }
        return self::$slugGroupSearchManagerPrepare;
    }

    public function slugGroupSearchManager($url, $countryLanguage, $type)
    {
        $attributes = [
            "slug_group_name" => "",
            'pays_langues_abrege' => $countryLanguage,
            'slug_name' => $url,
            "slug_group_type" => $type
        ];
        $rootingManager = $this->db->execute($this->slugGroupSearchManagerPrepare(), $attributes);
        return $rootingManager;
    }

    private function groupPagesSearchManagerPrepare()
    {
        if (empty(self::$groupPagesSearchManagerPrepare)) {
            self::$groupPagesSearchManagerPrepare = $this->db->prepare('SELECT plugins_id,plugins_path,plugins_dossier,
                slug_group_name,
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
            AND slug_group_type IN(:type)
            ');
        }
        return self::$groupPagesSearchManagerPrepare;
    }

    public function groupPagesSearchManager($url, $countryLanguage, $type)
    {
        $attributes = [
            "slug_group_name" => $url,
            'pays_langues_abrege' => $countryLanguage,
            "type" => $type
        ];
        $rootingManager = $this->db->execute($this->groupPagesSearchManagerPrepare(), $attributes);
        return $rootingManager;
    }
/*
    private function slugGroupPagesSearchManagerPrepare()
    {
        if (empty(self::$slugGroupPagesSearchManagerPrepare)) {
            self::$slugGroupPagesSearchManagerPrepare = $this->db->prepare('SELECT
                slug_group_name,slug_group_type,slug_group_id
                
                FROM slugs_groups
                LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
                
            WHERE slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege
            AND slug_group_type IN(2,3)
            ');
        }
        return self::$slugGroupPagesSearchManagerPrepare;
    }

    public function slugGroupPagesSearchManager(string $url, string $countryLanguage)
    {
        $attributes = [
            "slug_group_name" => $url,
            'pays_langues_abrege' => $countryLanguage
        ];
        $rootingManager = $this->db->execute($this->slugGroupPagesSearchManagerPrepare(), $attributes);
        return $rootingManager;
    }
*/
    private function createSlugGroupPagesSearchManagerPrepare()
    {
        if (empty(self::$createSlugGroupPagesSearchManagerPrepare)) {
            self::$createSlugGroupPagesSearchManagerPrepare = $this->db->prepare('SELECT plugins_path,plugins_dossier,plugins_id,
                slug_id,slug_name,
                controller_listing_path,controller_listing_name,
                method_listing_name,
                slug_group_name
                FROM rooting
                LEFT JOIN slugs_groups ON slug_group_id = rooting_slug_group
                LEFT JOIN slugs ON slug_id = rooting_slug
                LEFT JOIN interfaces_listing_link_with_classes ON interfaces_listing_link_with_classes_id = rooting_link_controller_interfaces
                LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
                LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
                LEFT JOIN controller_listing ON controller_listing_id = interfaces_listing_link_with_classes_classes_id
                LEFT JOIN method_listing ON method_listing_id = rooting_method
                LEFT JOIN plugins ON plugins_id = controller_listing_plugin
            WHERE slug_group_name = :slug_group_name AND slug_name = :slug_name AND pays_langues_abrege = :pays_langues_abrege
            AND slug_group_type = 3
            ');
        }
        return self::$createSlugGroupPagesSearchManagerPrepare;
    }

    public function createSlugGroupPagesSearchManager(string $slugGroupName, string $countryLanguage, string $slugName)
    {
        $attributes = [
            "slug_group_name" => $slugGroupName,
            'pays_langues_abrege' => $countryLanguage,
            "slug_name" => $slugName
        ];
        $rootingManager = $this->db->execute($this->createSlugGroupPagesSearchManagerPrepare(), $attributes);
        return $rootingManager;
    }

    private function homeManagerPrepare()
    {
        if (empty(self::$homeManagerPrepare)) {
            self::$homeManagerPrepare = $this->db->prepare('SELECT plugins_path,plugins_dossier,plugins_id,
                controller_listing_path,controller_listing_name,
                method_listing_name,
                plugins_traduction_url
                FROM rooting
                LEFT JOIN slugs_groups ON slug_group_id = rooting_slug_group
                LEFT JOIN interfaces_listing_link_with_classes ON interfaces_listing_link_with_classes_id = rooting_link_controller_interfaces
                LEFT JOIN pays_langues ON pays_langues_id = slug_group_country_language
                LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
                LEFT JOIN controller_listing ON controller_listing_id = interfaces_listing_link_with_classes_classes_id
                LEFT JOIN method_listing ON method_listing_id = rooting_method
                LEFT JOIN plugins ON plugins_id = controller_listing_plugin
                LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_id
            WHERE slug_group_name = :slug_group_name AND pays_langues_abrege = :pays_langues_abrege AND slug_group_type = :slug_group_type
            ');
        }
        return self::$homeManagerPrepare;
    }

    public function homeManager($url, $countryLanguage, $type)
    {
        $attributes = [
            "slug_group_name" => $url,
            "pays_langues_abrege" => $countryLanguage,
            "slug_group_type" => $type
        ];
        $rootingManager = $this->db->execute($this->homeManagerPrepare(), $attributes);
        return $rootingManager;
    }
}