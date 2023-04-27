<?php
    $arrayCssSize =
                    [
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

    $arrayMedia =
                    [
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

    $arrayRights =
                    [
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

    $arrayStatus =
                    [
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

    $arrayTypeExtension =
                    [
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

    $arrayCountry =
                    [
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

    $arrayLanguage =
                    [
                        ["français","fr",1]
                    ];

    $queryLanguage = 'INSERT INTO
        '.$prefix.'language
        (language_nom,language_abbreviated,language_etat)
        SELECT :language_nom,:language_abbreviated,:language_etat';

    $insertLanguage = self::getDbInstance()->prepare($queryLanguage);

    foreach($arrayLanguage as $foreachLanguage)
    {
        $insertLanguage->bindParam(':language_nom',$foreachLanguage[0],PDO::PARAM_STR);
        $insertLanguage->bindParam(':language_abbreviated',$foreachLanguage[1],PDO::PARAM_STR);
        $insertLanguage->bindParam(':language_etat',$foreachLanguage[2],PDO::PARAM_INT);
        //$insertLanguage->execute();
    }

    unset($arrayLanguage);
    unset($queryLanguage);
    unset($insertLanguage);

    $arrayCountryLangage =
                    [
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

    $arrayStructuralPart = 
                    [
                        ["Partie publique",1],
                        ["Partie administration",2]
                    ];

    $queryStructuralPart = 'INSERT INTO
        '.$prefix.'structural_part
        (structural_part_id,structural_part_name,structural_part_value)
        SELECT :structural_part_id,:structural_part_name,:structural_part_value';

    $insertStructuralPart = self::getDbInstance()->prepare($queryStructuralPart);

    foreach($arrayStructuralPart as $foreachStructuralPart)
    {
        $insertStructuralPart->bindParam(':structural_part_name',$foreachStructuralPart[0],PDO::PARAM_STR);
        $insertStructuralPart->bindParam(':structural_part_value',$foreachStructuralPart[1],PDO::PARAM_INT);
        //$insertStructuralPart->execute();
    }

    unset($arrayStructuralPart);
    unset($queryStructuralPart);
    unset($insertStructuralPart);

    $arrayStructuralCutting =
                    [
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
        '.$prefix.'structural_cutting
        (structural_cutting_name)
        SELECT :structural_cutting_name';

    $insertStructuralCutting = self::getDbInstance()->prepare($queryStructuralCutting);

    foreach($arrayStructuralCutting as $foreachStructuralCutting)
    {
        $insertStructuralCutting->bindParam(':structural_cutting_name',$foreachStructuralCutting[0],PDO::PARAM_STR);
        //$insertStructuralCutting->execute();
    }

    unset($arrayStructuralCutting);
    unset($queryStructuralCutting);
    unset($insertStructuralCutting);

    $arraySubstructuralCutting =
                    [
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
        (substructural_cutting_name,substructural_cutting_principal,substructural_cutting_order)
        SELECT :substructural_cutting_name,:substructural_cutting_principal,:substructural_cutting_order';

    $insertSubstructuralCutting = self::getDbInstance()->prepare($querySubstructuralCutting);

    foreach($arraySubstructuralCutting as $foreachStructuralCutting)
    {
        $insertSubstructuralCutting->bindParam(':substructural_cutting_name',$foreachSubstructuralCutting[0],PDO::PARAM_STR);
        $insertSubstructuralCutting->bindParam(':substructural_cutting_principal',$foreachSubstructuralCutting[1],PDO::PARAM_INT);
        $insertSubstructuralCutting->bindParam(':substructural_cutting_order',$foreachSubstructuralCutting[2],PDO::PARAM_INT);
        //$insertSubstructuralCutting->execute();
    }

    unset($arraySubstructuralCutting);
    unset($querySubstructuralCutting);
    unset($insertSubstructuralCutting);

    $arrayStructuralSection = 
                    [
                        ["form"],
                        ["button"],
                        ["messages"],
                        ["general"]
                    ];

    $queryStructuralSection = 'INSERT INTO
        '.$prefix.'structural_section
        (structural_section_key_word)
        SELECT :structural_section_key_word';

    $insertStructuralSection = self::getDbInstance()->prepare($queryStructuralSection);

    foreach($arrayStructuralSection as $foreachStructuralSection)
    {
        $insertStructuralSection->bindParam(':structural_section_key_word',$foreachStructuralSection[0],PDO::PARAM_STR);
        //$insertStructuralSection->execute();
    }

    unset($arrayStructuralSection);
    unset($queryStructuralSection);
    unset($insertStructuralSection);

    $arrayStructuralSectionTranslation =
                    [
                        ["formulaire",1,1],
                        ["boutton",1,2],
                        ["messages pour l'utilisateur",1,3],
                        ["mots généraux",1,4]
                    ];

    $queryStructuralSectionTranslation = 'INSERT INTO
        '.$prefix.'structural_section_translation
        (structural_section_translation_word,structural_section_translation_coutry_language,structural_section_translation_key)
        SELECT :structural_section_translation_word;:structural_section_translation_coutry_language,:structural_section_translation_key';

    $insertStructuralSectionTranslation = self::getDbInstance()->prepare($queryStructuralSectionTranslation);

    foreach($arrayStructuralSectionTranslation as $foreachStructuralSectionTranslation)
    {
        $insertStructuralSectionTranslation->bindParam(':structural_section_translation_word',$foreachStructuralSectionTranslation[0],PDO::PARAM_STR);
        $insertStructuralSectionTranslation->bindParam(':structural_section_translation_coutry_language',$foreachStructuralSectionTranslation[1],PDO::PARAM_INT);
        $insertStructuralSectionTranslation->bindParam(':structural_section_translation_key',$foreachStructuralSectionTranslation[2],PDO::PARAM_INT);
        //$insertStructuralSectionTranslation->execute();
    }

    unset($arrayStructuralSectionTranslation);
    unset($queryStructuralSectionTranslation);
    unset($insertStructuralSectionTranslation);

    $arrayPlugins =
                    [
                        ["structure_base","plugins/structure_base",1]
                    ];

    $queryPlugins = 'INSERT INTO
        '.$prefix.'plugins
        (plugins_folder,plugins_path,plugins_type)
        SELECT :plugins_folder,:plugins_path,:plugins_type';

    $insertPlugins = self::getDbInstance()->prepare($queryPlugins);

    foreach($arrayPlugins as $foreachPlugins)
    {
        $insertPlugins->bindParam(':plugins_folder',$foreachPlugins[0],PDO::PARAM_STR);
        $insertPlugins->bindParam(':plugins_path',$foreachPlugins[1],PDO::PARAM_STR);
        $insertPlugins->bindParam(':plugins_type',$foreachPlugins[2],PDO::PARAM_INT);
        //$insertPlugins->execute();
        $lastPluginsId = self::getDbInstance()->lastInsertId();
    }
    
    unset($arrayPlugins);
    unset($queryPlugins);
    unset($insertPlugins);

    $arrayPluginsTranslation =
                    [
                        [1,"","structure de base"]
                    ];

    $queryPluginsTranslation = 'INSERT INTO
        '.$prefix.'plugins_translation
        (plugins_translation_plugin,plugins_translation_country_langage,plugins_translation_url,plugins_translation_word)
        SELECT :plugins_translation_plugin,:plugins_translation_country_langage,:plugins_translation_url,:plugins_translation_word';

    $insertPluginsTranslation = self::getDbInstance()->prepare($queryPluginsTranslation);

    foreach($arrayPluginsTranslation as $foreachPluginsTranslation)
    {
        $insertPluginsTranslation->bindParam(':plugins_translation_plugin',$lastPluginsId,PDO::PARAM_INT);
        $insertPluginsTranslation->bindParam(':plugins_translation_country_langage',$foreachPluginsTranslation[0],PDO::PARAM_INT);
        $insertPluginsTranslation->bindParam(':plugins_translation_url',$foreachPluginsTranslation[1],PDO::PARAM_STR);
        $insertPluginsTranslation->bindParam(':plugins_translation_word',$foreachPluginsTranslation[2],PDO::PARAM_STR);
        //$insertPluginsTranslation->execute();
    }

    unset($arrayPluginsTranslation);
    unset($queryPluginsTranslation);
    unset($insertPluginsTranslation);

    $arrayPluginsElements =
                    [
                        ["","plugins/structure_base/public/php/logo.php",1,2,3,3,1,1,0],
                        ["","plugins/structure_base/public/php/titre_site.php",1,2,3,3,1,2,0],
                        ["","plugins/structure_base/mixte/js/formulaires.js",15,6,2,2,1,1,1]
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
        $insertPluginsElements->bindParam(':plugins_elements_plugin',$lastPluginsId,PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_part',$foreachPluginsElements[2],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_structural_cutting',$foreachPluginsElements[3],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_under_cutting',$foreachPluginsElements[4],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_type_extension',$foreachPluginsElements[5],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_subextension',$foreachPluginsElements[6],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_status',$foreachPluginsElements[7],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_order',$foreachPluginsElements[8],PDO::PARAM_INT);
        $insertPluginsElements->bindParam(':plugins_elements_load',$foreachPluginsElements[9],PDO::PARAM_INT);
        //$insertPluginsElements->execute();
    }

    unset($arrayPluginsElements);
    unset($queryPluginsElements);
    unset($insertPluginsElements);

    $createMenuLayout = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'menu_layout`
    (
    `menu_layout_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `menu_layout_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_layout_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`menu_layout_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");
    
    unset($createMenuLayout);
    
    $arrayMenuLayout =
                    [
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

    $arrayStructuralData = 
                    [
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

    $arrayStructuralDataConfiguration =
                    [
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

    $arrayStructuralDataConfigurationTranslate =
                    [
                        [$generalTitle,1,1]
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
    
    $arrayStaticTranslation =
                    [
                        [1,"Choisissez un pays",1,1],
                        [2,"Pays",1,1],
                        [3,"Choisissez une langue",1,1],
                        [4,"Langue",1,1],
                        [5,"Vos coordonnées",1,1],
                        [6,"Votre message",1,1],
                        [7,"Prénom",1,1],
                        [8,"Nom",1,1],
                        [9,"E-mail 1",1,1],
                        [10,"E-mail 2",1,1],
                        [11,"Numéro",1,1],
                        [12,"Adresse de résidence",1,1],
                        [13,"Ville de résidence",1,1],
                        [14,"Ville d'élection",1,1],
                        [15,"Motivation",1,1],
                        [16,"Objet",1,1],
                        [17,"Message",1,1],
                        [18,"Valider",2,1],
                        [19,"max 50 caractères",1,1],
                        [20,"max 100 caractères",1,1],
                        [21,"max 1000 caractères",1,1],
                        [22,"max 10 caractères",1,1],
                        [23,"Champs à laisser vide",1,1],
                        [24,"Champs obligatoire",1,1]
                    ];

    $queryStaticTranslation = 'INSERT INTO
        '.$prefix.'static_translation
        (static_translation_key,static_translation_word,static_translation_section,static_translation_country_langage)
        SELECT :static_translation_key,:static_translation_word,:static_translation_section,:static_translation_country_langage';

    $insertStaticTranslation = self::getDbInstance()->prepare($queryStaticTranslation);

    foreach($arrayStaticTranslation as $foreachStaticTranslation)
    {
        $insertStaticTranslation->bindParam(':static_translation_key',$foreachStaticTranslation[0],PDO::PARAM_INT);
        $insertStaticTranslation->bindParam(':static_translation_word',$foreachStaticTranslation[1],PDO::PARAM_STR);
        $insertStaticTranslation->bindParam(':static_translation_section',$foreachStaticTranslation[2],PDO::PARAM_INT);
        $insertStaticTranslation->bindParam(':static_translation_country_langage',$foreachStaticTranslation[2],PDO::PARAM_INT);
        //$insertStaticTranslation->execute();
    }

    unset($arrayStaticTranslation);
    unset($queryStaticTranslation);
    unset($insertStaticTranslation);
    
    $arrayAdminTranslation =
                    [
                        [1,"Choisissez la langue de l'interface",1,1],
                        [2,"type d'élément",1,1],
                        [3,"éléments techniques",1,1],
                        [4,"choisissez le type d'élément",1,1],
                        [5,"langue",1,1],
                        [6,"Choisissez le pays pour l'interface",1,1],
                        [7,"pays",1,1]
                    ];

    $queryAdminTranslation = 'INSERT INTO
        '.$prefix.'admin_translation
        (admin_translation_key,admin_translation_word,admin_translation_section,admin_translation_country_langage)
        SELECT :admin_translation_key,:admin_translation_word,:admin_translation_section,:admin_translation_country_langage';

    $insertAdminTranslation = self::getDbInstance()->prepare($queryAdminTranslation);

    foreach($arrayAdminTranslation as $foreachAdminTranslation)
    {
        $insertAdminTranslation->bindParam(':admin_translation_key',$foreachAdminTranslation[0],PDO::PARAM_INT);
        $insertAdminTranslation->bindParam(':admin_translation_word',$foreachAdminTranslation[1],PDO::PARAM_STR);
        $insertAdminTranslation->bindParam(':admin_translation_section',$foreachAdminTranslation[2],PDO::PARAM_INT);
        $insertAdminTranslation->bindParam(':admin_translation_country_langage',$foreachAdminTranslation[3],PDO::PARAM_INT);
        //$insertAdminTranslation->execute();
    }

    unset($arrayAdminTranslation);
    unset($queryAdminTranslation);
    unset($insertAdminTranslation);
    
    unset($lastPluginsId);
    //si page uniquement include pages
    
    //si blog uniquement include blog
    
    //si page prio + blog include page+blog
    
    //si blog prio + site include blog+page