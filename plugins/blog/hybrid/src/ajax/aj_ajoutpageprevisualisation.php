<?php
header('content-type: text/html; charset=utf-8');

include $_SERVER['DOCUMENT_ROOT'].'/core/public/src/php/includes_generales.php';

$bbcode=new ManagementBbCode;

$output = '<div id = "corps_page_blog"><article><section class = "blog_section"><br>
<h2 class="blog_h2"> '.$_POST['message_titre'].'</h2>';
$output .= '<div class="texte">'.$bbcode->code($_POST['message_envoi']).'</div></section></article></div>';

echo json_encode($output);