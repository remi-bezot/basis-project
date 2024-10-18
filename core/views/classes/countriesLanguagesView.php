<?php

declare(strict_types=1);

namespace Core\views\classes;

class countriesLanguagesView implements \Core\views\interfaces\CountriesLanguagesViewInterface
{
    private function countriesSelection($datas)
    {
        $return = '<label for="countriesForm">Choix du pays : </label>
        <select id="countriesForm" name = "countriesForm">
        <option value="">--Choisissez le pays--</option>';

        foreach ($datas as $values) {
            if (empty($arrayLangages[$values['countryId']])) {
                $return .= '<option name = "countriesFormOp" value="' . $values['countryAbreviated'] . '">' . $values['countryName'] . '</option>';
                $arrayLangages[$values['countryId']] = 1;
            }
        }
        $return .= '</select>';
        return $return;
    }

    public function countriesSelectionInformations($datas)
    {
        return $this->countriesSelection($datas);
    }

    private function languagesSelection($datas)
    {
        $return = '<label for="languagesForm">Choix de la langue : </label>
        <select id="languagesForm" name = "languagesForm">
        <option value="">--Choisissez la langue--</option>';

        foreach ($datas as $values) {
            if (empty($arrayLangages[$values['languageId']])) {
                $return .= '<option name = "languagesFormOp" value="' . $values['languageAbreviated'] . '">' . $values['languageName'] . '</option>';
                $arrayLangages[$values['languageId']] = 1;
            }
        }
        $return .= '</select>';
        return $return;
    }

    public function languagesSelectionInformations($datas)
    {
        return $this->languagesSelection($datas);
    }
}