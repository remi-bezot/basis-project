<?php

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

$blogView = new \Plugins\blog\views\classes\BlogView;
$blogView->setTraductionStatiqueBlog($blogStaticTranslation);
echo $affichage_blog_menu = $blogView->showHomePages();