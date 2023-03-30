<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();

$tableau = filetotab("../../fichier.txt");

$etat = 1;

$retour = '<label for="langues">'.$tableau[$_POST['url_c']][3].' :</label>

<select id="langues">
    <option value="">--'.$tableau[$_POST['url_c']][4].'--</option>';
	
unset($tableau);
unset($_POST);

$requete = $db->prepare('SELECT pays_langues_langue,langues_abrege,langues_nom FROM pays_langues
LEFT JOIN langues ON pays_langues_langue = langues_id
WHERE langues_etat = :langues_etat AND pays_langues_etat = :langues_etat');

$requete->bindParam(':langues_etat',$etat,PDO::PARAM_INT);

$requete->execute();

unset($etat);

while($donnee = $requete->fetch(PDO::FETCH_ASSOC))
{
    if(empty($tableau_langues[$donnee['pays_langues_langue']]))
  {
   $retour .= "<option value='$donnee[langues_abrege]'>$donnee[langues_nom]</option>";
   $tableau_langues[$donnee['pays_langues_langue']] = 1;
  }

}

unset($tableau_langues);

$requete->closeCursor();

$retour .= '</select>';

echo json_encode($retour);

?>