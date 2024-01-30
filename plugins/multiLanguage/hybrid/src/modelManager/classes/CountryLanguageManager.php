<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\hybrid\src\modelManager\classes;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait;
use \Core\hybrid\src\model\interfaces\ManagementUrlLanguageInterface;
use \Core\hybrid\src\model\classes\ManagementUrlLanguage;

class CountryLanguageManager implements \Plugins\multiLanguage\hybrid\src\modelManager\interfaces\CountryLanguageManagerInterface
{
    use DataBaseRequestsPDOTrait;

    private $UrlManagementLanguage;
    private int $valueCountryLanguageDefault = 1;
    private int $status = 1;
    private static $languageSelectedDefaultPrepare;
    private static $languageSelectedValueAffectedPrepare;
    private static $languageSelectedFormManagerPrepare;
    private static $countrySelectedFormManagerPrepare;
    private static $languageSelectedFormTransalationManagerPrepare;
    private static $countrySelectedFormTransalationManagerPrepare;
    private static $languageSelectedNbPrepare;

    public function __construct()
    {
        
    }

    private function urlManagementLanguageInterface(ManagementUrlLanguageInterface $UrlManagementLanguage)
    {
        $this->UrlManagementLanguage = $UrlManagementLanguage;
        return $this->UrlManagementLanguage;
    }

    protected function urlManagementLanguageAllocation()
    {
        return self::urlManagementLanguageInterface(new ManagementUrlLanguage);
    }

    protected function countryLanguagePart()
    {
        return self::urlManagementLanguageAllocation()->countryLanguagePart();
    }

    private function languageSelectedDefaultPrepare()
    {
        if (empty(self::$languageSelectedDefaultPrepare)) {
            self::$languageSelectedDefaultPrepare = self::getDbInstance()->prepare('SELECT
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
        $languageSelectedDefaultPrepare = self::languageSelectedDefaultPrepare();
        $attributes = array(
            'pays_langues_defaut' => $this->valueCountryLanguageDefault
        );
        $languageSelectedDefault = self::execute($languageSelectedDefaultPrepare, $attributes, 1);
        return $languageSelectedDefault;
    }

    private function languageSelectedValueAffectedPrepare()
    {
        if (empty(self::$languageSelectedValueAffectedPrepare)) {
            self::$languageSelectedValueAffectedPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_id,pays_langues_abrege,
                (SELECT COUNT(pays_langues_id) FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege) AS count
                FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$languageSelectedValueAffectedPrepare;
    }

    public function languageSelectedValueAffectedManager()
    {
        $languageSelectedValueAffectedPrepare = self::languageSelectedValueAffectedPrepare();
        $attributes = array(
            'pays_langues_abrege' => self::countryLanguagePart()
        );
        $languageSelectedValueAffected = self::execute($languageSelectedValueAffectedPrepare, $attributes, 1);
        return $languageSelectedValueAffected;
    }

    public function languageSelectedCountryLanguageAbbreviatedManager()
    {
        $languageSelectedDefault = self::languageSelectedDefault();
        $countryLanguageAbbreviated = $languageSelectedDefault['pays_langues_abrege'];
        return $countryLanguageAbbreviated;
    }

    public function languageSelectedCountryLanguageIdManager()
    {
        $languageSelectedDefault = self::languageSelectedDefault();
        $countryLanguageId = $languageSelectedDefault['pays_langues_id'];
        return $countryLanguageId;
    }

    private function languageSelectedFormManagerPrepare()
    {
        if (empty(self::$languageSelectedFormManagerPrepare)) {
            self::$languageSelectedFormManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_langue,
                langues_abrege,langues_nom
                FROM pays_langues
                LEFT JOIN langues ON pays_langues_langue = langues_id
                WHERE langues_etat = :langues_etat AND pays_langues_etat = :langues_etat');
        }
        return self::$languageSelectedFormManagerPrepare;
    }

    public function languageSelectedFormManager()
    {
        $languageSelectedFormManagerPrepare = self::languageSelectedFormManagerPrepare();
        $attributes = array(
            'langues_etat' => $this->status,
        );
        $languageSelectedFormManager = self::execute($languageSelectedFormManagerPrepare, $attributes);
        return $languageSelectedFormManager;
    }

    private function countrySelectedFormManagerPrepare()
    {
        if (empty(self::$countrySelectedFormManagerPrepare)) {
            self::$countrySelectedFormManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_pays,pays_abrege,pays_nom
                FROM pays_langues
                LEFT JOIN pays ON pays_langues_pays = pays_id
                WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat');
        }
        return self::$countrySelectedFormManagerPrepare;
    }

    public function countrySelectedFormManager()
    {
        $countrySelectedFormManagerPrepare = self::countrySelectedFormManagerPrepare();
        $attributes = array(
            'pays_etat' => $this->status,
        );
        $countrySelectedFormManager = self::execute($countrySelectedFormManagerPrepare, $attributes);
        return $countrySelectedFormManager;
    }

    private function languageSelectedFormTransalationManagerPrepare()
    {
        if (empty(self::$languageSelectedFormTransalationManagerPrepare)) {
            self::$languageSelectedFormTransalationManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_langue,langues_abrege,langues_nom
                FROM pays_langues
                LEFT JOIN langues ON pays_langues_langue = langues_id
                WHERE langues_etat = :langues_etat AND pays_langues_etat = :langues_etat AND
                pays_langues_id NOT IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_groupe = :group)
                AND pays_langues_id IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_home=:home)');
        }
        return self::$languageSelectedFormTransalationManagerPrepare;
    }

    public function languageSelectedFormTransalationManager($group)
    {
        $languageSelectedFormTransalationManagerPrepare = self::languageSelectedFormTransalationManagerPrepare();
        $home = 1;
        $attributes = array(
            'langues_etat' => $this->status,
            'group' => $group,
            'home' => $home
        );
        $languageSelectedFormTransalationManager = self::execute($languageSelectedFormTransalationManagerPrepare, $attributes);
        return $languageSelectedFormTransalationManager;
    }

    private function countrySelectedFormTransalationManagerPrepare()
    {
        if (empty(self::$countrySelectedFormTransalationManagerPrepare)) {
            self::$countrySelectedFormTransalationManagerPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_pays,
                pays_abrege,pays_nom
                FROM pays_langues
                LEFT JOIN pays ON pays_langues_pays = pays_id
                WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat AND
                pays_langues_id NOT IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_groupe = :group)
                AND pays_langues_id IN(SELECT donnees_structure_langue_pays FROM donnees_structure WHERE donnees_structure_home=:home)');
        }
        return self::$countrySelectedFormTransalationManagerPrepare;
    }

    public function countrySelectedFormTransalationManager($group)
    {
        $countrySelectedFormTransalationManagerPrepare = self::countrySelectedFormTransalationManagerPrepare();
        $home = 1;
        $attributes = array(
            'pays_etat' => $this->status,
            'group' => $group,
            'home' => $home
        );
        $countrySelectedFormTransalationManager = self::execute($countrySelectedFormTransalationManagerPrepare, $attributes);
        return $countrySelectedFormTransalationManager;
    }

    private function languageSelectedNbPrepare()
    {
        if (empty(self::$languageSelectedNbPrepare)) {
            self::$languageSelectedNbPrepare = self::getDbInstance()->prepare('SELECT
                pays_langues_abrege
                FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$languageSelectedNbPrepare;
    }

    public function languageSelectedNb($beginUrl)
    {
        $languageSelectedNbPrepare = self::languageSelectedNbPrepare();
        $attributes = array(
            'pays_langues_abrege' => $beginUrl,
        );
        self::execute($languageSelectedNbPrepare, $attributes);
        $languageSelectedNb = self::rowCount($languageSelectedNbPrepare, $attributes);
        return $languageSelectedNb;
    }
}