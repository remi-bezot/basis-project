<?php

$resources=new \Plugins\gamePart\publics\views\ResourcesViews;
$resources->setMemberId(1);
echo $resources->showResourcesList();
$variable = 'ressources_liste_membre = :ressources_liste_membre';
$variable2 = ':ressources_liste_membre';
/*
$sql = 'SELECT * FROM ressources_liste
		LEFT JOIN ressources ON ressources_type = ressources_liste_type
		LEFT JOIN territoires ON territoires_id = ressources_liste_territoire
		WHERE '.$variable.' ORDER BY ressources_nom';
		
	$query5=$db->prepare($sql);
     //   $query5->bindValue(':mois_evenement',$_GET['idev'], PDO::PARAM_STR);
	  $query5->bindValue(''.$variable2.'',1, PDO::PARAM_STR);

	         $query5->execute();
	   
echo'<table id="madivbis">
<tr><th>quantité en stock</th><th>quantité en vente</th><th>stockage maximal</th></tr>';
while($pb = $query5->fetch(PDO::FETCH_ASSOC))
{

//echo '<div id="madiv"><p><span>Ressources</span><span>quantité / stockage maximal</span></p>';

if(empty($idd[$pb['ressources_id']]))
{
echo'<th colspan="3">'.$pb['ressources_nom'].' </th>
<td><form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=vendre_ressources">
	<input type = "hidden" name = "ressource" value = "'.$pb['ressources_liste_id'].'">
	<input type = "hidden" name = "ressource_type" value = "'.$pb['ressources_liste_type'].'">
	<input type = "hidden" name = "territoire" value = "'.$pb['ressources_liste_territoire'].'">
	<input type = "hidden" name = "ressource_nom" value = "'.$pb['ressources_nom'].'">
	<input type = "hidden" name = "type_vente" value = "1">
	<input type = "hidden" name = "vente" value = "1">
<button type="submit" class="button positive">Vendre des ressources</button>
            </form>
			<form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=acheter_ressources">
			<input type = "hidden" name = "ressource" value = "'.$pb['ressources_liste_id'].'">
			<input type = "hidden" name = "ressource_type" value = "'.$pb['ressources_liste_type'].'">
	<input type = "hidden" name = "territoire" value = "'.$pb['ressources_liste_territoire'].'">
	<input type = "hidden" name = "ressource_nom" value = "'.$pb['ressources_nom'].'">
<button type="submit" class="button positive">Acheter des ressources</button>
            </form>
			
			<form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=modifier_vente_ressources">
			<input type = "hidden" name = "ressource" value = "'.$pb['ressources_liste_id'].'">
			<input type = "hidden" name = "ressource_type" value = "'.$pb['ressources_liste_type'].'">
	<input type = "hidden" name = "territoire" value = "'.$pb['ressources_liste_territoire'].'">
	<input type = "hidden" name = "ressource_nom" value = "'.$pb['ressources_nom'].'">
	<input type = "hidden" name = "type_vente" value = "2">
<button type="submit" class="button positive">Modifier les ventes</button>
            </form>
			
			</td>';

}

	echo '<tr><td>'.floor($pb['ressources_liste_quantite']).'</td> <td>'.$pb['ressources_liste_vente'].'</td>
	<td>'.$pb['ressources_liste_quantite_max'].'</td>
	<td>Territoire : '.$pb['territoires_nom'].'</td>';
	

	echo'</tr>';

$idd[$pb['ressources_id']] = $pb['ressources_id'];
}
echo'</table>';
*/