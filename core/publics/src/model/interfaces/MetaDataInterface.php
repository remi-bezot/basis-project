<?php

namespace Core\publics\src\model\interfaces;

interface MetaDataInterface
{
    public function metaTitle($urlTitle, $countryLanguageAbbreviated, $queryParams);
    public function metaDescription($urlTitle, $countryLanguageAbbreviated, $queryParams);
    public function metaBots($urlTitle, $countryLanguageAbbreviated, $queryParams);
}