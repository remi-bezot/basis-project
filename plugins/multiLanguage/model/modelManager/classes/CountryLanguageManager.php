<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\model\modelManager\classes;

use Core\model\modelManager\traits\DataBaseRequestsPDOTrait;
use Core\model\modelSendDatasController\interfaces\ManagementUrlLanguageInterface;
use Core\model\modelSendDatasController\classes\ManagementUrlLanguage;

class CountryLanguageManager implements \Plugins\multiLanguage\model\modelManager\interfaces\CountryLanguageManagerInterface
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

    private function urlManagementLanguageInterface(ManagementUrlLanguageInterface $UrlManagementLanguage)
    {
        return $this->UrlManagementLanguage = $UrlManagementLanguage;
    }

    protected function urlManagementLanguageAllocation()
    {
        return $this->urlManagementLanguageInterface(new ManagementUrlLanguage);
    }

    protected function countryLanguagePart()
    {
        return $this->urlManagementLanguageAllocation()->countryLanguagePart();
    }

    private function languageSelectedDefaultPrepare()
    {
        if (empty(self::$languageSelectedDefaultPrepare)) {
            self::$languageSelectedDefaultPrepare = $this->getDbInstance()->prepare('SELECT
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
        $languageSelectedDefault = $this->execute($languageSelectedDefaultPrepare, $attributes, 1);
        return $languageSelectedDefault;
    }

    private function languageSelectedValueAffectedPrepare()
    {
        if (empty(self::$languageSelectedValueAffectedPrepare)) {
            self::$languageSelectedValueAffectedPrepare = $this->getDbInstance()->prepare('SELECT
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
        $languageSelectedValueAffectedPrepare = $this->languageSelectedValueAffectedPrepare();
        $attributes = array(
            'pays_langues_abrege' => $this->countryLanguagePart()
        );
        $languageSelectedValueAffected = $this->execute($languageSelectedValueAffectedPrepare, $attributes, 1);
        return $languageSelectedValueAffected;
    }

    public function languageSelectedCountryLanguageAbbreviatedManager()
    {
        $languageSelectedDefault = $this->languageSelectedDefault();
        $countryLanguageAbbreviated = $languageSelectedDefault['pays_langues_abrege'];
        return $countryLanguageAbbreviated;
    }

    public function languageSelectedCountryLanguageIdManager()
    {
        $languageSelectedDefault = $this->languageSelectedDefault();
        $countryLanguageId = $languageSelectedDefault['pays_langues_id'];
        return $countryLanguageId;
    }

    private function languageSelectedFormManagerPrepare()
    {
        if (empty(self::$languageSelectedFormManagerPrepare)) {
            self::$languageSelectedFormManagerPrepare = $this->getDbInstance()->prepare('SELECT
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
        $languageSelectedFormManagerPrepare = $this->languageSelectedFormManagerPrepare();
        $attributes = array(
            'langues_etat' => $this->status,
        );
        $languageSelectedFormManager = $this->execute($languageSelectedFormManagerPrepare, $attributes);
        return $languageSelectedFormManager;
    }

    private function countrySelectedFormManagerPrepare()
    {
        if (empty(self::$countrySelectedFormManagerPrepare)) {
            self::$countrySelectedFormManagerPrepare = $this->getDbInstance()->prepare('SELECT
                pays_langues_pays,pays_abrege,pays_nom
                FROM pays_langues
                LEFT JOIN pays ON pays_langues_pays = pays_id
                WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat');
        }
        return self::$countrySelectedFormManagerPrepare;
    }

    public function countrySelectedFormManager()
    {
        $countrySelectedFormManagerPrepare = $this->countrySelectedFormManagerPrepare();
        $attributes = array(
            'pays_etat' => $this->status,
        );
        $countrySelectedFormManager = $this->execute($countrySelectedFormManagerPrepare, $attributes);
        return $countrySelectedFormManager;
    }

    private function languageSelectedFormTransalationManagerPrepare()
    {
        if (empty(self::$languageSelectedFormTransalationManagerPrepare)) {
            self::$languageSelectedFormTransalationManagerPrepare = $this->getDbInstance()->prepare('SELECT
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
        $languageSelectedFormTransalationManagerPrepare = $this->languageSelectedFormTransalationManagerPrepare();
        $home = 1;
        $attributes = array(
            'langues_etat' => $this->status,
            'group' => $group,
            'home' => $home
        );
        $languageSelectedFormTransalationManager = $this->execute($languageSelectedFormTransalationManagerPrepare, $attributes);
        return $languageSelectedFormTransalationManager;
    }

    private function countrySelectedFormTransalationManagerPrepare()
    {
        if (empty(self::$countrySelectedFormTransalationManagerPrepare)) {
            self::$countrySelectedFormTransalationManagerPrepare = $this->getDbInstance()->prepare('SELECT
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
        $countrySelectedFormTransalationManagerPrepare = $this->countrySelectedFormTransalationManagerPrepare();
        $home = 1;
        $attributes = array(
            'pays_etat' => $this->status,
            'group' => $group,
            'home' => $home
        );
        $countrySelectedFormTransalationManager = $this->execute($countrySelectedFormTransalationManagerPrepare, $attributes);
        return $countrySelectedFormTransalationManager;
    }

    private function languageSelectedNbPrepare()
    {
        if (empty(self::$languageSelectedNbPrepare)) {
            self::$languageSelectedNbPrepare = $this->getDbInstance()->prepare('SELECT
                pays_langues_abrege
                FROM pays_langues
                WHERE pays_langues_abrege = :pays_langues_abrege');
        }
        return self::$languageSelectedNbPrepare;
    }

    public function languageSelectedNb($beginUrl)
    {
        $languageSelectedNbPrepare = $this->languageSelectedNbPrepare();
        $attributes = array(
            'pays_langues_abrege' => $beginUrl,
        );
        $this->execute($languageSelectedNbPrepare, $attributes);
        $languageSelectedNb = $this->rowCount($languageSelectedNbPrepare, $attributes);
        return $languageSelectedNb;
    }
}