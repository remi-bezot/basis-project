<?php

namespace Core\model\modelCheckDatas\classes;

class ControllerValues implements \Core\model\modelCheckDatas\interfaces\ControllerValuesInterface
{
    private $ControllerManagerInterface;

    public function __construct(
            \Core\model\modelManager\interfaces\ControllerManagerInterface $ControllerManagerInterface
    )
    {
        $this->ControllerManagerInterface = $ControllerManagerInterface;
    }

    /*
      public function controllerName(&$path, $countryLanguage, $pluginName)
      {
      foreach ($path as $key => $value) {
      $findControllerName = $this->ControllerManagerInterface->interfacesManager($value, $countryLanguage, $pluginName);
      if (!empty($findControllerName)) {
      foreach ($findControllerName as $datas) {
      $controllerPath = "$datas->interfaces_listing_path/$datas->interfaces_listing_name";
      unset($path[$key]);
      return str_replace("/", "\\", $controllerPath);
      }
      }
      }
      }
     */
    private function controllerName($path)
    {
        if (!empty($path[2])) {
            return $path[2];
        }
        return null;
    }

    private function pathString($path)
    {
        if (is_array($path)) {
            return implode("", $path);
        }
        return $path;
    }

    private function controllerStatus($path, $countryLanguage)
    {
        $path = $this->pathString($path);
        if ($this->ControllerManagerInterface->interfacesManager($path, $countryLanguage) !== null) {
            return true;
        }
        return false;
    }

    public function controllerReturn($path, $countryLanguage)
    {
        $path = $this->pathString($path);
        if ($this->controllerStatus($path, $countryLanguage) === true) {

            return $this->ControllerManagerInterface->interfacesManager($path, $countryLanguage);
        }
        return null;
        //return $this->defaultPlugin();
    }

    public function controllerArray(&$explodeUri)
    {
        $controllers = [
            "pages-index",
            "index"
        ];
        if (!empty($explodeUri)) {
            $previousKey = 0;
            foreach ($explodeUri as $key => $value) {
                if (in_array($value, $controllers)) {
                    if ($previousKey === $key) {
                        if (class_exists($value)) {
                            $tab[] = $value;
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
            $tab[] = 'error';
        }
        }
        else
        {
            $tab[] = 'default';
        }
        
        return $tab;
    }
}