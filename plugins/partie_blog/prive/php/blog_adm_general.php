<?php
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sous_action']))?htmlspecialchars($_POST['sous_action']):'';

$retour = NULL;

switch($action) //1er switch
{
    case "gestion_partie_blog":

        echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_p1" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog" value="Gérer le blog" />
        </form>
        <form method="post" action="" name="formulaire_gestion_commentaires" class="formulaire_gestion_commentaires">
        <input type="hidden" name="action" value="gestion_commentaires" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Gérer les commentaires" />
        </form>
        <form method="post" action="" name="formulaire_configuration_partie_blog" class="formulaire_configuration_partie_blog">
        <input type="hidden" name="action" value="configuration_partie_blog" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Configurer la partie blog" />
        </form>';

    break;

    case"gestion_blog_p1":

        echo'<p>Gestion du blog :</p>';
        echo'<p>Veuillez sélectionner la langue et le pays des articles à afficher</p>';

        echo'<p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>';
        include'./plugins/multi_lingues/prive/php/formulaire_langues.php';
        echo'<input type="submit" name="gestion_blog" value="Suivant" />
        </form></p>';

    break;

    case"gestion_blog_p2":

                //creer autoload pour ajouter chercher js ou php en fonction
        //sous decoupage, extension, url, plugin
/*   
$scriptjs = [
    ["7","3","plugins/partie_blog/prive/js/js_blog.php","2"],
    ["7","3","plugins/partie_blog/prive/js/js_blog2.php","2"]
];
*/      
        $scriptjs = [
                        ["7","3","plugins/partie_blog/prive/js/js_blog.php","2"]
                    ];

        if(!empty($_POST['langues_formulaires']) && !empty($_POST['pays_formulaires']))
        {
            if(!empty($_POST['langues_formulaires']))
            {
                $langue = $_POST['langues_formulaires'];
            }
            if(!empty($_POST['pays_formulaires']))
            {
                $pays = $_POST['pays_formulaires'];
            }
            $langue_pays_abrege = "$langue-$pays";
        }
        else
        {
            $langue_pays_abrege = $_POST['langue_pays_abrege'];
        }
        

        //$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
        echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$langue_pays_abrege.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog_creation" value="Créer un article" />
        </form>';
        echo'<div class="affichage_menu_blog"></div><div class="affichage_message_blog"></div>';
        /*
        $blog=new Blog;
        $blog->setLanguePaysAbrege($langue_pays_abrege);
        $blog->setPrecedent($precedent);
        $blog->setSuivant($suivant);
        //$blog->setCategorie($categorie);
        $blog->setEnd($fin);
        $blog->setPageActuelle($page_actuelle);
        $blog->setTraductionStatiqueBlog($traduction_statique_blog);
        $blog->paysSelectionneeTraduction();
        */

    break;

    case"gestion_blog_modification":

        $blog=new BlogAdmin;

        if(empty($_POST['gestion_blog_transmission']))
        {
            if(!empty($_POST['blog_messages_id']))
            {
                $blog_id = $_POST['blog_messages_id'];
                $blog->setBlogId($blog_id);
            }
            if(!empty($_POST['donnees_structure_id']))
            {
                $donneesStructureId = $_POST['donnees_structure_id'];
                $blog->setDonneesStructureId($donneesStructureId);
            }
            if(!empty($_POST['langue_pays_abrege']))
            {
                $langue_pays_abrege = $_POST['langue_pays_abrege'];
                $blog->setLanguePaysAbrege($langue_pays_abrege);
            }

            $blog->setPluginId($plugin_id);
            $blog->setAction($action);
            
            if(!empty($sousAction))
            {
                $blog->setSousAction($sousAction);
                $blog->setPost($_POST);
            }
            $blog->setRacine($racine);
            echo $blog->formulaireBlogAdminAlimentationModification();
            	        echo'<script>
var textarea = document.getElementById(\'message\');
sceditor.create(textarea, {
	format: \'bbcode\',
	style: \'plugins/sceditor_v3.1.1/mixte/development/themes/default.css\',
    locale: \'fr-FR\',
toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
});
</script>';
        }
        else
        {
            $blogAdminFormControl=new BlogAdminFormControl;
            $blogAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $blogAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $blogAdminFormControl->setMetaUrl($_POST['url']);
            $blogAdminFormControl->setBlogMessagesId($_POST['blog_messages_id']);
            $blogAdminFormControl->setOldUrl($_POST['ancienne_url']);

            if($blogAdminFormControl->errorsValidation()==true)
            {
                $blogManagerAdminUpdate=new BlogManagerAdmin;
                $blogManagerAdminUpdate->setDonneesStructureId($_POST['donnees_structure_id']);
                $blogManagerAdminUpdate->setBlogMessagesId($_POST['blog_messages_id']);
                $blogManagerAdminUpdate->setFichiers($_POST['fichiers']);
                $blogManagerAdminUpdate->setUrl($_POST['url']);
                $blogManagerAdminUpdate->setMetaTitle($_POST['metaTitle']);
                $blogManagerAdminUpdate->setMetaDescription($_POST['metaDescription']);
                $blogManagerAdminUpdate->setTitrePage($_POST['titre_page']);
                $blogManagerAdminUpdate->setMessage($_POST['message']);
                $blogManagerAdminUpdate->setEtatIndexation($_POST['etat_indexation']);

                if($_POST['url']==$_POST['ancienne_url'])
                {
                    //url identique
                    $blogManagerAdminUpdate->blogUpdateSimple();
                }
                else
                {
                    //url modifiée
                    $blogManagerAdminUpdate->setOldUrl($_POST['ancienne_url']);
                    $blogManagerAdminUpdate->blogUpdateUrl();
                }
                
                
                
                //$blogManagerAdminUpdate->blogModification();
    
                echo 'modification effectuée avec succès';

                echo'<p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Modifier avec les mêmes informations" />
                </form></p>';
            }
            else
            {
                $blogAdminFormControl->showErrors();
                echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_retour" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="fichiers" value="'.$_POST['fichiers'].'" class="valeur_action"/>
                <input type="hidden" name="url" value="'.$_POST['url'].'" class="valeur_action"/>
                <input type="hidden" name="titre_meta" value="'.$_POST['metaTitle'].'" class="valeur_action"/>
                <input type="hidden" name="meta_description" value="'.$_POST['metaDescription'].'" class="valeur_action"/>
                <input type="hidden" name="titre_page" value="'.$_POST['titre_page'].'" class="valeur_action"/>
                <input type="hidden" name="message" value="'.$_POST['message'].'" class="valeur_action"/>
                <input type="hidden" name="etat_indexation" value="'.$_POST['etat_indexation'].'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_id" value="'.$_POST['donnees_structure_id'].'" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$_POST['blog_messages_id'].'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="hidden" name="ancienne_url" value="'.$_POST['ancienne_url'].'" class="valeur_action"/>
                <input type="hidden" name="etat_indexation" value="'.$_POST['etat_indexation'].'" class="valeur_action"/>
                <input type="hidden" name="etat_publication" value="'.$_POST['etat_publication'].'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_home" value="'.$_POST['donnees_structure_home'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour" />
                </form>';
            }
            
        }

    break;

    case"gestion_blog_creation":

        $blog=new BlogAdmin;

        if(empty($_POST['gestion_blog_transmission']))
        {
            $langue_pays_abrege = $_POST['langue_pays_abrege'];
            $blog->setLanguePaysAbrege($langue_pays_abrege);
            $blog->setPluginId($plugin_id);
            $blog->setAction($action);

            if(!empty($sousAction))
            {
                $blog->setSousAction($sousAction);
                $blog->setPost($_POST);
            }
            $blog->setRacine($racine);
            echo $blog->formulaireBlogAdminAlimentationAjout();
            echo'<script>
            var textarea = document.getElementById(\'message\');
            sceditor.create(textarea, {
            format: \'bbcode\',
            style: \'plugins/sceditor_v3.1.1/mixte/development/themes/default.css\',
            locale: \'fr-FR\',
            toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
            });
            </script>';
        }
        else
        {
            $blogAdminFormControl=new BlogAdminFormControl;
            $blogAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $blogAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $blogAdminFormControl->setMetaUrl($_POST['url']);

            if($blogAdminFormControl->errorsValidation()===true)
            {
                $blogManagerAdminAjout=new BlogManagerAdmin;
                //$blogManagerAdminUpdate->setDonneesStructureId($_POST['donnees_structure_id']);
                //$blogManagerAdminUpdate->setBlogMessagesId($_POST['blog_messages_id']);
                $blogManagerAdminAjout->setFichiers($_POST['fichiers']);
                $blogManagerAdminAjout->setUrl($_POST['url']);
                $blogManagerAdminAjout->setMetaTitle($_POST['metaTitle']);
                $blogManagerAdminAjout->setMetaDescription($_POST['metaDescription']);
                $blogManagerAdminAjout->setTitrePage($_POST['titre_page']);
                $blogManagerAdminAjout->setMessage($_POST['message']);
                $blogManagerAdminAjout->setEtatIndexation($_POST['etat_indexation']);
                $blogManagerAdminAjout->setPaysLanguesAbrege($_POST['langue_pays_abrege']);
                //$blogManagerAdminUpdate->setMetaTitle($_POST['titre_meta']);
                //$blogManagerAdminUpdate->setMetaDescription($_POST['meta_description']);            
         
                $blogManagerAdminAjout->blogAjout();
    
                echo 'Ajout effectué avec succès';

                echo'<p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Ajout avec les mêmes informations" />
                </form></p>';
            }
            else
            {
                $blogAdminFormControlView=new BlogAdminFormControlView;
                $blogAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $blogAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $blogAdminFormControlView->setMetaUrl($_POST['url']);
                $blogAdminFormControlView->showErrors();
                echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_creation" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_retour" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="fichiers" value="'.$_POST['fichiers'].'" class="valeur_action"/>
                <input type="hidden" name="url" value="'.$_POST['url'].'" class="valeur_action"/>
                <input type="hidden" name="titre_meta" value="'.$_POST['metaTitle'].'" class="valeur_action"/>
                <input type="hidden" name="meta_description" value="'.$_POST['metaDescription'].'" class="valeur_action"/>
                <input type="hidden" name="titre_page" value="'.$_POST['titre_page'].'" class="valeur_action"/>
                <input type="hidden" name="message" value="'.$_POST['message'].'" class="valeur_action"/>
                <input type="hidden" name="etat_indexation" value="'.$_POST['etat_indexation'].'" class="valeur_action"/>
                <input type="hidden" name="etat_publication" value="'.$_POST['etat_publication'].'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour" />
                </form>';
            }
            
        }

    break;

    case"gestion_blog_suppression":
        
        echo'<p>Confirmez-vous la suppression de l\'article?</p>
        <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_suppression_confirmation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$_POST['plugin_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_id" value="'.$_POST['langue_pays_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_groupe" value="'.$_POST['donnees_structure_groupe'].'" class="valeur_action"/>
        <input type="hidden" name="url" value="'.$_POST['donnees_structure_url'].'" class="valeur_action"/>
        <input type="submit" name="gestion_blog" value="Oui" />
        </form>
        <form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$_POST['plugin_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_id" value="'.$_POST['langue_pays_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
        <input type="submit" name="gestion_blog" value="Non" />
        </form></p>';
        

    break;

    case"gestion_blog_suppression_confirmation":
        $blogAdminFormControl=new BlogAdminFormControl;
        $blogAdminFormControl->setGroup($_POST['donnees_structure_groupe']);
        $blogAdminFormControl->setLanguesPaysId($_POST['langue_pays_id']);
            
        if($blogAdminFormControl->verificationDeleteTrue()===true)
        {
            $blogManagerAdmin=new BlogManagerAdmin;
            $blogManagerAdmin->setUrl($_POST['url']);
            $blogManagerAdmin->deleteArticle();
            echo'Suppression réalisée avec succès';
            
        }
        else
        {
            $blogAdminFormControlView=new BlogAdminFormControlView();
            $blogAdminFormControlView->setGroup($_POST['donnees_structure_groupe']);
            $blogAdminFormControlView->setLanguesPaysId($_POST['langue_pays_id']);
            $blogAdminFormControlView->showErrorsDelete();
        }
        
    break;
    
    case"gestion_blog_desactivation":
        
        $blogAdminFormControl=new BlogAdminFormControl;
        $blogAdminFormControl->setGroup($_POST['donnees_structure_groupe']);
        $blogAdminFormControl->setLanguesPaysId($_POST['langue_pays_id']);
            
        if($blogAdminFormControl->verificationDesactivateTrue()===true)
        {
            $blogManagerAdmin=new BlogManagerAdmin;
            $blogManagerAdmin->setUrl($_POST['donnees_structure_url']);
            $blogManagerAdmin->desactivateArticle();
            echo'Désactivation réalisée avec succès';
        }
        else
        {
            $blogAdminFormControlView=new BlogAdminFormControlView();
            $blogAdminFormControlView->setGroup($_POST['donnees_structure_groupe']);
            $blogAdminFormControlView->setLanguesPaysId($_POST['langue_pays_id']);
            $blogAdminFormControlView->showErrorsDesactivate();
        }
        
    break;

    case"gestion_blog_traduction":

        
        $blog_messages_id = $_POST['blog_messages_id'];

        if(!empty($sousAction) && $sousAction == 'gestion_blog_traduction2')
        {
            //affichage données version origine
            // formulaire pour traduire
            $blog=new BlogAdmin;

            
            $langue_pays_abrege = ''.$_POST['languesTraduction'].'-'.$_POST['paysTraduction'].'';
            $blog->setLanguePaysAbrege($langue_pays_abrege);
            $blog->setPluginId($plugin_id);
            $blog->setAction($action);
            $blog->setSousAction($sousAction);
            $blog->setblogId($_POST['blog_messages_id']);
            $blog->setRacine($racine);
            if(!empty($_POST['gestion_blog_retour']))
            {
                $blog->setPost($_POST);
            }
            echo $blog->formulaireBlogAdminAlimentationTraduction();
            echo'<script>
            var textarea = document.getElementById(\'message\');
            sceditor.create(textarea, {
            format: \'bbcode\',
            style: \'plugins/sceditor_v3.1.1/mixte/development/themes/default.css\',
            locale: \'fr-FR\',
            toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
            });
            </script>';
        }
        elseif(!empty($sousAction) && $sousAction == 'gestion_blog_traduction3')
        {
           //traitement
            $blogAdminFormControl=new BlogAdminFormControl;
            $blogAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $blogAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $blogAdminFormControl->setMetaUrl($_POST['url']);

            if($blogAdminFormControl->errorsValidation()===true)
            {
                $blogManagerAdmin=new BlogManagerAdmin;

                $blogManagerAdmin->setFichiers($_POST['files']);
                $blogManagerAdmin->setUrl($_POST['url']);
                $blogManagerAdmin->setMetaTitle($_POST['metaTitle']);
                $blogManagerAdmin->setMetaDescription($_POST['metaDescription']);
                $blogManagerAdmin->setTitrePage($_POST['pageTitle']);
                $blogManagerAdmin->setMessage($_POST['message']);
                $blogManagerAdmin->setEtatIndexation($_POST['indexationState']);
                $blogManagerAdmin->setEtatPublication($_POST['publicationState']);
                $blogManagerAdmin->setPaysLanguesAbrege($_POST['langue_pays_abrege']);
         
                $blogManagerAdmin->traductionArticle();
    
                echo 'Traduction effectuée avec succès';

                echo'<p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$_POST['blog_messages_id'].'" class="valeur_action"/>
                <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Traduire le même article" />
                </form></p>';
            }
            else
            {
                $blogAdminFormControlView=new BlogAdminFormControlView;
                $blogAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $blogAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $blogAdminFormControlView->setMetaUrl($_POST['url']);
                $blogAdminFormControlView->showErrors();

                echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_traduction2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="files" value="'.$_POST['files'].'" class="valeur_action"/>
                <input type="hidden" name="url" value="'.$_POST['url'].'" class="valeur_action"/>
                <input type="hidden" name="metaTitle" value="'.$_POST['metaTitle'].'" class="valeur_action"/>
                <input type="hidden" name="metaDescription" value="'.$_POST['metaDescription'].'" class="valeur_action"/>
                <input type="hidden" name="pageTitle" value="'.$_POST['pageTitle'].'" class="valeur_action"/>
                <input type="hidden" name="message" value="'.$_POST['message'].'" class="valeur_action"/>
                <input type="hidden" name="indexationState" value="'.$_POST['indexationState'].'" class="valeur_action"/>
                <input type="hidden" name="publicationState" value="'.$_POST['publicationState'].'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$_POST['blog_messages_id'].'" class="valeur_action"/>
                <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog_retour" value="Retour" />
                </form>';
            }
        }
        else
        {
            $group = $_POST['group'];
            //choix langue et pays de traduction
            echo'<p>Traduction :</p>';
            echo'<p>Veuillez sélectionner la langue et le pays des articles à traduire</p>';

            echo'<p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
            <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
            <input type="hidden" name="sous_action" value="gestion_blog_traduction2" class="valeur_action"/>
            <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
            <input type="hidden" name="blog_messages_id" value="'.$blog_messages_id.'" class="valeur_action"/>
            <input type="hidden" name="langue_pays_abrege" value="'.$langue_pays_abrege.'" class="valeur_action"/>
            <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>';
            include'./plugins/multi_lingues/prive/php/formulaire_langues_traduction.php';
            echo'<input type="submit" name="gestion_blog" value="Suivant" />
            </form></p>';
        }
        
    break;

    case"gestion_commentaires":

    break;

    case"configuration_partie_blog":

        $pays_langues_etat = 1;

$admin_blog_configuration = $db->prepare('SELECT blog_configuration_mot_cle,blog_configuration_valeur
FROM blog_configuration
');

//$admin_pays_langues->bindValue(':pays_langues_etat', $pays_langues_etat, PDO::PARAM_INT);

$admin_blog_configuration->execute();


while($admin_blog_configuration_d = $admin_blog_configuration->fetch(PDO::FETCH_ASSOC))
{
$array[$admin_blog_configuration_d['blog_configuration_mot_cle']] = $admin_blog_configuration_d['blog_configuration_valeur'];
}

$admin_blog_configuration->closeCursor();
if(!empty($array))
{
tabtofile($array, "tableau_configuration_blog.txt");

unset($array);
}

    break;
}