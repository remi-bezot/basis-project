<?php

declare(strict_types=1);

namespace Core\controller\classes;

use \Core\model\modelSendDatasController\classes\PluginsIncludeFiles;

class PluginsIncludeFilesController
{
    private $PluginsIncludeFiles;
    protected string $sitePart;
    protected int $structuralDivision;
    protected int $typesExtension;
    private string $url;
    private $multipleShow;

    public function __construct(PluginsIncludeFiles $PluginsIncludeFiles)
    {
        $this->PluginsIncludeFiles = $PluginsIncludeFiles;
    }

    public function setUrl($url)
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

    public function elementsPlugin()
    {
        return $this->PluginsIncludeFiles->elementsPlugin($this->sitePart,$this->structuralDivision,$this->typesExtension,$this->url);
    }
}