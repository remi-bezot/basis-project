<?php

/*
  $valeur = 0;

  $post = '2';

  //1 non membre

  if($post == 1)
  {
  $signe = '=';
  }

  //2 membre
  if($post == 2)
  {
  $signe = '>';
  }

  //3 tous
  if($post == 3)
  {
  $signe = '>=';
  }
 */
$message = 'Vous êtes sur le site internet officiel du parti politique Union Universelle Citoyenne (UUC) où vous pouvez retrouver toutes les informations sur ce parti.

Vous pouvez prendre connaissance de notre programme.
Vous pouvez également devenir candidat aux différentes élections politiques.
Les candidatures pour les élections municipales 2020 sont ouvertes.

Nous avons besoin de vous pour construire notre parti politique.
Donnez vos idées, devenez membre du parti, prenez des responsabilités à la fois dans le parti mais également lors des élections.
Ensemble nous pourrons construire un parti et un pays à l\'écoute de tous.

Vous avez aussi accès à tous nos réseaux sociaux.

N\'hésitez pas à nous contacter si vous désirez des renseignements.
Mail : union_universelle_citoyenne@orange.fr';
$cle1 = 1;

echo $message;

$query_up = $db->prepare('UPDATE pages_menu
		SET pages_menu_message_page = :pages_menu_message_page
        WHERE pages_menu_id = :pages_menu_id');

$query_up->bindParam(':pages_menu_message_page', $message, PDO::PARAM_STR);
$query_up->bindParam(':pages_menu_id', $cle1, PDO::PARAM_INT);

$query_up->execute();

print_r($query_up->errorInfo());

var_dump($query_up);

$query_up->CloseCursor();

/*

	$sql2 = 'SELECT * FROM contact
	LEFT JOIN membres ON membres_id = contact_membres
	WHERE contact_membres '.$signe.' :membres';
		
	$query6=$db->prepare($sql2);
    $query6->bindValue(':membres',$valeur, PDO::PARAM_STR);
	  //$query5->bindValue(''.$variable2.'',1, PDO::PARAM_STR);

	         $query6->execute();
	   

while($pb2 = $query6->fetch(PDO::FETCH_ASSOC))
{
echo $pb2['contact_message'];
}
*/