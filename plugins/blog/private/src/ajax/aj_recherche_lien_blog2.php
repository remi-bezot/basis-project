<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales_prive.php';
$db = PDO2::getInstance();

$blogStaticTranslation = filetotab("../../../../traduction_statique_blog.txt");
$blogSetupBoard = filetotab("../../../../tableau_configuration_blog.txt");
$blogSetupBoard['commentaires_activation']=1;

$pluginId=$_POST['plugin_id'];
$_POST['nb_titre'] = 1;
$return = '';
$category = 0;
$begin = 0;
$urlTitle = $_POST['titre_url'];
$langageCountryAbbreviated=$_POST['langue_pays_abrege'];
$currentPage = 1;
$numberShow = 2;
$currentLevel = 1;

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
    $currentLevel = $currentPageExplode[0];
}

$previous = $currentPage-1;
$next = $currentPage+1;

if($numberShow == 1)
{
    $begin = $currentPage;
    $end = $currentPage;
}
if($numberShow > 1 && $currentPage == 1)
{
    $begin = 1;
    $end = $begin*$numberShow;
}
elseif($numberShow > 1 && $currentPage != 1)
{
    $begin = ($previous * $numberShow)+1;
    $end = ($previous * $numberShow)+$numberShow;
}

if($_POST['nb_titre'] == 1)
{
    $gestionBlog=new BlogAdmin;
    $gestionBlog->setLanguePaysAbrege($langageCountryAbbreviated);
    $gestionBlog->setPrecedent($previous);
    $gestionBlog->setSuivant($next);
    $gestionBlog->setBegin($begin);
    $gestionBlog->setCategorie($category);
    $gestionBlog->setEnd($end);
    $gestionBlog->setPageActuelle($currentPage);
    $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
    $gestionBlog->setPluginId($pluginId);
    $return .=$gestionBlog->afficherExtraitArticlesBlogAdmin();
}
else
{
    if($blogSetupBoard['commentaires_activation'] == 1)
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($urlTitle);
        $gestionBlog->setLanguePaysAbrege($langageCountryAbbreviated);
        $gestionBlog->setPrecedent($previous);
        $gestionBlog->setSuivant($next);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $return .=$gestionBlog->afficherArticlesBlogCommentaires();
    }
    else
    {
        $gestionBlog=new Blog;
        $gestionBlog->setTitreUrl($urlTitle);
        $gestionBlog->setLanguePaysAbrege($langageCountryAbbreviated);
        $gestionBlog->setPrecedent($previous);
        $gestionBlog->setSuivant($next);
        $gestionBlog->setBegin($begin);
        $gestionBlog->setCategorie($category);
        $gestionBlog->setEnd($end);
        $gestionBlog->setPageActuelle($currentPage);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $return .=$gestionBlog->afficherArticlesBlog();
    }
}
echo json_encode($return);