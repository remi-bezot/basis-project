<?php
declare(strict_types=1);

class GestionUrlLangues extends GestionUrl implements GestionUrlLanguesInterface
{
    private string $langageUrl = '';
    public function __construct()
    {
        $this->decompositionUrlServerConcatenation();
    }

    public function partieLangue()
    {
        if(!empty(parent::$query_params['langue_pays']))
        {
            $arrayCountryLangage = filetotab("langues_pays.txt");
            if(!empty($arrayCountryLangage[parent::$query_params['langue_pays']]))
            {
                $this->langageUrl = parent::$query_params['langue_pays'];
            }
        }
        unset($arrayCountryLangage);

        return $this->langageUrl;
    }
}