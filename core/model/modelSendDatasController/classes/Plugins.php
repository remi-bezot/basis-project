<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

use \Core\model\modelManager\interfaces\PluginsManagerInterface;
use Core\model\modelSendDatasController\interfaces\PluginsInterface;

class Plugins implements PluginsInterface
{
    private $PluginsFormateInterface;
    private $PluginsCheck;
    private $PluginsManagerInterface;
    private $ManagementUrlInterface;
    private $countryLanguage;

    public function __construct(
            PluginsManagerInterface $PluginsManagerInterface,
            \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface $ManagementUrlInterface,
            \Core\model\modelCheckDatas\interfaces\PluginsCheckInterface $PluginsCheck,
            \Core\model\modelFormate\interfaces\PluginsFormateInterface $PluginsFormateInterface
    ) {
        $this->ManagementUrlInterface = $ManagementUrlInterface;
        $this->PluginsManagerInterface = $PluginsManagerInterface;
        $this->PluginsCheck = $PluginsCheck;
        $this->PluginsFormateInterface = $PluginsFormateInterface;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    private function pluginEverywhereManager()
    {
        $pluginsId = $this->PluginsManagerInterface->pluginEverywhereManager();
        foreach ($pluginsId as $pluginId) {
            $arrayPlugin[] = [
                "pluginsId" => $pluginId->plugins_id
            ];
        }
        return $arrayPlugin;
    }

    private function pluginsEverytimeId()
    {
        foreach ($this->pluginEverywhereManager() as $value) {
            $pluginsArray[] = $value["pluginsId"];
        }
        return [$pluginsArray, implode(",", array_unique($pluginsArray))];
    }

    public function pluginsEverytimeIdArray()
    {
        return $this->pluginsEverytimeId()[0];
    }

    public function pluginsEverytimeIdString()
    {
        return $this->pluginsEverytimeId()[1];
    }

    private function currentPluginsManager(
            $countryLanguage,
            $slugGroupName
    ) {
        $pluginsId = $this->PluginsManagerInterface->currentPluginsManager($countryLanguage, $slugGroupName);
        foreach ($pluginsId as $pluginId) {
            $arrayPlugin[] = [
                "pluginsId" => $pluginId->plugins_id
            ];
        }
        return $arrayPlugin;
    }

    private function currentPlugins(
            $countryLanguage,
            $slugGroupName
    ) {
        foreach ($this->currentPluginsManager($countryLanguage, $slugGroupName) as $value) {
            $pluginsArray[] = $value["pluginsId"];
        }
        return [$pluginsArray, implode(",", array_unique($pluginsArray))];
    }

    public function currentPluginsId(
            $countryLanguage,
            $slugGroupName
    ) {
        return $this->currentPlugins($countryLanguage, $slugGroupName)[0];
    }

    public function currentPluginsString(
            $countryLanguage,
            $slugGroupName
    ) {
        return $this->currentPlugins($countryLanguage, $slugGroupName)[1];
    }

    private function currentPluginsHomeManager($countryLanguage)
    {
        $pluginsId = $this->PluginsManagerInterface->currentPluginsHomeManager($countryLanguage);
        foreach ($pluginsId as $pluginId) {
            $arrayPlugin[] = [
                "pluginsId" => $pluginId->plugins_id
            ];
        }
        return $arrayPlugin;
    }

    private function currentPluginsHome($countryLanguage)
    {
        foreach ($this->currentPluginsHomeManager($countryLanguage) as $value) {
            $pluginsArray[] = $value["pluginsId"];
        }
        return [$pluginsArray, implode(",", array_unique($pluginsArray))];
    }

    public function currentPluginsHomeId($countryLanguage)
    {
        return $this->currentPluginsHome($countryLanguage)[0];
    }

    public function currentPluginsHomeString($countryLanguage)
    {
        return $this->currentPluginsHome($countryLanguage)[1];
    }

    private function allPluginsIdArrayString(
            $countryLanguage,
            $slugGroupName
    ) {
        $pluginsEverytime = $this->pluginsEverytimeIdArray();
        if ($this->ManagementUrlInterface->isHomePage($countryLanguage) === true) {
            $specificsPlugins = $this->currentPluginsHomeId($countryLanguage);
        } else {
            $specificsPlugins = $this->currentPluginsId($countryLanguage, $slugGroupName);
        }
        $allPluginsArray = array_merge($pluginsEverytime, $specificsPlugins);
        $allPluginsString = implode(",", $allPluginsArray);
        return [$allPluginsArray, $allPluginsString];
    }

    public function allPluginsIdArray(
            $countryLanguage,
            $slugGroupName
    ) {
        return $this->allPluginsIdArrayString($countryLanguage, $slugGroupName)[0];
    }

    public function allPluginsIdString(
            $countryLanguage,
            $slugGroupName
    ) {
        return $this->allPluginsIdArrayString($countryLanguage, $slugGroupName)[1];
    }

    public function hasError(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl,
            $pluginHome
    ) {
        $nbErrorsArray = $this->PluginsFormateInterface->nbErrorsArray(
                $pluginName,
                $pluginFolder,
                $pluginPath,
                $pluginEverytime,
                $pluginStatus,
                $pluginUrl,
                $pluginHome
        );
        foreach ($nbErrorsArray as $datas) {
            if ($datas['numberErrorTotal'] !== 0) {
                return true;
            }
        }
        return false;
    }

    public function showNumberErrors(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl,
            $pluginHome
    ) {
        $nbErrorsArray = $this->PluginsFormateInterface->nbErrorsArray(
                $pluginName,
                $pluginFolder,
                $pluginPath,
                $pluginEverytime,
                $pluginStatus,
                $pluginUrl,
                $pluginHome
        );
        foreach ($nbErrorsArray as $datas) {
            return $datas['numberErrorTotal'];
        }
    }
/*
    public function hasErrorPluginName($pluginName)
    {
        if ($this->PluginsCheck->pluginName($pluginName) !== 0) {
            return true;
        }
        return false;
    }

    public function hasErrorPluginFolder($pluginFolder)
    {
        if ($this->PluginsCheck->pluginFolder($pluginFolder) !== 0) {
            return true;
        }
        return false;
    }

    public function hasErrorPluginPath($pluginPath)
    {
        if ($this->PluginsCheck->pluginPath($pluginPath) !== 0) {
            return true;
        }
        return false;
    }

    public function hasErrorPluginEverytime($pluginEverytime)
    {
        if ($this->PluginsCheck->pluginEverytime($pluginEverytime) !== 0) {
            return true;
        }
        return false;
    }

    public function hasErrorPluginStatus($pluginStatus)
    {
        if ($this->PluginsCheck->pluginStatus($pluginStatus) !== 0) {
            return true;
        }
        return false;
    }

    public function hasErrorPluginUrl($pluginUrl)
    {
        if ($this->PluginsCheck->pluginSlugUrl($pluginUrl) !== 0) {
            return true;
        }
        return false;
    }

    public function hasErrorPluginHome($pluginHome)
    {
        if ($this->PluginsCheck->pluginHome($pluginHome) !== 0) {
            return true;
        }
        return false;
    }
*/
    public function hasErrorAllPlugins(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl,
            $pluginHome
    ) {
        $nbErrorsArray = $this->PluginsFormateInterface->nbErrorsArray(
                $pluginName,
                $pluginFolder,
                $pluginPath,
                $pluginEverytime,
                $pluginStatus,
                $pluginUrl,
                $pluginHome
        );
        foreach ($nbErrorsArray as $datas) {
            if ($datas['numberErrorPluginName'] === 0) {
                $pluginNameStatus = false;
            } else {
                $pluginNameStatus = true;
            }
            if ($datas['numberErrorPluginFolder'] === 0) {
                $pluginFolderStatus = false;
            } else {
                $pluginFolderStatus = true;
            }
            if ($datas['numberErrorPluginPath'] === 0) {
                $pluginPathStatus = false;
            } else {
                $pluginPathStatus = true;
            }
            if ($datas['numberErrorPluginEverytime'] === 0) {
                $pluginEverytimeStatus = false;
            } else {
                $pluginEverytimeStatus = true;
            }
            if ($datas['numberErrorPluginStatus'] === 0) {
                $pluginStatusStatus = false;
            } else {
                $pluginStatusStatus = true;
            }
            if ($datas['numberErrorPluginSlugUrl'] === 0) {
                $pluginSlugUrlStatus = false;
            } else {
                $pluginSlugUrlStatus = true;
            }
            if ($datas['numberErrorPluginHome'] === 0) {
                $pluginHomeStatus = false;
            } else {
                $pluginHomeStatus = true;
            }
            return $this->PluginsFormateInterface->nbErrorsStatus(
                            $pluginNameStatus,
                            $pluginFolderStatus,
                            $pluginPathStatus,
                            $pluginEverytimeStatus,
                            $pluginStatusStatus,
                            $pluginSlugUrlStatus,
                            $pluginHomeStatus
            );
        }
    }

    public function insertPlugin(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginUrl,
            $pluginHome
    ) {
        $returnDatas = $this->PluginsManagerInterface->insertPluginManager(
                $pluginName,
                $pluginFolder,
                $pluginPath,
                $pluginEverytime,
                $pluginStatus,
                $pluginUrl,
                $pluginHome);
        if ($returnDatas === null) {
            return false;
        }
        return true;
    }

    public function pluginsSelectionWithCountryLanguage(
            $country,
            $language
    ) {
        $countryLanguagesFormate = $this->PluginsFormateInterface->countryLanguagesFormate(
                $country,
                $language
        );

        foreach ($countryLanguagesFormate as $values) {
            $pluginsListingWithCountryLanguage = $this->PluginsFormateInterface->pluginsListingWithCountryLanguage(
                    $values["country"],
                    $values["language"]
            );
        }
        return $pluginsListingWithCountryLanguage;
    }

    public function formatePlugins($countryLanguage)
    {
        return $this->PluginsFormateInterface->formatePlugins($countryLanguage);
    }
    
    public function updateStatusPlugin(
            $status,
            $pluginId
    ) {
        return $this->PluginsFormateInterface->updateStatusPlugin($status, $pluginId);
    }
    
    public function formatePluginsSelected(
            $countryLanguage,
            $pluginId
    ) {
        return $this->PluginsFormateInterface->formatePluginsSelected($countryLanguage, $pluginId);
    }
}