<?php
session_start();
//print_r($_POST);

if(!empty($_POST['action']))
{
if($_POST['action'] != 'actionNewMessage' && $_POST['action'] != 'actionNewMessageSend')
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

include $_SERVER['DOCUMENT_ROOT'].'/core/public/src/php/includes_generales.php';

$action =(isset($_POST['action']))?htmlspecialchars($_POST['action']):'';
$sousAction =(isset($_POST['sousAction']))?htmlspecialchars($_POST['sousAction']):'';

$traduction_statique_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/traduction_statique_blog.txt");
$tableau_configuration_blog = $arrays->filetotab($_SERVER['DOCUMENT_ROOT']."/tableau_configuration_blog.txt");

$return = '';

if(!empty($_POST['memory']))
{
    $memory = $_POST['memory'];
}
else
{
    $memory = null;
}

use \Plugins\messaging\publics\views\ViewMessaging ;
use \Plugins\messaging\publics\views\ViewMessagingForm ;
use \Plugins\messaging\publics\src\model\classes\Messaging ;
use \Plugins\messaging\publics\src\modelManager\classes\ManagerMessaging ;
use \Plugins\membersShip\hybrid\views\ViewFormUser ;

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
        $loggedUser = $_SESSION['LOGGED_USER'];
        $messaging = new Messaging;
        $messaging->setPost($_POST);
        $messaging->setLoggedUser($loggedUser);
        
        

        $messaging->setPost($_POST);
        if($messaging->checkReciepient() == true)
        {
            $managerMessaging = new ManagerMessaging;
            if($managerMessaging->newMessageExecute() == true)
            {
                $viewMessaging = new ViewMessaging;
                $return = $viewMessaging->NewMessageSend();
            }
        }
        else
        {
            $viewMessaging = new ViewMessaging;
            $return=$viewMessaging->newMessageErrorSend();
            $viewMessagingForm=new ViewMessagingForm;
            $return .= $viewMessagingForm->newMessageForm();
        }
        
        
    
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
}

echo json_encode($return); // il n'y a plus qu'à convertir en JSON