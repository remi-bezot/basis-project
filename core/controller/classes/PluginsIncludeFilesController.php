<?php

declare(strict_types=1);

namespace Core\controller\classes;

use \Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

class PluginsIncludeFilesController implements \Core\controller\interfaces\PluginsIncludeFilesControllerInterface
{
    private $PluginsIncludeFiles;
    protected string $sitePart;
    protected int $structuralDivision;
    protected int $typesExtension;
    private $url;
    private $multipleShow;
    private $pluginsId;
    private $allPluginsIdString;
    private $countryLanguage;
    private $currentPluginsIdString;

    public function __construct(PluginsIncludeFiles $PluginsIncludeFiles)
    {
        $this->PluginsIncludeFiles = $PluginsIncludeFiles;
    }

    public function setSlugName($url)
    {
        $this->url = $url;
    }

    public function setSitePart($sitePart)
    {
        $this->sitePart = $sitePart . ',3';
    }

    public function setStructuralDivision($structuralDivision)
    {
        $this->structuralDivision = $structuralDivision;
    }

    public function setTypesExtension($typesExtension)
    {
        $this->typesExtension = $typesExtension;
    }

    public function setMultipleShow($multipleShow)
    {
        $this->multipleShow = $multipleShow;
    }

    public function setCurrentPluginsId($pluginsId)
    {
        $this->pluginsId = $pluginsId;
    }

    public function setAllPluginsIdString($allPluginsIdString)
    {
        $this->allPluginsIdString = $allPluginsIdString;
    }

    public function setCurrentPluginsIdString($currentPluginsIdString)
    {
        $this->currentPluginsIdString = $currentPluginsIdString;
    }

    public function setCountryLanguage($countryLanguage)
    {
        $this->countryLanguage = $countryLanguage;
    }

    public function elementsPlugin()
    {
        $return = $this->PluginsIncludeFiles->elementsPlugin(
                $this->sitePart,
                $this->structuralDivision,
                $this->typesExtension,
                $this->countryLanguage,
                $this->currentPluginsIdString
        );
        return $return;
    }
}