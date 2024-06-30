<?php

namespace Core\model\modelSendDatasController\classes;

class ClassesNamespace
{
    public function formatNameSpace($datas)
    {
        return str_replace("/", "\\", $datas);
    }
}