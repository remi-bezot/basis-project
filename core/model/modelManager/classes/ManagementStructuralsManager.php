<?php

namespace Core\model\modelManager\classes;

class ManagementStructuralsManager implements \Core\model\modelManager\interfaces\ManagementStructuralsManagerInterface
{
    private $db;
    static $interfacesClassesPrepare = "";
    static $interfacesClassesDbPrepare = "";
    static $selectAllClassesPrepare = "";
    static $methodDbChecKPrepare = "";
    static $insertMethodPrepare = "";
    static $typeSlugGroupPrepare = "";

    public function __construct(
            \Core\model\modelManager\interfaces\DataBaseRequestsInterface $db
    ) {
        $this->db = $db;
    }

    private function interfacesClassesPrepare()
    {
        //add groupPage and slug with structural_datas add it in menu db
        if (empty(self::$interfacesClassesPrepare)) {
            self::$interfacesClassesPrepare = $this->db->prepare('SELECT *
            FROM default_folders
            LEFT JOIN plugins ON plugins_id = default_folders_plugin
            WHERE default_folders_type = :default_folders_type
            ORDER BY default_folders_plugin,default_folders_group,default_folders_sub_type');
        }
        return self::$interfacesClassesPrepare;
    }

    public function interfacesClassesExecute()
    {
        $interfacesClassesExecute = $this->interfacesClassesPrepare();
        $attributes = [
            'default_folders_type' => 1,
        ];
        return $this->db->execute($interfacesClassesExecute, $attributes);
    }

    private function interfacesClassesDbPrepare()
    {
        //add groupPage and slug with structural_datas add it in menu db
        if (empty(self::$interfacesClassesDbPrepare)) {
            self::$interfacesClassesDbPrepare = $this->db->prepare('SELECT *
            FROM interfaces_listing_link_with_classes
            LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
            LEFT JOIN controller_listing ON  controller_listing_id = interfaces_listing_link_with_classes_classes_id
            LEFT JOIN plugins ON plugins_id = interfaces_listing_link_with_classes_plugin
            WHERE controller_listing_name = :controller_listing_name AND controller_listing_path = :controller_listing_path
            AND interfaces_listing_name = :interfaces_listing_name AND interfaces_listing_path = :interfaces_listing_path
            AND plugins_id = :plugins_id');
        }
        return self::$interfacesClassesDbPrepare;
    }

    public function interfacesClassesDbExecute(
            $controllerListingName,
            $controllerListingPath,
            $interfacesListingName,
            $interfacesListingPath,
            $pluginsId
    ) {
        $interfacesClassesDbPrepare = $this->interfacesClassesDbPrepare();

        $attributes = [
            'controller_listing_name' => $controllerListingName,
            'controller_listing_path' => $controllerListingPath,
            'interfaces_listing_name' => $interfacesListingName,
            'interfaces_listing_path' => $interfacesListingPath,
            'plugins_id' => $pluginsId,
        ];

        $a = $this->db->execute($interfacesClassesDbPrepare, $attributes);

        $b = $this->db->rowCount($interfacesClassesDbPrepare, $attributes);

        return $b;
    }

    public function insertInterfacesClasses(
            $controllerListingName,
            $controllerListingPath,
            $interfacesListingName,
            $interfacesListingPath,
            $pluginsId
    ) {
        $pdo = $this->db->pdoConnexion();
        try {
            $pdo->beginTransaction();
            $attributes = [
                "controller_listing_name" => $controllerListingName,
                "controller_listing_path" => $controllerListingPath,
                "controller_listing_plugin" => $pluginsId
            ];
            //var_dump($attributes);
            $lastIdClasses = 1;
            /*
              $lastIdClasses = $this->db->insertTransaction('INSERT INTO
              controller_listing(controller_listing_name,controller_listing_path,controller_listing_plugin)
              VALUES (:controller_listing_name,:controller_listing_path,:controller_listing_plugin)', $pdo, $attributes);
             */
            unset($attributes);
            if ($lastIdClasses !== 0) {
                $attributes = [
                    "interfaces_listing_name" => $interfacesListingName,
                    "interfaces_listing_path" => $interfacesListingPath,
                    "interfaces_listing_plugin" => $pluginsId
                ];
                //unset($lastId);
                $lastIdInterfaces = 1;
                /*
                  $lastIdInterfaces = $this->db->insertTransaction('INSERT INTO
                  interfaces_listing(interfaces_listing_name,interfaces_listing_path,interfaces_listing_plugin)
                  VALUES (:interfaces_listing_name,:interfaces_listing_path,:interfaces_listing_plugin)
                  ', $pdo, $attributes);
                 */
                //$count = $this->db->rowCount($this->insertPluginTranslationManagerPrepare(), $attributes);

                if ($lastIdInterfaces !== 0) {
                    $attributes = [
                        "interfaces_listing_link_with_classes_interfaces_id" => $lastIdInterfaces,
                        "interfaces_listing_link_with_classes_classes_id" => $lastIdClasses,
                        "interfaces_listing_link_with_classes_plugin" => $pluginsId
                    ];
                    //unset($lastId);
                    /*
                      $lastIdILinkInterfacesClasses = $this->db->insertTransaction('INSERT INTO
                      interfaces_listing_link_with_classes(interfaces_listing_link_with_classes_interfaces_id,interfaces_listing_link_with_classes_classes_id,interfaces_listing_link_with_classes_plugin)
                      VALUES (:interfaces_listing_link_with_classes_interfaces_id,:interfaces_listing_link_with_classes_classes_id,:interfaces_listing_link_with_classes_plugin)
                      ', $pdo, $attributes);
                     */
                    $lastIdILinkInterfacesClasses = 3;
                }
            }
            $pdo->commit();
            return $lastIdILinkInterfacesClasses;
        } catch (Exception $ex) {
            $pdo->rollBack();
            return null;
            //echo "Failed: " . $ex->getMessage();
        }
    }

    private function selectAllClassesPrepare()
    {
        //add groupPage and slug with structural_datas add it in menu db
        if (empty(self::$selectAllClassesPrepare)) {
            self::$selectAllClassesPrepare = $this->db->prepare('SELECT *
            FROM interfaces_listing_link_with_classes
            LEFT JOIN interfaces_listing ON interfaces_listing_id = interfaces_listing_link_with_classes_interfaces_id
            LEFT JOIN controller_listing ON  controller_listing_id = interfaces_listing_link_with_classes_classes_id
            LEFT JOIN plugins ON plugins_id = interfaces_listing_link_with_classes_plugin
            ORDER BY plugins_id');
        }
        return self::$selectAllClassesPrepare;
    }

    public function selectAllClassesExecute()
    {
        $selectAllClassesPrepare = $this->selectAllClassesPrepare();
        return $this->db->execute($selectAllClassesPrepare);
    }

    private function methodDbChecKPrepare()
    {
        if (empty(self::$methodDbChecKPrepare)) {
            self::$methodDbChecKPrepare = $this->db->prepare('SELECT method_listing_id
            FROM method_listing
            WHERE method_listing_name = :method_listing_name AND
            method_listing_plugin = :method_listing_plugin AND method_listing_interface = :method_listing_interface
            ');
        }
        return self::$methodDbChecKPrepare;
    }

    public function methodDbChecKExecute(
            $name,
            $pluginId,
            $interfaceId
    ) {
        $methodDbChecKPrepare = $this->methodDbChecKPrepare();
        $attributes = [
            'method_listing_name' => $name,
            'method_listing_plugin' => $pluginId,
            'method_listing_interface' => $interfaceId
        ];
        return $this->db->execute($methodDbChecKPrepare, $attributes);
    }

    private function insertMethodPrepare()
    {
        //add groupPage and slug with structural_datas add it in menu db
        if (empty(self::$insertMethodPrepare)) {
            self::$insertMethodPrepare = $this->db->prepare('INSERT INTO
              method_listing(method_listing_name,method_listing_plugin,method_listing_interface)
              VALUES (:method_listing_name,:method_listing_plugin,:method_listing_interface)');
        }
        return self::$insertMethodPrepare;
    }

    public function insertMethodExecute(
            $methodListingName,
            $methodListingPlugin,
            $methodListingInterface
    ) {
        $insertMethodPrepare = $this->insertMethodPrepare();

        $attributes = [
            'method_listing_name' => $methodListingName,
            'method_listing_plugin' => $methodListingPlugin,
            'method_listing_interface' => $methodListingInterface,
        ];

        $this->db->execute($insertMethodPrepare, $attributes);

        return $this->db->rowCount($insertMethodPrepare, $attributes);
    }

    private function typesSlugGroupPrepare()
    {
        if (empty(self::$typeSlugGroupPrepare)) {
            self::$typeSlugGroupPrepare = $this->db->prepare('SELECT *
            FROM pages_type_translation
            LEFT JOIN pays_langues ON pays_langues_id = pages_type_translation_country_language
            WHERE pages_type_translation_country_language = (SELECT pays_langues_id FROM pays_langues
            WHERE pays_langues_abrege = :pays_langues_abrege)
            ORDER BY pages_type_translation_pages_type
            ');
        }
        return self::$typeSlugGroupPrepare;
    }

    public function typesSlugGroupManager(
            $countryLanguage
    ) {
        $typeSlugGroupPrepare = $this->typesSlugGroupPrepare();
        $attributes = [
            'pays_langues_abrege' => $countryLanguage
        ];
        return $this->db->execute($typeSlugGroupPrepare, $attributes);
    }
}