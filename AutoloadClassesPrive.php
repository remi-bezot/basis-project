<?php

function autoloadClassesPrive($class)
{
    if(file_exists('plugins/structure_base/prive/classes/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/prive/classes/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/prive/classesManager/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/prive/classesManager/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/prive/interfaces/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/prive/interfaces/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/prive/views/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/prive/views/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/prive/classes/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/prive/classes/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/prive/classesManager/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/prive/classesManager/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/prive/interfaces/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/prive/interfaces/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/prive/views/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/prive/views/'.$class.'.php';
    }
    else
    {
        
    }
}
 
//spl_autoload_register('autoloadClassesPrive');