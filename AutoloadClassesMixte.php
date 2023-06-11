<?php

function autoloadClassesMixte($class)
{
    if(file_exists('plugins/structure_base/mixte/classes/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/mixte/classes/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/mixte/classesManager/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/mixte/classesManager/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/mixte/interfaces/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/mixte/interfaces/'.$class.'.php';
    }
    elseif(file_exists('plugins/structure_base/mixte/views/'.$class.'.php'))
    {
        include_once 'plugins/structure_base/mixte/views/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/mixte/classes/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/mixte/classes/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/mixte/classesManager/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/mixte/classesManager/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/mixte/interfaces/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/mixte/interfaces/'.$class.'.php';
    }
    elseif(file_exists('../../../../plugins/structure_base/mixte/views/'.$class.'.php'))
    {
        include_once '../../../../plugins/structure_base/mixte/views/'.$class.'.php';
    }
    else
    {
        
    }
}
 
//spl_autoload_register('autoloadClassesMixte');