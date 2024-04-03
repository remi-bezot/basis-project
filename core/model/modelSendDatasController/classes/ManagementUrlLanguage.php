<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use Core\model\modelSendDatasController\classes\ManagementUrl;
use Core\model\modelSendDatasController\interfaces\ManagementUrlLanguageInterface;
use Core\model\modelSendDatasController\interfaces\ArraysInterface;

class ManagementUrlLanguage extends ManagementUrl implements ManagementUrlLanguageInterface
{
    private $ArraysInterface;
    private string $countryLanguage = '';

    public function __construct(ArraysInterface $ArraysInterface)
    {
        $this->ArraysInterface = $ArraysInterface;
    }

    protected function filetotab($data)
    {
        return $this->ArraysInterface->filetotab($data);
    }

    private function queryParamsCountryLanguage()
    {
        return parent::returnQueryParams()['langue_pays'];
    }

    private function hasQueryParamsCountryLanguage()
    {
        if (parent::hasQueryParams() === true) {
            if (!empty($this->queryParamsCountryLanguage())) {
                return true;
            }
        }
        return false;
    }

    public function countryLanguagePart()
    {
        if ($this->hasQueryParamsCountryLanguage() === true) {
            $arrayCountryLangage = self::filetotab("langues_pays.txt");
            if (!empty($arrayCountryLangage[parent::$queryParams['langue_pays']])) {
                $this->countryLanguage = parent::$queryParams['langue_pays'];
            }
        }
        unset($arrayCountryLangage);
        return $this->countryLanguage;
    }
}