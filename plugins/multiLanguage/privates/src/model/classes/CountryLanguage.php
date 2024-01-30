<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\privates\src\model\classes;

class CountryLanguage extends \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage
{
    private $countryLanguageManager;

    private function countryLanguageManager(Plugins\multiLanguage\privates\src\modelManager\interfaces\CountryLanguageManagerInterface $countryLanguageManager)
    {
        $this->countryLanguageManager = $countryLanguageManager;
        return $this->countryLanguageManager;
    }

    protected function countryLanguageManagerAllocation()
    {
        return self::countryLanguageManager(new \Plugins\multiLanguage\privates\src\modelManager\classes\CountryLanguageManager);
    }

    public function languageSelectedFormAdmin()
    {
        $langueSelectionneeFormulairesManager = parent::setlangueSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 3],
            [$langageCountryAbbreviated, 4],
        ];
        $arrays = parent::constructArray($wordArray);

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
        $paysSelectionneeFormulairesManager = parent::setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 1],
            [$langageCountryAbbreviated, 2],
        ];
        $arrays = parent::constructArray($wordArray);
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
        $langueSelectionneeFormulairesManager = parent::setlangueSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 2],
            [$langageCountryAbbreviated, 4],
        ];
        $arrays = parent::constructArray($wordArray);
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
        $paysSelectionneeFormulairesManager = parent::setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 7],
            [$langageCountryAbbreviated, 8],
        ];
        $arrays = parent::constructArray($wordArray);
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
        $langueSelectionneeFormulairesManager = parent::setlangueSelectionneeFormulairesTraductionManager();
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 2],
            [$langageCountryAbbreviated, 4],
        ];
        $arrays = parent::constructArray($wordArray);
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
        $paysSelectionneeFormulairesManager = parent::setpaysSelectionneeFormulairesManager();
        $langageCountryAbbreviated = parent::countryLanguageAbbreviated();
        $wordArray = [
            [$langageCountryAbbreviated, 7],
            [$langageCountryAbbreviated, 8],
        ];
        $arrays = parent::constructArray($wordArray);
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