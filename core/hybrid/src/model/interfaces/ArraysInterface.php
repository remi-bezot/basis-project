<?php

namespace Core\hybrid\src\model\interfaces;

interface ArraysInterface
{
    function tabtostring($array);
    function stringtabtotab($stringtab, $begin);
    function tabtofile($tab, $filename);
    function filetotab($filename);
}