<?php

header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();


$tableau = filetotab("../../../../fichier.txt");

$etat = 1;

$retour = '';

$nb_afficher = 5;

$page_courante = 1;

if(!empty($_POST['page_courante']))
{
$page_courante = $_POST['page_courante'];
}

$requete = $db->prepare('SELECT pages_menu_id FROM pages_menu
LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
WHERE pays_langues_abrege = :pays_langues_abrege AND (pages_menu_url <> :pages_menu_url
OR pages_menu_fichier <> pages_menu_url)'); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':pays_langues_abrege',$_POST['langue_pays'],PDO::PARAM_STR);
//$requete->bindParam(':pays_langues_pays',$_POST['pays'],PDO::PARAM_STR);
$requete->bindParam(':pages_menu_url',$vide,PDO::PARAM_STR);

$requete->execute();

$count = $requete->rowCount();

$requete->closeCursor(); // Termine le traitement de la requête

$debut=($page_courante-1)*$nb_afficher;

$pages_totales=ceil($count/$nb_afficher);
	
$vide = '';
$requete = $db->prepare('SELECT pays_langues_abrege,pages_menu_url,pages_menu_titre_page,pages_menu_titre_page FROM pages_menu
LEFT JOIN pays_langues ON pays_langues_id = pages_menu_langue_pays
WHERE pays_langues_abrege = :pays_langues_abrege AND (pages_menu_url <> :pages_menu_url
OR pages_menu_fichier <> pages_menu_url)
LIMIT '.$debut.','.$nb_afficher.''); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':pays_langues_abrege',$_POST['langue_pays'],PDO::PARAM_STR);
//$requete->bindParam(':pays_langues_pays',$_POST['pays'],PDO::PARAM_STR);
$requete->bindParam(':pages_menu_url',$vide,PDO::PARAM_STR);

$requete->execute();

$count2 = $requete->rowCount();

//$array = array(); // on créé le tableau

while($donnee = $requete->fetch(PDO::FETCH_ASSOC)) // on effectue une boucle pour obtenir les données
{
  //  array_push($array, $donnee['nom_commune']); // et on ajoute celles-ci à notre tableau
  if($_POST['type_element'] == 1)
{
//$retour .= '<a class="lien" href="'.$_POST['racine'].'/'.$donnee['pays_langues_abrege'].'/'.$donnee['pages_menu_url'].'">'.$donnee['pages_menu_titre_page'].'</a><br/>';
$retour .= '<a class="lien" href="'.$donnee['pays_langues_abrege'].'/'.$donnee['pages_menu_url'].'">'.$donnee['pages_menu_titre_page'].'</a><br/>';

}
}

      for($i=1;$i<=$pages_totales;$i++) {
	         if($i == $page_courante) {
	            $retour .= $i.' ';
	         } else {
	            $retour .= '<a class = "numeros_page" href="'.$i.'">'.$i.'</a> ';
	         }
	      }


echo json_encode($retour);