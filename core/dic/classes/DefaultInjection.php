<?php

namespace Core\dic\classes;

class DefaultInjection
{
    public function defaultDependancesInjection()
    {
        return [
            'Core\controller\interfaces\MenuControllerInterface' => '\Core\controller\classes\MenuController',
            'Core\model\modelSendDatasController\interfaces\MenuInterface' => '\Core\model\modelSendDatasController\classes\MenuDatas',
            'Core\model\modelSendDatasController\interfaces\UserRightsInterface' => '\Core\model\modelSendDatasController\classes\UserRights',
            'Core\model\modelSendDatasController\interfaces\ManagementBbCodeInterface' => '\Core\model\modelSendDatasController\classes\ManagementBbCode',
            'Core\model\modelSendDatasController\interfaces\ArraysInterface' => '\Core\model\modelSendDatasController\classes\Arrays',
            'Core\model\modelSendDatasController\interfaces\ManagementUrlTitleInterface' => '\Core\model\modelSendDatasController\classes\ManagementUrlTitle',
            'Core\model\modelSendDatasController\interfaces\ManagementUrlInterface' => '\Core\model\modelSendDatasController\classes\ManagementUrl',
            'Core\model\modelSendDatasController\interfaces\PluginsInterface' => '\Core\model\modelSendDatasController\classes\Plugins',
            'Core\model\modelSendDatasController\interfaces\PluginsIncludesFilesInterface' => '\Core\model\modelSendDatasController\classes\PluginsIncludesFiles',
            'Core\model\modelSendDatasController\interfaces\ManagementUrlLanguageInterface' => '\Core\model\modelSendDatasController\classes\ManagementUrlLanguage',
            'Core\model\modelSendDatasController\interfaces\MetaDataReceivedInterface' => '\Core\model\modelSendDatasController\classes\MetaDataReceived',
            'Core\model\modelSendDatasController\interfaces\RouteurPrepareInterface' => '\Core\model\modelSendDatasController\classes\RouteurPrepare',
            'Core\model\modelSendDatasController\interfaces\FormatingTextInterface' => 'Core\model\modelSendDatasController\classes\FormatingText',
            'Core\model\modelCheckDatas\interfaces\MenuInterface' => '\Core\model\modelCheckDatas\classes\MenuDatas',
            'Core\model\modelCheckDatas\interfaces\MetaDataInterface' => '\Core\model\modelCheckDatas\classes\MetaData',
            'Core\model\modelCheckDatas\interfaces\CountryLanguageValuesInterface' => '\Core\model\modelCheckDatas\classes\CountryLanguageValues',
            'Core\model\modelCheckDatas\interfaces\PluginsValuesInterface' => '\Core\model\modelCheckDatas\classes\PluginsValues',
            'Core\model\modelCheckDatas\interfaces\ControllerValuesInterface' => '\Core\model\modelCheckDatas\classes\ControllerValues',
            'Core\model\modelCheckDatas\interfaces\ActionValuesInterface' => '\Core\model\modelCheckDatas\classes\ActionValues',
            'Core\model\modelCheckDatas\interfaces\SlugValuesInterface' => '\Core\model\modelCheckDatas\classes\SlugValues',
            'Core\model\modelSendDatasController\interfaces\UrlFormateInterfaces'=> '\Core\model\modelSendDatasController\classes\UrlFormate',
            'Core\model\modelManager\interfaces\MetaDataManagerInterface' => '\Core\model\modelManager\classes\MetaDataManager',
            'Core\model\modelManager\interfaces\DataBaseRequestsInterface' => '\Core\model\modelManager\classes\DataBaseRequestsPDO',
            'Core\model\modelManager\interfaces\PluginsIncludeFilesManagerInterface' => '\Core\model\modelManager\classes\PluginsIncludeFilesManager',
            'Core\model\modelManager\interfaces\PluginsManagerInterface' => '\Core\model\modelManager\classes\PluginsManager',
            'Core\model\modelManager\interfaces\MenuManagerInterface' => '\Core\model\modelManager\classes\MenuManager',
            'Core\model\modelManager\interfaces\PluginsIncludeFilesCssManagerInterface' => '\Core\model\modelManager\classes\PluginsIncludeFilesCssManager',
            'Core\model\modelManager\interfaces\UserRightsManagerInterface' => '\Core\model\modelManager\classes\UserRightsManager',
            'Core\model\modelManager\interfaces\DataBaseRequestsInterface' => '\Core\model\modelManager\classes\DataBaseRequestsPDO',
            'Core\model\modelManager\interfaces\DataBaseConnexionInterface' => '\Core\model\modelManager\classes\DataBaseConnexion',
            'Core\model\modelManager\interfaces\ControllerManagerInterface' => 'Core\model\modelManager\classes\ControllerManager',
            'Core\model\modelManager\interfaces\MethodManagerInterfaces' => '\Core\model\modelManager\classes\MethodManager',
            'Core\model\modelManager\interfaces\RootingManagerInterface' => '\Core\model\modelManager\classes\RootingManager',
            'Core\views\interfaces\MetaDataViewInterface' => '\Core\views\classes\MetaDataView',
            'Core\views\interfaces\MenuViewInterface' => '\Core\views\classes\MenuView',
            'Plugins\membersShip\hybrid\src\model\interfaces\UserDatasInterface' => '\Plugins\membersShip\hybrid\src\model\classes\UserDatas',
            'Plugins\multiLanguage\model\modelSendDatasController\interfaces\CountryLanguageInterface' => '\Plugins\multiLanguage\model\modelSendDatasController\classes\CountryLanguage',
            'Plugins\multiLanguage\model\modelManager\interfaces\CountryLanguageManagerInterface' => '\Plugins\multiLanguage\model\modelManager\classes\CountryLanguageManager',
            'Plugins\website\model\modelManager\interfaces\PagesManagerInterface' => '\Plugins\website\model\modelManager\classes\PagesPDOManager',
            'Plugins\website\controller\interfaces\PagesControllerInterface' => '\Plugins\website\controller\classes\PagesController',
            'Plugins\website\model\modelSendDatasController\interfaces\PagesInterface' => '\Plugins\website\model\modelSendDatasController\classes\Pages',
            'Plugins\website\views\interfaces\HomePageViewInterface' => '\Plugins\website\views\classes\HomePageView',
            'Plugins\website\views\interfaces\PagesViewsInterface' => '\Plugins\website\views\classes\PagesView',
            'Plugins\blog\model\modelSendDatasController\interfaces\BlogInterface' => '\Plugins\blog\model\modelSendDatasController\classes\Blog',
            'Plugins\blog\model\modelManager\interfaces\BlogManagerInterface' => '\Plugins\blog\model\modelManager\classes\BlogManager',
            'Plugins\blog\controller\interfaces\BlogControllerInterface' => '\Plugins\blog\controller\classes\BlogController',
            'Plugins\blog\views\interfaces\BlogViewInterface' => '\Plugins\blog\views\classes\BlogView',
            'Plugins\blog\views\interfaces\HomePageViewInterface' => '\Plugins\blog\views\classes\HomePageView'
        ];
    }

    public function defaultSetters()
    {
        return [
            'Core\model\modelManager\interfaces\MenuManagerInterface' => '\Core\model\modelManager\configSetters\classes\MenuManagerSetters'
        ];
    }
}