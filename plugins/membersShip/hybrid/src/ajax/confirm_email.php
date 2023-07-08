<?php
use \Core\hybrid\src\model\Arrays ;
use \Plugins\membersShip\hybrid\src\model\Authentification ;
use \Plugins\membersShip\hybrid\views\AuthentificationView ;

include $_SERVER['DOCUMENT_ROOT'].'/core/publics/src/php/includes_generales.php';

$arrays = new Arrays;

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sousAction']))?htmlspecialchars($_POST['sousAction']):'';

$traduction_statique_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."plugins/multiLanguage/allFiles/translation/traduction_statique_blog.txt");
$tableau_configuration_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");

$return = '';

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
            $return = $authentificationView->mailConfirmTrue();
        }
        else
        {
            $authentificationView = new AuthentificationView;
            $authentificationView->setKey($key);
            $authentificationView->setNickname($nickname);
    
            $return = $authentificationView->showErrorsmailConfirm();
        }
    break;
}

echo json_encode($return); // il n'y a plus qu'à convertir en JSON