<?php
use \Core\hybrid\src\model\Arrays ;

$arrays = new Arrays;
$traduction_statique_blog = $arrays->filetotab("plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt");

use Plugins\blog\hybrid\views\BlogViews ;
$blogViews = new BlogViews;
$blogViews->setTraductionStatiqueBlog($traduction_statique_blog);
$blogViews->setLanguePaysAbrege($langageCountryAbbreviated);
echo $affichage_blog_menu=$blogViews->showHomePages();