<?php

header('content-type: text/html; charset=utf-8');

use \Plugins\blog\privates\views\BlogView;
use Core\model\modelSendDatasController\classes\Arrays;

include $_SERVER['DOCUMENT_ROOT'] . '/core/privates/src/php/includes_generales_prive.php';

$arrays = new Arrays;

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");
$blogSetupBoard['commentaires_activation'] = 1;

$pluginId = $_POST['plugin_id'];
$_POST['nb_titre'] = 1;
$output = '';
$category = 0;
$urlTitle = $_POST['titre_url'];
$countryLanguageAbbreviated = $_POST['langue_pays_abrege'];

$currentLevel = 1;
$currentPage = 1;

if (!empty($_POST['page_courante_categorie'])) {
    $output .= $_POST['page_courante_categorie'];
    $extraction = explode(',', $_POST['page_courante_categorie']);
    $category = $extraction[0];
}
if (!empty($_POST['page_courante'])) {
    $currentPageExplode = explode(',', $_POST['page_courante']);
    $currentPage = $currentPageExplode[0];
    $currentLevel = $currentPageExplode[0];
}

if ($_POST['nb_titre'] == 1) {
    $gestionBlog = new BlogView;
    $gestionBlog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
    $gestionBlog->setCategory($category);
    $gestionBlog->setCurrentPage($currentPage);
    $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
    $gestionBlog->setPluginId($pluginId);
    $output .= $gestionBlog->afficherExtraitArticlesBlog();
} else {
    if ($blogSetupBoard['commentaires_activation'] == 1) {
        $gestionBlog = new BlogView;
        $gestionBlog->setUrlTitle($urlTitle);
        $gestionBlog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
        $gestionBlog->setCurrentPage($currentPage);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $output .= $gestionBlog->afficherArticlesBlogCommentaires();
    } else {
        $gestionBlog = new BlogView;
        $gestionBlog->setUrlTitle($urlTitle);
        $gestionBlog->setCountryLanguageAbbreviated($countryLanguageAbbreviated);
        $gestionBlog->setCategory($category);
        $gestionBlog->setCurrentPage($currentPage);
        $gestionBlog->setTraductionStatiqueBlog($blogStaticTranslation);
        $output .= $gestionBlog->afficherArticlesBlog();
    }
}
echo json_encode($output);
