<?php

header('content-type: text/html; charset=utf-8');

use Plugins\blog\views\classes\BlogView;
use Core\model\modelSendDatasController\classes\Arrays;

include $_SERVER['DOCUMENT_ROOT'] . '/core/publics/src/php/includes_generales.php';
$arrays = new Arrays;
$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT'] . "/tableau_configuration_blog.txt");
$output = '';
$category = 0;
$urlTitle = $_POST['titre_url'];
$currentPage = 1;
if (!empty($_POST['page_courante_categorie'])) {
    $extraction = explode(',', $_POST['page_courante_categorie']);
    $category = $extraction[0];
}
if (!empty($_POST['page_courante'])) {
    $currentPageExplode = explode(',', $_POST['page_courante']);
    $currentPage = $currentPageExplode[0];
}
if ($_POST['nb_titre'] == 1) {
    $blogView = new BlogView;
    $blogView->setCurrentPage($currentPage);
    $blogView->setTraductionStatiqueBlog($blogStaticTranslation);
    $output = $blogView->showHomeBlog();
} else {
    if ($blogSetupBoard['commentaires_activation'] == 1) {
        $blogView = new BlogView;
        $blogView->setUrlTitle($urlTitle);
        $blogView->setTraductionStatiqueBlog($blogStaticTranslation);
        $output = $blogView->showBlogArticlesComments();
    } else {
        $blogView = new BlogView;
        $blogView->setUrlTitle($urlTitle);
        $blogView->setCurrentPage($currentPage);
        $blogView->setTraductionStatiqueBlog($blogStaticTranslation);
        $output = $blogView->showBlogArticles();
    }
}
echo json_encode($output);