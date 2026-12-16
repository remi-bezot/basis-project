<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();

$array = filetotab("../../fichier.txt");

$etat = 1;

$retour = '';
$retour_d = '';
$retour2 = '';

$niveau = 1;

$categorie = 0;

$debut = 0;

$nb_entree = 0;
$nb_entree2 = 1;
$nb_entree3 = 1;
$nb_entreeb = 0;
$i = 1;

$entree = 0;
$entree2 = 1;

$boucle = 0;

$nb_entreeok = 1;

$precedent_lien = '';
$suivant_lien = '';
$retour_pages = '';

$page_actuelle = 1;
$nb_afficher = 2;

if (!empty($_POST['page_courante_categorie'])) {
    $categ = explode(',', $_POST['page_courante_categorie']);
} elseif (!empty($_POST['page_courante'])) {
    $categ = explode(',', $_POST['page_courante']);
}

if (!empty($_POST['url_c'])) {
    $langue_pays = $_POST['url_c'];
    $type_element = $_POST['type_element'];
}
/*
  elseif(empty($_POST['url_c']) && !empty($categ[2]))
  {
  $langue_pays = $categ[2];
  }
 */
if (!empty($_POST['page_courante_categorie'])) {
    $categorie = $categ[0];

    if (!empty($categ[6])) {
        $type_element = $categ[6];
        $langue_pays = $categ[5];
    } else {
        $langue_pays = $categ[1];
        $type_element = $categ[2];
    }
}

if (!empty($_POST['page_courante'])) {
    if (!empty($categ[4])) {
        $type_element = $categ[4];
        $page_actuelle = $categ[3];
        $langue_pays = $categ[2];
    } else {
        $type_element = $categ[3];
        $page_actuelle = $categ[2];
        $langue_pays = $categ[1];
    }

    $categorie = $categ[0];
}

if ($type_element == 1) {
    if (!empty($categorie)) {
        $requete = 'AND pages_menu_groupe = :pages_menu_groupe';
    } else {
        $requete = 'AND pages_menu_groupe <> :pages_menu_groupe';
    }

    $vide = '';

    $affichage_blog_menu_ctx = $db->prepare('SELECT pages_menu_id,pages_menu_etat,pages_menu_groupe,pages_menu_niveau,pages_menu_titre_page
FROM pages_menu
LEFT JOIN pages_menu_groupe ON pages_menu_groupe_id = pages_menu_groupe
LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
WHERE pages_menu_groupe_etat = :etat AND pays_langues_abrege = :pays_langues_abrege
AND pages_menu_titre_page <> :pages_menu_titre_page
' . $requete . '
ORDER BY pages_menu_groupe DESC,pages_menu_niveau
');

    $affichage_blog_menu_ctx->bindValue(':etat', $etat, PDO::PARAM_INT);
    $affichage_blog_menu_ctx->bindValue(':pays_langues_abrege', $langue_pays, PDO::PARAM_STR);
    $affichage_blog_menu_ctx->bindValue(':pages_menu_groupe', $categorie, PDO::PARAM_INT);
    $affichage_blog_menu_ctx->bindValue(':pages_menu_titre_page', $vide, PDO::PARAM_STR);

    $affichage_blog_menu_ctx->execute();

    $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

    unset($etat);
    unset($requete);

    $precedent = $page_actuelle - 1;
    $suivant = $page_actuelle + 1;

    if ($nb_afficher == 1) {
        $debut = $page_actuelle;
        $fin = $page_actuelle;
    }

    if ($nb_afficher > 1 && $page_actuelle == 1) {
        $debut = 1;
        $fin = $debut * $nb_afficher;
    } elseif ($nb_afficher > 1 && $page_actuelle != 1) {
        $debut = ($precedent * $nb_afficher) + 1;
        $fin = ($precedent * $nb_afficher) + $nb_afficher;
    }

    $mini = $page_actuelle - 2;
    $maxi = $page_actuelle + 2;

    while ($affichage_blog_menu_d_2 = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC)) {
        $boucle++;

        if (empty($tabli[$affichage_blog_menu_d_2['pages_menu_id']]) OR ($nb_total_mess == 1)) {
            if ($nb_entree2 >= $debut && $nb_entree2 <= $fin) {
                if ($affichage_blog_menu_d_2['pages_menu_etat'] == 1 && $affichage_blog_menu_d_2['pages_menu_groupe'] != 0 && $affichage_blog_menu_d_2['pages_menu_niveau'] == 0) {
                    $etat_menu = '(Affichage du menu activé)';
                } elseif ($affichage_blog_menu_d_2['pages_menu_etat'] == 0 && $affichage_blog_menu_d_2['pages_menu_groupe'] != 0 && $affichage_blog_menu_d_2['pages_menu_niveau'] == 0) {
                    $etat_menu = '(Affichage du menu désactivé)';
                } elseif ($affichage_blog_menu_d_2['pages_menu_etat'] == 1 && $affichage_blog_menu_d_2['pages_menu_groupe'] != 0 && $affichage_blog_menu_d_2['pages_menu_niveau'] != 0) {
                    $etat_menu = 'Activé';
                } elseif ($affichage_blog_menu_d_2['pages_menu_etat'] == 0 && $affichage_blog_menu_d_2['pages_menu_groupe'] != 0 && $affichage_blog_menu_d_2['pages_menu_niveau'] != 0) {
                    $etat_menu = 'Désactivé';
                }

                $retour_d .= '<div class = "bloc_liens"><form actions = "" method = "POST" name = "formulaire1" class="form_titre_admin">
<input type="hidden" name="donnees" value="' . $affichage_blog_menu_d_2['pages_menu_id'] . ',' . $type_element . ',' . $langue_pays . '" />
<input type="hidden" name="action" value="gestion_pages_modifier" />
<input type="hidden" name="envoi" value="2"/>
<input type="submit" value="' . ucfirst('' . $affichage_blog_menu_d_2['pages_menu_titre_page'] . '') . '"></form><span>' . $etat_menu . '</span></div>';
            }
            if ($nb_entreeok == $nb_afficher OR ($boucle == $nb_total_mess)) {
                if ($nb_entree3 == $precedent && $precedent != 0) {
                    $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
<input type = "hidden" class = "page_courante" name = "page_courante" value = "' . $categorie . ',' . $langue_pays . ',' . $nb_entree3 . ',' . $type_element . '">
<input type="submit" value="' . ucfirst('Précédent') . '">
</form>';
                }
                if ($nb_entree3 == $suivant && $suivant != 0) {
                    $suivant_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
<input type = "hidden" class = "page_courante" name = "page_courante" value = "' . $categorie . ',' . $langue_pays . ',' . $nb_entree3 . ',' . $type_element . '">
<input type="submit" value="' . ucfirst('Suivant') . '">
</form>';
                }
                if (($nb_entree >= $mini && $nb_entree <= $maxi) OR ($boucle == $nb_total_mess) OR ($nb_entree == 1)) {
                    if ($page_actuelle != $nb_entree3) {
                        $retour2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
<input type = "hidden" class = "page_courante" name = "page_courante" value = "' . $categorie . ',' . $langue_pays . ',' . $nb_entree3 . ',' . $type_element . '">
<input type="submit" value="' . ucfirst('' . $nb_entree3 . '') . ' ">
</form>';
                    } else {
                        $retour2 .= '' . $nb_entree3 . ' ';
                    }
                    $nb_entree = 0;
                } else {
                    if (empty($tab_num[0])) {
                        $retour2 .= '... ';
                    }
                    $tab_num[0] = 1;
                }

                $nb_entreeok = 1;
                $nb_entree3++;
            } else {
                $nb_entreeok++;
            }
            $nb_entree++;
            $tabli[$affichage_blog_menu_d_2['pages_menu_id']] = 1;
            $nb_entree2++;
            $nb_entreeb++;
        }
        if ($boucle == $nb_total_mess && $nb_entreeb > $nb_afficher) {
            $retour_pages = '<div id = "numeros_de_page">' . $precedent_lien . '' . $retour2 . '' . $suivant_lien . '</div>';
        }
    }

    $affichage_blog_menu_ctx->closeCursor();
} elseif ($type_element == 2) {
    if (!empty($categorie)) {
        $requete = 'AND blog_categories_messages_categ = :blog_categories_id';
    } else {
        $requete = 'AND blog_categories_messages_categ <> :blog_categories_id';
    }

    $affichage_blog_menu_ctx = $db->prepare('SELECT blog_messages_id, blog_messages_creation, blog_messages_mise_jour, blog_messages_titre_page,
blog_categories_niveau
FROM blog_categories_messages
LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
WHERE blog_messages_etat = :blog_categories_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
' . $requete . '
ORDER BY blog_messages_creation DESC,blog_categories_id
');

    $affichage_blog_menu_ctx->bindValue(':blog_categories_etat', $etat, PDO::PARAM_INT);
    $affichage_blog_menu_ctx->bindValue(':pays_langues_abrege', $langue_pays, PDO::PARAM_STR);
    $affichage_blog_menu_ctx->bindValue(':blog_categories_id', $categorie, PDO::PARAM_INT);

    $affichage_blog_menu_ctx->execute();

    $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

    unset($etat);
    unset($requete);

    $precedent = $page_actuelle - 1;
    $suivant = $page_actuelle + 1;

    if ($nb_afficher == 1) {
        $debut = $page_actuelle;
        $fin = $page_actuelle;
    }

    if ($nb_afficher > 1 && $page_actuelle == 1) {
        $debut = 1;
        $fin = $debut * $nb_afficher;
    } elseif ($nb_afficher > 1 && $page_actuelle != 1) {
        $debut = ($precedent * $nb_afficher) + 1;
        $fin = ($precedent * $nb_afficher) + $nb_afficher;
    }

    $mini = $page_actuelle - 2;
    $maxi = $page_actuelle + 2;

    while ($affichage_blog_menu_d_2 = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC)) {
        $boucle++;
        if (empty($tabli[$affichage_blog_menu_d_2['blog_messages_id']]) OR ($nb_total_mess == 1)) {
            if ($nb_entree2 >= $debut && $nb_entree2 <= $fin) {
                $blog_mess_id = $affichage_blog_menu_d_2['blog_messages_id'];

                $titre_page_mot = ucfirst($affichage_blog_menu_d_2['blog_messages_titre_page']);
                $retour_d .= "<form actions = '' method = 'POST' name = 'formulaire1'>
<input type='hidden' name='donnees' value='$blog_mess_id,$type_element,$langue_pays'/>
<input type='hidden' name='action' value='gestion_pages_modifier'/>
<input type='hidden' name='envoi' value='2'/>
<input type='submit' value='$titre_page_mot'></form>";
            }
            if ($nb_entreeok == $nb_afficher) {
                $niveau_blog = $affichage_blog_menu_d_2['blog_categories_niveau'];
                if ($nb_entree3 == $precedent && $precedent != 0) {
                    $precedent_mot = ucfirst('Précédent');
                    $precedent_lien = "<form class = 'form_numeros_page' name = 'form_numeros_page' action = '' method = 'POST'>
<input type = 'hidden' class = 'page_courante' name = 'page_courante' value = '$categorie,$niveau_blog,$langue_pays,$nb_entree3,$type_element'>
<input type='submit' value='$precedent_mot'>
</form>";
                    unset($precedent_mot);
                }
                if ($nb_entree3 == $suivant && $suivant != 0) {
                    $suivant_mot = ucfirst('Suivant');
                    $suivant_lien = "<form class = 'form_numeros_page' name = 'form_numeros_page' action = '' method = 'POST'>
<input type = 'hidden' class = 'page_courante' name = 'page_courante' value = '$categorie,$niveau_blog,$langue_pays,$nb_entree3,$type_element'>
<input type='submit' value='$suivant_mot'>
</form>";
                    unset($suivant_mot);
                }
                if (($nb_entree >= $mini && $nb_entree <= $maxi) OR ($boucle == $nb_total_mess) OR ($nb_entree == 1)) {
                    if ($page_actuelle != $nb_entree3) {
                        $retour2 .= "<form class = 'form_numeros_page' name = 'form_numeros_page' action = '' method = 'POST'>
<input type = 'hidden' class = 'page_courante' name = 'page_courante' value = '$categorie,$niveau_blog,$langue_pays,$nb_entree3,$type_element'>
<input type='submit' value='$nb_entree3'>
</form>";
                    } else {
                        $retour2 .= "$nb_entree3";
                    }
                    $nb_entree = 0;
                } else {
                    if (empty($tab_num[0])) {
                        $retour2 .= '... ';
                    }
                    $tab_num[0] = 1;
                }

                $nb_entreeok = 1;
                $nb_entree3++;
            } else {
                $nb_entreeok++;
            }
            $nb_entree++;
            $tabli[$affichage_blog_menu_d_2['blog_messages_id']] = 1;
            $nb_entree2++;
            $nb_entreeb++;
        }
        if ($boucle == $nb_total_mess && $nb_entreeb > $nb_afficher) {
            $retour_pages = "<div id = 'numeros_de_page'>$precedent_lien $retour2 $suivant_lien</div>";
        }
    }
}

$affichage_blog_menu_ctx->closeCursor();

unset($nb_entree3);
unset($nb_entreeok);
unset($nb_entree);
unset($nb_total_mess);
unset($boucle);
unset($tab_num);
unset($tabli);
unset($nb_afficher);

$retour_final = "$retour_d";
$retour_final .= "$retour_pages";

echo json_encode($retour_final);