<?php

namespace Core\model\modelSendDatasController\interfaces;

interface MetaDataReceivedInterface
{
    public function metaTitle();
    public function metaDescription();
    public function metaBots();
    public function metaCountryLanguage();
    public function metaCanonical();
}