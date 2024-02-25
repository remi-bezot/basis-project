<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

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

    public function currentUrl()
    {
        $currentUrlUri = $this->currentUrlUri();
        $urlRoot = $this->urlRoot();
        $currentUrl = '' . $urlRoot . '' . $currentUrlUri . '';
        unset($currentUrlUri);
        unset($urlRoot);
        return $currentUrl;
    }

    public function returnQueryParams()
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

    public function hasQueryParams()
    {
        if (!empty($this->returnQueryParams())) {
            return true;
        } else {
            return false;
        }
    }
}