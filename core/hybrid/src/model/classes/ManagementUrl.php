<?php

declare(strict_types=1);

namespace Core\hybrid\src\model\classes;

class ManagementUrl
{
    private static $root;
    protected static $queryParams;

    protected function currentUrlUri()
    {
        return $_SERVER["REQUEST_URI"];
    }

    public function urlRoot()
    {
        if (empty(self::$root)) {
            self::$root = '' . $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . '';
        }
        return self::$root;
    }

    public function decompositionUrlServerConcatenation()
    {
        if (empty(self::$queryParams)) {
            if (!empty($_SERVER['QUERY_STRING'])) {
                $serverQueryString = $_SERVER['QUERY_STRING'];
                parse_str($serverQueryString, self::$queryParams);
            } else {
                self::$queryParams = '';
            }
        }
        unset($serverQueryString);
        return self::$queryParams;
    }

    public function currentUrl()
    {
        $currentUrlUri = self::currentUrlUri();
        $urlRoot = self::urlRoot();
        $currentUrl = '' . $urlRoot . '' . $currentUrlUri . '';
        unset($currentUrlUri);
        unset($urlRoot);
        return $currentUrl;
    }

    private function currentUrlExplode()
    {
        $currentUrl = self::currentUrl();
        $currentUrlExplode = explode('/', $currentUrl);
        unset($currentUrl);
        return $currentUrlExplode;
    }

    private function currentUrlNb()
    {
        $currentUrlExplode = self::currentUrlExplode();
        $numberExplode = count($currentUrlExplode);
        unset($currentUrlExplode);
        return $numberExplode;
    }

    private function beginCurrentUrl()
    {
        $currentUrlExplode = self::currentUrlExplode();
        $beginCurrentUrl = $currentUrlExplode[2];
        unset($currentUrlExplode);
        return $beginCurrentUrl;
    }
}