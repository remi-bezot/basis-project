<?php
session_start();
if(!empty($_POST['action']))
{
if($_POST['action'] != 'actionNewMessage')
{
    unset($_SESSION['action']);
}
else
{
    $_SESSION['action'] = $_POST['action'];
}
}
else
{
    unset($_SESSION['action']);
}

include '../../../../includes_generales.php';

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sousAction']))?htmlspecialchars($_POST['sousAction']):'';

$traduction_statique_blog = filetotab("../../../../traduction_statique_blog.txt");
$tableau_configuration_blog = filetotab("../../../../tableau_configuration_blog.txt");

$return = '';
//print_r($_POST);
/*
$titre_url = $_POST['titre_url'];
$explode_url = explode(',',$titre_url);
$langue_pays_abrege=$_POST['langue_pays_abrege'];
*/
if(!empty($_POST['memory']))
{
    $memory = $_POST['memory'];
}
else
{
    $memory = null;
}

//$authentificationView=new AuthentificationView;

switch($action) //1er switch
{
    case "delete":

        $viewMessaging=new ViewMessaging;
        $viewMessaging->setLoggedUser($_POST['loggedUser']);
        $return .= $viewMessaging->showEmail();

    break;

    case "actionNewMessage":

        $viewMessagingForm=new ViewMessagingForm;
        $return = $viewMessagingForm->newMessageForm();

    break;

    case"actionNewMessageSend":
        
        $viewMessaging = new ViewMessaging;
        $viewMessaging->NewMessageSend();
    
    break;

    case "draft":

        $viewMessaging=new ViewMessaging;
        $viewMessaging->setLoggedUser($_POST['loggedUser']);
        $return .= $viewMessaging->add();

    break;
    
    case "return":

        $viewFormUser=new ViewFormUser;
        $viewFormUser->setNickname(filterDatas($_POST['nickname']));
        $return = $viewFormUser->loginForm();

    break;

    default:

        $viewMessaging=new ViewMessaging;
        $viewMessaging->setLoggedUser($_POST['loggedUser']);
        $return = $viewMessaging->showEmail();
        
    break;
}
//$retour_d = 'oui';
echo json_encode($return); // il n'y a plus qu'à convertir en JSON