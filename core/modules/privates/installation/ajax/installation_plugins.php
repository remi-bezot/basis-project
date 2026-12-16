<?php

if (empty($_POST['plugins'])) {
    $variable_retour = '<div class = "installation_plugins_ok"><form class = "installation_plugins_val" method="post" action="" name="formulaire_gerer_page">
<input type="hidden" name="action" value="gestion_pages_modifier" />
<input type="hidden" class = "dossier" name="dossier" value="' . $_POST['dossier'] . '" />
<input type="button" name="plugins_install_confirm" value="Confirmer l\'installation" />
</form></div>';
    installation_plugin($variable_retour);
} else {
    include'../../' . $_POST['dossier'] . '/install/install.php';
}