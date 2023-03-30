<?php
declare(strict_types=1);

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
                $titre_url = parent::$query_params['titre_url'];
            }
            else
            {
                $titre_url = '';
            }
        }
        else
        {
            $titre_url = '';
        }
        $titre_url=rtrim($titre_url,'/');

        return $titre_url;
    }

    private function explodeTitre()
    {
        $partie_titre = self::partieTitre();

        if(!empty($partie_titre))
        {
            $titre_explode_final=explode('/',$partie_titre);
        }
        else
        {
            $titre_explode_final = '';
        }

        return $titre_explode_final;
    }

    public function explodeTitre2()
    {
        $partie_titre = self::partieTitre();

        if(!empty($partie_titre))
        {
            $titre_explode_final=explode('/',$partie_titre);

            if(count($titre_explode_final) == 1)
            {
                $titre_explode_final = $partie_titre;
            }
        }
        elseif(empty($partie_titre))
        {
            $titre_explode_final = '';
        }
        else
        {
            $titre_explode_final = $partie_titre;
        }
    
        return $titre_explode_final;
    }

    public function explodeTitreRacine($partie_titre)
    {
        if(!empty($partie_titre))
        {
            $titre_explode_final=explode('/',$partie_titre);

            $racine = $titre_explode_final[0];
        }
        else
        {
            $racine = '';
        }

        return $racine;
    }

    public function nbTitre()
    {
        $explode_titre=self::explodeTitre2();
        if(is_array($explode_titre))
        {
            $nombre_explode = count($explode_titre);
        }
        elseif($explode_titre == '')
        {
            $nombre_explode = 0;
        }
        else
        {
            $nombre_explode = 1;
        }

        return $nombre_explode;
    }

    public function titreUrl()
    {
        $titre_url = '';
        $i = $this->i;

        $partie_titre=self::partieTitre();

        $explode_titre=self::explodeTitre2($partie_titre);

        if(is_array($explode_titre))
        {
            foreach($explode_titre as $titre_explode_res)
            {
                if($titre_explode_res != '' && $i > 1)
                {
                    $titre_url .= '/'.$titre_explode_res.'';   
                }
                else
                {
                    $titre_url .= ''.$titre_explode_res.'';   
                }
            $i++;
            }
        }
        else
        {
            $titre_url = str_replace("/", "", $explode_titre);
        }

        return $titre_url;
    }
}