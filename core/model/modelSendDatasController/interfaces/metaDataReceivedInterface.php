<?php

namespace Core\model\modelSendDatasController\interfaces;

interface metaDataReceivedInterface
{
    public function metaTitle();
    public function metaDescription();
    public function metaBots();
    public function metaCountryLanguage();
    public function metaCanonical();
}