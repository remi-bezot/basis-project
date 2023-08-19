<?php
declare(strict_types=1);

namespace Core\hybrid\src\model\classes ;

use \Core\hybrid\src\model\classes\GestionUrl ;
use \Core\hybrid\src\model\interfaces\GestionUrlLanguesInterface ;
use \Core\hybrid\src\model\interfaces\ArraysInterface ;
use \Core\hybrid\src\model\classes\Arrays ;

class GestionUrlLangues extends GestionUrl implements GestionUrlLanguesInterface
{
    private $arraysFiles;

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