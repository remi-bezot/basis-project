<?php

//include '../../../../includes_generales.php';

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$retour = '';

$etat = 1;
//partie_site : 2 (administration)
$partie_site = 2;
//decoupage_structurel : 8 (plugins)
$decoupage_structurel = 8;
//types_extension : php
$types_extension = 3;

$variable_inclusion = 0;

switch($action) //1er switch
{

case "gestion_pages_modifier_2":

echo '<form method="post" action="" name="formulaire" id="formulaire">';

//echo bbcode_include($_POST['langue_pays']);

echo '<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta"></textarea> (Max 300 caractères)
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message"></textarea>
</fieldset>';

$variable_inclusion = 1;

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

echo'<div class="affichage_administration_pages"></div>';

//echo json_encode($retour);