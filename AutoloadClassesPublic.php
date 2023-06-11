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
 
//spl_autoload_register('autoloadClassesPublic');


// Fonction de chargement automatique "Standard".
function standardAutoloadFunc($className)
{
    // Remplace le préfixe du namespace par le répertoire de base.
    $prefix = '\\plugins';
    $baseDir = 'plugins/';
    if (substr($className, 0, strlen($prefix)) == $prefix) {
        $className = substr($className, strlen($prefix)+1);
        $className = $baseDir . $className;
    }

    // Remplace les séparateurs d'espace de noms dans le namespace par des séparateurs de répertoire.
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);

    // Ajoute l'extension .php.
    $fileName = $className . ".php";

    // Vérifie si le fichier existe et est lisible.
    if (is_readable($fileName)) {
        // Inclus  le fichier.
        require $fileName;
    }
}

// Déclaration de la fonction d'autoloader.
//spl_autoload_register("standardAutoloadFunc");