<?php
$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

$blogViews = new \Plugins\blog\publics\views\BlogViews;
$blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
echo $affichage_blog_menu=$blogViews->showHomePages();