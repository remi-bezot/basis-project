<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$traductionStatiqueBlog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");
$tableau_configuration_blog['formulaire_commentaires_activation'] = 1;
$tableau_configuration_blog['commentaires_activation'] = 1;
$pageActuelle = 1;
$retour_encode='';

if(!empty($_POST['page_courante']))
{
   $page_courante = explode(',',$_POST['page_courante']);
   $pageActuelle = $page_courante[0];
   $url = $page_courante[1];
}
$url = $_POST['titre_url'];
$paysLanguesAbrege = $_POST['langue_pays_abrege'];

//$explode_url = explode(',',$_POST['titre_url']);
if($tableau_configuration_blog['commentaires_activation'] == 1)
{
    $commentaires = new Commentaires;
    $commentaires->setUrl($url);
    $commentaires->setPaysLanguesAbrege($paysLanguesAbrege);
    $commentaires->setTraductionStatiqueBlog($traductionStatiqueBlog);
    $commentaires->setPageActuelle($pageActuelle);
    $retour_encode=$commentaires->affichageCommentaires();
}
//$retour_encode = '';
echo json_encode($retour_encode);
?>