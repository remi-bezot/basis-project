<?php

$blogStaticTranslation = $_SERVER['DOCUMENT_ROOT'] . "/plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt";
var_dump($blogStaticTranslation);
$dependanceName = '\Plugins\blog\views\classes\BlogView';
$dic = new Core\dic\classes\DIC();
$blogView = $dic->resolveDependance($dependanceName);
$blogView->setTraductionStatiqueBlog($blogStaticTranslation);
echo $blogView->showHomePages();