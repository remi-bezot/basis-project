<?php
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sous_action']))?htmlspecialchars($_POST['sous_action']):'';

$retour = NULL;

switch($action) //1er switch
{
    case "gestion_partie_site":

        echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_p1" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Gérer les pages" />
        </form>
        <form method="post" action="" name="formulaire_configuration_partie_site" class="formulaire_configuration_partie_site">
        <input type="hidden" name="action" value="configuration_partie_site" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="submit" name="configuration_partie_site" value="Configurer la partie site" />
        </form>';

    break;

    case"gestion_pages_p1":

        echo'<p>Gestion des pages :</p>';
        echo'<p>Veuillez sélectionner la langue et le pays des pages à afficher</p>';

        echo'<p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>';
        include'./plugins/multi_lingues/prive/php/formulaire_langues.php';
        echo'<input type="submit" name="gestion_blog" value="Suivant" />
        </form></p>';

    break;

    case"gestion_pages_p2":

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

        echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$langue_pays_abrege.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages_creation" value="Créer une page" />
        </form>';
        echo'<div class="affichage_menu_pages"></div><div class="affichage_message_pages"></div>';

    break;

    case"gestion_pages_modification":

        $pages=new PagesAdmin;

        if(empty($_POST['gestion_pages_transmission']))
        {
            if(!empty($_POST['pagesId']))
            {
                $pagesId = $_POST['pagesId'];
                $pages->setPagesId($pagesId);
            }
            if(!empty($_POST['donnees_structure_id']))
            {
                $donneesStructureId = $_POST['donnees_structure_id'];
                $pages->setDonneesStructureId($donneesStructureId);
            }
            if(!empty($_POST['langue_pays_abrege']))
            {
                $langue_pays_abrege = $_POST['langue_pays_abrege'];
                $pages->setLanguePaysAbrege($langue_pays_abrege);
            }

            $pages->setPluginId($plugin_id);
            $pages->setAction($action);
            
            if(!empty($sousAction))
            {
                $pages->setSousAction($sousAction);
                $pages->setPost($_POST);
            }
            $pages->setRacine($racine);
            echo $pages->formulairePagesAdminAlimentationModification();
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
            $pagesAdminFormControl=new PagesAdminFormControl;
            $pagesAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $pagesAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $pagesAdminFormControl->setMetaUrl($_POST['url']);
            $pagesAdminFormControl->setPagesId($_POST['pages_id']);
            $pagesAdminFormControl->setOldUrl($_POST['ancienne_url']);

            if($pagesAdminFormControl->errorsValidation()==true)
            {
                $pagesManagerAdminUpdate=new PagesManagerAdmin;
                $pagesManagerAdminUpdate->setDonneesStructureId($_POST['donnees_structure_id']);
                $pagesManagerAdminUpdate->setPagesId($_POST['pages_id']);
                $pagesManagerAdminUpdate->setFichiers($_POST['fichiers']);
                $pagesManagerAdminUpdate->setUrl($_POST['url']);
                $pagesManagerAdminUpdate->setMetaTitle($_POST['metaTitle']);
                $pagesManagerAdminUpdate->setMetaDescription($_POST['metaDescription']);
                $pagesManagerAdminUpdate->setTitrePage($_POST['titre_page']);
                $pagesManagerAdminUpdate->setMessage($_POST['message']);
                $pagesManagerAdminUpdate->setEtatIndexation($_POST['etat_indexation']);
                $pagesManagerAdminUpdate->setEtatPublication($_POST['etat_publication']);

                if($_POST['url']==$_POST['ancienne_url'])
                {
                    //url identique
                    $pagesManagerAdminUpdate->pagesUpdateSimple();
                }
                else
                {
                    //url modifiée
                    $pagesManagerAdminUpdate->setOldUrl($_POST['ancienne_url']);
                    $pagesManagerAdminUpdate->pagesUpdateUrl();
                }
                
                
                
                //$blogManagerAdminUpdate->blogModification();
    
                echo 'modification effectuée avec succès';

                echo'<p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Modifier avec les mêmes informations" />
                </form></p>';
            }
            else
            {
                $pagesAdminFormControl->showErrors();
                echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_modification" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_pages_retour" class="valeur_action"/>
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
                <input type="submit" name="gestion_pages" value="Retour" />
                </form>';
            }
            
        }

    break;

    case"gestion_pages_creation":

        $pages=new PagesAdmin;

        if(empty($_POST['gestion_pages_transmission']))
        {
            $langue_pays_abrege = $_POST['langue_pays_abrege'];
            $pages->setLanguePaysAbrege($langue_pays_abrege);
            $pages->setPluginId($plugin_id);
            $pages->setAction($action);

            if(!empty($sousAction))
            {
                $pages->setSousAction($sousAction);
                $pages->setPost($_POST);
            }
            $pages->setRacine($racine);
            echo $pages->formulairePagesAdminAlimentationAjout();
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
            $pagesAdminFormControl=new PagesAdminFormControl;
            $pagesAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $pagesAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $pagesAdminFormControl->setMetaUrl($_POST['url']);

            if($pagesAdminFormControl->errorsValidation()===true)
            {
                $pagesManagerAdminAjout=new PagesManagerAdmin;
                //$blogManagerAdminUpdate->setDonneesStructureId($_POST['donnees_structure_id']);
                //$blogManagerAdminUpdate->setBlogMessagesId($_POST['blog_messages_id']);
                $pagesManagerAdminAjout->setFichiers($_POST['fichiers']);
                $pagesManagerAdminAjout->setUrl($_POST['url']);
                $pagesManagerAdminAjout->setMetaTitle($_POST['metaTitle']);
                $pagesManagerAdminAjout->setMetaDescription($_POST['metaDescription']);
                $pagesManagerAdminAjout->setTitrePage($_POST['titre_page']);
                $pagesManagerAdminAjout->setMessage($_POST['message']);
                $pagesManagerAdminAjout->setEtatIndexation($_POST['etat_indexation']);
                $pagesManagerAdminAjout->setEtatPublication($_POST['etat_indexation']);
                $pagesManagerAdminAjout->setPaysLanguesAbrege($_POST['langue_pays_abrege']);
                //$blogManagerAdminUpdate->setMetaTitle($_POST['titre_meta']);
                //$blogManagerAdminUpdate->setMetaDescription($_POST['meta_description']);            
         
                $pagesManagerAdminAjout->pagesAjout();
    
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
                $pagesAdminFormControlView=new PagesAdminFormControlView;
                $pagesAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $pagesAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $pagesAdminFormControlView->setMetaUrl($_POST['url']);
                $pagesAdminFormControlView->showErrors();
                echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_creation" class="valeur_action"/>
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
                <input type="submit" name="gestion_pages" value="Retour" />
                </form>';
            }
            
        }

    break;

    case"gestion_pages_suppression":
        
        echo'<p>Confirmez-vous la suppression de la page ?</p>
        <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_suppression_confirmation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$_POST['plugin_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_id" value="'.$_POST['langue_pays_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_groupe" value="'.$_POST['donnees_structure_groupe'].'" class="valeur_action"/>
        <input type="hidden" name="url" value="'.$_POST['donnees_structure_url'].'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Oui" />
        </form>
        <form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$_POST['plugin_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_id" value="'.$_POST['langue_pays_id'].'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Non" />
        </form></p>';
        

    break;

    case"gestion_pages_suppression_confirmation":
        $pagesAdminFormControl=new PagesAdminFormControl;
        $pagesAdminFormControl->setGroup($_POST['donnees_structure_groupe']);
        $pagesAdminFormControl->setLanguesPaysId($_POST['langue_pays_id']);
            
        if($pagesAdminFormControl->verificationDeleteTrue()===true)
        {
            $pagesManagerAdmin=new PagesManagerAdmin;
            $pagesManagerAdmin->setUrl($_POST['url']);
            $pagesManagerAdmin->deletePages();
            echo'Suppression réalisée avec succès';
            
        }
        else
        {
            $pagesAdminFormControlView=new PagesAdminFormControlView();
            $pagesAdminFormControlView->setGroup($_POST['donnees_structure_groupe']);
            $pagesAdminFormControlView->setLanguesPaysId($_POST['langue_pays_id']);
            $pagesAdminFormControlView->showErrorsDelete();
        }
        
    break;
    
    case"gestion_pages_desactivation":
        
        $pagesAdminFormControl=new PagesAdminFormControl;
        $pagesAdminFormControl->setGroup($_POST['donnees_structure_groupe']);
        $pagesAdminFormControl->setLanguesPaysId($_POST['langue_pays_id']);
            
        if($pagesAdminFormControl->verificationDesactivateTrue()===true)
        {
            $pagesManagerAdmin=new PagesManagerAdmin;
            $pagesManagerAdmin->setUrl($_POST['donnees_structure_url']);
            $pagesManagerAdmin->desactivatePages();
            echo'Désactivation réalisée avec succès';
        }
        else
        {
            $pagesAdminFormControlView=new PagesAdminFormControlView();
            $pagesAdminFormControlView->setGroup($_POST['donnees_structure_groupe']);
            $pagesAdminFormControlView->setLanguesPaysId($_POST['langue_pays_id']);
            $pagesAdminFormControlView->showErrorsDesactivate();
        }
        
    break;

    case"gestion_pages_traduction":

        
        $pagesId = $_POST['pagesId'];

        if(!empty($sousAction) && $sousAction == 'gestion_pages_traduction2')
        {
            //affichage données version origine
            // formulaire pour traduire
            $pages=new PagesAdmin;

            
            $langue_pays_abrege = ''.$_POST['languesTraduction'].'-'.$_POST['paysTraduction'].'';
            $pages->setLanguePaysAbrege($langue_pays_abrege);
            $pages->setPluginId($plugin_id);
            $pages->setAction($action);
            $pages->setSousAction($sousAction);
            $pages->setPagesId($pagesId);
            $pages->setRacine($racine);
            if(!empty($_POST['gestion_pages_retour']))
            {
                $pages->setPost($_POST);
            }
            echo $pages->formulairePagesAdminAlimentationTraduction();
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
        elseif(!empty($sousAction) && $sousAction == 'gestion_pages_traduction3')
        {
           //traitement
            $pagesAdminFormControl=new PagesAdminFormControl;
            $pagesAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $pagesAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $pagesAdminFormControl->setMetaUrl($_POST['url']);

            if($pagesAdminFormControl->errorsValidation()===true)
            {
                $pagesManagerAdmin=new PagesManagerAdmin;

                $pagesManagerAdmin->setFichiers($_POST['files']);
                $pagesManagerAdmin->setUrl($_POST['url']);
                $pagesManagerAdmin->setMetaTitle($_POST['metaTitle']);
                $pagesManagerAdmin->setMetaDescription($_POST['metaDescription']);
                $pagesManagerAdmin->setTitrePage($_POST['pageTitle']);
                $pagesManagerAdmin->setMessage($_POST['message']);
                $pagesManagerAdmin->setEtatIndexation($_POST['indexationState']);
                $pagesManagerAdmin->setEtatPublication($_POST['publicationState']);
                $pagesManagerAdmin->setPaysLanguesAbrege($_POST['langue_pays_abrege']);
         
                $pagesManagerAdmin->traductionPages();
    
                echo 'Traduction effectuée avec succès';

                echo'<p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="'.$pagesId.'" class="valeur_action"/>
                <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Traduire la même page" />
                </form></p>';
            }
            else
            {
                $pagesAdminFormControlView=new PagesAdminFormControlView;
                $pagesAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $pagesAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $pagesAdminFormControlView->setMetaUrl($_POST['url']);
                $pagesAdminFormControlView->showErrors();

                echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_pages_traduction2" class="valeur_action"/>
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
                <input type="hidden" name="pagesId" value="'.$pagesId.'" class="valeur_action"/>
                <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>
                <input type="submit" name="gestion_pages_retour" value="Retour" />
                </form>';
            }
        }
        else
        {
            $group = $_POST['group'];
            //choix langue et pays de traduction
            echo'<p>Traduction :</p>';
            echo'<p>Veuillez sélectionner la langue et le pays des articles à traduire</p>';

            echo'<p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
            <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
            <input type="hidden" name="sous_action" value="gestion_pages_traduction2" class="valeur_action"/>
            <input type="hidden" name="plugin_id" value="'.$plugin_id.'" class="valeur_action"/>
            <input type="hidden" name="pagesId" value="'.$pagesId.'" class="valeur_action"/>
            <input type="hidden" name="langue_pays_abrege" value="'.$langue_pays_abrege.'" class="valeur_action"/>
            <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>';
            include'./plugins/multi_lingues/prive/php/formulaire_langues_traduction.php';
            echo'<input type="submit" name="gestion_pages" value="Suivant" />
            </form></p>';
        }
        
    break;
}