<?php

namespace Core\model\modelSendDatasController\interfaces;

interface ManagementBbCodeInterface
{
    function bbcodeInclude($countryLanguageAbbreviated, $form, $receivingFields, $root);
    function code($text);
    function previewCode($text);
}