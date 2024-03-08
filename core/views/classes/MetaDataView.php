<?php

namespace Core\views\classes;

use \Core\views\interfaces\MetaDataViewInterface;

class MetaDataView implements MetaDataViewInterface
{
    public function htmlLang($countryLanguage)
    {
        return '<html lang="' . $countryLanguage . '">';
    }

    public function metaTitle($metaTitle)
    {
        return '<title>' . $metaTitle . '</title>';
    }

    public function metaDescription($metaDescription)
    {
        return '<meta name="description" content="' . $metaDescription . '">';
    }

    public function metaBots()
    {
        return '<meta name="robots" content="noindex">';
    }

    public function metaCanonical($metaCanonical)
    {
        return '' . $metaCanonical . '';
    }
}