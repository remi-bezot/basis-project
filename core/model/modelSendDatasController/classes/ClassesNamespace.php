<?php

namespace Core\model\modelSendDatasController\classes;

class ClassesNamespace
{
    public function formatNameSpace($datas)
    {
        return ucfirst(str_replace("/", "\\", $datas));
    }
}