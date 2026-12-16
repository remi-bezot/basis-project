<?php
declare(strict_types=1);
namespace Plugins\gamePart\hybrid\views ;

use \Plugins\multiLanguage\hybrid\src\model\traits\CountryLanguageTrait ;

class ResourcesViews
{
    use CountryLanguageTrait;
    
    private $ResourcesInterface;

    protected $traductionStatiqueBlog;
    protected $countryLanguageAbbreviated;

    public function __construct()
    {
    }
    public function setLanguageCountryAbbreviated($countryLanguageAbbreviated)
    {
        $this->countryLanguageAbbreviated=$countryLanguageAbbreviated;
    }
    private function resources(\Plugins\gamePart\hybrid\src\model\interfaces\ResourcesInterface $ResourcesInterface)
    {
        $this->ResourcesInterface=$ResourcesInterface;
        return $this->ResourcesInterface;
    }
    protected function resourcesAllocation()
    {
        return self::resources(new \Plugins\gamePart\hybrid\src\model\classes\Resources);
    }
}