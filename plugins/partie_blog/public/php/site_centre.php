<?php
if(!empty($page_title))
{
    $formatted_page_title = $FormatageTextes->traitementAjoutCode($page_title);
}
else
{
    $formatted_page_title=null;
}
echo"<div id = 'corps_page_blog'>
                <article>
<h2 class = 'titre2'>$formatted_page_title</h2>
<div class='affichage_menu'></div><div class='affichage_message'></div>
<div class='class_formulaire'></div>
<div class='class_commentaires'></div>
</article></div>";