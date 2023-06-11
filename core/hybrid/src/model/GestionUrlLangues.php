<?php
declare(strict_types=1);

namespace Core\hybrid\src\model ;

use \Core\hybrid\src\model\GestionUrl ;
use \Core\hybrid\src\model\GestionUrlLanguesInterface ;
use \Core\hybrid\src\model\ArraysInterface ;
use \Core\hybrid\src\model\Arrays ;

class GestionUrlLangues extends GestionUrl implements GestionUrlLanguesInterface
{
    private string $langageCountry = '';
    
    private function arraysInterface(ArraysInterface $arraysFiles)
    {
        $this->arraysFiles=$arraysFiles;
        return $this->arraysFiles;
    }

    protected function arrays()
    {
        return self::arraysInterface(new Arrays);
    }
    
    protected function filetotab($data)
    {
        return self::arrays()->filetotab($data);
    }

    public function languageCountryPart()
    {
        if(!empty(parent::$queryParams['langue_pays']))
        {
            $arrayCountryLangage = self::filetotab("langues_pays.txt");
            if(!empty($arrayCountryLangage[parent::$queryParams['langue_pays']]))
            {
                $this->langageCountry = parent::$queryParams['langue_pays'];
            }
        }
        unset($arrayCountryLangage);

        return $this->langageCountry;
    }
}