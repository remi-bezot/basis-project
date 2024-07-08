<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface;
use \Core\model\modelSendDatasController\classes\CountryLanguage;

class ManagementUrl implements ManagementUrlInterface
{
    private $countryLanguage;
    private static $root;
    protected static $queryParams;
    private $path;
    private static $explodePath;
    private $PluginsInterface;

    public function __construct(
            CountryLanguage $countryLanguage
    )
    {
        $this->countryLanguage = $countryLanguage;
    }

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

    public function params()
    {
        if ($this->hasQueryParams() === true) {
            return $this->returnQueryParams();
        }
    }

    public function slugPart()
    {
        if ($this->hasQueryParams() === true) {
            if (!empty($this->params()["country_language"])) {
                $params = $this->params();
                unset($params["country_language"]);
            }
            return $params;
        }
        return "";
    }
    
    public function isHomePage()
    {
        if ($this->slugPart() == '') {
            return true;
        }
        return false;
    }

    public function titlePartWithoutBeginEndSlash($string)
    {
        //print_r($string);
        if (is_array($string)) {
            $newArray = implode("/", $string);
            return trim($newArray, '/');
        } elseif (is_string($string)) {
            return trim($string, '/');
        }
    }

    public function explodeTitlePartWithoutBeginEndSlash($value)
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

    private function defaultCountryLanguage()
    {
        $this->countryLanguage->languageSelectedDefault();
        return "fr-FR";
    }

    public function countryLanguage()
    {
        $array = array("fr-FR", "fr-EN");

        if (!empty($this->params()["country_language"])) {
            $value = $this->params()["country_language"];
        }
        $configLangue = 1;
        if ($configLangue == 1) {
            if (in_array($value, $array)) {
                return $value;
            }
        }
        return $this->defaultCountryLanguage();
    }

    public function plugins()
    {
        $plugin = array();
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("website", "blog", "membership");
        //$array = $this->PluginsInterface->allPlugins();
        foreach ($this->path as $key => $value) {
            if (in_array($value, $array)) {
                $plugin[] = $value;
                unset($this->path[$key]);
            }
        }
        return $plugin;
    }

    public function controller()
    {
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("MenuController", "Controller", "NoController");
        foreach ($this->path as $key => $value) {
            if (in_array($value, $array)) {
                unset($this->path[$key]);
                return $value;
            }
        }
    }

    public function action()
    {
        //$this->explodeTitlePartWithoutEndSlash();
        $array = array("delete", "add", "view");
        foreach ($this->path as $key => $value) {
            if (in_array($value, $array)) {
                unset($this->path[$key]);
                return $value;
            }
        }
    }

    public function slug()
    {
        $array = array("les-mouvements", "les-petits", "view");
        foreach ($this->path as $key => $value) {
            if (in_array($value, $array)) {
                unset($this->path[$key]);
                return $value;
            }
        }
    }

    public function manageParams()
    {
        $this->explodeTitlePartWithoutBeginEndSlash();
        $countryLanguage = $this->countryLanguage();
        $plugin = $this->plugins();
        $controller = $this->controller();
        $action = $this->action();
        $slug = $this->slug();
        $array = array($countryLanguage, $plugin, $controller, $action, $slug);
        print_r($this->path);
        return $array;
    }
}