<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';

$bbcode=new GestionBbCode;

$tableau = filetotab("../../../../fichier.txt");
$retour = '<div id = "corps_page_blog"><article><section class = "blog_section"><br/>
<h2 class="blog_h2"> '.$_POST['message_titre'].'</h2>';
$retour .= '<div class="texte">'.$bbcode->code($_POST['message_envoi']).'</div></section></article></div>';

echo json_encode($retour);