<?php
declare(strict_types=1);
namespace StructureBase\mixte\classes ;

class GestionUrlTitre extends GestionUrl implements GestionUrlTitreInterface
{
    private int $i=1;
    public function __construct()
    {
        $this->decompositionUrlServerConcatenation();
    }
    private function partieTitre()
    {
        if(!empty(parent::$query_params))
        {
            if(!empty(parent::$query_params['titre_url']))
            {
                $urlTitle = parent::$query_params['titre_url'];
            }
            else
            {
                $urlTitle = '';
            }
        }
        else
        {
            $urlTitle = '';
        }
        $urlTitle=rtrim($urlTitle,'/');

        return $urlTitle;
    }

    private function explodeTitre()
    {
        $titlePart = self::partieTitre();

        if(!empty($titlePart))
        {
            $finalExplodeTitle=explode('/',$titlePart);
        }
        else
        {
            $finalExplodeTitle = '';
        }

        return $finalExplodeTitle;
    }

    public function explodeTitre2()
    {
        $titlePart = self::partieTitre();

        if(!empty($titlePart))
        {
            $finalExplodeTitle=explode('/',$titlePart);

            if(count($finalExplodeTitle) == 1)
            {
                $finalExplodeTitle = $titlePart;
            }
        }
        elseif(empty($titlePart))
        {
            $finalExplodeTitle = '';
        }
        else
        {
            $finalExplodeTitle = $titlePart;
        }
        return $finalExplodeTitle;
    }

    public function explodeTitreRacine($titlePart)
    {
        if(!empty($titlePart))
        {
            $finalExplodeTitle=explode('/',$titlePart);

            $root = $finalExplodeTitle[0];
        }
        else
        {
            $root = '';
        }
        return $root;
    }

    public function nbTitre()
    {
        $explodeTitle=self::explodeTitre2();
        if(is_array($explodeTitle))
        {
            $numberExplode = count($explodeTitle);
        }
        elseif($explodeTitle == '')
        {
            $numberExplode = 0;
        }
        else
        {
            $numberExplode = 1;
        }
        return $numberExplode;
    }

    public function titreUrl()
    {
        $urlTitle = '';
        $i = $this->i;

        $titlePart=self::partieTitre();

        $explodeTitle=self::explodeTitre2($titlePart);

        if(is_array($explodeTitle))
        {
            foreach($explodeTitle as $explodeTitleDatas)
            {
                if($explodeTitleDatas != '' && $i > 1)
                {
                    $urlTitle .= '/'.$explodeTitleDatas.'';   
                }
                else
                {
                    $urlTitle .= ''.$explodeTitleDatas.'';   
                }
            $i++;
            }
        }
        else
        {
            $urlTitle = str_replace("/", "", $explodeTitle);
        }
        return $urlTitle;
    }
}