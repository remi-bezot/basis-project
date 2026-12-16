<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();

/* veillez bien à vous connecter à votre base de données */

//$term = $_POST['search'];

$array = filetotab("../../fichier.txt");

/* veillez bien à vous connecter à votre base de données */

//$term = $_POST['search'];

$etat = 1;

$retour = '';

$nb_afficher = 1;

$page_courante = 1;

if (!empty($_POST['page_courante'])) {
    $page_courante = $_POST['page_courante'];
}

if ($_POST['type_element'] == 1) {

    $requete = $db->prepare('SELECT pages_menu_id FROM pages_menu
LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
WHERE pages_menu_langue_pays = (SELECT pays_langues_id FROM pays_langues
WHERE pays_langues_langue = :pays_langues_langue AND pays_langues_pays = :pays_langues_pays) AND (pages_menu_url <> :pages_menu_url
OR pages_menu_fichier <> pages_menu_url)'); // j'effectue ma requête SQL grâce au mot-clé LIKE

    $requete->bindParam(':pays_langues_langue', $_POST['langues'], PDO::PARAM_STR);
    $requete->bindParam(':pays_langues_pays', $_POST['pays'], PDO::PARAM_STR);
    $requete->bindParam(':pages_menu_url', $vide, PDO::PARAM_STR);

    $requete->execute();

    $count = $requete->rowCount();

    $requete->closeCursor(); // Termine le traitement de la requête

    $debut = ($page_courante - 1) * $nb_afficher;

    $pages_totales = ceil($count / $nb_afficher);

    $vide = '';
    $requete = $db->prepare('SELECT pays_langues_abrege,pages_menu_url,pages_menu_titre_page,pages_menu_titre_page FROM pages_menu
LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
WHERE pages_menu_langue_pays = (SELECT pays_langues_id FROM pays_langues
WHERE pays_langues_langue = :pays_langues_langue AND pays_langues_pays = :pays_langues_pays) AND (pages_menu_url <> :pages_menu_url
OR pages_menu_fichier <> pages_menu_url)
LIMIT ' . $debut . ',' . $nb_afficher . ''); // j'effectue ma requête SQL grâce au mot-clé LIKE

    $requete->bindParam(':pays_langues_langue', $_POST['langues'], PDO::PARAM_STR);
    $requete->bindParam(':pays_langues_pays', $_POST['pays'], PDO::PARAM_STR);
    $requete->bindParam(':pages_menu_url', $vide, PDO::PARAM_STR);

    $requete->execute();

//$count = $requete->rowCount();
//$array = array(); // on créé le tableau

    while ($donnee = $requete->fetch(PDO::FETCH_ASSOC)) { // on effectue une boucle pour obtenir les données
        //  array_push($array, $donnee['nom_commune']); // et on ajoute celles-ci à notre tableau
        if ($_POST['type_element'] == 1) {
            $retour .= '<a class="lien" href="' . $_POST['racine'] . '/' . $donnee['pays_langues_abrege'] . '/' . $donnee['pages_menu_url'] . '">' . $donnee['pages_menu_titre_page'] . '</a><br>';
        }
    }

    for ($i = 1; $i <= $pages_totales; $i++) {
        if ($i == $page_courante) {
            $retour .= $i . ' ';
        } else {
            $retour .= '<a class = "numeros_page" href="' . $i . '">' . $i . '</a> ';
        }
    }
} elseif ($_POST['type_element'] == 2) {
    $langue_pays = $_POST['langue_pays'];
    $pages_menu_etat = 1;
    $explode_url2 = explode(',', $_POST['titre_url']);

    $url = $explode_url2[0];
    $explode_url = explode('/', $explode_url2[0]);
    $categorieok = '';
    $limitation = '';
    $debut = 0;
    $categorie_req = '';
    $vi = 0;
    $variableok = '';
    $liste_sous_categorie = '';
    $page_actuelle = 1;

    $nb_entree = 0;
    $nb_entree_haut = 0;
    $nb_total = 0;
    $nb_total_haut = 0;
    $nb_totalok = 0;
    $nb_totalok_haut = 0;
    $nb_totalok_haut2 = 1;
    $i = 1;
    $nb_entreeoui = 1;
    $retour2 = '';
    $debut = 0;
    $entree = 0;
    $entree2 = 1;

    $boucle = 0;
    $boucle2 = 0;
    $entreeok = 1;
    $depart = 0;

    $nb_val = 0;

    $date_mj_ok = '';

    /*
      $_POST['page_courante_categorie'] --> clic sur la catégorie principale : remise à 0 des pages et limites
      $_POST['page_courante_sous_categorie'] --> clic sur la sous catégorie : remise à 0 des pages et limites et récupération catégorie principale
      $_POST['page_courante'] --> clic sur le numéro de page si pas de clic sur catégorie explode 3 vide / si clic catégorie explode 3 pas vide /
      si clic sous categ explode 3 est catégorie et explode 4 est sous categorie
      par défaut on affiche toutes les catégories et les sous catégories
     */
//$nb_afficher = 2;
//$page_courante = 1;
    if (!empty($_POST['page_courante_categorie'])) {
        $extraction = explode(',', $_POST['page_courante_categorie']);
    } elseif (!empty($_POST['page_courante'])) {
        $extraction = explode(',', $_POST['page_courante']);
    }

    if (!empty($_POST['page_courante_categorie']) OR !empty($explode_url[1]) OR (!empty($_POST['page_courante']) && !empty($extraction[3]))) {
        if (!empty($_POST['page_courante_categorie'])) {
            $categorie = $extraction[0];
            $requete_categorie1 = 'AND blog_categories_messages_categ = :blog_categories_id';
            $categorieok = ',' . $extraction[0] . '';
        } elseif (!empty($explode_url[1]) && empty($_POST['page_courante'])) {
            $requete_categorie1 = 'AND blog_categories_nom_url = :blog_categories_id';
            $categorie = $explode_url[1];
            $url = $explode_url[0];
        } elseif (!empty($extraction[3])) {
            $debut = $extraction[0];
            $fin = $extraction[1];
            $limitation = 'LIMIT ' . $debut . ',' . $fin . '';
            $page_actuelle = $extraction[2];
            $categorieok = ',' . $extraction[3] . '';
            $categorie = $extraction[3];
            $requete_categorie1 = 'AND blog_categories_messages_categ = :blog_categories_id';
            $script1 = 1;
        }

        $affichage_blog_menu_categ = $db->prepare('SELECT blog_sous_categories_nom,blog_categories_id,blog_sous_categories_messages_mess,blog_sous_categories_id,
blog_categories_messages_categ,blog_categories_messages_mess
FROM blog_sous_categories
LEFT JOIN blog_sous_categories_messages ON blog_sous_categories_messages_sous_categ = blog_sous_categories_id
LEFT JOIN blog_messages ON blog_messages_categorie = blog_sous_categories_categorie_principale
LEFT JOIN blog_categories ON blog_sous_categories_categorie_principale = blog_categories_id
LEFT JOIN blog_categories_messages ON blog_sous_categories_categorie_principale = blog_categories_messages_categ
LEFT JOIN pays_langues ON pays_langues_id = blog_sous_categories_langues_pays
WHERE blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
' . $requete_categorie1 . '
ORDER BY blog_sous_categories_id
');

        $affichage_blog_menu_categ->bindValue(':blog_categories_etat', $pages_menu_etat, PDO::PARAM_INT);
        $affichage_blog_menu_categ->bindValue(':pays_langues_abrege', $_POST['langue_pays'], PDO::PARAM_STR);

        if (!empty($explode_url[1])) {
            $affichage_blog_menu_categ->bindValue(':blog_categories_id', $categorie, PDO::PARAM_STR);
        } else {
            $affichage_blog_menu_categ->bindValue(':blog_categories_id', $categorie, PDO::PARAM_INT);
        }
        $script1 = 1;
    } elseif (!empty($_POST['page_courante']) && !empty($extraction[4])) {
        $extraction = explode(',', $_POST['page_courante']);
        $debut = $extraction[0];
        $fin = $extraction[1];
        $limitation = 'LIMIT ' . $debut . ',' . $fin . '';
        $page_actuelle = $extraction[2];
//3 categorie
//4  sous categorie
        if (!empty($extraction[4])) {
            $categorie = $extraction[3];
            $sous_categorie = $extraction[4];
            $requete_categorie1 = 'AND blog_categories_messages_categ = :blog_categories_id AND blog_sous_categories_messages_sous_categ = :blog_sous_categories_messages_sous_categ';
            $script1 = 2;
        }

        $affichage_blog_menu_categ = $db->prepare('SELECT blog_sous_categories_nom,blog_categories_id,blog_sous_categories_messages_mess,blog_sous_categories_id,
blog_categories_messages_categ,blog_categories_messages_mess
FROM blog_sous_categories
LEFT JOIN blog_sous_categories_messages ON blog_sous_categories_messages_sous_categ = blog_sous_categories_id
LEFT JOIN blog_messages ON blog_messages_categorie = blog_sous_categories_categorie_principale
LEFT JOIN blog_categories ON blog_sous_categories_categorie_principale = blog_categories_id
LEFT JOIN blog_categories_messages ON blog_sous_categories_categorie_principale = blog_categories_messages_categ
LEFT JOIN pays_langues ON pays_langues_id = blog_sous_categories_langues_pays
WHERE blog_sous_categories_etat = :blog_sous_categories_etat AND pays_langues_abrege = :pays_langues_abrege
' . $requete_categorie1 . '
ORDER BY blog_sous_categories_id
');

        $affichage_blog_menu_categ->bindValue(':blog_sous_categories_etat', $pages_menu_etat, PDO::PARAM_INT);
        $affichage_blog_menu_categ->bindValue(':pays_langues_abrege', $_POST['langue_pays'], PDO::PARAM_STR);

        if (!empty($extraction[3]) OR !empty($extraction[4])) {
            $affichage_blog_menu_categ->bindValue(':blog_categories_id', $categorie, PDO::PARAM_INT);
        }
        if (!empty($extraction[4])) {
            $affichage_blog_menu_categ->bindValue(':blog_sous_categories_messages_sous_categ', $sous_categorie, PDO::PARAM_INT);
        }
    } else {
        if (!empty($_POST['page_courante'])) {
            $extraction = explode(',', $_POST['page_courante']);
            $debut = $extraction[0];
            $fin = $extraction[1];
            $limitation = 'LIMIT ' . $debut . ',' . $fin . '';
            $page_actuelle = $extraction[2];
        }

        $affichage_blog_menu_categ = $db->prepare('SELECT blog_categories_messages_mess,blog_categories_id
FROM blog_categories_messages
LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
WHERE blog_messages_etat = :blog_categories_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
ORDER BY blog_messages_creation DESC,blog_categories_id
');

        $affichage_blog_menu_categ->bindValue(':blog_categories_etat', $pages_menu_etat, PDO::PARAM_INT);
        $affichage_blog_menu_categ->bindValue(':pays_langues_abrege', $_POST['langue_pays'], PDO::PARAM_STR);

        $script1 = 1;
    }

    $affichage_blog_menu_categ->execute();

    $nb_total_mess_categ = $affichage_blog_menu_categ->rowCount();

//$affichage_blog_menu_categ->debugDumpParams();

    if ($nb_total_mess_categ != 0) {
        while ($affichage_blog_menu_categ_d = $affichage_blog_menu_categ->fetch(PDO::FETCH_ASSOC)) {

            if (!empty($explode_url[1]) && empty($_POST['page_courante'])) {
                $categorie = $affichage_blog_menu_categ_d['blog_categories_id'];
                $categorieok = ',' . $affichage_blog_menu_categ_d['blog_categories_id'] . '';
            }

//categorie uniquement
//categorie et sous categorie
            if (!empty($_POST['page_courante_categorie']) OR (!empty($explode_url[1])) OR (!empty($_POST['page_courante']) && !empty($extraction[3]))) {
                if (empty($tableau_sous_categories[$affichage_blog_menu_categ_d['blog_sous_categories_id']])) {
                    $liste_sous_categorie .= '<a href ="" class = "liste_categorie">' . $affichage_blog_menu_categ_d['blog_sous_categories_nom'] . '</a><br>';
                }
                if ($vi == 0) {
                    if (empty($tableau_sous_categories[$affichage_blog_menu_categ_d['blog_sous_categories_id']])) {
                        $variableok .= '' . $affichage_blog_menu_categ_d['blog_sous_categories_messages_mess'] . '';
                        $tableau_sous_categories[$affichage_blog_menu_categ_d['blog_sous_categories_id']] = 1;
                    }
                    $vi++;
                } else {
                    if (empty($tableau_sous_categories[$affichage_blog_menu_categ_d['blog_sous_categories_messages_mess']])) {
                        $variableok .= ',' . $affichage_blog_menu_categ_d['blog_sous_categories_messages_mess'] . '';
                        $tableau_sous_categories[$affichage_blog_menu_categ_d['blog_sous_categories_id']] = 1;
                    }
                }
            } elseif ($script1 == 1) {

                if (empty($tableau_sous_categories[$affichage_blog_menu_categ_d['blog_categories_id']])) {
//$liste_sous_categorie .= '<a href ="" class = "liste_categorie">'.$affichage_blog_menu_categ_d['blog_sous_categories_nom'].'</a><br>';
                }
                if ($vi == 0) {
                    $variableok .= '' . $affichage_blog_menu_categ_d['blog_categories_messages_mess'] . '';
                    $vi++;
                } else {
                    $variableok .= ',' . $affichage_blog_menu_categ_d['blog_categories_messages_mess'] . '';
                }
            }
        }
    }

    if ($script1 == 1 OR $script1 == 2) {
        $categorie_req = 'AND blog_categories_messages_mess IN (' . $variableok . ')';
    }
    /*
      elseif($script1 == 2)
      {
      $categorieok = ','.$categorie.'';
      }
     */
    $affichage_blog_menu_ct = $db->prepare('SELECT blog_messages_id,blog_categories_messages_categ
FROM blog_categories_messages
LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
WHERE blog_messages_etat = :blog_categories_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
' . $categorie_req . '
ORDER BY blog_messages_creation DESC,blog_categories_id
');

    $affichage_blog_menu_ct->bindValue(':blog_categories_etat', $pages_menu_etat, PDO::PARAM_INT);
    $affichage_blog_menu_ct->bindValue(':pays_langues_abrege', $_POST['langue_pays'], PDO::PARAM_STR);
//$affichage_blog_menu_ct->bindValue(':blog_categories_id', $categorie, PDO::PARAM_INT);

    $affichage_blog_menu_ct->execute();

//$affichage_blog_menu_ct->debugDumpParams();

    $mini = $page_actuelle - 2;
    $maxi = $page_actuelle + 2;

    $nb_total_mess = $affichage_blog_menu_ct->rowCount();

//$retour = $nb_total_mess;
//$pages_totales=ceil($nb_total_mess/$nb_afficher);
    $i = 1;

    while ($affichage_blog_menu_d_2 = $affichage_blog_menu_ct->fetch(PDO::FETCH_ASSOC)) {
        $boucle2++;

        if (empty($tabl[$affichage_blog_menu_d_2['blog_messages_id']]) OR ($nb_total_mess == $boucle2)) {
//$retour.= ''.$entree.' '.$boucle.' '.$boucle2.'<br>';
            if ($entree == $nb_afficher && ($nb_total_mess != $boucle)) {
                $moinsun = $entree2 - 1;
                $plusun = $entree2 + 1;
                if ($moinsun == 0) {
                    $depart = 0;
                } else {
                    $depart = $tablo[$moinsun];
                }
                $tablo[$entree2] = $boucle;

                $minimoins = $mini - 1;
                $maxiplus = $maxi + 1;

                if ($entree2 >= $minimoins && $entree2 <= $maxiplus OR $entree2 == 1 OR $entree2 == $nb_total_mess) {
                    $tableau_depart[$entree2] = $depart;
                    $tableau_final[$entree2] = $boucle;
                }

                $page_precedente = $page_actuelle - 1;
                if ($entree2 == $page_precedente && $page_actuelle != 1) {
                    $precedent = '<a class = "numeros_page" href="' . $tableau_depart[$page_precedente] . ',' . $boucle . ',' . $entree2 . '' . $categorieok . '">Précédent </a>';
                }
                $page_suivante = $page_actuelle + 1;

                if ($entree2 == $page_suivante) {
                    $suivant = '<a class = "numeros_page" href="' . $tableau_depart[$page_suivante] . ',' . $boucle . ',' . $entree2 . '' . $categorieok . '"> Suivant</a>';
                }

                if (($entree2 >= $mini && $entree2 <= $maxi) OR ($entree2 == 1)) {
                    if ($page_actuelle != $entree2) {
                        $retour2 .= '<a class = "numeros_page" href="' . $depart . ',' . $boucle . ',' . $entree2 . '' . $categorieok . '">' . $entree2 . ' </a>';
                    } else {
                        $retour2 .= '' . $entree2 . ' ';
                    }
                } else {
                    if (empty($bat[0])) {
                        $retour2 .= ' ... ';
                        $bat[0] = 1;
                    }
                }
                $entree = 0;
                $entree2++;
            }
            if ($nb_total_mess == $boucle2) {
                $derniere_page = $boucle2;
                $moinsun = $entree2 - 1;
                if ($moinsun == 0) {
                    $depart = 0;
                } else {
                    $depart = $tablo[$moinsun];
                }

                if ($entree2 > 1) {
                    if ($page_actuelle != $entree2) {
                        $retour2 .= '<a class = "numeros_page" href="' . $depart . ',' . $boucle2 . ',' . $entree2 . '' . $categorieok . '">' . $entree2 . '</a>';
                    } else {
                        $retour2 .= '' . $entree2 . ' ';
                    }
                } else {
                    $retour2 = '';
                }
            }

            $tabl[$affichage_blog_menu_d_2['blog_messages_id']] = 1;
            $entree++;
        }
        $boucle++;
    }

    $affichage_blog_menu_ct->closeCursor();

    $affichage_blog_menu = $db->prepare('SELECT blog_messages_titre_meta, blog_messages_description_meta, blog_messages_titre_page, blog_messages_message1_page, blog_messages_creation,
blog_categories_nom, blog_messages_url, blog_categories_messages_mess, blog_categories_messages_categ,blog_messages_id, blog_messages_mise_jour,blog_categories_id
FROM blog_categories_messages
LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
WHERE blog_messages_etat = :blog_categories_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
' . $categorie_req . '
ORDER BY blog_messages_creation DESC,blog_categories_id ' . $limitation . '
');

    $affichage_blog_menu->bindValue(':blog_categories_etat', $pages_menu_etat, PDO::PARAM_INT);
    $affichage_blog_menu->bindValue(':pays_langues_abrege', $_POST['langue_pays'], PDO::PARAM_STR);
//$affichage_blog_menu->bindValue(':blog_categories_id', $categorie, PDO::PARAM_INT);


    $affichage_blog_menu->execute();

    $count3 = $affichage_blog_menu->rowCount();

    $tableau_mess = array();

    while ($affichage_blog_menu_d = $affichage_blog_menu->fetch(PDO::FETCH_ASSOC)) {
        $nb_total++;
        if (empty($tableau_mess[$affichage_blog_menu_d['blog_messages_id']])) {
            if (!empty($tableau_fin)) {
                $retour .= $tableau_fin[0];
                unset($tableau_fin);
                if ($nb_entree == $nb_afficher) {
                    break;
                }
            }
            $date_creation = new Datetime($affichage_blog_menu_d['blog_messages_creation']);

            if (!empty($affichage_blog_menu_d['blog_messages_mise_jour'])) {
                $date_mj = new Datetime($affichage_blog_menu_d['blog_messages_mise_jour']);
                $date_mj_ok = '' . code($array[$langue_pays][33]) . ' : ' . $date_mj->format('d-m-Y') . '<br>';
            }
//if($nb_val == 1)
//{
            $retour .= '<section class = "blog_section">' . code($array[$langue_pays][31]) . ' : ' . $date_creation->format('d-m-Y') . '<br>
' . $date_mj_ok . '
' . code(ucfirst($array[$langue_pays][32])) . ' :';
//}
            $tableau_mess[$affichage_blog_menu_d['blog_messages_id']] = $affichage_blog_menu_d['blog_messages_id'];
        }
        $retour .= ' <div class="blog_categorie"><a class="mot_categorie" href="' . $affichage_blog_menu_d['blog_categories_id'] . '">' . ucfirst($affichage_blog_menu_d['blog_categories_nom']) . '</a></div>';
        $nb_val++;

//if($nb_val == $count)
//{
        if (empty($tableau_fin[0]) && ($nb_val != $count3)) {
            $affichage_message = code_apercu($affichage_blog_menu_d['blog_messages_message1_page']);
            $tableau_fin[0] = '<h2 class="blog_h2"><a href="' . $langue_pays . '/' . $url . '/' . $affichage_blog_menu_d['blog_messages_url'] . '/">' . $affichage_blog_menu_d['blog_messages_titre_page'] . '</a></h2>
<p>' . mb_substr($affichage_message, 0, 300, 'UTF-8') . '</p></section>';
        } elseif ($nb_val == $count3) {
            $affichage_message = code_apercu($affichage_blog_menu_d['blog_messages_message1_page']);
            $retour .= '<h2 class="blog_h2"><a href="' . $langue_pays . '/' . $url . '/' . $affichage_blog_menu_d['blog_messages_url'] . '/">' . $affichage_blog_menu_d['blog_messages_titre_page'] . '</a></h2>
<p>' . mb_substr($affichage_message, 0, 300, 'UTF-8') . '</p></section>';
        }

        if (empty($tableau_ct[$affichage_blog_menu_d['blog_messages_id']])) {
            $tableau_ct[$affichage_blog_menu_d['blog_messages_id']] = 1;
            $nb_entree++;
        }
    }

    if (empty($precedent)) {
        $precedent = '';
    }

    if (empty($suivant) OR $page_actuelle == $derniere_page) {
        $suivant = '';
    }
    if ($liste_sous_categorie != '') {
        $liste_sous_categories = '<div id = "liste_categories">' . $liste_sous_categorie . '</div>';
    } else {
        $liste_sous_categories = '';
    }
    $liste_sections = '<div id = "liste_sections">' . $retour . '</div>';
    $numeros_de_page = '<div id = "numeros_de_page">' . $precedent . '' . $retour2 . '' . $suivant . '</div>';
    $donnees_totales = $liste_sous_categories .= $liste_sections .= $numeros_de_page;
}

echo json_encode($donnees_totales); // il n'y a plus qu'à convertir en JSON