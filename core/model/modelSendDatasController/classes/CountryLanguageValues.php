<?php

namespace Core\model\modelSendDatasController\classes;

class CountryLanguageValues
{
    public function countryLanguageName()
    {
        $array = array("fr-FR", "fr-EN");
        //$this->explodeTitlePartWithoutEndSlash();
        $configLangue = 1;
        if ($configLangue == 1) {
            foreach ($this->path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($this->path[$key]);
                    return $value;
                }
            }
        } else {
            foreach ($this->path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($this->path[$key]);
                    return $value;
                }
            }
        }
        return $this->defaultCountryLanguage();
    }
}