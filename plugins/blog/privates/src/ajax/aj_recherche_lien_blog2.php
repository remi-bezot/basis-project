<?php
header('content-type: text/html; charset=utf-8');
use \Plugins\blog\privates\views\BlogPrivateViews ;
use \Core\hybrid\src\model\classes\Arrays ;

include $_SERVER['DOCUMENT_ROOT'].'/core/privates/src/php/includes_generales_prive.php';

$arrays = new Arrays;

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");
$blogSetupBoard['commentaires_activation']=1;

$pluginId=$_POST['plugin_id'];
$_POST['nb_titre'] = 1;
$return = '';
$category = 0;
$urlTitle = $_POST['titre_url'];
$countryLanguageAbbreviated=$_POST['langue_pays_abrege'];
$currentLevel = 1;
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
    $currentLevel = $currentPageExplode[0];
}

if($_POST['nb_titre'] == 1)
{
    $gestionBlog=new BlogPrivateViews;
    $gestionBlog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
    $gestionBlog->setCategorie($category);
    $gestionBlog->setPageActuelle($currentPage);
    $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
    $gestionBlog->setPluginId($pluginId);
    $return .=$gestionBlog->afficherExtraitArticlesBlog();
}
else
{
    if($blogSetupBoard['commentaires_activation'] == 1)
    {
        $gestionBlog=new BlogPrivateViews;
        $gestionBlog->setTitreUrl($urlTitle);
        $gestionBlog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
        $gestionBlog->setPageActuelle($currentPage);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $return .=$gestionBlog->afficherArticlesBlogCommentaires();
    }
    else
    {
        $gestionBlog=new BlogPrivateViews;
        $gestionBlog->setTitreUrl($urlTitle);
        $gestionBlog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
        $gestionBlog->setCategorie($category);
        $gestionBlog->setPageActuelle($currentPage);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $return .=$gestionBlog->afficherArticlesBlog();
    }
}
echo json_encode($return);