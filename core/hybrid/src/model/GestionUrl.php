<?php
declare(strict_types=1);
namespace StructureBase\mixte\classes ;

class GestionUrl
{
    private static $root;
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
        if(empty(self::$root))
        {
            self::$root = ''.$_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['SERVER_NAME'].'';
        }
        return self::$root;
    }

    private function decompositionUrlEnCours()
    {
        $urlCurrentPageUri=self::urlEnCours();
        $url_explode=explode('/',$urlCurrentPageUri);
        unset($urlCurrentPageUri);
        return $url_explode;
    }

    private function nbUrlEnCours()
    {
        $urlExplode=self::decompositionUrlEnCours();
        $numberExplode = count($urlExplode);
        unset($urlExplode);
        return $numberExplode;
    }

    private function premierePartieUrlEnCours()
    {
        $urlExplode=self::decompositionUrlEnCours();
        $beginUrl = $urlExplode[2];
        unset($urlExplode);
        return $beginUrl;
    }

    public function decompositionUrlServerConcatenation()
    {
        if(empty(self::$query_params))
        {
            if(!empty($_SERVER['QUERY_STRING']))
            {
                $serverQueryString = $_SERVER['QUERY_STRING'];
                parse_str($serverQueryString, self::$query_params);
            }
            else
            {
                self::$query_params = '';
            }
        }
        unset($serverQueryString);
        return self::$query_params;
    }

    public function urlEnCours()
    {
        $urlCurrentPageUri=self::urlEnCoursUri();
        $urlRoot=self::urlRacine();
        $currentUrl = ''.$urlRoot.''.$urlCurrentPageUri.'';
        unset($urlCurrentPageUri);
        unset($urlRoot);
        return $currentUrl;
    }
}