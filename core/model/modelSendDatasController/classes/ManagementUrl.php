<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface;

class ManagementUrl implements ManagementUrlInterface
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
        $currentUrl = '' . $this->urlRoot() . '' . $this->currentUrlUri() . '';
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
        print_r(self::$queryParams);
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