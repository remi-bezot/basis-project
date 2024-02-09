<?php

namespace Core\publics\views\interfaces;

interface MetaDataViewInterface
{
    public function htmlLang($countryLanguageAbbreviated);
    public function metaTitle($metaTitle);
    public function metaDescription($metaDescription);
    public function metaBots();
}