<?php
if(!empty($page_title))
{
    $formatted_page_title = $FormatageTextes->traitementAjoutCode($page_title);
}
else
{
    $formatted_page_title=null;
}
if(!empty($message_page))
{
    $message_page_formate = $FormatageTextes->traitementAjoutCode($message_page);
}
else
{
    $message_page_formate=null;
}
echo '<div id = "corps_page">
                <article>';
echo "<h2 class = 'titre2'>$formatted_page_title</h2>";
echo "<div class='texte'>$message_page_formate</div>";
echo'</article></div>';

unset($formatted_page_title);
unset($message_page_formate);