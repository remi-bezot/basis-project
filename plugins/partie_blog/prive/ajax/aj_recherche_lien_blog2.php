<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales_prive.php';
$db = PDO2::getInstance();

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");
$tableau_configuration_blog['commentaires_activation']=1;

$plugin_id=$_POST['plugin_id'];

$_POST['nb_titre'] = 1;
$retour = '';

$categorie = 0;

$debut = 0;

$titre_url = $_POST['titre_url'];
$explode_url = explode(',',$titre_url);
$langue_pays_abrege=$_POST['langue_pays_abrege'];

$nb_entreeok = 1;

$page_actuelle = 1;
$nb_afficher = 2;
$niveau_courant = 1;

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
    $niveau_courant = $page_courante[0];
}

$pages_menu_etat = 1;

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

if($_POST['nb_titre'] == 1)
{
    /*
    $blog=new Blog;
        $blog->setLanguePaysAbrege($langue_pays_abrege);
        $blog->setPrecedent($precedent);
        $blog->setSuivant($suivant);
        //$blog->setCategorie($categorie);
        $blog->setEnd($fin);
        $blog->setPageActuelle($page_actuelle);
        $blog->setTraductionStatiqueBlog($traduction_statique_blog);
        $retour_d=$blog->afficherExtraitArticlesBlogAdmin();
        */

    $gestionBlog=new BlogAdmin;
    //$gestionBlog->setTitreUrl($titre_url);
    $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
    $gestionBlog->setPrecedent($precedent);
    $gestionBlog->setSuivant($suivant);
    $gestionBlog->setBegin($debut);
    $gestionBlog->setCategorie($categorie);
    $gestionBlog->setEnd($fin);
    $gestionBlog->setPageActuelle($page_actuelle);
    $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
    $gestionBlog->setPluginId($plugin_id);
    $retour_d =$gestionBlog->afficherExtraitArticlesBlogAdmin();
    /*
    $gestionBlog=new Blog;
    $gestionBlog->setTitreUrl($titre_url);
    $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
    $gestionBlog->setPrecedent($precedent);
    $gestionBlog->setSuivant($suivant);
    //$gestionBlog->setBegin($debut);
    $gestionBlog->setCategorie($categorie);
    $gestionBlog->setEnd($fin);
    $gestionBlog->setPageActuelle($page_actuelle);
    $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
    $retour_d=$gestionBlog->afficherExtraitArticlesBlog();
    */
    
}
else
{
    if($tableau_configuration_blog['commentaires_activation'] == 1)
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($titre_url);
        $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
        $gestionBlog->setPrecedent($precedent);
        $gestionBlog->setSuivant($suivant);
        $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
        $retour_d=$gestionBlog->afficherArticlesBlogCommentaires();
    }
    else
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($titre_url);
        $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
        $gestionBlog->setPrecedent($precedent);
        $gestionBlog->setSuivant($suivant);
        $gestionBlog->setBegin($debut);
        $gestionBlog->setCategorie($categorie);
        $gestionBlog->setEnd($fin);
        $gestionBlog->setPageActuelle($page_actuelle);
        $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
        $retour_d=$gestionBlog->afficherArticlesBlog();
    }
}
echo json_encode($retour_d); // il n'y a plus qu'à convertir en JSON
?>