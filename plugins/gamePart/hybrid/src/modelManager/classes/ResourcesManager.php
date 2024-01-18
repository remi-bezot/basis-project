<?php
declare(strict_types=1);
namespace Plugins\gamePart\hybrid\src\modelManager\classes ;

use \Core\hybrid\src\modelManager\traits\DataBaseRequestsPDOTrait ;
use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class ResourcesManager implements \Plugins\gamePart\hybrid\src\modelManager\interfaces\ResourcesManagerInterface
{
    use DataBaseRequestsPDOTrait,CountryLanguageTrait;

    protected $langageCountryAbbreviated;
    protected $urlTitle;
    protected $memberId;
    
    public function setLanguageCountryAbbreviated($langageCountryAbbreviated)
    {
        $this->langageCountryAbbreviated=$langageCountryAbbreviated;
    }
    
    public function setUrlTitle($urlTitle)
    {
        $this->urlTitle=$urlTitle;
    }
    
    public function setMemberId($memberId)
    {
        $this->memberId=$memberId;
    }
}