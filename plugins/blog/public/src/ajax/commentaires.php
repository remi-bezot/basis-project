<?php
header('content-type: text/html; charset=utf-8');
use \Plugins\blog\public\src\model\Commentaires ;
use \Core\hybrid\src\model\Arrays ;

include $_SERVER['DOCUMENT_ROOT'].'/core/public/src/php/includes_generales.php';

$arrays = new Arrays;

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
$blogSetupBoard = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");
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