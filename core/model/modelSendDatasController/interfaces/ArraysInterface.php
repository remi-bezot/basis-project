<?php

namespace Core\model\modelSendDatasController\interfaces;

interface ArraysInterface
{
    function tabtostring($array);
    function stringtabtotab($stringtab, $begin);
    function tabtofile($tab, $filename);
    function filetotab($filename);
}