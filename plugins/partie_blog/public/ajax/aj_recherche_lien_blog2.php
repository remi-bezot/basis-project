<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$blogStaticTranslation = filetotab("../../../../traduction_statique_blog.txt");
$blogSetupBoard = filetotab("../../../../tableau_configuration_blog.txt");

$return = '';
$category = 0;
$urlTitle = $_POST['titre_url'];
$langageCountryAbbreviated=$_POST['langue_pays_abrege'];
$currentPage = 1;

if(!empty($_POST['page_courante_categorie']))
{
    $return .= $_POST['page_courante_categorie'];
    $extraction=explode(',',$_POST['page_courante_categorie']);
    $category = $extraction[0];
}

if(!empty($_POST['page_courante']))
{
    $currentPageExplode = explode(',',$_POST['page_courante']);
    $currentPage = $currentPageExplode[0];
}

if($_POST['nb_titre'] == 1)
{
    $gestionBlog=new Blog;
    $gestionBlog->setTitreUrl($urlTitle);
    $gestionBlog->setLanguePaysAbrege($langageCountryAbbreviated);
    $gestionBlog->setCategorie($category);
    $gestionBlog->setPageActuelle($currentPage);
    $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
    $return=$gestionBlog->afficherExtraitArticlesBlog();
}
else
{
    if($blogSetupBoard['commentaires_activation'] == 1)
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($urlTitle);
        $gestionBlog->setLanguePaysAbrege($langageCountryAbbreviated);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $return=$gestionBlog->afficherArticlesBlogCommentaires();
    }
    else
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($urlTitle);
        $gestionBlog->setLanguePaysAbrege($langageCountryAbbreviated);
        $gestionBlog->setCategorie($category);
        $gestionBlog->setPageActuelle($currentPage);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $return=$gestionBlog->afficherArticlesBlog();
    }
}
echo json_encode($return);