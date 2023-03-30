<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");

$etat = 1;

$retour = '';

$niveau = 1;

$page_courante_categorie = '';
$categorie = 0;

$categorieok = '';
$debut = 0;


$nb_entree = 0;
$nb_entree2 = 1;
$nb_entree3 = 1;
$i=1;
$retour2 = '';
$entree = 0;
$entree2 = 1;
$retour_d = '';

$date_mj_ok = '';
$boucle = 0;

$nb_entreeok = 1;

$precedent_lien = '';
$suivant_lien = '';
$retour_pages = '';

$page_actuelle = 1;
$nb_afficher = 2;

if(!empty($_POST['page_courante_categorie']))
{
    $retour .= $_POST['page_courante_categorie'];
    $page_courante_categorie = ','.$_POST['page_courante_categorie'].'';
    $extraction=explode(',',$_POST['page_courante_categorie']);
    $categorie = $extraction[0];
}

if(!empty($_POST['page_courante']))
{
    $page_courante = explode(',',$_POST['page_courante']);
    $page_actuelle = $page_courante[0];
}

$i = 1;

$langue_pays = $_POST['langue_pays'];
$pages_menu_etat = 1;
$explode_url = explode(',',$_POST['titre_url']);

if(!empty($categorie))
{
    $requete ='AND blog_categories_messages_categ = :blog_categories_id';
    $categorieok = ','.$categorie.'';
}
else
{
    $requete ='AND blog_categories_messages_categ <> :blog_categories_id';
}

$precedent = $page_actuelle-1;
$suivant = $page_actuelle+1;

if($nb_afficher == 1)
{
    $debut = $page_actuelle;
    $fin = $page_actuelle;
}

if($nb_afficher > 1 && $page_actuelle == 1)
{
    $debut = 1;
    $fin = $debut*$nb_afficher;
}
elseif($nb_afficher > 1 && $page_actuelle != 1)
{
    $debut = ($precedent * $nb_afficher)+1;
    $fin = ($precedent * $nb_afficher)+$nb_afficher;
}

$mini =$page_actuelle-2;
$maxi =$page_actuelle+2;

if($_POST['nb_titre'] == 1)
{
    $affichage_blog_menu_ctx = $db->prepare('SELECT blog_messages_id,blog_messages_creation,blog_messages_mise_jour,
    blog_messages_message1_page,blog_messages_url,blog_messages_titre_page,blog_categories_niveau,
    (SELECT COUNT(DISTINCT blog_messages_id) FROM blog_messages) AS nb_ct
    FROM blog_categories_messages
    LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
    LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
    LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
    WHERE blog_messages_etat = :blog_categories_etat AND blog_categories_etat = :blog_categories_etat AND pays_langues_abrege = :pays_langues_abrege
    '.$requete.'
    ORDER BY blog_messages_creation DESC,blog_categories_id');

    $affichage_blog_menu_ctx->bindValue(':blog_categories_etat', $etat, PDO::PARAM_INT);
    $affichage_blog_menu_ctx->bindValue(':pays_langues_abrege', $_POST['langue_pays'], PDO::PARAM_STR);
    $affichage_blog_menu_ctx->bindValue(':blog_categories_id', $categorie, PDO::PARAM_INT);

    $affichage_blog_menu_ctx->execute();

    $nb_total_mess = $affichage_blog_menu_ctx->rowCount();

    unset($etat);
    unset($_POST);

    $retour_d .='<div id = "corps_page_blog"><article>';

    while($affichage_blog_menu_d_2 = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC))
    {
        $boucle++;

        if(empty($tabli[$affichage_blog_menu_d_2['blog_messages_id']]) OR ($nb_total_mess == 1))
        {
            if($nb_entree2 >= $debut && $nb_entree2 <= $fin)
            {
                $date_creation = new Datetime($affichage_blog_menu_d_2['blog_messages_creation']);

                if(!empty($affichage_blog_menu_d_2['blog_messages_mise_jour']))
                {
                    $date_mj = new Datetime($affichage_blog_menu_d_2['blog_messages_mise_jour']);
                    $date_mj_ok = ''.code($traduction_statique_blog[$langue_pays][20]).' : '.$date_mj->format('d-m-Y').'<br/>';
                }
                $retour_d .= '<section class = "blog_section">'.code($traduction_statique_blog[$langue_pays][18]).' : '.$date_creation->format('d-m-Y').'<br/>
                '.$date_mj_ok.'';

                $affichage_message = code_apercu($affichage_blog_menu_d_2['blog_messages_message1_page']);
                $retour_d .='<h2 class="blog_h2"><a href="'.$langue_pays.'/'.$affichage_blog_menu_d_2['blog_messages_url'].'/">'.$affichage_blog_menu_d_2['blog_messages_titre_page'].'</a></h2>
                <p>'.mb_substr($affichage_message, 0, 300,'UTF-8').'</p></section>';
            }

            if($nb_entreeok == $nb_afficher OR $boucle == $nb_total_mess)
            {
                if($nb_entree3 == $precedent && $precedent != 0)
                {
                    $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                    <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$nb_entree3.','.$affichage_blog_menu_d_2['blog_categories_niveau'].''.$categorieok.''.$page_courante_categorie.'">
                    <input type="submit" value="'.ucfirst('Précédent').'">
                    </form>';
                }
                if($nb_entree3 == $suivant && $suivant != 0)
                {
                    $suivant_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                    <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$nb_entree3.','.$affichage_blog_menu_d_2['blog_categories_niveau'].''.$categorieok.''.$page_courante_categorie.'">
                    <input type="submit" value="'.ucfirst('Suivant').'">
                    </form>';
                }
                if(($nb_entree >= $mini && $nb_entree <= $maxi) OR ($boucle == $nb_total_mess) OR ($nb_entree == 1))
                {
                    if($page_actuelle != $nb_entree3)
                    {
                        $retour2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                        <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$nb_entree3.','.$affichage_blog_menu_d_2['blog_categories_niveau'].''.$categorieok.''.$page_courante_categorie.'">
                        <input type="submit" value="'.ucfirst(''.$nb_entree3.'').' ">
                        </form>';
                    }
                    else
                    {
                        $retour2 .= ''.$nb_entree3.' ';
                    }
                    $nb_entree = 0;
                }
                else
                {
                    if(empty($tab_num[0]))
                    {
                        $retour2 .= '... ';
                    }
                $tab_num[0] = 1;
                }

                $nb_entreeok = 1;
                $nb_entree3++;
            }
            else
            {
                $nb_entreeok++;
            }
            $nb_entree++;
            $tabli[$affichage_blog_menu_d_2['blog_messages_id']] = 1;
            $nb_entree2++;
        }
        if($boucle == $nb_total_mess && $nb_entree3 > 1)
        {
            $retour_pages = '<div id = "numeros_de_page">'.$precedent_lien.''.$retour2.''.$suivant_lien.'</div>';
        }
    }
    $retour_d .= $retour_pages;
}
else
{
    $affichage_blog_menu = $db->prepare('SELECT blog_messages_titre_meta, blog_messages_description_meta, blog_messages_titre_page, blog_messages_message1_page, blog_messages_creation,
    blog_categories_nom, blog_categories_messages_mess, blog_categories_messages_categ, blog_messages_id, blog_messages_mise_jour,blog_messages_commentaires_commentaire,
    blog_messages_commentaires_date,blog_messages_commentaires_id,blog_messages_commentaires_pseudo
    FROM blog_categories_messages
    LEFT JOIN blog_messages ON blog_categories_messages_mess = blog_messages_id
    LEFT JOIN blog_categories ON blog_categories_messages_categ = blog_categories_id
    LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
    LEFT JOIN blog_messages_commentaires ON blog_messages_commentaires_blog_messages = blog_messages_id
    WHERE blog_messages_url = :blog_messages_url AND pays_langues_abrege = :pays_langues_abrege
    ORDER BY blog_messages_commentaires_date DESC');

    $affichage_blog_menu->bindParam(':blog_messages_url', $_POST['titre_url'], PDO::PARAM_STR);
    $affichage_blog_menu->bindParam(':pays_langues_abrege', $langue_pays, PDO::PARAM_STR);

    $affichage_blog_menu->execute();

    $nb_total_mess = $affichage_blog_menu->rowCount();
    
    $commentaires = '';

   while($affichage_blog_menu_d = $affichage_blog_menu->fetch(PDO::FETCH_ASSOC))
   {
       $date_creation = new Datetime($affichage_blog_menu_d['blog_messages_creation']);
       if(!empty($affichage_blog_menu_d['blog_messages_mise_jour']))
       {
           $date_mj = new Datetime($affichage_blog_menu_d['blog_messages_mise_jour']);
           $date_mj_ok = ''.code($traduction_statique_blog[$langue_pays][20]).' : '.$date_mj->format('d-m-Y').'<br/>';
       }
       else
       {
           $date_mj_ok = '';
       }

       $titre_page = $affichage_blog_menu_d['blog_messages_titre_page'];
       $message_page = $affichage_blog_menu_d['blog_messages_message1_page'];
       if(empty($tableau_blog[$affichage_blog_menu_d['blog_messages_id']]))
       {
           $retour_d .= '<div id = "corps_page_blog">
           <article><section class = "blog_section">'.code(ucfirst($traduction_statique_blog[$langue_pays][18])).' : '.$date_creation->format('d-m-Y').'<br/>
           '.$date_mj_ok.'
           '.code(ucfirst($traduction_statique_blog[$langue_pays][19])).' :';
           $retour_d .= ' <div class="blog_categorie">'.ucfirst($affichage_blog_menu_d['blog_categories_nom']).'</div>
           <h2 class = "titre2">'.code($titre_page).'</h2><div class="texte">'.code($message_page).'</div></section></article></div>';
           $tableau_blog[$affichage_blog_menu_d['blog_messages_id']] = 1;
       }
       $boucle++;
       if(empty($tabli[$affichage_blog_menu_d['blog_messages_commentaires_id']]) OR ($nb_total_mess == 1))
       {
           if($nb_entree2 >= $debut && $nb_entree2 <= $fin)
           {
               $date_creation_com = new Datetime($affichage_blog_menu_d['blog_messages_commentaires_date']);

               $commentaires .= '<section class = "blog_section">'.code($traduction_statique_blog[$langue_pays][18]).' : '.$date_creation->format('d-m-Y').'<br/>';

               $affichage_message = code_apercu($affichage_blog_menu_d['blog_messages_commentaires_commentaire']);
               $commentaires .='<h2 class="blog_h2">'.$affichage_blog_menu_d['blog_messages_commentaires_pseudo'].'</a></h2>
               <p>'.$affichage_message.'</p></section>';
           }
           $retour_d .= '*'.$nb_total_mess.' '.$nb_entreeok.' '.$mini.' '.$maxi.' '.$nb_entree3.' '.$boucle.'*<br/>';
           if($nb_entreeok == $nb_afficher OR $nb_total_mess == $boucle)
           {
               if($nb_entree3 == $precedent && $precedent != 0)
               {
                   $precedent_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                   <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$nb_entree3.','.$page_courante_categorie.'">
                   <input type="submit" value="'.ucfirst('Précédent').'">
                   </form>';
               }
               if($nb_entree3 == $suivant && $suivant != 0)
               {
                   $suivant_lien = '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                   <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$nb_entree3.','.$page_courante_categorie.'">
                   <input type="submit" value="'.ucfirst('Suivant').'">
                   </form>';
               }
               if(($nb_entree >= $mini && $nb_entree <= $maxi) OR ($boucle == $nb_total_mess) OR ($nb_entree == 1))
               {
                   if($page_actuelle != $nb_entree3)
                   {
                       $retour2 .= '<form class = "form_numeros_page" name = "form_numeros_page" action = "" method = "POST">
                       <input type = "hidden" class = "page_courante" name = "page_courante" value = "'.$nb_entree3.','.$page_courante_categorie.'">
                       <input type="submit" value="'.ucfirst(''.$nb_entree3.'').' ">
                       </form>';
                   }
                   else
                   {
                       $retour2 .= ''.$nb_entree3.' ';
                   }
                   $nb_entree = 0;
               }
               else
               {
                   if(empty($tab_num[0]))
                   {
                       $retour2 .= '... ';
                   }
                   $tab_num[0] = 1;
               }

               $nb_entreeok = 1;
               $nb_entree3++;
           }
           else
           {
               $nb_entreeok++;
           }
           $nb_entree++;
           $tabli[$affichage_blog_menu_d['blog_messages_commentaires_id']] = 1;
           $nb_entree2++;
       }
       if($boucle == $nb_total_mess && $nb_entree3 > 1)
       {
           $retour_pages = '<div id = "numeros_de_page">'.$precedent_lien.''.$retour2.''.$suivant_lien.'</div>';
       }
   }
   $formulaire = '<form method="post" action="" name="formulaire_ajout_page">
   <label for="pages_menu_url">Pseudo</label><input type="text" size = "50" maxlenght="100" id="pages_menu_url" name="pages_menu_url"> (Max 100 caractères)<br/>
   <label for="description_meta">Votre commentaire</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta"></textarea> (Max 300 caractères)<br/>
   <input type="hidden" name="action" value="gestion_pages_ajout" />
   <input type="submit" name="gestion_pages_ajout" value="Valider" />
   </form>';

   $retour_d .= $formulaire .= $commentaires .= $retour_pages;
}

unset($boucle);

echo json_encode($retour_d); // il n'y a plus qu'à convertir en JSON
?>