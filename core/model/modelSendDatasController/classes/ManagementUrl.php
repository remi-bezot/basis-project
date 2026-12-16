<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface;

class ManagementUrl implements ManagementUrlInterface
{
    private static $root;
    protected static $queryParams;
    private static $explodePath;

    public function urlRoot()
    {
        if (empty(self::$root)) {
            self::$root = '' . $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . '';
        }
        return self::$root;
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

    public function hasQueryParams(): bool
    {
        if (!empty($this->returnQueryParams())) {
            return true;
        } else {
            return false;
        }
    }

    public function params()
    {
        if ($this->hasQueryParams() === true) {
            return $this->returnQueryParams();
        }
    }

    private function explodeTitlePartWithoutBeginEndSlash($value)
    {
        if (empty(self::$explodePath) OR (!empty(self::$explodePath) && self::$explodePath != $value)) {
            if (is_string($value)) {
                self::$explodePath = explode('/', $value);
            } else {
                self::$explodePath = $value;
            }
        }
        return self::$explodePath;
    }

    private function groupPageConstruct($countryLanguage)
    {
        if ($this->hasQueryParams() === true) {
            $count = count($this->explodeTitlePartWithoutBeginEndSlash($this->returnQueryParams()));
            if (!empty($this->returnQueryParams()["country_language"]) && $count === 1) {
                if ($this->returnQueryParams()["country_language"] !== $countryLanguage) {
                    return $this->returnQueryParams()["country_language"];
                }
            }
            if (!empty($this->returnQueryParams()["slugGroup"])) {
                return $this->returnQueryParams()["slugGroup"];
            }
        }
        return "";
    }

    public function groupPagePart($countryLanguage)
    {
        return $this->groupPageConstruct($countryLanguage);
    }

    public function isHomePage($countryLanguage)
    {
        if ($this->groupPagePart($countryLanguage) == '') {
            return true;
        }
        return false;
    }
}