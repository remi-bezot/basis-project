<?php
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';

switch($action)
{
    case "gestion_traduction":
        echo'
        <form method="post" action="" name="formulaire">
        <input type="hidden" name="action" value="creer_traduction" />
        <input type="submit" name="creer_traduction" value="Créer une traduction pour une seule langue" />
        </form>
        <form method="post" action="" name="formulaire1">
        <input type="hidden" name="action" value="traduire" />
        <input type="submit" name="traduire" value="Traduire à partir d\'une langue de base" />
        </form>
        <form method="post" action="" name="formulaire2">
        <input type="hidden" name="action" value="desactiver_langue_pays" />
        <input type="submit" name="desactiver_langue_pays" value="Gestions des langues et pays" />
        </form>
        <form method="post" action="" name="formulaire3">
        <input type="hidden" name="action" value="export_traduction" />
        <input type="submit" name="export_traduction" value="Exporter les traductions dans un fichier" />
        </form>
        <form method="post" action="" name="formulaire_retour">
        <input type="submit" name="retour_general" value="Retour menu principal" />
        </form>';
    break;
    case "creer_traduction":
        $title = 'Créer une traduction';
        echo'<form class = "choix_type_batiment" method = "POST">
        <form method="post" action="" name="formulaire_retour">
        <input type="submit" name="retour_general" value="Retour menu principal" />
        </form>';
    break;
    case 'traduire':
    break;
    case "export_traduction":
        $traduction_statique = $db->prepare('SELECT pays_langues_abrege,
            traduction_statique_mot_cle,traduction_statique_traduction
            FROM traduction_statique
            LEFT JOIN pays_langues ON pays_langues_id = traduction_statique_langue_pays
            ORDER BY traduction_statique_langue_pays,traduction_statique_id');

        $traduction_statique->execute();
        while($traduction_statique_d = $traduction_statique->fetch(PDO::FETCH_ASSOC))
        {
            $array[''.$traduction_statique_d['pays_langues_abrege'].''][$traduction_statique_d['traduction_statique_mot_cle']] = $traduction_statique_d['traduction_statique_traduction'];
        }
        $traduction_statique->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "fichier.txt");
            unset($array);
        }
        $admin_traduction = $db->prepare('SELECT pays_langues_abrege,
            traduction_admin_mot_cle,traduction_admin_traduction
            FROM traduction_admin
            LEFT JOIN pays_langues ON pays_langues_id = traduction_admin_langue_pays
            ORDER BY traduction_admin_langue_pays,traduction_admin_id');
        $admin_traduction->execute();
        while($admin_traduction_d = $admin_traduction->fetch(PDO::FETCH_ASSOC))
        {
            $array[''.$admin_traduction_d['pays_langues_abrege'].''][$admin_traduction_d['traduction_admin_mot_cle']] = $admin_traduction_d['traduction_admin_traduction'];
        }
        $admin_traduction->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "admin_traduction.txt");
            unset($array);
        }
        $traduction_statique_blog = $db->prepare('SELECT pays_langues_abrege,
            traduction_statique_blog_mot_cle,traduction_statique_blog_traduction
            FROM traduction_statique_blog
            LEFT JOIN pays_langues ON pays_langues_id = traduction_statique_blog_langue_pays
            ORDER BY traduction_statique_blog_mot_cle,traduction_statique_blog_langue_pays');
        $traduction_statique_blog->execute();
        while($traduction_statique_blog_d = $traduction_statique_blog->fetch(PDO::FETCH_ASSOC))
        {
            $array[''.$traduction_statique_blog_d['pays_langues_abrege'].''][$traduction_statique_blog_d['traduction_statique_blog_mot_cle']] = $traduction_statique_blog_d['traduction_statique_blog_traduction'];
        }
        $traduction_statique_blog->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "traduction_statique_blog.txt");
            unset($array);
        }
        $traduction_statique_pages = $db->prepare('SELECT pays_langues_abrege,
            traduction_statique_site_mot_cle,traduction_statique_site_traduction
            FROM traduction_statique_site
            LEFT JOIN pays_langues ON pays_langues_id = traduction_statique_site_langue_pays
            ORDER BY traduction_statique_site_mot_cle,traduction_statique_site_langue_pays');
        $traduction_statique_pages->execute();

        while($traduction_statique_pages_datas = $traduction_statique_pages->fetch(PDO::FETCH_ASSOC))
        {
            $array[''.$traduction_statique_pages_datas['pays_langues_abrege'].''][$traduction_statique_pages_datas['traduction_statique_site_mot_cle']] = $traduction_statique_pages_datas['traduction_statique_site_traduction'];
        }
        $traduction_statique_pages->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "traduction_statique_site.txt");
            unset($array);
        }
        $traduction_statique_contact = $db->prepare('SELECT pays_langues_abrege,
            traduction_statique_contact_mot_cle,traduction_statique_contact_traduction
            FROM traduction_statique_contact
            LEFT JOIN pays_langues ON pays_langues_id = traduction_statique_contact_langue_pays
            ORDER BY traduction_statique_contact_mot_cle,traduction_statique_contact_langue_pays');
        $traduction_statique_contact->execute();
        while($traduction_statique_contact_d = $traduction_statique_contact->fetch(PDO::FETCH_ASSOC))
        {
            $array[''.$traduction_statique_contact_d['pays_langues_abrege'].''][$traduction_statique_contact_d['traduction_statique_contact_mot_cle']] = $traduction_statique_contact_d['traduction_statique_contact_traduction'];
        }
        $traduction_statique_contact->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "traduction_statique_contact.txt");
            unset($array);
        }
        $pays_langues_etat = 1;
        $admin_pays_langues = $db->prepare('SELECT pays_langues_abrege
            FROM pays_langues
            WHERE pays_langues_etat = :pays_langues_etat
            ORDER BY pays_langues_langue,pays_langues_pays');
        $admin_pays_langues->bindValue(':pays_langues_etat', $pays_langues_etat, PDO::PARAM_INT);
        $admin_pays_langues->execute();
        while($admin_pays_langues_d = $admin_pays_langues->fetch(PDO::FETCH_ASSOC))
        {
            $array[$admin_pays_langues_d['pays_langues_abrege']] = $admin_pays_langues_d['pays_langues_abrege'];
        }
        $admin_pays_langues->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "langues_pays.txt");
            unset($array);
        }
        echo'
        <form method="post" action="" name="formulaire">
        <input type="hidden" name="action" value="creer_postes" />
        <input type="submit" name="creer_postes" value="Créer un poste" />
        </form>';
        $vide = '';
        $fichiers_includes = $db->prepare('SELECT pays_langues_abrege,
            pages_menu_url,pages_menu_fichier
            FROM pages_menu
            LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
            WHERE pages_menu_fichier <> :pages_menu_fichier');
        $fichiers_includes->bindValue(':pages_menu_fichier', $vide, PDO::PARAM_STR);
        $fichiers_includes->execute();
        while($fichiers_includes_d = $fichiers_includes->fetch(PDO::FETCH_ASSOC))
        {
            $array[$fichiers_includes_d['pays_langues_abrege']][$fichiers_includes_d['pages_menu_url']] = $fichiers_includes_d['pages_menu_fichier'];
        }
        $fichiers_includes->closeCursor();
        if(!empty($array))
        {
            tabtofile($array, "fichiers_includes.txt");
            unset($array);
        }
    break;
}