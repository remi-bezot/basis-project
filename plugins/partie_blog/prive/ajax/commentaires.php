<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$traductionStatiqueBlog = filetotab("../../../../traduction_statique_blog.txt");
$pageActuelle = 1;

if(!empty($_POST['page_courante']))
{
   $page_courante = explode(',',$_POST['page_courante']);
   $pageActuelle = $page_courante[0];
   $url = $page_courante[1];
}
$url = $_POST['titre_url'];
$paysLanguesAbrege = $_POST['langue_pays_abrege'];

//$explode_url = explode(',',$_POST['titre_url']);

$commentaires = new Commentaires;
$commentaires->setUrl($url);
$commentaires->setPaysLanguesAbrege($paysLanguesAbrege);
$commentaires->setTraductionStatiqueBlog($traductionStatiqueBlog);
$commentaires->setPageActuelle($pageActuelle);
$retour_encode=$commentaires->affichageCommentaires();
//$retour_encode = 'oui';
echo json_encode($retour_encode);
?>