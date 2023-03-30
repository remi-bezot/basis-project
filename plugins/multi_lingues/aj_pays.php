<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();


$tableau = filetotab("../../fichier.txt");

$etat = 1;

$retour = '<label for="pays">'.$tableau[$_POST['url_c']][1].' : </label>

<select id="pays">
    <option value="">--'.$tableau[$_POST['url_c']][2].'--</option>';
	
	unset($tableau);
	unset($_POST);

$requete = $db->prepare('SELECT pays_langues_pays,pays_abrege,pays_nom
FROM pays_langues
LEFT JOIN pays ON pays_langues_pays = pays_id
WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat'); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':pays_etat',$etat,PDO::PARAM_INT);

$requete->execute();

unset($etat);

while($donnee = $requete->fetch(PDO::FETCH_ASSOC)) // on effectue une boucle pour obtenir les données
{
  if(empty($tableau_pays[$donnee['pays_langues_pays']]))
  {
$retour .= "<option name = 'pays_select' value='$donnee[pays_abrege]'>$donnee[pays_nom]</option>";
$tableau_pays[$donnee['pays_langues_pays']] = 1;
  }
   
}
unset($tableau_pays);

$requete->closeCursor();

$retour .= '</select>';

echo json_encode($retour);
?>