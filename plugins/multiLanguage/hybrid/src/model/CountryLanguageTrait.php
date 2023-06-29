<?php
declare(strict_types=1);

namespace Plugins\multiLanguage\hybrid\src\model ;

use \Plugins\multiLanguage\hybrid\src\model\LangueSelectionneeInterface ;
use \Plugins\multiLanguage\hybrid\src\model\LangueSelectionnee ;

trait CountryLanguageTrait
{
    private $countryLangageAbbreviated;

    private function setLangueSelectionnee(LangueSelectionneeInterface $langageSelected)
    {
        $this->langageSelected=$langageSelected;
        return $this->langageSelected;
    }

    private function getLangueSelectionnee()
    {
        return self::setLangueSelectionnee(new LangueSelectionnee);
    }

    public function languageCountryId()
    {
        return self::getLangueSelectionnee()->languageCountryId();
    }
    
    public function languageCountryAbbreviated()
    {
        return self::getLangueSelectionnee()->languageCountryAbbreviated();
    }
    
    public function languageCountryCount()
    {
        return self::getLangueSelectionnee()->languageCountryCount();
    }
}