<?php
declare(strict_types=1);

namespace Plugins\multiLanguage\hybrid\src\model\traits ;

trait CountryLanguageTrait
{
    private $countryLanguage;

    private $countryLangageAbbreviated;

    private function countryLanguage(\Plugins\multiLanguage\hybrid\src\model\interfaces\CountryLanguageInterface $countryLanguage)
    {
        $this->countryLanguage=$countryLanguage;
        return $this->countryLanguage;
    }

    private function countryLanguageAllocation()
    {
        return self::countryLanguage(new \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage);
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