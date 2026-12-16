<?php
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$subAction =(isset($_POST['sous_action']))?htmlspecialchars($_POST['sous_action']):'';

use \Plugins\blog\privates\src\model\classes\Blog ;
use \Plugins\blog\privates\src\model\classes\BlogAdminFormControl ;
use \Plugins\blog\privates\views\BlogAdminFormControlView ;
use \Plugins\blog\privates\src\modelManager\classes\BlogManager ;
use \Plugins\multiLanguage\hybrid\src\model\classes\CountryLanguage ;
use \Core\hybrid\src\model\classes\FormatagePost ;

$formatagePost = new FormatagePost;

switch($action)
{
    case "gestion_partie_blog":

        echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_p1" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog" value="Gérer le blog" />
        </form>
        <form method="post" action="" name="formulaire_gestion_commentaires" class="formulaire_gestion_commentaires">
        <input type="hidden" name="action" value="gestion_commentaires" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Gérer les commentaires" />
        </form>
        <form method="post" action="" name="formulaire_configuration_partie_blog" class="formulaire_configuration_partie_blog">
        <input type="hidden" name="action" value="configuration_partie_blog" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Configurer la partie blog" />
        </form>';

    break;

    case"gestion_blog_p1":

        $scriptjs =
            [
                ["3","plugins/multiLanguage/privates/src/js/menuCountriesLanguagesTranslation.php","3"]
            ];
        echo'<p>Gestion du blog :</p>
        <p>Veuillez sélectionner la langue et le pays des articles à afficher</p>
        <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>';
        include $_SERVER['DOCUMENT_ROOT'].'/plugins/multiLanguage/privates/src/php/formulaire_langues.php';
        echo'<input type="submit" name="gestion_blog" value="Suivant" />
        </form></p>';

    break;

    case"gestion_blog_p2":

        $scriptjs =
            [
                ["3","plugins/blog/privates/src/js/js_blog.php","2"]
            ];

        $langageCountrySelected = new CountryLanguage;
        $langageCountrySelected->setPost($_POST);
        $countryLanguageAbbreviated = $langageCountrySelected->CountryLanguageSelected();

        echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
        <input type="hidden" name="action" value="gestion_blog_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="'.$countryLanguageAbbreviated.'" class="valeur_action"/>
        <input type="submit" name="gestion_blog_creation" value="Créer un article" />
        </form>
        <div class="affichage_menu_blog"></div><div class="affichage_message_blog"></div>';

    break;

    case"gestion_blog_modification":

        $blog=new Blog;

        if(empty($_POST['gestion_blog_transmission']))
        {
            if(!empty($_POST['blog_messages_id']))
            {
                $blogId = $_POST['blog_messages_id'];
                $blog->setBlogId($blogId);
            }
            if(!empty($_POST['donnees_structure_id']))
            {
                $dataStructureId = $_POST['donnees_structure_id'];
                $blog->setDonneesStructureId($dataStructureId);
            }
            if(!empty($_POST['langue_pays_abrege']))
            {
                $countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
                $blog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            }

            $blog->setPluginId($pluginId);
            $blog->setAction($action);

            if(!empty($subAction))
            {
                $blog->setSousAction($subAction);
                $blog->setPost($_POST);
            }
            $blog->setRoot($root);
            echo $blog->formulaireBlogAdminAlimentationModification();
            echo'<script>
                    var textarea = document.getElementById(\'message\');
                    sceditor.create(textarea, {
                        format: \'bbcode\',
                        style: \'plugins/sceditor_v3.1.1/hybrid/development/themes/default.css\',
                        locale: \'fr-FR\',
                        toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
                    });
            </script>';
        }
        else
        {
            $blogAdminFormControl=new BlogAdminFormControl;
            $blogAdminFormControl->setMetaTitle($formatagePost->postEmpty($_POST['metaTitle']));
            $blogAdminFormControl->setMetaDescription($formatagePost->postEmpty($_POST['metaDescription']));
            $blogAdminFormControl->setMetaUrl($formatagePost->postEmpty($_POST['url']));
            $blogAdminFormControl->setBlogMessagesId($formatagePost->postEmpty($_POST['blog_messages_id']));
            if($_POST['url']!=$_POST['ancienne_url'])
            {
                $blogAdminFormControl->setOldUrl($formatagePost->postEmpty($_POST['ancienne_url']));
            }
            $blogAdminFormControl->setPageTitle($_POST['titre_page']);
            $blogAdminFormControl->setPageMessage($_POST['message']);
            $blogAdminFormControl->setIndexationStatus($formatagePost->postEmpty($_POST['indexationStatus']));
            $blogAdminFormControl->setPublicationStatus($formatagePost->postEmpty($_POST['indexationStatus']));

            if($blogAdminFormControl->noErrorsValidationUpdate()==true)
            {
                $blogManagerAdminUpdate=new BlogManager;
                $blogManagerAdminUpdate->setDonneesStructureId($formatagePost->postEmpty($_POST['donnees_structure_id']));
                $blogManagerAdminUpdate->setBlogMessagesId($formatagePost->postEmpty($_POST['blog_messages_id']));
                $blogManagerAdminUpdate->setFichiers($formatagePost->postEmpty($_POST['files']));
                $blogManagerAdminUpdate->setMetaUrl($formatagePost->postEmpty($_POST['url']));
                $blogManagerAdminUpdate->setMetaTitle($formatagePost->postEmpty($_POST['metaTitle']));
                $blogManagerAdminUpdate->setMetaDescription($formatagePost->postEmpty($_POST['metaDescription']));
                $blogManagerAdminUpdate->setPageTitle($formatagePost->postEmpty($_POST['pageTitle']));
                $blogManagerAdminUpdate->setMessage($formatagePost->postEmpty($_POST['message']));
                $blogManagerAdminUpdate->setIndexationStatus($formatagePost->postEmpty($_POST['indexationStatus']));
                $blogManagerAdminUpdate->setPublicationStatus($formatagePost->postEmpty($_POST['publicationStatus']));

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

                echo 'modification effectuée avec succès
                <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour aux articles" />
                </form></p>';
            }
            else
            {
                $blogAdminFormControlViews = new BlogAdminFormControlView;
                $blogAdminFormControlViews->setMetaTitle($_POST['metaTitle']);
                $blogAdminFormControlViews->setMetaDescription($_POST['metaDescription']);
                $blogAdminFormControlViews->setMetaUrl($_POST['url']);
                $blogAdminFormControlViews->setPageTitle($_POST['pageTitle']);
                $blogAdminFormControlViews->setPageMessage($_POST['message']);
                $blogAdminFormControlViews->setIndexationStatus($_POST['indexationStatus']);
                $blogAdminFormControlViews->setPublicationStatus($_POST['publicationStatus']);
                //$blogAdminFormControlViews->setBlogMessagesId($_POST['blog_messages_id']);
                $blogAdminFormControlViews->setOldUrl($_POST['ancienne_url']);
                $blogAdminFormControlViews->showErrorsUpdate();
                echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_modification" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_retour" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="files" value="'.$_POST['files'].'" class="valeur_action"/>
                <input type="hidden" name="url" value="'.$_POST['url'].'" class="valeur_action"/>
                <input type="hidden" name="titre_meta" value="'.$_POST['metaTitle'].'" class="valeur_action"/>
                <input type="hidden" name="meta_description" value="'.$_POST['metaDescription'].'" class="valeur_action"/>
                <input type="hidden" name="pageTitle" value="'.$_POST['pageTitle'].'" class="valeur_action"/>
                <input type="hidden" name="message" value="'.$_POST['message'].'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_id" value="'.$_POST['donnees_structure_id'].'" class="valeur_action"/>
                <input type="hidden" name="blog_messages_id" value="'.$_POST['blog_messages_id'].'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="hidden" name="ancienne_url" value="'.$_POST['ancienne_url'].'" class="valeur_action"/>
                <input type="hidden" name="indexationStatus" value="'.$_POST['indexationStatus'].'" class="valeur_action"/>
                <input type="hidden" name="publicationStatus" value="'.$_POST['publicationStatus'].'" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_home" value="'.$_POST['donnees_structure_home'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour" />
                </form>';
            }
        }
    break;

    case"gestion_blog_creation":

        $blog=new Blog;

        if(empty($_POST['gestion_blog_transmission']))
        {
            $countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
            $blog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            $blog->setPluginId($pluginId);
            $blog->setAction($action);

            if(!empty($subAction))
            {
                $blog->setSousAction($subAction);
                $blog->setPost($_POST);
            }
            $blog->setRoot($root);
            echo $blog->formulaireBlogAdminAlimentationAjout();
            echo'<script>
            var textarea = document.getElementById(\'message\');
            sceditor.create(textarea, {
            format: \'bbcode\',
            style: \'plugins/sceditor_v3.1.1/hybrid/development/themes/default.css\',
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
            $blogAdminFormControl->setPageTitle($_POST['pageTitle']);
            $blogAdminFormControl->setPageMessage($_POST['message']);
            $blogAdminFormControl->setIndexationStatus($_POST['indexationStatus']);
            $blogAdminFormControl->setPublicationStatus($_POST['publicationStatus']);

            if($blogAdminFormControl->noErrorsValidationNew()===true)
            {
                $blogManagerAdminAjout=new BlogManagerAdmin;
                $blogManagerAdminAjout->setFiles($_POST['files']);
                $blogManagerAdminAjout->setCurrentUrl($_POST['url']);
                $blogManagerAdminAjout->setMetaTitle($_POST['metaTitle']);
                $blogManagerAdminAjout->setMetaDescription($_POST['metaDescription']);
                $blogManagerAdminAjout->setPageTitle($_POST['pageTitle']);
                $blogManagerAdminAjout->setMessage($_POST['message']);
                $blogManagerAdminAjout->setIndexationStatus($_POST['indexationStatus']);
                $blogManagerAdminAjout->setPublicationStatus($_POST['publicationStatus']);
                $blogManagerAdminAjout->setCountryLanguageAbbreviated($_POST['langue_pays_abrege']);      
                $blogManagerAdminAjout->addArticles();
    
                echo 'Ajout effectué avec succès
                <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour aux articles" />
                </form></p>';
            }
            else
            {
                $blogAdminFormControlView=new BlogAdminFormControlView;
                $blogAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $blogAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $blogAdminFormControlView->setMetaUrl($_POST['url']);
                $blogAdminFormControlView->setPageTitle($_POST['pageTitle']);
                $blogAdminFormControlView->setPageMessage($_POST['message']);
                $blogAdminFormControlView->setIndexationStatus($_POST['indexationStatus']);
                $blogAdminFormControlView->setPublicationStatus($_POST['publicationStatus']);
                $blogAdminFormControlView->showErrorsNew();
                echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_creation" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_retour" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="files" value="'.$_POST['files'].'" class="valeur_action"/>
                <input type="hidden" name="url" value="'.$_POST['url'].'" class="valeur_action"/>
                <input type="hidden" name="titre_meta" value="'.$_POST['metaTitle'].'" class="valeur_action"/>
                <input type="hidden" name="meta_description" value="'.$_POST['metaDescription'].'" class="valeur_action"/>
                <input type="hidden" name="pageTitle" value="'.$_POST['pageTitle'].'" class="valeur_action"/>
                <input type="hidden" name="message" value="'.$_POST['message'].'" class="valeur_action"/>
                <input type="hidden" name="indexationStatus" value="'.$_POST['indexationStatus'].'" class="valeur_action"/>
                <input type="hidden" name="publicationStatus" value="'.$_POST['publicationStatus'].'" class="valeur_action"/>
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
            $blogManagerAdmin=new BlogManager;
            $blogManagerAdmin->setMetaUrl($_POST['url']);
            $blogManagerAdmin->deleteArticle();
            echo'Suppression réalisée avec succès
            <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour aux articles" />
                </form></p>';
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
            $blogManagerAdmin=new BlogManager;
            $blogManagerAdmin->setMetaUrl($_POST['donnees_structure_url']);
            $blogManagerAdmin->desactivateArticle();
            echo'Désactivation réalisée avec succès
            <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="'.$_POST['langue_pays_abrege'].'" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour aux articles" />
                </form></p>';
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
        
        $blogMessagesId = $_POST['blog_messages_id'];

        if(!empty($subAction) && $subAction == 'gestion_blog_traduction2')
        {
            //affichage données version origine
            // formulaire pour traduire
            $blog=new Blog;

            if(!empty($_POST['gestion_blog_retour']))
            {
                $countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
                $blog->setPost($_POST);
            }
            else
            {
                $countryLanguageAbbreviated = ''.$_POST['languagesTranslationForm'].'-'.$_POST['countriesTranslationForm'].'';
            }
            $blog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            $blog->setPluginId($pluginId);
            $blog->setAction($action);
            $blog->setSousAction($subAction);
            $blog->setblogId($blogMessagesId);
            $blog->setRoot($root);
            echo $blog->formulaireBlogAdminAlimentationTraduction();
            echo'<script>
            var textarea = document.getElementById(\'message\');
            sceditor.create(textarea, {
            format: \'bbcode\',
            style: \'plugins/sceditor_v3.1.1/hybrid/development/themes/default.css\',
            locale: \'fr-FR\',
            toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
            });
            </script>';
        }
        elseif(!empty($subAction) && $subAction == 'gestion_blog_traduction3')
        {
           //traitement
            $blogAdminFormControl=new BlogAdminFormControl;
            $blogAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $blogAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $blogAdminFormControl->setMetaUrl($_POST['url']);
            $blogAdminFormControl->setPageTitle($_POST['pageTitle']);
            $blogAdminFormControl->setPageMessage($_POST['message']);
            $blogAdminFormControl->setIndexationStatus($_POST['indexationStatus']);
            $blogAdminFormControl->setPublicationStatus($_POST['publicationStatus']);

            if($blogAdminFormControl->noErrorsValidationNew()===true)
            {
                $blogManagerAdmin=new BlogManager;

                $blogManagerAdmin->setFichiers($_POST['files']);
                $blogManagerAdmin->setMetaUrl($_POST['url']);
                $blogManagerAdmin->setMetaTitle($_POST['metaTitle']);
                $blogManagerAdmin->setMetaDescription($_POST['metaDescription']);
                $blogManagerAdmin->setPageTitle($_POST['pageTitle']);
                $blogManagerAdmin->setMessage($_POST['message']);
                $blogManagerAdmin->setIndexationStatus($_POST['indexationStatus']);
                $blogManagerAdmin->setPublicationStatus($_POST['publicationStatus']);
                $blogManagerAdmin->setCountryLanguageAbbreviated($_POST['langue_pays_abrege']);
                $blogManagerAdmin->traductionArticle();

                echo 'Traduction effectuée avec succès
                <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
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
                $blogAdminFormControlView->setPageTitle($_POST['pageTitle']);
                $blogAdminFormControlView->setPageMessage($_POST['message']);
                $blogAdminFormControlView->setIndexationStatus($_POST['indexationStatus']);
                $blogAdminFormControlView->setPublicationStatus($_POST['publicationStatus']);
                $blogAdminFormControlView->showErrorsNew();

                echo'<form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_traduction2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
                <input type="hidden" name="files" value="'.$_POST['files'].'" class="valeur_action"/>
                <input type="hidden" name="url" value="'.$_POST['url'].'" class="valeur_action"/>
                <input type="hidden" name="metaTitle" value="'.$_POST['metaTitle'].'" class="valeur_action"/>
                <input type="hidden" name="metaDescription" value="'.$_POST['metaDescription'].'" class="valeur_action"/>
                <input type="hidden" name="pageTitle" value="'.$_POST['pageTitle'].'" class="valeur_action"/>
                <input type="hidden" name="message" value="'.$_POST['message'].'" class="valeur_action"/>
                <input type="hidden" name="indexationStatus" value="'.$_POST['indexationStatus'].'" class="valeur_action"/>
                <input type="hidden" name="publicationStatus" value="'.$_POST['publicationStatus'].'" class="valeur_action"/>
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
            $scriptjs =
                [
                    ["3","plugins/multiLanguage/privates/src/js/menuCountriesLanguagesTranslation.php","3"]
                ];

            echo'<p>Traduction :</p>
            <p>Veuillez sélectionner la langue et le pays des articles à traduire</p>
            <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
            <input type="hidden" name="action" value="gestion_blog_traduction" class="valeur_action"/>
            <input type="hidden" name="sous_action" value="gestion_blog_traduction2" class="valeur_action"/>
            <input type="hidden" name="plugin_id" value="'.$pluginId.'" class="valeur_action"/>
            <input type="hidden" name="blog_messages_id" value="'.$blogMessagesId.'" class="valeur_action"/>
            <input type="hidden" name="langue_pays_abrege" value="'.$countryLanguageAbbreviated.'" class="valeur_action"/>
            <input type="hidden" name="group" value="'.$_POST['group'].'" class="valeur_action"/>';
            include $_SERVER['DOCUMENT_ROOT'].'/plugins/multiLanguage/privates/src/php/formulaire_langues_traduction.php';
            echo'<input type="submit" name="gestion_blog" value="Suivant" />
            </form></p>';
        }

    break;

    case"gestion_commentaires":
        
        $scriptjs =
                [
                    ["3","plugins/blog/privates/src/js/commentsManagement.php","2"]
                ];
        echo'<div class="comments"></div>';
        
    break;

    case"configuration_partie_blog":

        $admin_blog_configuration = $db->prepare('SELECT blog_configuration_mot_cle,blog_configuration_valeur
        FROM blog_configuration');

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