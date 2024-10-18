<?php

declare(strict_types=1);

namespace Core\model\modelManager\classes;

use Core\model\modelManager\interfaces\DataBaseRequestsInterface;

class CountryLanguageManager implements \Core\model\modelManager\interfaces\CountryLanguageManagerInterface
{
    private $UrlManagementLanguage;
    private int $valueCountryLanguageDefault = 1;
    private static $languageSelectedDefaultPrepare;
    private static $languageSelectedValueAffectedPrepare;
    private $db;
    private static $allCountriesLanguageManagerPrepare = "";
    static $allCountriesManagerPrepare = "";
    static $allLanguagesManagerPrepare = "";

    public function __construct(
            DataBaseRequestsInterface $db
    ) {
        $this->db = $db;
    }

    protected function countryLanguagePart()
    {
        return $this->UrlManagementLanguage->countryLanguagePart();
    }

    private function languageSelectedDefaultPrepare()
    {
        if (empty(self::$languageSelectedDefaultPrepare)) {
            self::$languageSelectedDefaultPrepare = $this->db->prepare('SELECT
                pays_langues_id,pays_langues_abrege,
                (SELECT COUNT(pays_langues_id) FROM pays_langues
                WHERE pays_langues_defaut = :pays_langues_defaut) AS count
                FROM pays_langues
                WHERE pays_langues_defaut = :pays_langues_defaut');
        }
        return self::$languageSelectedDefaultPrepare;
    }

    public function languageSelectedDefault()
    {
        $languageSelectedDefaultPrepare = $this->languageSelectedDefaultPrepare();
        $attributes = array(
            'pays_langues_defaut' => $this->valueCountryLanguageDefault
        );
        $languageSelectedDefault = $this->db->execute($languageSelectedDefaultPrepare, $attributes, 1);
        return $languageSelectedDefault;
    }

    private function languageSelectedValueAffectedPrepare()
    {
        if (empty(self::$languageSelectedValueAffectedPrepare)) {
            self::$languageSelectedValueAffectedPrepare = $this->db->prepare('SELECT
                pays_langues_id,pays_langues_abrege,
                (SELECT COUNT(pays_langues_id) FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege) AS count
                FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$languageSelectedValueAffectedPrepare;
    }

    public function languageSelectedValueAffectedManager($countryLanguage)
    {
        $languageSelectedValueAffectedPrepare = $this->languageSelectedValueAffectedPrepare();
        $attributes = array(
            'pays_langues_abrege' => $countryLanguage
        );
        $languageSelectedValueAffected = $this->db->execute($languageSelectedValueAffectedPrepare, $attributes, 1);
        return $languageSelectedValueAffected;
    }

    private function allCountriesLanguageManagerPrepare()
    {
        if (empty(self::$allCountriesLanguageManagerPrepare)) {
            self::$allCountriesLanguageManagerPrepare = $this->db->prepare('SELECT
                pays_langues_id,pays_langues_abrege
                FROM pays_langues
                WHERE pays_langues_etat = :pays_langues_etat');
        }
        return self::$allCountriesLanguageManagerPrepare;
    }

    public function allCountriesLanguageManager()
    {
        $allCountriesLanguagePrepare = $this->allCountriesLanguageManagerPrepare();
        $attributes = array(
            'pays_langues_etat' => 1
        );
        $allCountriesLanguageManager = $this->db->execute($allCountriesLanguagePrepare, $attributes);
        return $allCountriesLanguageManager;
    }

    private function allLanguagesManagerPrepare()
    {
        if (empty(self::$allLanguagesManagerPrepare)) {
            self::$allLanguagesManagerPrepare = $this->db->prepare('SELECT *
                FROM langues
                RIGHT JOIN pays_langues ON pays_langues_langue = langues_id
                WHERE langues_etat = :langues_etat AND pays_langues_etat = :pays_langues_etat');
        }
        return self::$allLanguagesManagerPrepare;
    }

    public function allLanguagesManager()
    {
        $allLanguagesManagerPrepare = $this->allLanguagesManagerPrepare();
        $attributes = array(
            'langues_etat' => 1,
            'pays_langues_etat' => 1
        );
        $allCountriesManager = $this->db->execute($allLanguagesManagerPrepare, $attributes);
        return $allCountriesManager;
    }

    private function allCountriesManagerPrepare()
    {
        if (empty(self::$allCountriesManagerPrepare)) {
            self::$allCountriesManagerPrepare = $this->db->prepare('SELECT *
                FROM pays
                RIGHT JOIN pays_langues ON pays_langues_pays = pays_id
                WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_langues_etat AND
                pays_langues_pays = (SELECT pays_id FROM pays WHERE pays_abrege = :pays_abrege)');
        }
        return self::$allCountriesManagerPrepare;
    }

    public function allCountriesManager($countryAbreviated)
    {
        $allCountriesManagerPrepare = $this->allCountriesManagerPrepare();
        $attributes = array(
            'pays_etat' => 1,
            'pays_langues_etat' => 1,
            'pays_abrege' => $countryAbreviated
        );

        $allCountriesManager = $this->db->execute($allCountriesManagerPrepare, $attributes);
        return $allCountriesManager;
    }
}