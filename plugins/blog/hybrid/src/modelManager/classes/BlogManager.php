<?php
declare(strict_types=1);
namespace Plugins\blog\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;
use \Plugins\blog\hybrid\src\modelManager\interfaces\BlogManagerInterface ;

class BlogManager implements BlogManagerInterface
{
    use DataBaseRequestsPDOTrait,CountryLanguageTrait;

    protected $langageCountryAbbreviated;
    protected $urlTitle;
    
    public function setLanguageCountryAbbreviated($langageCountryAbbreviated)
    {
        $this->langageCountryAbbreviated=$langageCountryAbbreviated;
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }
}