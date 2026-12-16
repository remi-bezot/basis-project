<?php

namespace Core\model\modelSendDatasController\interfaces;

interface FilterInterface
{
    public function filterDatas($datas);
    public function filterArrayMerge($newArray);
    public function checkDatas($datas);
    public function mb_substr($string, $start, $lenght, $encode);
}