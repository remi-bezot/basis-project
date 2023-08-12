<?php
/*
if(!empty($pageTitle))
{
    $formattedPageTitle = $textFormatting->traitementAjoutCode($pageTitle);
}
else
{
    $formattedPageTitle='';
}
if(!empty($messagePage))
{
    $formattedMessagePage = $textFormatting->traitementAjoutCode($messagePage);
}
else
{
    $formattedMessagePage='';
}
echo "<div id = 'corps_page'>
<article>
<h2 class = 'titre2'>$formattedPageTitle</h2>
<div class='texte'>$formattedMessagePage</div>
</article></div>";

unset($formattedPageTitle);
unset($formattedMessagePage);
*/
use Plugins\website\publics\views\PagesViewsPublic ;
$blogViews = new PagesViewsPublic;
//$blogViews->setTraductionStatiqueBlog($blogStaticTranslation);
echo $affichage_blog_menu=$blogViews->showHomePages();