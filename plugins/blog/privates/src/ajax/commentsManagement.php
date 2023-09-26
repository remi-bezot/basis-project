<?php
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/privates/src/php/includes_generales_prive.php';

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$currentPage = 1;

if(!empty($_POST['page_courante']))
{
   $currentPageExplode = explode(',',$_POST['page_courante']);
   $currentPage = $currentPageExplode[0];
   $url = $currentPageExplode[1];
}
$url = $_POST['titre_url'];
$paysLanguesAbrege = $_POST['langue_pays_abrege'];
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';

switch($action)
{
    
}

$commentaires = new Commentaires;
$commentaires->setUrl($url);
$commentaires->setPaysLanguesAbrege($paysLanguesAbrege);
$commentaires->setTraductionStatiqueBlog($traductionStatiqueBlog);
$commentaires->setPageActuelle($currentPage);
$retour_encode=$commentaires->affichageCommentaires();

echo json_encode($retour_encode);