<?php

use Plugins\website\model\modelSendDatasControllerclasses\Pages;
use Plugins\website\model\modelSendDatasController\classes\PagesAdminFormControl;
use \Plugins\website\views\classes\PagesAdminFormControlView;
use Plugins\website\model\modelManager\classes\PagesManagerAdmin;
use Core\model\modelSendDatasController\classes\FormatagePost;

$formatagePost = new FormatagePost;

$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';
$sousAction = (isset($_POST['sous_action'])) ? htmlspecialchars($_POST['sous_action']) : '';

$retour = NULL;

switch ($action) { //1er switch
    case "gestion_partie_site":

        echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_p1" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Gérer les pages" />
        </form>
        <form method="post" action="" name="formulaire_configuration_partie_site" class="formulaire_configuration_partie_site">
        <input type="hidden" name="action" value="configuration_partie_site" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
        <input type="submit" name="configuration_partie_site" value="Configurer la partie site" />
        </form>';

        break;

    case"gestion_pages_p1":

        $scriptjs = [
            ["7", "3", "plugins/multiLanguage/privates/src/js/menuCountriesLanguagesTranslation.php", "3"]
        ];
        echo'<p>Gestion des pages :</p>
        <p>Veuillez sélectionner la langue et le pays des pages à afficher</p>
        <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>';
        include $_SERVER['DOCUMENT_ROOT'] . '/plugins/multiLanguage/privates/src/php/formulaire_langues.php';
        echo'<input type="submit" name="pagesNext" value="Suivant" />
        </form></p>';

        break;

    case"gestion_pages_p2":

        $langageCountrySelected = new \Plugins\multiLanguage\model\modelSendDatasControllerclasses\classes\CountryLanguage();
        $langageCountrySelected->setPost($_POST);
        $countryLanguageAbbreviated = $langageSelected->countryLanguageAbbreviated();

        echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_creation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $countryLanguageAbbreviated . '" class="valeur_action"/>
        <input type="submit" name="gestion_pages_creation" value="Créer une page" />
        </form>';
        echo'<div class="affichage_menu_pages"></div><div class="affichage_message_pages"></div>';

        break;

    case"gestion_pages_modification":

        $pages = new Pages;

        if (empty($_POST['gestion_pages_transmission'])) {
            if (!empty($_POST['pagesId'])) {
                $pagesId = $_POST['pagesId'];
                $pages->setPagesId($pagesId);
            }
            if (!empty($_POST['donnees_structure_id'])) {
                $donneesStructureId = $_POST['donnees_structure_id'];
                $pages->setDonneesStructureId($donneesStructureId);
            }
            if (!empty($_POST['langue_pays_abrege'])) {
                $countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
                $pages->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            }

            $pages->setPluginId($pluginId);
            $pages->setAction($action);

            if (!empty($sousAction)) {
                $pages->setSousAction($sousAction);
                $pages->setPost($_POST);
            }
            $pages->setRoot($root);
            echo $pages->formulairePagesAdminAlimentationModification();
            echo'<script>
                var textarea = document.getElementById(\'message\');
                sceditor.create(textarea, {
                format: \'bbcode\',
                style: \'plugins/sceditor_v3.1.1/hybrid/development/themes/default.css\',
                locale: \'fr-FR\',
                    toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
                });
            </script>';
        } else {
            $pagesAdminFormControl = new PagesAdminFormControl;
            $pagesAdminFormControl->setMetaTitle($formatagePost->postEmpty($_POST['metaTitle']));
            $pagesAdminFormControl->setMetaDescription($formatagePost->postEmpty($_POST['metaDescription']));
            $pagesAdminFormControl->setMetaUrl($formatagePost->postEmpty($_POST['url']));
            $pagesAdminFormControl->setPagesId($formatagePost->postEmpty($_POST['pagesId']));
            $pagesAdminFormControl->setOldUrl($formatagePost->postEmpty($_POST['ancienne_url']));
            $pagesAdminFormControl->setPageTitle($_POST['titre_page']);
            $pagesAdminFormControl->setPageMessage($_POST['message']);
            $pagesAdminFormControl->setIndexationStatus($formatagePost->postEmpty($_POST['indexationStatus']));
            $pagesAdminFormControl->setPublicationStatus($formatagePost->postEmpty($_POST['indexationStatus']));

            if ($pagesAdminFormControl->noErrorsValidation() == true) {
                $pagesManagerAdminUpdate = new PagesManagerAdmin;
                $pagesManagerAdminUpdate->setDonneesStructureId($_POST['donnees_structure_id']);
                $pagesManagerAdminUpdate->setPagesId($_POST['pagesId']);
                $pagesManagerAdminUpdate->setFiles($_POST['fichiers']);
                $pagesManagerAdminUpdate->setUrl($_POST['url']);
                $pagesManagerAdminUpdate->setMetaTitle($_POST['metaTitle']);
                $pagesManagerAdminUpdate->setMetaDescription($_POST['metaDescription']);
                $pagesManagerAdminUpdate->setPageTitle($_POST['titre_page']);
                $pagesManagerAdminUpdate->setMessage($_POST['message']);
                $pagesManagerAdminUpdate->setIndexationStatus($_POST['indexationStatus']);
                $pagesManagerAdminUpdate->setPublicationStatus($_POST['publicationStatus']);

                if ($_POST['url'] == $_POST['ancienne_url']) {
                    //url identique
                    $pagesManagerAdminUpdate->pagesUpdateSimple();
                } else {
                    //url modifiée
                    $pagesManagerAdminUpdate->setOldUrl($_POST['ancienne_url']);
                    $pagesManagerAdminUpdate->pagesUpdateUrl();
                }

                echo 'modification effectuée avec succès
                <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Retour aux pages" />
                </form></p>';
            } else {
                $pagesAdminFormControlViews = new PagesAdminFormControlView;
                $pagesAdminFormControlViews->setMetaTitle($_POST['metaTitle']);
                $pagesAdminFormControlViews->setMetaDescription($_POST['metaDescription']);
                $pagesAdminFormControlViews->setMetaUrl($_POST['url']);
                $pagesAdminFormControlViews->setPageTitle($_POST['titre_page']);
                $pagesAdminFormControlViews->setPageMessage($_POST['message']);
                $pagesAdminFormControlViews->setIndexationStatus($_POST['indexationStatus']);
                $pagesAdminFormControlViews->setPublicationStatus($_POST['publicationStatus']);
                //$blogAdminFormControlViews->setBlogMessagesId($_POST['blog_messages_id']);
                $pagesAdminFormControlViews->setOldUrl($_POST['ancienne_url']);
                $pagesAdminFormControlViews->showErrorsUpdate();
                echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_modification" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_pages_retour" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="fichiers" value="' . $_POST['fichiers'] . '" class="valeur_action"/>
                <input type="hidden" name="url" value="' . $_POST['url'] . '" class="valeur_action"/>
                <input type="hidden" name="titre_meta" value="' . $_POST['metaTitle'] . '" class="valeur_action"/>
                <input type="hidden" name="meta_description" value="' . $_POST['metaDescription'] . '" class="valeur_action"/>
                <input type="hidden" name="titre_page" value="' . $_POST['titre_page'] . '" class="valeur_action"/>
                <input type="hidden" name="message" value="' . $_POST['message'] . '" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_id" value="' . $_POST['donnees_structure_id'] . '" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="' . $_POST['pagesId'] . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="hidden" name="ancienne_url" value="' . $_POST['ancienne_url'] . '" class="valeur_action"/>
                <input type="hidden" name="indexationStatus" value="' . $_POST['indexationStatus'] . '" class="valeur_action"/>
                <input type="hidden" name="publicationStatus" value="' . $_POST['publicationStatus'] . '" class="valeur_action"/>
                <input type="hidden" name="donnees_structure_home" value="' . $_POST['donnees_structure_home'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Retour" />
                </form>';
            }
        }
        break;

    case"gestion_pages_creation":

        $pages = new Pages;

        if (empty($_POST['gestion_pages_transmission'])) {
            $countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
            $pages->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            $pages->setPluginId($pluginId);
            $pages->setAction($action);

            if (!empty($sousAction)) {
                $pages->setSousAction($sousAction);
                $pages->setPost($_POST);
            }
            $pages->setRoot($root);
            echo $pages->formulairePagesAdminAlimentationAjout();
            echo'<script>
                var textarea = document.getElementById(\'message\');
                sceditor.create(textarea, {
                    format: \'bbcode\',
                    style: \'plugins/sceditor_v3.1.1/hybrid/development/themes/default.css\',
                    locale: \'fr-FR\',
                    toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
                });
            </script>';
        } else {
            $pagesAdminFormControl = new PagesAdminFormControl;
            $pagesAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $pagesAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $pagesAdminFormControl->setMetaUrl($_POST['url']);
            $pagesAdminFormControl->setPageTitle($_POST['titre_page']);
            $pagesAdminFormControl->setPageMessage($_POST['message']);
            $pagesAdminFormControl->setIndexationStatus($_POST['indexationStatus']);
            $pagesAdminFormControl->setPublicationStatus($_POST['publicationStatus']);

            if ($pagesAdminFormControl->noErrorsValidation() === true) {
                $pagesManagerAdminAjout = new PagesManagerAdmin;
                $pagesManagerAdminAjout->setFiles($_POST['fichiers']);
                $pagesManagerAdminAjout->setUrl($_POST['url']);
                $pagesManagerAdminAjout->setMetaTitle($_POST['metaTitle']);
                $pagesManagerAdminAjout->setMetaDescription($_POST['metaDescription']);
                $pagesManagerAdminAjout->setPageTitle($_POST['titre_page']);
                $pagesManagerAdminAjout->setMessage($_POST['message']);
                $pagesManagerAdminAjout->setIndexationStatus($_POST['indexationStatus']);
                $pagesManagerAdminAjout->setPublicationStatus($_POST['publicationStatus']);
                $pagesManagerAdminAjout->setCountryLanguageAbbreviated($_POST['langue_pays_abrege']);
                $pagesManagerAdminAjout->addPages();

                echo 'Ajout effectué avec succès
                <p><form method="post" action="" name="formulaire_gestion_blog" class="formulaire_gestion_blog">
                <input type="hidden" name="action" value="gestion_blog_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_blog" value="Retour aux pages" />
                </form></p>';
            } else {
                $pagesAdminFormControlView = new PagesAdminFormControlView;
                $pagesAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $pagesAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $pagesAdminFormControlView->setMetaUrl($_POST['url']);
                $pagesAdminFormControlView->setPageTitle($_POST['titre_page']);
                $pagesAdminFormControlView->setPageMessage($_POST['message']);
                $pagesAdminFormControlView->setIndexationStatus($_POST['indexationStatus']);
                $pagesAdminFormControlView->setPublicationStatus($_POST['publicationStatus']);
                $pagesAdminFormControlView->showErrorsNew();
                echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_creation" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_blog_retour" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="fichiers" value="' . $_POST['fichiers'] . '" class="valeur_action"/>
                <input type="hidden" name="url" value="' . $_POST['url'] . '" class="valeur_action"/>
                <input type="hidden" name="titre_meta" value="' . $_POST['metaTitle'] . '" class="valeur_action"/>
                <input type="hidden" name="meta_description" value="' . $_POST['metaDescription'] . '" class="valeur_action"/>
                <input type="hidden" name="titre_page" value="' . $_POST['titre_page'] . '" class="valeur_action"/>
                <input type="hidden" name="message" value="' . $_POST['message'] . '" class="valeur_action"/>
                <input type="hidden" name="indexationStatus" value="' . $_POST['indexationStatus'] . '" class="valeur_action"/>
                <input type="hidden" name="publicationStatus" value="' . $_POST['publicationStatus'] . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Retour" />
                </form>';
            }
        }

        break;

    case"gestion_pages_suppression":

        echo'<p>Confirmez-vous la suppression de la page ?</p>
        <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_suppression_confirmation" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $_POST['plugin_id'] . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_id" value="' . $_POST['langue_pays_id'] . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
        <input type="hidden" name="donnees_structure_groupe" value="' . $_POST['donnees_structure_groupe'] . '" class="valeur_action"/>
        <input type="hidden" name="url" value="' . $_POST['donnees_structure_url'] . '" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Oui" />
        </form>
        <form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
        <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
        <input type="hidden" name="plugin_id" value="' . $_POST['plugin_id'] . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_id" value="' . $_POST['langue_pays_id'] . '" class="valeur_action"/>
        <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
        <input type="submit" name="gestion_pages" value="Non" />
        </form></p>';

        break;

    case"gestion_pages_suppression_confirmation":
        $pagesAdminFormControl = new PagesAdminFormControl;
        $pagesAdminFormControl->setGroup($_POST['donnees_structure_groupe']);
        $pagesAdminFormControl->setCountryLanguageId($_POST['langue_pays_id']);

        if ($pagesAdminFormControl->verificationDeleteTrue() === true) {
            $pagesManagerAdmin = new PagesManagerAdmin;
            $pagesManagerAdmin->setUrl($_POST['url']);
            $pagesManagerAdmin->deletePages();
            echo'Suppression réalisée avec succès
                <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Retour aux pages" />
                </form></p>';
        } else {
            $pagesAdminFormControlView = new PagesAdminFormControlView();
            $pagesAdminFormControlView->setGroup($_POST['donnees_structure_groupe']);
            $pagesAdminFormControlView->setCountryLanguageId($_POST['langue_pays_id']);
            $pagesAdminFormControlView->showErrorsDelete();
        }

        break;

    case"gestion_pages_desactivation":

        $pagesAdminFormControl = new PagesAdminFormControl;
        $pagesAdminFormControl->setGroup($_POST['donnees_structure_groupe']);
        $pagesAdminFormControl->setCountryLanguageId($_POST['langue_pays_id']);

        if ($pagesAdminFormControl->verificationDesactivateTrue() === true) {
            $pagesManagerAdmin = new PagesManagerAdmin;
            $pagesManagerAdmin->setUrl($_POST['donnees_structure_url']);
            $pagesManagerAdmin->desactivatePages();
            echo'Désactivation réalisée avec succès
            <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_p2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Retour aux pages" />
                </form></p>';
        } else {
            $pagesAdminFormControlView = new PagesAdminFormControlView();
            $pagesAdminFormControlView->setGroup($_POST['donnees_structure_groupe']);
            $pagesAdminFormControlView->setCountryLanguageId($_POST['langue_pays_id']);
            $pagesAdminFormControlView->showErrorsDesactivate();
        }

        break;

    case"gestion_pages_traduction":

        $pagesId = $_POST['pagesId'];

        if (!empty($sousAction) && $sousAction == 'gestion_pages_traduction2') {
            //affichage données version origine
            // formulaire pour traduire
            $pages = new Pages;

            if (!empty($_POST['gestion_pages_retour'])) {
                $countryLanguageAbbreviated = $_POST['langue_pays_abrege'];
                $blog->setPost($_POST);
            } else {
                $countryLanguageAbbreviated = '' . $_POST['languagesTranslationForm'] . '-' . $_POST['countriesTranslationForm'] . '';
            }
            $pages->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
            $pages->setPluginId($pluginId);
            $pages->setAction($action);
            $pages->setSousAction($sousAction);
            $pages->setPagesId($pagesId);
            $pages->setRoot($root);

            echo $pages->formulairePagesAdminAlimentationTraduction();
            echo'<script>
                var textarea = document.getElementById(\'message\');
                sceditor.create(textarea, {
                    format: \'bbcode\',
                    style: \'plugins/sceditor_v3.1.1/hybrid/development/themes/default.css\',
                    locale: \'fr-FR\',
                    toolbarExclude: \'emoticon,time,date,table,print,indent,outdent\'
                });
            </script>';
        } elseif (!empty($sousAction) && $sousAction == 'gestion_pages_traduction3') {
            //traitement
            $pagesAdminFormControl = new PagesAdminFormControl;
            $pagesAdminFormControl->setMetaTitle($_POST['metaTitle']);
            $pagesAdminFormControl->setMetaDescription($_POST['metaDescription']);
            $pagesAdminFormControl->setMetaUrl($_POST['url']);
            $pagesAdminFormControl->setPageTitle($_POST['pageTitle']);
            $pagesAdminFormControl->setPageMessage($_POST['message']);
            $pagesAdminFormControl->setIndexationStatus($_POST['indexationStatus']);
            $pagesAdminFormControl->setPublicationStatus($_POST['publicationStatus']);

            if ($pagesAdminFormControl->noErrorsValidation() === true) {
                $pagesManagerAdmin = new PagesManagerAdmin;

                $pagesManagerAdmin->setFiles($_POST['files']);
                $pagesManagerAdmin->setUrl($_POST['url']);
                $pagesManagerAdmin->setMetaTitle($_POST['metaTitle']);
                $pagesManagerAdmin->setMetaDescription($_POST['metaDescription']);
                $pagesManagerAdmin->setPageTitle($_POST['pageTitle']);
                $pagesManagerAdmin->setMessage($_POST['message']);
                $pagesManagerAdmin->setIndexationStatus($_POST['indexationStatus']);
                $pagesManagerAdmin->setPublicationStatus($_POST['publicationStatus']);
                $pagesManagerAdmin->setCountryLanguageAbbreviated($_POST['langue_pays_abrege']);
                $pagesManagerAdmin->traductionPages();

                echo 'Traduction effectuée avec succès
                <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="' . $pagesId . '" class="valeur_action"/>
                <input type="hidden" name="group" value="' . $_POST['group'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages" value="Traduire la même page" />
                </form></p>';
            } else {
                $pagesAdminFormControlView = new PagesAdminFormControlView;
                $pagesAdminFormControlView->setMetaTitle($_POST['metaTitle']);
                $pagesAdminFormControlView->setMetaDescription($_POST['metaDescription']);
                $pagesAdminFormControlView->setMetaUrl($_POST['url']);
                $pagesAdminFormControlView->setPageTitle($_POST['pageTitle']);
                $pagesAdminFormControlView->setPageMessage($_POST['message']);
                $pagesAdminFormControlView->setIndexationStatus($_POST['indexationStatus']);
                $pagesAdminFormControlView->setPublicationStatus($_POST['publicationStatus']);
                $pagesAdminFormControlView->showErrorsNew();

                echo'<form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
                <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
                <input type="hidden" name="sous_action" value="gestion_pages_traduction2" class="valeur_action"/>
                <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
                <input type="hidden" name="files" value="' . $_POST['files'] . '" class="valeur_action"/>
                <input type="hidden" name="url" value="' . $_POST['url'] . '" class="valeur_action"/>
                <input type="hidden" name="metaTitle" value="' . $_POST['metaTitle'] . '" class="valeur_action"/>
                <input type="hidden" name="metaDescription" value="' . $_POST['metaDescription'] . '" class="valeur_action"/>
                <input type="hidden" name="pageTitle" value="' . $_POST['pageTitle'] . '" class="valeur_action"/>
                <input type="hidden" name="message" value="' . $_POST['message'] . '" class="valeur_action"/>
                <input type="hidden" name="indexationStatus" value="' . $_POST['indexationStatus'] . '" class="valeur_action"/>
                <input type="hidden" name="publicationStatus" value="' . $_POST['publicationStatus'] . '" class="valeur_action"/>
                <input type="hidden" name="langue_pays_abrege" value="' . $_POST['langue_pays_abrege'] . '" class="valeur_action"/>
                <input type="hidden" name="pagesId" value="' . $pagesId . '" class="valeur_action"/>
                <input type="hidden" name="group" value="' . $_POST['group'] . '" class="valeur_action"/>
                <input type="submit" name="gestion_pages_retour" value="Retour" />
                </form>';
            }
        } else {
            $group = $_POST['group'];
            $scriptjs = [
                ["7", "3", "plugins/multiLanguage/privates/src/js/menuCountriesLanguagesTranslation.php", "3"]
            ];
            //choix langue et pays de traduction
            echo'<p>Traduction :</p>
            <p>Veuillez sélectionner la langue et le pays des articles à traduire</p>
            <p><form method="post" action="" name="formulaire_gestion_pages" class="formulaire_gestion_pages">
            <input type="hidden" name="action" value="gestion_pages_traduction" class="valeur_action"/>
            <input type="hidden" name="sous_action" value="gestion_pages_traduction2" class="valeur_action"/>
            <input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
            <input type="hidden" name="pagesId" value="' . $pagesId . '" class="valeur_action"/>
            <input type="hidden" name="langue_pays_abrege" value="' . $countryLanguageAbbreviated . '" class="valeur_action"/>
            <input type="hidden" name="group" value="' . $_POST['group'] . '" class="valeur_action"/>';
            include $_SERVER['DOCUMENT_ROOT'] . '/plugins/multiLanguage/privates/src/php/formulaire_langues_traduction.php';
            echo'<input type="submit" name="gestion_pages" value="Suivant" />
            </form></p>';
        }

        break;
}