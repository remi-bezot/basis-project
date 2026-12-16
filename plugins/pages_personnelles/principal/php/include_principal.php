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

		$requeteok = $db->prepare('SELECT fichiers_dynamiques_id,fichiers_dynamiques_chemin, fichiers_dynamiques_types_extension
FROM plugins
LEFT JOIN fichiers_dynamiques ON fichiers_dynamiques_plugin = plugins_id
LEFT JOIN plugins_traduction ON plugins_traduction_plugin = plugins_id
LEFT JOIN pays_langues ON pays_langues_pays = plugins_traduction_langue_pays
WHERE plugins_etat = :plugins_etat AND fichiers_dynamiques_site = :fichiers_dynamiques_site AND
fichiers_dynamiques_decoupage_structurel = :fichiers_dynamiques_decoupage_structurel AND
fichiers_dynamiques_types_extension = :fichiers_dynamiques_types_extension AND fichiers_dynamiques_etat = :fichiers_dynamiques_etat
AND pays_langues_abrege = :pays_langues_abrege AND plugins_id = :plugins_id');

$requeteok->bindParam(':plugins_id',$_POST['type_element'],PDO::PARAM_INT);
$requeteok->bindParam(':plugins_etat',$etat,PDO::PARAM_INT);
$requeteok->bindParam(':fichiers_dynamiques_site',$partie_site,PDO::PARAM_INT);
$requeteok->bindParam(':fichiers_dynamiques_decoupage_structurel',$decoupage_structurel,PDO::PARAM_INT);
$requeteok->bindParam(':fichiers_dynamiques_types_extension',$types_extension,PDO::PARAM_INT);
$requeteok->bindParam(':pays_langues_abrege',$langue_pays,PDO::PARAM_STR);
$requeteok->bindParam(':fichiers_dynamiques_etat',$etat,PDO::PARAM_STR);

$requeteok->execute();

$variable_inclusion = 0;

while($donneeok = $requeteok->fetch(PDO::FETCH_ASSOC))
{
if(empty($tableau_fichiers[$donneeok['fichiers_dynamiques_id']]))
{
if($variable_inclusion != 1)
{
include("$donneeok[fichiers_dynamiques_chemin]");
$tableau_fichiers[$donneeok['fichiers_dynamiques_id']] = 1;
}
}
}
$requeteok->closeCursor();

unset($tableau_fichiers);

switch($action) //1er switch
{

case "gestion_pages_modifier_2":

//print_r($_POST);


/*
$affichage_blog_menu_ctx = $db->prepare('SELECT *
FROM pages_menu
WHERE pages_menu_id = :pages_menu_id
');

$affichage_blog_menu_ctx->bindValue(':pages_menu_id', $extraction[0], PDO::PARAM_INT);

$affichage_blog_menu_ctx->execute();

$nb_total_mess = $affichage_blog_menu_ctx->rowCount();

$donnees = $affichage_blog_menu_ctx->fetch(PDO::FETCH_ASSOC);
*/
echo '<form method="post" action="" name="formulaire" id="formulaire">';

echo bbcode_include($_POST['langue_pays']);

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
/*
echo'<fieldset><legend>Métas données</legend>
<label for="pages_menu_url">Pages menu url</label><input type="text" size = "100" maxlenght="100" id="pages_menu_url" name="pages_menu_url" value = "'.$donnees['pages_menu_url'].'"> (Max 100 caractères)<br>
<label for="pages_titre_meta">Titre métas</label><input type="text" size = "55" maxlenght="55" id="pages_titre_meta" name="pages_titre_meta" value = "'.$donnees['pages_menu_titre_meta'].'"> (Max 55 caractères)<br>
<label for="description_meta">Description métas</label><textarea cols="80" rows="3" id="description_meta" maxlenght="300" name="description_meta">'.$donnees['pages_menu_description_meta'].'</textarea> (Max 300 caractères)
</fieldset>
<fieldset><legend>Corps de la page</legend>
<label for="titre">Titre de la page</label><input type="text" size = "55" maxlenght="55" id="titre" name="titre" value = "'.$donnees['pages_menu_titre_page'].'">(Max 55 caractères)<br>
<label for="message">Message de la page</label><textarea cols="80" rows="8" id="message" name="message">'.$donnees['pages_menu_message1_page'].'</textarea>
</fieldset>';
*/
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