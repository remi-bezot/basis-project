<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface;

class ManagementUrl implements ManagementUrlInterface
{
    private static $root;
    protected static $queryParams;
    private $path;
    private static $explodePath;
    private $PluginsInterface;

    public function __construct()
    {
        //$PluginsInterface = new Plugins;
        //$this->PluginsInterface = $PluginsInterface;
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

    public function titlePartWithoutBeginEndSlash($string)
    {
        return trim($string, '/');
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
        return "fr-FR";
    }

    public function countryLanguage()
    {
        $array = array("fr-FR", "fr-EN");
        //$this->explodeTitlePartWithoutEndSlash();
        $configLangue = 1;
        if ($configLangue == 1) {
            foreach ($this->path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($this->path[$key]);
                    return $value;
                }
            }
        } else {
            foreach ($this->path as $key => $value) {
                if (in_array($value, $array)) {
                    unset($this->path[$key]);
                    return $value;
                }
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