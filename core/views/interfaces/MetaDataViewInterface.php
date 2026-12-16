<?php

namespace Core\views\interfaces;

interface MetaDataViewInterface
{
    public function htmlLang($countryLanguageAbbreviated);
    public function metaTitle($metaTitle);
    public function metaDescription($metaDescription);
    public function metaBots();
    public function metaCanonical($metaCanonical);
}