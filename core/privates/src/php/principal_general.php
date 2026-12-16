<?php

/*
  if(!empty($_POST['plugin_id']))
  {
  $pluginId=$_POST['plugin_id'];
  }
 */
if (empty($_POST['action'])) {
    unset($action);
}
$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';

use \Core\privates\src\model\classes\PluginsIncludeFiles;

$inclusionfichierssystemeplugins1 = new PluginsIncludeFiles;
$inclusionfichierssystemeplugins1->setSitePart(2);
$inclusionfichierssystemeplugins1->setStructuralDivision(11);
$inclusionfichierssystemeplugins1->setTypesExtension(3);
if (!empty($plugin_id_post)) {
    $inclusionfichierssystemeplugins1->setPluginId($plugin_id_post);
}

[$finalValue1, $typeExtension1, $pluginId1] = $inclusionfichierssystemeplugins1->elementsPlugin();

$inclusionfichierssystemeplugins2 = new PluginsIncludeFiles;
$inclusionfichierssystemeplugins2->setSitePart(2);
$inclusionfichierssystemeplugins2->setStructuralDivision(7);
$inclusionfichierssystemeplugins2->setTypesExtension(3);
if (!empty($plugin_id_post)) {
    $inclusionfichierssystemeplugins2->setPluginId($plugin_id_post);
}

[$valeur_finale2, $types_extension2, $pluginId2] = $inclusionfichierssystemeplugins2->elementsPlugin();

if ($userRights->isAdmin() == false) {
    ?>
    <script>
        $(document).ready(function (e)
        {
            $('#message').on('keyup change focus', function ()
            {
                var message_envoi = $('#message').val();
                var message_titre = $('#titre_page').val();
                $.ajax({
                    type: 'POST',
                    url: "core/hybrid/src/ajax/aj_ajoutpageprevisualisation.php",
                    dataType: 'json', // JSON
                    data: 'message_envoi=' + message_envoi + '&message_titre=' + message_titre,
                }).done(function (arg)
                {
                    $('.affichage_message').html(arg); // affichage des résultats dans le bloc
                });
            });

            $('#titre').on('keyup change focus', function ()
            {
                var message_envoi = $('#message').val();
                var message_titre = $('#titre_page').val();
                $.ajax({
                    type: 'POST',
                    url: "core/hybrid/src/ajax/aj_ajoutpageprevisualisation.php",
                    dataType: 'json', // JSON
                    data: 'message_envoi=' + message_envoi + '&message_titre=' + message_titre,
                }).done(function (arg)
                {
                    $('.affichage_message').html(arg); // affichage des résultats dans le bloc
                });
            });
        });
    </script>
    <?php

    if (!empty($finalValue1)) {
        foreach ($finalValue1 as $key => $value) {
            if ($typeExtension1[$key] == 3) {
                $pluginId = $pluginId1[$key];
                include'' . ($value) . '';
            }
        }
        unset($value);
        unset($finalValue1);
        unset($typeExtension1);
        unset($key);
    }

    switch ($action) {
        case "gerer_modules":

            echo'<form method="post" action="" name="formulaire_installation_modules">
        <input type="hidden" name="action" value="installation_modules" />
        <input type="submit" name="installation_modules" value="Installer les modules" />
        </form>
        <form method="post" action="" name="formulaire_activation_modules">
        <input type="hidden" name="action" value="activation_modules" />
        <input type="submit" name="activation_modules" value="Activer les modules" />
        </form>
        <form method="post" action="" name="formulaire_desactivation_modules">
        <input type="hidden" name="action" value="desactivation_modules" />
        <input type="submit" name="desactivation_modules" value="Désactiver les modules" />
        </form>
        <form method="post" action="" name="formulaire_suppression_modules">
        <input type="hidden" name="action" value="suppression_modules" />
        <input type="submit" name="suppression_modules" value="Supprimer les modules" />
        </form>
        <form method="post" action="" name="formulaire_pages">
        <input type="hidden" name="action" value="gestion_pages" />
        <input type="submit" name="gestion_pages" value="Retour gérer les pages" />
        </form>';

            break;

        case "installation_modules":
            ?>

            <script>
                $(document).ready(function (e)
                {
                    $('.installation_plugins').on("click", function (e)
                    {
                        e.preventDefault();
                        var page_cou = $(this).children(".dossier").val();
                        var page_cou2 = $(this).parent(".installation_plugins_ok");

                        $.ajax({
                            type: 'POST',
                            url: "modules/privates/installation/ajax/installation_plugins.php",
                            dataType: 'json', // JSON
                            data: 'dossier=' + page_cou,
                        }).done(function (arg)
                        {
                            $(page_cou2).html(arg); // affichage des résultats dans le bloc
                            $('.installation_plugins_val').on("click", function (e)
                            {
                                e.preventDefault();
                                var page_cou = $(this).children(".dossier").val();
                                var plugins = 'conf';

                                $.ajax({
                                    type: 'POST',
                                    url: "modules/privates/installation/ajax/installation_plugins.php",
                                    dataType: 'json', // JSON
                                    data: 'dossier=' + page_cou + '&plugins=' + plugins,
                                }).done(function (arg)
                                {
                                    $(page_cou2).html(arg);
                                });
                            });
                        });
                    });
                });
            </script>
            <?php

            $dir = 'plugins/';
            $files1 = scandir($dir);

            foreach ($files1 as $fich) {
                if ($fich != '.' && $fich != '..' && $fich != 'index.html') {
                    $plugin_dossier = $fich;
                    $nom_dossier = '' . $dir . '' . $fich . '/';
                    $dossier = opendir($nom_dossier);

                    while ($fichier = readdir($dossier)) {
                        if ($fichier != '.' && $fichier != '..' && $fichier == 'tableau_config.php') {
                            include "$nom_dossier$fichier";
                            if (!empty($plugin)) {
                                if (is_array($plugin['nom'])) {
                                    $count_nom = count($plugin['nom']);
                                } else {
                                    if (strlen($plugin['nom']) > 0) {
                                        $count_nom = 1;
                                    } else {
                                        $count_nom = 0;
                                    }
                                }
                            } else {
                                $count_nom = 0;
                            }
                            if ($count_nom > 1) {
                                if (!empty($plugin['nom'][$countryLanguageAbbreviated])) {
                                    echo'<div class = "installation_plugins_ok"><form class = "installation_plugins" method="post" action="" name="formulaire_gerer_page">
                                <input type="hidden" name="action" value="gestion_pages_modifier" />
                                <input type="hidden" class = "dossier" name="dossier" value="' . $nom_dossier . '" />
                                <input type="button" name="plugins_install" value="' . $plugin['nom'][$countryLanguageAbbreviated] . '" />
                                </form></div>';
                                } else {
                                    echo'<div class = "installation_plugins_ok"><form class = "installation_plugins" method="post" action="" name="formulaire_gerer_page">
                                <input type="hidden" name="action" value="gestion_pages_modifier" />
                                <input type="hidden" class = "dossier" name="dossier" value="' . $nom_dossier . '" />
                                <input type="button" name="plugins_install" value="' . $plugin['nom'][0] . '" />
                                </form></div>';
                                }
                            } elseif ($count_nom == 1) {
                                echo'<div class = "installation_plugins_ok"><form class = "installation_plugins" method="post" action="" name="formulaire_gerer_page">
                            <input type="hidden" name="action" value="gestion_pages_modifier" />
                            <input type="hidden" class = "dossier" name="dossier" value="' . $nom_dossier . '" />
                            <input type="button" name="plugins_install" value="' . $plugin['nom'] . '" />
                            </form></div>';
                            } else {
                                echo'Aucun nom n\'est défini pour le plugin, veuillez en ajouter pour le plugin : ' . $plugin_dossier . '';
                            }
                        }
                    }
                    closedir($dossier);
                }
            }

            echo '<div class = "affichage_message"></div>
        <form method="post" action="" name="formulaire_gestion_plugin">
        <input type="hidden" name="action" value="gerer_modules" />
        <input type="submit" name="gerer_modules" value="Retour à la gestion des modules" />
        </form>';
            break;

        case "desactivation_modules":

            $gestionplugins->status = 1;
            $gestionplugins->gestionPluginsAdministration($countryLanguageAbbreviated);
            break;

        case"activation_modules":

            $gestionplugins->status = 2;
            $gestionplugins->gestionPluginsAdministration($countryLanguageAbbreviated);
            break;

        default:

            if (empty($_POST['action'])) {
                echo'<div class="affichage_administration">
            <p>Vous êtes dans la partie d\'administration, faites votre choix</p>
            <form method="post" action="" name="formulaire_gestion_plugin">
            <input type="hidden" name="action" value="gerer_modules" />
            <input type="submit" name="gerer_modules" value="Gérer les modules" />
            </form>';

                if (!empty($valeur_finale2)) {
                    foreach ($valeur_finale2 as $key => $valeur) {
                        if ($types_extension2[$key] == 3) {
                            $pluginId = $pluginId2[$key];
                            include'' . ($valeur) . '';
                        }
                    }
                    unset($valeur);
                    unset($valeur_finale2);
                    unset($types_extension2);
                    unset($key);
                }

                echo'</div>';
            } else {
                echo'<form method="post" action="" name="formulaire_retour_sommaire">
            <input type="submit" name="gestion_pages" value="Retour au sommaire" />
            </form>';
            }
            break;
    }
} else {
    echo'Vous n\'êtes pas administrateur, veuillez vous connecter';
    include'plugins/membersShip/hybrid/src/php/login.php';
}
echo'</div>';
