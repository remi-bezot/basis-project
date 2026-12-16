<?php

namespace Core\controller\classes;

class PluginsManagementController implements \Core\controller\interfaces\PluginsManagementControllerInterface
{
    private $PluginsSendDatasToController;
    private $PluginsManagementViewInterface;
    private $rootForm;
    private $countryLanguage;
    private $managementPluginId;
    private $statusPlugin;
    private static $updateStatusPlugin = "";
    private static $count = "";
    private static $returnDesactivatePluginConfirm;
    private $pluginName;
    private $pluginFolder;
    private $pluginPath;
    private $pluginEverytime;
    private $pluginStatus;
    private $pluginUrl;
    private $pluginHome;
    private $country;
    private $language;
    private $desactivationStatus = null;
    private $reactivationStatus = null;

    public function __construct(
            \Core\views\interfaces\PluginsManagementViewInterface $PluginsManagementViewInterface,
            \Core\model\modelSendDatasController\interfaces\PluginsInterface $PluginsSendDatasToController
    ) {

        $this->PluginsManagementViewInterface = $PluginsManagementViewInterface;
        $this->PluginsSendDatasToController = $PluginsSendDatasToController;
    }

    public function setRootForm($rootForm)
    {
        $this->rootForm = $rootForm;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function setManagementPluginId($managementPluginId)
    {
        $this->managementPluginId = $managementPluginId;
    }

    public function setStatusPlugin($statusPlugin)
    {
        $this->statusPlugin = $statusPlugin;
    }

    public function setPluginName($pluginName)
    {
        $this->pluginName = $pluginName;
    }

    public function setPluginFolder($pluginFolder)
    {
        $this->pluginFolder = $pluginFolder;
    }

    public function setPluginPath($pluginPath)
    {
        $this->pluginPath = $pluginPath;
    }

    public function setPluginEverytime($pluginEverytime)
    {
        $this->pluginEverytime = $pluginEverytime;
    }

    public function setPluginStatus($pluginStatus)
    {
        $this->pluginStatus = $pluginStatus;
    }

    public function setPluginUrl($pluginUrl)
    {
        $this->pluginUrl = $pluginUrl;
    }

    public function setPluginHome($pluginHome)
    {
        $this->pluginHome = $pluginHome;
    }

    public function setCountry($country)
    {
        $this->country = $country;
    }

    public function setLanguage($language)
    {
        $this->language = $language;
    }

    public function managementPlugins()
    {
        $return = "";
        $allPlugins = $this->PluginsSendDatasToController->formatePlugins($this->countryLanguage);
        $i = 0;
        $return .= '<div id = "showPlugins">';
        $return .= $this->PluginsManagementViewInterface->submitAddPlugin($this->rootForm);
        foreach ($allPlugins as $datas) {
            //1 vaut actif
            if ($datas['pluginStatus'] === 1) {
                $return .= $this->PluginsManagementViewInterface->indexActive($this->rootForm, $datas['pluginTranslation'], $datas['managementPluginId'], $i, $datas['pluginsDefault']);
            }
            //2 vaut inactif
            elseif ($datas['pluginStatus'] === 2) {
                $return .= $this->PluginsManagementViewInterface->indexInactive($this->rootForm, $datas['pluginTranslation'], $datas['managementPluginId'], $i, $datas['pluginsDefault']);
            }
            $i++;
        }
        $return .= '</div>';
        return $return;
    }

    public function managementPluginsSelected()
    {
        $return = "";
        $allPlugins = $this->PluginsSendDatasToController->formatePluginsSelected($this->countryLanguage, $this->managementPluginId);
        $i = 0;
        //$return .= '<div id = "showPlugins">';
        foreach ($allPlugins as $datas) {
            //1 vaut actif
            if ($datas['pluginStatus'] === 1) {
                $return .= $this->PluginsManagementViewInterface->indexActive($this->rootForm, $datas['pluginTranslation'], $datas['managementPluginId'], $i, $datas['pluginsDefault']);
            }
            //2 vaut inactif
            elseif ($datas['pluginStatus'] === 2) {
                $return .= $this->PluginsManagementViewInterface->indexInactive($this->rootForm, $datas['pluginTranslation'], $datas['managementPluginId'], $i, $datas['pluginsDefault']);
            }
            $i++;
        }
        //$return .= '</div>';
        return $return;
    }

    public function desactivatePlugin()
    {
        return $this->PluginsManagementViewInterface->desactivate($this->rootForm, $this->managementPluginId);
    }

    /*
      private function checkDesactivationStatus()
      {
      if (empty(self::$returnDesactivatePluginConfirm)) {
      if (empty(self::$updateStatusPlugin)) {
      self::$updateStatusPlugin = $this->PluginsSendDatasToController->updateStatusPlugin($this->statusPlugin, $this->managementPluginId);
      }
      foreach (self::$updateStatusPlugin as $datas) {
      if (empty(self::$count)) {
      self::$count = $datas['countUpdate'];
      }
      }
      if (self::$count === 1) {
      return ["succès", 1];
      } else {
      return ["échec", 2];
      }
      }
      }
     */
    private function checkDesactivationStatus()
    {
        if ($this->desactivationStatus !== null) {
            return $this->desactivationStatus;
        }
        if (empty(self::$returnDesactivatePluginConfirm)) {
            self::$updateStatusPlugin = $this->PluginsSendDatasToController->updateStatusPlugin($this->statusPlugin, $this->managementPluginId);

            // Utilisation de la méthode count() pour éviter la redondance
            self::$count = count(self::$updateStatusPlugin) ? self::$updateStatusPlugin[0]['countUpdate'] : 0;

            return self::$count === 1 ? ["succès", 1] : ["échec", 2];
        }

        return ["déjà traité", 0]; // Si la désactivation a déjà été confirmée
    }

    public function desactivatePluginConfirmReturn()
    {
        return $this->checkDesactivationStatus()[0];
    }

    public function desactivatePluginConfirmStatus()
    {
        return $this->checkDesactivationStatus()[1];
    }

    public function reactivatePlugin()
    {
        return $this->PluginsManagementViewInterface->reactivate($this->rootForm, $this->managementPluginId);
    }

    private function reactivatePluginConfirm()
    {
        // Vérifie si le statut de réactivation a déjà été traité
        if ($this->reactivationStatus !== null) {
            return $this->reactivationStatus; // Retourne le résultat stocké
        }

        // Récupère les données de mise à jour du statut
        self::$updateStatusPlugin = $this->PluginsSendDatasToController->updateStatusPlugin($this->statusPlugin, $this->managementPluginId);

        // Récupère le nombre de mises à jour
        self::$count = !empty(self::$updateStatusPlugin) ? self::$updateStatusPlugin[0]['countUpdate'] : 0;

        // Détermine le statut de réactivation
        $this->reactivationStatus = self::$count === 1 ? ["succès", 1] : ["échec", 2];

        return $this->reactivationStatus; // Retourne le nouveau résultat
    }

    /*
      private function reactivatePluginConfirm()
      {
      if (empty(self::$returnDesactivatePluginConfirm)) {
      if (empty(self::$updateStatusPlugin)) {
      self::$updateStatusPlugin = $this->PluginsSendDatasToController->updateStatusPlugin($this->statusPlugin, $this->managementPluginId);
      }
      foreach (self::$updateStatusPlugin as $datas) {
      if (empty(self::$count)) {
      self::$count = $datas['countUpdate'];
      }
      }
      if (self::$count === 1) {
      return ["succès", 1];
      } else {
      return ["échec", 2];
      }
      }
      }
     */
    public function reactivatePluginConfirmReturn()
    {
        return $this->reactivatePluginConfirm()[0];
    }

    public function reactivatePluginConfirmStatus()
    {
        return $this->reactivatePluginConfirm()[1];
    }

    public function addNewPlugins()
    {
        return $this->PluginsManagementViewInterface->formAddPlugin(
                        $this->rootForm,
                        $this->pluginName,
                        $this->pluginFolder,
                        $this->pluginPath,
                        $this->pluginEverytime,
                        $this->pluginStatus,
                        $this->pluginUrl,
                        $this->pluginHome
                );
    }

    public function addNewPluginSubmit()
    {
        $return = "";
        if ($this->PluginsSendDatasToController->hasError(
                        $this->pluginName,
                        $this->pluginFolder,
                        $this->pluginPath,
                        $this->pluginEverytime,
                        $this->pluginStatus,
                        $this->pluginUrl,
                        $this->pluginHome
                ) === false) {
            $insertDatas = $this->PluginsSendDatasToController->insertPlugin($this->pluginName,
                    $this->pluginFolder,
                    $this->pluginPath,
                    $this->pluginEverytime,
                    $this->pluginStatus,
                    $this->pluginUrl,
                    $this->pluginHome
            );

            if ($insertDatas === true) {
                return $this->PluginsManagementViewInterface->addPluginNoError();
            } else {
                return $this->PluginsManagementViewInterface->addPluginErrorInsert();
            }
        } else {
            $return .= $this->PluginsManagementViewInterface->nbErrors(
                    $this->PluginsSendDatasToController->showNumberErrors(
                            $this->pluginName,
                            $this->pluginFolder,
                            $this->pluginPath,
                            $this->pluginEverytime,
                            $this->pluginStatus,
                            $this->pluginUrl,
                            $this->pluginHome
                    ));
            $hasErrorAllPlugins = $this->PluginsSendDatasToController->hasErrorAllPlugins(
                    $this->pluginName,
                    $this->pluginFolder,
                    $this->pluginPath,
                    $this->pluginEverytime,
                    $this->pluginStatus,
                    $this->pluginUrl,
                    $this->pluginHome
            );
            foreach ($hasErrorAllPlugins as $datas) {
                if ($datas['PluginNameStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginNameError();
                }
                if ($datas['pluginFolderStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginFolderError();
                }
                if ($datas['pluginPathStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginPathError();
                }
                if ($datas['pluginEverytimeStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginEverytimeError();
                }
                if ($datas['pluginStatusStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginStatusError();
                }
                if ($datas['pluginSlugUrlStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginUrlError();
                }
                if ($datas['pluginHomeStatus'] === true) {
                    $return .= $this->PluginsManagementViewInterface->pluginHomeError();
                }
            }

            $return .= $this->PluginsManagementViewInterface->addPluginError(
                    $this->pluginName,
                    $this->pluginFolder,
                    $this->pluginPath,
                    $this->pluginEverytime,
                    $this->pluginStatus,
                    $this->pluginUrl,
                    $this->pluginHome,
                    $this->rootForm
            );
        }
        return $return;
    }

    public function addNewPluginReturn()
    {
        
    }

    public function insertIndexHome()
    {
        
    }

    public function selectedPluginsForm(
            $country,
            $language
    ) {
        $pluginsSelectionWithCountryLanguage = $this->PluginsSendDatasToController->pluginsSelectionWithCountryLanguage(
                $country,
                $language
        );
        $pluginsView = $this->PluginsManagementViewInterface->formListingPlugins($pluginsSelectionWithCountryLanguage);
        return $pluginsView;
    }
}