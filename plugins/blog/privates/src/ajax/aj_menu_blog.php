<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$array = filetotab("../../../../fichier.txt");

$explode_url2 = explode('/',$_POST['titre_url']); 

$etat = 1;
$retour = '';

$numberTitle = $_POST['nb_titre'];
$categ_retour = '';

if($numberTitle == 1)
{

if(!empty($_POST['page_courante_categorie']))
{
$categ = explode(',',$_POST['page_courante_categorie']);

$categorie = $categ[0];
$niveau = $categ[1]+1;
$niveau_prec = $categ[1];
$gauche = $categ[2];
$droite = $categ[3];
if($niveau == 2)
{
$retour .= '<p class = "categorie_principale">Catégorie principale : '.$categ[5].'</p>';
}
else
{
$retour .= '<p class="bloc_categorie"><span class = "categorie_principale">Catégorie principale : '.$categ[5].' </span>';
}
$categorie_principaleok = $categ[5];

if(!empty($categ[6]) && $niveau > 2)
{
$retour .= '<span class = "categorie_actuelle">Catégorie actuelle : '.$categ[6].'</span></p>';
}

$requete = 'AND blog_categories_gauche >= :gauche AND blog_categories_droite <= :droite';
}
elseif(!empty($_POST['page_retour']))
{
$categ = explode(',',$_POST['page_retour']);
$niveau = $categ[1];
$niveau_prec = $niveau - 1;

if(!empty($categ[6]) && $niveau > 2)
{
$retour .= '<span class = "categorie_actuelle">Catégorie actuelle : '.$categ[6].'</span></p>';
$categ_retour = $categ[6];
}

if($niveau == 1)
{
$gauche = 0;
$droite = 0;
$niveau = 1;
$requete = 'AND blog_categories_gauche <> :gauche AND blog_categories_droite <> :droite';
$categorie_principale = '';
$categorie = '';
}
else
{
$categorie = $categ[0];
$niveau = $categ[1];
$gauche = $categ[2];
$droite = $categ[3];
$retour .= 'Catégorie principale : '.$categ[5].' ';
$categorie_principaleok = $categ[5];
$requete = 'AND blog_categories_gauche >= :gauche AND blog_categories_droite <= :droite';
}



}
else
{
$gauche = 0;
$droite = 0;
$niveau = 1;
$requete = 'AND blog_categories_gauche <> :gauche AND blog_categories_droite <> :droite';
$categorie_principale = '';
$niveau_prec = 1;
$categorie = '';
}

$requete = $db->prepare('SELECT blog_categories_nom,blog_categories_id,blog_categories_niveau,blog_categories_gauche,
blog_categories_droite
FROM blog_categories
LEFT JOIN pays_langues ON pays_langues_id = blog_categories_langues_pays
RIGHT JOIN blog_categories_messages ON blog_categories_messages_categ = blog_categories_id
WHERE pays_langues_abrege = :pays_langues_abrege AND blog_categories_etat = :blog_categories_etat
AND blog_categories_niveau = :blog_categories_niveau '.$requete.''); // j'effectue ma requête SQL grâce au mot-clé LIKE

$requete->bindParam(':pays_langues_abrege',$_POST['langue_pays_abrege'],PDO::PARAM_STR);
$requete->bindParam(':blog_categories_etat',$etat,PDO::PARAM_STR);
$requete->bindParam(':blog_categories_niveau',$niveau,PDO::PARAM_STR);
$requete->bindParam(':gauche',$gauche,PDO::PARAM_STR);
$requete->bindParam(':droite',$droite,PDO::PARAM_STR);

$requete->execute();

$count = $requete->rowCount();

while($donnee = $requete->fetch(PDO::FETCH_ASSOC)) // on effectue une boucle pour obtenir les données
{
if($niveau == 1)
{
$categorie_principaleok = ''.$donnee['blog_categories_nom'].'';
}

if(empty($tablo[$donnee['blog_categories_id']]))
{
//$retour .= '<div class="blog_categorie"><a class="mot_categorie" href="'.$donnee['blog_categories_id'].','.$donnee['blog_categories_niveau'].','.$donnee['blog_categories_gauche'].','.$donnee['blog_categories_droite'].','.$categorie_principaleok.'">'.ucfirst($donnee['blog_categories_nom']).'</a></div>';
$retour.='<form class = "form_categorie" name = "form_categorie" action = "" method = "POST">
<input type = "hidden" class = "page_courante_categorie" name = "page_courante_categorie" value = "'.$donnee['blog_categories_id'].','.$donnee['blog_categories_niveau'].','.$donnee['blog_categories_gauche'].','.$donnee['blog_categories_droite'].','.$explode_url2[0].','.$categorie_principaleok.','.$donnee['blog_categories_nom'].'">
<input type="submit" value="'.ucfirst($donnee['blog_categories_nom']).'">
</form>';
$tablo[$donnee['blog_categories_id']] = 1;

}

}
if($niveau != 1)
{
$retour.='<form class = "form_retour" name = "form_retour" action = "" method = "POST">
<input type = "hidden" class = "page_retour" name = "page_retour" value = "'.$categorie.','.$niveau_prec.','.$gauche.','.$droite.','.$explode_url2[0].','.$categorie_principaleok.'">
<input type="submit" value="'.ucfirst('remonter').'">
</form>';
}
}
else
{
    /*
$retour.='<form class = "retour_deb" name = "form_categorie" action = "" method = "POST">
<input type = "hidden" class = "retour_debok" name = "page_courante_categorie" value = "">
<input type="submit" value="Retour au sommaire">
</form>
';
*/
}


echo json_encode($retour); // il n'y a plus qu'à convertir en JSON

?>