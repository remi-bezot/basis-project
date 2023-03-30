<?php
if(empty($_POST['submit_envoyer']))
{
    echo '<h1>Installation</h1>
    <form method="post" action="" enctype="multipart/form-data">
    <fieldset><legend>Identifiants du serveur</legend>
    <label for="serveur">Serveur SQL</label><input name="serveur" type="text" id="serveur" /><br />
    <label for="bdd">Base de données</label><input name="bdd" type="text" id="bdd" /><br />
    <label for="utilisateur">Utilisateur</label><input name="utilisateur" type="text" id="utilisateur" />
    <label for="password_server">Mot de passe</label><input type="password" name="password_server" id="password_server" /><br />
    </fieldset>
    <fieldset><legend>Informations des tables</legend>
    <label for="prefix">Préfix des tables</label><input type="text" name="prefix" id="prefix" /><br />
    </fieldset>
    <fieldset><legend>Choix de création</legend>
    <label for="choice_created">Site uniquement</label><input type="radio" id="choice_created" name="site" value="site">
    <label for="choice_created">Blog uniquement</label><input type="radio" id="choice_created" name="blog" value="blog">
    <label for="choice_created">Site par défaut plus blog</label><input type="radio" id="choice_created" name="site_blog" value="site_blog">
    <label for="choice_created">Blog par défaut plus site</label><input type="radio" id="choice_created" name="blog_site" value="blog_site">
    </fieldset>
    <fieldset><legend>Identifiants de l\'administrateur</legend>
    <label for="bdd">Nom d\'utilisateur</label><input name="username" type="text" id="username" /><br />
    <label for="password_user">Mot de passe</label><input type="password" name="password_user" id="password_user" /><br />
    </fieldset>
    <p><input type="submit" value="Installation" name="submit_envoyer" /></p></form>';
}
else
{
    /*
     $sql = "
                  ALTER TABLE Users
                  ADD DateInscription TIMESTAMP
                ";
                
                $dbco->exec($sql);
     */
    $dz = fopen("../config.php", "w");
    $utilisateur_w = 'define(\'SQL_USERNAME\', \''.$_POST['utilisateur'].'\');';
    $sql_w = 'define(\'SQL_DSN\',      \'mysql:dbname='.$_POST['bdd'].';host='.$_POST['serveur'].'\');';
    $pass_w = 'define(\'SQL_PASSWORD\', \''.$_POST['password'].'\');';
    $prefix_w = 'define(\'PREFIX\', \''.$_POST['prefix'].'\');';
    fwrite($dz, "<?php\n");
    fwrite($dz, ''.$sql_w.'');
    fwrite($dz, ''.$utilisateur_w.'');
    fwrite($dz, ''.$pass_w.'');
    fwrite($dz, ''.$prefix_w.'');
    fclose($dz);
    include_once '../config.php';
    include_once '../libs/pdo2.php';
			
    $db = PDO2::getInstance();
    $prefix = PREFIX;
    
    $createCssSize = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'css_size`
    (
    `css_size_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `css_size_mini` int NOT NULL,
    `css_size_maxi` int NOT NULL,
    `css_variable_size` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`css_size_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

    unset($createCssSize);
    
    $arrayCssSize = [
                        [0,480,"(max-width: 480px)"],
                        [480,1024,"(min-width: 480px) and (max-width: 1024px)"],
                        [1024,0,"(min-width: 1024px)"]
                    ];
    
    $queryCssSize = 'INSERT INTO
        '.$prefix.'css_size
        (css_size_mini,css_size_maxi,css_variable_size)
        SELECT :css_size_mini,:css_size_maxi,:css_variable_size';
    
    $insertCssSize = self::getDbInstance()->prepare($queryCssSize);

    foreach($arrayCssSizes as $foreachCssSizes)
    {
        $insertCssSize->bindParam(':css_size_mini',$foreachCssSizes[0],PDO::PARAM_INT);
	$insertCssSize->bindParam(':css_size_maxi',$foreachCssSizes[1],PDO::PARAM_INT);
        $insertCssSize->bindParam(':css_variable_size',$foreachCssSizes[2],PDO::PARAM_INT);
        
        //$insertCssSize->execute();
    }
    
    unset($arrayCssSize);
    unset($queryCssSize);
    unset($insertCssSize);
    
    $createMedia = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'media`
    (
    `media_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `media_name` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`media_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createMedia);
    
    $arrayMedia = [
                        ["all"],
                        ["screen"]
                    ];
    
    $queryMedia = 'INSERT INTO '.$prefix.'media (media_nom) SELECT :media_nom';
    
    $insertMedia = self::getDbInstance()->prepare($queryMedia);

    foreach($arrayMedia as $foreachMedia)
    {
        $insertMedia->bindParam(':media_nom',$foreachMedia[0],PDO::PARAM_STR);
        
        //$insertMedia->execute();
    }
    
    unset($arrayMedia);
    unset($queryMedia);
    unset($insertMedia);
    
    $createRights = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'rights`
    (
    `rights_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `rights_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`rights_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createRights);
    
    $arrayRights = [
                        ["Administrateur Général"],
                        ["Administrateur"],
                        ["Membre"]
                    ];
    
    $queryRights = 'INSERT INTO
        '.$prefix.'rights
        (rights_name)
        SELECT :rights_name';
    
    $insertRights = self::getDbInstance()->prepare($queryRights);

    foreach($arrayRights as $foreachRights)
    {
        $insertRights->bindParam(':rights_name',$foreachRights[0],PDO::PARAM_STR);
        
        //$insertRights->execute();
    }
    
    unset($arrayRights);
    unset($queryRights);
    unset($insertRights);
    
    $createStatus = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'status`
    (
    `status_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `status_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`status_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createStatus);
    
    $arrayStatus = [
                        ["modification d'url"],
                        ["activé"],
                        ["désactivé"],
                        ["supprimé"]
                    ];
    
    $queryStatus = 'INSERT INTO
        '.$prefix.'status
        (status_name)
        SELECT :status_name';
    
    $insertStatus = self::getDbInstance()->prepare($queryStatus);

    foreach($arrayStatus as $foreachStatus)
    {
        $insertStatus->bindParam(':status_name',$foreachRights[0],PDO::PARAM_STR);
        
        //$insertStatus->execute();
    }
    
    unset($arrayStatus);
    unset($queryStatus);
    unset($insertStatus);
    
    $createTypeExtension = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'type_extension`
    (
    `type_extension_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `type_extension_name` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`type_extension_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createTypeExtension);
    
    $arrayTypeExtension = [
                        ["css"],
                        ["js"],
                        ["php"],
                        ["txt"]
                    ];
    
    $queryTypeExtension = 'INSERT INTO
        '.$prefix.'type_extension
        (type_extension_name)
        SELECT :type_extension_name';
    
    $insertTypeExtension = self::getDbInstance()->prepare($queryTypeExtension);

    foreach($arrayTypeExtension as $foreachTypeExtension)
    {
        $insertTypeExtension->bindParam(':type_extension_name',$foreachTypeExtension[0],PDO::PARAM_STR);
        
        //$insertTypeExtension->execute();
    }
    
    unset($arrayTypeExtension);
    unset($queryTypeExtension);
    unset($insertTypeExtension);
			
    $createCountry = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'country`
    (
    `country_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `country_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `country_abbreviated` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `country_status` int NOT NULL,
    PRIMARY KEY (`country_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createCountry);
    
    $arrayCountry = [
                        ["france","FR",1]
                    ];
    
    $queryCountry = 'INSERT INTO
        '.$prefix.'country
        (country_name,country_abbreviated,country_status)
        SELECT :country_name,:country_abbreviated,:country_status';
    
    $insertCountry = self::getDbInstance()->prepare($queryCountry);

    foreach($arrayCountry as $foreachCountry)
    {
        $insertCountry->bindParam(':country_name',$foreachCountry[0],PDO::PARAM_STR);
        $insertCountry->bindParam(':country_abbreviated',$foreachCountry[1],PDO::PARAM_STR);
        $insertCountry->bindParam(':country_status',$foreachCountry[2],PDO::PARAM_INT);
        
        //$insertCountry->execute();
    }
    
    unset($arrayCountry);
    unset($queryCountry);
    unset($insertCountry);


    $createLangage = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'langage`
    (
    `langage_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `langage_nom` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `langage_abbreviated` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `langage_etat` int NOT NULL,
    PRIMARY KEY (`langage_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createLangage);
    
    $arrayLangage = [
                        ["français","fr",1]
                    ];
    
    $queryLangage = 'INSERT INTO
        '.$prefix.'langage
        (langage_nom,langage_abbreviated,langage_etat)
        SELECT :langage_nom,:langage_abbreviated,:langage_etat';
    
    $insertLangage = self::getDbInstance()->prepare($queryLangage);

    foreach($arrayLangage as $foreachLangage)
    {
        $insertLangage->bindParam(':langage_nom',$foreachLangage[0],PDO::PARAM_STR);
        $insertLangage->bindParam(':langage_abbreviated',$foreachLangage[1],PDO::PARAM_STR);
        $insertLangage->bindParam(':langage_etat',$foreachLangage[2],PDO::PARAM_INT);
        
        //$insertLangage->execute();
    }
    
    unset($arrayLangage);
    unset($queryLangage);
    unset($insertLangage);

    $createCountryLangage = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'country_langage`
    (
    `country_langage_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `country_langage_langage` int NOT NULL,
    `country_langage_country` int NOT NULL,
    `country_langage_abbreviated` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `country_langage_status` int NOT NULL,
    `country_langage_default` int NOT NULL,
    PRIMARY KEY (`country_langage_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createCountryLangage);
    
    $arrayCountryLangage = [
                        [1,1,"FR-fr",1,1]
                    ];
    
    $queryCountryLangage = 'INSERT INTO
        '.$prefix.'country_langage
        (country_langage_langage,country_langage_country,country_langage_abbreviated,country_langage_status,country_langage_default)
        SELECT :country_langage_langage,:country_langage_country,:country_langage_abbreviated,:country_langage_status,:country_langage_default';
    
    $insertCountryLangage = self::getDbInstance()->prepare($queryCountryLangage);

    foreach($arrayCountryLangage as $foreachCountryLangage)
    {
        $insertCountryLangage->bindParam(':country_langage_langage',$foreachCountryLangage[0],PDO::PARAM_INT);
        $insertCountryLangage->bindParam(':country_langage_country',$foreachCountryLangage[1],PDO::PARAM_INT);
        $insertCountryLangage->bindParam(':country_langage_abbreviated',$foreachCountryLangage[2],PDO::PARAM_STR);
        $insertCountryLangage->bindParam(':country_langage_status',$foreachCountryLangage[3],PDO::PARAM_INT);
        $insertCountryLangage->bindParam(':country_langage_default',$foreachCountryLangage[4],PDO::PARAM_INT);
        
        //$insertCountryLangage->execute();
    }
    
    unset($arrayCountryLangage);
    unset($queryCountryLangage);
    unset($insertCountryLangage);
    
    $createStructuralCutting = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_cutting`
    (
    `structural_cutting_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `tructural_cutting_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`structural_cutting_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createStructuralCutting);
    
    $arrayStructuralCutting = [
                        ["top"],
                        ["gauche"],
                        ["menu"],
                        ["centre"],
                        ["droite"],
                        ["bas"],
                        ["administration defaut"],
                        ["plugins"],
                        ["centre accueil"],
                        ["page générale"],
                        ["administration générale"],
                        ["head"],
                        ["centre plugins"],
                        ["index"]
                    ];
    
    $queryStructuralCutting = 'INSERT INTO
        '.$prefix.'country_langage
        (structural_cutting_name,country_langage_country,country_langage_abbreviated,country_langage_status,country_langage_default)
        SELECT :structural_cutting_name,:country_langage_country,:country_langage_abbreviated,:country_langage_status,:country_langage_default';
    
    $insertStructuralCutting = self::getDbInstance()->prepare($queryStructuralCutting);

    foreach($arrayStructuralCutting as $foreachStructuralCutting)
    {
        $insertStructuralCutting->bindParam(':structural_cutting_name',$foreachStructuralCutting[0],PDO::PARAM_STR);
        
        //$insertStructuralCutting->execute();
    }
    
    unset($arrayStructuralCutting);
    unset($queryStructuralCutting);
    unset($insertStructuralCutting);
    
    $createSubstructuralCutting = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'substructural_cutting`
    (
    `substructural_cutting_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `subtructural_cutting_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `subtructural_cutting_principal` int NOT NULL,
    `subtructural_cutting_order` int NOT NULL DEFAULT '0',
    PRIMARY KEY (`substructural_cutting_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createSubstructuralCutting);
    
    $arraySubstructuralCutting = [
                        ["meta données",15,1],
                        ["logo",1,0],
                        ["titre",1,0],
                        ["menu haut",1,0],
                        ["css",15,0],
                        ["js",15,0],
                        ["plugin",4,0],
                        ["menu menu",3,0],
                        ["menu gauche",2,0],
                        ["menu droite",5,0],
                        ["menu bas",6,0],
                        ["accueil",9,0]
                    ];
    
    $querySubstructuralCutting = 'INSERT INTO
        '.$prefix.'substructural_cutting
        (subtructural_cutting_name,subtructural_cutting_principal,subtructural_cutting_order)
        SELECT :subtructural_cutting_name,:subtructural_cutting_principal,:subtructural_cutting_order';
    
    $insertSubstructuralCutting = self::getDbInstance()->prepare($querySubstructuralCutting);

    foreach($arraySubstructuralCutting as $foreachStructuralCutting)
    {
        $insertSubstructuralCutting->bindParam(':subtructural_cutting_name',$foreachSubstructuralCutting[0],PDO::PARAM_STR);
        $insertSubstructuralCutting->bindParam(':subtructural_cutting_principal',$foreachSubstructuralCutting[1],PDO::PARAM_INT);
        $insertSubstructuralCutting->bindParam(':subtructural_cutting_order',$foreachSubstructuralCutting[2],PDO::PARAM_INT);
        
        //$insertSubstructuralCutting->execute();
    }
    
    unset($arraySubstructuralCutting);
    unset($querySubstructuralCutting);
    unset($insertSubstructuralCutting);
    
    $createPlugins = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'plugins`
    (
    `plugins_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_folder` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_status` int NOT NULL DEFAULT '1',
    `plugins_default` int NOT NULL DEFAULT '0',
    `plugins_type` int NOT NULL,
    PRIMARY KEY (`plugins_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createPlugins);
    
    $arrayPlugins = [
                        ["structure_base","plugins/structure_base",1]
                    ];
    
    $queryPlugins = 'INSERT INTO
        '.$prefix.'substructural_cutting
        (plugins_folder,plugins_path,plugins_type)
        SELECT :plugins_folder,:plugins_path,:plugins_type';
    
    $insertPlugins = self::getDbInstance()->prepare($queryPlugins);

    foreach($arrayPlugins as $foreachPlugins)
    {
        $insertPlugins->bindParam(':plugins_folder',$foreachPlugins[0],PDO::PARAM_STR);
        $insertPlugins->bindParam(':plugins_path',$foreachPlugins[1],PDO::PARAM_STR);
        $insertPlugins->bindParam(':plugins_type',$foreachPlugins[2],PDO::PARAM_INT);
        
        //$insertPlugins->execute();
    }
    
    unset($arrayPlugins);
    unset($queryPlugins);
    unset($insertPlugins);
    
    $createPluginsTranslation = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'plugins_translation`
    (
    `plugins_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_translation_plugin` int NOT NULL,
    `plugins_translation_country_langage` int NOT NULL,
    `plugins_translation_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_translation_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`plugins_translation_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createPluginsTranslation);
    
    $arrayPluginsTranslation = [
                        [1,1,"","structure de base"]
                    ];
    
    $queryPluginsTranslation = 'INSERT INTO
        '.$prefix.'plugins_translation
        (plugins_translation_plugin,plugins_translation_country_langage,plugins_translation_url,plugins_translation_word)
        SELECT :plugins_translation_plugin,:plugins_translation_country_langage,:plugins_translation_url,:plugins_translation_word';
    
    $insertPluginsTranslation = self::getDbInstance()->prepare($queryPluginsTranslation);

    foreach($arrayPluginsTranslation as $foreachPluginsTranslation)
    {
        $insertPluginsTranslation->bindParam(':plugins_translation_plugin',$foreachPluginsTranslation[0],PDO::PARAM_INT);
        $insertPluginsTranslation->bindParam(':plugins_translation_country_langage',$foreachPluginsTranslation[1],PDO::PARAM_INT);
        $insertPluginsTranslation->bindParam(':plugins_translation_url',$foreachPluginsTranslation[2],PDO::PARAM_STR);
        $insertPluginsTranslation->bindParam(':plugins_translation_word',$foreachPluginsTranslation[3],PDO::PARAM_STR);
        
        //$insertPluginsTranslation->execute();
    }
    
    unset($arrayPluginsTranslation);
    unset($queryPluginsTranslation);
    unset($insertPluginsTranslation);
    
    $createPluginsElements = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'plugins_elements`
    (
    `plugins_elements_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_elements_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_plugin` int NOT NULL,
    `plugins_elements_site` int NOT NULL,
    `plugins_elements_structural_cutting` int NOT NULL,
    `plugins_elements_under_cutting` int NOT NULL,
    `plugins_elements_type_extension` int NOT NULL,
    `plugins_elements_subextension` int NOT NULL,
    `plugins_elements_status` int NOT NULL DEFAULT '1',
    `plugins_elements_order` int NOT NULL,
    `plugins_elements_feature` int NOT NULL DEFAULT '0',
    `plugins_elements_display` int NOT NULL DEFAULT '0',
    `plugins_elements_load` int NOT NULL DEFAULT '0',
    PRIMARY KEY (`plugins_elements_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createPluginsElements);
    
    $arrayPluginsElements = [
                        ["","plugins/structure_base/public/php/logo.php",4,1,2,3,3,1,1,0],
                        ["","plugins/structure_base/public/php/titre_site.php",4,1,2,3,3,1,2,0],
                        ["","plugins/structure_base/mixte/js/formulaires.js",4,15,6,2,2,1,1,1]
                    ];
    
    $queryPluginsElements = 'INSERT INTO
        '.$prefix.'plugins_elements
        (plugins_elements_url,plugins_elements_path,plugins_elements_plugin,plugins_elements_site,plugins_elements_structural_cutting,
        plugins_elements_under_cutting,plugins_elements_type_extension,plugins_elements_subextension,plugins_elements_status,
        plugins_elements_order,plugins_elements_load)
        SELECT :plugins_elements_url,:plugins_elements_path,:plugins_elements_plugin,:plugins_elements_site,:plugins_elements_structural_cutting,
        :plugins_elements_under_cutting,:plugins_elements_type_extension,:plugins_elements_subextension,:plugins_elements_status,
        :plugins_elements_order,:plugins_elements_load';
    
    $insertPluginsElements = self::getDbInstance()->prepare($queryPluginsTranslation);

    foreach($arrayPluginsElements as $foreachPluginsElements)
    {
        $insertPluginsElements->bindParam(':plugins_elements_url',$foreachPluginsElements[0],PDO::PARAM_STR);
        $insertPluginsElements->bindParam(':plugins_elements_path',$foreachPluginsElements[1],PDO::PARAM_STR);
        $insertPluginsElements->bindParam(':plugins_elements_plugin',$foreachPluginsElements[2],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_site',$foreachPluginsElements[3],PDO::PARAM_INT);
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
    
    $createPluginsElementsCss = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'plugins_elements_css`
    (
    `plugins_elements_css_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_elements_css_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_css_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_css_plugin` int NOT NULL,
    `plugins_elements_css_site` int NOT NULL,
    `plugins_elements_css_structural_cutting` int NOT NULL,
    `plugins_elements_css_under_cutting` int NOT NULL,
    `plugins_elements_css_type_extension` int NOT NULL,
    `plugins_elements_css_subextension` int NOT NULL,
    `plugins_elements_css_status` int NOT NULL,
    `plugins_elements_css_order` int NOT NULL,
    `plugins_elements_css_feature` int NOT NULL,
    `plugins_elements_css_display` int NOT NULL,
    `plugins_elements_css_load` int NOT NULL,
    PRIMARY KEY (`plugins_elements_css_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createPluginsElementsCss);
    
    $createMenuLayout = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'menu_layout`
    (
    `menu_layout_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `menu_layout_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_layout_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`menu_layout_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createMenuLayout);
    
    $arrayMenuLayout = [
                        ["top_header","En haut de l'entête"],
                        ["middle_header","Au milieu de l'entête"],
                        ["bottom_header","En bas de l'entête"],
                        ["between_header_body","Entre l'entête et le corps de page"],
                        ["top_body","En haut du corps de page"],
                        ["bottom_body","En bas du corps de page"],
                        ["between_body_footer","Entre le corps de page et le bas de page"],
                        ["top_footer","En haut du bas de page"],
                        ["bottom_footer","En bas du bas de page"]
                    ];
    
    $queryMenuLayout = 'INSERT INTO
        '.$prefix.'menu_layout
        (menu_layout_key_word,menu_layout_word)
        SELECT :menu_layout_key_word,:menu_layout_word';
    
    $insertMenuLayout = self::getDbInstance()->prepare($queryMenuLayout);

    foreach($arrayMenuLayout as $foreachMenuLayout)
    {
        $insertMenuLayout->bindParam(':menu_layout_key_word',$foreachMenuLayout[0],PDO::PARAM_STR);
        $insertMenuLayout->bindParam(':menu_layout_word',$foreachMenuLayout[1],PDO::PARAM_STR);
        
        //$insertMenuLayout->execute();
    }
    
    unset($arrayMenuLayout);
    unset($queryMenuLayout);
    unset($insertMenuLayout);
    
    $createMenu = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'menu`
    (
    `menu_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `menu_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_order` int NOT NULL,
    `menu_level` int NOT NULL,
    `menu_parent` int NOT NULL,
    `menu_plugins` int NOT NULL,
    `menu_pages` int NOT NULL,
    `menu_disposition` int NOT NULL,
    `menu_country_langages` int NOT NULL,
    `menu_group` int NOT NULL,
    `menu_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_rights` int NOT NULL,
    `menu_status` int NOT NULL,
    PRIMARY KEY (`menu_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createMenu);
    
    $createStructuralData = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_data`
    (
    `structural_data_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_file` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_meta_title` varchar(70) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_meta_description` varchar(300) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_page_title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_message` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_country_langage` int NOT NULL,
    `structural_data_canonical` int NOT NULL,
    `structural_data_group` int NOT NULL,
    `structural_data_status` int NOT NULL DEFAULT '2',
    `structural_data_home` int NOT NULL,
    `structural_data_indexation_status` int NOT NULL DEFAULT '1',
    `structural_data_plugin_id` int NOT NULL,
    PRIMARY KEY (`structural_data_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createStructuralData);
    
    $arrayStructuralData = [
                        ["Accueil","Vous êtes sur la page d\'accueil","Accueil","Vous êtes sur notre page d\'accueil",1,1,1,1]
                    ];
    
    $queryStructuralData = 'INSERT INTO
        '.$prefix.'structural_data
        (structural_data_meta_title,structural_data_meta_description,structural_data_page_title,
        structural_data_message,structural_data_country_langage,structural_data_canonical,structural_data_group,structural_data_home)
        SELECT :structural_data_meta_title,:structural_data_meta_description,:structural_data_page_title,
        :structural_data_message,:structural_data_country_langage,:structural_data_canonical,
        :structural_data_group,:structural_data_home';
    
    $insertStructuralData = self::getDbInstance()->prepare($queryStructuralData);

    foreach($arrayStructuralData as $foreachStructuralData)
    {
        $insertStructuralData->bindParam(':structural_data_meta_title',$foreachStructuralData[0],PDO::PARAM_STR);
        $insertStructuralData->bindParam(':structural_data_meta_description',$foreachStructuralData[1],PDO::PARAM_STR);
        $insertStructuralData->bindParam(':structural_data_page_title',$foreachStructuralData[2],PDO::PARAM_INT);
        $insertStructuralData->bindParam(':structural_data_message',$foreachStructuralData[3],PDO::PARAM_INT);
        $insertStructuralData->bindParam(':structural_data_country_langage',$foreachStructuralData[4],PDO::PARAM_INT);
        $insertStructuralData->bindParam(':structural_data_canonical',$foreachStructuralData[5],PDO::PARAM_INT);
        $insertStructuralData->bindParam(':structural_data_group',$foreachStructuralData[6],PDO::PARAM_INT);
        $insertStructuralData->bindParam(':structural_data_home',$foreachStructuralData[7],PDO::PARAM_INT);
        
        //$insertStructuralData->execute();
    }
    
    unset($arrayStructuralData);
    unset($queryStructuralData);
    unset($insertStructuralData);
    
    $createStructuralDataDrafts = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_data_drafts`
    (
    `structural_data_drafts_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_drafts_file` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_meta_title` varchar(70) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_meta_description` varchar(300) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_page_title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_message` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_country_langage` int NOT NULL,
    `structural_data_drafts_canonical` int NOT NULL,
    `structural_data_drafts_group` int NOT NULL,
    `structural_data_drafts_status` int NOT NULL DEFAULT '2',
    `structural_data_drafts_home` int NOT NULL,
    `structural_data_drafts_indexation_status` int NOT NULL DEFAULT '1',
    `structural_data_drafts_plugin_id` int NOT NULL,
    PRIMARY KEY (`structural_data_drafts_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createStructuralDataDrafts);
    
    $createStructuralDataConfiguration = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_data_configuration`
    (
    `structural_data_configuration_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_configuration_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`structural_data_configuration_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createStructuralDataConfiguration);
    
    $arrayStructuralDataConfiguration = [
                        ["titre_general"]
                    ];
    
    $queryStructuralDataConfiguration = 'INSERT INTO
        '.$prefix.'structural_data_configuration
        (structural_data_configuration_key_word)
        SELECT :structural_data_configuration_key_word';
    
    $insertStructuralDataConfiguration = self::getDbInstance()->prepare($queryStructuralDataConfiguration);

    foreach($arrayStructuralDataConfiguration as $foreachStructuralDataConfiguration)
    {
        $insertStructuralDataConfiguration->bindParam(':structural_data_configuration_key_word',$foreachStructuralDataConfiguration[0],PDO::PARAM_STR);
        
        //$insertStructuralDataConfiguration->execute();
    }
    
    unset($arrayStructuralDataConfiguration);
    unset($queryStructuralDataConfiguration);
    unset($insertStructuralDataConfiguration);
    
    $createStructuralDataConfigurationTranslate = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_data_configuration_translate`
    (
    `structural_data_configuration_translate_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_configuration_translate_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_configuration_translate_country_langage` int NOT NULL,
    `structural_data_configuration_translate_key` int NOT NULL,
    PRIMARY KEY (`structural_data_configuration_translate_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');
    
    unset($createStructuralDataConfigurationTranslate);
    
    $arrayStructuralDataConfigurationTranslate = [
                        ["amacvpa",1,1]
                    ];
    
    $queryStructuralData = 'INSERT INTO
        '.$prefix.'structural_data_configuration_translate
        (structural_data_configuration_translate_word,structural_data_configuration_translate_country_langage,
        structural_data_configuration_translate_key)
        SELECT :structural_data_configuration_translate_word,:structural_data_configuration_translate_country_langage,
        :structural_data_configuration_translate_key';
    
    $insertStructuralDataConfigurationTranslate = self::getDbInstance()->prepare($queryStructuralDataConfigurationTranslate);

    foreach($arrayStructuralDataConfigurationTranslate as $foreachStructuralDataConfigurationTranslate)
    {
        $insertStructuralDataConfigurationTranslate->bindParam(':structural_data_configuration_translate_word',$foreachStructuralData[0],PDO::PARAM_STR);
        $insertStructuralDataConfigurationTranslate->bindParam(':structural_data_configuration_translate_country_langage',$foreachStructuralData[1],PDO::PARAM_INT);
        $insertStructuralDataConfigurationTranslate->bindParam(':structural_data_configuration_translate_key',$foreachStructuralData[2],PDO::PARAM_INT);
        
        //$insertStructuralDataConfigurationTranslate->execute();
    }
    
    unset($arrayStructuralDataConfigurationTranslate);
    unset($queryStructuralDataConfigurationTranslate);
    unset($insertStructuralDataConfigurationTranslate);
    //si page uniquement include pages
    
    //si blog uniquement include blog
    
    //si page prio + blog include page+blog
    
    //si blog prio + site include blog+page
}