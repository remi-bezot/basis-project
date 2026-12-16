<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface;
use \Core\model\modelFormate\interfaces\countryLanguage as countryLanguageFormate;

class CountryLanguage implements \Core\model\modelSendDatasController\interfaces\CountryLanguageInterface
{
    private $ManagementUrlLanguage;
    private $countryLanguage;
    private static $countryLanguageId;
    private static $countryLanguageAbbreviated;
    protected $array;
    protected $postLanguageCountry;
    protected $post;
    protected $group;
    private $arrays;

    public function __construct(
            ManagementUrlInterface $ManagementUrlLanguage,
            countryLanguageFormate $CountryLanguageManager
    ) {
        $this->ManagementUrlLanguage = $ManagementUrlLanguage;
        $this->countryLanguage = $CountryLanguageManager;
    }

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

    public function countryLanguageAbbreviatedManager()
    {
        return $this->CountryLanguageManager->langueSelectionneePaysLanguesAbregeManager();
    }

    public function countryLanguageIdManager()
    {
        return $this->CountryLanguageManager->langueSelectionneePaysLanguesIdManager();
    }

    public function languageSelectedDefault()
    {
        return $this->CountryLanguageManager->languageSelectedDefault();
    }

    public function setlangueSelectionneeFormulairesManager()
    {
        return $this->CountryLanguageManager->languageSelectedFormManager();
    }

    public function setpaysSelectionneeFormulairesManager()
    {
        return $this->CountryLanguageManager->countrySelectedFormManager();
    }

    protected function setpaysSelectionneeFormulairesTraductionManager()
    {
        return $this->CountryLanguageManager->paysSelectionneeFormulairesTraductionManager($this->group);
    }

    protected function setlangueSelectionneeFormulairesTraductionManager()
    {
        return $this->CountryLanguageManager->langueSelectionneeFormulairesTraductionManager($this->group);
    }

    protected function languageSelectedUser()
    {
        return $this->CountryLanguageManager->languageSelectedValueAffectedManager();
    }

    public function countryLanguage()
    {
        $configLangue = 1;
        if ($configLangue == 1 && !empty($this->ManagementUrlLanguage->params()["country_language"])) {
            if (!empty($this->ManagementUrlLanguage->params()["country_language"])) {
                $value = $this->ManagementUrlLanguage->params()["country_language"];
                $array = $this->countryLanguage->allCountriesLanguageName();
                foreach ($array as $key => $values) {
                    if ($value === $values) {
                        $countryLanguageName = $values;
                        $countryLanguageId = $this->countryLanguage->allCountriesLanguageId()[$key];
                        return [$countryLanguageName, $countryLanguageId];
                    }
                }
            }
        }
        foreach ($this->countryLanguage->defaultCountryLanguageName() as $key => $datas) {
            $countryLanguageName = $datas;
            $countryLanguageId = $this->countryLanguage->defaultCountryLanguageId()[$key];
            return [$countryLanguageName, $countryLanguageId];
        }
    }

    public function countryLanguageId()
    {
        if (empty(self::$countryLanguageId)) {
            [$countryLanguageName, $countryLanguageId] = $this->countryLanguage();
            self::$countryLanguageId = $countryLanguageId;
            unset($countryLanguageName);
        }
        return self::$countryLanguageId;
    }

    public function countryLanguageAbbreviated()
    {
        if (empty(self::$countryLanguageAbbreviated)) {
            [$countryLanguageName, $countryLanguageId] = $this->countryLanguage();
            self::$countryLanguageAbbreviated = $countryLanguageName;
            unset($countryLanguageId);
        }
        return self::$countryLanguageAbbreviated;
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

    public function allLanguages()
    {
        return $this->countryLanguage->allLanguages();
    }

    public function allCountries($countryAbreviated)
    {
        return $this->countryLanguage->allCountries($countryAbreviated);
    }
}