<?php
use Plugins\website\publics\views\PagesViewsPublic ;
$blogViews = new PagesViewsPublic;
echo $affichage_blog_menu=$blogViews->showHomePages();