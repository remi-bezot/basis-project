<?php

namespace Core\model\modelFormate\classes;

class PluginsFormate implements \Core\model\modelFormate\interfaces\PluginsFormateInterface
{
    private $PluginsCheckInterface;
    private $PluginsManager;
    static $nbErrors = "";

    public function __construct(
            \Core\model\modelManager\interfaces\PluginsManagerInterface $PluginsManager,
            \Core\model\modelCheckDatas\interfaces\PluginsCheckInterface $PluginsCheckInterface
    ) {
        $this->PluginsManager = $PluginsManager;
        $this->PluginsCheckInterface = $PluginsCheckInterface;
    }

    public function formatePlugins($countryLanguage)
    {
        foreach ($this->PluginsManager->allPluginsManager($countryLanguage) as $datas) {
            $array[] = [
                "managementPluginId" => $datas->plugins_id,
                "pluginTranslation" => $datas->plugins_traduction_mot,
                "pluginStatus" => $datas->plugins_etat,
                "pluginsDefault" => $datas->plugins_defaut,
            ];
        }
        return $array;
    }

    public function formatePluginsSelected(
            $countryLanguage,
            $pluginId
    ) {
        foreach ($this->PluginsManager->pluginSelectedManager($countryLanguage, $pluginId) as $datas) {
            $array[] = [
                "managementPluginId" => $datas->plugins_id,
                "pluginTranslation" => $datas->plugins_traduction_mot,
                "pluginStatus" => $datas->plugins_etat,
                "pluginsDefault" => $datas->plugins_defaut,
            ];
        }
        return $array;
    }

    public function updateStatusPlugin(
            $status,
            $pluginId
    ) {
        //foreach ($this->PluginsManager->updatePluginManager($status,$pluginId) as $datas) {
        $count = $this->PluginsManager->updatePluginManager($status, $pluginId);
        $array[] = [
            "countUpdate" => $count,
        ];
        //}
        return $array;
    }

    public function insertNewPlugin(
            $status,
            $pluginId
    ) {
        $count = $this->PluginsManager->insertPluginManager($status, $pluginId);
        $array[] = [
            "countUpdate" => $count,
        ];
        return $array;
    }

    public function countryLanguagesFormate(
            $country,
            $language
    ) {
        $array[] = [
            "country" => $country,
            "language" => $language,
        ];
        return $array;
    }

    public function pluginsListingWithCountryLanguage(
            $country,
            $language
    ) {
        $datas = $this->PluginsManager->selectedPluginsWithCountryLanguageManager(
                $country,
                $language
        );
        foreach ($datas as $data) {
            $array[] = [
                "pluginsId" => $data->plugins_id,
                "pluginsName" => $data->plugins_traduction_mot
            ];
        }
        return $array;
    }

    public function nbErrors(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginSlugUrl
    ) {
        if (empty(self::$nbErrors)) {
            self::$nbErrors = $this->PluginsCheckInterface->pluginName($pluginName) +
                    $this->PluginsCheckInterface->pluginFolder($pluginFolder) +
                    $this->PluginsCheckInterface->pluginPath($pluginPath) +
                    $this->PluginsCheckInterface->pluginEverytime($pluginEverytime) +
                    $this->PluginsCheckInterface->pluginStatus($pluginStatus) +
                    $this->PluginsCheckInterface->pluginSlugUrl($pluginSlugUrl);
        }
        return self::$nbErrors;
    }

    public function showAllErrors()
    {
        
    }

    public function nbErrorsArray(
            $pluginName,
            $pluginFolder,
            $pluginPath,
            $pluginEverytime,
            $pluginStatus,
            $pluginSlugUrl,
            $pluginHome
    ) {
        $numberErrorPluginName = $this->PluginsCheckInterface->pluginName($pluginName);
        $numberErrorPluginFolder = $this->PluginsCheckInterface->pluginFolder($pluginFolder);
        $numberErrorPluginPath = $this->PluginsCheckInterface->pluginPath($pluginPath);
        $numberErrorPluginEverytime = $this->PluginsCheckInterface->pluginEverytime($pluginEverytime);
        $numberErrorPluginStatus = $this->PluginsCheckInterface->pluginStatus($pluginStatus);
        $numberErrorPluginSlugUrl = $this->PluginsCheckInterface->pluginSlugUrl($pluginSlugUrl);
        $numberErrorPluginHome = $this->PluginsCheckInterface->pluginHome($pluginHome);

        $numberErrorTotal = $numberErrorPluginName +
                $numberErrorPluginFolder +
                $numberErrorPluginPath +
                $numberErrorPluginEverytime +
                $numberErrorPluginStatus +
                $numberErrorPluginSlugUrl +
                $numberErrorPluginHome;
        $array[] = [
            "numberErrorPluginName" => $numberErrorPluginName,
            "numberErrorPluginFolder" => $numberErrorPluginFolder,
            "numberErrorPluginPath" => $numberErrorPluginPath,
            "numberErrorPluginEverytime" => $numberErrorPluginEverytime,
            "numberErrorPluginStatus" => $numberErrorPluginStatus,
            "numberErrorPluginSlugUrl" => $numberErrorPluginSlugUrl,
            "numberErrorPluginHome" => $numberErrorPluginHome,
            "numberErrorTotal" => $numberErrorTotal,
        ];
        return $array;
    }

    public function nbErrorsStatus(
            $pluginNameStatus,
            $pluginFolderStatus,
            $pluginPathStatus,
            $pluginEverytimeStatus,
            $pluginStatusStatus,
            $pluginSlugUrlStatus,
            $pluginHomeStatus
    ) {
        $array[] = [
            "PluginNameStatus" => $pluginNameStatus,
            "pluginFolderStatus" => $pluginFolderStatus,
            "pluginPathStatus" => $pluginPathStatus,
            "pluginEverytimeStatus" => $pluginEverytimeStatus,
            "pluginStatusStatus" => $pluginStatusStatus,
            "pluginSlugUrlStatus" => $pluginSlugUrlStatus,
            "pluginHomeStatus" => $pluginHomeStatus,
        ];
        return $array;
    }
}