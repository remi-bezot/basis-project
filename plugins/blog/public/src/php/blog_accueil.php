<?php
$traduction_statique_blog = filetotab("traduction_statique_blog.txt");

$pblog = new Blog;
$pblog->setTraductionStatiqueBlog($traduction_statique_blog);
$affichage_blog_menu=$pblog->affichageExtraitArticlesAccueil();