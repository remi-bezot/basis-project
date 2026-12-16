<?php

echo'<form method="post" action="" name="formulaire_gestion_page">
<input type="hidden" name="action" value="gestion_partie_site" />
<input type="hidden" name="plugin_id" value="' . $pluginId . '" class="valeur_action"/>
<input type="submit" name="gestion_pages" value="Gérer la partie site" />
</form>';
