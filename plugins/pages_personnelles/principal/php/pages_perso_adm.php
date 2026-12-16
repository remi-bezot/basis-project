<?php
$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$retour = '';

switch($action) //1er switch
{

case "gestion_pages_personnelles":

$retour = '<form method="post" action="" name="formulaire_gestion_pages_personnelles" class="formulaire_gestion_pages_personnelles">
<input type="hidden" name="action" value="ajouter_page_personnelle" class="valeur_action"/>
<input type="submit" name="gestion_pages" value="Ajouter une page personnelle" />
</form>
<form method="post" action="" name="formulaire_gestion_pages_personnelles" class="formulaire_gestion_pages_personnelles">
<input type="hidden" name="action" value="supprimer_page_personnelle" class="valeur_action"/>
<input type="submit" name="gestion_pages" value="Supprimer une page personnelle" />
</form>';

break;

case "ajouter_page_personnelle":

$retour = '<form method="post" action="" name="formulaire_gestion_pages_personnelles" class="formulaire_gestion_pages_personnelles">
<input type="hidden" name="action" value="supprimer_page_personnelle" class="valeur_action"/>
<input type="submit" name="gestion_pages" value="ajouter gérer les pages" />
</form>';

break;

case "supprimer_page_personnelle":

$retour = '<form method="post" action="" name="formulaire_gestion_pages_personnelles" class="formulaire_gestion_pages_personnelles">
<input type="hidden" name="action" value="supprimer_page_personnelle" class="valeur_action"/>
<input type="submit" name="gestion_pages" value="supprimer gérer les pages" />
</form>';

break;
}

echo json_encode($retour);