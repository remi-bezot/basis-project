<?php
declare(strict_types=1);
namespace Core\hybrid\src\model\classes ;

class GestionUrl
{
    private static $root;

    protected static $queryParams;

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

    public function decompositionUrlServerConcatenation()
    {
        if(empty(self::$queryParams))
        {
            if(!empty($_SERVER['QUERY_STRING']))
            {
                $serverQueryString = $_SERVER['QUERY_STRING'];
                parse_str($serverQueryString, self::$queryParams);
            }
            else
            {
                self::$queryParams = '';
            }
        }
        unset($serverQueryString);
        return self::$queryParams;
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
}