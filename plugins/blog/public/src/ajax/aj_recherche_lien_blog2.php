<?php
header('content-type: text/html; charset=utf-8');
use \Plugins\blog\public\views\BlogViewsPublic ;
use \Core\hybrid\src\model\Link ;
use \Core\hybrid\src\model\Arrays ;

include $_SERVER['DOCUMENT_ROOT'].'/core/public/src/php/includes_generales.php';
$arrays = new Arrays;
$blogStaticTranslation = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt");
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");

$return = '';
$category = 0;
$urlTitle = $_POST['titre_url'];
$langageCountryAbbreviated=$_POST['langue_pays_abrege'];
$currentPage = 1;
$link = new Link;

if(!empty($_POST['page_courante_categorie']))
{
    //$return .= $_POST['page_courante_categorie'];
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
    $blogViews=new BlogViewsPublic;
    $blogViews->setPageActuelle($currentPage);
    $blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
    $blogViews->setLanguePaysAbrege($langageCountryAbbreviated);
    $return=$blogViews->showHomeBlog();
}
else
{
    if($blogSetupBoard['commentaires_activation'] == 1)
    {
        $blogViews=new BlogViewsPublic;
        $blogViews->setTitreUrl($urlTitle);
        $blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
        $blogViews->setLanguePaysAbrege($langageCountryAbbreviated);
        $return=$blogViews->afficherArticlesBlogCommentaires();
    }
    else
    {
        $blogViews=new BlogViewsPublic;
        $blogViews->setTitreUrl($urlTitle);
        $blogViews->setPageActuelle($currentPage);
        $blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
        $blogViews->setLanguePaysAbrege($langageCountryAbbreviated);
        $return=$blogViews->showBlogArticles();
    }
}
echo json_encode($return);