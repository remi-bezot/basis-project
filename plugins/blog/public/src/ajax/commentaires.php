<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$blogStaticTranslation = filetotab("../../../../traduction_statique_blog.txt");
$blogSetupBoard = filetotab("../../../../tableau_configuration_blog.txt");
$blogSetupBoard['formulaire_commentaires_activation'] = 1;
$blogSetupBoard['commentaires_activation'] = 1;
$currentPage = 1;
$return='';

if(!empty($_POST['page_courante']))
{
   $currentPageExplode = explode(',',$_POST['page_courante']);
   $currentPage = $currentPageExplode[0];
   $url = $currentPageExplode[1];
}
$url = $_POST['titre_url'];
$langageCountryAbbreviated = $_POST['langue_pays_abrege'];

if($blogSetupBoard['commentaires_activation'] == 1)
{
    $commentaires = new Commentaires;
    $commentaires->setUrl($url);
    $commentaires->setPaysLanguesAbrege($langageCountryAbbreviated);
    $commentaires->setTraductionStatiqueBlog($blogStaticTranslation);
    $commentaires->setPageActuelle($currentPage);
    $return=$commentaires->affichageCommentaires();
}
echo json_encode($return);