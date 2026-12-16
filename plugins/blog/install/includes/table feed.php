<?php
    $arrayPlugins =
                    [
                        ["partie_blog","plugins/structure_base/plugins/partie_blog",0]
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
                        [1,"blog","Partie blog"]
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

    $arrayBlogSetup =
                    [
                        ["comments_activated",1],
                        ["number_comments",10],
                        ["form_comments_activated",1]
                    ];
    
    $queryBlogSetup = 'INSERT INTO
        '.$prefix.'blog_setup
        (blog_setup_key_word,blog_setup_value)
        SELECT :blog_setup_key_word,:blog_setup_value';
    
    $insertBlogSetup = self::getDbInstance()->prepare($queryBlogSetup);

    foreach($arrayBlogSetup as $foreachBlogSetup)
    {
        $insertBlogSetup->bindParam(':blog_setup_key_word',$foreachBlogSetup[0],PDO::PARAM_STR);
        $insertBlogSetup->bindParam(':blog_setup_value',$foreachBlogSetup[1],PDO::PARAM_INT);
        //$insertBlogSetup->execute();
    }

    unset($arrayBlogSetup);
    unset($queryBlogSetup);
    unset($insertBlogSetup);

    $arrayBlogStaticTranslation =
                    [
                        [1,"Vos coordonnées",1,1],
                        [2,"Prénom",1,1],
                        [3,"Nom",1,1],
                        [4,"E-mail 1",1,1],
                        [5,"E-mail 2",1,1],
                        [6,"Objet",1,1],
                        [7,"Message",1,1],
                        [8,"Valider",2,1],
                        [9,"max 50 caractères",1,1],
                        [10,"max 100 caractères",1,1],
                        [11,"max 1000 caractères",1,1],
                        [12,"max 10 caractères",1,1],
                        [13,"Champs à laisser vide",1,1],
                        [14,"Champs obligatoire",1,1],
                        [15,"Champs facultatif",1,1],
                        [16,"Vous n'avez pas rempli les champs de la manière requise.",2,1],
                        [17,"Message bien envoyé merci.",2,1],
                        [18,"Créé le",4,1],
                        [19,"catégorie",4,1],
                        [20,"Mise à jour",4,1],
                        [21,"choisissez le type d'élément",4,1],
                        [22,"type d'élément",4,1],
                        [23,"Commentaire envoyé correctement",2,1],
                        [24,"Une erreur s'est produite, vérifiez les champs obligatoires",2,1],
                        [25,"souhaitez-vous activer les commentaires?",2,1]
                    ];
    
    $queryBlogStaticTranslation = 'INSERT INTO
        '.$prefix.'blog_static_translation
        (blog_static_translation_key_word,blog_static_translation_translation,blog_static_translation_section,blog_static_translation_country_language)
        SELECT :blog_static_translation_key_word,:blog_static_translation_translation,:blog_static_translation_section,:blog_static_translation_country_language';
    
    $insertBlogStaticTranslation = self::getDbInstance()->prepare($queryBlogStaticTranslation);

    foreach($arrayBlogStaticTranslation as $foreachBlogStaticTranslation)
    {
        $insertBlogStaticTranslation->bindParam(':blog_static_translation_key_word',$foreachBlogStaticTranslation[0],PDO::PARAM_INT);
        $insertBlogStaticTranslation->bindParam(':blog_static_translation_translation',$foreachBlogStaticTranslation[1],PDO::PARAM_STR);
        $insertBlogStaticTranslation->bindParam(':blog_static_translation_section',$foreachBlogStaticTranslation[1],PDO::PARAM_INT);
        $insertBlogStaticTranslation->bindParam(':blog_static_translation_country_language',$foreachBlogStaticTranslation[1],PDO::PARAM_INT);
        
        //$insertBBlogStaticTranslation->execute();
    }
    
    unset($arrayBlogStaticTranslation);
    unset($queryBlogStaticTranslation);
    unset($insertBlogStaticTranslation);
    
    unset($lastPluginsId);