<?php

namespace Core\model\modelSendDatasController\classes;

class RouteurPrepare implements \Core\model\modelSendDatasController\interfaces\RouteurPrepareInterface
{
    private $CountryLanguageValuesInterface;
    private $PluginsValuesInterface;
    private $ControllerValuesInterface;
    private $ActionValuesInterface;
    private $SlugValuesInterface;
    private $ManagementUrlInterface;

    public function __construct(
            \Core\model\modelCheckDatas\interfaces\CountryLanguageValuesInterface $CountryLanguageValuesInterface,
            \Core\model\modelCheckDatas\interfaces\PluginsValuesInterface $PluginsValuesInterface,
            \Core\model\modelCheckDatas\interfaces\ControllerValuesInterface $ControllerValuesInterface,
            \Core\model\modelCheckDatas\interfaces\ActionValuesInterface $ActionValuesInterface,
            \Core\model\modelCheckDatas\interfaces\SlugValuesInterface $SlugValuesInterface,
            \Core\model\modelSendDatasController\interfaces\ManagementUrlInterface $ManagementUrlInterface
    )
    {
        $this->CountryLanguageValuesInterface = $CountryLanguageValuesInterface;
        $this->PluginsValuesInterface = $PluginsValuesInterface;
        $this->ControllerValuesInterface = $ControllerValuesInterface;
        $this->ActionValuesInterface = $ActionValuesInterface;
        $this->SlugValuesInterface = $SlugValuesInterface;
        $this->ManagementUrlInterface = $ManagementUrlInterface;
    }

    public function manageParams()
    {
        //$this->explodeTitlePartWithoutEndSlash();
        $path = $this->ManagementUrlInterface->explodeTitlePartWithoutEndSlash();
        $countryLanguage = $this->CountryLanguageValuesInterface->countryLanguageName($path);
        //$plugin = $this->PluginsValuesInterface->pluginsName($path);
        $plugin = $this->PluginsValuesInterface->pluginsPath($path);
        $controller = $this->ControllerValuesInterface->controllerName($path);
        $root = $plugin .= "\\$controller";
        $action = $this->ActionValuesInterface->actionName($path);
        $slug = $this->SlugValuesInterface->slugName($path);
        $array = array($countryLanguage,$root,$action,$slug);
        return $array;
    }
}