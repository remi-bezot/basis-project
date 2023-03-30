<?php
if(!empty($page_title))
{
		$formatted_page_title = $FormatageTextes->traitementAjoutCode($page_title);
}
if(!empty($message_page))
{
		$message_page_formate = $FormatageTextes->traitementAjoutCode($message_page);
}

echo "<div id = 'corps_page'>
<article>
<h2 class = 'titre2'>$formatted_page_title</h2>
<div class='texte'>$message_page_formate</div>
</article></div>";

unset($formatted_page_title);
unset($message_page_formate);