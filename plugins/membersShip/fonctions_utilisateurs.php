<?php

// Vérifie si l'utilisateur est connecté   
function utilisateur_est_connecte()
{

    return !empty($_SESSION['id']);
}

// Vérifications pour la connexion automatique
// Le mec n'est pas connecté mais les cookies sont là, on y va !
if (!utilisateur_est_connecte() && !empty($_COOKIE['id']) && !empty($_COOKIE['connexion_auto'])) {
    $infos_utilisateur = lire_infos_utilisateur($_COOKIE['id']);

    if (false !== $infos_utilisateur) {
        $navigateur = (!empty($_SERVER['HTTP_USER_AGENT'])) ? $_SERVER['HTTP_USER_AGENT'] : '';
        $hash = sha1('aaa' . $infos_utilisateur['nom_utilisateur'] . 'bbb' . $infos_utilisateur['mot_de_passe'] . 'ccc' . $navigateur . 'ddd');

        if ($_COOKIE['connexion_auto'] == $hash) {
            // On enregistre les informations dans la session
            $_SESSION['id'] = $_COOKIE['id'];
            $_SESSION['pseudo'] = $infos_utilisateur['nom_utilisateur'];
            $_SESSION['email'] = $infos_utilisateur['adresse_email'];
        }
    }
}
function combinaison_connexion_valide($nom_utilisateur, $mot_de_passe)
{

    $pdo = PDO2::getInstance();

    $requete = $pdo->prepare("SELECT id FROM membres
		WHERE
		nom_utilisateur = :nom_utilisateur AND 
		mot_de_passe = :mot_de_passe");

    $requete->bindValue(':nom_utilisateur', $nom_utilisateur);
    $requete->bindValue(':mot_de_passe', $mot_de_passe);
    $requete->execute();

    if ($result = $requete->fetch(PDO::FETCH_ASSOC)) {

        $requete->closeCursor();
        return $result['id'];
    }
    return false;
}

function lire_infos_utilisateur($id_utilisateur)
{

    $pdo = PDO2::getInstance();

    $requete = $pdo->prepare("SELECT nom_utilisateur, mot_de_passe, adresse_email,date_inscription
		FROM membres
		WHERE
		id = :id_utilisateur");

    $requete->bindValue(':id_utilisateur', $id_utilisateur);
    $requete->execute();

    if ($result = $requete->fetch(PDO::FETCH_ASSOC)) {

        $requete->closeCursor();
        return $result;
    }
    return false;
}
