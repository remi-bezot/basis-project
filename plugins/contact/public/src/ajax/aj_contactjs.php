<?php
header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$traduction_statique_contact = filetotab("../txt/traduction_statique_contact.txt");

$erreur = '';
$retour = '';
$nb_erreur = 0;

$prenom =(isset($_POST['prenom']))? htmlspecialchars($_POST['prenom']):'';
$nom =(isset($_POST['nom']))? htmlspecialchars($_POST['nom']):'';
$email1 =(isset($_POST['email1']))? htmlspecialchars($_POST['email1']):'';
$email2 =(isset($_POST['email2']))? htmlspecialchars($_POST['email2']):'';
$objet =(isset($_POST['objet']))? htmlspecialchars($_POST['objet']):'';
$message =(isset($_POST['message']))? htmlspecialchars($_POST['message']):'';
$remarque =(isset($_POST['remarque']))? htmlspecialchars($_POST['remarque']):'';
$adresse1 =(isset($_POST['adresse1']))? htmlspecialchars($_POST['adresse1']):'';
$adresse2 =(isset($_POST['adresse2']))? htmlspecialchars($_POST['adresse2']):'';
$adresse3 =(isset($_POST['adresse3']))? htmlspecialchars($_POST['adresse3']):'';
$envoiok =(isset($_POST['envoiok']))? htmlspecialchars($_POST['envoiok']):'';

    if ($envoiok == 'envoiok')
    {

  	if (($prenom != '') && ($nom != '') && ($email1 != '') && ($email2 == '') && ($remarque == '') && ($message != '') && ($adresse1 == 'Adresse') && ($adresse2 == 'Adresse') && ($adresse3 == ''))
    	{
		$retour .= '<p>'.htmlspecialchars($message).'</p>';	
    	}
    	else
    	{
		$nb_erreur++;
		$erreur .= ''.$traduction_statique_contact[$_POST['url_c']][17].'';
    	}
    }
     
    if (($envoiok == '') OR ($nb_erreur != 0))
    {
	if($nb_erreur =! 0)
	{

	$retour .= '<p>'.$erreur.'</p>';
	}
	
	$messageok = str_replace('<br />','',$message);
	
	$retour .= '
    <form action = "" id="contact" method="post" >
    <p>** '.$traduction_statique_contact[$_POST['url_c']][14].'<br>
    * '.$traduction_statique_contact[$_POST['url_c']][15].'<br>
    *** '.$traduction_statique_contact[$_POST['url_c']][16].'</p>
    <fieldset><legend>'.$traduction_statique_contact[$_POST['url_c']][1].'</legend>
	<p id = "prenom"><label for="prenom_lab">'.$traduction_statique_contact[$_POST['url_c']][3].' * </label><input type="text" id="prenom_lab" name="prenom" tabindex="1" maxlength="50" value = "'.$prenom.'"/> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
    <p id = "nom"><label for="nom_lab">'.$traduction_statique_contact[$_POST['url_c']][4].' * </label><input type="text" id="nom_lab" name="nom" tabindex="1" maxlength="50" value = "'.$nom.'"/> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
    <p id = "email1"><label for="email_lab">'.$traduction_statique_contact[$_POST['url_c']][5].' *</label><input type="email" id="email_lab" name="email1" tabindex="2" maxlength="50" value = "'.$email1.'"/> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
	<p id = "email2"><label for="email2_lab">'.$traduction_statique_contact[$_POST['url_c']][6].' **</label><input type="email" id="email2_lab" name="email2" tabindex="3" maxlength="50" value="'.$email2.'" /> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
	<p id = "adresse1"><label for="adresse1_lab">Adresse 1 *</label><input type="text" id="adresse1_lab" name="adresse1" maxlength="50" value="Adresse" tabindex="7"> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
	<p id = "adresse2"><label for="adresse2_lab">Adresse 2 *</label><input type="text" id="adresse2_lab" name="adresse2" maxlength="50" value="'.$adresse2.'" tabindex="8"> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
	<p id = "adresse3"><label for="adresse3_lab">Adresse 3 *</label><input type="text" id="adresse3_lab" name="adresse3" maxlength="50" value="'.$adresse3.'" tabindex="9"> ('.$traduction_statique_contact[$_POST['url_c']][10].')</p>
    </fieldset>

    <fieldset><legend>'.$traduction_statique_contact[$_POST['url_c']][2].'</legend>
    <p id = "objet"><label for="objet_lab">'.$traduction_statique_contact[$_POST['url_c']][7].' ***</label><input type="text" id="objet_lab" name="objet" tabindex="4" maxlength="100"  value = "'.$objet.'"/> ('.$traduction_statique_contact[$_POST['url_c']][13].')</p>
    <p id = "message"><label for="message_lab">'.$traduction_statique_contact[$_POST['url_c']][8].' *</label><textarea id="message_lab" name="message" tabindex="5" cols="30" rows="8" maxlength="1000">'.$messageok.'</textarea> ('.$traduction_statique_contact[$_POST['url_c']][11].')</p>
	<p id = "remarque"><label for="remarque_lab">Remarque ***</label><input type="text" id="remarque_lab" name="remarque" tabindex="6" value="'.$remarque.'"/></p>
    </fieldset>	
	<p id = "envoiok"><input type="hidden" id="envoiok_lab" name="envoiok" value="envoiok"/></p>
    <div class = "bouton_validation" style="text-align:center;"><input type="submit" id = "envoi" name="envoi" value="'.$traduction_statique_contact[$_POST['url_c']][9].'" /></div>
    </form>';
	}
	else
	{		
	$query20=$db->prepare('INSERT INTO contact(contact_prenom, contact_nom, contact_email, contact_objet, contact_message)
        VALUES(:contact_prenom, :contact_nom, :contact_email, :contact_objet, :contact_message)');
		$query20->bindValue(':contact_prenom', $prenom, PDO::PARAM_STR);
		$query20->bindValue(':contact_nom', $nom, PDO::PARAM_STR);
        $query20->bindValue(':contact_email', $email1, PDO::PARAM_STR);
		$query20->bindValue(':contact_objet', $objet, PDO::PARAM_STR);
        $query20->bindValue(':contact_message', $message, PDO::PARAM_STR);
        $query20->execute();

        $query20->CloseCursor();
	    $retour .= ''.$traduction_statique_contact[$_POST['url_c']][18].'';
	}
	echo json_encode($retour);
?>