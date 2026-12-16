<?php

declare(strict_types=1);

namespace Core\controller\classes;

class CountriesLanguagesController implements \Core\controller\interfaces\countriesLanguagesControllerInterfaces
{
    private $countriesLanguagesSendDatas;
    private $CountriesLanguagesViewInterface;

    public function __construct(
            \Core\views\interfaces\CountriesLanguagesViewInterface $CountriesLanguagesViewInterface,
            \Core\model\modelSendDatasController\interfaces\CountryLanguageInterface $countriesLanguagesSendDatas
    ) {

        $this->CountriesLanguagesViewInterface = $CountriesLanguagesViewInterface;
        $this->countriesLanguagesSendDatas = $countriesLanguagesSendDatas;
    }

    public function countriesLanguagesTranslation()
    {
        $datas = $this->countriesLanguagesSendDatas->allCountries();
        return $this->CountriesLanguagesViewInterface->languagesSelectionInformations($datas);
    }

    public function languagesSelectionInformations()
    {
        $datas = $this->countriesLanguagesSendDatas->allLanguages();
        return $this->CountriesLanguagesViewInterface->languagesSelectionInformations($datas);
    }

    public function countriesSelectionInformations($countryAbreviated): string
    {
        $datas = $this->countriesLanguagesSendDatas->allCountries($countryAbreviated);
        if ($datas !== null) {
            return $this->CountriesLanguagesViewInterface->countriesSelectionInformations($datas);
        } else {
            return "Aucun pays pour la langue choisie";
        }
    }
}