<?php
$action = (isset($_POST['action'])) ? htmlspecialchars($_POST['action']) : '';

switch ($action) { //1er switch



    case "gestion_pages":

        if (!empty($_POST['modifier_elements_idem'])) {
            $meme_elements = 1;
        } else {
            $meme_elements = 2;
        }

        if (!empty($_POST['type_element'])) {
            $variable_post_pages = $_POST['type_element'];
        } else {
            $variable_post_pages = 0;
        }

        $racine = '' . $_SERVER['REQUEST_SCHEME'] . '://';
        $racine .= $_SERVER['HTTP_HOST'];

        if ($_SERVER['HTTP_HOST'] == 'localhost') {
            $explode_url = explode('/', $_SERVER['REQUEST_URI']);

            $racine .= '/' . $explode_url[1] . '';
        }
        ?>
        <script>

            function clic_lien_num()
            {

                $('.form_numeros_page').on("click", function (e) {
                    e.preventDefault();
        //var page_courante = $(this).attr('href');
                    var page_courante = $(this).children(".page_courante").val();

        //4 si 2
        //3 si 1

                    var spli = page_courante.split(',');

                    if (spli[4] != 'undefined')
                    {
                        var type_element = spli[4];
                    } else
                    {
                        var type_element = spli[3];
                    }

                    if (type_element == 1)
                    {

                    }

                    $.ajax({

                        type: 'POST',
                        url: "modules/ajax/aj_recherche_lien_interne3.php",
                        dataType: 'json', // JSON
                        data: 'page_courante=' + page_courante,

                    }).done(function (arg) {

                        $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                        clic_lien_num();
                        if (type_element == 1)
                        {
                            clic_mot_categorie_pages();
                        } else if (type_element == 2)
                        {
                            clic_mot_categorie_blog();
                        }

                    });

                });



            }

            function clic_mot_categorie_pages()
            {
                $(document).ready(function (e) {
                    $('.form_categorie').on('click', function (e) {
                        e.preventDefault();

                        var page_courante_categorie = $(this).children(".page_courante_categorie").val();


                        $.ajax({

                            type: 'POST',
                            url: "modules/ajax/aj_recherche_lien_interne3.php",
                            dataType: 'json', // JSON
                            data: 'page_courante_categorie=' + page_courante_categorie,

                        }).done(function (arg) {
                            $(document).ready(function (e) {
                                $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                                clic_lien_num();
        //clic_mot_categorie_pages();



                            });
                        });


                        $('.form_retour').on('click', function (e) {
                            e.preventDefault();

        //history.replaceState('data to be passed', 'Title of the page', titre_url_bon);

                            var page_retour = $(this).children(".page_retour").val();

                            $.ajax({

                                type: 'POST',
                                url: "modules/ajax/aj_menu_blog2.php",
                                dataType: 'json',
                                data: 'page_retour=' + page_retour,

                            }).done(function (arg) {
                                $('.affichage_menu').html(arg);
                                clic_lien_num();
                                clic_mot_categorie_pages();
                            });

                        });

                    });

                });
            }

            function clic_mot_categorie_blog()
            {
                $(document).ready(function (e) {

                    $('.form_categorie').on('click', function (e) {
                        e.preventDefault();

                        var page_courante_categorie = $(this).children(".page_courante_categorie").val();

                        $.ajax({

                            type: 'POST',
                            url: "modules/ajax/aj_menu_blog2.php",
                            dataType: 'json', // JSON
                            data: 'page_courante_categorie=' + page_courante_categorie,

                        }).done(function (arg) {

                            $('.affichage_menu').html(arg); // affichage des résultats dans le bloc

                            $.ajax({

                                type: 'POST',
                                url: "modules/ajax/aj_recherche_lien_interne3.php",
                                dataType: 'json', // JSON
                                data: 'page_courante_categorie=' + page_courante_categorie,

                            }).done(function (arg) {
                                $(document).ready(function (e) {
                                    $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                                    clic_lien_num();
                                    clic_mot_categorie_blog();



                                });
                            });

                        });

                    });


                    $('.form_retour').on('click', function (e) {
                        e.preventDefault();

        //history.replaceState('data to be passed', 'Title of the page', titre_url_bon);

                        var page_retour = $(this).children(".page_retour").val();

                        $.ajax({

                            type: 'POST',
                            url: "plugins/partie_blog/aj_menu_blog2.php",
                            dataType: 'json',
                            data: 'page_retour=' + page_retour,

                        }).done(function (arg) {
                            $('.affichage_menu').html(arg);
                            clic_lien_num();
                            clic_mot_categorie_blog();
                        });

                    });



                });
            }

            function recherche_categ(MonTableau)
            {
                $(document).ready(function (e) {

                    var langues = MonTableau[1];
                    var pays = MonTableau[2];
                    var type_element = MonTableau[0];

                    var paysok = langues + '-' + pays;

                    $.ajax({

                        type: 'POST',
                        url: "plugins/partie_blog/aj_menu_blog2.php",
                        dataType: 'json',
                        data: 'url_c=' + paysok + '&type_element=' + type_element,

                    }).done(function (arg) {

                        $('.affichage_menu').html(arg);

                        clic_lien_num();
                        if (type_element == 1)
                        {
                            clic_mot_categorie_pages();
                        } else if (type_element == 2)
                        {
                            clic_mot_categorie_blog();
                        }
                    });

                });
            }

            var MonTableauok = [];

            $(document).ready(function (e) {

                var caseok = 0;
                var case_coche = $('#case_menu').attr('checked');
                $('#case_menu').on("click", function (e) {
                    var casee = $('.case_menu').is(':checked');

                    if (casee == true)
                    {
                        var new_element = $('<div class="menu_ok1"><label for="titre_menu_url">Titre du menu</label><input id="titre_menu_url" name = "titre_menu_url" size = "30" maxlenght="30">(Max 30 caractères)</div>');
                        $('.menu_ok').append(new_element);
                        var caseok = 1;
                    } else
                    {
                        $('.menu_ok1').remove();
                        var caseok = 0;
                    }

                });

                if (caseok == 1)
                {
                }

                function type_element_debut(type_element)
                {
                    if (MonTableau[0] == undefined)
                    {
                        valeur_elements++;
                    } else if (MonTableau[0] != undefined)
                    {
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    }

                    if (type_element == 0)
                    {
                        valeur_elements_supp--;
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    } else
                    {
                        MonTableau[0] = type_element;
                        if (valeur_elements_supp != 3)
                        {
                            valeur_elements_supp++;
                        }
                    }

                    if (MonTableau.length == 3 && valeur_elements_supp == 3)
                    {
                        recherche_categ(MonTableau);
                        $(".bouton_suivant").show();
                    } else
                    {
                        $(".bouton_suivant").hide();
                    }
                }

                function langues_debut(langues)
                {

                    if (MonTableau[1] == undefined)
                    {
                        valeur_elements++;
                    } else if (MonTableau[1] != undefined)
                    {
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    }

                    if (langues == 0)
                    {
                        valeur_elements_supp--;
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    } else
                    {
                        MonTableau[1] = langues;
                        if (valeur_elements_supp != 3)
                        {
                            valeur_elements_supp++;
                        }
                    }

                    if (MonTableau.length == 3 && valeur_elements_supp == 3)
                    {
                        recherche_categ(MonTableau);
                        $(".bouton_suivant").show();
                    } else
                    {
                        $(".bouton_suivant").hide();
                    }
                }

                function pays_debut(pays)
                {
                    if (MonTableau[2] == undefined)
                    {
                        valeur_elements++;
                    } else if (MonTableau[2] != undefined)
                    {
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    }

                    if (pays == 0)
                    {
                        valeur_elements_supp--;
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    } else
                    {
                        MonTableau[2] = pays;
                        if (valeur_elements_supp != 3)
                        {
                            valeur_elements_supp++;
                        }
                    }

                    if (MonTableau.length == 3 && valeur_elements_supp == 3)
                    {
                        recherche_categ(MonTableau);
                        $(".bouton_suivant").show();
                    } else
                    {
                        $(".bouton_suivant").hide();
                    }
                }

                var meme_elements = <?php echo json_encode($meme_elements); ?>;

                var valeur_elements = 0;
                var valeur_elements_supp = 0;
                var MonTableau = [];
                var MonTableau_supprimes = [];
                $(document).ready(function (e) {
                    $(".bouton_suivant").hide();

                    var type_element = $("#type_element").children("option:selected").val();
                    var langues2 = $("#langues2").children("option:selected").val();
                    var pays = $("#pays").children("option:selected").val();

                    if (meme_elements == 1)
                    {
                        var type_element = $("#type_element").children("option:selected").val();
                        type_element_debut(type_element);
                        $("#type_element").change(function (event) {
                            var type_element = $(this).children("option:selected").val();
                            $("#type_element").val(type_element);
                            type_element_debut(type_element);
                            var element = $("#type_element");
                            element.find('option').removeAttr('selected');
                        });

                        var langues2 = $("#langues2").children("option:selected").val();
                        langues_debut(langues2);
                        $("#langues2").change(function (event) {
                            var langues2 = $(this).children("option:selected").val();
                            $("#langues2").val(langues2);
                            langues_debut(langues2);
                            var element = $("#langues2");
                            element.find('option').removeAttr('selected');
                        });

                        var pays = $("#pays").children("option:selected").val();
                        pays_debut(pays);
                        $("#pays").change(function (event) {
                            var pays = $(this).children("option:selected").val();
                            $("#pays").val(pays);
                            pays_debut(pays);
                            var element = $("#pays");
                            element.find('option').removeAttr('selected');
                        });
                    } else if (meme_elements == 2)
                    {

                        $("#type_element").val(0);
                        $("#pays").val(0);
                        $("#langues2").val(0);

                        $("#type_element").change(function (event) {

                            var type_element = $(this).children("option:selected").val();
                            type_element_debut(type_element);
                        });

                        $("#langues2").change(function (event) {

                            var langues2 = $(this).children("option:selected").val();

                            langues_debut(langues2);
                        });

                        $("#pays").change(function (event) {

                            var pays = $(this).children("option:selected").val();

                            pays_debut(pays);
                        });
                    }
                });



            });


            $(document).ready(function (e) {
                var type_element = <?php echo $variable_post_pages; ?>;

                if (type_element != 0)
                {
                    var langues = <?php echo $_POST['langues2']; ?>;
                    var pays = <?php echo $_POST['pays']; ?>;
                    var racine = <?php echo json_encode($racine); ?>;
                    $.ajax({

                        type: 'POST',
                        url: "modules/ajax/aj_gestion_pages.php",
                        dataType: 'json', // JSON
                        data: 'langues=' + langues + '&pays=' + pays + '&type_element=' + type_element + '&racine=' + racine,

                    }).done(function (arg) {

                        $('.affichage_message').html(arg); // affichage des résultats dans le bloc
                    });
                }

            });

        </script>

        <?php
        if (empty($_POST['envoi'])) {
            $envoi = 1;
        } else {
            $envoi = $_POST['envoi'];
        }

        if ($envoi == 1) {
            $etat = 1;

            if (!empty($_POST['type_element'])) {
                $type_element = $_POST['type_element'];
            }

            if (!empty($_POST['url_c'])) {
                $explode_langue_pays = explode('-', $_POST['url_c']);
                $langue = $explode_langue_pays[0];
                $pays = $explode_langue_pays[1];
            }

            $query = $db->prepare('SELECT pages_type_id,pages_type_traduction_mot FROM pages_type
LEFT JOIN pages_type_traduction ON pages_type_traduction_id = pages_type_id
');

            $query->execute();

//echo'<form method="post" action="" name="formulaire_p1">';
            echo'<form method="post" action="" name="formulaire_p1">';
            echo'<fieldset><legend>' . ucfirst($admin_traduction[$langue_pays][5]) . '</legend>
<label for="type_element">' . ucfirst($admin_traduction[$langue_pays][6]) . ' : </label>

<select name = "type_element" id="type_element">';
            echo'<option value="0">--' . ucfirst($admin_traduction[$langue_pays][3]) . '--</option>';

            while ($requete_un = $query->fetch(PDO::FETCH_ASSOC)) {
                if (!empty($_POST['type_element'])) {
                    if ($requete_un['pages_type_id'] == $type_element) {
                        echo "<option value='$requete_un[pages_type_id]' selected=selected>$requete_un[pages_type_traduction_mot]</option>";
                    } else {
                        echo "<option value='$requete_un[pages_type_id]'>$requete_un[pages_type_traduction_mot]</option>";
                    }
                } else {
                    echo "<option value='$requete_un[pages_type_id]'>$requete_un[pages_type_traduction_mot]</option>";
                }
            }

            echo'</select><br>';
            $retour = '';
            $retour2 = '';
            $retour .= '<label for="pays">' . $array[$langue_pays][1] . ' : </label>
<select name = "pays" id="pays">
    <option value="0">--' . $array[$langue_pays][2] . '--</option>';

            $retour2 .= '<label for="langues2">' . $array[$langue_pays][3] . ' : </label>
<select name = "langues2" id="langues2">
    <option value="0">--' . $array[$langue_pays][4] . '--</option>';

            $requete = $db->prepare('SELECT pays_abrege,pays_nom,pays_langues_langue,pays_langues_pays,langues_abrege,langues_nom, langues_id,pays_id FROM pays_langues
LEFT JOIN pays ON pays_langues_pays = pays_id
LEFT JOIN langues ON pays_langues_langue = langues_id
WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat'); // j'effectue ma requête SQL grâce au mot-clé LIKE

            $requete->bindParam(':pays_etat', $etat, PDO::PARAM_STR);

            $requete->execute();

//$array = array(); // on créé le tableau

            while ($donnee = $requete->fetch(PDO::FETCH_ASSOC)) { // on effectue une boucle pour obtenir les données
                if (!empty($_POST['url_c'])) {
                    if (empty($tableau_pays[$donnee['pays_langues_pays']])) {
                        if ($pays == $donnee['pays_abrege']) {
                            $retour .= '<option value="' . $donnee['pays_id'] . '" selected=selected>' . $donnee['pays_nom'] . '</option>';
                        } else {
                            $retour .= '<option value="' . $donnee['pays_id'] . '">' . $donnee['pays_nom'] . '</option>';
                        }
                        $tableau_pays[$donnee['pays_langues_pays']] = 1;
                    }
                    if (empty($tableau_langues[$donnee['pays_langues_langue']])) {
                        if ($langue == $donnee['langues_id']) {
                            $retour2 .= '<option value="' . $donnee['langues_abrege'] . '" selected=selected>' . $donnee['langues_nom'] . '</option>';
                        } else {
                            $retour2 .= '<option value="' . $donnee['langues_id'] . '">' . $donnee['langues_nom'] . '</option>';
                        }
                        $tableau_langues[$donnee['pays_langues_langue']] = 1;
                    }
                } else {
                    if (empty($tableau_pays[$donnee['pays_langues_pays']])) {
                        $retour .= '<option name = "pays_select" value="' . $donnee['pays_id'] . '">' . $donnee['pays_nom'] . '</option>';
                        $tableau_pays[$donnee['pays_langues_pays']] = 1;
                    }
                    if (empty($tableau_langues[$donnee['pays_langues_langue']])) {
                        $retour2 .= '<option name = "langues_select" value="' . $donnee['langues_id'] . '">' . $donnee['langues_nom'] . '</option>';
                        $tableau_langues[$donnee['pays_langues_langue']] = 1;
                    }
                }
            }

            $requete->closeCursor();

            $retour .= '</select>';

            $retour2 .= '</select>';

            echo $retour;
            echo $retour2;

            unset($tableau_pays);
            unset($tableau_langues);
            unset($retour);
            unset($retour2);
            unset($_POST);
            echo'</fieldset>';

            echo'<input type="submit" class="bouton_suivant" name="suivant" value="Page 1/3"/>
<input type="hidden" name="action" value="gestion_pages_2" />
<input type="hidden" name="envoi" value="2"/></form>';

            echo'<form method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="formulaire_retour_sommaire">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';
        } elseif ($envoi == 2) {
            if ($_POST['type_element'] == 1) {
                $affichage_blog_menu_ctx = $db->prepare('SELECT *
FROM pages_menu
LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
WHERE pages_menu_langue_pays = (SELECT pays_langues_id FROM pays_langues
WHERE pays_langues_langue = :pays_langues_langue AND pays_langues_pays = :pays_langues_pays)
');

                $affichage_blog_menu_ctx->bindValue(':pays_langues_langue', $_POST['pays'], PDO::PARAM_INT);
                $affichage_blog_menu_ctx->bindValue(':pays_langues_pays', $_POST['langues'], PDO::PARAM_INT);

                $affichage_blog_menu_ctx->execute();

                $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

                while ($donnees = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC)) {
                    echo $donnees['pages_menu_titre_page'];
                }

                echo'<form method="post" action="" name="formulaire" id="formulaire">';

//bbcode_include($langue_pays);

                echo'<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url" value = "' . $donnees['pages_menu_url'] . '"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta" value = "' . $donnees['pages_menu_titre_meta'] . '"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta">' . $donnees['pages_menu_description_meta'] . '</textarea> (Max 300 caractères)
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre" value = "' . $donnees['pages_menu_titre_page'] . '">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message">' . $donnees['pages_menu_message1_page'] . '</textarea>
</fieldset>';
            } elseif ($extraction[1] == 2) {
                $affichage_blog_menu_ctx = $db->prepare('SELECT blog_messages_url, blog_messages_titre_meta, blog_messages_description_meta,
blog_messages_titre_page, blog_messages_message1_page
FROM blog_messages
WHERE blog_messages_id = :blog_messages_id
');

                $affichage_blog_menu_ctx->bindValue(':blog_messages_id', $extraction[0], PDO::PARAM_INT);

                $affichage_blog_menu_ctx->execute();

                $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

                $donnees = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC);

                echo'<form method="post" action="" name="formulaire" id="formulaire">';

//bbcode_include($langue_pays);

                echo'<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url" value="' . $donnees['blog_messages_url'] . '"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta" value="' . $donnees['blog_messages_titre_meta'] . '"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta">' . $donnees['blog_messages_description_meta'] . '</textarea> (Max 300 caractères)</fieldset>
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre" value="' . $donnees['blog_messages_titre_page'] . '">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message">' . $donnees['blog_messages_message1_page'] . '</textarea>
</fieldset>';
                $affichage_blog_menu_ctx->CloseCursor();
            }

            unset($donnees);

            echo'<input type="hidden" name="action" value="gestion_pages_modifier" />
<input type="hidden" name="envoi" value="3"/>
<input type="hidden" name="donnees" value="' . $_POST['donnees'] . '" />
<input type="submit" name="soumission_2" value="Page 2/3" />
</form>';

            echo'<form method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="formulaire_retour_sommaire">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';

            echo'<div id = "corps_page"><article><div class="affichage_message"></div></article></div>';
            unset($_POST);
        } elseif ($envoi == 3) {
            $extraction = explode(',', $_POST['donnees']);
            $id = $extraction[0];
            $type_element = $extraction[1];
            if ($type_element == 1) {
                $query = $db->prepare('UPDATE pages_menu
        SET pages_menu_titre_meta = :titre_meta,pages_menu_description_meta = :description_meta,pages_menu_titre_page = :titre,
		pages_menu_message1_page = :pages_menu_message1_page
        WHERE pages_menu_id = :pages_menu_id');

                $query->bindValue(':titre_meta', $_POST['pages_titre_meta'], PDO::PARAM_STR);
                $query->bindValue(':description_meta', $_POST['description_meta'], PDO::PARAM_STR);
                $query->bindValue(':titre', $_POST['titre'], PDO::PARAM_STR);
                $query->bindValue(':pages_menu_message1_page', $_POST['message'], PDO::PARAM_STR);
                $query->bindValue(':pages_menu_id', $id, PDO::PARAM_INT);
                $query->execute();
                $query->CloseCursor();
            }
            echo '<form class = "retour_elements" method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="url_c" value="' . $extraction[2] . '" />
<input type="hidden" name="type_element" value="' . $extraction[1] . '" />
<input type="hidden" name="action" value="gestion_pages_modifier" />
<input type="hidden" name="modifier_elements_idem" value="ok" />
<input type="submit" name="gestion_pages" value="Modifier avec les mêmes éléments" />
</form>';
            echo'<form method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="formulaire_retour_sommaire">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';
            unset($_POST);
        }

        break;

    case "gestion_pages_ajout":

        if (empty($_POST['envoi'])) {
            $envoi = 1;
        } else {
            $envoi = $_POST['envoi'];
        }

        if ($envoi == 1) {
            $etat = 1;

            $query = $db->prepare('SELECT * FROM pages_type
LEFT JOIN pages_type_traduction ON pages_type_traduction_id = pages_type_id
');

            $query->execute();

            echo'<form method="post" action="" name="formulaire_p1">
<fieldset><legend>' . $array[$langue_pays][3] . '</legend><label for="type_element">' . $array[$langue_pays][6] . ' : </label>

<select id="type_element">
    <option value="">--' . $array[$langue_pays][3] . '--</option>';

            while ($requete_un = $query->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="' . $requete_un['pages_type_id'] . '">' . $requete_un['pages_type_traduction_mot'] . '</option>';
            }

            echo'</select><br>';
            $retour = '';
            $retour2 = '';
            $retour .= '<label for="pays">' . $array[$langue_pays][1] . ' : </label>
<select id="pays">
    <option value="">--' . $array[$langue_pays][2] . '--</option>';

            $retour2 .= '<label for="pays">' . $array[$langue_pays][1] . ' : </label>
<select id="pays">
    <option value="">--' . $array[$langue_pays][2] . '--</option>';

            $requete = $db->prepare('SELECT * FROM pays_langues
LEFT JOIN pays ON pays_langues_pays = pays_id
LEFT JOIN langues ON pays_langues_langue = langues_id
WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat'); // j'effectue ma requête SQL grâce au mot-clé LIKE

            $requete->bindParam(':pays_etat', $etat, PDO::PARAM_STR);

            $requete->execute();

//$array = array(); // on créé le tableau

            while ($donnee = $requete->fetch(PDO::FETCH_ASSOC)) { // on effectue une boucle pour obtenir les données
                //  array_push($array, $donnee['nom_commune']); // et on ajoute celles-ci à notre tableau
                if (empty($tableau_pays[$donnee['pays_langues_pays']])) {
                    $retour .= '<option name = "pays_select" value="' . $donnee['pays_abrege'] . '">' . $donnee['pays_nom'] . '</option>';

                    $retour2 .= '<option name = "pays_select" value="' . $donnee['langues_abrege'] . '">' . $donnee['langues_nom'] . '</option>';
                    $tableau_pays[$donnee['pays_langues_pays']] = 1;
                }
            }

            $requete->closeCursor();

            $retour .= '</select>';

            $retour2 .= '</select>';

            echo'</fieldset>
<input type="submit" class="bouton_suivant" name="suivant" value="Page 1/3"/>
<input type="hidden" name="action" value="gestion_pages_ajout" />
<input type="hidden" name="envoi" value="2"/></form>';
            echo'<article><div class="affichage_message"></div></article>';
        } elseif ($envoi == 2) {
            echo'<form method="post" action="" name="formulaire" id="formulaire">';

//bbcode_include($langue_pays);

            echo'<fieldset><legend>Eléments techniques de la page</legend>
<div class = "menu_ok"><label for="case_menu">S\'agit-il d\'un menu?</label><input type="checkbox" name="case_menu" id="case_menu" class="case_menu" value="1">(Cocher si c\'est un menu)</div>
</fieldset>
<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta"></textarea> (Max 300 caractères)</fieldset>
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message"></textarea>
</fieldset>
<input type="submit" name="envoi" value="Page 2/3" />
<input type="hidden" name="action" value="gestion_pages_ajout" />
</form>';
            echo'<article><div class="affichage_message"></div></article>';
        } elseif ($envoi == 3) {
            $query = $db->prepare('INSERT INTO responsables (responsables_nom, responsables_prenom, responsables_telephone, responsables_type, responsables_statut)
        VALUES (:responsables_nom, :responsables_prenom, :responsables_telephone, :responsables_type, :responsables_statut)');
            $query->bindValue(':responsables_nom', $nom, PDO::PARAM_STR);
            $query->bindValue(':responsables_prenom', $prenom, PDO::PARAM_STR);
            $query->bindValue(':responsables_telephone', $telephone, PDO::PARAM_INT);
            $query->bindValue(':responsables_type', $resp[1], PDO::PARAM_STR);
            $query->bindValue(':responsables_statut', $statut, PDO::PARAM_INT);

            // $query->execute();

            $query->CloseCursor();
        }

        echo'<form method="post" action="" name="gestion_pages1">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="gestion_pages2">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';

        break;

    case "gestion_pages_modifier":

        if (!empty($_POST['modifier_elements_idem'])) {
            $meme_elements = 1;
        } else {
            $meme_elements = 2;
        }
        ?>
        <script>

            function clic_lien_num()
            {

                $('.form_numeros_page').on("click", function (e) {
                    e.preventDefault();
        //var page_courante = $(this).attr('href');
                    var page_courante = $(this).children(".page_courante").val();

        //4 si 2
        //3 si 1

                    var spli = page_courante.split(',');

                    if (spli[4] != 'undefined')
                    {
                        var type_element = spli[4];
                    } else
                    {
                        var type_element = spli[3];
                    }

                    if (type_element == 1)
                    {

                    }

                    $.ajax({

                        type: 'POST',
                        url: "modules/ajax/aj_recherche_lien_interne3.php",
                        dataType: 'json', // JSON
                        data: 'page_courante=' + page_courante,

                    }).done(function (arg) {

                        $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                        clic_lien_num();
                        if (type_element == 1)
                        {
                            clic_mot_categorie_pages();
                        } else if (type_element == 2)
                        {
                            clic_mot_categorie_blog();
                        }

                    });

                });



            }

            function clic_mot_categorie_pages()
            {
                $(document).ready(function (e) {
                    $('.form_categorie').on('click', function (e) {
                        e.preventDefault();

                        var page_courante_categorie = $(this).children(".page_courante_categorie").val();


                        $.ajax({

                            type: 'POST',
                            url: "modules/ajax/aj_recherche_lien_interne3.php",
                            dataType: 'json', // JSON
                            data: 'page_courante_categorie=' + page_courante_categorie,

                        }).done(function (arg) {
                            $(document).ready(function (e) {
                                $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                                clic_lien_num();
        //clic_mot_categorie_pages();



                            });
                        });


                        $('.form_retour').on('click', function (e) {
                            e.preventDefault();

        //history.replaceState('data to be passed', 'Title of the page', titre_url_bon);

                            var page_retour = $(this).children(".page_retour").val();

                            $.ajax({

                                type: 'POST',
                                url: "modules/ajax/aj_menu_blog2.php",
                                dataType: 'json',
                                data: 'page_retour=' + page_retour,

                            }).done(function (arg) {
                                $('.affichage_menu').html(arg);
                                clic_lien_num();
                                clic_mot_categorie_pages();
                            });

                        });

                    });

                });
            }

            function clic_mot_categorie_blog()
            {
                $(document).ready(function (e) {

                    $('.form_categorie').on('click', function (e) {
                        e.preventDefault();

                        var page_courante_categorie = $(this).children(".page_courante_categorie").val();

                        $.ajax({

                            type: 'POST',
                            url: "modules/ajax/aj_menu_blog2.php",
                            dataType: 'json', // JSON
                            data: 'page_courante_categorie=' + page_courante_categorie,

                        }).done(function (arg) {

                            $('.affichage_menu').html(arg); // affichage des résultats dans le bloc

                            $.ajax({

                                type: 'POST',
                                url: "modules/ajax/aj_recherche_lien_interne3.php",
                                dataType: 'json', // JSON
                                data: 'page_courante_categorie=' + page_courante_categorie,

                            }).done(function (arg) {
                                $(document).ready(function (e) {
                                    $('.affichage_message').html(arg); // affichage des résultats dans le bloc

                                    clic_lien_num();
                                    clic_mot_categorie_blog();



                                });
                            });

                        });

                    });


                    $('.form_retour').on('click', function (e) {
                        e.preventDefault();

        //history.replaceState('data to be passed', 'Title of the page', titre_url_bon);

                        var page_retour = $(this).children(".page_retour").val();

                        $.ajax({

                            type: 'POST',
                            url: "plugins/partie_blog/aj_menu_blog2.php",
                            dataType: 'json',
                            data: 'page_retour=' + page_retour,

                        }).done(function (arg) {
                            $('.affichage_menu').html(arg);
                            clic_lien_num();
                            clic_mot_categorie_blog();
                        });

                    });



                });
            }

            function recherche_categ(MonTableau)
            {
                $(document).ready(function (e) {

                    var langues = MonTableau[1];
                    var pays = MonTableau[2];
                    var type_element = MonTableau[0];

                    var paysok = langues + '-' + pays;

                    $.ajax({

                        type: 'POST',
                        url: "plugins/partie_blog/aj_menu_blog2.php",
                        dataType: 'json',
                        data: 'url_c=' + paysok + '&type_element=' + type_element,

                    }).done(function (arg) {

                        $('.affichage_menu').html(arg);

                        clic_lien_num();
                        if (type_element == 1)
                        {
                            clic_mot_categorie_pages();
                        } else if (type_element == 2)
                        {
                            clic_mot_categorie_blog();
                        }
                    });

                });
            }

            var MonTableauok = [];

            $(document).ready(function (e) {

                var caseok = 0;
                var case_coche = $('#case_menu').attr('checked');
                $('#case_menu').on("click", function (e) {
                    var casee = $('.case_menu').is(':checked');

                    if (casee == true)
                    {
                        var new_element = $('<div class="menu_ok1"><label for="titre_menu_url">Titre du menu</label><input id="titre_menu_url" name = "titre_menu_url" size = "30" maxlenght="30">(Max 30 caractères)</div>');
                        $('.menu_ok').append(new_element);
                        var caseok = 1;
                    } else
                    {
                        $('.menu_ok1').remove();
                        var caseok = 0;
                    }

                });

                if (caseok == 1)
                {
                }

                function type_element_debut(type_element)
                {
                    if (MonTableau[0] == undefined)
                    {
                        valeur_elements++;
                    } else if (MonTableau[0] != undefined)
                    {
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    }

                    if (type_element == '')
                    {
                        valeur_elements_supp--;
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    } else
                    {
                        MonTableau[0] = type_element;
                        if (valeur_elements_supp != 3)
                        {
                            valeur_elements_supp++;
                        }
                    }

                    if (MonTableau.length == 3 && valeur_elements_supp == 3)
                    {
                        recherche_categ(MonTableau);
                        $(".bouton_suivant").show();
                    } else
                    {
                        $(".bouton_suivant").hide();
                    }
                }

                function langues_debut(langues)
                {

                    if (MonTableau[1] == undefined)
                    {
                        valeur_elements++;
                    } else if (MonTableau[1] != undefined)
                    {
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    }

                    if (langues == '')
                    {
                        valeur_elements_supp--;
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    } else
                    {
                        MonTableau[1] = langues;
                        if (valeur_elements_supp != 3)
                        {
                            valeur_elements_supp++;
                        }
                    }

                    if (MonTableau.length == 3 && valeur_elements_supp == 3)
                    {
                        recherche_categ(MonTableau);
                        $(".bouton_suivant").show();
                    } else
                    {
                        $(".bouton_suivant").hide();
                    }
                }

                function pays_debut(pays)
                {
                    if (MonTableau[2] == undefined)
                    {
                        valeur_elements++;
                    } else if (MonTableau[2] != undefined)
                    {
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    }

                    if (pays == '')
                    {
                        valeur_elements_supp--;
                        $('.affichage_menu').empty();
                        $('.affichage_message').empty();
                    } else
                    {
                        MonTableau[2] = pays;
                        if (valeur_elements_supp != 3)
                        {
                            valeur_elements_supp++;
                        }
                    }

                    if (MonTableau.length == 3 && valeur_elements_supp == 3)
                    {
                        recherche_categ(MonTableau);
                    }
                }

                var meme_elements = <?php echo json_encode($meme_elements); ?>;

                var valeur_elements = 0;
                var valeur_elements_supp = 0;
                var MonTableau = [];
                var MonTableau_supprimes = [];
                $(document).ready(function (e) {
                    $(".bouton_suivant").hide();

                    var type_element = $("#type_element").children("option:selected").val();
                    var langues2 = $("#langues2").children("option:selected").val();
                    var pays = $("#pays").children("option:selected").val();

                    if (meme_elements == 1)
                    {
                        var type_element = $("#type_element").children("option:selected").val();
                        type_element_debut(type_element);
                        $("#type_element").change(function (event) {
                            var type_element = $(this).children("option:selected").val();
                            $("#type_element").val(type_element);
                            type_element_debut(type_element);
                            var element = $("#type_element");
                            element.find('option').removeAttr('selected');
                        });

                        var langues2 = $("#langues2").children("option:selected").val();
                        langues_debut(langues2);
                        $("#langues2").change(function (event) {
                            var langues2 = $(this).children("option:selected").val();
                            $("#langues2").val(langues2);
                            langues_debut(langues2);
                            var element = $("#langues2");
                            element.find('option').removeAttr('selected');
                        });

                        var pays = $("#pays").children("option:selected").val();
                        pays_debut(pays);
                        $("#pays").change(function (event) {
                            var pays = $(this).children("option:selected").val();
                            $("#pays").val(pays);
                            pays_debut(pays);
                            var element = $("#pays");
                            element.find('option').removeAttr('selected');
                        });
                    } else if (meme_elements == 2)
                    {
                        $("#type_element").change(function (event) {

                            var type_element = $(this).children("option:selected").val();
                            type_element_debut(type_element);
                        });

                        $("#langues2").change(function (event) {

                            var langues2 = $(this).children("option:selected").val();

                            langues_debut(langues2);
                        });

                        $("#pays").change(function (event) {

                            var pays = $(this).children("option:selected").val();

                            pays_debut(pays);
                        });
                    }
                });



            });

        </script>

        <?php
        if (empty($_POST['envoi'])) {
            $envoi = 1;
        } else {
            $envoi = $_POST['envoi'];
        }

        if ($envoi == 1) {
            $etat = 1;

            if (!empty($_POST['type_element'])) {
                $type_element = $_POST['type_element'];
            }

            if (!empty($_POST['url_c'])) {
                $explode_langue_pays = explode('-', $_POST['url_c']);
                $langue = $explode_langue_pays[0];
                $pays = $explode_langue_pays[1];
            }

            $query = $db->prepare('SELECT pages_type_id,pages_type_traduction_mot FROM pages_type
LEFT JOIN pages_type_traduction ON pages_type_traduction_id = pages_type_id
');

            $query->execute();

//echo'<form method="post" action="" name="formulaire_p1">';
            echo'<form method="post" action="" name="formulaire_p1">';
            echo'<fieldset><legend>' . ucfirst($admin_traduction[$langue_pays][5]) . '</legend><label for="type_element">' . ucfirst($admin_traduction[$langue_pays][6]) . ' : </label>

<select name ="type_element"  id="type_element">
    <option value="">--' . ucfirst($admin_traduction[$langue_pays][3]) . '--</option>';

            while ($requete_un = $query->fetch(PDO::FETCH_ASSOC)) {
                if (!empty($_POST['type_element'])) {
                    if ($requete_un['pages_type_id'] == $type_element) {
                        echo "<option value='$requete_un[pages_type_id]' selected=selected>$requete_un[pages_type_traduction_mot]</option>";
                    } else {
                        echo "<option value='$requete_un[pages_type_id]'>$requete_un[pages_type_traduction_mot]</option>";
                    }
                } else {
                    echo "<option value='$requete_un[pages_type_id]'>$requete_un[pages_type_traduction_mot]</option>";
                }
            }

            echo'</select><br>';
            $retour = '';
            $retour2 = '';
            $retour .= '<label for="pays">' . $array[$langue_pays][1] . ' : </label>
<select id="pays">
    <option value="">--' . $array[$langue_pays][2] . '--</option>';

            $retour2 .= '<label for="langues2">' . $array[$langue_pays][3] . ' : </label>
<select id="langues2">
    <option value="">--' . $array[$langue_pays][4] . '--</option>';

            $requete = $db->prepare('SELECT pays_abrege,pays_nom,pays_langues_langue,pays_langues_pays,langues_abrege,langues_nom FROM pays_langues
LEFT JOIN pays ON pays_langues_pays = pays_id
LEFT JOIN langues ON pays_langues_langue = langues_id
WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat'); // j'effectue ma requête SQL grâce au mot-clé LIKE

            $requete->bindParam(':pays_etat', $etat, PDO::PARAM_STR);

            $requete->execute();

//$array = array(); // on créé le tableau

            while ($donnee = $requete->fetch(PDO::FETCH_ASSOC)) { // on effectue une boucle pour obtenir les données
                if (!empty($_POST['url_c'])) {
                    if (empty($tableau_pays[$donnee['pays_langues_pays']])) {
                        if ($pays == $donnee['pays_abrege']) {
                            $retour .= '<option name = "pays_select" value="' . $donnee['pays_abrege'] . '" selected=selected>' . $donnee['pays_nom'] . '</option>';
                        } else {
                            $retour .= '<option name = "pays_select" value="' . $donnee['pays_abrege'] . '">' . $donnee['pays_nom'] . '</option>';
                        }
                        $tableau_pays[$donnee['pays_langues_pays']] = 1;
                    }
                    if (empty($tableau_langues[$donnee['pays_langues_langue']])) {
                        if ($langue == $donnee['langues_abrege']) {
                            $retour2 .= '<option name = "langues_select" value="' . $donnee['langues_abrege'] . '" selected=selected>' . $donnee['langues_nom'] . '</option>';
                        } else {
                            $retour2 .= '<option name = "langues_select" value="' . $donnee['langues_abrege'] . '">' . $donnee['langues_nom'] . '</option>';
                        }
                        $tableau_langues[$donnee['pays_langues_langue']] = 1;
                    }
                } else {
                    if (empty($tableau_pays[$donnee['pays_langues_pays']])) {
                        $retour .= '<option name = "pays_select" value="' . $donnee['pays_abrege'] . '">' . $donnee['pays_nom'] . '</option>';
                        $tableau_pays[$donnee['pays_langues_pays']] = 1;
                    }
                    if (empty($tableau_langues[$donnee['pays_langues_langue']])) {
                        $retour2 .= '<option name = "langues_select" value="' . $donnee['langues_abrege'] . '">' . $donnee['langues_nom'] . '</option>';
                        $tableau_langues[$donnee['pays_langues_langue']] = 1;
                    }
                }
            }

            $requete->closeCursor();

            $retour .= '</select>';

            $retour2 .= '</select>';

            echo $retour;
            echo $retour2;

            unset($tableau_pays);
            unset($tableau_langues);
            unset($retour);
            unset($retour2);
            unset($_POST);
            echo'</fieldset>';

            echo'<input type="submit" class="bouton_suivant" name="suivant" value="Page 1/3"/>
<input type="hidden" name="action" value="gestion_pages_modifier_2" />
<input type="hidden" name="envoi" value="2"/></form>';

            echo'<form method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="formulaire_retour_sommaire">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';

            echo'<p class = "affichage_menu"></p>
<p class="affichage_message"></p>';
        } elseif ($envoi == 2) {
            $extraction = explode(',', $_POST['donnees']);
            if ($extraction[1] == 1) {
                $affichage_blog_menu_ctx = $db->prepare('SELECT *
FROM pages_menu
WHERE pages_menu_id = :pages_menu_id
');

                $affichage_blog_menu_ctx->bindValue(':pages_menu_id', $extraction[0], PDO::PARAM_INT);

                $affichage_blog_menu_ctx->execute();

                $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

                $donnees = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC);

                echo'<form method="post" action="" name="formulaire" id="formulaire">';

//bbcode_include($langue_pays);

                echo'<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url" value = "' . $donnees['pages_menu_url'] . '"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta" value = "' . $donnees['pages_menu_titre_meta'] . '"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta">' . $donnees['pages_menu_description_meta'] . '</textarea> (Max 300 caractères)
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre" value = "' . $donnees['pages_menu_titre_page'] . '">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message">' . $donnees['pages_menu_message1_page'] . '</textarea>
</fieldset>';
            } elseif ($extraction[1] == 2) {
                $affichage_blog_menu_ctx = $db->prepare('SELECT blog_messages_url, blog_messages_titre_meta, blog_messages_description_meta,
blog_messages_titre_page, blog_messages_message1_page
FROM blog_messages
WHERE blog_messages_id = :blog_messages_id
');

                $affichage_blog_menu_ctx->bindValue(':blog_messages_id', $extraction[0], PDO::PARAM_INT);

                $affichage_blog_menu_ctx->execute();

                $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

                $donnees = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC);

                echo'<form method="post" action="" name="formulaire" id="formulaire">';

//bbcode_include($langue_pays);

                echo'<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url" value="' . $donnees['blog_messages_url'] . '"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta" value="' . $donnees['blog_messages_titre_meta'] . '"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta">' . $donnees['blog_messages_description_meta'] . '</textarea> (Max 300 caractères)</fieldset>
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre" value="' . $donnees['blog_messages_titre_page'] . '">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message">' . $donnees['blog_messages_message1_page'] . '</textarea>
</fieldset>';
                $affichage_blog_menu_ctx->CloseCursor();
            }

            unset($donnees);

            echo'<input type="hidden" name="action" value="gestion_pages_modifier" />
<input type="hidden" name="envoi" value="3"/>
<input type="hidden" name="donnees" value="' . $_POST['donnees'] . '" />
<input type="submit" name="soumission_2" value="Page 2/3" />
</form>';

            echo'<form method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="formulaire_retour_sommaire">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';

            echo'<div id = "corps_page"><article><div class="affichage_message"></div></article></div>';
            unset($_POST);
        } elseif ($envoi == 3) {
            $extraction = explode(',', $_POST['donnees']);
            $id = $extraction[0];
            $type_element = $extraction[1];
            if ($type_element == 1) {
                $query = $db->prepare('UPDATE pages_menu
        SET pages_menu_titre_meta = :titre_meta,pages_menu_description_meta = :description_meta,pages_menu_titre_page = :titre,
		pages_menu_message1_page = :pages_menu_message1_page
        WHERE pages_menu_id = :pages_menu_id');

                $query->bindValue(':titre_meta', $_POST['pages_titre_meta'], PDO::PARAM_STR);
                $query->bindValue(':description_meta', $_POST['description_meta'], PDO::PARAM_STR);
                $query->bindValue(':titre', $_POST['titre'], PDO::PARAM_STR);
                $query->bindValue(':pages_menu_message1_page', $_POST['message'], PDO::PARAM_STR);
                $query->bindValue(':pages_menu_id', $id, PDO::PARAM_INT);
                $query->execute();
                $query->CloseCursor();
            }
            echo '<form class = "retour_elements" method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="url_c" value="' . $extraction[2] . '" />
<input type="hidden" name="type_element" value="' . $extraction[1] . '" />
<input type="hidden" name="action" value="gestion_pages_modifier" />
<input type="hidden" name="modifier_elements_idem" value="ok" />
<input type="submit" name="gestion_pages" value="Modifier avec les mêmes éléments" />
</form>';
            echo'<form method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Retour gérer les pages" />
</form>
<form method="post" action="" name="formulaire_retour_sommaire">
<input type="submit" name="gestion_pages" value="Retour au sommaire" />
</form>';
            unset($_POST);
        }

        break;

    default:

        echo'<div class="affichage_administration">
<p>Vous êtes dans la partie d\'administration, faites votre choix</p>
<form method="post" action="" name="formulaire_gestion_traduction">
<input type="hidden" name="action" value="gestion_traduction" />
<input type="submit" name="gestion_traduction" value="Gestion de la traduction" /></form>

<form method="post" action="" name="formulaire_gestion_page">
<input type="hidden" name="action" value="gestion_pages" />
<input type="submit" name="gestion_pages" value="Gérer les pages" />
</form>

<form method="post" action="" name="formulaire_gestion_qualification">
<input type="hidden" name="action" value="gerer_qualifications" />
<input type="submit" name="gerer_qualifications" value="Gérer les diplômes" />
</form>

<form method="post" action="" name="formulaire_gestion_competences">
<input type="hidden" name="action" value="gerer_competences" />
<input type="submit" name="gerer_competences" value="Gérer les compétences" />
</form>

<form method="post" action="" name="formulaire_gestion_plugin">
<input type="hidden" name="action" value="gerer_modules" />
<input type="submit" name="gerer_modules" value="Gérer les modules" />
</form>
';

        echo'</div>';
        unset($tableau_fichiers);
        break;
}

echo'</div>';
