<?php

namespace Core\model\modelFormate\classes;

class countryLanguage implements \Core\model\modelFormate\interfaces\countryLanguage
{
    private $CountryLanguageManagerInterface;

    public function __construct(
            \Core\model\modelManager\interfaces\CountryLanguageManagerInterface $CountryLanguageManagerInterface
    ) {

        $this->CountryLanguageManagerInterface = $CountryLanguageManagerInterface;
    }

    private function allCountriesLanguageManager()
    {
        $allCountriesLanguage = $this->CountryLanguageManagerInterface->allCountriesLanguageManager();
        foreach ($allCountriesLanguage as $countryLanguage) {
            $countryLanguageNameArray[] = $countryLanguage->pays_langues_abrege;
            $countryLanguageIdArray[] = $countryLanguage->pays_langues_id;
        }
        return [$countryLanguageNameArray, $countryLanguageIdArray];
    }

    public function allCountriesLanguageName()
    {
        return $this->allCountriesLanguageManager()[0];
    }

    public function allCountriesLanguageId()
    {
        return $this->allCountriesLanguageManager()[1];
    }

    private function defaultCountryLanguageManager()
    {
        $defaultCountryLanguageManager = $this->CountryLanguageManagerInterface->languageSelectedDefault();
        foreach ($defaultCountryLanguageManager as $countryLanguage) {
            $countryLanguageNameArray[$countryLanguage->pays_langues_abrege] = $countryLanguage->pays_langues_abrege;
            $countryLanguageIdArray[$countryLanguage->pays_langues_abrege] = $countryLanguage->pays_langues_id;
        }
        return [$countryLanguageNameArray, $countryLanguageIdArray];
    }

    public function defaultCountryLanguageName()
    {
        return $this->defaultCountryLanguageManager()[0];
    }

    public function defaultCountryLanguageId()
    {
        return $this->defaultCountryLanguageManager()[1];
    }

    public function allLanguages()
    {
        $allCountriesManager = $this->CountryLanguageManagerInterface->allLanguagesManager();
        foreach ($allCountriesManager as $datas) {
            $array[] = [
                "languageId" => $datas->langues_id,
                "languageName" => $datas->langues_nom,
                "languageAbreviated" => $datas->langues_abrege,
            ];
        }
        return $array;
    }

    public function allCountries($countryAbreviated)
    {
        $allCountriesManager = $this->CountryLanguageManagerInterface->allCountriesManager($countryAbreviated);
        if ($allCountriesManager !== null) {
            foreach ($allCountriesManager as $datas) {
                $array[] = [
                    "countryId" => $datas->pays_id,
                    "countryName" => $datas->pays_nom,
                    "countryAbreviated" => $datas->pays_abrege,
                ];
            }
            return $array;
        } else {
            return null;
        }
    }
}