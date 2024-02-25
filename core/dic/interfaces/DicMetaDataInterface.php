<?php

namespace Core\dic\interfaces;

interface DicMetaDataInterface
{
    public function htmlLang();
    public function metaTitle();
    public function metaDescription();
    public function metaBots();
    public function metaCanonical();
}