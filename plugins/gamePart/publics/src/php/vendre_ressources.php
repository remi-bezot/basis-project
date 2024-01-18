<?php
$resultat_vente = '';

if(empty($_POST['type_vente']) && empty($_GET['type_vente']))
{
$type_vente = 2;
}
	

if(!empty($_POST['type_vente']))
{
$type_vente = $_POST['type_vente'];

$ressource_type = isset($_POST['ressource_type'])?htmlspecialchars($_POST['ressource_type']):'';
$ressource_nom = isset($_POST['ressource_nom'])?htmlspecialchars($_POST['ressource_nom']):'';
$vente = isset($_POST['vente'])?htmlspecialchars($_POST['vente']):'';
$territoire = isset($_POST['territoire'])?htmlspecialchars($_POST['territoire']):'';
}

elseif(!empty($_GET['type_vente']))
{
$type_vente = $_GET['type_vente'];

$ressource_type = $_GET['ressource_type'];
$ressource_nom = isset($_GET['ressource_nom'])?htmlspecialchars($_GET['ressource_nom']):'';
$vente = isset($_GET['vente'])?htmlspecialchars($_GET['vente']):'';
}

else
{
header('Location: index.php?module=membres&action2=ressources&type='.$type_vente.'');
}

if(!isset($_POST['territoire']) && !isset($_GET['territoire']))
{
$territoire = '';
}
elseif(isset($_POST['territoire']) && !isset($_GET['territoire']))
{
$territoire = $_POST['territoire'];
}
elseif(!isset($_POST['territoire']) && isset($_GET['territoire']))
{
$territoire = $_GET['territoire'];
}

if(isset($_POST['ressource']))
{
$ressource = $_POST['ressource'];
}
else
{
$ressource = '';
}

/*
$sql = 'SELECT * FROM ressources_liste
		LEFT JOIN ressources ON ressources_id = ressources_liste_type
		LEFT JOIN membres ON membres_id = ressources_liste_membre
		WHERE ressources_liste_id = :ressources_liste_id';
		
	$query5=$db->prepare($sql);
     //   $query5->bindValue(':mois_evenement',$_GET['idev'], PDO::PARAM_STR);
	  $query5->bindValue(':ressources_liste_id',$ressource, PDO::PARAM_STR);
	  
	         $query5->execute();
*/
if($type_vente == 1)
{
$ressource = isset($_POST['ressource'])?htmlspecialchars($_POST['ressource']):'';
	/*
$ressource = $_GET['ressource'];
			 
echo'Ressource actuelle : '.$ressources_lang[$ressource].'';
echo'<table id="madivbis">
<tr><th>Territoire</th><th>Quantité en stock</th><th>Quantité à vendre</th></tr>';

while($pb = $query5->fetch())
{
echo'<tr><td>'.$pb['territoires_nom'].'</td><td>'.floor($pb[''.$ressources[$ressource].'']).'</td>
<td><form id="auth" method="post" name="auth" action="">
<input type="number" name="iden" id="iden" class="text" max="'.floor($pb[''.$ressources[$ressource].'']).'"/>
                            <button type="submit" class="button positive">Vendre</button>	
            </form></td></tr>';
}

echo'</table>';
*/
if(!empty($vente) OR !empty($_POST['retour']))
{

$sql = 'SELECT * FROM ressources_liste
		LEFT JOIN ressources ON ressources_id = ressources_liste_type
		LEFT JOIN membres ON membres_id = ressources_liste_membre
		LEFT JOIN territoires ON territoires_id = ressources_liste_territoire
		WHERE ressources_liste_id = :ressources_liste_id';
		
	$query6=$db->prepare($sql);
     //   $query5->bindValue(':mois_evenement',$_GET['idev'], PDO::PARAM_STR);
	  $query6->bindValue(':ressources_liste_id',$ressource, PDO::PARAM_STR);
	  
	         $query6->execute();

$pb2 = $query6->fetch(PDO::FETCH_ASSOC);

echo'<p>Ressource à vendre '.$pb2['ressources_nom'].' sur le territoire '.$pb2['territoires_nom'].'</p>';
echo '<table id="madivbis">
<tr><th>Quantité en stock</th><th>Quantité à vendre</th></tr>';



echo '<tr>
<td>'.floor($pb2['ressources_liste_quantite']).'</td>
<td><form id="auth" method="post" name="auth" action="">
<input type="number" name="quantite_ressource" id="iden" class="text" max="'.floor($pb2['ressources_liste_quantite']).'"/>
<input type = "hidden" name = "ressource" value = "'.$ressource.'">
<input type = "hidden" name = "territoire" value = "'.$territoire.'">
<input type = "hidden" name = "ressources_langue" value = "'.$pb2['ressources_nom'].'">
<input type = "hidden" name = "ressources_membre" value = "'.$pb2['membres_nom'].'">
<input type = "hidden" name = "type_vente" value = "1">
<button type="submit" class="button positive">Vendre les ressources</button></td></tr>
            </form>';

			
			echo'</table>';
}
else
{
if(empty($_POST['quantite_ressource']))
{
$quantite_ressource = 0;
}
else
{
$quantite_ressource = $_POST['quantite_ressource'];
}

if($quantite_ressource != 0 && !empty($_POST['retour']))
{
//$quantite_ressource = $_POST['quantite_ressource'];

$query2 = $db->prepare('UPDATE ressources_liste
		SET ressources_liste_quantite = ressources_liste_quantite - :ressources_liste_quantite,
		ressources_liste_vente = ressources_liste_vente + :ressources_liste_vente
        WHERE ressources_liste_id = :ressources_liste_id');
		
		$query2->bindParam(':ressources_liste_quantite',$quantite_ressource,PDO::PARAM_STR);
        $query2->bindParam(':ressources_liste_vente',$quantite_ressource,PDO::PARAM_INT);
		$query2->bindParam(':ressources_liste_id',$ressource,PDO::PARAM_INT);
		
		$query2->execute();

echo 'update '.$_POST['ressources_langue'].' par '.$_POST['ressources_membre'].'';
$resultat_vente = 'Vente réalisée avec succès';
}
elseif($quantite_ressource == 0 && empty($_POST['retour']))
{
$resultat_vente = 'Vous n\'avez pas sélectionné de ressource à vendre la vente n\'a donc pas eu lieu
<form id="auth" method="post" name="auth" action="">
<input type = "hidden" name = "territoire" value = "'.$territoire.'">
<input type = "hidden" name = "type_vente" value = "'.$type_vente.'">
<input type = "hidden" name = "retour" value = "1">
<input type = "hidden" name = "vente" value = "'.$vente.'">
<input type = "hidden" name = "ressource" value = "'.$ressource.'">
<input type = "hidden" name = "ressources_langue" value = "'.$_POST['ressources_langue'].'">
<input type = "hidden" name = "ressources_membre" value = "'.$_POST['ressources_membre'].'">
<tr><td><button type="submit" class="button positive">Retour</button></td></tr>
            </form>';
}

}
echo $resultat_vente;
}		 

/*
elseif($type_vente == 2)
{
echo 'Choisissez le territoire de vente :
<form method="POST" action="index.php?module=membres&amp;action2=vendre_ressources">
<select name = "territoire">
<option value = "">Choix du territoire';

			 	$sql = 'SELECT * FROM territoires
		WHERE territoires_membres_id_occupant = :territoires_membres_id_occupant ORDER BY territoires_nom';
		
$query5=$db->prepare($sql);
     //   $query5->bindValue(':mois_evenement',$_GET['idev'], PDO::PARAM_STR);
	  $query5->bindValue(':territoires_membres_id_occupant',1, PDO::PARAM_STR);
	  
	         $query5->execute();

while($pb = $query5->fetch())
{
echo'<option value = "'.$pb['territoires_id'].'">'.$pb['territoires_nom'].'
</option>';
}
echo'</select>
<button type="submit">Valider</button>
<input type = "hidden" name = "ressource" value = "'.$ressource.'">
<input type = "hidden" name = "territoire_vendeur" value = "'.$pb['territoires_id'].'">
<input type = "hidden" name = "ressource_type" value = "'.$ressource_type.'">
<input type = "hidden" name = "ressources_nom" value = "'.$ressource_nom.'">
<input type = "hidden" name = "vente" value = "'.$vente.'">
<input type = "hidden" name = "type_vente" value = "3">
</form>';
}
*/
elseif($type_vente == 3)
{
//echo'Choisissez la ressource (ne sont affichées que les ressources dont le stock est supérieur à 0 :<br>';

$ressource_val1 = '';
$nb = 0;

/*
$sql = 'SELECT * FROM territoires
WHERE territoires_id = :territoires_id';
		
	$query_terr=$db->prepare($sql);
     //   $query5->bindValue(':mois_evenement',$_GET['idev'], PDO::PARAM_STR);
	  $query_terr->bindValue(':territoires_id',$_POST['territoire'], PDO::PARAM_STR);
	  
	         $query_terr->execute();

$pb_terr = $query_terr->fetch();

*/


$sql = 'SELECT * FROM ressources_liste
		LEFT JOIN ressources ON ressources_id = ressources_liste_type
		LEFT JOIN membres ON membres_id = ressources_liste_membre
		LEFT JOIN territoires ON territoires_id = ressources_liste_territoire
		WHERE ressources_liste_type = :ressources_liste_type AND territoires_membres_id_occupant = :territoires_membres_id_occupant';
		
	$query6=$db->prepare($sql);
     //   $query5->bindValue(':mois_evenement',$_GET['idev'], PDO::PARAM_STR);
	  $query6->bindValue(':ressources_liste_type',$ressource_type, PDO::PARAM_STR);
	  $query6->bindValue(':territoires_membres_id_occupant',1, PDO::PARAM_STR);
	  
	         $query6->execute();


echo'Ressource actuelle : '.$ressource_nom.'<br/>';

while($pb2 = $query6->fetch(PDO::FETCH_ASSOC))
{
//echo 'Territoire : '.$pb2['territoires_nom'].'';

if($pb2['ressources_liste_quantite'] > 0)
{
$ressource_val1 .= '<tr><td>'.floor($pb2['ressources_liste_quantite']).'</td>
<td>
<input type="number" name="objet['.$pb2['ressources_liste_id'].'][quantite_ressource]" id="iden" class="text" min = "0" max="'.floor($pb2['ressources_liste_quantite']).'"/>
							<td>'.$pb2['territoires_nom'].'</td>
							<input type = "hidden" name = "objet['.$pb2['ressources_liste_id'].'][ressource]" value = "'.$pb2['ressources_liste_id'].'">
			</td></tr>';
$nb ++;
}




}

if($nb > 0)
{
echo '<table id="madivbis">
<tr><th>Quantité en stock</th><th>Quantité à vendre</th><th>Territoire</th></tr>';
echo '<form id="auth" method="post" name="auth" action="index.php?module=membres&amp;action2=vendre_ressources">
'.$ressource_val1.'
<tr><td><button type="submit" class="button positive">Vendre les ressources choisies</button></td></tr>
<input type = "hidden" name = "type_vente" value = "4">
<input type = "hidden" name = "ressources_nom" value = "'.$ressource_nom.'">
<input type = "hidden" name = "ressource_type" value = "'.$ressource_type.'">
            </form>';
}
else
{
echo'Vous n\'avez rien à vendre pour le moment';
}
}

elseif($type_vente == 4)
{

//$nb_vente = count($_POST['quantite_ressource']);

$query2 = $db->prepare('UPDATE ressources_liste
		SET ressources_liste_quantite = ressources_liste_quantite - :ressources_liste_quantite,
		ressources_liste_vente = ressources_liste_vente + :ressources_liste_vente
        WHERE ressources_liste_id = :ressources_liste_id');

foreach($_POST['objet'] as $objet)
{
        $quantite_ressource = $objet['quantite_ressource'];
        $ressource = $objet['ressource'];
		//$territoire = $objet['territoire'];
if(!empty($quantite_ressource))
{

        $query2->bindParam(':ressources_liste_quantite',$quantite_ressource,PDO::PARAM_STR);
        $query2->bindParam(':ressources_liste_vente',$quantite_ressource,PDO::PARAM_INT);
		$query2->bindParam(':ressources_liste_id',$ressource,PDO::PARAM_INT);
		
		$query2->execute();
		
		//$query2->CloseCursor();

}
}

echo 'Vente réalisée avec succès';

/*
foreach($_POST['quantite_ressource'] as $cle=>$post)
{
$nb_vente_plus=1;

foreach($_POST['ressource'] as $post2)
{
echo 'nb vente plus '.$nb_vente_plus.' nb vente '.$nb_vente.'<br/>';
if($nb_vente_plus == $nb_vente)
{

echo ''.$post.' // ';
echo ''.$post2.' -- <br/>';
$nb_vente_plus=0;
}
$nb_vente_plus++;

//$ressource_vente[$post2] = $post;
}

}
*/
//print_r($ressource_vente);

//print_r($_POST);
}