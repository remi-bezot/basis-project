<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\model\modelSendDatasController\traits;

trait CountryLanguageTrait
{
    private $countryLanguage;
    private $countryLangageAbbreviated;

    private function countryLanguage(\Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface $countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
        return $this->countryLanguage;
    }

    private function countryLanguageAllocation()
    {
        return self::countryLanguage(new \Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage);
    }

    public function countryLanguageId()
    {
        return self::countryLanguageAllocation()->countryLanguageId();
    }

    public function countryLanguageAbbreviated()
    {
        return self::countryLanguageAllocation()->countryLanguageAbbreviated();
    }

    public function countryLanguageCount()
    {
        return self::countryLanguageAllocation()->countryLanguageCount();
    }
}