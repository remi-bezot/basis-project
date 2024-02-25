<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\interfaces\ManagementUrlLanguageInterface;
use Core\model\modelSendDatasController\classes\ManagementUrlLanguage;

class CountryLanguage implements \Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface
{
    private $UrlManagementLanguage;
    private $CountryLanguageManager;
    private static $countryLanguageIdDatas;
    private static $langageCountryAbbreviatedDatas;
    private static $countryLanguageCountDatas;
    private static $countryLanguageId;
    private static $countryLanguageAbbreviated;
    private static $countryLanguageCount;
    protected $array;
    protected $postLanguageCountry;
    protected $post;
    protected $group;
    private $arrays;

    public function setArray($array)
    {
        if (!is_array($array)) {
            $array = array();
        }
        $this->array = $array;
    }

    public function setPostUrl($postLanguageCountry)
    {
        $this->postLanguageCountry = $postLanguageCountry;
    }

    public function setPost($post)
    {
        $this->post = $post;
    }

    public function setGroup($group)
    {
        $this->group = $group;
    }

    private function managementUrlLanguageInterface(ManagementUrlLanguageInterface $UrlManagementLanguage)
    {
        return $this->UrlManagementLanguage = $UrlManagementLanguage;
    }

    protected function managementUrlLanguageAllocation()
    {
        return $this->managementUrlLanguageInterface(new ManagementUrlLanguage);
    }

    protected function countryLanguagePart()
    {
        return $this->managementUrlLanguageAllocation()->countryLanguagePart();
    }

    private function countryLanguageManagerInterface(\Plugins\multiLanguage\model\modelManager\interfaces\CountryLanguageManagerInterface $CountryLanguageManager)
    {
        return $this->CountryLanguageManager = $CountryLanguageManager;
    }

    protected function countryLanguageManagerAllocation()
    {
        return $this->countryLanguageManagerInterface(new \Plugins\multiLanguage\model\modelManager\classes\CountryLanguageManager);
    }

    public function countryLanguageAbbreviatedManager()
    {
        return $this->countryLanguageManagerAllocation()->langueSelectionneePaysLanguesAbregeManager();
    }

    public function countryLanguageIdManager()
    {
        return $this->countryLanguageManagerAllocation()->langueSelectionneePaysLanguesIdManager();
    }

    public function languageSelectedDefault()
    {
        return $this->countryLanguageManagerAllocation()->languageSelectedDefault();
    }

    public function setlangueSelectionneeFormulairesManager()
    {
        return $this->countryLanguageManagerAllocation()->languageSelectedFormManager();
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return $this->countryLanguageManagerAllocation()->countrySelectedFormManager();
    }

    protected function setpaysSelectionneeFormulairesTraductionManager()
    {
        return $this->countryLanguageManagerAllocation()->paysSelectionneeFormulairesTraductionManager($this->group);
    }

    protected function setlangueSelectionneeFormulairesTraductionManager()
    {
        return $this->countryLanguageManagerAllocation()->langueSelectionneeFormulairesTraductionManager($this->group);
    }

    protected function languageSelectedUser()
    {
        return $this->countryLanguageManagerAllocation()->languageSelectedValueAffectedManager();
    }

    private function countryLanguage()
    {
        if ((empty(self::$countryLanguageIdDatas) && empty(self::$langageCountryAbbreviatedDatas) && empty(self::$countryLanguageCountDatas))) {
            if (!empty($this->countryLanguagePart())) {
                $datas = $this->languageSelectedUser();
                if ($datas->count == 1) {
                    self::$countryLanguageIdDatas = $datas->pays_langues_id;
                    self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                    self::$countryLanguageCountDatas = $datas->count;
                    unset($datas);
                } else {
                    $datas = $this->languageSelectedDefault();
                    self::$countryLanguageIdDatas = $datas->pays_langues_id;
                    self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                    self::$countryLanguageCountDatas = $datas->count;
                    unset($datas);
                }
            } else {
                $datas = $this->languageSelectedDefault();
                self::$countryLanguageIdDatas = $datas->pays_langues_id;
                self::$langageCountryAbbreviatedDatas = $datas->pays_langues_abrege;
                self::$countryLanguageCountDatas = $datas->count;
                unset($datas);
            }
        }
        return[self::$countryLanguageIdDatas, self::$langageCountryAbbreviatedDatas, self::$countryLanguageCountDatas];
    }

    public function countryLanguageId()
    {
        if (empty(self::$countryLanguageId)) {
            [$countryLanguageIdDatas, $countryLanguageAbbreviatedDatas, $countryLanguageCountDatas] = $this->countryLanguage();
            self::$countryLanguageId = $countryLanguageIdDatas;
            unset($countryLanguageAbbreviatedDatas);
            unset($countryLanguageCountDatas);
        }
        return self::$countryLanguageId;
    }

    public function countryLanguageAbbreviated()
    {
        if (empty(self::$countryLanguageAbbreviated)) {
            [$countryLanguageIdDatas, $countryLanguageAbbreviatedDatas, $countryLanguageCountDatas] = $this->countryLanguage();
            self::$countryLanguageAbbreviated = $countryLanguageAbbreviatedDatas;
            unset($countryLanguageIdDatas);
            unset($countryLanguageCountDatas);
        }
        return self::$countryLanguageAbbreviated;
    }

    public function countryLanguageCount()
    {
        if (empty(self::$countryLanguageCount)) {
            [$countryLanguageIdDatas, $countryLanguageAbbreviatedDatas, $countryLanguageCountDatas] = $this->countryLanguage();
            self::$countryLanguageCount = $countryLanguageCountDatas;
            unset($countryLanguageIdDatas);
            unset($countryLanguageAbbreviatedDatas);
        }
        return self::$countryLanguageCount;
    }

    protected function constructArray($wordArray)
    {
        foreach ($wordArray as $wordDatas) {
            if (!empty($this->array[$wordDatas[0]][$wordDatas[1]])) {
                $array[] = $this->array[$wordDatas[0]][$wordDatas[1]];
            } else {
                $array[] = '';
            }
        }
        $this->arrays = $array;
        return $this->arrays;
    }

    public function CountryLanguageSelected()
    {
        if (!empty($this->post['languagesForm']) && !empty($this->post['countriesForm'])) {
            if (!empty($this->post['languagesForm'])) {
                $language = $this->post['languagesForm'];
            }
            if (!empty($this->post['countriesForm'])) {
                $country = $this->post['countriesForm'];
            }
            $countryLanguageAbbreviated = "$language-$country";
        } elseif (!empty($this->post['languagesTranslationForm']) && !empty($this->post['countriesTranslationForm'])) {
            if (!empty($this->post['languagesTranslationForm'])) {
                $language = $this->post['languagesTranslationForm'];
            }
            if (!empty($this->post['countriesTranslationForm'])) {
                $country = $this->post['countriesTranslationForm'];
            }
            $countryLanguageAbbreviated = "$language-$country";
        } else {
            $countryLanguageAbbreviated = $this->post['langue_pays_abrege'];
        }
        return $countryLanguageAbbreviated;
    }
    
    public function langueSelectionneeTraductionPublic()
    {
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $langueSelectionneeFormulairesManager = $this->setlangueSelectionneeFormulairesManager();

        $wordArray = [
            [$langageCountryAbbreviated, 3],
            [$langageCountryAbbreviated, 4],
        ];
        $this->constructArray($wordArray);
        $return = '<label for="langues">' . $this->arrays[0] . ' :</label>
        <select id="langues">
        <option value="">--' . $this->arrays[1] . '--</option>';

        foreach ($langueSelectionneeFormulairesManager as $datas) {
            if (empty($arrayLangages[$datas->pays_langues_langue])) {
                $return .= '<option value="' . $datas->langues_abrege . '">' . $datas->langues_nom . '</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function paysSelectionneeTraductionPublic()
    {
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $paysSelectionneeFormulairesManager = $this->setpaysSelectionneeFormulairesManager();
        $wordArray = [
            [$langageCountryAbbreviated, 1],
            [$langageCountryAbbreviated, 2],
        ];
        $this->constructArray($wordArray);
        $return = '<label for="pays">' . $this->arrays[0] . ' : </label>

        <select id="pays">
        <option value="">--' . $this->arrays[1] . '--</option>';

        foreach ($paysSelectionneeFormulairesManager as $datas) { // on effectue une boucle pour obtenir les donn�es
            if (empty($arrayLangages[$datas->pays_langues_pays])) {
                $return .= '<option name = "pays_select" value="' . $datas->pays_abrege . '">' . $datas->pays_nom . '</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
    
    public function languageSelectedFormAdmin()
    {
        $langueSelectionneeFormulairesManager = $this->setlangueSelectionneeFormulairesManager();
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 3],
            [$langageCountryAbbreviated, 4],
        ];
        $arrays = $this->constructArray($wordArray);

        $return = '<label for="languagesForm">' . $arrays[0] . ' :</label>

        <select id="languagesForm" name="languagesForm">
        <option value="">--' . $arrays[1] . '--</option>';

        foreach ($langueSelectionneeFormulairesManager as $datas) {
            if (empty($arrayLangages[$datas->pays_langues_langue])) {
                $return .= '<option value="' . $datas->langues_abrege . '">' . $datas->langues_nom . '</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function countriesSelectedFormAdmin()
    {
        $paysSelectionneeFormulairesManager = $this->setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 1],
            [$langageCountryAbbreviated, 2],
        ];
        $arrays = $this->constructArray($wordArray);
        $return = '<label for="countriesForm">' . $arrays[0] . ' : </label>
        <select id="countriesForm" name = "countriesForm">
        <option value="">--' . $arrays[1] . '--</option>';

        foreach ($paysSelectionneeFormulairesManager as $datas) { // on effectue une boucle pour obtenir les donn�es
            if (empty($arrayLangages[$datas->pays_langues_pays])) {
                $return .= '<option name = "countriesFormOp" value="' . $datas->pays_abrege . '">' . $datas->pays_nom . '</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function languagesTranslationInterface()
    {
        $langueSelectionneeFormulairesManager = $this->setlangueSelectionneeFormulairesManager();
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 2],
            [$langageCountryAbbreviated, 4],
        ];
        $arrays = $this->constructArray($wordArray);
        $return = '<label for="languagesTranslationInterface">' . $arrays[0] . ' :</label>
        <select name = "languagesTranslationInterface" id="languagesTranslationInterface">
        <option value="">--' . $arrays[1] . '--</option>';

        foreach ($langueSelectionneeFormulairesManager as $datas) {
            if (empty($arrayLangages[$datas->pays_langues_langue])) {
                $return .= '<option value="' . $datas->langues_abrege . '">' . $datas->langues_nom . '</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function countriesTranslationInterface()
    {
        $paysSelectionneeFormulairesManager = $this->setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 7],
            [$langageCountryAbbreviated, 8],
        ];
        $arrays = $this->constructArray($wordArray);
        $return = '<label for="countriesTranslationInterface">' . $arrays[0] . ' : </label>

        <select name = "countriesTranslationInterface" id="countriesTranslationInterface">
        <option value="">--' . $arrays[1] . '--</option>';

        foreach ($paysSelectionneeFormulairesManager as $datas) { // on effectue une boucle pour obtenir les donn�es
            if (empty($arrayLangages[$datas->pays_langues_pays])) {
                $return .= '<option value="' . $datas->pays_abrege . '">' . $datas->pays_nom . '</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function languageTranslationForm()
    {
        $langueSelectionneeFormulairesManager = $this->setlangueSelectionneeFormulairesTraductionManager();
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 2],
            [$langageCountryAbbreviated, 4],
        ];
        $arrays = $this->constructArray($wordArray);
        $return = '<label for="languagesTranslationForm">' . $arrays[0] . ' :</label>
        <select name = "languagesTranslationForm" id="languagesTranslationForm">
        <option value="">--' . $arrays[1] . '--</option>';

        foreach ($langueSelectionneeFormulairesManager as $datas) {
            if (empty($arrayLangages[$datas->pays_langues_langue])) {
                $return .= '<option value="' . $datas->langues_abrege . '">' . $datas->langues_nom . '</option>';
                $arrayLangages[$datas->pays_langues_langue] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }

    public function CountriesTranslationForm()
    {
        $paysSelectionneeFormulairesManager = $this->setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = $this->countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 7],
            [$langageCountryAbbreviated, 8],
        ];
        $arrays = $this->constructArray($wordArray);
        $return = '<label for="countriesTranslationForm">' . $arrays[0] . ' : </label>

        <select name = "countriesTranslationForm" id="countriesTranslationForm">
        <option value="">--' . $arrays[1] . '--</option>';

        foreach ($paysSelectionneeFormulairesManager as $datas) { // on effectue une boucle pour obtenir les donn�es
            if (empty($arrayLangages[$datas->pays_langues_pays])) {
                $return .= '<option value="' . $datas->pays_abrege . '">' . $datas->pays_nom . '</option>';
                $arrayLangages[$datas->pays_langues_pays] = 1;
            }
        }
        $return .= '</select>';

        return $return;
    }
}