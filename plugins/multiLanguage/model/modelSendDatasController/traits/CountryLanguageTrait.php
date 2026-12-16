<?php

declare(strict_types=1);

namespace Plugins\multiLanguage\model\modelSendDatasController\traits;

trait CountryLanguageTrait
{
    private $countryLanguage;
    private $countryLangageAbbreviated;

    private function countryLanguage(\Core\model\modelSendDatasController\interfaces\CountryLanguageInterface $countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
        return $this->countryLanguage;
    }

    public function countryLanguageId()
    {
        return $this->countryLanguage->countryLanguageId();
    }

    public function countryLanguageAbbreviated()
    {
        return $this->countryLanguage->countryLanguageAbbreviated();
    }

    public function countryLanguageCount()
    {
        return $this->countryLanguage->countryLanguageCount();
    }
}