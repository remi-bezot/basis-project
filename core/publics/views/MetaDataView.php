<?php

declare(strict_types=1);

namespace Core\publics\views;

use \Core\publics\src\model\interfaces\MetaDataInterface;
use \Core\publics\src\model\classes\MetaData;

class MetaDataView
{
    private $MetaDataInterface;
    private string $urlTitle;
    private $queryParams;
    private $url;

    public function __construct()
    {
        
    }

    public function setTitleUrl($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setQueryParams($queryParams)
    {
        $this->queryParams = $queryParams;
    }

    public function setUrl($url)
    {
        $this->url = $url;
    }

    private function metaDataInterface(MetaDataInterface $MetaDataInterface)
    {
        $this->MetaDataInterface = $MetaDataInterface;
        return $this->MetaDataInterface;
    }

    private function metaDataAssignment()
    {
        return self::metaDataInterface(new MetaData);
    }

    public function metaData()
    {
        $metaDataAssignment = self::metaDataAssignment();
        $metaDataAssignment->setTitleUrl($this->urlTitle);
        $metaDataAssignment->setQueryParams($this->queryParams);
        $metaDataAssignment->setUrl($this->url);
        return [$count, $metaTitle, $description, $bots, $canonical, $includes, $redirect] = $metaDataAssignment->MetaDataDisplay();
    }
    
    public function metaTitleData()
    {
        $metaDataAssignment = self::metaDataAssignment();
        $metaDataAssignment->setTitleUrl($this->urlTitle);
        $metaDataAssignment->setQueryParams($this->queryParams);
        $metaDataAssignment->setUrl($this->url);
        return $metaDataAssignment->metaTitle();
    }
    
    public function metaTitle()
    {
        $metaTitle = self::metaTitleData();
        return $metaTitle = '<title>'.$metaTitle.'</title>';
    }
    
    public function metaDescriptionData()
    {
        $metaDataAssignment = self::metaDataAssignment();
        $metaDataAssignment->setTitleUrl($this->urlTitle);
        $metaDataAssignment->setQueryParams($this->queryParams);
        $metaDataAssignment->setUrl($this->url);
        return $metaDataAssignment->metaTitle();
    }
    
    public function metaTitle()
    {
        $metaTitle = self::metaTitleData();
        return $metaTitle = '<title>'.$metaTitle.'</title>';
    }

    public function metaDataView()
    {
        $metaDataView = self::metaData();
        
        return [$count, $metaTitle, $description, $bots, $canonical, $includes, $redirect] = $metaDataView;
    }
}