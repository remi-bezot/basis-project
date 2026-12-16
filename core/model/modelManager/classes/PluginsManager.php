<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\PluginsManagerInterface;
use Core\model\modelSendDatasController\interfaces\CountryLanguageInterface;
use Core\model\modelManager\interfaces\DataBaseRequestsInterface;
use \PDO;

class PluginsManager implements PluginsManagerInterface
{
    private $CountryLanguageInterface;
    private int $status = 1;
    private int $default = 1;
    private int $type = 1;
    public int $affichage_multiple = 0;
    private static $plugindefaultManagerPrepare;
    private static $pluginEverywhereManagerPrepare;
    private $db;
    private static $currentPluginsManagerPrepare = "";
    private static $allPluginsManagerPrepare = "";
    private static $updatePluginManagerPrepare = "";
    private static $insertPluginManagerPrepare = "";
    private static $insertPluginTranslationManagerPrepare = "";
    static $selectedPluginsWithCountryLanguageManagerPrepare = "";

    public function __construct(
            CountryLanguageInterface $CountryLanguageInterface,
            DataBaseRequestsInterface $db
    ) {
        $this->CountryLanguageInterface = $CountryLanguageInterface;
        $this->db = $db;
    }

    private function titlePart()
    {
        return $this->ManagementUrlTitle->titlePart();
    }

    private function pluginEverywhereManagerPrepare()
    {
        if (empty(self::$pluginEverywhereManagerPrepare)) {
            self::$pluginEverywhereManagerPrepare = $this->db->prepare('SELECT plugins_id
                FROM plugins
            WHERE plugins_etat = :plugins_etat AND plugins_type=:plugins_type');
        }
        return self::$pluginEverywhereManagerPrepare;
    }

    public function pluginEverywhereManager()
    {
        $attributes = [
            'plugins_etat' => $this->status,
            'plugins_type' => $this->type
        ];
        return $this->db->execute($this->pluginEverywhereManagerPrepare(), $attributes);
        //return $plugindefaultManager;
    }

    private function plugindefaultManagerPrepare()
    {
        if (empty(self::$plugindefaultManagerPrepare)) {
            self::$plugindefaultManagerPrepare = $this->db->prepare('SELECT plugins_id,plugins_dossier,plugins_path
                FROM plugins
            WHERE plugins_etat = :plugins_etat AND plugins_defaut=:plugins_defaut');
        }
        return self::$plugindefaultManagerPrepare;
    }

    public function plugindefaultManager()
    {
        $attributes = [
            'plugins_etat' => $this->status,
            'plugins_defaut' => $this->default
        ];
        $plugindefaultManager = $this->db->execute($this->plugindefaultManagerPrepare(), $attributes);
        return $plugindefaultManager;
    }

    protected function pluginDefault()
    {
        $pluginsDefault = $this->plugindefaultManager();
        foreach ($pluginsDefault as $plugins) {
            return $plugins->plugins_id;
        }
    }

    private function currentPluginsManagerPrepare($slugGroupName)
    {
        if (empty(self::$currentPluginsManagerPrepare)) {
            self::$currentPluginsManagerPrepare = $this->db->prepare('SELECT DISTINCT
                plugins_id
                FROM plugins_traduction
                LEFT JOIN plugins ON plugins_id = plugins_traduction_plugin
                LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
                LEFT JOIN slugs_groups ON slug_group_plugin = plugins_id
            WHERE plugins_etat = :plugins_etat AND pays_langues_abrege=:pays_langues_abrege AND slug_group_name IN(:slug_group_name)');
        }
        return self::$currentPluginsManagerPrepare;
    }

    public function currentPluginsManager(
            $countryLanguage,
            $slugGroupName
    ) {
        $attributes = [
            'plugins_etat' => $this->status,
            'slug_group_name' => $slugGroupName,
            "pays_langues_abrege" => $countryLanguage
        ];
        $plugindefaultValuesManager = $this->db->execute($this->currentPluginsManagerPrepare($slugGroupName), $attributes);
        return $plugindefaultValuesManager;
    }

    private function currentPluginsHomeManagerPrepare()
    {
        if (empty(self::$currentPluginsManagerPrepare)) {
            self::$currentPluginsManagerPrepare = $this->db->prepare('SELECT DISTINCT
                plugins_id
                FROM plugins_traduction
                LEFT JOIN plugins ON plugins_id = plugins_traduction_plugin
                LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
                LEFT JOIN slugs_groups ON slug_group_plugin = plugins_id
            WHERE plugins_etat = :plugins_etat AND pays_langues_abrege=:pays_langues_abrege AND plugins_traduction_home = :home');
        }
        return self::$currentPluginsManagerPrepare;
    }

    public function currentPluginsHomeManager($countryLanguage)
    {
        $attributes = [
            'plugins_etat' => $this->status,
            'home' => 1,
            "pays_langues_abrege" => $countryLanguage
        ];
        $plugindefaultValuesManager = $this->db->execute($this->currentPluginsHomeManagerPrepare(), $attributes);
        return $plugindefaultValuesManager;
    }

    private function allPluginsManagerPrepare()
    {
        if (empty(self::$allPluginsManagerPrepare)) {
            self::$allPluginsManagerPrepare = $this->db->prepare('SELECT DISTINCT
                plugins_id,plugins_traduction_mot,plugins_etat,plugins_defaut
                FROM plugins_traduction
                LEFT JOIN plugins ON plugins_id = plugins_traduction_plugin
                LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
            WHERE pays_langues_abrege=:pays_langues_abrege GROUP BY plugins_traduction_id');
        }
        return self::$allPluginsManagerPrepare;
    }

    public function allPluginsManager($countryLanguage)
    {
        $attributes = [
            "pays_langues_abrege" => $countryLanguage
        ];
        $allPluginsManager = $this->db->execute($this->allPluginsManagerPrepare(), $attributes);
        return $allPluginsManager;
    }

    private function pluginSelectedManagerPrepare()
    {
        if (empty(self::$allPluginsManagerPrepare)) {
            self::$allPluginsManagerPrepare = $this->db->prepare('SELECT DISTINCT
                plugins_id,plugins_traduction_mot,plugins_etat,plugins_defaut
                FROM plugins_traduction
                LEFT JOIN plugins ON plugins_id = plugins_traduction_plugin
                LEFT JOIN pays_langues ON pays_langues_id = plugins_traduction_langue_pays
            WHERE pays_langues_abrege=:pays_langues_abrege AND plugins_id = :plugins_id GROUP BY plugins_traduction_id');
        }
        return self::$allPluginsManagerPrepare;
    }

    public function pluginSelectedManager(
            $countryLanguage,
            $pluginId
    ) {
        $attributes = [
            "pays_langues_abrege" => $countryLanguage,
            "plugins_id" => $pluginId,
        ];
        $pluginSelectedManager = $this->db->execute($this->pluginSelectedManagerPrepare(), $attributes);
        return $pluginSelectedManager;
    }

    private function updatePluginManagerPrepare()
    {
        if (empty(self::$updatePluginManagerPrepare)) {
            self::$updatePluginManagerPrepare = $this->db->prepare('UPDATE
                plugins
                SET plugins_etat = :status
            WHERE plugins_id = :plugins_id');
        }
        return self::$updatePluginManagerPrepare;
    }

    public function updatePluginManager(
            $status,
            $pluginId
    ) {
        $attributes = [
            "status" => $status,
            "plugins_id" => $pluginId
        ];
        $updatePluginManager = $this->db->execute($this->updatePluginManagerPrepare(), $attributes);
        $count = $this->db->rowCount($this->updatePluginManagerPrepare(), $attributes);
        //$count = 1;
        return $count;
    }

    //terminer insert
    private function insertPluginManagerPrepare()
    {
        if (empty(self::$insertPluginManagerPrepare)) {
            self::$insertPluginManagerPrepare = $this->db->prepare('INSERT INTO
                plugins(plugins_dossier,plugins_path,plugins_etat,plugins_type)
                VALUES (:plugins_dossier,:plugins_path,:plugins_status,:plugins_type)');
        }
        return self::$insertPluginManagerPrepare;
    }

    private function insertPluginTranslationManagerPrepare()
    {
        if (empty(self::$insertPluginTranslationManagerPrepare)) {
            self::$insertPluginTranslationManagerPrepare = $this->db->prepare('INSERT INTO
                plugins_traduction(plugins_traduction_mot,plugins_traduction_plugin,plugins_traduction_langue_pays )
                VALUES (:plugins_name,(SELECT plugins_id FROM plugins WHERE plugins_dossier = :plugins_dossier
                AND plugins_path = :plugins_path AND 
                plugins_etat = :plugins_status AND plugins_type = :plugins_type),
                (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_defaut = :country_language_default))
                ');
        }
        return self::$insertPluginTranslationManagerPrepare;
    }

    public function insertPluginManager(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl = "xxx"
    ) {
        $pdo = $this->db->pdoConnexion();
        try {
            $pdo->beginTransaction();
            $attributes = [
                "plugins_dossier" => $pluginFolder,
                "plugins_path" => $pluginPath,
                "plugins_status" => $pluginStatus,
                "plugins_type" => $pluginEverytime
            ];
            unset($pluginFolder);
            unset($pluginPath);
            unset($pluginStatus);
            unset($pluginEverytime);
            $lastId = $this->db->insertTransaction('INSERT INTO
                plugins(plugins_dossier,plugins_path,plugins_etat,plugins_type)
                VALUES (:plugins_dossier,:plugins_path,:plugins_status,:plugins_type)', $pdo, $attributes);
            unset($attributes);
            if ($lastId !== 0) {
                $attributes = [
                    "plugins_translation_name" => $pluginName,
                    "plugins_translation_url" => $pluginUrl,
                    "plugins_translation_plugin" => $lastId,
                    "country_language_default" => 1
                ];
                unset($lastId);
                $lastId = $this->db->insertTransaction('INSERT INTO
                plugins_traduction(plugins_traduction_mot,plugins_traduction_url,plugins_traduction_plugin,plugins_traduction_langue_pays )
                VALUES (:plugins_translation_name,:plugins_translation_url,:plugins_translation_plugin,
                (SELECT pays_langues_id FROM pays_langues WHERE pays_langues_defaut = :country_language_default))
                ', $pdo, $attributes);
                //$count = $this->db->rowCount($this->insertPluginTranslationManagerPrepare(), $attributes);
            }
            $pdo->commit();
            return $lastId;
        } catch (Exception $ex) {
            $pdo->rollBack();
            return null;
            //echo "Failed: " . $ex->getMessage();
        }
    }

    private function selectedPluginsWithCountryLanguageManagerPrepare()
    {
        if (empty(self::$selectedPluginsWithCountryLanguageManagerPrepare)) {
            self::$selectedPluginsWithCountryLanguageManagerPrepare = $this->db->prepare('SELECT DISTINCT
                plugins_id,plugins_traduction_mot,plugins_etat,plugins_defaut
                FROM plugins_traduction
                LEFT JOIN plugins ON plugins_id = plugins_traduction_plugin
            WHERE plugins_traduction_langue_pays=(SELECT pays_langues_id FROM pays_langues
            LEFT JOIN pays ON pays_id = pays_langues_pays
            LEFT JOIN langues ON langues_id = pays_langues_langue
            WHERE pays_abrege = :pays_abrege AND langues_abrege = :langues_abrege)
            GROUP BY plugins_traduction_id');
        }
        return self::$selectedPluginsWithCountryLanguageManagerPrepare;
    }

    public function selectedPluginsWithCountryLanguageManager(
            $country,
            $language
    ) {
        $attributes = [
            "pays_abrege" => $country,
            "langues_abrege"=>$language
        ];
        $selectedPluginsWithCountryLanguageManager = $this->db->execute($this->selectedPluginsWithCountryLanguageManagerPrepare(), $attributes);
        return $selectedPluginsWithCountryLanguageManager;
    }
}