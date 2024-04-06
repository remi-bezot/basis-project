<?php

namespace Core\model\modelCheckDatas\classes;

class CountryLanguageValues implements \Core\model\modelCheckDatas\interfaces\CountryLanguageValuesInterface
{
    public function countryLanguageName(&$path)
    {
        $array = array("fr-FR", "fr-EN");
        //$this->explodeTitlePartWithoutEndSlash();
        $configLangue = 1;
        if ($configLangue == 1) {
            foreach ($path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($path[$key]);
                    return $value;
                }
            }
        } else {
            foreach ($path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($path[$key]);
                    return $value;
                }
            }
        }
        return $this->defaultCountryLanguage();
    }
}