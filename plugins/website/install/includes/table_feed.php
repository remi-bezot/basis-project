<?php
$arrayPluginsElements =
                    [
                        ["","plugins/structure_base/public/php/logo.php",4,1,2,3,3,1,1,0],
                        ["","plugins/structure_base/public/php/titre_site.php",4,1,2,3,3,1,2,0],
                        ["","plugins/structure_base/mixte/js/formulaires.js",4,15,6,2,2,1,1,1]
                    ];

    $queryPluginsElements = 'INSERT INTO
        '.$prefix.'plugins_elements
        (plugins_elements_url,plugins_elements_path,plugins_elements_plugin,plugins_elements_part,plugins_elements_structural_cutting,
        plugins_elements_under_cutting,plugins_elements_type_extension,plugins_elements_subextension,plugins_elements_status,
        plugins_elements_order,plugins_elements_load)
        SELECT :plugins_elements_url,:plugins_elements_path,:plugins_elements_plugin,:plugins_elements_part,:plugins_elements_structural_cutting,
        :plugins_elements_under_cutting,:plugins_elements_type_extension,:plugins_elements_subextension,:plugins_elements_status,
        :plugins_elements_order,:plugins_elements_load';

    $insertPluginsElements = self::getDbInstance()->prepare($queryPluginsTranslation);

    foreach($arrayPluginsElements as $foreachPluginsElements)
    {
        $insertPluginsElements->bindParam(':plugins_elements_url',$foreachPluginsElements[0],PDO::PARAM_STR);
        $insertPluginsElements->bindParam(':plugins_elements_path',$foreachPluginsElements[1],PDO::PARAM_STR);
        $insertPluginsElements->bindParam(':plugins_elements_plugin',$foreachPluginsElements[2],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_part',$foreachPluginsElements[3],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_structural_cutting',$foreachPluginsElements[4],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_under_cutting',$foreachPluginsElements[5],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_type_extension',$foreachPluginsElements[6],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_subextension',$foreachPluginsElements[7],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_status',$foreachPluginsElements[8],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_order',$foreachPluginsElements[9],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_load',$foreachPluginsElements[10],PDO::PARAM_INT);
        //$insertPluginsElements->execute();
    }

    unset($arrayPluginsElements);
    unset($queryPluginsElements);
    unset($insertPluginsElements);