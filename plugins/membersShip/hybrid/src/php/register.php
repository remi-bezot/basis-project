<?php

if (!empty($page_title)) {
    $formatted_page_title = $FormatageTextes->traitementAjoutCode($page_title);
} else {
    $formatted_page_title = '';
}

echo "<div id = 'corps_page'>
<article>
<h2 class = 'titre2'>$formatted_page_title</h2>
<div class='texte'><div class ='inscription'></div></div>
</article></div>";
