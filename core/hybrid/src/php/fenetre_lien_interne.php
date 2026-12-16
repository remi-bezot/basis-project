<!DOCTYPE html>
<html lang="<?php echo $_GET['langue_pays'] ?>">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv='cache-control' content='no-cache'>
        <meta http-equiv='expires' content='0'>
        <meta http-equiv='pragma' content='no-cache'>
        <meta name="robots" content="noindex" />
        <base href="<?php echo $_GET['racine'] ?>">
        <title>Partie administration</title>
        <meta name="description" content="Partie administration"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
        <script src="jquery_dernier2.js"></script>
        <script src="core/hybrid/src/js/bbcode.js"></script>
        <?php
        include_once '../../../../jquery_ui_ligne.php';
        ?>
    </head>
    <body>
        <?php
        $langue_pays = $_GET['langue_pays'];

        if ($_SERVER['HTTP_HOST'] == 'localhost') {
            $explode_url = explode('/', $_SERVER['REQUEST_URI']);
            $racine .= '/' . $explode_url[1] . '';
        }
        ?>
        <script>
            function clic_lien_mot()
            {
                $('.lien').on("click", function (e)
                {
                    e.preventDefault();
                    var tableau_retour = $(this).attr('href');

                    document.getElementById("resultat").value = tableau_retour;

                    clic_lien_num(racine, langues, pays, type_element);
                });
            }

            function clic_lien_num(racine, langues, pays, type_element)
            {
                var racine = <?php echo json_encode($racine); ?>;
                var langues = $("#langues").val();
                var pays = $("#pays").val();
                var type_element = $("#type_element").val();

                $('.numeros_page').on("click", function (e)
                {
                    e.preventDefault();
                    var page_courante = $(this).attr('href');
                    $.ajax({
                        type: 'POST',
                        url: "modules/ajax/aj_recherche_lien_interne.php",
                        dataType: 'json', // JSON
                        data: 'langues=' + langues + '&pays=' + pays + '&type_element=' + type_element + '&racine=' + racine + '&page_courante=' + page_courante,
                    }).done(function (arg)
                    {
                        $('.affichage_message').html(arg); // affichage des résultats dans le bloc
                        clic_lien_mot();
                        clic_lien_num(racine, langues, pays, type_element);
                    });
                });
            }

            var url_c = <?php echo json_encode($langue_pays); ?>;
            var valeur_elements = 0;
            var valeur_elements_supp = 0;
            var MonTableau = [];
            var MonTableau_supprimes = [];

            $(document).ready(function (e)
            {
                $(".recherche_lien").hide();
                $.ajax({
                    type: 'POST',
                    url: "modules/ajax/aj_langues_bbcode.php",
                    dataType: 'json', // JSON
                    data: 'url_c=' + url_c,

                }).done(function (arg)
                {
                    $('.langues').html(arg); // affichage des résultats dans le bloc
                    $("#langues").change(function (event)
                    {
                        var langues = $(this).children("option:selected").val();

                        if (MonTableau[0] == undefined)
                        {
                            valeur_elements++;
                        }
                        if (langues == '')
                        {
                            valeur_elements_supp--;
                        } else
                        {
                            MonTableau[0] = langues;
                            if (valeur_elements_supp != 3)
                            {
                                valeur_elements_supp++;
                            }
                        }
                        if (MonTableau.length == 3 && valeur_elements_supp == 3)
                        {
                            $(".recherche_lien").show();
                        } else
                        {
                            $(".recherche_lien").hide();
                        }
                    });
                });

                var langues_ok = $(this).children("option:selected").val();
                $.ajax({
                    type: 'POST',
                    url: "modules/ajax/aj_pays_bbcode.php",
                    dataType: 'json', // JSON
                    data: 'url_c=' + url_c //,
                }).done(function (arg)
                {
                    $('.pays').html(arg); // affichage des résultats dans le bloc
                    $("#pays").change(function (event)
                    {
                        var pays_ok = $(this).children("option:selected").val();

                        if (MonTableau[1] == undefined)
                        {
                            valeur_elements++;
                        }
                        if (pays_ok == '')
                        {
                            valeur_elements_supp--;
                        } else
                        {
                            MonTableau[1] = pays_ok;
                            if (valeur_elements_supp != 3)
                            {
                                valeur_elements_supp++;
                            }
                        }

                        if (MonTableau.length == 3 && valeur_elements_supp == 3)
                        {
                            $(".recherche_lien").show();
                        } else
                        {
                            $(".recherche_lien").hide();
                        }
                    });
                });
                $.ajax({
                    type: 'POST',
                    url: "modules/ajax/aj_type_element.php",
                    dataType: 'json', // JSON
                    data: 'url_c=' + url_c //,
                }).done(function (arg)
                {
                    $('.type_element').html(arg); // affichage des résultats dans le bloc
                    $("#type_element").change(function (event)
                    {
                        var type_element = $(this).children("option:selected").val();

                        if (MonTableau[2] == undefined)
                        {
                            valeur_elements++;
                        }
                        if (type_element == '')
                        {
                            valeur_elements_supp--;
                        } else
                        {
                            MonTableau[2] = type_element;
                            if (valeur_elements_supp != 3)
                            {
                                valeur_elements_supp++;
                            }
                        }
                        if (MonTableau.length == 3 && valeur_elements_supp == 3)
                        {
                            $(".recherche_lien").show();
                        } else
                        {
                            $(".recherche_lien").hide();
                        }
                    });
                });

            });

            $(document).ready(function (e)
            {
                $('.recherche_lien').on("click", function (e)
                {
                    e.preventDefault();
                    $(document).ready(function (e)
                    {
                        var racine = <?php echo json_encode($racine); ?>;
                        var langues = $("#langues").val();
                        var pays = $("#pays").val();
                        var type_element = $("#type_element").val();
                        $.ajax({
                            type: 'POST',
                            url: "modules/ajax/aj_recherche_lien_interne.php",
                            dataType: 'json', // JSON
                            data: 'langues=' + langues + '&pays=' + pays + '&type_element=' + type_element + '&racine=' + racine,
                        }).done(function (arg)
                        {
                            $('.affichage_message').html(arg); // affichage des résultats dans le bloc
                            clic_lien_mot();
                            clic_lien_num(racine, langues, pays, type_element);
                        });
                    });
                });
            });

            function valider()
            {
                //on fait appel à une fonction dans la page principale pour transmettre le contenu de resultat.
                window.opener.valid_lien(document.getElementById("resultat").value, document.getElementById("texte_lien").value);
                window.close();
                //on ferme la palette

            }
            // on initialise 2 variables qui nous permettront d'envoyer la couleur dans le bon champ.

            champ = "";
            formulaire = "";

            function valid_lien(couleur, texte_lien) //fonction appelée lorsqu'on valide la palette. On récupère la couleur.
            {
                document.forms[formulaire].elements[champ].value = couleur;
                document.forms[formulaire].elements[champ].value = texte_lien;
            }
        </script>
        <!-- on ajoute un bouton pour valider la couleur -->
        <form class="ensemble_elements">
            <div class="langues"></div>
            <div class="pays"></div>
            <div class="type_element"></div>
            <input type="button" value="Rechercher lien" class="recherche_lien" /><br>
            Texte du Lien <input type="text" id="texte_lien" class="texte_lien" size="20" name="texte_lien" value="" /><br>
            URL du lien <input type="text" id="resultat" class="skin_resultat" size="20" name="affichage_couleur" value="" />
            <input type="button" value="TERMINER" onclick="valider()" class="skin_bouton_OK" />
            <div class = "affichage_message"></div>
        </form>
    </body>
</html>