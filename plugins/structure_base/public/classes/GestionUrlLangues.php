<?php
declare(strict_types=1);

interface GestionUrlLanguesInterface
{
    public function partieLangue();
}

class GestionUrlLangues extends GestionUrl implements GestionUrlLanguesInterface
{
    private string $langue_url = '';
    public function __construct()
    {
        $this->decompositionUrlServerConcatenation();
    }

    public function partieLangue()
    {
        if(!empty(parent::$query_params['langue_pays']))
        {
            $tableau_pays_langue = filetotab("langues_pays.txt");
            if(!empty($tableau_pays_langue[parent::$query_params['langue_pays']]))
            {
                $this->langue_url = parent::$query_params['langue_pays'];
            }
        }
        unset($tableau_pays_langue);

        return $this->langue_url;
    }
}