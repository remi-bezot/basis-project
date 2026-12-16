<?php

header('content-type: text/html; charset=utf-8');
include '../../includes_generales.php';
$db = PDO2::getInstance();

$admin_traduction = filetotab("../../admin_traduction.txt");

$etat = 1;

$retour = '<label for="pays">' . ucfirst($admin_traduction[$_POST['url_c']][7]) . ' : </label>

<select id="pays">
    <option value="">--' . ucfirst($admin_traduction[$_POST['url_c']][8]) . '--</option>';

unset($admin_traduction);
unset($_POST);

$requete = $db->prepare('SELECT pays_langues_pays,pays_abrege,pays_nom FROM pays_langues
LEFT JOIN pays ON pays_langues_pays = pays_id
WHERE pays_etat = :pays_etat AND pays_langues_etat = :pays_etat');

$requete->bindParam(':pays_etat', $etat, PDO::PARAM_INT);

$requete->execute();

unset($etat);

while ($donnee = $requete->fetch(PDO::FETCH_ASSOC)) {
    if (empty($tableau_pays[$donnee['pays_langues_pays']])) {
        $retour .= "<option name = 'pays_select' value='$donnee[pays_abrege]'>$donnee[pays_nom]</option>";
        $tableau_pays[$donnee['pays_langues_pays']] = 1;
    }
}
unset($tableau_pays);

$requete->closeCursor();

$retour .= '</select>';

echo json_encode($retour);