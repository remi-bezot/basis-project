<?php
        $titre_page_formate = $formatagetextes->traitementAjoutCode($titre_page);
		$message_page_formate = $formatagetextes->traitementAjoutCode($message_page);
echo"<div id = 'corps_page_contact'>
<article>";
echo "<h2 class = 'titre2'>$titre_page_formate</h2>
<div class='texte'>$message_page_formate<div class='valid'></div></div>";
unset($titre_page_formate);
unset($message_page_formate);
echo'</article></div>';