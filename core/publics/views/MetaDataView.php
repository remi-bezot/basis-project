<?php

declare(strict_types=1);

namespace Core\publics\views;

class MetaDataView implements interfaces\MetaDataViewInterface
{
    public function htmlLang($countryLanguageAbbreviated)
    {
        return '<html lang="' . $countryLanguageAbbreviated . '">';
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
        return $metaBots = '<meta name="robots" content="noindex">';
    }
}