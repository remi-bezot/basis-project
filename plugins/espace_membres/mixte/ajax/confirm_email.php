<?php

//header('content-type: text/html; charset=utf-8');

include '../../../../includes_generales.php';
$db = PDO2::getInstance();

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sousAction']))?htmlspecialchars($_POST['sousAction']):'';

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");

$retour_d = '';

//$titre_url = $_POST['titre_url'];
//$explode_url = explode(',',$titre_url);

/*
$langue_pays_abrege=$_POST['langue_pays_abrege'];
$key = $_POST['key'];
$nickname = $_POST['nickname'];
 */
$langue_pays_abrege='fr-FR';
$key = '2147483647';
$nickname = 'remi13';
$action = 'mailConfirm';

//$authentificationView=new AuthentificationView;

switch($action) //1er switch
{
    case "mailConfirm":
       
        $authentification = new Authentification;
        $authentification->setKey($key);
        $authentification->setNickname($nickname);
    
        if($authentification->nbErrorsValidationEmail() == 0)
        {
            $authentificationView = new AuthentificationView;
            $authentificationView->setNickname($nickname);
            $retour_d = $authentificationView->mailConfirmTrue();
        }
        else
        {
            $authentificationView = new AuthentificationView;
            $authentificationView->setKey($key);
            $authentificationView->setNickname($nickname);
    
            $retour_d = $authentificationView->showErrorsmailConfirm();
        }
        
    break;
}

echo json_encode($retour_d); // il n'y a plus qu'à convertir en JSON