<?php

function autoloadClassesPublic($class)
{
    if(file_exists('plugins/structure_base/public/classes/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/public/classes/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/public/classesManager/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/public/classesManager/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/public/interfaces/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/public/interfaces/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/public/views/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/public/views/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/public/classes/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/public/classes/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/public/classesManager/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/public/classesManager/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/public/interfaces/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/public/interfaces/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/public/views/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/public/views/'.$class.'.php';
    }
}
 
spl_autoload_register('autoloadClassesPublic');