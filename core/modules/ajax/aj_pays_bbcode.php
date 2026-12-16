<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();

/* veillez bien à vous connecter à votre base de données */

//$term = $_POST['search'];

$array = filetotab("../../fichier.txt");

$etat = 1;
/*
  $expl_url = explode('/',$_POST['url_c']);
  print_r($expl_url);

  //echo $expl_url[2];
  $pages_menu_url = $expl_url[3];

  $expl_pays_langue = explode('-',$expl_url[2]);

  //print_r($expl_pays_langue);

  $langues_abrege = $expl_pays_langue[0];
  $pays_abrege = $expl_pays_langue[1];
 */


//echo $tableau[$_POST['url_c']][1];

$retour = '<label for="pays">' . $array[$_POST['url_c']][1] . ' : </label>

<select id="pays">
    <option value="">--' . $array[$_POST['url_c']][2] . '--</option>';

$requete = $db->prepare('SELECT * FROM pays WHERE pays_etat = :pays_etat'); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':pays_etat', $etat, PDO::PARAM_STR);

$requete->execute();

//$array = array(); // on créé le tableau

while ($donnee = $requete->fetch()) { // on effectue une boucle pour obtenir les données
    //  array_push($array, $donnee['nom_commune']); // et on ajoute celles-ci à notre tableau
    $retour .= '<option name = "pays_select" value="' . $donnee['pays_id'] . '">' . $donnee['pays_nom'] . '</option>';
}

$retour .= '</select>';

echo json_encode($retour); // il n'y a plus qu'à convertir en JSON