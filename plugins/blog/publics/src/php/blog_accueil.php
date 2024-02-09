<?php

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

$blogView = new \Plugins\blog\publics\views\BlogView;
$blogView->setTraductionStatiqueBlog($blogStaticTranslation);
echo $affichage_blog_menu = $blogView->showHomePages();
