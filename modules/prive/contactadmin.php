<?php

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