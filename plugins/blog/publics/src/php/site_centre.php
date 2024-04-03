<?php
//review $textFormatting to inject dependance
if (!empty($pageTitle)) {
    $formattedPageTitle = $textFormatting->traitementAjoutCode($pageTitle);
} else {
    $formattedPageTitle = '';
}
echo"<div id = 'corps_page_blog'>
                <article>
<h2 class = 'titre2'>$formattedPageTitle</h2>
<div class='affichage_menu'></div><div class='affichage_message'></div>
<div class='class_formulaire'></div>
<div class='class_commentaires'></div>
</article></div>";
unset($formattedPageTitle);
