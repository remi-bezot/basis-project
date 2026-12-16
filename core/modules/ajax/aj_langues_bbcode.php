<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();

/* veillez bien à vous connecter à votre base de données */

//$term = $_POST['search'];

$array = filetotab("../../fichier.txt");

/* veillez bien à vous connecter à votre base de données */

//$term = $_POST['search'];

$etat = 1;

$retour = '<label for="langues">' . $array[$_POST['url_c']][3] . ' :</label>

<select id="langues">
    <option value="">--' . $array[$_POST['url_c']][4] . '--</option>';

$requete = $db->prepare('SELECT * FROM langues WHERE langues_etat = :langues_etat'); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':langues_etat', $etat, PDO::PARAM_STR);

$requete->execute();

//$array = array(); // on créé le tableau

while ($donnee = $requete->fetch()) { // on effectue une boucle pour obtenir les données
    //  array_push($array, $donnee['nom_commune']); // et on ajoute celles-ci à notre tableau
    $retour .= '<option value="' . $donnee['langues_id'] . '">' . $donnee['langues_nom'] . '</option>';
}

$retour .= '</select>';

echo json_encode($retour); // il n'y a plus qu'à convertir en JSON