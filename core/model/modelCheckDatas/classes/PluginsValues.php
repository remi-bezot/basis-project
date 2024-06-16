<?php

namespace Core\model\modelCheckDatas\classes;

class PluginsValues implements \Core\model\modelCheckDatas\interfaces\PluginsValuesInterface
{
    private $PluginsManagerInterface;
    private $pluginIdArray = [];
    private $pluginNameArray = [];
    private $pluginFolderArray = [];
    private $pluginPathArray = [];
    private $pluginInformationsArray = [];
    private $path;
    private static $pluginId;
    private static $pluginName;
    private static $pluginFolder;
    private static $pluginPath;
    private static $pluginInformations;

    public function __construct(\Core\model\modelManager\interfaces\PluginsManagerInterface $PluginsManagerInterface)
    {
        $this->PluginsManagerInterface = $PluginsManagerInterface;
    }

    /*
      private function findPluginsInformationsCopie($path, $countryLanguage)
      {
      if (empty(self::$pluginName) && empty(self::$pluginFolder) && empty(self::$pluginPath) && empty(self::$pluginId)) {
      foreach ($path as $key => $value) {
      $findPluginPathName = $this->PluginsManagerInterface->findPluginPathName($value, $countryLanguage);
      if (!empty($findPluginPathName)) {
      foreach ($findPluginPathName as $val) {
      $this->pluginIdArray = $val->plugins_id;
      $this->pluginNameArray[] = $val->plugins_traduction_url;
      $this->pluginFolderArray[] = $val->plugins_dossier;
      $this->pluginPathArray[] = $val->plugins_path;
      unset($path[$key]);
      }
      }
      }
      self::$pluginId = $this->pluginIdArray;
      self::$pluginName = $this->pluginNameArray;
      self::$pluginFolder = $this->pluginFolderArray;
      self::$pluginPath = $this->pluginPathArray;
      }
      return [self::$pluginId, self::$pluginName, self::$pluginFolder, self::$pluginPath, $path];
      }
     */
    private function pluginsDefault($countryLanguage)
    {
        foreach ($this->PluginsManagerInterface->plugindefaultValuesManager($countryLanguage) as $val) {
                    $this->pluginIdArray[] = $val->plugins_id;
                    $this->pluginNameArray[] = $val->plugins_traduction_url;
                    $this->pluginFolderArray[] = $val->plugins_dossier;
                    $this->pluginPathArray[] = $val->plugins_path;
                    $this->pluginInformationsArray[$val->plugins_id] = "$val->plugins_dossier/$val->plugins_path";
                }
                self::$pluginId = $this->pluginIdArray;
                self::$pluginName = $this->pluginNameArray;
                self::$pluginFolder = $this->pluginFolderArray;
                self::$pluginPath = $this->pluginPathArray;
                self::$pluginInformations = $this->pluginInformationsArray;
    }

    private function findPluginsInformations($path, $countryLanguage)
    {
        if (empty(self::$pluginName) && empty(self::$pluginFolder) && empty(self::$pluginPath) && empty(self::$pluginId)) {
            if(!empty($path)){
            $previousKey = 0;
            foreach ($path as $key => $value) {
                $findPluginPathName = $this->PluginsManagerInterface->findPluginPathName($value, $countryLanguage);
                if (!empty($findPluginPathName)) {
                    if ($previousKey === $key) {
                        foreach ($findPluginPathName as $val) {
                            $this->pluginIdArray[] = $val->plugins_id;
                            $this->pluginNameArray[] = $val->plugins_traduction_url;
                            $this->pluginFolderArray[] = $val->plugins_dossier;
                            $this->pluginPathArray[] = $val->plugins_path;
                            $this->pluginInformationsArray[$val->plugins_id] = "$val->plugins_dossier/$val->plugins_path";

                            unset($path[$key]);
                        }
                        //$tab[] = $value;
                        $previousKey++;
                    } else {
                        break;
                    }
                }
            }
            if (!empty($this->pluginIdArray)) {
                self::$pluginId = $this->pluginIdArray;
                self::$pluginName = $this->pluginNameArray;
                self::$pluginFolder = $this->pluginFolderArray;
                self::$pluginPath = $this->pluginPathArray;
                self::$pluginInformations = $this->pluginInformationsArray;
            } else {
                $this->pluginsDefault($countryLanguage);
            }
        }
        else
        {
            $this->pluginsDefault($countryLanguage);
        }
            
        }
        return [self::$pluginId, self::$pluginName, self::$pluginFolder, self::$pluginPath, $path, self::$pluginInformations];
    }

    public function getPluginId($path, $countryLanguage)
    {
        return $this->findPluginsInformations($path, $countryLanguage)[0];
    }

    public function getPluginNameUrl($path, $countryLanguage)
    {
        return $this->findPluginsInformations($path, $countryLanguage)[1];
    }

    public function getPluginFolder($path, $countryLanguage)
    {
        return $this->findPluginsInformations($path, $countryLanguage)[2];
    }

    public function getPluginPath($path, $countryLanguage)
    {
        return $this->findPluginsInformations($path, $countryLanguage)[3];
    }

    public function newPath($path, $countryLanguage)
    {
        return $this->findPluginsInformations($path, $countryLanguage)[4];
    }

    public function getInformations($path, $countryLanguage)
    {
        return $this->findPluginsInformations($path, $countryLanguage)[5];
    }

    public function pluginsPath($path, $countryLanguage)
    {
        $findPath = $this->getPluginPath($path, $countryLanguage);
        $findFolder = $this->getPluginFolder($path, $countryLanguage);

        $nameSpace = ucfirst(end($findPath));
        $folder = end($findFolder);
        if (empty($nameSpace) && empty($folder)) {
            return null;
        }
        return "$nameSpace\\$folder";
    }

    /*
      public function pluginsName($path, $countryLanguage)
      {
      $pluginsName = $this->getPluginNameUrl($path, $countryLanguage);
      return end($pluginsName);
      }
     */
    private function defaultPluginPath()
    {
        foreach ($this->PluginsManagerInterface->plugindefaultManager() as $value) {
            return "$value->plugins_dossier/$value->plugins_dossier";
        }
    }

    private function pluginName($path)
    {
        if (!empty($path[1])) {
            return $path[1];
        }
        return null;
    }

    private function pluginStatus($path, $countryLanguage)
    {
        if ($this->PluginName($path) !== null) {
            $pluginReturn = $this->PluginsManagerInterface->findPluginPathName($path, $countryLanguage);
            if ($pluginReturn !== null) {
                return true;
            }
        }
        return false;
    }

    public function pluginReturn($path, $countryLanguage)
    {
        if ($this->pluginStatus($path, $countryLanguage) === true) {
            return $this->pluginName($path);
        }
        return $this->defaultPluginPath();
    }
}