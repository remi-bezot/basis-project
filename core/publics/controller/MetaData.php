<?php

declare(strict_types=1);

namespace Core\publics\controller;

class MetaData
{
    private $CountryLanguage;
    private $MetaData;
    private $MetaDataView;
    private string $currentUrl;
    private string $urlTitle;
    private $queryParams;

    public function setTitleUrl($urlTitle)
    {
        $this->urlTitle = $urlTitle;
    }

    public function setCurrentUrl($currentUrl)
    {
        $this->currentUrl = $currentUrl;
    }
    
    public function setQueryParams($queryParams)
    {
        $this->queryParams = $queryParams;
    }

    private function countryLanguageInterface(\Plugins\multiLanguage\hybrid\src\model\interfaces\CountryLanguageInterface $CountryLanguage)
    {
        $this->CountryLanguage = $CountryLanguage;
        return $this->CountryLanguage;
    }

    private function countryLanguageAssignment()
    {
        return self::countryLanguageInterface(new \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage);
    }
    
    private function countryLanguageAbbreviated()
    {
        return self::countryLanguageAssignment()->countryLanguageAbbreviated();
    }

    private function metaData(\Core\publics\src\model\interfaces\MetaDataInterface $MetaData)
    {
        $this->MetaData = $MetaData;
        return $this->MetaData;
    }

    private function metaDataAssignment()
    {
        return self::metaData(new \Core\publics\src\model\classes\MetaData);
    }
    
    private function metaTitle()
    {
        return self::metaDataAssignment()->metaTitle($this->urlTitle,self::countryLanguageAbbreviated(),$this->queryParams);
    }
    
    private function metaDescription()
    {
        return self::metaDataAssignment()->metaDescription($this->urlTitle,self::countryLanguageAbbreviated(),$this->queryParams);
    }

    private function metaBotsData()
    {
        return self::metaDataAssignment()->metaBots($this->urlTitle,self::countryLanguageAbbreviated(),$this->queryParams);
    }

    private function metaDataView(\Core\publics\views\interfaces\MetaDataViewInterface $MetaDataView)
    {
        $this->MetaDataView = $MetaDataView;
        return $this->MetaDataView;
    }

    private function metaDataViewAssignment()
    {
        return self::metaDataView(new \Core\publics\views\MetaDataView());
    }

    public function metaTitleShow()
    {
        $metaTitle = self::metaTitle();

        return self::metaDataViewAssignment()->metaTitle($metaTitle);
    }

    public function metaDescriptionShow()
    {
        $metaDescription = self::metaDescription();

        return self::metaDataViewAssignment()->metaDescription($metaDescription);
    }

    public function metaBots()
    {
        $bots = self::metaBotsData();

        if ($bots === true) {

            $metaDataViewAssignment = self::metaDataViewAssignment();
            $metaBots = $metaDataViewAssignment->metaBots();

            return $metaBots;
        }
    }

    public function htmlLang()
    {
        return self::metaDataViewAssignment()->htmlLang(self::countryLanguageAbbreviated());
    }
}