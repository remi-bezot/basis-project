<?php

namespace Core\model\modelSendDatasController\classes;

class RouteurPrepare implements \Core\model\modelSendDatasController\interfaces\RouteurPrepareInterface
{
    private $RootingManagerInterface;
    private $CountryLanguageValuesInterface;
    private $PluginsValuesInterface;
    private $ControllerValuesInterface;
    private $ActionValuesInterface;
    private $SlugValuesInterface;
    private $ManagementUrlInterface;
    private $path;
    private static $pathing;
    private static $countryLanguage;

    public function __construct(
            \Core\model\modelCheckDatas\interfaces\CountryLanguageValuesInterface $CountryLanguageValuesInterface,
            \Core\model\modelCheckDatas\interfaces\PluginsValuesInterface $PluginsValuesInterface,
            \Core\model\modelCheckDatas\interfaces\ControllerValuesInterface $ControllerValuesInterface,
            \Core\model\modelCheckDatas\interfaces\ActionValuesInterface $ActionValuesInterface,
            \Core\model\modelCheckDatas\interfaces\SlugValuesInterface $SlugValuesInterface,
            \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface $ManagementUrlInterface,
            \Core\model\modelManager\interfaces\RootingManagerInterface $RootingManagerInterface
    )
    {
        $this->CountryLanguageValuesInterface = $CountryLanguageValuesInterface;
        $this->PluginsValuesInterface = $PluginsValuesInterface;
        $this->ControllerValuesInterface = $ControllerValuesInterface;
        $this->ActionValuesInterface = $ActionValuesInterface;
        $this->SlugValuesInterface = $SlugValuesInterface;
        $this->ManagementUrlInterface = $ManagementUrlInterface;
        $this->RootingManagerInterface = $RootingManagerInterface;
    }

    private function methodArray(&$explodeUri)
    {
        $methods = [
            "pages-index",
            "index",
            "show",
            "pages"
        ];
        $previousKey = 0;
        foreach ($explodeUri as $key => $value) {
            if (in_array($value, $methods)) {
                if ($previousKey === $key) {
                    $object_or_class = "Plugins\website\controller\classes\PagesController";
                    $method = $value;
                    if (method_exists($object_or_class, $method)) {
                        echo'oui';
                        $tab[] = $value;
                    } else {
                        echo'non';
                    }
                    $previousKey++;
                } else {
                    break;
                }
            } else {
                break;
            }
        }
        if (!empty($tab)) {
            array_splice($explodeUri, array_key_first($tab), array_key_last($tab) + 1);
        } else {
            $tab[] = 'default';
        }
        return $tab;
    }

    private function slugArray(&$explodeUri)
    {
        foreach ($explodeUri as $value) {
            $tab[] = $value;
        }
        if (!empty($tab)) {
            array_splice($explodeUri, array_key_first($tab), array_key_last($tab) + 1);
        } else {
            $tab[] = 'default';
        }
        return $tab;
    }

    private function formatNameSpace($datas)
    {
        return str_replace("/", "\\", $datas);
    }

    private function createSlug($arrayAll = null)
    {
        $arraySlug = [];
        if (!empty($_POST)) {
            foreach ($_POST as $keyPost => $postValues) {
                $arraySlug[$keyPost] = $postValues;
            }
        }
        if (!empty($arrayAll)) {
            foreach ($arrayAll as $keyArrayAll => $postArrayAllValues) {
                $arraySlug[$keyArrayAll] = $postArrayAllValues;
            }
        }
        return $arraySlug;
    }

    private function createAllSlug($params)
    {
        if (!empty($params['url_part'])) {
            $uri = $this->ManagementUrlInterface->titlePartWithoutBeginEndSlash($params['url_part']);
            return $this->ManagementUrlInterface->explodeTitlePartWithoutBeginEndSlash($uri);
        } else {
            return "";
        }
    }

    private function numberSlugs($params)
    {
        $slug = $this->createAllSlug($params);
        if (is_array($slug)) {
            return count($slug);
        }
        if ($slug === "") {
            return 0;
        }
        if ($slug !== "") {
            return 1;
        }
    }

    private function slugGroupName($explodeUri)
    {
        $lastKey = array_key_last($explodeUri);
    }

    private function slugName($explodeUri)
    {
        $lastKey = array_key_last($explodeUri);
    }

    private function createSlugsReturn($params)
    {
        $number = $this->numberSlugs($params);
        if ($number === 0) {
            $array["groupName"] = "";
            $array["slugName"] = "";
        } else {
            $slug = $this->createAllSlug($params);
            if ($number === 1) {
                $array["groupName"] = implode("", $slug);
                $array["slugName"] = "";
            }
            if ($number > 1) {
                $lastKey = array_key_last($slug);
                $array["groupName"] = implode("/",array_slice($slug, 0, $lastKey));
                $array["slugName"] = implode("",array_slice($slug, $lastKey));
            }
        }
        return $array;
    }

    public function path()
    {
        if ($this->ManagementUrlInterface->hasQueryParams() === true) {
            $params = $this->ManagementUrlInterface->params();
            if (!empty($params['country_language'])) {
                $array['country_language'] = $params['country_language'];
            } else {
                $array['country_language'] = "fr-FR";
            }
            $slug = $this->createSlugsReturn($params);
            //print_r($slug);
            $uri = $this->createAllSlug($params);
            $test = $this->numberSlugs($params);
            //var_dump($test);
            if(!empty($this->RootingManagerInterface->rootingManager($slug, $array['country_language'])))
            {
            foreach ($this->RootingManagerInterface->rootingManager($slug, $array['country_language']) as $value) {
                if(!empty($value->plugins_path))
                {
                    $pluginFolderName = ucfirst($value->plugins_path);
                }
                else
                {
                    $pluginFolderName = "";
                }
                $namespaceController[] = $this->formatNameSpace("$pluginFolderName/$value->plugins_dossier/$value->controller_listing_path/$value->controller_listing_name");
                $method[] = $value->method_listing_name;
                //$slug[] = "";
            }
            }
            else
            {
                $namespaceController = "";
                $method = "";
            }
            $arrayAll = [
                "countryLanguage" => $array['country_language'],
                "url" => $slug['slugName']
            ];
            //print_r($namespaceController);
            $array["controller"] = $namespaceController;
            $array["method"] = $method;
            $array["slug"] = $this->createSlug($arrayAll);

            return $array;
        }
    }

    public function countryLanguage()
    {
        //return $this->CountryLanguageValuesInterface->countryLanguageReturn($this->path());
    }

    private function realPath()
    {
        $path = $this->path();
        //var_dump($path);
        if (!empty($path)) {
            if ($this->CountryLanguageValuesInterface->countryLanguageStatus($path) === true) {
                if (is_string($path)) {
                    $path = '';
                } elseif (is_array($path)) {
                    unset($path[0]);
                }
            }
        }
        return $path;
    }

    public function pluginPath()
    {
        return $this->PluginsValuesInterface->pluginReturn($this->realPath(), $this->countryLanguage());
    }

    public function controller()
    {
        $controller = $this->ControllerValuesInterface->controllerReturn($this->realPath(), $this->countryLanguage());
        if ($controller !== null) {
            foreach ($controller as $datas) {
                if (!empty($datas->controller_listing_path)) {
                    $pluginPath = ucfirst($datas->plugins_path);
                    $nameSpace[] = $this->formatNameSpace("$pluginPath/$datas->plugins_dossier/$datas->controller_listing_path/$datas->controller_listing_name");
                }
            }
            return $nameSpace;
        }
    }

    public function method()
    {
        $method = $this->ActionValuesInterface->actionName($this->realPath(), $this->countryLanguage());
        if ($method !== null) {
            foreach ($method as $datas) {
                return $datas->method_default_name;
            }
        }
        //return ;
    }

    /*
      public function slugName()
      {
      return $this->SlugValuesInterface->slugName($this->realPath());
      }
     */
    public function routeurPath()
    {
        /*
          $plugin = $this->pluginPath();
          $controller = $this->controller();
          if (empty($plugin) && empty($controller)) {
          return null;
          }
          $interfaces = "$plugin\\$controller";
          return $interfaces;
         */
    }

    public function finalPath()
    {
        $countryLanguage = $this->countryLanguage();
        $interfaces = $this->routeurPath();
        $method = $this->method();
        $slug = $this->slugName();
        return $countryLanguage .= $interfaces .= $method .= $slug;
    }

    public function findGood()
    {
        echo $this->finalPath();
    }

    public function arrayPath()
    {
        
    }

    public function defineResult()
    {
        if (!empty($this->realPath())) {
            echo'oui';
        }
    }
}