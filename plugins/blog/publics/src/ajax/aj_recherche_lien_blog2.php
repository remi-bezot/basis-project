<?php
header('content-type: text/html; charset=utf-8');
use \Plugins\blog\publics\views\BlogViews ;
use \Core\hybrid\src\model\classes\Arrays ;

include $_SERVER['DOCUMENT_ROOT'].'/core/publics/src/php/includes_generales.php';
$arrays = new Arrays;
$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");

$return = '';
$category = 0;
$urlTitle = $_POST['titre_url'];
$currentPage = 1;

if(!empty($_POST['page_courante_categorie']))
{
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
    $blogViews=new BlogViews;
    $blogViews->setCurrentPage($currentPage);
    $blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
    $return=$blogViews->showHomeBlog();
}
else
{
    if($blogSetupBoard['commentaires_activation'] == 1)
    {
        $blogViews=new BlogViews;
        $blogViews->setUrlTitle($urlTitle);
        $blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
        $return=$blogViews->showBlogArticlesComments();
    }
    else
    {
        $blogViews=new BlogViews;
        $blogViews->setUrlTitle($urlTitle);
        $blogViews->setCurrentPage($currentPage);
        $blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
        $return=$blogViews->showBlogArticles();
    }
}

echo json_encode($return);