<?php

header('content-type: text/html; charset=utf-8');

include '../../includes_generales.php';
$db = PDO2::getInstance();

$array = filetotab("../../fichier.txt");

$etat = 1;

$retour = '<label for="type_element">' . $array[$_POST['url_c']][36] . ' : </label>

<select id="type_element">
    <option value="">--' . $array[$_POST['url_c']][37] . '--</option>';

$requete = $db->prepare('SELECT * FROM blog_categories
LEFT JOIN pages_type_traduction ON pages_type_traduction_type_id = pages_type_id
WHERE pages_type_traduction_langue_pays = (SELECT pays_langues_id FROM pays_langues
WHERE pays_langues_abrege = :pays_langues_abrege)'); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':pays_langues_abrege', $_POST['url_c'], PDO::PARAM_STR);

$requete->execute();

//$array = array(); // on créé le tableau

while ($donnee = $requete->fetch()) { // on effectue une boucle pour obtenir les données
    //  array_push($array, $donnee['nom_commune']); // et on ajoute celles-ci à notre tableau
    $retour .= '<option name = "pays_select" value="' . $donnee['pages_type_id'] . '">' . $donnee['pages_type_traduction_mot'] . '</option>';
}

$retour .= '</select>';

echo json_encode($retour); // il n'y a plus qu'à convertir en JSON