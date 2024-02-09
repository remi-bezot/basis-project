<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

use Core\hybrid\src\model\classes\ManagementUrl;
use \Core\hybrid\src\model\interfaces\ManagementUrlLanguageInterface;
use \Core\hybrid\src\model\interfaces\ArraysInterface;
use \Core\hybrid\src\model\classes\Arrays;

class ManagementUrlLanguage extends ManagementUrl implements ManagementUrlLanguageInterface
{
    private $ArraysFiles;
    private string $countryLanguage = '';

    private function arraysInterface(ArraysInterface $ArraysFiles)
    {
        $this->ArraysFiles = $ArraysFiles;
        return $this->ArraysFiles;
    }

    protected function arraysAssignment()
    {
        return self::arraysInterface(new Arrays);
    }

    protected function filetotab($data)
    {
        return self::arraysAssignment()->filetotab($data);
    }

    public function countryLanguagePart()
    {
        if (!empty(parent::$queryParams['langue_pays'])) {
            $arrayCountryLangage = self::filetotab("langues_pays.txt");
            if (!empty($arrayCountryLangage[parent::$queryParams['langue_pays']])) {
                $this->countryLanguage = parent::$queryParams['langue_pays'];
            }
        }
        unset($arrayCountryLangage);
        return $this->countryLanguage;
    }
}