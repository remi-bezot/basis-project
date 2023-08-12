<?php
$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT']."/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";

use Plugins\blog\publics\views\BlogViewsPublic ;
$blogViews = new BlogViewsPublic;
$blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
echo $affichage_blog_menu=$blogViews->showHomePages();