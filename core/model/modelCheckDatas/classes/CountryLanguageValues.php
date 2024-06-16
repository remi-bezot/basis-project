<?php

namespace Core\model\modelCheckDatas\classes;

class CountryLanguageValues implements \Core\model\modelCheckDatas\interfaces\CountryLanguageValuesInterface
{
    private static $countryLanguage;
    private static $pathUsed = [];

    private function defaultCountryLanguage()
    {
        return "fr-FR";
    }

    public function countryLanguageNamePath($path)
    {
        if (empty(self::$countryLanguage)) {
            $array = array("fr-FR", "fr-EN");
            //$this->explodeTitlePartWithoutEndSlash();
            $configLangue = 1;
            if ($configLangue == 1) {
                foreach ($path as $key => $value) {
                    if (in_array($value, $array)) {
                        self::$pathUsed[$key] = $value;
                        //unset($path[$key]);
                        self::$countryLanguage = $value;
                    }
                }
            } else {
                foreach ($path as $key => $value) {
                    if (in_array($value, $array)) {
                        self::$pathUsed[$key] = $value;
                        //unset($path[$key]);
                        self::$countryLanguage = $value;
                    }
                }
            }
            self::$countryLanguage = $this->defaultCountryLanguage();
        }
        return [self::$countryLanguage, self::$pathUsed];
    }

    private function countryLanguageName($path)
    {
        if (is_array($path)) {
            if (!empty($path[0])) {
                return $path[0];
            }
        }
        if (is_string($path) && !empty($path)) {
            return $path;
        }
        return null;
    }

    public function countryLanguageStatus($path)
    {
        $array = ["fr-FR", "fr-EN"];

        if ($this->countryLanguageName($path) !== null) {
            if (in_array($this->countryLanguageName($path), $array)) {
                return true;
            }
        }
        return false;
    }

    public function countryLanguageReturn($path)
    {
        if ($this->countryLanguageStatus($path) === true) {
            return $this->countryLanguageName($path);
        }
        return $this->defaultCountryLanguage();
    }

    public function pathUsed($path)
    {
        return $this->countryLanguageNamePath($path)[1];
    }
}