<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");

$retour_d = '';

$categorie = 0;

$debut = 0;

$titre_url = $_POST['titre_url'];
$explode_url = explode(',',$titre_url);
$langue_pays_abrege=$_POST['langue_pays_abrege'];

$nb_entreeok = 1;

$page_actuelle = 1;
$nb_afficher = 10;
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

$precedent = $page_actuelle-1;
$suivant = $page_actuelle+1;



if($_POST['nb_titre'] == 1)
{
    $gestionBlog=new Blog;
    $gestionBlog->setTitreUrl($titre_url);
    $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
    //$gestionBlog->setBegin($debut);
    $gestionBlog->setCategorie($categorie);
    $gestionBlog->setPageActuelle($page_actuelle);
    $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
    $retour_d=$gestionBlog->afficherExtraitArticlesBlog();
    
}
else
{
    if($tableau_configuration_blog['commentaires_activation'] == 1)
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($titre_url);
        $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
        $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
        $retour_d=$gestionBlog->afficherArticlesBlogCommentaires();
        //$retour_d=''
    }
    else
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($titre_url);
        $gestionBlog->setLanguePaysAbrege($langue_pays_abrege);
        $gestionBlog->setCategorie($categorie);
        $gestionBlog->setPageActuelle($page_actuelle);
        $gestionBlog->setTraductionStatiqueBlog($traduction_statique_blog);
        $retour_d=$gestionBlog->afficherArticlesBlog();
    }
}
echo json_encode($retour_d); // il n'y a plus qu'à convertir en JSON
?>