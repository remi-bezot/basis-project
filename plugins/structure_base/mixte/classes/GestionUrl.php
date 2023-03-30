<?php
declare(strict_types=1);

class GestionUrl
{
    private static $racine;
    protected static $query_params;

    public function __construct()
    {
    }

    protected function urlEnCoursUri()
    {
        return $_SERVER["REQUEST_URI"];
    }

    public function urlRacine()
    {
        if(empty(self::$racine))
        {
            self::$racine = ''.$_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['SERVER_NAME'].'';
        }
        return self::$racine;
    }

    private function decompositionUrlEnCours()
    {
        $url_page_en_cours_uri=self::urlEnCours();
        $url_explode=explode('/',$url_page_en_cours_uri);
        unset($url_page_en_cours_uri);
        return $url_explode;
    }

    private function nbUrlEnCours()
    {
        $url_explode=self::decompositionUrlEnCours();
        $nombre_explode = count($url_explode);
        unset($url_explode);
        return $nombre_explode;
    }

    private function premierePartieUrlEnCours()
    {
        $url_explode=self::decompositionUrlEnCours();
        $debut_url = $url_explode[2];
        unset($url_explode);
        return $debut_url;
    }

    public function decompositionUrlServerConcatenation()
    {
        if(empty(self::$query_params))
        {
            if(!empty($_SERVER['QUERY_STRING']))
            {
                $serv = $_SERVER['QUERY_STRING'];
                parse_str($serv, self::$query_params);
            }
            else
            {
                self::$query_params = '';
            }
        }
        unset($serv);
        return self::$query_params;
    }

    public function urlEnCours()
    {
        $url_page_en_cours_uri=self::urlEnCoursUri();
        $url_racine=self::urlRacine();
        $url_en_cours = ''.$url_racine.''.$url_page_en_cours_uri.'';
        unset($url_page_en_cours_uri);
        unset($url_racine);
        return $url_en_cours;
    }
}